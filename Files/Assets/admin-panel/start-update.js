const label = text => window.ZonelyPanelLabels?.[text] || text;
const versionName = n => window.ZonelyReleases?.[Number(n)] || '';
const versionTitle = n => versionName(n) ? label('Sürüm') + ' ' + versionName(n) : label('Yeni sürüm');
const endpoint = '/admin/upgrade';
const deferredKey = 'zonely:start:deferred';
const pages = new WeakSet();

async function request(fields, mode = 'panel') {
    const controller = fields ? null : new AbortController();
    const timeout = controller && setTimeout(() => controller.abort(), 25000);
    try {
        const response = await fetch(endpoint, {
            method: fields ? 'POST' : 'GET',
            headers: { 'X-Zonely-Stream': mode, Accept: 'application/json' },
            credentials: 'same-origin', cache: 'no-store', redirect: 'error',
            signal: controller?.signal,
            body: fields ? new URLSearchParams(fields) : undefined
        });
        if (response.status === 403) throw new Error('Yönetici oturumunuzu yenileyin.');
        const data = await response.json();
        if (!response.ok) throw new Error(data.message || 'İşlem tamamlanamadı.');
        return data;
    } finally {
        if (controller) clearTimeout(timeout);
    }
}

async function confirmUpgrade({ offer, csrf }, automatic = false) {
    rememberVersion(offer, /^Zonely (\d+\.\d+\.\d+(?:-r\d+)?)(?:\s|$)/.exec(offer.notes || '')?.[1]);
    const { Swal } = window;
    if (!Swal?.fire || Swal.isVisible()) return;
    const answer = await Swal.fire({
        icon: 'question',
        didOpen: popup => { if (automatic) popup.dataset.releaseNotice = '1'; },
        title: label('Sürümü yükseltmek istiyor musunuz?'),
        text: versionTitle(offer.from) + ' → ' + (versionName(offer.to) || label('Yeni sürüm')),
        showCancelButton: true, focusCancel: true,
        confirmButtonText: label('Yükselt'), cancelButtonText: label('Vazgeç'),
        showLoaderOnConfirm: true, allowOutsideClick: false, allowEscapeKey: () => !Swal.isLoading(),
        preConfirm: async () => {
            try {
                let data;
                let previous = -1;
                do {
                    data = await request({ action: 'start_apply', _p2: csrf, digest: offer.digest });
                    if (data.result === 'downloading') {
                        if (!Number.isSafeInteger(data.bytes) || data.bytes <= previous || data.total !== offer.total || data.bytes > data.total) {
                            throw new Error(label('Sayfayı yenileyin.'));
                        }
                        previous = data.bytes;
                        const title = Swal.getTitle?.();
                        if (title) title.textContent = data.bytes === data.total ? label('Kuruluyor…')
                            : label('İndiriliyor…') + ' ' + Math.floor(100 * data.bytes / data.total) + '%';
                    }
                } while (data.result === 'downloading');
                if (data.result !== 'updated') throw new Error();
                return true;
            } catch (error) {
                Swal.showValidationMessage(error instanceof TypeError || error instanceof SyntaxError || !error.message
                    ? label('Bağlantı kurulamadı.') : error.message);
                return false;
            }
        }
    });
    if (answer.isConfirmed) {
        await Swal.fire({ icon: 'success', title: versionTitle(offer.to) + ' · ' + label('Yüklü'),
            timer: 1250, showConfirmButton: false });
        location.reload();
    }
    return answer;
}

function rememberVersion(offer, name) {
    if (offer && /^\d+\.\d+\.\d+(?:-r\d+)?$/.test(name || '') && !versionName(offer.to)) {
        window.ZonelyReleases ??= {};
        window.ZonelyReleases[offer.to] = name;
    }
}

async function readNotes(offer) {
    const controller = new AbortController();
    const timeout = setTimeout(() => controller.abort(), 6000);
    try {
        const response = await fetch('/admin/upgrade', {
            headers: { 'X-Zonely-Release-Notes': '1', Accept: 'application/json' },
            cache: 'no-store', credentials: 'same-origin', redirect: 'error', signal: controller.signal
        });
        if (!response.ok) return {};
        const {notes, target} = await response.json();
        if (offer && target?.digest === offer.digest) rememberVersion(offer, target.version);
        return notes || {};
    } catch {
        return {};
    } finally {
        clearTimeout(timeout);
    }
}

function releaseRow(version, statusText, badge, timestamp, notes, expanded) {
    const row = document.createElement('div');
    row.className = 'py-3';
    const header = document.createElement('div');
    header.className = 'd-flex flex-wrap align-items-center gap-2';
    row.append(header);
    const heading = document.createElement('span');
    heading.className = 'fw-semibold';
    heading.textContent = versionTitle(version);
    header.append(heading);
    if (timestamp > 0) {
        const time = document.createElement('time');
        const date = new Date(timestamp * 1000);
        time.className = 'ms-auto za-muted small';
        time.dateTime = date.toISOString();
        const locale = document.documentElement.lang.replace(/_/g, '-');
        try {
            time.textContent = date.toLocaleDateString(locale || undefined);
        } catch {
            time.textContent = date.toLocaleDateString();
        }
        header.append(time);
    }
    const status = document.createElement(statusText ? 'span' : 'a');
    status.className = 'badge fw-medium p-2 ' + (timestamp > 0 ? '' : 'ms-auto ') + badge;
    status.textContent = statusText || 'GitHub ↗';
    if (!statusText) {
        status.href = 'https://github.com/zonely-gen-tr/Zonely/releases/tag/v' + versionName(version);
        status.target = '_blank';
        status.rel = 'noopener noreferrer';
        status.dataset.noSpa = 'true';
    }
    header.append(status);
    const name = versionName(version);
    const lines = notes[name];
    if (!name || !Array.isArray(lines) || !lines.length) return row;
    const details = document.createElement('details');
    details.className = 'mt-2 small';
    details.dataset.version = name;
    details.open = expanded;
    const summary = document.createElement('summary');
    summary.className = 'za-muted';
    summary.textContent = label('Sürüm notları');
    const ul = document.createElement('ul');
    ul.className = 'mt-2 mb-0 ps-4 lh-lg text-break';
    for (const line of lines) {
        const li = document.createElement('li');
        li.textContent = line;
        ul.append(li);
    }
    details.append(summary, ul);
    row.append(details);
    return row;
}

async function showVersions(page) {
    if (pages.has(page)) return;
    pages.add(page);
    const list = page.querySelector('[data-release-list]');
    const message = page.querySelector('[data-release-error]');
    const install = page.querySelector('[data-release-install]');
    if (page.dataset.check === '0') return;
    list.setAttribute('aria-busy', 'true');
    const showError = text => {
        message.textContent = text;
        message.classList.remove('d-none');
    };
    try {
        const data = await request(null, 'versions');
        if (!page.isConnected) { pages.delete(page); return; }
        const { offer, versions, csrf } = data;
        if (offer) rememberVersion(offer, /^Zonely (\d+\.\d+\.\d+(?:-r\d+)?)(?:\s|$)/.exec(offer.notes || '')?.[1]);
        if (!versions?.length) throw new Error();
        const current = versions[0].version;
        const available = !!(offer && csrf && offer.from === current && offer.to > current);
        const notes = JSON.parse(list.dataset.notes || '{}');
        const render = () => {
            const opened = new Map(Array.from(list.querySelectorAll('details[data-version]'),
                el => [el.dataset.version, el.open]));
            const rows = [];
            if (available) {
                rows.push(releaseRow(offer.to, label('Yeni sürüm'), 'bg-primary-subtle text-primary-emphasis',
                    offer.published, notes, opened.get(versionName(offer.to)) ?? true));
            }
            const history = new Map(versions.map(item => [item.version, item]));
            for (const id of Object.keys(window.ZonelyReleases || {}).map(Number)) {
                const name = versionName(id);
                if (id < current && !history.has(id) && /^\d+\.\d+\.\d+$/.test(name) && notes[name]) {
                    history.set(id, {version: id, uninstalled: true});
                }
            }
            for (const item of [...history.values()].sort((a, b) => b.version - a.version)) {
                const active = item.version === current;
                rows.push(releaseRow(item.version, item.uninstalled ? null : (active ? label('Yüklü') : label('Önceki sürüm')),
                    active ? 'bg-success-subtle text-success-emphasis' : 'bg-secondary-subtle text-secondary-emphasis',
                    item.applied, notes, opened.get(versionName(item.version)) ?? active));
            }
            rows.slice(1).forEach(row => row.classList.add('border-top'));
            list.replaceChildren(...rows);
        };
        message.classList.add('d-none');
        page.querySelector('[data-release-current]').textContent = versionTitle(current);
        install.classList.toggle('d-none', !available);
        install.onclick = null;
        const lookup = readNotes(available ? offer : null);
        if (available) {
            install.onclick = async () => {
                install.disabled = true;
                try {
                    if (!versionName(offer.to)) await lookup;
                    if (page.isConnected) await confirmUpgrade(data);
                } finally {
                    install.disabled = false;
                }
            };
        }
        render();
        list.setAttribute('aria-busy', 'false');
        if (data.error) {
            pages.delete(page);
            showError(data.error);
        }
        const unknown = available && !versionName(offer.to);
        const published = await lookup;
        if (!page.isConnected) { pages.delete(page); return; }
        if (unknown || Object.keys(published).some(name => JSON.stringify(notes[name]) !== JSON.stringify(published[name]))) {
            Object.assign(notes, published);
            render();
        }
    } catch {
        pages.delete(page);
        if (page.isConnected) showError(label('Sürümler alınamadı. Lütfen tekrar deneyin.'));
    } finally {
        list.setAttribute('aria-busy', 'false');
    }
}

async function notify() {
    if (document.querySelector('[data-release-page]') || location.pathname.replace(/\/$/, '') === '/admin/upgrade') return;
    const source = location.pathname;
    const data = await request();
    if (location.pathname !== source || source.replace(/\/$/, '') === '/admin/upgrade') return;
    const { offer, csrf, session } = data;
    if (!offer || !csrf || !session || document.querySelector('[data-release-page], .modal.show')) return;
    const nonce = session + ':' + offer.digest;
    try { if (sessionStorage.getItem(deferredKey) === nonce) return; } catch {}
    const answer = await confirmUpgrade(data, true);
    if (answer && !answer.isConfirmed && answer.dismiss !== 'replace') {
        try { sessionStorage.setItem(deferredKey, nonce); } catch {}
    }
}

function openVersionSettings() {
    if (location.hash !== '#surum-ayarlari') return false;
    const trigger = document.querySelector('button[data-bs-target="#p2Connectupdate"]');
    if (!trigger) return false;
    if (!document.querySelector('#p2Connectupdate.show')) trigger.click();
    return true;
}
function onReady(initial = false) {
    const page = document.querySelector('[data-release-page]');
    if (page) {
        const swal = window.Swal;
        if (document.querySelector('[data-release-notice]') && swal?.isVisible() && !swal.isLoading()) swal.close();
        return showVersions(page);
    }
    if (!openVersionSettings() && initial) {
        const check = () => notify().catch(() => console.warn('Zonely güncellemeleri kontrol edilemedi.'));
        if (window.requestIdleCallback) window.requestIdleCallback(check, {timeout: 4500});
        else window.setTimeout(check, 1200);
    }
}
window.addEventListener('online', () => {
    const page = document.querySelector('[data-release-page]');
    if (page && !pages.has(page)) showVersions(page);
});
window.addEventListener('hashchange', openVersionSettings);
document.addEventListener('spa:loaded', () => onReady());
if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', () => onReady(true), {once:true});
else onReady(true);
