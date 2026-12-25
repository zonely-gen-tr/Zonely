(function (window, document) {
    'use strict';
    if (window.ZonelyAccountState) return;
    var epoch = 0;
    var timer;
    var refreshPending = false;
    var channel;
    var profileDirty = false;
    var number = new Intl.NumberFormat('tr-TR', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

    function isDynamic(url) {
        var path = url.pathname.replace(/^\/(?:default|brivn|norix|velux|ovrix|elvyn)(?=\/)/i, '');
        return /^\/(?:profile|products|shop|credit|orders|cosmetics|gold|redemptions|support|server|domain)(?:\/|$)/i.test(path);
    }

    function apply(data) {
        if (!data || data.success !== true || !Number.isFinite(Number(data.credit))) return;
        var credit = Number(data.credit);
        document.querySelectorAll('[data-account-credit]').forEach(function (node) {
            var text = node.textContent;
            node.textContent = /\d/.test(text) ? text.replace(/[+-]?\d[\d.,]*(?:\s\d{3})*/, number.format(credit)) : number.format(credit);
        });
        document.querySelectorAll('[data-user-credit]').forEach(function (node) {
            node.setAttribute('data-user-credit', String(credit));
        });
        window.dispatchEvent(new CustomEvent('zonely:account-state', { detail: { credit: credit, gold: data.gold } }));
    }

    function refreshProfile(requestedEpoch) {
        if (!document.querySelector('.gp-profile-meta')) return Promise.resolve();
        var address = window.location.href;
        return fetch.call(window, address, { credentials: 'same-origin', cache: 'no-store', headers: { 'X-Zonely-SPA': '1', 'Accept': 'text/html' } })
            .then(function(response) { return response.ok ? response.text() : ''; })
            .then(function(html) {
                if (!html || requestedEpoch !== epoch || address !== window.location.href) return;
                var parsed = new DOMParser().parseFromString(html, 'text/html');
                ['.gp-profile-meta', '.gp-role-badges', '.gp-username'].forEach(function(selector) {
                    var current = document.querySelector(selector), fresh = parsed.querySelector(selector);
                    if (!current || !fresh) return;
                    // Cloudflare's initial page decoder does not run on fetched fragments.
                    fresh.querySelectorAll('[data-cfemail]').forEach(function(link) {
                        try {
                            var encoded = link.getAttribute('data-cfemail'), key = parseInt(encoded.slice(0, 2), 16), bytes = [];
                            for (var i = 2; i < encoded.length; i += 2) bytes.push(parseInt(encoded.slice(i, i + 2), 16) ^ key);
                            link.replaceWith(parsed.createTextNode(new TextDecoder().decode(new Uint8Array(bytes))));
                        } catch (_) {}
                    });
                    current.replaceWith(document.importNode(fresh, true));
                });
                var $ = window.jQuery;
                if ($ && $.fn.dataTable && typeof $.fn.dataTable.isDataTable === 'function') {
                    document.querySelectorAll('#zonely_content table').forEach(function(table) {
                        if (!$.fn.dataTable.isDataTable(table)) return;
                        var api = $(table).DataTable(), settings = api.settings && api.settings()[0];
                        if (settings && settings.jqXHR && settings.jqXHR.readyState !== 4) return;
                        if (api.ajax && typeof api.ajax.reload === 'function') api.ajax.reload(null, false);
                    });
                }
            }).catch(function() {});
    }

    function refresh() {
        if (document.visibilityState === 'hidden' || refreshPending) return;
        var url = window.ZonelyScript && window.ZonelyScript.value('navigations_scripts_login_form', 'headerprofile_headerprofilecontroller_url');
        if (!url) return;
        refreshPending = true;
        var requestedEpoch = epoch;
        window.fetch(url, { credentials: 'same-origin', cache: 'no-store' })
            .then(function (response) { return response.ok ? response.json() : null; })
            .then(function (data) {
                if (requestedEpoch !== epoch) return;
                apply(data);
                if (profileDirty) { profileDirty = false; return refreshProfile(requestedEpoch); }
            })
            .catch(function () {})
            .finally(function () {
                refreshPending = false;
                if (requestedEpoch !== epoch) schedule();
            });
    }

    function schedule() {
        window.clearTimeout(timer);
        timer = window.setTimeout(refresh, 100);
    }

    function invalidate(broadcast) {
        epoch++;
        profileDirty = true;
        document.dispatchEvent(new CustomEvent('zonely:account-invalidated'));
        schedule();
        if (broadcast && channel) channel.postMessage('changed');
    }

    function mutation(url, method) {
        if (/^(?:GET|HEAD|OPTIONS)$/i.test(method)) return false;
        try {
            var target = new URL(url, window.location.href);
            return target.origin === window.location.origin && !/presence|typing|heartbeat|visitor|onlineusers/i.test(target.pathname + target.search);
        }
        catch (_) { return false; }
    }

    function successful(data) {
        return data && (data.success === true || data.ok === true || data.status === 'success');
    }

    var fetch = window.fetch;
    window.fetch = function (input, options) {
        var method = (options && options.method) || (input && input.method) || 'GET';
        var url = typeof input === 'string' || input instanceof URL ? String(input) : input.url;
        var changes = mutation(url, method);
        if (changes) invalidate(false);
        return fetch.apply(this, arguments).then(function (response) {
            if (!changes || !response.ok || !/json|text\/(?:plain|html)/i.test(response.headers.get('content-type') || '')) return response;
            return response.clone().json().then(function (data) {
                if (successful(data)) invalidate(true);
                return response;
            }).catch(function () { return response; });
        });
    };

    function installJQuery() {
        var $ = window.jQuery;
        if (!$ || window.__zonelyAccountJQuery) return;
        window.__zonelyAccountJQuery = true;
        $(document).on('ajaxSend.zonelyAccount', function (_, xhr, settings) {
            if (mutation(settings.url, settings.type || 'GET')) invalidate(false);
        }).on('ajaxSuccess.zonelyAccount', function (_, xhr, settings, data) {
            if (!mutation(settings.url, settings.type || 'GET')) return;
            if (typeof data === 'string') { try { data = JSON.parse(data); } catch (_) { return; } }
            if (successful(data)) invalidate(true);
        });
    }

    ['spa:loaded', 'zonely:spa:loaded'].forEach(function (event) {
        document.addEventListener(event, function () { installJQuery(); schedule(); });
    });
    window.addEventListener('focus', function () { invalidate(false); });
    document.addEventListener('visibilitychange', function () { if (!document.hidden) invalidate(false); });
    window.addEventListener('pageshow', function (event) { if (event.persisted) invalidate(false); });
    try {
        channel = new BroadcastChannel('zonely-account');
        channel.onmessage = function () { invalidate(false); };
    } catch (_) {}
    window.ZonelyAccountState = { isDynamic: isDynamic, refresh: schedule, invalidate: invalidate };
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', function () { installJQuery(); schedule(); }, { once: true });
    else { installJQuery(); schedule(); }
})(window, document);
