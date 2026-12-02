const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const { spawn } = require('node:child_process');
const { once } = require('node:events');
const { setTimeout: delay } = require('node:timers/promises');

const [base, fixtureDirectory, poster] = process.argv.slice(2);
assert.match(base, /^http:\/\/127\.0\.0\.1:\d+\/$/);
const profile = path.join(fixtureDirectory, 'chrome-profile');
const accounts = JSON.parse(process.env.CINELOG_ACCOUNTS);
const chrome = spawn(process.env.CINELOG_CHROME, [
    '--headless=new', '--disable-gpu', '--no-first-run', '--disable-background-networking',
    '--host-resolver-rules=MAP * ~NOTFOUND, EXCLUDE 127.0.0.1',
    '--remote-debugging-port=0', '--user-data-dir=' + profile,
    ...(process.env.CINELOG_LOCAL_BROWSER === '1' ? ['--no-sandbox'] : []),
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
        } catch {
            return false;
        }
    }, 'Chrome DevTools');
    const socket = new WebSocket(endpoint);
    await once(socket, 'open', { signal: AbortSignal.timeout(4000) });
    return socket;
}

async function run(socket) {
    let sequence = 0;
    const pending = new Map();
    const statuses = new Map();
    socket.addEventListener('message', ({ data }) => {
        const message = JSON.parse(data);
        pending.get(message.id)?.(message);
        if (message.method === 'Network.responseReceived' && message.params.type === 'Document') {
            statuses.set(new URL(message.params.response.url).pathname, message.params.response.status);
        }
    });
    const send = (method, params = {}) => new Promise((resolve, reject) => {
        const id = ++sequence;
        const timeout = setTimeout(() => { pending.delete(id); reject(Error('Chrome command timed out: ' + method)); }, 5000);
        pending.set(id, ({ result, error }) => {
            clearTimeout(timeout);
            pending.delete(id);
            if (error) reject(Error(error.message));
            else resolve(result);
        });
        socket.send(JSON.stringify({ id, method, params }));
    });
    async function evaluate(expression) {
        const { result, exceptionDetails } = await send('Runtime.evaluate', { expression, returnByValue: true });
        if (exceptionDetails) throw Error(exceptionDetails.text);
        return result.value;
    }
    async function ready(route, heading) {
        const check = `location.pathname === ${JSON.stringify(route)} && document.readyState === 'complete' && document.querySelector('main h1')?.textContent.includes(${JSON.stringify(heading)})`;
        await eventually(() => evaluate(check), route + ' (' + heading + ')');
        assert.ok(await evaluate('[...document.images].every(image => image.complete && image.naturalWidth > 0)'), 'Images loaded on ' + route);
    }
    async function begin(route) {
        await send('Page.navigate', { url: new URL(route, base).href });
    }
    async function viewport(width, height) {
        await send('Emulation.setDeviceMetricsOverride', { width, height, deviceScaleFactor: 1, mobile: false });
        await eventually(() => evaluate(`innerWidth === ${width}`), width + 'px viewport');
    }
    async function snap(name) {
        if (process.env.CINELOG_CAPTURE !== '1') return;
        const output = path.resolve('docs', 'screenshots');
        fs.mkdirSync(output, { recursive: true });
        const { data } = await send('Page.captureScreenshot', { format: 'png' });
        fs.writeFileSync(path.join(output, name + '.png'), Buffer.from(data, 'base64'));
    }
    async function click(selector) {
        await evaluate(`document.querySelector(${JSON.stringify(selector)}).click()`);
    }
    async function fill(values) {
        await evaluate(`Object.entries(${JSON.stringify(values)}).forEach(([name, value]) => { document.querySelector('[name="' + name + '"]').value = value; })`);
    }
    async function login(role, route, heading) {
        await fill(accounts[role]);
        await click('form:has(#email) button');
        await ready(route, heading);
    }
    async function noOverflow() {
        assert.equal(await evaluate('document.documentElement.scrollWidth'), await evaluate('document.documentElement.clientWidth'), 'Horizontal overflow');
    }

    await send('Page.enable');
    await send('Network.enable');
    await send('Network.setBlockedURLs', { urls: ['https://*'] });
    await viewport(1440, 900);
    await begin('/');
    await ready('/', 'Temukan film pilihan');
    assert.ok(await evaluate('[...document.styleSheets].some(sheet => sheet.href?.endsWith("/assets/sb-admin/styles.css") && sheet.cssRules.length > 100)'));
    await snap('beranda');
    await click('.welcome a');
    await ready('/films', 'Katalog film');
    assert.equal(await evaluate('document.querySelectorAll(".collection-card").length'), 8);
    await snap('katalog-film');
    for (const width of [320, 390, 768]) {
        await viewport(width, 844);
        await noOverflow();
        if (width === 390) await snap('katalog-mobile');
    }
    await viewport(1440, 900);
    await click('.collection-card a');
    await ready('/films/3', 'Benang Tenun Lembah');
    await snap('detail-film');
    await click('.public-links a[href$="/login"]');
    await ready('/login', 'Masuk');
    assert.equal(await evaluate('document.querySelector("#password").value'), '');
    await snap('login');

    await login('admin', '/admin/dashboard', 'Dasbor admin');
    assert.equal(await evaluate('document.querySelector(".stat-number").textContent'), '8');
    await snap('dashboard-admin');
    await viewport(390, 844);
    await noOverflow();
    await eventually(() => evaluate('document.querySelector("#sidebarToggle").getAttribute("aria-expanded") === "false"'), 'collapsed mobile admin menu');
    await click('#sidebarToggle');
    await eventually(() => evaluate('document.querySelector("#sidebarToggle").getAttribute("aria-expanded") === "true"'), 'open mobile admin menu');
    await click('#sidebarToggle');
    await viewport(1440, 900);
    await click('.stat-card a');
    await ready('/admin/films', 'Daftar film');
    await snap('daftar-film-admin');
    await click('main a[href$="/create"]');
    await ready('/admin/films/create', 'Tambah film');
    await snap('tambah-film');
    await fill({
        title: 'Film Smoke Demo',
        director: 'Rafi Senja',
        genre: 'Dokumenter',
        release_year: '2024',
        duration_minutes: '21',
        synopsis: 'Rekaman film sementara untuk memeriksa alur browser.',
    });
    await click('main button[type=submit]');
    await ready('/admin/films', 'Daftar film');
    assert.ok(await evaluate('document.querySelector("[role=status]")?.textContent.includes("berhasil ditambahkan")'));
    await click('main a[href$="/1/edit"]');
    await ready('/admin/films/1/edit', 'Edit film');
    assert.equal(await evaluate('document.querySelector("#title").value'), 'Lampu Dermaga Senja');
    await snap('edit-film');
    const { root } = await send('DOM.getDocument');
    const { nodeId } = await send('DOM.querySelector', { nodeId: root.nodeId, selector: '#poster' });
    await send('DOM.setFileInputFiles', { nodeId, files: [poster] });
    await click('main button[type=submit]');
    await ready('/admin/films', 'Daftar film');
    assert.ok(await evaluate('document.querySelector("[role=status]")?.textContent.includes("berhasil diperbarui")'));
    await click('main a[href$="/1/edit"]');
    await ready('/admin/films/1/edit', 'Edit film');
    assert.equal(await evaluate('document.querySelector(".poster-art-uploaded img").naturalWidth'), 360);
    await snap('upload-poster');
    await click('main a[href$="/admin/films"]');
    await ready('/admin/films', 'Daftar film');
    const row = await evaluate('[...document.querySelectorAll("tbody tr")].findIndex(row => row.textContent.includes("Film Smoke Demo")) + 1');
    assert.ok(row > 0);
    await click(`tbody tr:nth-child(${row}) summary`);
    assert.ok(await evaluate(`document.querySelector('tbody tr:nth-child(${row}) details').open`));
    await click(`tbody tr:nth-child(${row}) details button`);
    await eventually(() => evaluate('document.querySelector("[role=status]")?.textContent.includes("berhasil dihapus")'), 'confirmation after removal');
    assert.ok(await evaluate('!document.querySelector("tbody").textContent.includes("Film Smoke Demo")'));
    await click('nav form button[type=submit]');
    await ready('/', 'Temukan film pilihan');

    await begin('/login');
    await ready('/login', 'Masuk');
    await login('user', '/account', 'Penonton Demo');
    await begin('/admin/dashboard');
    await ready('/admin/dashboard', 'Akses ditolak');
    assert.equal(statuses.get('/admin/dashboard'), 403);
    await snap('akses-user');
    await click('main a[href$="/films"]');
    await ready('/films', 'Katalog film');
    console.log('Chrome smoke passed: public catalog, responsive layout, both roles, admin create/poster/delete, and logout.');
    await send('Browser.close').catch(() => {});
}

(async () => {
    let socket;
    try {
        socket = await connect();
        await run(socket);
    } catch (error) {
        console.error(error.message);
        process.exitCode = 1;
    } finally {
        socket?.close();
        if (chrome.exitCode === null) chrome.kill();
        await Promise.race([once(chrome, 'close').catch(() => {}), delay(650)]);
    }
})();
