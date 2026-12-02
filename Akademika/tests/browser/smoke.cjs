const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const { spawn } = require('node:child_process');
const { once } = require('node:events');
const { setTimeout: delay } = require('node:timers/promises');

const [base, fixtureDirectory] = process.argv.slice(2);
const profile = path.join(fixtureDirectory, 'chrome-profile');
const accounts = JSON.parse(process.env.AKADEMIKA_ACCOUNTS);
const chrome = spawn(process.env.AKADEMIKA_CHROME, [
    '--headless=new', '--disable-gpu', '--no-first-run', '--disable-background-networking',
    '--host-resolver-rules=MAP * ~NOTFOUND, EXCLUDE 127.0.0.1',
    '--remote-debugging-port=0', '--user-data-dir=' + profile,
    ...(process.env.AKADEMIKA_LOCAL_BROWSER === '1' ? ['--no-sandbox'] : []),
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
        if (process.env.AKADEMIKA_CAPTURE !== '1') return;
        const dir = path.resolve('docs', 'screenshots');
        fs.mkdirSync(dir, { recursive: true });
        const { data } = await send('Page.captureScreenshot', { format: 'png' });
        fs.writeFileSync(path.join(dir, name + '.png'), Buffer.from(data, 'base64'));
    };
    const login = async (role, destText) => {
        await visit('/login', 'Masuk ke SIAKAD');
        await evaluate(`document.querySelector('[name=email]').value = ${JSON.stringify(accounts[role].email)}; document.querySelector('[name=password]').value = ${JSON.stringify(accounts[role].password)}; document.querySelector('form button[type=submit]').click();`);
        await eventually(() => evaluate(`document.readyState === 'complete' && document.body.innerText.includes(${JSON.stringify(destText)})`), role + ' dashboard');
    };
    const logout = async () => {
        await evaluate(`document.querySelector('header form[action$="/logout"] button').click()`);
        await eventually(() => evaluate(`location.pathname === '/login' && document.readyState === 'complete'`), 'logout');
    };

    await send('Page.enable');
    await viewport(1440, 900);
    await visit('/', 'Institut Teknologi Nusantara');
    await snap('portal-publik');

    await visit('/login', 'Masuk ke SIAKAD');
    await snap('login');

    await login('admin', 'Dashboard Admin');
    await snap('dashboard-admin');
    await visit('/admin/departments', 'Jurusan Teknik Elektro dan Informatika');
    await snap('jurusan-admin');
    await visit('/admin/users', 'admin@akademika.test');
    await snap('users-admin');
    await visit('/admin/grades', 'Finalisasi Nilai');
    await snap('finalisasi-nilai');
    await logout();

    await login('dosen', 'Dashboard Dosen');
    await snap('dashboard-dosen');
    await visit('/dosen/krs', 'Rizky Adinata');
    await snap('review-krs');
    await visit('/dosen/grades/classes/2', 'Basis Data Terapan');
    await snap('penilaian-dosen');
    await logout();

    await login('mahasiswa', 'Dashboard Mahasiswa');
    await snap('dashboard-mahasiswa');
    await visit('/mahasiswa/krs/2', 'Basis Data Terapan');
    await snap('krs-mahasiswa');
    await visit('/mahasiswa/khs?academic_period_id=2', 'Kartu Hasil Studi');
    await snap('khs-ips');
    await visit('/mahasiswa/transcript', 'Transkrip Nilai Kumulatif');
    await snap('transkrip-ipk');

    console.log('Akademika Chrome smoke passed across Portal, Admin, Dosen, and Mahasiswa flows.');
    await send('Browser.close').catch(() => {});
}

(async () => {
    let socket;
    try { socket = await connect(); await run(socket); }
    catch (err) { console.error(err.message); process.exitCode = 1; }
    finally { socket?.close(); if (chrome.exitCode === null) chrome.kill(); await Promise.race([once(chrome, 'close').catch(() => {}), delay(650)]); }
})();
