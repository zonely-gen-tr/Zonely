(() => {
    'use strict';

    let nativeNavigate;
    let assetRequest;
    let navigationVersion = 0;
    const cleanUrls = document.documentElement.hasAttribute('data-panel-clean-urls');

    function adminUrl(value) {
        try {
            const url = new URL(value, location.href);
            if (url.origin !== location.origin || !/^\/admin(?:\/|$)/.test(url.pathname)) return null;
            if (/^\/admin\/logout(?:\/|$)/.test(url.pathname)) return null;
            return url;
        } catch {
            return null;
        }
    }

    function previewUrl(value) {
        const url = adminUrl(value);
        if (!url) return null;
        if (url.searchParams.get('panel') === 'legacy') return null;
        if (cleanUrls) {
            if (url.searchParams.get('panel') === 'bootstrap') url.searchParams.delete('panel');
            if (url.searchParams.get('current') === '1') url.searchParams.delete('current');
        } else {
            url.searchParams.set('panel', 'bootstrap');
            url.searchParams.set('current', '1');
        }
        return url;
    }

    function normalizeLinks(root) {
        for (const link of root.querySelectorAll('a[href*="panel=bootstrap"], a[href*="current=1"]')) {
            const url = previewUrl(link.href);
            if (url && url.href !== link.href) link.href = url.pathname + url.search + url.hash;
        }
    }

    if (cleanUrls) {
        const url = previewUrl(location.href);
        if (url && url.href !== location.href) history.replaceState(history.state, '', url.href);
        document.addEventListener('DOMContentLoaded', () => normalizeLinks(document), { once: true });
        document.addEventListener('spa:loaded', () => normalizeLinks(document.getElementById('zonely_content')));
    }

    async function loadAssets(url) {
        const response = await fetch(url, {
            credentials: 'same-origin',
            cache: 'no-store',
            headers: { 'X-Zonely-Panel-Assets': '1' }
        });
        if (!response.ok || !adminUrl(response.url)) {
            throw new Error('Bootstrap page assets are unavailable');
        }
        const markup = new DOMParser().parseFromString(await response.text(), 'text/html');
        if (!markup.getElementById('zonely-admin-drawer-endpoints') || markup.querySelector('#zonely_content')) {
            throw new Error('Unexpected panel asset response');
        }
        const hints = [];
        for (const source of markup.querySelectorAll('script[src]')) {
            const url = new URL(source.getAttribute('src'), location.href);
            if (url.origin !== location.origin) continue;
            const hint = document.createElement('link');
            hint.rel = 'preload';
            hint.as = 'script';
            hint.href = url.href;
            hints.push(hint);
            document.head.append(hint);
        }
        try {
            await installAssets(markup);
        } finally {
            for (const hint of hints) hint.remove();
        }
    }

    async function installAssets(markup) {
        for (const source of markup.querySelectorAll('link[rel="stylesheet"], script')) {
            const asset = document.createElement(source.localName);
            for (const { name, value } of source.attributes) asset.setAttribute(name, value);
            asset.textContent = source.textContent;
            if (source.localName === 'script' && asset.hasAttribute('src')) {
                asset.async = false;
                await new Promise((resolve, reject) => {
                    asset.onload = resolve;
                    asset.onerror = () => reject(new Error('Could not load ' + asset.src));
                    document.head.append(asset);
                });
            } else {
                document.head.append(asset);
            }
        }
    }

    async function navigate(value, postData, push = true) {
        const url = previewUrl(value);
        if (!url) return false;
        if (window.zonelyConfirmWorkspaceLeave && !await window.zonelyConfirmWorkspaceLeave()) return false;
        const version = ++navigationVersion;
        try {
            if (!nativeNavigate) {
                assetRequest ??= loadAssets(url);
                await assetRequest;
            }
            if (version !== navigationVersion) return false;
            if (!nativeNavigate) throw new Error('Admin page navigation is unavailable');
            return await nativeNavigate(url.href, postData, push);
        } catch {
            if (!nativeNavigate) assetRequest = undefined;
            if (version === navigationVersion && push && !postData && url.href !== location.href) location.assign(url.href);
            return false;
        }
    }

    window.ZonelyBootstrapCurrent = {
        install(callback) {
            nativeNavigate = callback;
            window.zonelyAdminSpaNavigate = navigate;
        },
        owns(url) {
            return Boolean(adminUrl(url.href) && (cleanUrls
                ? url.searchParams.get('panel') !== 'legacy'
                : url.searchParams.get('panel') === 'bootstrap' && url.searchParams.get('current') === '1'));
        },
        swap(target, incoming) {
            window.toastr?.clear();
            for (const key of ['panelPage', 'title', 'path', 'parentPath', 'group', 'breadcrumb']) {
                target.dataset[key] = incoming.dataset[key];
            }
            for (const stylesheet of document.head.querySelectorAll('link[data-bootstrap-route-style]')) {
                if (stylesheet.dataset.bootstrapRouteStyle !== incoming.dataset.parentPath) stylesheet.remove();
            }
            document.body.dataset.panelLayout = incoming.dataset.panelPage;
            const isContent = incoming.dataset.panelPage === 'current-page';
            document.documentElement.toggleAttribute('data-bootstrap-current-content', isContent);
            if (isContent) document.body.id = 'zonely_body';
            else document.body.removeAttribute('id');
        }
    };
    window.zonelyAdminSpaNavigate = navigate;

    window.addEventListener('click', event => {
        const auction = event.target.closest?.('#auctionsButton');
        if (auction && !event.defaultPrevented && event.button === 0) {
            event.preventDefault();
            event.stopImmediatePropagation();
            void navigate('/admin/auctions/servers/create');
            return;
        }
        const order = event.target.closest?.('#drawer_licenses_add_button, .user-product-give[data-id]');
        if (order && !event.defaultPrevented && event.button === 0) {
            let path = '/admin/licenses/create';
            if (order.matches('.user-product-give')) {
                const id = order.dataset.id;
                if (!/^[1-9]\d{0,17}$/.test(id ?? '')) return;
                path = '/admin/users/forms/drawer_licenses_add?user=' + id;
            }
            event.preventDefault();
            event.stopImmediatePropagation();
            void navigate(path);
            return;
        }

        const supportClose = event.target.closest?.('.ze-admin-editor-page #drawer_supports_edit_close');
        if (supportClose) {
            event.preventDefault();
            event.stopImmediatePropagation();
            void navigate('/admin/supports');
            return;
        }

        const ticket = event.target.closest?.('#zonely_content[data-parent-path="/admin/supports"] [data-ze-action="edit"][data-id], #supportsTable .edit-supports[data-id]');
        if (ticket && /^[1-9]\d{0,17}$/.test(ticket.dataset.id)) {
            event.preventDefault();
            event.stopImmediatePropagation();
            void navigate('/admin/supports/ticket/' + ticket.dataset.id);
            return;
        }

        const main = document.querySelector('#zonely_content[data-parent-path="/admin/shop"]');
        if (main && !event.defaultPrevented && event.button === 0 && !event.metaKey && !event.ctrlKey && !event.shiftKey && !event.altKey) {
            const target = event.target.closest?.('#categoriesButton[data-ze-quick-create], [data-ze-proxy-for="categoriesButton"], [data-bs-target="#category_create"], .hierarchy-edit-category, .hierarchy-copy-category, .edit-category, .copy-category, .ze-category-page [data-bs-dismiss="modal"]');
            if (target && main.contains(target)) {
                let path = '/admin/shop/forms/category-create';
                if (target.closest('[data-admin-category-editor]')) path = '/admin/shop';
                else if (target.matches('.hierarchy-edit-category,.edit-category,.hierarchy-copy-category,.copy-category')) {
                    const id = target.dataset.id;
                    if (!/^[1-9]\d{0,17}$/.test(id || '')) return;
                    const action = target.matches('.hierarchy-copy-category,.copy-category') ? 'copy' : 'edit';
                    path = '/admin/shop/forms/category-' + action + '/' + id;
                }
                event.preventDefault();
                event.stopImmediatePropagation();
                void navigate(path);
                return;
            }
        }
    }, true);

    document.addEventListener('click', event => {
        const link = event.target.closest?.('a[href]');
        if (!link || event.defaultPrevented || link.hasAttribute('download')) return;
        const href = link.getAttribute('href');
        if (!href || href.startsWith('#') || link.matches('[data-bs-toggle],[data-bs-dismiss],[data-toggle]')) return;
        const content = document.documentElement.hasAttribute('data-bootstrap-current-content');
        if (!content && !link.hasAttribute('data-panel-link') && !link.closest('[data-panel-sidebar], [data-panel-top-group]')) return;
        const url = previewUrl(link.matches('.theme-builder-back') ? '/admin/graphics' : link.href);
        if (!url) return;
        link.href = url.href;
        if (link.target || link.hasAttribute('data-no-spa') || event.button !== 0 ||
            event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
        event.preventDefault();
        event.stopImmediatePropagation();
        if (url.href !== location.href) void navigate(url.href);
    }, true);

    document.addEventListener('formdata', event => {
        if (location.pathname === '/admin/shopsettings' && event.target.matches('#zonely_content form#settingsForm')) {
            event.formData.set('bootstrapPreview', '1');
        }
        if (event.target.matches('#zonely_content [data-admin-category-editor] form')) {
            event.formData.set('bootstrapProducts', '1');
        }
    }, true);

    document.addEventListener('error', event => {
        const image = event.target;
        if (!image.matches?.('#widgets_table .widget-account-avatar > img')) return;
        const fallback = '/Files/Assets/media/svg/avatars/blank.svg';
        if (image.getAttribute('src') !== fallback) image.src = fallback;
    }, true);

    document.addEventListener('DOMContentLoaded', () => {
        const content = document.getElementById('zonely_content');
        const breadcrumb = document.querySelector('.za-breadcrumb');
        if (!content || !breadcrumb) return;
        let toolbarBack = null;

        function positionDrawerBack() {
            if (toolbarBack && !content.contains(toolbarBack.owner)) {
                toolbarBack.button.remove();
                toolbarBack = null;
            }
            const button = content.querySelector('.ze-admin-editor-page .ze-editor-back');
            if (!button) return;
            if (toolbarBack) toolbarBack.button.remove();
            toolbarBack = { owner: button.closest('.ze-admin-editor-page'), button };
            breadcrumb.prepend(button);
        }

        new MutationObserver(positionDrawerBack).observe(content, {
            childList: true,
            attributes: true,
            attributeFilter: ['data-admin-ajax-editor-open']
        });
        positionDrawerBack();
    }, { once: true });

    window.addEventListener('popstate', () => {
        const url = new URL(location.href);
        if (!window.ZonelyBootstrapCurrent.owns(url) || window.zonelyHandleAjaxEditorHistory?.()) return;
        void navigate(url.href, null, false);
    });
})();
