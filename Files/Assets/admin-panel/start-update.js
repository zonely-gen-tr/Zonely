const label = text => window.ZonelyPanelLabels?.[text] || text;
const versionName = n => window.ZonelyReleases?.[Number(n)] || ('#' + Number(n));
const versionTitle = n => label('Sürüm') + ' ' + versionName(n);
const endpoint = '/Files/Controllers/ControllersAll.php?main=LocalServices&container=Manage';
const deferredKey = 'zonely:start:deferred';
const pages = new WeakSet();

async function request(fields, mode = 'panel') {
    const controller = fields ? null : new AbortController();
    const timeout = controller && setTimeout(() => controller.abort(), 25000);
    try {
        const response = await fetch(endpoint, {
            method: fields ? 'POST' : 'GET',
            headers: { 'X-Zonely-Update': mode, Accept: 'application/json' },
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
    const { Swal } = window;
    if (!Swal?.fire || Swal.isVisible()) return;
    const answer = await Swal.fire({
        icon: 'question',
        didOpen: popup => { if (automatic) popup.dataset.releaseNotice = '1'; },
        title: label('Sürümü yükseltmek istiyor musunuz?'),
        text: versionTitle(offer.from) + ' → ' + versionName(offer.to),
        showCancelButton: true, focusCancel: true,
        confirmButtonText: label('Yükselt'), cancelButtonText: label('Vazgeç'),
        showLoaderOnConfirm: true, allowOutsideClick: false, allowEscapeKey: () => !Swal.isLoading(),
        preConfirm: async () => {
            try {
                const data = await request({ action: 'start_apply', _p2: csrf, digest: offer.digest });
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

function releaseRow(version, label, badge, timestamp) {
    const row = document.createElement('div');
    row.className = 'd-flex align-items-center justify-content-between gap-3 py-3';
    const heading = document.createElement('span');
    heading.className = 'fw-semibold';
    heading.textContent = versionTitle(version);
    row.append(heading);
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
        row.append(time);
    }
    const status = document.createElement('span');
    status.className = 'badge fw-medium p-2 ' + badge;
    status.textContent = label;
    row.append(status);
    return row;
}

async function showVersions(page) {
    if (pages.has(page)) return;
    pages.add(page);
    const list = page.querySelector('[data-release-list]');
    const message = page.querySelector('[data-release-error]');
    const install = page.querySelector('[data-release-install]');
    const local = list.childElementCount > 0 && !!page.querySelector('[data-release-current]').textContent.trim();
    if (page.dataset.check === '0') {
        list.setAttribute('aria-busy', 'false');
        return;
    }
    list.setAttribute('aria-busy', 'true');
    const showError = text => {
        message.textContent = text;
        message.classList.remove('d-none');
    };
    try {
        const data = await request(null, 'versions');
        if (!page.isConnected) { pages.delete(page); return; }
        const { offer, versions, csrf } = data;
        if (!versions?.length) throw new Error();
        message.classList.add('d-none');
        install.classList.add('d-none');
        install.onclick = null;
        if (local && !offer && !data.error && page.querySelector('[data-release-current]').textContent.includes(versionName(versions[0].version))) return;
        const current = versions[0].version;
        page.querySelector('[data-release-current]').textContent = versionTitle(current);
        const rows = [];
        const available = offer && csrf && offer.from === current && offer.to > current;
        if (available) {
            rows.push(releaseRow(offer.to, label('Yeni sürüm'), 'bg-primary-subtle text-primary-emphasis', offer.published));
            install.classList.remove('d-none');
            install.onclick = async () => {
                install.disabled = true;
                try { await confirmUpgrade(data); } finally { install.disabled = false; }
            };
        }
        for (const item of versions) {
            const active = item.version === current;
            rows.push(releaseRow(item.version, active ? label('Yüklü') : label('Önceki sürüm'),
                active ? 'bg-success-subtle text-success-emphasis' : 'bg-secondary-subtle text-secondary-emphasis', item.applied));
        }
        rows.slice(1).forEach(row => row.classList.add('border-top'));
        list.replaceChildren(...rows);
        if (data.error) {
            pages.delete(page);
            showError(data.error);
        }
    } catch {
        pages.delete(page);
        if (!page.isConnected) return;
        if (!local) list.replaceChildren();
        showError('Sürümler alınamadı. Lütfen tekrar deneyin.');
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
