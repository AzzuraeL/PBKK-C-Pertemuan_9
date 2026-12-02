const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const { spawn } = require('node:child_process');
const { once } = require('node:events');
const { setTimeout: delay } = require('node:timers/promises');

const [base, fixtureDirectory] = process.argv.slice(2);
const profile = path.join(fixtureDirectory, 'chrome-profile');
const accounts = JSON.parse(process.env.PASARKITA_ACCOUNTS);
const chrome = spawn(process.env.PASARKITA_CHROME, [
    '--headless=new', '--disable-gpu', '--no-first-run', '--disable-background-networking',
    '--host-resolver-rules=MAP * ~NOTFOUND, EXCLUDE 127.0.0.1',
    '--remote-debugging-port=0', '--user-data-dir=' + profile,
    ...(process.env.PASARKITA_LOCAL_BROWSER === '1' ? ['--no-sandbox'] : []),
    'about:blank',
], { windowsHide: true, stdio: 'ignore' });

async function eventually(check, description) {
    for (let i = 0; i < 100; i++) {
        if (await check()) return;
        await delay(75);
    }
    throw Error('Timed out waiting for ' + description);
}

async function connect() {
    let endpoint;
    await eventually(async () => {
        try {
            const [port] = fs.readFileSync(path.join(profile, 'DevToolsActivePort'), 'utf8').split(/\r?\n/);
            const pages = await (await fetch('http://127.0.0.1:' + port + '/json/list', { signal: AbortSignal.timeout(750) })).json();
            endpoint = pages.find(page => page.type === 'page')?.webSocketDebuggerUrl;
            return Boolean(endpoint);
        } catch { return false; }
    }, 'Chrome DevTools');
    const socket = new WebSocket(endpoint);
    await once(socket, 'open', { signal: AbortSignal.timeout(4000) });
    return socket;
}

async function run(socket) {
    let seq = 0;
    const pending = new Map();
    socket.addEventListener('message', ({ data }) => {
        const msg = JSON.parse(data);
        pending.get(msg.id)?.(msg);
    });
    const send = (method, params = {}) => new Promise((resolve, reject) => {
        const id = ++seq;
        const t = setTimeout(() => { pending.delete(id); reject(Error('Timeout: ' + method)); }, 5000);
        pending.set(id, ({ result, error }) => { clearTimeout(t); pending.delete(id); error ? reject(Error(error.message)) : resolve(result); });
        socket.send(JSON.stringify({ id, method, params }));
    });
    const evaluate = async (expr) => {
        const { result, exceptionDetails } = await send('Runtime.evaluate', { expression: expr, returnByValue: true });
        if (exceptionDetails) throw Error(exceptionDetails.text);
        return result.value;
    };
    const viewport = async (width, height) => {
        await send('Emulation.setDeviceMetricsOverride', { width, height, deviceScaleFactor: 1, mobile: false });
        await eventually(() => evaluate(`innerWidth === ${width}`), width + 'px');
    };
    const visit = async (route, text) => {
        await send('Page.navigate', { url: new URL(route, base).href });
        await eventually(() => evaluate(`document.readyState === 'complete' && document.body.innerText.includes(${JSON.stringify(text)})`), route);
    };
    const snap = async (name) => {
        if (process.env.PASARKITA_CAPTURE !== '1') return;
        const dir = path.resolve('docs', 'screenshots');
        fs.mkdirSync(dir, { recursive: true });
        const { data } = await send('Page.captureScreenshot', { format: 'png' });
        fs.writeFileSync(path.join(dir, name + '.png'), Buffer.from(data, 'base64'));
    };
    const login = async (role, destText) => {
        await visit('/login', 'Masuk ke PasarKita');
        await evaluate(`document.querySelector('[name=email]').value = ${JSON.stringify(accounts[role].email)}; document.querySelector('[name=password]').value = ${JSON.stringify(accounts[role].password)}; document.querySelector('main form button[type=submit]').click();`);
        await eventually(() => evaluate(`document.readyState === 'complete' && document.body.innerText.includes(${JSON.stringify(destText)})`), role + ' dashboard');
    };
    const logout = async () => {
        await evaluate(`document.querySelector('header form[action$="/logout"] button').click()`);
        await eventually(() => evaluate(`location.pathname === '/' && document.readyState === 'complete'`), 'logout');
    };

    await send('Page.enable');
    await viewport(1440, 900);
    await visit('/', 'Perlengkapan Kerja');
    await snap('beranda');
    await visit('/products', 'Katalog Produk');
    await snap('katalog');
    await visit('/products/matras-meja-kulit', 'Matras Meja Kulit Sintetis');
    await snap('detail-produk');
    await visit('/login', 'Masuk ke PasarKita');
    await snap('login');

    // Customer flow: account, cart, checkout, order, bank transfer submission
    await login('customer', 'Akun Saya');
    await snap('akun-pelanggan');
    await visit('/products/matras-meja-kulit', 'Tambah ke Keranjang');
    await evaluate(`document.querySelector('form[action$="/cart/items"] button').click()`);
    await eventually(() => evaluate(`location.pathname === '/cart' && document.body.innerText.includes('Matras Meja Kulit Sintetis')`), 'cart');
    await snap('keranjang');
    await visit('/checkout', 'Alamat Lengkap Pengiriman');
    await snap('checkout');
    await evaluate(`document.querySelector('[name=shipping_phone]').value='08123456789'; document.querySelector('[name=shipping_address]').value='Jl. Mawar No. 10 Surabaya'; document.querySelector('main form button[type=submit]').click();`);
    await eventually(() => evaluate(`location.pathname.startsWith('/orders/PK-') && document.body.innerText.includes('Pembayaran Simulasi')`), 'order detail');
    await snap('detail-pesanan');
    await evaluate(`document.querySelector('form[action$="/payment"] button').click()`);
    await eventually(() => evaluate(`document.body.innerText.includes('Menunggu Verifikasi')`), 'payment submitted');
    const orderNum = await evaluate(`location.pathname.split('/').pop()`);
    await logout();

    // Admin flow: dashboard, products, categories, approve + ship + complete order, inventory, history, analytics
    await login('admin', 'Dashboard Admin PasarKita');
    await snap('dashboard-admin');
    await visit('/admin/products', 'Manajemen Produk');
    await snap('manajemen-produk');
    await visit('/admin/categories', 'Manajemen Kategori');
    await snap('manajemen-kategori');
    await visit('/admin/orders', 'Invoice Penjualan');
    await snap('manajemen-pesanan');
    await visit('/admin/orders/' + orderNum, 'Setujui Pembayaran');
    await evaluate(`document.querySelector('form[action$="/approve"] button').click()`);
    await eventually(() => evaluate(`document.body.innerText.includes('Tandai Dikirim')`), 'approved');
    await evaluate(`document.querySelector('form[action$="/ship"] button').click()`);
    await eventually(() => evaluate(`document.body.innerText.includes('Tandai Selesai')`), 'shipped');
    await evaluate(`document.querySelector('form[action$="/complete"] button').click()`);
    await eventually(() => evaluate(`document.body.innerText.includes('Selesai')`), 'completed');
    await visit('/admin/inventory', 'Inventaris & Stok Barang');
    await snap('inventaris');
    await visit('/admin/inventory/history', 'Riwayat Pergerakan Stok');
    await snap('riwayat-stok');
    await visit('/admin/analytics', 'Analitik Penjualan');
    await snap('analitik-penjualan');

    console.log('PasarKita Chrome smoke passed across Storefront, Customer Checkout/Invoice, and Admin Inventory/Analytics.');
    await send('Browser.close').catch(() => {});
}

(async () => {
    let socket;
    try { socket = await connect(); await run(socket); }
    catch (err) { console.error(err.message); process.exitCode = 1; }
    finally { socket?.close(); if (chrome.exitCode === null) chrome.kill(); await Promise.race([once(chrome, 'close').catch(() => {}), delay(650)]); }
})();
