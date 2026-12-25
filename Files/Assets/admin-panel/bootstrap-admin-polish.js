(() => {
    'use strict';

    const openError = document.currentScript.dataset.openError;
    let auctionForm;
    let openingAuction = false;

    async function openAuctionForm(button) {
        if (openingAuction || auctionForm) return;
        openingAuction = true;
        button.disabled = true;
        window.NProgress?.start?.();
        try {
            const url = new URL('/admin/auctions/servers/create', location.href);
            const preview = new URL(location.href).searchParams;
            if (preview.get('panel') === 'bootstrap') {
                url.searchParams.set('panel', 'bootstrap');
                if (preview.has('current')) url.searchParams.set('current', preview.get('current'));
            }
            const response = await fetch(url, { headers: { 'X-Zonely-Panel': '1' } });
            if (!response.ok || response.headers.get('X-Zonely-Panel') !== 'bootstrap') throw new Error();
            const markup = new DOMParser().parseFromString(await response.text(), 'text/html');
            if (!button.isConnected) return;
            const source = markup.querySelector('.za-auction-server-page form#categoryAddForm');
            if (!source || !window.bootstrap?.Modal || !window.ZonelyAdminFormSubmit) throw new Error();

            const form = document.importNode(source, true);
            const dialog = form.querySelector('.modal');
            form.dataset.zaAuctionCreate = '';
            dialog.dataset.zeCategoryQuickCreate = '';
            document.body.append(form);
            auctionForm = form;
            const modal = window.bootstrap.Modal.getOrCreateInstance(dialog);
            dialog.addEventListener('hidden.bs.modal', () => {
                for (const editor of [...(window.FroalaEditor?.INSTANCES || [])]) {
                    if (form.contains(editor.el)) editor.destroy();
                }
                modal.dispose();
                form.remove();
                auctionForm = undefined;
                if (button.isConnected) button.focus();
            }, { once: true });
            const showInGame = form.querySelector('#zonelyShowInGame');
            showInGame.addEventListener('change', () => {
                form.querySelector('#zonelyContent').style.display = showInGame.checked ? '' : 'none';
            });
            window.ZonelyAdminCategoryForms?.bindIconSelect(dialog, form.querySelector('#zonelyIconSelect'));
            window.ZonelyAdminFormSubmit(form, {
                url: '/Files/Controllers/ControllersAll.php?main=Auctions&container=AuctionsServersAddController',
                saved: () => modal.hide()
            });
            window.feather?.replace?.();
            window.zonelyImageEnhancerRefresh?.(form, true);
            dialog.addEventListener('shown.bs.modal', () => window.zonelyBootFroalaEditors?.(form, true), { once: true });
            modal.show();
        } catch {
            if (auctionForm && !auctionForm.querySelector('.modal.show')) {
                auctionForm.remove();
                auctionForm = undefined;
            }
            if (button.isConnected) {
                if (window.toastr) window.toastr.error(openError);
                else window.alert(openError);
            }
        } finally {
            openingAuction = false;
            button.disabled = false;
            window.NProgress?.done?.();
        }
    }

    window.addEventListener('click', event => {
        const mailItem = event.target.closest?.('[data-panel-group="mail"] .gm-nav-link');
        const mailDetail = document.querySelector('#zonely_content[data-admin-ajax-editor-open] #drawer_google_mail_message.drawer-on');
        if (mailItem && mailDetail) {
            window.KTDrawer?.getInstance(mailDetail)?.hide();
            window.ZonelyUIComponents?.scroll.reset();
        }
        const button = event.target.closest?.('#auctionsButton');
        if (!button?.closest('#zonely_content[data-parent-path="/admin/auctions"]')) return;
        event.preventDefault();
        event.stopImmediatePropagation();
        void openAuctionForm(button);
    }, true);

    const openRouteMenu = '#zonely_content .za-route-actions[open]';
    document.addEventListener('click', event => {
        for (const menu of document.querySelectorAll(openRouteMenu)) {
            if (!menu.contains(event.target)) menu.open = false;
        }
    });
    document.addEventListener('keydown', event => {
        if (event.key !== 'Escape') return;
        const menu = document.querySelector(openRouteMenu);
        if (!menu) return;
        menu.open = false;
        if (menu.contains(document.activeElement)) menu.querySelector('summary')?.focus();
    });
    document.addEventListener('admin:spa:loaded', () => window.ZonelyUIComponents?.scroll.reset());

    document.addEventListener('shown.bs.tab', event => {
        const target = event.target.dataset.bsTarget;
        if (!target?.startsWith('#googleMail')) return;
        const pane = document.getElementById(target.slice(1));
        if (!pane?.closest('#googleMailApp')) return;
        const editorPane = pane.id === 'googleMailTemplatesPane'
            ? pane.querySelector('#googleMailTemplatesTabContent > .tab-pane.active')
            : pane;
        if (editorPane) void window.zonelyBootFroalaEditors?.(editorPane, true);
    });

    function alignSearch(root) {
        const table = root.querySelector('[data-cc-submissions-table]');
        const controls = root.querySelector('[data-cc-status-filter]')?.parentElement;
        const search = table?.closest('.cc-panel-body')?.querySelector('.ze-search-expand');
        if (controls && search) {
            const originalControls = search.parentElement;
            controls.classList.add('za-creator-search-tools');
            controls.append(search);
            if (!originalControls.children.length && originalControls.matches('.dt-search, .dataTables_filter')) {
                originalControls.hidden = true;
            }
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        const root = document.querySelector('#zonely_content');
        if (!root) return;
        alignSearch(root);
        new MutationObserver(() => alignSearch(root)).observe(root, { childList: true, subtree: true });
    });
})();
