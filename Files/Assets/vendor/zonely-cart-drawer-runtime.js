(function (window, document, $) {
    'use strict';

    if (window.ZonelyCartDrawerRuntime) {
        return;
    }

    var activeRequest = null;

    function debugWarn() {
        if (window.ZonelyDebug === true && window.console && typeof window.console.warn === 'function') {
            window.console.warn.apply(window.console, arguments);
        }
    }

    function ensureContainer() {
        var container = document.getElementById('cart-container');
        if (container) {
            return container;
        }

        container = document.createElement('div');
        container.id = 'cart-container';
        (document.body || document.documentElement).appendChild(container);
        return container;
    }

    function refreshDrawer(container) {
        try {
            if (typeof window.refreshDynamicContent === 'function') {
                window.refreshDynamicContent();
            }
        } catch (error) {
            debugWarn('[ZonelyCart] Dynamic refresh failed:', error);
        }

        try {
            if (typeof window.zonelyRefreshInjectedDrawer === 'function') {
                window.zonelyRefreshInjectedDrawer(container, true);
            } else if (window.KTDrawer && typeof window.KTDrawer.createInstances === 'function') {
                window.KTDrawer.createInstances(container);
                var drawerElement =
                    document.getElementById('drawer_carts_view') ||
                    container.querySelector('[data-zonely-drawer="true"]');
                var drawer =
                    drawerElement && typeof window.KTDrawer.getInstance === 'function'
                        ? window.KTDrawer.getInstance(drawerElement)
                        : null;

                if (drawer && typeof drawer.show === 'function') {
                    drawer.show();
                }
            }
        } catch (error) {
            debugWarn('[ZonelyCart] Drawer init failed:', error);
        }

        try {
            if (typeof window.zonelySafeFeatherRefresh === 'function') {
                window.zonelySafeFeatherRefresh(container);
            } else if (window.feather && typeof window.feather.replace === 'function') {
                window.feather.replace({ 'stroke-width': 1.8 });
            }
        } catch (error) {
            debugWarn('[ZonelyCart] Icon refresh failed:', error);
        }
    }

    function executeScripts(scripts, index, done) {
        if (index >= scripts.length) {
            done();
            return;
        }

        var source = scripts[index];
        var src = source.getAttribute('src');

        if (src) {
            if (/feather-icons/i.test(src) && window.feather) {
                executeScripts(scripts, index + 1, done);
                return;
            }

            var external = document.createElement('script');
            Array.prototype.forEach.call(source.attributes || [], function (attr) {
                if (attr.name.toLowerCase() !== 'src') {
                    external.setAttribute(attr.name, attr.value);
                }
            });
            external.async = false;
            external.src = src;
            external.onload = function () {
                external.remove();
                executeScripts(scripts, index + 1, done);
            };
            external.onerror = function () {
                debugWarn('[ZonelyCart] Runtime script failed:', src);
                external.remove();
                executeScripts(scripts, index + 1, done);
            };
            (document.head || document.documentElement).appendChild(external);
            return;
        }

        var code = source.textContent || source.innerText || '';
        if (code.trim()) {
            var inline = document.createElement('script');
            Array.prototype.forEach.call(source.attributes || [], function (attr) {
                inline.setAttribute(attr.name, attr.value);
            });
            inline.text = code;
            (document.head || document.documentElement).appendChild(inline);
            inline.remove();
        }

        executeScripts(scripts, index + 1, done);
    }

    function mount(response) {
        if (typeof response !== 'string') {
            throw new Error('Cart endpoint must return drawer HTML.');
        }
        var staging = document.createElement('div');
        staging.innerHTML = response;
        if (!staging.querySelector('#drawer_carts_view, [data-zonely-drawer="true"]')) {
            throw new Error('Cart response does not contain a drawer.');
        }
        var container = ensureContainer();

        var scripts = Array.prototype.slice.call(staging.querySelectorAll('script'));
        scripts.forEach(function (script) {
            if (script.parentNode) {
                script.parentNode.removeChild(script);
            }
        });

        container.innerHTML = '';
        Array.prototype.slice.call(staging.childNodes).forEach(function (node) {
            container.appendChild(node);
        });

        executeScripts(scripts, 0, function () {
            refreshDrawer(container);

            var count = container.querySelectorAll('.zc-item, .cart-item').length;
            document.querySelectorAll('.cart-count').forEach(function (node) {
                node.textContent = String(count);
            });

            try {
                document.dispatchEvent(new CustomEvent('zonely:cart:loaded', {
                    detail: { container: container, count: count }
                }));
            } catch (error) {}
        });

        return container;
    }

    function open(endpoint, options) {
        options = options || {};
        endpoint = String(endpoint || '').trim();

        if (!$ || !endpoint) {
            debugWarn('[ZonelyCart] Cart runtime requires jQuery and a cart endpoint.');
            return null;
        }

        if (activeRequest && activeRequest.readyState !== 4) {
            activeRequest.abort();
        }

        function reportError(status) {
            if (window.toastr && typeof window.toastr.error === 'function' && options.errorMessage) {
                window.toastr.error(options.errorMessage);
            }
            document.dispatchEvent(new CustomEvent('zonely:cart:error', {
                detail: { status: status || 0 }
            }));
        }

        activeRequest = $.ajax({
            url: endpoint,
            type: 'GET',
            cache: false
        }).done(function (response) {
            try {
                mount(response);
            } catch (error) {
                debugWarn('[ZonelyCart] Invalid cart response:', error);
                reportError(200);
            }
        }).fail(function (xhr, status) {
            if (status === 'abort') {
                return;
            }

            debugWarn('[ZonelyCart] Cart request failed:', xhr && xhr.status, xhr && xhr.responseText);

            reportError(xhr && xhr.status);
        });

        return activeRequest;
    }

    window.ZonelyCartDrawerRuntime = {
        open: open,
        mount: mount
    };
})(window, document, window.jQuery);
