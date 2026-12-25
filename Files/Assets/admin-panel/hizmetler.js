(() => {
    'use strict';
    if (window.zonelyPanelForms) return;
    window.zonelyPanelForms = true;
    const endpoint = '/Files/Controllers/ControllersAll.php?main=LocalServices&container=Manage';
    const pending = new WeakMap();

    function message(box, text, ok = false) {
        const status = box.querySelector('[data-panel-status]');
        status.className = 'alert py-2 mt-3 ' + (ok ? 'alert-success' : 'alert-danger');
        status.textContent = text;
        status.hidden = false;
        status.scrollIntoView({block:'nearest'});
    }
    async function render(box, form, button) {
        if (pending.has(box)) return;
        const panel = box.dataset.servicePanel;
        const body = box.querySelector('[data-panel-body]');
        const status = box.querySelector('[data-panel-status]');
        status.hidden = true;
        const request = new AbortController();
        pending.set(box, request);
        box.setAttribute('aria-busy', 'true');
        try {
            const fields = form ? new URLSearchParams(new FormData(form)) : null;
            if (form) {
                fields.set('action', button?.value || 'save');
                for (const b of box.querySelectorAll('button[name="action"]')) b.disabled = true;
            }
            request.checking = fields?.get('action') === 'connection_check';
            const response = await fetch(endpoint, {
                headers: {'X-Zonely-Panel':panel},
                credentials:'same-origin', cache:'no-store', redirect:'error',
                method: form ? 'POST' : 'GET', body: fields, signal:request.signal
            });
            const type = response.headers.get('content-type') || '';
            if (!response.ok) {
                if (type.includes('application/json')) throw Error((await response.json()).message);
                if (response.status === 403) throw Error('Bu işlem için yetki veya geçerli bir oturum gerekiyor.');
                throw Error('İşlem tamamlanamadı.');
            }
            if (fields?.get('action') === 'connection_check') {
                if (!type.includes('application/json')) throw Error('Bağlantı doğrulanamadı.');
                const result = await response.json();
                if (result.ok !== true) throw Error('Bağlantı doğrulanamadı.');
                if (!request.signal.aborted) message(box, result.message, true);
                return;
            }
            if (response.headers.get('X-Zonely-Panel') !== panel) throw Error('Oturumunuzu yenileyin.');
            const html = await response.text();
            if (request.signal.aborted) return;
            body.innerHTML = html;
            if (form) {
                const review = body.querySelector('#sftp-review');
                if (review) review.scrollIntoView({block:'nearest'});
                else box.scrollTop = 0;
                if (fields.get('action') === 'save') {
                    if (panel === 'minigame') {
                        const address = body.querySelector('input[name="game"]')?.value || '';
                        box.dispatchEvent(new CustomEvent('zonely:gateway-saved', {detail:address}));
                    }
                    if (['toplanti','waf'].includes(panel)) box.dataset.refresh = '1';
                }
            }
        } catch (err) {
            if (request.signal.aborted) return;
            if (!form) { body.textContent = ''; delete box.dataset.fetched; }
            message(box, err instanceof TypeError ? 'Bağlantı kurulamadı.' : err.message);
        } finally {
            if (pending.get(box) === request) {
                pending.delete(box);
                box.removeAttribute('aria-busy');
                for (const b of box.querySelectorAll('button[name="action"]')) b.disabled = false;
            }
        }
    }
    document.addEventListener('input', event => {
        const box = event.target.closest?.('[data-service-panel]');
        if (!box) return;
        box.querySelector('[data-panel-status]').hidden = true;
        const request = pending.get(box);
        if (request?.checking) request.abort();
    });
    document.addEventListener('zonely:minigame-settings', event => {
        const box = event.target;
        if (!box.matches?.('[data-mg-gateway]') || box.dataset.fetched) return;
        box.dataset.fetched = '1';
        render(box);
    });
    document.addEventListener('zonely:afk-installer', event => {
        const box = event.target;
        if (!box.matches?.('[data-afk-installer]') || box.dataset.fetched) return;
        box.dataset.fetched = '1';
        render(box);
    });
    function showPanel(event) {
        if (!event.target.matches?.('.modal')) return;
        const box = event.target.querySelector('[data-service-panel]');
        if (box && !box.dataset.fetched) {
            box.dataset.fetched = '1';
            render(box);
        }
    }
    document.addEventListener('show.bs.modal', showPanel, true);
    document.addEventListener('shown.bs.modal', showPanel, true);
    document.addEventListener('hidden.bs.modal', event => {
        if (!event.target.matches?.('.modal')) return;
        const box = event.target.querySelector('[data-service-panel]');
        if (!box) return;
        delete box.dataset.fetched;
        pending.get(box)?.abort();
        pending.delete(box);
        box.querySelector('[data-panel-body]').innerHTML = '<div class="d-flex justify-content-center py-4" aria-hidden="true"><span class="spinner-border spinner-border-sm text-muted"></span></div>';
        box.querySelector('[data-panel-status]').hidden = true;
        if (box.dataset.refresh === '1') location.reload();
    }, true);
    for (const dialog of document.querySelectorAll('.modal.show')) showPanel({target:dialog});
    document.addEventListener('submit', event => {
        const form = event.target;
        const box = form.closest('[data-service-panel]');
        if (!box) return;
        event.preventDefault();
        event.stopImmediatePropagation();
        render(box, form, event.submitter);
    }, true);
})();
