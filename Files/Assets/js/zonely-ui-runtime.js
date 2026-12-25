(function (window, document) {
    'use strict';

    if (window.ZonelyUIRuntime && window.ZonelyUIRuntime.version) return;

    var VERSION = '2026.11.26.5';
    var viewOverlays = new Map();
    var runtime = {
        version: VERSION,
        installJQuery: installJQueryPlugins
    };
    window.ZonelyUIRuntime = runtime;

    if (!window.history.state?.path) {
        var location = window.location;
        try {
            window.history.replaceState(Object.assign({}, window.history.state, {
                path: location.pathname + location.search + location.hash
            }), '');
        } catch (error) {}
    }

    function viewRoot() {
        return document.getElementById('zonely_content');
    }

    function rememberOverlay(element, instance, owner) {
        var root = viewRoot();
        if (root && root.contains(element)) {
            viewOverlays.set(element, { instance: instance, owner: owner });
        }
    }

    function closeViewOverlays(scope, detachedOnly) {
        viewOverlays.forEach(function (record, element) {
            if (detachedOnly ? record.owner.isConnected : scope?.contains && !scope.contains(record.owner)) return;
            record.instance.hide();
            if (!element.classList.contains('show') || !element.isConnected) viewOverlays.delete(element);
        });
    }

    function findOverlay(key) {
        if (!key) return null;
        var root = viewRoot();
        var overlays = Array.from(document.querySelectorAll('[data-zonely-overlay]'));
        var matches = function (element) { return element.getAttribute('data-zonely-overlay') === key; };
        return overlays.find(function (element) { return root && root.contains(element) && matches(element); })
            || overlays.find(matches)
            || document.getElementById(key.replace(/^#/, ''));
    }

    function overlayControl(panel) {
        if (panel?.classList.contains('offcanvas')) return window.bootstrap?.Offcanvas;
        if (panel?.classList.contains('modal')) return window.bootstrap?.Modal;
    }

    function openOverlay(key, trigger) {
        var panel = findOverlay(key);
        var control = overlayControl(panel);
        if (!control) return null;
        if (trigger && !panel.classList.contains('show')) {
            var eventType = panel.classList.contains('offcanvas') ? 'hidden.bs.offcanvas' : 'hidden.bs.modal';
            panel.addEventListener(eventType, function () {
                if (trigger.isConnected) trigger.focus({ preventScroll: true });
            }, { once: true });
        }
        control.getOrCreateInstance(panel).show(trigger);
        return panel;
    }

    function closeOverlay(key) {
        var panel = findOverlay(key);
        overlayControl(panel)?.getInstance(panel)?.hide();
    }

    function notify(detail) {
        if (!detail || !window.Swal?.fire) return null;
        var title = String(detail.title ?? '');
        var type = ['success', 'info', 'warning', 'error', 'question'].includes(detail.type) ? detail.type : 'info';
        return window.Swal.fire({
            toast: true, position: 'top-end', icon: type, titleText: title,
            text: String(detail.message ?? ''), showConfirmButton: false, timer: 3500
        });
    }

    runtime.openOverlay = openOverlay;
    runtime.closeOverlay = closeOverlay;
    runtime.notify = notify;
    document.addEventListener('click', function (event) {
        var trigger = event.target?.closest?.('[data-zonely-open]');
        if (!trigger || trigger.hasAttribute('data-bs-toggle') || event.defaultPrevented ||
            event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
        if (openOverlay(trigger.dataset.zonelyOpen, trigger)) event.preventDefault();
    });
    document.addEventListener('zonely:notify', function (event) { notify(event.detail); });
    document.addEventListener('spa:before-swap', function (event) {
        closeViewOverlays(event.detail?.target || viewRoot(), false);
    });

    function toElement(value) {
        if (!value) return null;
        if (value.nodeType === 1 || value === document || value === window) return value;
        if (value.jquery && value[0]) return value[0];
        if (typeof value === 'string') {
            try { return document.querySelector(value); } catch (e) { return null; }
        }
        return null;
    }

    function arrayFrom(value) {
        if (!value) return [];
        if (typeof value === 'string') {
            try { return Array.prototype.slice.call(document.querySelectorAll(value)); } catch (e) { return []; }
        }
        if (value.nodeType === 1 || value === document) return [value];
        try { return Array.prototype.slice.call(value); } catch (e) { return []; }
    }

    function emit(element, name, detail, cancelable) {
        if (!element) return { defaultPrevented: false };
        var nativeEvent;
        try {
            nativeEvent = new CustomEvent(name, {
                bubbles: true,
                cancelable: cancelable !== false,
                detail: detail || null
            });
            element.dispatchEvent(nativeEvent);
        } catch (e) {
            nativeEvent = { defaultPrevented: false };
        }

        if (window.jQuery && window.jQuery.Event) {
            try {
                var jqEvent = window.jQuery.Event(name);
                jqEvent.detail = detail || null;
                window.jQuery(element).trigger(jqEvent, [detail || null]);
                if (jqEvent.isDefaultPrevented && jqEvent.isDefaultPrevented() && nativeEvent.preventDefault) {
                    nativeEvent.preventDefault();
                }
            } catch (e2) {}
        }
        return nativeEvent;
    }

    function safeCall(fn, scope, args) {
        if (typeof fn !== 'function') return undefined;
        try { return fn.apply(scope || null, args || []); } catch (e) {
            if (window.console && console.error) console.error('[Zonely UI]', e);
            return undefined;
        }
    }

    function escapeHtml(value) {
        return String(value == null ? '' : value)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    (function installLozad() {
        function loadElement(el, options) {
            if (!el || el.getAttribute('data-loaded') === 'true') return;

            var src = el.getAttribute('data-src');
            var srcset = el.getAttribute('data-srcset');
            var poster = el.getAttribute('data-poster');
            var background = el.getAttribute('data-background-image') || el.getAttribute('data-background-image-set');

            if (src) el.setAttribute('src', src);
            if (srcset) el.setAttribute('srcset', srcset);
            if (poster) el.setAttribute('poster', poster);
            if (background) {
                if (/^url\(/i.test(background) || /image-set\(/i.test(background)) el.style.backgroundImage = background;
                else el.style.backgroundImage = 'url("' + String(background).replace(/"/g, '\\"') + '")';
            }

            if (el.tagName === 'PICTURE') {
                arrayFrom(el.querySelectorAll('source[data-srcset]')).forEach(function (source) {
                    source.setAttribute('srcset', source.getAttribute('data-srcset'));
                });
            }

            el.setAttribute('data-loaded', 'true');
            if (options && typeof options.loaded === 'function') safeCall(options.loaded, null, [el]);
        }

        window.lozad = function (selector, options) {
            options = options || {};
            var nodes = selector ? arrayFrom(selector) : arrayFrom('.lozad');
            var observer = null;

            function observe() {
                nodes = selector ? arrayFrom(selector) : arrayFrom('.lozad');
                if (!('IntersectionObserver' in window)) {
                    nodes.forEach(function (el) { loadElement(el, options); });
                    return api;
                }
                if (observer) observer.disconnect();
                observer = new IntersectionObserver(function (entries) {
                    entries.forEach(function (entry) {
                        if (!entry.isIntersecting && entry.intersectionRatio <= 0) return;
                        loadElement(entry.target, options);
                        if (observer) observer.unobserve(entry.target);
                    });
                }, {
                    root: options.root || null,
                    rootMargin: options.rootMargin || '0px',
                    threshold: options.threshold == null ? 0 : options.threshold
                });
                nodes.forEach(function (el) {
                    if (el && el.getAttribute('data-loaded') !== 'true') observer.observe(el);
                });
                return api;
            }

            var api = {
                observe: observe,
                triggerLoad: function (el) { loadElement(el, options); return api; },
                observer: observer
            };
            return api;
        };
        window.lozad.__zonelyLite = true;
    })();

    (function installFeather() {
        var iconPaths = {
            'activity':'<polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/>',
            'alert-triangle':'<path d="M10.3 2.9 1.8 17a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 2.9a2 2 0 0 0-3.4 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/>',
            'arrow-down':'<line x1="12" y1="5" x2="12" y2="19"/><polyline points="19 12 12 19 5 12"/>',
            'arrow-left':'<line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/>',
            'arrow-right':'<line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/>',
            'arrow-up':'<line x1="12" y1="19" x2="12" y2="5"/><polyline points="5 12 12 5 19 12"/>',
            'at-sign':'<circle cx="12" cy="12" r="4"/><path d="M16 8v5a3 3 0 0 0 6 0v-1a10 10 0 1 0-4 8"/>',
            'award':'<circle cx="12" cy="8" r="7"/><polyline points="8.2 13.9 7 23 12 20 17 23 15.8 13.9"/>',
            'bar-chart-2':'<line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/>',
            'bell':'<path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/><path d="M13.7 21a2 2 0 0 1-3.4 0"/>',
            'book-open':'<path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/>',
            'calendar':'<rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>',
            'check':'<polyline points="20 6 9 17 4 12"/>',
            'check-circle':'<path d="M22 11.1V12a10 10 0 1 1-5.9-9.1"/><polyline points="22 4 12 14.01 9 11.01"/>',
            'chevron-down':'<polyline points="6 9 12 15 18 9"/>',
            'chevron-left':'<polyline points="15 18 9 12 15 6"/>',
            'chevron-right':'<polyline points="9 18 15 12 9 6"/>',
            'clock':'<circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>',
            'compass':'<circle cx="12" cy="12" r="10"/><polygon points="16.2 7.8 14 14 7.8 16.2 10 10"/>',
            'credit-card':'<rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/>',
            'download':'<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/>',
            'edit-3':'<path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4z"/>',
            'eye':'<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8S1 12 1 12z"/><circle cx="12" cy="12" r="3"/>',
            'file-text':'<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/>',
            'gamepad':'<path d="M6 12h4m-2-2v4"/><circle cx="16" cy="11" r="1"/><circle cx="18" cy="14" r="1"/><path d="M7 5h10a5 5 0 0 1 4.7 6.7l-1.5 4.5a2.5 2.5 0 0 1-4.1 1l-1.6-1.5h-5L8 17.2a2.5 2.5 0 0 1-4.1-1l-1.5-4.5A5 5 0 0 1 7 5z"/>',
            'gift':'<polyline points="20 12 20 22 4 22 4 12"/><rect x="2" y="7" width="20" height="5"/><line x1="12" y1="22" x2="12" y2="7"/><path d="M12 7H7.5A2.5 2.5 0 1 1 10 4.5L12 7zm0 0h4.5A2.5 2.5 0 1 0 14 4.5L12 7z"/>',
            'globe':'<circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>',
            'grid':'<rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/>',
            'hash':'<line x1="4" y1="9" x2="20" y2="9"/><line x1="4" y1="15" x2="20" y2="15"/><line x1="10" y1="3" x2="8" y2="21"/><line x1="16" y1="3" x2="14" y2="21"/>',
            'heart':'<path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.6l-1-1a5.5 5.5 0 0 0-7.8 7.8l1 1L12 21l7.8-7.6 1-1a5.5 5.5 0 0 0 0-7.8z"/>',
            'home':'<path d="M3 11 12 3l9 8v9a2 2 0 0 1-2 2h-5v-7h-4v7H5a2 2 0 0 1-2-2z"/>',
            'image':'<rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/>',
            'inbox':'<polyline points="22 12 16 12 14 15 10 15 8 12 2 12"/><path d="M5.5 5h13L22 12v7a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2v-7z"/>',
            'info':'<circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/>',
            'key':'<circle cx="7.5" cy="15.5" r="5.5"/><path d="m21 2-9.6 9.6M15 5l4 4M18 2l4 4"/>',
            'layers':'<polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/>',
            'lock':'<rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>',
            'log-in':'<path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/>',
            'mail':'<path d="M4 4h16a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2z"/><polyline points="22 6 12 13 2 6"/>',
            'menu':'<line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/>',
            'message-circle':'<path d="M21 11.5a8.4 8.4 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.4 8.4 0 0 1-3.8-.9L3 21l1.9-5.7A8.4 8.4 0 0 1 4 11.5a8.5 8.5 0 0 1 4.7-7.6A8.4 8.4 0 0 1 12.5 3h.5a8.5 8.5 0 0 1 8 8z"/>',
            'message-square':'<path d="M21 15a4 4 0 0 1-4 4H8l-5 3V7a4 4 0 0 1 4-4h10a4 4 0 0 1 4 4z"/>',
            'mic-off':'<line x1="1" y1="1" x2="23" y2="23"/><path d="M9 9v3a3 3 0 0 0 5.1 2.1M15 9.3V5a3 3 0 0 0-5.7-1.3M17 16.9A7 7 0 0 1 5 12v-2m14 0v2a7 7 0 0 1-.6 2.8M12 19v4m-4 0h8"/>',
            'monitor':'<rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/>',
            'moon':'<path d="M21 12.8A9 9 0 1 1 11.2 3 7 7 0 0 0 21 12.8z"/>',
            'package':'<path d="m16.5 9.4-9-5.2"/><path d="M21 16V8a2 2 0 0 0-1-1.7l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.7l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.3 7 12 12 20.7 7"/><line x1="12" y1="22" x2="12" y2="12"/>',
            'play':'<polygon points="5 3 19 12 5 21 5 3"/>',
            'play-circle':'<circle cx="12" cy="12" r="10"/><polygon points="10 8 16 12 10 16 10 8"/>',
            'plus':'<line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>',
            'plus-circle':'<circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/>',
            'search':'<circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>',
            'send':'<line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/>',
            'server':'<rect x="2" y="2" width="20" height="8" rx="2"/><rect x="2" y="14" width="20" height="8" rx="2"/><line x1="6" y1="6" x2="6.01" y2="6"/><line x1="6" y1="18" x2="6.01" y2="18"/>',
            'shopping-bag':'<path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/>',
            'shopping-cart':'<circle cx="9" cy="20" r="1"/><circle cx="20" cy="20" r="1"/><path d="M1 1h4l2.7 13.4a2 2 0 0 0 2 1.6h9.7a2 2 0 0 0 2-1.6L23 6H6"/>',
            'slash':'<circle cx="12" cy="12" r="10"/><line x1="4.9" y1="4.9" x2="19.1" y2="19.1"/>',
            'star':'<polygon points="12 2 15.1 8.3 22 9.3 17 14.1 18.2 21 12 17.8 5.8 21 7 14.1 2 9.3 8.9 8.3 12 2"/>',
            'sun':'<circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.2" y1="4.2" x2="5.6" y2="5.6"/><line x1="18.4" y1="18.4" x2="19.8" y2="19.8"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.2" y1="19.8" x2="5.6" y2="18.4"/><line x1="18.4" y1="5.6" x2="19.8" y2="4.2"/>',
            'terminal':'<polyline points="4 17 10 11 4 5"/><line x1="12" y1="19" x2="20" y2="19"/>',
            'thumbs-down':'<path d="M10 15v4a3 3 0 0 0 3 3l4-9V2H6.7a2 2 0 0 0-2 1.7L3.3 12a2 2 0 0 0 2 2.3H10z"/><path d="M17 2h2.7a2 2 0 0 1 2 2v7a2 2 0 0 1-2 2H17"/>',
            'thumbs-up':'<path d="M14 9V5a3 3 0 0 0-3-3l-4 9v11h10.3a2 2 0 0 0 2-1.7l1.4-8A2 2 0 0 0 18.7 9H14z"/><path d="M7 22H4a2 2 0 0 1-2-2v-7a2 2 0 0 1 2-2h3"/>',
            'tool':'<path d="M14.7 6.3a4 4 0 0 0-5-5L7 4 4 1a4 4 0 0 0 5 5L2 13a2.8 2.8 0 1 0 4 4l7-7a4 4 0 0 0 5-5L15 8z"/>',
            'trash-2':'<polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/>',
            'upload':'<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/>',
            'user':'<path d="M20 21a8 8 0 0 0-16 0"/><circle cx="12" cy="7" r="4"/>',
            'user-check':'<path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><polyline points="17 11 19 13 23 9"/>',
            'user-plus':'<path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="19" y1="8" x2="19" y2="14"/><line x1="22" y1="11" x2="16" y2="11"/>',
            'users':'<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.9M16 3.1a4 4 0 0 1 0 7.8"/>',
            'video':'<polygon points="23 7 16 12 23 17 23 7"/><rect x="1" y="5" width="15" height="14" rx="2"/>',
            'x':'<line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>',
            'youtube':'<path d="M22.5 6.4a2.8 2.8 0 0 0-2-2C18.7 4 12 4 12 4s-6.7 0-8.5.4a2.8 2.8 0 0 0-2 2A29 29 0 0 0 1 12a29 29 0 0 0 .5 5.6 2.8 2.8 0 0 0 2 2C5.3 20 12 20 12 20s6.7 0 8.5-.4a2.8 2.8 0 0 0 2-2A29 29 0 0 0 23 12a29 29 0 0 0-.5-5.6z"/><polygon points="10 15 16 12 10 9 10 15"/>',
            'zap':'<polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/>',
            'zoom-in':'<circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/><line x1="11" y1="8" x2="11" y2="14"/><line x1="8" y1="11" x2="14" y2="11"/>'
        };
        Object.assign(iconPaths, {"activity":"<polyline points=\"22 12 18 12 15 21 9 3 6 12 2 12\"></polyline>","airplay":"<path d=\"M5 17H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2h-1\"></path><polygon points=\"12 15 17 21 7 21 12 15\"></polygon>","alert-circle":"<circle cx=\"12\" cy=\"12\" r=\"10\"></circle><line x1=\"12\" y1=\"8\" x2=\"12\" y2=\"12\"></line><line x1=\"12\" y1=\"16\" x2=\"12.01\" y2=\"16\"></line>","alert-octagon":"<polygon points=\"7.86 2 16.14 2 22 7.86 22 16.14 16.14 22 7.86 22 2 16.14 2 7.86 7.86 2\"></polygon><line x1=\"12\" y1=\"8\" x2=\"12\" y2=\"12\"></line><line x1=\"12\" y1=\"16\" x2=\"12.01\" y2=\"16\"></line>","alert-triangle":"<path d=\"M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z\"></path><line x1=\"12\" y1=\"9\" x2=\"12\" y2=\"13\"></line><line x1=\"12\" y1=\"17\" x2=\"12.01\" y2=\"17\"></line>","align-center":"<line x1=\"18\" y1=\"10\" x2=\"6\" y2=\"10\"></line><line x1=\"21\" y1=\"6\" x2=\"3\" y2=\"6\"></line><line x1=\"21\" y1=\"14\" x2=\"3\" y2=\"14\"></line><line x1=\"18\" y1=\"18\" x2=\"6\" y2=\"18\"></line>","align-justify":"<line x1=\"21\" y1=\"10\" x2=\"3\" y2=\"10\"></line><line x1=\"21\" y1=\"6\" x2=\"3\" y2=\"6\"></line><line x1=\"21\" y1=\"14\" x2=\"3\" y2=\"14\"></line><line x1=\"21\" y1=\"18\" x2=\"3\" y2=\"18\"></line>","align-left":"<line x1=\"17\" y1=\"10\" x2=\"3\" y2=\"10\"></line><line x1=\"21\" y1=\"6\" x2=\"3\" y2=\"6\"></line><line x1=\"21\" y1=\"14\" x2=\"3\" y2=\"14\"></line><line x1=\"17\" y1=\"18\" x2=\"3\" y2=\"18\"></line>","align-right":"<line x1=\"21\" y1=\"10\" x2=\"7\" y2=\"10\"></line><line x1=\"21\" y1=\"6\" x2=\"3\" y2=\"6\"></line><line x1=\"21\" y1=\"14\" x2=\"3\" y2=\"14\"></line><line x1=\"21\" y1=\"18\" x2=\"7\" y2=\"18\"></line>","anchor":"<circle cx=\"12\" cy=\"5\" r=\"3\"></circle><line x1=\"12\" y1=\"22\" x2=\"12\" y2=\"8\"></line><path d=\"M5 12H2a10 10 0 0 0 20 0h-3\"></path>","aperture":"<circle cx=\"12\" cy=\"12\" r=\"10\"></circle><line x1=\"14.31\" y1=\"8\" x2=\"20.05\" y2=\"17.94\"></line><line x1=\"9.69\" y1=\"8\" x2=\"21.17\" y2=\"8\"></line><line x1=\"7.38\" y1=\"12\" x2=\"13.12\" y2=\"2.06\"></line><line x1=\"9.69\" y1=\"16\" x2=\"3.95\" y2=\"6.06\"></line><line x1=\"14.31\" y1=\"16\" x2=\"2.83\" y2=\"16\"></line><line x1=\"16.62\" y1=\"12\" x2=\"10.88\" y2=\"21.94\"></line>","archive":"<polyline points=\"21 8 21 21 3 21 3 8\"></polyline><rect x=\"1\" y=\"3\" width=\"22\" height=\"5\"></rect><line x1=\"10\" y1=\"12\" x2=\"14\" y2=\"12\"></line>","arrow-down-circle":"<circle cx=\"12\" cy=\"12\" r=\"10\"></circle><polyline points=\"8 12 12 16 16 12\"></polyline><line x1=\"12\" y1=\"8\" x2=\"12\" y2=\"16\"></line>","arrow-down-left":"<line x1=\"17\" y1=\"7\" x2=\"7\" y2=\"17\"></line><polyline points=\"17 17 7 17 7 7\"></polyline>","arrow-down-right":"<line x1=\"7\" y1=\"7\" x2=\"17\" y2=\"17\"></line><polyline points=\"17 7 17 17 7 17\"></polyline>","arrow-down":"<line x1=\"12\" y1=\"5\" x2=\"12\" y2=\"19\"></line><polyline points=\"19 12 12 19 5 12\"></polyline>","arrow-left-circle":"<circle cx=\"12\" cy=\"12\" r=\"10\"></circle><polyline points=\"12 8 8 12 12 16\"></polyline><line x1=\"16\" y1=\"12\" x2=\"8\" y2=\"12\"></line>","arrow-left":"<line x1=\"19\" y1=\"12\" x2=\"5\" y2=\"12\"></line><polyline points=\"12 19 5 12 12 5\"></polyline>","arrow-right-circle":"<circle cx=\"12\" cy=\"12\" r=\"10\"></circle><polyline points=\"12 16 16 12 12 8\"></polyline><line x1=\"8\" y1=\"12\" x2=\"16\" y2=\"12\"></line>","arrow-right":"<line x1=\"5\" y1=\"12\" x2=\"19\" y2=\"12\"></line><polyline points=\"12 5 19 12 12 19\"></polyline>","arrow-up-circle":"<circle cx=\"12\" cy=\"12\" r=\"10\"></circle><polyline points=\"16 12 12 8 8 12\"></polyline><line x1=\"12\" y1=\"16\" x2=\"12\" y2=\"8\"></line>","arrow-up-left":"<line x1=\"17\" y1=\"17\" x2=\"7\" y2=\"7\"></line><polyline points=\"7 17 7 7 17 7\"></polyline>","arrow-up-right":"<line x1=\"7\" y1=\"17\" x2=\"17\" y2=\"7\"></line><polyline points=\"7 7 17 7 17 17\"></polyline>","arrow-up":"<line x1=\"12\" y1=\"19\" x2=\"12\" y2=\"5\"></line><polyline points=\"5 12 12 5 19 12\"></polyline>","at-sign":"<circle cx=\"12\" cy=\"12\" r=\"4\"></circle><path d=\"M16 8v5a3 3 0 0 0 6 0v-1a10 10 0 1 0-3.92 7.94\"></path>","award":"<circle cx=\"12\" cy=\"8\" r=\"7\"></circle><polyline points=\"8.21 13.89 7 23 12 20 17 23 15.79 13.88\"></polyline>","bar-chart-2":"<line x1=\"18\" y1=\"20\" x2=\"18\" y2=\"10\"></line><line x1=\"12\" y1=\"20\" x2=\"12\" y2=\"4\"></line><line x1=\"6\" y1=\"20\" x2=\"6\" y2=\"14\"></line>","bar-chart":"<line x1=\"12\" y1=\"20\" x2=\"12\" y2=\"10\"></line><line x1=\"18\" y1=\"20\" x2=\"18\" y2=\"4\"></line><line x1=\"6\" y1=\"20\" x2=\"6\" y2=\"16\"></line>","battery-charging":"<path d=\"M5 18H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h3.19M15 6h2a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2h-3.19\"></path><line x1=\"23\" y1=\"13\" x2=\"23\" y2=\"11\"></line><polyline points=\"11 6 7 12 13 12 9 18\"></polyline>","battery":"<rect x=\"1\" y=\"6\" width=\"18\" height=\"12\" rx=\"2\" ry=\"2\"></rect><line x1=\"23\" y1=\"13\" x2=\"23\" y2=\"11\"></line>","bell-off":"<path d=\"M13.73 21a2 2 0 0 1-3.46 0\"></path><path d=\"M18.63 13A17.89 17.89 0 0 1 18 8\"></path><path d=\"M6.26 6.26A5.86 5.86 0 0 0 6 8c0 7-3 9-3 9h14\"></path><path d=\"M18 8a6 6 0 0 0-9.33-5\"></path><line x1=\"1\" y1=\"1\" x2=\"23\" y2=\"23\"></line>","bell":"<path d=\"M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9\"></path><path d=\"M13.73 21a2 2 0 0 1-3.46 0\"></path>","bluetooth":"<polyline points=\"6.5 6.5 17.5 17.5 12 23 12 1 17.5 6.5 6.5 17.5\"></polyline>","bold":"<path d=\"M6 4h8a4 4 0 0 1 4 4 4 4 0 0 1-4 4H6z\"></path><path d=\"M6 12h9a4 4 0 0 1 4 4 4 4 0 0 1-4 4H6z\"></path>","book-open":"<path d=\"M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z\"></path><path d=\"M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z\"></path>","book":"<path d=\"M4 19.5A2.5 2.5 0 0 1 6.5 17H20\"></path><path d=\"M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z\"></path>","bookmark":"<path d=\"M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z\"></path>","box":"<path d=\"M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z\"></path><polyline points=\"3.27 6.96 12 12.01 20.73 6.96\"></polyline><line x1=\"12\" y1=\"22.08\" x2=\"12\" y2=\"12\"></line>","briefcase":"<rect x=\"2\" y=\"7\" width=\"20\" height=\"14\" rx=\"2\" ry=\"2\"></rect><path d=\"M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16\"></path>","calendar":"<rect x=\"3\" y=\"4\" width=\"18\" height=\"18\" rx=\"2\" ry=\"2\"></rect><line x1=\"16\" y1=\"2\" x2=\"16\" y2=\"6\"></line><line x1=\"8\" y1=\"2\" x2=\"8\" y2=\"6\"></line><line x1=\"3\" y1=\"10\" x2=\"21\" y2=\"10\"></line>","camera-off":"<line x1=\"1\" y1=\"1\" x2=\"23\" y2=\"23\"></line><path d=\"M21 21H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h3m3-3h6l2 3h4a2 2 0 0 1 2 2v9.34m-7.72-2.06a4 4 0 1 1-5.56-5.56\"></path>","camera":"<path d=\"M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z\"></path><circle cx=\"12\" cy=\"13\" r=\"4\"></circle>","cast":"<path d=\"M2 16.1A5 5 0 0 1 5.9 20M2 12.05A9 9 0 0 1 9.95 20M2 8V6a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-6\"></path><line x1=\"2\" y1=\"20\" x2=\"2.01\" y2=\"20\"></line>","check-circle":"<path d=\"M22 11.08V12a10 10 0 1 1-5.93-9.14\"></path><polyline points=\"22 4 12 14.01 9 11.01\"></polyline>","check-square":"<polyline points=\"9 11 12 14 22 4\"></polyline><path d=\"M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11\"></path>","check":"<polyline points=\"20 6 9 17 4 12\"></polyline>","chevron-down":"<polyline points=\"6 9 12 15 18 9\"></polyline>","chevron-left":"<polyline points=\"15 18 9 12 15 6\"></polyline>","chevron-right":"<polyline points=\"9 18 15 12 9 6\"></polyline>","chevron-up":"<polyline points=\"18 15 12 9 6 15\"></polyline>","chevrons-down":"<polyline points=\"7 13 12 18 17 13\"></polyline><polyline points=\"7 6 12 11 17 6\"></polyline>","chevrons-left":"<polyline points=\"11 17 6 12 11 7\"></polyline><polyline points=\"18 17 13 12 18 7\"></polyline>","chevrons-right":"<polyline points=\"13 17 18 12 13 7\"></polyline><polyline points=\"6 17 11 12 6 7\"></polyline>","chevrons-up":"<polyline points=\"17 11 12 6 7 11\"></polyline><polyline points=\"17 18 12 13 7 18\"></polyline>","chrome":"<circle cx=\"12\" cy=\"12\" r=\"10\"></circle><circle cx=\"12\" cy=\"12\" r=\"4\"></circle><line x1=\"21.17\" y1=\"8\" x2=\"12\" y2=\"8\"></line><line x1=\"3.95\" y1=\"6.06\" x2=\"8.54\" y2=\"14\"></line><line x1=\"10.88\" y1=\"21.94\" x2=\"15.46\" y2=\"14\"></line>","circle":"<circle cx=\"12\" cy=\"12\" r=\"10\"></circle>","clipboard":"<path d=\"M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2\"></path><rect x=\"8\" y=\"2\" width=\"8\" height=\"4\" rx=\"1\" ry=\"1\"></rect>","clock":"<circle cx=\"12\" cy=\"12\" r=\"10\"></circle><polyline points=\"12 6 12 12 16 14\"></polyline>","cloud-drizzle":"<line x1=\"8\" y1=\"19\" x2=\"8\" y2=\"21\"></line><line x1=\"8\" y1=\"13\" x2=\"8\" y2=\"15\"></line><line x1=\"16\" y1=\"19\" x2=\"16\" y2=\"21\"></line><line x1=\"16\" y1=\"13\" x2=\"16\" y2=\"15\"></line><line x1=\"12\" y1=\"21\" x2=\"12\" y2=\"23\"></line><line x1=\"12\" y1=\"15\" x2=\"12\" y2=\"17\"></line><path d=\"M20 16.58A5 5 0 0 0 18 7h-1.26A8 8 0 1 0 4 15.25\"></path>","cloud-lightning":"<path d=\"M19 16.9A5 5 0 0 0 18 7h-1.26a8 8 0 1 0-11.62 9\"></path><polyline points=\"13 11 9 17 15 17 11 23\"></polyline>","cloud-off":"<path d=\"M22.61 16.95A5 5 0 0 0 18 10h-1.26a8 8 0 0 0-7.05-6M5 5a8 8 0 0 0 4 15h9a5 5 0 0 0 1.7-.3\"></path><line x1=\"1\" y1=\"1\" x2=\"23\" y2=\"23\"></line>","cloud-rain":"<line x1=\"16\" y1=\"13\" x2=\"16\" y2=\"21\"></line><line x1=\"8\" y1=\"13\" x2=\"8\" y2=\"21\"></line><line x1=\"12\" y1=\"15\" x2=\"12\" y2=\"23\"></line><path d=\"M20 16.58A5 5 0 0 0 18 7h-1.26A8 8 0 1 0 4 15.25\"></path>","cloud-snow":"<path d=\"M20 17.58A5 5 0 0 0 18 8h-1.26A8 8 0 1 0 4 16.25\"></path><line x1=\"8\" y1=\"16\" x2=\"8.01\" y2=\"16\"></line><line x1=\"8\" y1=\"20\" x2=\"8.01\" y2=\"20\"></line><line x1=\"12\" y1=\"18\" x2=\"12.01\" y2=\"18\"></line><line x1=\"12\" y1=\"22\" x2=\"12.01\" y2=\"22\"></line><line x1=\"16\" y1=\"16\" x2=\"16.01\" y2=\"16\"></line><line x1=\"16\" y1=\"20\" x2=\"16.01\" y2=\"20\"></line>","cloud":"<path d=\"M18 10h-1.26A8 8 0 1 0 9 20h9a5 5 0 0 0 0-10z\"></path>","code":"<polyline points=\"16 18 22 12 16 6\"></polyline><polyline points=\"8 6 2 12 8 18\"></polyline>","codepen":"<polygon points=\"12 2 22 8.5 22 15.5 12 22 2 15.5 2 8.5 12 2\"></polygon><line x1=\"12\" y1=\"22\" x2=\"12\" y2=\"15.5\"></line><polyline points=\"22 8.5 12 15.5 2 8.5\"></polyline><polyline points=\"2 15.5 12 8.5 22 15.5\"></polyline><line x1=\"12\" y1=\"2\" x2=\"12\" y2=\"8.5\"></line>","codesandbox":"<path d=\"M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z\"></path><polyline points=\"7.5 4.21 12 6.81 16.5 4.21\"></polyline><polyline points=\"7.5 19.79 7.5 14.6 3 12\"></polyline><polyline points=\"21 12 16.5 14.6 16.5 19.79\"></polyline><polyline points=\"3.27 6.96 12 12.01 20.73 6.96\"></polyline><line x1=\"12\" y1=\"22.08\" x2=\"12\" y2=\"12\"></line>","coffee":"<path d=\"M18 8h1a4 4 0 0 1 0 8h-1\"></path><path d=\"M2 8h16v9a4 4 0 0 1-4 4H6a4 4 0 0 1-4-4V8z\"></path><line x1=\"6\" y1=\"1\" x2=\"6\" y2=\"4\"></line><line x1=\"10\" y1=\"1\" x2=\"10\" y2=\"4\"></line><line x1=\"14\" y1=\"1\" x2=\"14\" y2=\"4\"></line>","columns":"<path d=\"M12 3h7a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-7m0-18H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h7m0-18v18\"></path>","command":"<path d=\"M18 3a3 3 0 0 0-3 3v12a3 3 0 0 0 3 3 3 3 0 0 0 3-3 3 3 0 0 0-3-3H6a3 3 0 0 0-3 3 3 3 0 0 0 3 3 3 3 0 0 0 3-3V6a3 3 0 0 0-3-3 3 3 0 0 0-3 3 3 3 0 0 0 3 3h12a3 3 0 0 0 3-3 3 3 0 0 0-3-3z\"></path>","compass":"<circle cx=\"12\" cy=\"12\" r=\"10\"></circle><polygon points=\"16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76\"></polygon>","copy":"<rect x=\"9\" y=\"9\" width=\"13\" height=\"13\" rx=\"2\" ry=\"2\"></rect><path d=\"M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1\"></path>","corner-down-left":"<polyline points=\"9 10 4 15 9 20\"></polyline><path d=\"M20 4v7a4 4 0 0 1-4 4H4\"></path>","corner-down-right":"<polyline points=\"15 10 20 15 15 20\"></polyline><path d=\"M4 4v7a4 4 0 0 0 4 4h12\"></path>","corner-left-down":"<polyline points=\"14 15 9 20 4 15\"></polyline><path d=\"M20 4h-7a4 4 0 0 0-4 4v12\"></path>","corner-left-up":"<polyline points=\"14 9 9 4 4 9\"></polyline><path d=\"M20 20h-7a4 4 0 0 1-4-4V4\"></path>","corner-right-down":"<polyline points=\"10 15 15 20 20 15\"></polyline><path d=\"M4 4h7a4 4 0 0 1 4 4v12\"></path>","corner-right-up":"<polyline points=\"10 9 15 4 20 9\"></polyline><path d=\"M4 20h7a4 4 0 0 0 4-4V4\"></path>","corner-up-left":"<polyline points=\"9 14 4 9 9 4\"></polyline><path d=\"M20 20v-7a4 4 0 0 0-4-4H4\"></path>","corner-up-right":"<polyline points=\"15 14 20 9 15 4\"></polyline><path d=\"M4 20v-7a4 4 0 0 1 4-4h12\"></path>","cpu":"<rect x=\"4\" y=\"4\" width=\"16\" height=\"16\" rx=\"2\" ry=\"2\"></rect><rect x=\"9\" y=\"9\" width=\"6\" height=\"6\"></rect><line x1=\"9\" y1=\"1\" x2=\"9\" y2=\"4\"></line><line x1=\"15\" y1=\"1\" x2=\"15\" y2=\"4\"></line><line x1=\"9\" y1=\"20\" x2=\"9\" y2=\"23\"></line><line x1=\"15\" y1=\"20\" x2=\"15\" y2=\"23\"></line><line x1=\"20\" y1=\"9\" x2=\"23\" y2=\"9\"></line><line x1=\"20\" y1=\"14\" x2=\"23\" y2=\"14\"></line><line x1=\"1\" y1=\"9\" x2=\"4\" y2=\"9\"></line><line x1=\"1\" y1=\"14\" x2=\"4\" y2=\"14\"></line>","credit-card":"<rect x=\"1\" y=\"4\" width=\"22\" height=\"16\" rx=\"2\" ry=\"2\"></rect><line x1=\"1\" y1=\"10\" x2=\"23\" y2=\"10\"></line>","crop":"<path d=\"M6.13 1L6 16a2 2 0 0 0 2 2h15\"></path><path d=\"M1 6.13L16 6a2 2 0 0 1 2 2v15\"></path>","crosshair":"<circle cx=\"12\" cy=\"12\" r=\"10\"></circle><line x1=\"22\" y1=\"12\" x2=\"18\" y2=\"12\"></line><line x1=\"6\" y1=\"12\" x2=\"2\" y2=\"12\"></line><line x1=\"12\" y1=\"6\" x2=\"12\" y2=\"2\"></line><line x1=\"12\" y1=\"22\" x2=\"12\" y2=\"18\"></line>","database":"<ellipse cx=\"12\" cy=\"5\" rx=\"9\" ry=\"3\"></ellipse><path d=\"M21 12c0 1.66-4 3-9 3s-9-1.34-9-3\"></path><path d=\"M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5\"></path>","delete":"<path d=\"M21 4H8l-7 8 7 8h13a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2z\"></path><line x1=\"18\" y1=\"9\" x2=\"12\" y2=\"15\"></line><line x1=\"12\" y1=\"9\" x2=\"18\" y2=\"15\"></line>","disc":"<circle cx=\"12\" cy=\"12\" r=\"10\"></circle><circle cx=\"12\" cy=\"12\" r=\"3\"></circle>","divide-circle":"<line x1=\"8\" y1=\"12\" x2=\"16\" y2=\"12\"></line><line x1=\"12\" y1=\"16\" x2=\"12\" y2=\"16\"></line><line x1=\"12\" y1=\"8\" x2=\"12\" y2=\"8\"></line><circle cx=\"12\" cy=\"12\" r=\"10\"></circle>","divide-square":"<rect x=\"3\" y=\"3\" width=\"18\" height=\"18\" rx=\"2\" ry=\"2\"></rect><line x1=\"8\" y1=\"12\" x2=\"16\" y2=\"12\"></line><line x1=\"12\" y1=\"16\" x2=\"12\" y2=\"16\"></line><line x1=\"12\" y1=\"8\" x2=\"12\" y2=\"8\"></line>","divide":"<circle cx=\"12\" cy=\"6\" r=\"2\"></circle><line x1=\"5\" y1=\"12\" x2=\"19\" y2=\"12\"></line><circle cx=\"12\" cy=\"18\" r=\"2\"></circle>","dollar-sign":"<line x1=\"12\" y1=\"1\" x2=\"12\" y2=\"23\"></line><path d=\"M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6\"></path>","download-cloud":"<polyline points=\"8 17 12 21 16 17\"></polyline><line x1=\"12\" y1=\"12\" x2=\"12\" y2=\"21\"></line><path d=\"M20.88 18.09A5 5 0 0 0 18 9h-1.26A8 8 0 1 0 3 16.29\"></path>","download":"<path d=\"M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4\"></path><polyline points=\"7 10 12 15 17 10\"></polyline><line x1=\"12\" y1=\"15\" x2=\"12\" y2=\"3\"></line>","dribbble":"<circle cx=\"12\" cy=\"12\" r=\"10\"></circle><path d=\"M8.56 2.75c4.37 6.03 6.02 9.42 8.03 17.72m2.54-15.38c-3.72 4.35-8.94 5.66-16.88 5.85m19.5 1.9c-3.5-.93-6.63-.82-8.94 0-2.58.92-5.01 2.86-7.44 6.32\"></path>","droplet":"<path d=\"M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z\"></path>","edit-2":"<path d=\"M17 3a2.828 2.828 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5L17 3z\"></path>","edit-3":"<path d=\"M12 20h9\"></path><path d=\"M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z\"></path>","edit":"<path d=\"M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7\"></path><path d=\"M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z\"></path>","external-link":"<path d=\"M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6\"></path><polyline points=\"15 3 21 3 21 9\"></polyline><line x1=\"10\" y1=\"14\" x2=\"21\" y2=\"3\"></line>","eye-off":"<path d=\"M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24\"></path><line x1=\"1\" y1=\"1\" x2=\"23\" y2=\"23\"></line>","eye":"<path d=\"M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z\"></path><circle cx=\"12\" cy=\"12\" r=\"3\"></circle>","facebook":"<path d=\"M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z\"></path>","fast-forward":"<polygon points=\"13 19 22 12 13 5 13 19\"></polygon><polygon points=\"2 19 11 12 2 5 2 19\"></polygon>","feather":"<path d=\"M20.24 12.24a6 6 0 0 0-8.49-8.49L5 10.5V19h8.5z\"></path><line x1=\"16\" y1=\"8\" x2=\"2\" y2=\"22\"></line><line x1=\"17.5\" y1=\"15\" x2=\"9\" y2=\"15\"></line>","figma":"<path d=\"M5 5.5A3.5 3.5 0 0 1 8.5 2H12v7H8.5A3.5 3.5 0 0 1 5 5.5z\"></path><path d=\"M12 2h3.5a3.5 3.5 0 1 1 0 7H12V2z\"></path><path d=\"M12 12.5a3.5 3.5 0 1 1 7 0 3.5 3.5 0 1 1-7 0z\"></path><path d=\"M5 19.5A3.5 3.5 0 0 1 8.5 16H12v3.5a3.5 3.5 0 1 1-7 0z\"></path><path d=\"M5 12.5A3.5 3.5 0 0 1 8.5 9H12v7H8.5A3.5 3.5 0 0 1 5 12.5z\"></path>","file-minus":"<path d=\"M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z\"></path><polyline points=\"14 2 14 8 20 8\"></polyline><line x1=\"9\" y1=\"15\" x2=\"15\" y2=\"15\"></line>","file-plus":"<path d=\"M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z\"></path><polyline points=\"14 2 14 8 20 8\"></polyline><line x1=\"12\" y1=\"18\" x2=\"12\" y2=\"12\"></line><line x1=\"9\" y1=\"15\" x2=\"15\" y2=\"15\"></line>","file-text":"<path d=\"M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z\"></path><polyline points=\"14 2 14 8 20 8\"></polyline><line x1=\"16\" y1=\"13\" x2=\"8\" y2=\"13\"></line><line x1=\"16\" y1=\"17\" x2=\"8\" y2=\"17\"></line><polyline points=\"10 9 9 9 8 9\"></polyline>","file":"<path d=\"M13 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z\"></path><polyline points=\"13 2 13 9 20 9\"></polyline>","film":"<rect x=\"2\" y=\"2\" width=\"20\" height=\"20\" rx=\"2.18\" ry=\"2.18\"></rect><line x1=\"7\" y1=\"2\" x2=\"7\" y2=\"22\"></line><line x1=\"17\" y1=\"2\" x2=\"17\" y2=\"22\"></line><line x1=\"2\" y1=\"12\" x2=\"22\" y2=\"12\"></line><line x1=\"2\" y1=\"7\" x2=\"7\" y2=\"7\"></line><line x1=\"2\" y1=\"17\" x2=\"7\" y2=\"17\"></line><line x1=\"17\" y1=\"17\" x2=\"22\" y2=\"17\"></line><line x1=\"17\" y1=\"7\" x2=\"22\" y2=\"7\"></line>","filter":"<polygon points=\"22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3\"></polygon>","flag":"<path d=\"M4 15s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1z\"></path><line x1=\"4\" y1=\"22\" x2=\"4\" y2=\"15\"></line>","folder-minus":"<path d=\"M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z\"></path><line x1=\"9\" y1=\"14\" x2=\"15\" y2=\"14\"></line>","folder-plus":"<path d=\"M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z\"></path><line x1=\"12\" y1=\"11\" x2=\"12\" y2=\"17\"></line><line x1=\"9\" y1=\"14\" x2=\"15\" y2=\"14\"></line>","folder":"<path d=\"M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z\"></path>","framer":"<path d=\"M5 16V9h14V2H5l14 14h-7m-7 0l7 7v-7m-7 0h7\"></path>","frown":"<circle cx=\"12\" cy=\"12\" r=\"10\"></circle><path d=\"M16 16s-1.5-2-4-2-4 2-4 2\"></path><line x1=\"9\" y1=\"9\" x2=\"9.01\" y2=\"9\"></line><line x1=\"15\" y1=\"9\" x2=\"15.01\" y2=\"9\"></line>","gift":"<polyline points=\"20 12 20 22 4 22 4 12\"></polyline><rect x=\"2\" y=\"7\" width=\"20\" height=\"5\"></rect><line x1=\"12\" y1=\"22\" x2=\"12\" y2=\"7\"></line><path d=\"M12 7H7.5a2.5 2.5 0 0 1 0-5C11 2 12 7 12 7z\"></path><path d=\"M12 7h4.5a2.5 2.5 0 0 0 0-5C13 2 12 7 12 7z\"></path>","git-branch":"<line x1=\"6\" y1=\"3\" x2=\"6\" y2=\"15\"></line><circle cx=\"18\" cy=\"6\" r=\"3\"></circle><circle cx=\"6\" cy=\"18\" r=\"3\"></circle><path d=\"M18 9a9 9 0 0 1-9 9\"></path>","git-commit":"<circle cx=\"12\" cy=\"12\" r=\"4\"></circle><line x1=\"1.05\" y1=\"12\" x2=\"7\" y2=\"12\"></line><line x1=\"17.01\" y1=\"12\" x2=\"22.96\" y2=\"12\"></line>","git-merge":"<circle cx=\"18\" cy=\"18\" r=\"3\"></circle><circle cx=\"6\" cy=\"6\" r=\"3\"></circle><path d=\"M6 21V9a9 9 0 0 0 9 9\"></path>","git-pull-request":"<circle cx=\"18\" cy=\"18\" r=\"3\"></circle><circle cx=\"6\" cy=\"6\" r=\"3\"></circle><path d=\"M13 6h3a2 2 0 0 1 2 2v7\"></path><line x1=\"6\" y1=\"9\" x2=\"6\" y2=\"21\"></line>","github":"<path d=\"M9 19c-5 1.5-5-2.5-7-3m14 6v-3.87a3.37 3.37 0 0 0-.94-2.61c3.14-.35 6.44-1.54 6.44-7A5.44 5.44 0 0 0 20 4.77 5.07 5.07 0 0 0 19.91 1S18.73.65 16 2.48a13.38 13.38 0 0 0-7 0C6.27.65 5.09 1 5.09 1A5.07 5.07 0 0 0 5 4.77a5.44 5.44 0 0 0-1.5 3.78c0 5.42 3.3 6.61 6.44 7A3.37 3.37 0 0 0 9 18.13V22\"></path>","gitlab":"<path d=\"M22.65 14.39L12 22.13 1.35 14.39a.84.84 0 0 1-.3-.94l1.22-3.78 2.44-7.51A.42.42 0 0 1 4.82 2a.43.43 0 0 1 .58 0 .42.42 0 0 1 .11.18l2.44 7.49h8.1l2.44-7.51A.42.42 0 0 1 18.6 2a.43.43 0 0 1 .58 0 .42.42 0 0 1 .11.18l2.44 7.51L23 13.45a.84.84 0 0 1-.35.94z\"></path>","globe":"<circle cx=\"12\" cy=\"12\" r=\"10\"></circle><line x1=\"2\" y1=\"12\" x2=\"22\" y2=\"12\"></line><path d=\"M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z\"></path>","grid":"<rect x=\"3\" y=\"3\" width=\"7\" height=\"7\"></rect><rect x=\"14\" y=\"3\" width=\"7\" height=\"7\"></rect><rect x=\"14\" y=\"14\" width=\"7\" height=\"7\"></rect><rect x=\"3\" y=\"14\" width=\"7\" height=\"7\"></rect>","hard-drive":"<line x1=\"22\" y1=\"12\" x2=\"2\" y2=\"12\"></line><path d=\"M5.45 5.11L2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z\"></path><line x1=\"6\" y1=\"16\" x2=\"6.01\" y2=\"16\"></line><line x1=\"10\" y1=\"16\" x2=\"10.01\" y2=\"16\"></line>","hash":"<line x1=\"4\" y1=\"9\" x2=\"20\" y2=\"9\"></line><line x1=\"4\" y1=\"15\" x2=\"20\" y2=\"15\"></line><line x1=\"10\" y1=\"3\" x2=\"8\" y2=\"21\"></line><line x1=\"16\" y1=\"3\" x2=\"14\" y2=\"21\"></line>","headphones":"<path d=\"M3 18v-6a9 9 0 0 1 18 0v6\"></path><path d=\"M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z\"></path>","heart":"<path d=\"M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z\"></path>","help-circle":"<circle cx=\"12\" cy=\"12\" r=\"10\"></circle><path d=\"M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3\"></path><line x1=\"12\" y1=\"17\" x2=\"12.01\" y2=\"17\"></line>","hexagon":"<path d=\"M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z\"></path>","home":"<path d=\"M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z\"></path><polyline points=\"9 22 9 12 15 12 15 22\"></polyline>","image":"<rect x=\"3\" y=\"3\" width=\"18\" height=\"18\" rx=\"2\" ry=\"2\"></rect><circle cx=\"8.5\" cy=\"8.5\" r=\"1.5\"></circle><polyline points=\"21 15 16 10 5 21\"></polyline>","inbox":"<polyline points=\"22 12 16 12 14 15 10 15 8 12 2 12\"></polyline><path d=\"M5.45 5.11L2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z\"></path>","info":"<circle cx=\"12\" cy=\"12\" r=\"10\"></circle><line x1=\"12\" y1=\"16\" x2=\"12\" y2=\"12\"></line><line x1=\"12\" y1=\"8\" x2=\"12.01\" y2=\"8\"></line>","instagram":"<rect x=\"2\" y=\"2\" width=\"20\" height=\"20\" rx=\"5\" ry=\"5\"></rect><path d=\"M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z\"></path><line x1=\"17.5\" y1=\"6.5\" x2=\"17.51\" y2=\"6.5\"></line>","italic":"<line x1=\"19\" y1=\"4\" x2=\"10\" y2=\"4\"></line><line x1=\"14\" y1=\"20\" x2=\"5\" y2=\"20\"></line><line x1=\"15\" y1=\"4\" x2=\"9\" y2=\"20\"></line>","key":"<path d=\"M21 2l-2 2m-7.61 7.61a5.5 5.5 0 1 1-7.778 7.778 5.5 5.5 0 0 1 7.777-7.777zm0 0L15.5 7.5m0 0l3 3L22 7l-3-3m-3.5 3.5L19 4\"></path>","layers":"<polygon points=\"12 2 2 7 12 12 22 7 12 2\"></polygon><polyline points=\"2 17 12 22 22 17\"></polyline><polyline points=\"2 12 12 17 22 12\"></polyline>","layout":"<rect x=\"3\" y=\"3\" width=\"18\" height=\"18\" rx=\"2\" ry=\"2\"></rect><line x1=\"3\" y1=\"9\" x2=\"21\" y2=\"9\"></line><line x1=\"9\" y1=\"21\" x2=\"9\" y2=\"9\"></line>","life-buoy":"<circle cx=\"12\" cy=\"12\" r=\"10\"></circle><circle cx=\"12\" cy=\"12\" r=\"4\"></circle><line x1=\"4.93\" y1=\"4.93\" x2=\"9.17\" y2=\"9.17\"></line><line x1=\"14.83\" y1=\"14.83\" x2=\"19.07\" y2=\"19.07\"></line><line x1=\"14.83\" y1=\"9.17\" x2=\"19.07\" y2=\"4.93\"></line><line x1=\"14.83\" y1=\"9.17\" x2=\"18.36\" y2=\"5.64\"></line><line x1=\"4.93\" y1=\"19.07\" x2=\"9.17\" y2=\"14.83\"></line>","link-2":"<path d=\"M15 7h3a5 5 0 0 1 5 5 5 5 0 0 1-5 5h-3m-6 0H6a5 5 0 0 1-5-5 5 5 0 0 1 5-5h3\"></path><line x1=\"8\" y1=\"12\" x2=\"16\" y2=\"12\"></line>","link":"<path d=\"M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71\"></path><path d=\"M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71\"></path>","linkedin":"<path d=\"M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z\"></path><rect x=\"2\" y=\"9\" width=\"4\" height=\"12\"></rect><circle cx=\"4\" cy=\"4\" r=\"2\"></circle>","list":"<line x1=\"8\" y1=\"6\" x2=\"21\" y2=\"6\"></line><line x1=\"8\" y1=\"12\" x2=\"21\" y2=\"12\"></line><line x1=\"8\" y1=\"18\" x2=\"21\" y2=\"18\"></line><line x1=\"3\" y1=\"6\" x2=\"3.01\" y2=\"6\"></line><line x1=\"3\" y1=\"12\" x2=\"3.01\" y2=\"12\"></line><line x1=\"3\" y1=\"18\" x2=\"3.01\" y2=\"18\"></line>","loader":"<line x1=\"12\" y1=\"2\" x2=\"12\" y2=\"6\"></line><line x1=\"12\" y1=\"18\" x2=\"12\" y2=\"22\"></line><line x1=\"4.93\" y1=\"4.93\" x2=\"7.76\" y2=\"7.76\"></line><line x1=\"16.24\" y1=\"16.24\" x2=\"19.07\" y2=\"19.07\"></line><line x1=\"2\" y1=\"12\" x2=\"6\" y2=\"12\"></line><line x1=\"18\" y1=\"12\" x2=\"22\" y2=\"12\"></line><line x1=\"4.93\" y1=\"19.07\" x2=\"7.76\" y2=\"16.24\"></line><line x1=\"16.24\" y1=\"7.76\" x2=\"19.07\" y2=\"4.93\"></line>","lock":"<rect x=\"3\" y=\"11\" width=\"18\" height=\"11\" rx=\"2\" ry=\"2\"></rect><path d=\"M7 11V7a5 5 0 0 1 10 0v4\"></path>","log-in":"<path d=\"M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4\"></path><polyline points=\"10 17 15 12 10 7\"></polyline><line x1=\"15\" y1=\"12\" x2=\"3\" y2=\"12\"></line>","log-out":"<path d=\"M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4\"></path><polyline points=\"16 17 21 12 16 7\"></polyline><line x1=\"21\" y1=\"12\" x2=\"9\" y2=\"12\"></line>","mail":"<path d=\"M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z\"></path><polyline points=\"22,6 12,13 2,6\"></polyline>","map-pin":"<path d=\"M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z\"></path><circle cx=\"12\" cy=\"10\" r=\"3\"></circle>","map":"<polygon points=\"1 6 1 22 8 18 16 22 23 18 23 2 16 6 8 2 1 6\"></polygon><line x1=\"8\" y1=\"2\" x2=\"8\" y2=\"18\"></line><line x1=\"16\" y1=\"6\" x2=\"16\" y2=\"22\"></line>","maximize-2":"<polyline points=\"15 3 21 3 21 9\"></polyline><polyline points=\"9 21 3 21 3 15\"></polyline><line x1=\"21\" y1=\"3\" x2=\"14\" y2=\"10\"></line><line x1=\"3\" y1=\"21\" x2=\"10\" y2=\"14\"></line>","maximize":"<path d=\"M8 3H5a2 2 0 0 0-2 2v3m18 0V5a2 2 0 0 0-2-2h-3m0 18h3a2 2 0 0 0 2-2v-3M3 16v3a2 2 0 0 0 2 2h3\"></path>","meh":"<circle cx=\"12\" cy=\"12\" r=\"10\"></circle><line x1=\"8\" y1=\"15\" x2=\"16\" y2=\"15\"></line><line x1=\"9\" y1=\"9\" x2=\"9.01\" y2=\"9\"></line><line x1=\"15\" y1=\"9\" x2=\"15.01\" y2=\"9\"></line>","menu":"<line x1=\"3\" y1=\"12\" x2=\"21\" y2=\"12\"></line><line x1=\"3\" y1=\"6\" x2=\"21\" y2=\"6\"></line><line x1=\"3\" y1=\"18\" x2=\"21\" y2=\"18\"></line>","message-circle":"<path d=\"M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z\"></path>","message-square":"<path d=\"M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z\"></path>","mic-off":"<line x1=\"1\" y1=\"1\" x2=\"23\" y2=\"23\"></line><path d=\"M9 9v3a3 3 0 0 0 5.12 2.12M15 9.34V4a3 3 0 0 0-5.94-.6\"></path><path d=\"M17 16.95A7 7 0 0 1 5 12v-2m14 0v2a7 7 0 0 1-.11 1.23\"></path><line x1=\"12\" y1=\"19\" x2=\"12\" y2=\"23\"></line><line x1=\"8\" y1=\"23\" x2=\"16\" y2=\"23\"></line>","mic":"<path d=\"M12 1a3 3 0 0 0-3 3v8a3 3 0 0 0 6 0V4a3 3 0 0 0-3-3z\"></path><path d=\"M19 10v2a7 7 0 0 1-14 0v-2\"></path><line x1=\"12\" y1=\"19\" x2=\"12\" y2=\"23\"></line><line x1=\"8\" y1=\"23\" x2=\"16\" y2=\"23\"></line>","minimize-2":"<polyline points=\"4 14 10 14 10 20\"></polyline><polyline points=\"20 10 14 10 14 4\"></polyline><line x1=\"14\" y1=\"10\" x2=\"21\" y2=\"3\"></line><line x1=\"3\" y1=\"21\" x2=\"10\" y2=\"14\"></line>","minimize":"<path d=\"M8 3v3a2 2 0 0 1-2 2H3m18 0h-3a2 2 0 0 1-2-2V3m0 18v-3a2 2 0 0 1 2-2h3M3 16h3a2 2 0 0 1 2 2v3\"></path>","minus-circle":"<circle cx=\"12\" cy=\"12\" r=\"10\"></circle><line x1=\"8\" y1=\"12\" x2=\"16\" y2=\"12\"></line>","minus-square":"<rect x=\"3\" y=\"3\" width=\"18\" height=\"18\" rx=\"2\" ry=\"2\"></rect><line x1=\"8\" y1=\"12\" x2=\"16\" y2=\"12\"></line>","minus":"<line x1=\"5\" y1=\"12\" x2=\"19\" y2=\"12\"></line>","monitor":"<rect x=\"2\" y=\"3\" width=\"20\" height=\"14\" rx=\"2\" ry=\"2\"></rect><line x1=\"8\" y1=\"21\" x2=\"16\" y2=\"21\"></line><line x1=\"12\" y1=\"17\" x2=\"12\" y2=\"21\"></line>","moon":"<path d=\"M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z\"></path>","more-horizontal":"<circle cx=\"12\" cy=\"12\" r=\"1\"></circle><circle cx=\"19\" cy=\"12\" r=\"1\"></circle><circle cx=\"5\" cy=\"12\" r=\"1\"></circle>","more-vertical":"<circle cx=\"12\" cy=\"12\" r=\"1\"></circle><circle cx=\"12\" cy=\"5\" r=\"1\"></circle><circle cx=\"12\" cy=\"19\" r=\"1\"></circle>","mouse-pointer":"<path d=\"M3 3l7.07 16.97 2.51-7.39 7.39-2.51L3 3z\"></path><path d=\"M13 13l6 6\"></path>","move":"<polyline points=\"5 9 2 12 5 15\"></polyline><polyline points=\"9 5 12 2 15 5\"></polyline><polyline points=\"15 19 12 22 9 19\"></polyline><polyline points=\"19 9 22 12 19 15\"></polyline><line x1=\"2\" y1=\"12\" x2=\"22\" y2=\"12\"></line><line x1=\"12\" y1=\"2\" x2=\"12\" y2=\"22\"></line>","music":"<path d=\"M9 18V5l12-2v13\"></path><circle cx=\"6\" cy=\"18\" r=\"3\"></circle><circle cx=\"18\" cy=\"16\" r=\"3\"></circle>","navigation-2":"<polygon points=\"12 2 19 21 12 17 5 21 12 2\"></polygon>","navigation":"<polygon points=\"3 11 22 2 13 21 11 13 3 11\"></polygon>","octagon":"<polygon points=\"7.86 2 16.14 2 22 7.86 22 16.14 16.14 22 7.86 22 2 16.14 2 7.86 7.86 2\"></polygon>","package":"<line x1=\"16.5\" y1=\"9.4\" x2=\"7.5\" y2=\"4.21\"></line><path d=\"M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z\"></path><polyline points=\"3.27 6.96 12 12.01 20.73 6.96\"></polyline><line x1=\"12\" y1=\"22.08\" x2=\"12\" y2=\"12\"></line>","paperclip":"<path d=\"M21.44 11.05l-9.19 9.19a6 6 0 0 1-8.49-8.49l9.19-9.19a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.83l8.49-8.48\"></path>","pause-circle":"<circle cx=\"12\" cy=\"12\" r=\"10\"></circle><line x1=\"10\" y1=\"15\" x2=\"10\" y2=\"9\"></line><line x1=\"14\" y1=\"15\" x2=\"14\" y2=\"9\"></line>","pause":"<rect x=\"6\" y=\"4\" width=\"4\" height=\"16\"></rect><rect x=\"14\" y=\"4\" width=\"4\" height=\"16\"></rect>","pen-tool":"<path d=\"M12 19l7-7 3 3-7 7-3-3z\"></path><path d=\"M18 13l-1.5-7.5L2 2l3.5 14.5L13 18l5-5z\"></path><path d=\"M2 2l7.586 7.586\"></path><circle cx=\"11\" cy=\"11\" r=\"2\"></circle>","percent":"<line x1=\"19\" y1=\"5\" x2=\"5\" y2=\"19\"></line><circle cx=\"6.5\" cy=\"6.5\" r=\"2.5\"></circle><circle cx=\"17.5\" cy=\"17.5\" r=\"2.5\"></circle>","phone-call":"<path d=\"M15.05 5A5 5 0 0 1 19 8.95M15.05 1A9 9 0 0 1 23 8.94m-1 7.98v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z\"></path>","phone-forwarded":"<polyline points=\"19 1 23 5 19 9\"></polyline><line x1=\"15\" y1=\"5\" x2=\"23\" y2=\"5\"></line><path d=\"M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z\"></path>","phone-incoming":"<polyline points=\"16 2 16 8 22 8\"></polyline><line x1=\"23\" y1=\"1\" x2=\"16\" y2=\"8\"></line><path d=\"M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z\"></path>","phone-missed":"<line x1=\"23\" y1=\"1\" x2=\"17\" y2=\"7\"></line><line x1=\"17\" y1=\"1\" x2=\"23\" y2=\"7\"></line><path d=\"M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z\"></path>","phone-off":"<path d=\"M10.68 13.31a16 16 0 0 0 3.41 2.6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7 2 2 0 0 1 1.72 2v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.42 19.42 0 0 1-3.33-2.67m-2.67-3.34a19.79 19.79 0 0 1-3.07-8.63A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91\"></path><line x1=\"23\" y1=\"1\" x2=\"1\" y2=\"23\"></line>","phone-outgoing":"<polyline points=\"23 7 23 1 17 1\"></polyline><line x1=\"16\" y1=\"8\" x2=\"23\" y2=\"1\"></line><path d=\"M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z\"></path>","phone":"<path d=\"M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z\"></path>","pie-chart":"<path d=\"M21.21 15.89A10 10 0 1 1 8 2.83\"></path><path d=\"M22 12A10 10 0 0 0 12 2v10z\"></path>","play-circle":"<circle cx=\"12\" cy=\"12\" r=\"10\"></circle><polygon points=\"10 8 16 12 10 16 10 8\"></polygon>","play":"<polygon points=\"5 3 19 12 5 21 5 3\"></polygon>","plus-circle":"<circle cx=\"12\" cy=\"12\" r=\"10\"></circle><line x1=\"12\" y1=\"8\" x2=\"12\" y2=\"16\"></line><line x1=\"8\" y1=\"12\" x2=\"16\" y2=\"12\"></line>","plus-square":"<rect x=\"3\" y=\"3\" width=\"18\" height=\"18\" rx=\"2\" ry=\"2\"></rect><line x1=\"12\" y1=\"8\" x2=\"12\" y2=\"16\"></line><line x1=\"8\" y1=\"12\" x2=\"16\" y2=\"12\"></line>","plus":"<line x1=\"12\" y1=\"5\" x2=\"12\" y2=\"19\"></line><line x1=\"5\" y1=\"12\" x2=\"19\" y2=\"12\"></line>","pocket":"<path d=\"M4 3h16a2 2 0 0 1 2 2v6a10 10 0 0 1-10 10A10 10 0 0 1 2 11V5a2 2 0 0 1 2-2z\"></path><polyline points=\"8 10 12 14 16 10\"></polyline>","power":"<path d=\"M18.36 6.64a9 9 0 1 1-12.73 0\"></path><line x1=\"12\" y1=\"2\" x2=\"12\" y2=\"12\"></line>","printer":"<polyline points=\"6 9 6 2 18 2 18 9\"></polyline><path d=\"M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2\"></path><rect x=\"6\" y=\"14\" width=\"12\" height=\"8\"></rect>","radio":"<circle cx=\"12\" cy=\"12\" r=\"2\"></circle><path d=\"M16.24 7.76a6 6 0 0 1 0 8.49m-8.48-.01a6 6 0 0 1 0-8.49m11.31-2.82a10 10 0 0 1 0 14.14m-14.14 0a10 10 0 0 1 0-14.14\"></path>","refresh-ccw":"<polyline points=\"1 4 1 10 7 10\"></polyline><polyline points=\"23 20 23 14 17 14\"></polyline><path d=\"M20.49 9A9 9 0 0 0 5.64 5.64L1 10m22 4l-4.64 4.36A9 9 0 0 1 3.51 15\"></path>","refresh-cw":"<polyline points=\"23 4 23 10 17 10\"></polyline><polyline points=\"1 20 1 14 7 14\"></polyline><path d=\"M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15\"></path>","repeat":"<polyline points=\"17 1 21 5 17 9\"></polyline><path d=\"M3 11V9a4 4 0 0 1 4-4h14\"></path><polyline points=\"7 23 3 19 7 15\"></polyline><path d=\"M21 13v2a4 4 0 0 1-4 4H3\"></path>","rewind":"<polygon points=\"11 19 2 12 11 5 11 19\"></polygon><polygon points=\"22 19 13 12 22 5 22 19\"></polygon>","rotate-ccw":"<polyline points=\"1 4 1 10 7 10\"></polyline><path d=\"M3.51 15a9 9 0 1 0 2.13-9.36L1 10\"></path>","rotate-cw":"<polyline points=\"23 4 23 10 17 10\"></polyline><path d=\"M20.49 15a9 9 0 1 1-2.12-9.36L23 10\"></path>","rss":"<path d=\"M4 11a9 9 0 0 1 9 9\"></path><path d=\"M4 4a16 16 0 0 1 16 16\"></path><circle cx=\"5\" cy=\"19\" r=\"1\"></circle>","save":"<path d=\"M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z\"></path><polyline points=\"17 21 17 13 7 13 7 21\"></polyline><polyline points=\"7 3 7 8 15 8\"></polyline>","scissors":"<circle cx=\"6\" cy=\"6\" r=\"3\"></circle><circle cx=\"6\" cy=\"18\" r=\"3\"></circle><line x1=\"20\" y1=\"4\" x2=\"8.12\" y2=\"15.88\"></line><line x1=\"14.47\" y1=\"14.48\" x2=\"20\" y2=\"20\"></line><line x1=\"8.12\" y1=\"8.12\" x2=\"12\" y2=\"12\"></line>","search":"<circle cx=\"11\" cy=\"11\" r=\"8\"></circle><line x1=\"21\" y1=\"21\" x2=\"16.65\" y2=\"16.65\"></line>","send":"<line x1=\"22\" y1=\"2\" x2=\"11\" y2=\"13\"></line><polygon points=\"22 2 15 22 11 13 2 9 22 2\"></polygon>","server":"<rect x=\"2\" y=\"2\" width=\"20\" height=\"8\" rx=\"2\" ry=\"2\"></rect><rect x=\"2\" y=\"14\" width=\"20\" height=\"8\" rx=\"2\" ry=\"2\"></rect><line x1=\"6\" y1=\"6\" x2=\"6.01\" y2=\"6\"></line><line x1=\"6\" y1=\"18\" x2=\"6.01\" y2=\"18\"></line>","settings":"<circle cx=\"12\" cy=\"12\" r=\"3\"></circle><path d=\"M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z\"></path>","share-2":"<circle cx=\"18\" cy=\"5\" r=\"3\"></circle><circle cx=\"6\" cy=\"12\" r=\"3\"></circle><circle cx=\"18\" cy=\"19\" r=\"3\"></circle><line x1=\"8.59\" y1=\"13.51\" x2=\"15.42\" y2=\"17.49\"></line><line x1=\"15.41\" y1=\"6.51\" x2=\"8.59\" y2=\"10.49\"></line>","share":"<path d=\"M4 12v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8\"></path><polyline points=\"16 6 12 2 8 6\"></polyline><line x1=\"12\" y1=\"2\" x2=\"12\" y2=\"15\"></line>","shield-off":"<path d=\"M19.69 14a6.9 6.9 0 0 0 .31-2V5l-8-3-3.16 1.18\"></path><path d=\"M4.73 4.73L4 5v7c0 6 8 10 8 10a20.29 20.29 0 0 0 5.62-4.38\"></path><line x1=\"1\" y1=\"1\" x2=\"23\" y2=\"23\"></line>","shield":"<path d=\"M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z\"></path>","shopping-bag":"<path d=\"M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z\"></path><line x1=\"3\" y1=\"6\" x2=\"21\" y2=\"6\"></line><path d=\"M16 10a4 4 0 0 1-8 0\"></path>","shopping-cart":"<circle cx=\"9\" cy=\"21\" r=\"1\"></circle><circle cx=\"20\" cy=\"21\" r=\"1\"></circle><path d=\"M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6\"></path>","shuffle":"<polyline points=\"16 3 21 3 21 8\"></polyline><line x1=\"4\" y1=\"20\" x2=\"21\" y2=\"3\"></line><polyline points=\"21 16 21 21 16 21\"></polyline><line x1=\"15\" y1=\"15\" x2=\"21\" y2=\"21\"></line><line x1=\"4\" y1=\"4\" x2=\"9\" y2=\"9\"></line>","sidebar":"<rect x=\"3\" y=\"3\" width=\"18\" height=\"18\" rx=\"2\" ry=\"2\"></rect><line x1=\"9\" y1=\"3\" x2=\"9\" y2=\"21\"></line>","skip-back":"<polygon points=\"19 20 9 12 19 4 19 20\"></polygon><line x1=\"5\" y1=\"19\" x2=\"5\" y2=\"5\"></line>","skip-forward":"<polygon points=\"5 4 15 12 5 20 5 4\"></polygon><line x1=\"19\" y1=\"5\" x2=\"19\" y2=\"19\"></line>","slack":"<path d=\"M14.5 10c-.83 0-1.5-.67-1.5-1.5v-5c0-.83.67-1.5 1.5-1.5s1.5.67 1.5 1.5v5c0 .83-.67 1.5-1.5 1.5z\"></path><path d=\"M20.5 10H19V8.5c0-.83.67-1.5 1.5-1.5s1.5.67 1.5 1.5-.67 1.5-1.5 1.5z\"></path><path d=\"M9.5 14c.83 0 1.5.67 1.5 1.5v5c0 .83-.67 1.5-1.5 1.5S8 21.33 8 20.5v-5c0-.83.67-1.5 1.5-1.5z\"></path><path d=\"M3.5 14H5v1.5c0 .83-.67 1.5-1.5 1.5S2 16.33 2 15.5 2.67 14 3.5 14z\"></path><path d=\"M14 14.5c0-.83.67-1.5 1.5-1.5h5c.83 0 1.5.67 1.5 1.5s-.67 1.5-1.5 1.5h-5c-.83 0-1.5-.67-1.5-1.5z\"></path><path d=\"M15.5 19H14v1.5c0 .83.67 1.5 1.5 1.5s1.5-.67 1.5-1.5-.67-1.5-1.5-1.5z\"></path><path d=\"M10 9.5C10 8.67 9.33 8 8.5 8h-5C2.67 8 2 8.67 2 9.5S2.67 11 3.5 11h5c.83 0 1.5-.67 1.5-1.5z\"></path><path d=\"M8.5 5H10V3.5C10 2.67 9.33 2 8.5 2S7 2.67 7 3.5 7.67 5 8.5 5z\"></path>","slash":"<circle cx=\"12\" cy=\"12\" r=\"10\"></circle><line x1=\"4.93\" y1=\"4.93\" x2=\"19.07\" y2=\"19.07\"></line>","sliders":"<line x1=\"4\" y1=\"21\" x2=\"4\" y2=\"14\"></line><line x1=\"4\" y1=\"10\" x2=\"4\" y2=\"3\"></line><line x1=\"12\" y1=\"21\" x2=\"12\" y2=\"12\"></line><line x1=\"12\" y1=\"8\" x2=\"12\" y2=\"3\"></line><line x1=\"20\" y1=\"21\" x2=\"20\" y2=\"16\"></line><line x1=\"20\" y1=\"12\" x2=\"20\" y2=\"3\"></line><line x1=\"1\" y1=\"14\" x2=\"7\" y2=\"14\"></line><line x1=\"9\" y1=\"8\" x2=\"15\" y2=\"8\"></line><line x1=\"17\" y1=\"16\" x2=\"23\" y2=\"16\"></line>","smartphone":"<rect x=\"5\" y=\"2\" width=\"14\" height=\"20\" rx=\"2\" ry=\"2\"></rect><line x1=\"12\" y1=\"18\" x2=\"12.01\" y2=\"18\"></line>","smile":"<circle cx=\"12\" cy=\"12\" r=\"10\"></circle><path d=\"M8 14s1.5 2 4 2 4-2 4-2\"></path><line x1=\"9\" y1=\"9\" x2=\"9.01\" y2=\"9\"></line><line x1=\"15\" y1=\"9\" x2=\"15.01\" y2=\"9\"></line>","speaker":"<rect x=\"4\" y=\"2\" width=\"16\" height=\"20\" rx=\"2\" ry=\"2\"></rect><circle cx=\"12\" cy=\"14\" r=\"4\"></circle><line x1=\"12\" y1=\"6\" x2=\"12.01\" y2=\"6\"></line>","square":"<rect x=\"3\" y=\"3\" width=\"18\" height=\"18\" rx=\"2\" ry=\"2\"></rect>","star":"<polygon points=\"12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2\"></polygon>","stop-circle":"<circle cx=\"12\" cy=\"12\" r=\"10\"></circle><rect x=\"9\" y=\"9\" width=\"6\" height=\"6\"></rect>","sun":"<circle cx=\"12\" cy=\"12\" r=\"5\"></circle><line x1=\"12\" y1=\"1\" x2=\"12\" y2=\"3\"></line><line x1=\"12\" y1=\"21\" x2=\"12\" y2=\"23\"></line><line x1=\"4.22\" y1=\"4.22\" x2=\"5.64\" y2=\"5.64\"></line><line x1=\"18.36\" y1=\"18.36\" x2=\"19.78\" y2=\"19.78\"></line><line x1=\"1\" y1=\"12\" x2=\"3\" y2=\"12\"></line><line x1=\"21\" y1=\"12\" x2=\"23\" y2=\"12\"></line><line x1=\"4.22\" y1=\"19.78\" x2=\"5.64\" y2=\"18.36\"></line><line x1=\"18.36\" y1=\"5.64\" x2=\"19.78\" y2=\"4.22\"></line>","sunrise":"<path d=\"M17 18a5 5 0 0 0-10 0\"></path><line x1=\"12\" y1=\"2\" x2=\"12\" y2=\"9\"></line><line x1=\"4.22\" y1=\"10.22\" x2=\"5.64\" y2=\"11.64\"></line><line x1=\"1\" y1=\"18\" x2=\"3\" y2=\"18\"></line><line x1=\"21\" y1=\"18\" x2=\"23\" y2=\"18\"></line><line x1=\"18.36\" y1=\"11.64\" x2=\"19.78\" y2=\"10.22\"></line><line x1=\"23\" y1=\"22\" x2=\"1\" y2=\"22\"></line><polyline points=\"8 6 12 2 16 6\"></polyline>","sunset":"<path d=\"M17 18a5 5 0 0 0-10 0\"></path><line x1=\"12\" y1=\"9\" x2=\"12\" y2=\"2\"></line><line x1=\"4.22\" y1=\"10.22\" x2=\"5.64\" y2=\"11.64\"></line><line x1=\"1\" y1=\"18\" x2=\"3\" y2=\"18\"></line><line x1=\"21\" y1=\"18\" x2=\"23\" y2=\"18\"></line><line x1=\"18.36\" y1=\"11.64\" x2=\"19.78\" y2=\"10.22\"></line><line x1=\"23\" y1=\"22\" x2=\"1\" y2=\"22\"></line><polyline points=\"16 5 12 9 8 5\"></polyline>","table":"<path d=\"M9 3H5a2 2 0 0 0-2 2v4m6-6h10a2 2 0 0 1 2 2v4M9 3v18m0 0h10a2 2 0 0 0 2-2V9M9 21H5a2 2 0 0 1-2-2V9m0 0h18\"></path>","tablet":"<rect x=\"4\" y=\"2\" width=\"16\" height=\"20\" rx=\"2\" ry=\"2\"></rect><line x1=\"12\" y1=\"18\" x2=\"12.01\" y2=\"18\"></line>","tag":"<path d=\"M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z\"></path><line x1=\"7\" y1=\"7\" x2=\"7.01\" y2=\"7\"></line>","target":"<circle cx=\"12\" cy=\"12\" r=\"10\"></circle><circle cx=\"12\" cy=\"12\" r=\"6\"></circle><circle cx=\"12\" cy=\"12\" r=\"2\"></circle>","terminal":"<polyline points=\"4 17 10 11 4 5\"></polyline><line x1=\"12\" y1=\"19\" x2=\"20\" y2=\"19\"></line>","thermometer":"<path d=\"M14 14.76V3.5a2.5 2.5 0 0 0-5 0v11.26a4.5 4.5 0 1 0 5 0z\"></path>","thumbs-down":"<path d=\"M10 15v4a3 3 0 0 0 3 3l4-9V2H5.72a2 2 0 0 0-2 1.7l-1.38 9a2 2 0 0 0 2 2.3zm7-13h2.67A2.31 2.31 0 0 1 22 4v7a2.31 2.31 0 0 1-2.33 2H17\"></path>","thumbs-up":"<path d=\"M14 9V5a3 3 0 0 0-3-3l-4 9v11h11.28a2 2 0 0 0 2-1.7l1.38-9a2 2 0 0 0-2-2.3zM7 22H4a2 2 0 0 1-2-2v-7a2 2 0 0 1 2-2h3\"></path>","toggle-left":"<rect x=\"1\" y=\"5\" width=\"22\" height=\"14\" rx=\"7\" ry=\"7\"></rect><circle cx=\"8\" cy=\"12\" r=\"3\"></circle>","toggle-right":"<rect x=\"1\" y=\"5\" width=\"22\" height=\"14\" rx=\"7\" ry=\"7\"></rect><circle cx=\"16\" cy=\"12\" r=\"3\"></circle>","tool":"<path d=\"M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z\"></path>","trash-2":"<polyline points=\"3 6 5 6 21 6\"></polyline><path d=\"M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2\"></path><line x1=\"10\" y1=\"11\" x2=\"10\" y2=\"17\"></line><line x1=\"14\" y1=\"11\" x2=\"14\" y2=\"17\"></line>","trash":"<polyline points=\"3 6 5 6 21 6\"></polyline><path d=\"M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2\"></path>","trello":"<rect x=\"3\" y=\"3\" width=\"18\" height=\"18\" rx=\"2\" ry=\"2\"></rect><rect x=\"7\" y=\"7\" width=\"3\" height=\"9\"></rect><rect x=\"14\" y=\"7\" width=\"3\" height=\"5\"></rect>","trending-down":"<polyline points=\"23 18 13.5 8.5 8.5 13.5 1 6\"></polyline><polyline points=\"17 18 23 18 23 12\"></polyline>","trending-up":"<polyline points=\"23 6 13.5 15.5 8.5 10.5 1 18\"></polyline><polyline points=\"17 6 23 6 23 12\"></polyline>","triangle":"<path d=\"M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z\"></path>","truck":"<rect x=\"1\" y=\"3\" width=\"15\" height=\"13\"></rect><polygon points=\"16 8 20 8 23 11 23 16 16 16 16 8\"></polygon><circle cx=\"5.5\" cy=\"18.5\" r=\"2.5\"></circle><circle cx=\"18.5\" cy=\"18.5\" r=\"2.5\"></circle>","tv":"<rect x=\"2\" y=\"7\" width=\"20\" height=\"15\" rx=\"2\" ry=\"2\"></rect><polyline points=\"17 2 12 7 7 2\"></polyline>","twitch":"<path d=\"M21 2H3v16h5v4l4-4h5l4-4V2zm-10 9V7m5 4V7\"></path>","twitter":"<path d=\"M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-7.86 3v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5a4.5 4.5 0 0 0-.08-.83A7.72 7.72 0 0 0 23 3z\"></path>","type":"<polyline points=\"4 7 4 4 20 4 20 7\"></polyline><line x1=\"9\" y1=\"20\" x2=\"15\" y2=\"20\"></line><line x1=\"12\" y1=\"4\" x2=\"12\" y2=\"20\"></line>","umbrella":"<path d=\"M23 12a11.05 11.05 0 0 0-22 0zm-5 7a3 3 0 0 1-6 0v-7\"></path>","underline":"<path d=\"M6 3v7a6 6 0 0 0 6 6 6 6 0 0 0 6-6V3\"></path><line x1=\"4\" y1=\"21\" x2=\"20\" y2=\"21\"></line>","unlock":"<rect x=\"3\" y=\"11\" width=\"18\" height=\"11\" rx=\"2\" ry=\"2\"></rect><path d=\"M7 11V7a5 5 0 0 1 9.9-1\"></path>","upload-cloud":"<polyline points=\"16 16 12 12 8 16\"></polyline><line x1=\"12\" y1=\"12\" x2=\"12\" y2=\"21\"></line><path d=\"M20.39 18.39A5 5 0 0 0 18 9h-1.26A8 8 0 1 0 3 16.3\"></path><polyline points=\"16 16 12 12 8 16\"></polyline>","upload":"<path d=\"M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4\"></path><polyline points=\"17 8 12 3 7 8\"></polyline><line x1=\"12\" y1=\"3\" x2=\"12\" y2=\"15\"></line>","user-check":"<path d=\"M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2\"></path><circle cx=\"8.5\" cy=\"7\" r=\"4\"></circle><polyline points=\"17 11 19 13 23 9\"></polyline>","user-minus":"<path d=\"M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2\"></path><circle cx=\"8.5\" cy=\"7\" r=\"4\"></circle><line x1=\"23\" y1=\"11\" x2=\"17\" y2=\"11\"></line>","user-plus":"<path d=\"M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2\"></path><circle cx=\"8.5\" cy=\"7\" r=\"4\"></circle><line x1=\"20\" y1=\"8\" x2=\"20\" y2=\"14\"></line><line x1=\"23\" y1=\"11\" x2=\"17\" y2=\"11\"></line>","user-x":"<path d=\"M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2\"></path><circle cx=\"8.5\" cy=\"7\" r=\"4\"></circle><line x1=\"18\" y1=\"8\" x2=\"23\" y2=\"13\"></line><line x1=\"23\" y1=\"8\" x2=\"18\" y2=\"13\"></line>","user":"<path d=\"M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2\"></path><circle cx=\"12\" cy=\"7\" r=\"4\"></circle>","users":"<path d=\"M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2\"></path><circle cx=\"9\" cy=\"7\" r=\"4\"></circle><path d=\"M23 21v-2a4 4 0 0 0-3-3.87\"></path><path d=\"M16 3.13a4 4 0 0 1 0 7.75\"></path>","video-off":"<path d=\"M16 16v1a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h2m5.66 0H14a2 2 0 0 1 2 2v3.34l1 1L23 7v10\"></path><line x1=\"1\" y1=\"1\" x2=\"23\" y2=\"23\"></line>","video":"<polygon points=\"23 7 16 12 23 17 23 7\"></polygon><rect x=\"1\" y=\"5\" width=\"15\" height=\"14\" rx=\"2\" ry=\"2\"></rect>","voicemail":"<circle cx=\"5.5\" cy=\"11.5\" r=\"4.5\"></circle><circle cx=\"18.5\" cy=\"11.5\" r=\"4.5\"></circle><line x1=\"5.5\" y1=\"16\" x2=\"18.5\" y2=\"16\"></line>","volume-1":"<polygon points=\"11 5 6 9 2 9 2 15 6 15 11 19 11 5\"></polygon><path d=\"M15.54 8.46a5 5 0 0 1 0 7.07\"></path>","volume-2":"<polygon points=\"11 5 6 9 2 9 2 15 6 15 11 19 11 5\"></polygon><path d=\"M19.07 4.93a10 10 0 0 1 0 14.14M15.54 8.46a5 5 0 0 1 0 7.07\"></path>","volume-x":"<polygon points=\"11 5 6 9 2 9 2 15 6 15 11 19 11 5\"></polygon><line x1=\"23\" y1=\"9\" x2=\"17\" y2=\"15\"></line><line x1=\"17\" y1=\"9\" x2=\"23\" y2=\"15\"></line>","volume":"<polygon points=\"11 5 6 9 2 9 2 15 6 15 11 19 11 5\"></polygon>","watch":"<circle cx=\"12\" cy=\"12\" r=\"7\"></circle><polyline points=\"12 9 12 12 13.5 13.5\"></polyline><path d=\"M16.51 17.35l-.35 3.83a2 2 0 0 1-2 1.82H9.83a2 2 0 0 1-2-1.82l-.35-3.83m.01-10.7l.35-3.83A2 2 0 0 1 9.83 1h4.35a2 2 0 0 1 2 1.82l.35 3.83\"></path>","wifi-off":"<line x1=\"1\" y1=\"1\" x2=\"23\" y2=\"23\"></line><path d=\"M16.72 11.06A10.94 10.94 0 0 1 19 12.55\"></path><path d=\"M5 12.55a10.94 10.94 0 0 1 5.17-2.39\"></path><path d=\"M10.71 5.05A16 16 0 0 1 22.58 9\"></path><path d=\"M1.42 9a15.91 15.91 0 0 1 4.7-2.88\"></path><path d=\"M8.53 16.11a6 6 0 0 1 6.95 0\"></path><line x1=\"12\" y1=\"20\" x2=\"12.01\" y2=\"20\"></line>","wifi":"<path d=\"M5 12.55a11 11 0 0 1 14.08 0\"></path><path d=\"M1.42 9a16 16 0 0 1 21.16 0\"></path><path d=\"M8.53 16.11a6 6 0 0 1 6.95 0\"></path><line x1=\"12\" y1=\"20\" x2=\"12.01\" y2=\"20\"></line>","wind":"<path d=\"M9.59 4.59A2 2 0 1 1 11 8H2m10.59 11.41A2 2 0 1 0 14 16H2m15.73-8.27A2.5 2.5 0 1 1 19.5 12H2\"></path>","x-circle":"<circle cx=\"12\" cy=\"12\" r=\"10\"></circle><line x1=\"15\" y1=\"9\" x2=\"9\" y2=\"15\"></line><line x1=\"9\" y1=\"9\" x2=\"15\" y2=\"15\"></line>","x-octagon":"<polygon points=\"7.86 2 16.14 2 22 7.86 22 16.14 16.14 22 7.86 22 2 16.14 2 7.86 7.86 2\"></polygon><line x1=\"15\" y1=\"9\" x2=\"9\" y2=\"15\"></line><line x1=\"9\" y1=\"9\" x2=\"15\" y2=\"15\"></line>","x-square":"<rect x=\"3\" y=\"3\" width=\"18\" height=\"18\" rx=\"2\" ry=\"2\"></rect><line x1=\"9\" y1=\"9\" x2=\"15\" y2=\"15\"></line><line x1=\"15\" y1=\"9\" x2=\"9\" y2=\"15\"></line>","x":"<line x1=\"18\" y1=\"6\" x2=\"6\" y2=\"18\"></line><line x1=\"6\" y1=\"6\" x2=\"18\" y2=\"18\"></line>","youtube":"<path d=\"M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 11.75a29 29 0 0 0 .46 5.33A2.78 2.78 0 0 0 3.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2 29 29 0 0 0 .46-5.25 29 29 0 0 0-.46-5.33z\"></path><polygon points=\"9.75 15.02 15.5 11.75 9.75 8.48 9.75 15.02\"></polygon>","zap-off":"<polyline points=\"12.41 6.75 13 2 10.57 4.92\"></polyline><polyline points=\"18.57 12.91 21 10 15.66 10\"></polyline><polyline points=\"8 8 3 14 12 14 11 22 16 16\"></polyline><line x1=\"1\" y1=\"1\" x2=\"23\" y2=\"23\"></line>","zap":"<polygon points=\"13 2 3 14 12 14 11 22 21 10 12 10 13 2\"></polygon>","zoom-in":"<circle cx=\"11\" cy=\"11\" r=\"8\"></circle><line x1=\"21\" y1=\"21\" x2=\"16.65\" y2=\"16.65\"></line><line x1=\"11\" y1=\"8\" x2=\"11\" y2=\"14\"></line><line x1=\"8\" y1=\"11\" x2=\"14\" y2=\"11\"></line>","zoom-out":"<circle cx=\"11\" cy=\"11\" r=\"8\"></circle><line x1=\"21\" y1=\"21\" x2=\"16.65\" y2=\"16.65\"></line><line x1=\"8\" y1=\"11\" x2=\"14\" y2=\"11\"></line>"});
        var aliases = {
            'address-card':'user','bars':'menu','cart-plus':'shopping-cart','comment':'message-square',
            'comments':'message-circle','pencil':'edit-3','question-circle':'info','shopping-basket':'shopping-cart',
            'sign-in':'log-in','sign-out':'log-in','store':'shopping-bag'
        };

        function markup(name) {
            name = String(name || '').toLowerCase();
            if (aliases[name]) name = aliases[name];
            return iconPaths[name] || '<circle cx="12" cy="12" r="9"/><line x1="8" y1="12" x2="16" y2="12"/>';
        }

        function createSvg(name, options, source) {
            options = options || {};
            var svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
            var classes = ['feather', 'feather-' + String(name || 'icon').toLowerCase()];
            if (source && source.getAttribute('class')) classes.push(source.getAttribute('class'));
            svg.setAttribute('class', classes.join(' '));
            svg.setAttribute('viewBox', '0 0 24 24');
            svg.setAttribute('width', options.width || (source && source.getAttribute('width')) || 24);
            svg.setAttribute('height', options.height || (source && source.getAttribute('height')) || 24);
            svg.setAttribute('fill', 'none');
            svg.setAttribute('stroke', options.stroke || 'currentColor');
            svg.setAttribute('stroke-width', options['stroke-width'] || options.strokeWidth || 2);
            svg.setAttribute('stroke-linecap', 'round');
            svg.setAttribute('stroke-linejoin', 'round');
            svg.setAttribute('aria-hidden', source && source.getAttribute('aria-hidden') ? source.getAttribute('aria-hidden') : 'true');
            if (source) {
                Array.prototype.forEach.call(source.attributes || [], function (attr) {
                    if (attr.name === 'data-feather' || attr.name === 'class' || attr.name === 'width' || attr.name === 'height') return;
                    try { svg.setAttribute(attr.name, attr.value); } catch (e) {}
                });
            }
            svg.innerHTML = markup(name);
            return svg;
        }

        var iconsTarget = {};
        Object.keys(iconPaths).forEach(function (name) {
            iconsTarget[name] = { toSvg: function (options) { return createSvg(name, options || {}, null).outerHTML; } };
        });
        var icons = iconsTarget;

        window.feather = {
            icons: icons,
            replace: function (options) {
                options = options || {};
                arrayFrom(document.querySelectorAll('[data-feather]')).forEach(function (node) {
                    var name = String(node.getAttribute('data-feather') || '').trim().toLowerCase();
                    if (!name || /^(empty|none|null|undefined|-)$/.test(name)) {
                        node.removeAttribute('data-feather');
                        return;
                    }
                    var svg = createSvg(name, options, node);
                    if (node.parentNode) node.parentNode.replaceChild(svg, node);
                });
            },
            __zonelyLite: true
        };
    })();

    (function installBootstrapLite() {
        function getTarget(trigger) {
            if (!trigger) return null;
            var selector = trigger.getAttribute('data-bs-target') || trigger.getAttribute('data-target') || trigger.getAttribute('href');
            if (!selector || selector === '#') return null;
            try { return document.querySelector(selector); } catch (e) { return null; }
        }

        function componentStore() { return new WeakMap(); }

        class BaseComponent {
            constructor(element, options) {
                this._element = toElement(element);
                this._options = options || {};
                if (this._element) this.constructor._instances.set(this._element, this);
            }
            dispose() {
                if (this._element) this.constructor._instances.delete(this._element);
                this._element = null;
            }
            static getInstance(element) { return this._instances.get(toElement(element)) || null; }
            static getOrCreateInstance(element, options) { return this.getInstance(element) || new this(element, options); }
        }

        class Modal extends BaseComponent {
            show(relatedTarget) {
                var el = this._element;
                if (!el || el.classList.contains('show')) return;
                var evt = emit(el, 'show.bs.modal', { relatedTarget: relatedTarget || null }, true);
                if (evt.defaultPrevented) return;
                rememberOverlay(el, this, el.parentNode);
                el.style.display = 'block';
                el.removeAttribute('aria-hidden');
                el.setAttribute('aria-modal', 'true');
                el.setAttribute('role', 'dialog');
                el.classList.add('show');
                document.body.classList.add('modal-open');
                if (this._options.backdrop !== false && !document.querySelector('.modal-backdrop[data-zonely-runtime="1"]')) {
                    var backdrop = document.createElement('div');
                    backdrop.className = 'modal-backdrop fade show';
                    backdrop.setAttribute('data-zonely-runtime', '1');
                    document.body.appendChild(backdrop);
                    this._backdrop = backdrop;
                    if (this._options.backdrop !== 'static') {
                        var self = this;
                        backdrop.addEventListener('click', function () { self.hide(); });
                    }
                }
                if (this._options.focus !== false) {
                    var focusable = el.querySelector('[autofocus],input:not([disabled]),button:not([disabled]),select:not([disabled]),textarea:not([disabled]),[tabindex]:not([tabindex="-1"])');
                    if (focusable) try { focusable.focus({ preventScroll: true }); } catch (e) { focusable.focus(); }
                }
                emit(el, 'shown.bs.modal', { relatedTarget: relatedTarget || null }, false);
            }
            hide() {
                var el = this._element;
                if (!el || !el.classList.contains('show')) return;
                var evt = emit(el, 'hide.bs.modal', null, true);
                if (evt.defaultPrevented) return;
                el.classList.remove('show');
                el.setAttribute('aria-hidden', 'true');
                el.removeAttribute('aria-modal');
                el.style.display = 'none';
                if (this._backdrop && this._backdrop.parentNode) this._backdrop.parentNode.removeChild(this._backdrop);
                this._backdrop = null;
                if (!document.querySelector('.modal.show')) document.body.classList.remove('modal-open');
                viewOverlays.delete(el);
                emit(el, 'hidden.bs.modal', null, false);
            }
            toggle(relatedTarget) { if (this._element && this._element.classList.contains('show')) this.hide(); else this.show(relatedTarget); }
        }
        Modal._instances = componentStore();

        class Offcanvas extends BaseComponent {
            show(relatedTarget) {
                var el = this._element;
                if (!el || el.classList.contains('show')) return;
                var evt = emit(el, 'show.bs.offcanvas', { relatedTarget: relatedTarget || null }, true);
                if (evt.defaultPrevented) return;
                var portalNode = el;
                var formParent = el.parentElement && el.parentElement.tagName === 'FORM' ? el.parentElement : null;
                if (formParent && formParent.children.length === 1) portalNode = formParent;
                rememberOverlay(el, this, portalNode.parentNode);
                if (portalNode.parentNode && portalNode.parentNode !== document.body) {
                    this._portalNode = portalNode;
                    this._portalParent = portalNode.parentNode;
                    this._portalNextSibling = portalNode.nextSibling;
                    document.body.appendChild(portalNode);
                }
                el.style.visibility = 'visible'
                el.classList.add('show');
                el.removeAttribute('aria-hidden');
                el.setAttribute('aria-modal', 'true');
                if (this._options.scroll !== true) document.body.style.overflow = 'hidden';
                if (this._options.backdrop !== false) {
                    var backdrop = document.createElement('div');
                    backdrop.className = 'offcanvas-backdrop fade show';
                    backdrop.setAttribute('data-zonely-runtime', '1');
                    document.body.appendChild(backdrop);
                    this._backdrop = backdrop;
                    var self = this;
                    backdrop.addEventListener('click', function () { if (self._options.backdrop !== 'static') self.hide(); });
                }
                emit(el, 'shown.bs.offcanvas', { relatedTarget: relatedTarget || null }, false);
            }
            hide() {
                var el = this._element;
                if (!el || !el.classList.contains('show')) return;
                var evt = emit(el, 'hide.bs.offcanvas', null, true);
                if (evt.defaultPrevented) return;
                el.classList.remove('show');
                el.setAttribute('aria-hidden', 'true');
                el.removeAttribute('aria-modal');
                el.style.visibility = '';
                if (this._backdrop && this._backdrop.parentNode) this._backdrop.parentNode.removeChild(this._backdrop);
                this._backdrop = null;
                if (!document.querySelector(':is(.offcanvas,.offcanvas-sm,.offcanvas-md,.offcanvas-lg,.offcanvas-xl,.offcanvas-xxl).show')) document.body.style.overflow = '';
                if (this._portalNode && this._portalParent) {
                    if (this._portalNextSibling && this._portalNextSibling.parentNode === this._portalParent) {
                        this._portalParent.insertBefore(this._portalNode, this._portalNextSibling);
                    } else {
                        this._portalParent.appendChild(this._portalNode);
                    }
                }
                this._portalNode = null;
                this._portalParent = null;
                this._portalNextSibling = null;
                viewOverlays.delete(el);
                emit(el, 'hidden.bs.offcanvas', null, false);
            }
            toggle(relatedTarget) { if (this._element && this._element.classList.contains('show')) this.hide(); else this.show(relatedTarget); }
        }
        Offcanvas._instances = componentStore();

        class Collapse extends BaseComponent {
            show() {
                var el = this._element;
                if (!el || el.classList.contains('show')) return;
                var evt = emit(el, 'show.bs.collapse', null, true);
                if (evt.defaultPrevented) return;
                el.classList.add('show');
                el.style.height = '';
                this._syncTriggers(true);
                emit(el, 'shown.bs.collapse', null, false);
            }
            hide() {
                var el = this._element;
                if (!el || !el.classList.contains('show')) return;
                var evt = emit(el, 'hide.bs.collapse', null, true);
                if (evt.defaultPrevented) return;
                el.classList.remove('show');
                this._syncTriggers(false);
                emit(el, 'hidden.bs.collapse', null, false);
            }
            toggle() { if (this._element && this._element.classList.contains('show')) this.hide(); else this.show(); }
            _syncTriggers(open) {
                if (!this._element || !this._element.id) return;
                var selector = '[data-bs-target="#' + CSS.escape(this._element.id) + '"],[data-target="#' + CSS.escape(this._element.id) + '"],[href="#' + CSS.escape(this._element.id) + '"]';
                arrayFrom(document.querySelectorAll(selector)).forEach(function (trigger) {
                    trigger.classList.toggle('collapsed', !open);
                    trigger.setAttribute('aria-expanded', open ? 'true' : 'false');
                });
            }
        }
        Collapse._instances = componentStore();

        class Dropdown extends BaseComponent {
            _menu() {
                if (!this._element) return null;
                var parent = this._element.closest('.dropdown, .btn-group') || this._element.parentElement;
                return parent ? parent.querySelector('.dropdown-menu') : null;
            }
            show() {
                var el = this._element, menu = this._menu();
                if (!el || !menu || menu.classList.contains('show')) return;
                var evt = emit(el, 'show.bs.dropdown', null, true);
                if (evt.defaultPrevented) return;
                Dropdown.clearMenus(el);
                menu.classList.add('show');
                el.classList.add('show');
                el.setAttribute('aria-expanded', 'true');
                var parent = el.closest('.dropdown, .btn-group');
                if (parent) parent.classList.add('show');
                emit(el, 'shown.bs.dropdown', null, false);
            }
            hide() {
                var el = this._element, menu = this._menu();
                if (!el || !menu || !menu.classList.contains('show')) return;
                var evt = emit(el, 'hide.bs.dropdown', null, true);
                if (evt.defaultPrevented) return;
                menu.classList.remove('show');
                el.classList.remove('show');
                el.setAttribute('aria-expanded', 'false');
                var parent = el.closest('.dropdown, .btn-group');
                if (parent) parent.classList.remove('show');
                emit(el, 'hidden.bs.dropdown', null, false);
            }
            toggle() { var menu = this._menu(); if (menu && menu.classList.contains('show')) this.hide(); else this.show(); }
            static clearMenus(except) {
                arrayFrom(document.querySelectorAll('[data-bs-toggle="dropdown"],[data-toggle="dropdown"]')).forEach(function (trigger) {
                    if (trigger === except) return;
                    var instance = Dropdown.getInstance(trigger);
                    if (instance) instance.hide();
                    else {
                        var parent = trigger.closest('.dropdown, .btn-group');
                        var menu = parent && parent.querySelector('.dropdown-menu');
                        if (menu) menu.classList.remove('show');
                        if (parent) parent.classList.remove('show');
                        trigger.setAttribute('aria-expanded', 'false');
                    }
                });
            }
        }
        Dropdown._instances = componentStore();

        class Tab extends BaseComponent {
            show() {
                var el = this._element;
                if (!el || el.classList.contains('active')) return;
                var list = el.closest('.nav, [role="tablist"]') || el.parentElement;
                var current = list && list.querySelector('.active[data-bs-toggle="tab"],.active[data-toggle="tab"],.nav-link.active');
                if (current) {
                    var hideEvt = emit(current, 'hide.bs.tab', { relatedTarget: el }, true);
                    if (hideEvt.defaultPrevented) return;
                }
                var showEvt = emit(el, 'show.bs.tab', { relatedTarget: current || null }, true);
                if (showEvt.defaultPrevented) return;

                if (current) {
                    current.classList.remove('active');
                    current.setAttribute('aria-selected', 'false');
                    var currentPane = getTarget(current);
                    if (currentPane) currentPane.classList.remove('show', 'active');
                }
                el.classList.add('active');
                el.setAttribute('aria-selected', 'true');
                var pane = getTarget(el);
                if (pane) pane.classList.add('active', 'show');
                if (current) emit(current, 'hidden.bs.tab', { relatedTarget: el }, false);
                emit(el, 'shown.bs.tab', { relatedTarget: current || null }, false);
            }
        }
        Tab._instances = componentStore();

        class Tooltip extends BaseComponent {
            constructor(element, options) {
                super(element, options);
                this._tip = null;
                this._boundShow = this.show.bind(this);
                this._boundHide = this.hide.bind(this);
                if (this._element) {
                    this._element.addEventListener('mouseenter', this._boundShow);
                    this._element.addEventListener('focus', this._boundShow);
                    this._element.addEventListener('mouseleave', this._boundHide);
                    this._element.addEventListener('blur', this._boundHide);
                }
            }
            _content() { return this._options.title || (this._element && (this._element.getAttribute('data-bs-title') || this._element.getAttribute('title'))) || ''; }
            show() {
                if (!this._element || this._tip || !this._content()) return;
                var evt = emit(this._element, 'show.bs.tooltip', null, true);
                if (evt.defaultPrevented) return;
                var tip = document.createElement('div');
                tip.className = 'tooltip bs-tooltip-auto fade show';
                tip.setAttribute('role', 'tooltip');
                tip.innerHTML = '<div class="tooltip-arrow"></div><div class="tooltip-inner"></div>';
                tip.querySelector('.tooltip-inner').textContent = this._content();
                document.body.appendChild(tip);
                var rect = this._element.getBoundingClientRect();
                var tr = tip.getBoundingClientRect();
                tip.style.left = Math.max(4, rect.left + window.scrollX + rect.width / 2 - tr.width / 2) + 'px';
                tip.style.top = Math.max(4, rect.top + window.scrollY - tr.height - 8) + 'px';
                this._tip = tip;
                emit(this._element, 'shown.bs.tooltip', null, false);
            }
            hide() {
                if (!this._tip) return;
                var evt = emit(this._element, 'hide.bs.tooltip', null, true);
                if (evt.defaultPrevented) return;
                if (this._tip.parentNode) this._tip.parentNode.removeChild(this._tip);
                this._tip = null;
                emit(this._element, 'hidden.bs.tooltip', null, false);
            }
            dispose() {
                this.hide();
                if (this._element) {
                    this._element.removeEventListener('mouseenter', this._boundShow);
                    this._element.removeEventListener('focus', this._boundShow);
                    this._element.removeEventListener('mouseleave', this._boundHide);
                    this._element.removeEventListener('blur', this._boundHide);
                }
                super.dispose();
            }
        }
        Tooltip._instances = componentStore();

        class Popover extends Tooltip {
            _content() { return this._options.content || (this._element && this._element.getAttribute('data-bs-content')) || ''; }
            show() {
                if (!this._element || this._tip || (!this._content() && !this._options.title)) return;
                var evt = emit(this._element, 'show.bs.popover', null, true);
                if (evt.defaultPrevented) return;
                var tip = document.createElement('div');
                tip.className = 'popover bs-popover-auto fade show';
                tip.setAttribute('role', 'tooltip');
                var title = this._options.title || this._element.getAttribute('data-bs-title') || this._element.getAttribute('title') || '';
                tip.innerHTML = '<div class="popover-arrow"></div>' + (title ? '<h3 class="popover-header"></h3>' : '') + '<div class="popover-body"></div>';
                if (title) tip.querySelector('.popover-header').textContent = title;
                tip.querySelector('.popover-body').textContent = this._content();
                document.body.appendChild(tip);
                var rect = this._element.getBoundingClientRect(), tr = tip.getBoundingClientRect();
                tip.style.left = Math.max(4, rect.left + window.scrollX + rect.width / 2 - tr.width / 2) + 'px';
                tip.style.top = rect.bottom + window.scrollY + 8 + 'px';
                this._tip = tip;
                emit(this._element, 'shown.bs.popover', null, false);
            }
            hide() {
                if (!this._tip) return;
                var evt = emit(this._element, 'hide.bs.popover', null, true);
                if (evt.defaultPrevented) return;
                if (this._tip.parentNode) this._tip.parentNode.removeChild(this._tip);
                this._tip = null;
                emit(this._element, 'hidden.bs.popover', null, false);
            }
        }
        Popover._instances = componentStore();

        class Carousel extends BaseComponent {
            constructor(element, options) {
                super(element, options);
                this._index = this._activeIndex();
                this._timer = null;
                if (this._options.ride === 'carousel' || (this._element && this._element.getAttribute('data-bs-ride') === 'carousel')) this.cycle();
            }
            _items() { return this._element ? arrayFrom(this._element.querySelectorAll('.carousel-item')) : []; }
            _activeIndex() { var items = this._items(); for (var i = 0; i < items.length; i++) if (items[i].classList.contains('active')) return i; return 0; }
            to(index) {
                var items = this._items();
                if (!items.length) return;
                index = ((Number(index) || 0) % items.length + items.length) % items.length;
                var from = this._activeIndex();
                if (from === index) return;
                var evt = emit(this._element, 'slide.bs.carousel', { from: from, to: index, direction: index > from ? 'left' : 'right' }, true);
                if (evt.defaultPrevented) return;
                items.forEach(function (item, i) { item.classList.toggle('active', i === index); });
                arrayFrom(this._element.querySelectorAll('[data-bs-slide-to]')).forEach(function (indicator) {
                    indicator.classList.toggle('active', Number(indicator.getAttribute('data-bs-slide-to')) === index);
                });
                this._index = index;
                emit(this._element, 'slid.bs.carousel', { from: from, to: index, direction: index > from ? 'left' : 'right' }, false);
            }
            next() { this.to(this._activeIndex() + 1); }
            prev() { this.to(this._activeIndex() - 1); }
            pause() { if (this._timer) window.clearInterval(this._timer); this._timer = null; }
            cycle() { var self = this; this.pause(); var interval = Number(this._options.interval || (this._element && this._element.getAttribute('data-bs-interval')) || 5000); if (interval > 0) this._timer = window.setInterval(function () { self.next(); }, interval); }
            dispose() { this.pause(); super.dispose(); }
        }
        Carousel._instances = componentStore();

        window.bootstrap = {
            Modal: Modal,
            Offcanvas: Offcanvas,
            Collapse: Collapse,
            Dropdown: Dropdown,
            Tab: Tab,
            Tooltip: Tooltip,
            Popover: Popover,
            Carousel: Carousel,
            __zonelyLite: true
        };

        document.addEventListener('click', function (event) {
            var dismiss = event.target.closest('[data-bs-dismiss],[data-dismiss]');
            if (dismiss) {
                var type = dismiss.getAttribute('data-bs-dismiss') || dismiss.getAttribute('data-dismiss');
                if (type === 'modal') {
                    var modal = dismiss.closest('.modal');
                    if (modal) Modal.getOrCreateInstance(modal).hide();
                } else if (type === 'offcanvas') {
                    var offcanvas = getTarget(dismiss) || dismiss.closest('.offcanvas,.offcanvas-sm,.offcanvas-md,.offcanvas-lg,.offcanvas-xl,.offcanvas-xxl');
                    if (offcanvas) Offcanvas.getOrCreateInstance(offcanvas).hide();
                }
                return;
            }

            var trigger = event.target.closest('[data-bs-toggle],[data-toggle]');
            if (!trigger) {
                Dropdown.clearMenus(null);
                return;
            }
            var type = trigger.getAttribute('data-bs-toggle') || trigger.getAttribute('data-toggle');
            if (type === 'modal') {
                event.preventDefault();
                var modalTarget = getTarget(trigger);
                if (modalTarget) Modal.getOrCreateInstance(modalTarget).show(trigger);
            } else if (type === 'offcanvas') {
                event.preventDefault();
                var offcanvasTarget = getTarget(trigger);
                if (offcanvasTarget) Offcanvas.getOrCreateInstance(offcanvasTarget).show(trigger);
            } else if (type === 'collapse') {
                event.preventDefault();
                var collapseTarget = getTarget(trigger);
                if (collapseTarget) Collapse.getOrCreateInstance(collapseTarget, { toggle: false }).toggle();
            } else if (type === 'dropdown') {
                event.preventDefault();
                event.stopPropagation();
                Dropdown.getOrCreateInstance(trigger).toggle();
            } else if (type === 'tab' || type === 'pill' || type === 'list') {
                event.preventDefault();
                Tab.getOrCreateInstance(trigger).show();
            } else if (type === 'tooltip') {
                Tooltip.getOrCreateInstance(trigger).show();
            } else if (type === 'popover') {
                Popover.getOrCreateInstance(trigger).show();
            }

            var slide = trigger.getAttribute('data-bs-slide');
            var slideTo = trigger.getAttribute('data-bs-slide-to');
            if (slide || slideTo != null) {
                var carouselTarget = getTarget(trigger) || trigger.closest('.carousel');
                if (carouselTarget) {
                    var carousel = Carousel.getOrCreateInstance(carouselTarget);
                    if (slideTo != null) carousel.to(Number(slideTo));
                    else if (slide === 'prev') carousel.prev();
                    else carousel.next();
                }
            }
        });

        document.addEventListener('keydown', function (event) {
            if (event.key !== 'Escape') return;
            var modal = document.querySelector('.modal.show');
            if (modal) { Modal.getOrCreateInstance(modal).hide(); return; }
            var offcanvas = document.querySelector(':is(.offcanvas,.offcanvas-sm,.offcanvas-md,.offcanvas-lg,.offcanvas-xl,.offcanvas-xxl).show');
            if (offcanvas) Offcanvas.getOrCreateInstance(offcanvas).hide();
        });
    })();

    (function installSwalLite() {
        var state = { container: null, popup: null, html: null, input: null, confirm: null, validation: null, resolve: null, timer: null, options: null, loading: false };

        function applyClasses(node, value) {
            if (!node || !value) return;
            String(value).split(/\s+/).filter(Boolean).forEach(function (name) { node.classList.add(name); });
        }

        function normalizeOptions(args) {
            if (args.length === 1 && args[0] && typeof args[0] === 'object') return Object.assign({}, args[0]);
            return { title: args[0] || '', text: args[1] || '', icon: args[2] || undefined };
        }

        function reducedMotion() {
            return !!(window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches);
        }

        function close(result, immediate) {
            if (!state.container) return;
            var options = state.options || {};
            if (state.timer) window.clearTimeout(state.timer);
            if (state.keyHandler) document.removeEventListener('keydown', state.keyHandler);
            safeCall(options.willClose, state.popup, [state.popup]);
            var container = state.container;
            var popup = state.popup;
            var resolver = state.resolve;
            state.container = state.popup = state.html = state.input = state.confirm = state.validation = null;
            state.timer = null;
            state.keyHandler = null;
            state.options = null;
            state.loading = false;
            state.resolve = null;

            var finalResult = result || { isConfirmed: false, isDenied: false, isDismissed: true, dismiss: 'close' };
            function finish() {
                if (container.parentNode) container.parentNode.removeChild(container);
                if (!document.querySelector('.swal2-container')) document.body.classList.remove('swal2-shown', 'swal2-height-auto');
                safeCall(options.didClose, popup, [popup]);
                if (resolver) resolver(finalResult);
            }

            if (immediate || options.animation === false || reducedMotion()) {
                finish();
                return;
            }

            container.classList.remove('swal2-backdrop-show');
            container.classList.add('swal2-backdrop-hide');
            popup.classList.remove('swal2-show');
            popup.classList.add('swal2-hide');
            var hideClass = options.hideClass || {};
            if (typeof hideClass === 'string') applyClasses(popup, hideClass);
            else {
                applyClasses(container, hideClass.backdrop);
                applyClasses(popup, hideClass.popup);
            }
            window.setTimeout(finish, 210);
        }

        function valueFromInput() {
            if (!state.input) return undefined;
            if (state.input.type === 'checkbox') return !!state.input.checked;
            return state.input.value;
        }

        function setLoading(on) {
            state.loading = !!on;
            if (!state.confirm) return;
            state.confirm.disabled = !!on;
            state.confirm.classList.toggle('swal2-loading', !!on);
            if (on) {
                state.confirm.setAttribute('data-zonely-old-text', state.confirm.textContent || '');
                state.confirm.innerHTML = '<span class="zonely-swal-spinner" aria-hidden="true"></span>';
            } else if (state.confirm.hasAttribute('data-zonely-old-text')) {
                state.confirm.textContent = state.confirm.getAttribute('data-zonely-old-text') || '';
                state.confirm.removeAttribute('data-zonely-old-text');
            }
        }

        function fire() {
            var options = normalizeOptions(arguments);
            if (state.container) close({ isConfirmed: false, isDenied: false, isDismissed: true, dismiss: 'replace' }, true);

            return new Promise(function (resolve) {
                state.resolve = resolve;
                state.options = options;

                var toast = options.toast === true && options.position === 'top-end';
                var container = document.createElement('div');
                container.className = toast ? 'swal2-container swal2-top-end swal2-toast-container' : 'swal2-container swal2-center swal2-backdrop-show';
                container.setAttribute('role', 'presentation');
                var popup = document.createElement('div');
                popup.className = toast ? 'swal2-popup swal2-toast' : 'swal2-popup swal2-modal';
                popup.setAttribute('role', toast ? 'status' : 'dialog');
                if (!toast) popup.setAttribute('aria-modal', 'true');
                popup.setAttribute('tabindex', '-1');
                if (toast) {
                    Object.assign(container.style, { inset: '0 0 auto auto', width: 'auto', maxWidth: '100vw', pointerEvents: 'none' });
                    popup.style.pointerEvents = 'auto';
                }

                var custom = options.customClass || {};
                if (typeof custom === 'string') applyClasses(popup, custom);
                else {
                    applyClasses(container, custom.container);
                    applyClasses(popup, custom.popup);
                }

                if (options.showCloseButton) {
                    var closeButton = document.createElement('button');
                    closeButton.type = 'button';
                    closeButton.className = 'swal2-close';
                    closeButton.setAttribute('aria-label', options.closeButtonAriaLabel || 'Close');
                    closeButton.innerHTML = '&times;';
                    closeButton.addEventListener('click', function () { close({ isConfirmed: false, isDenied: false, isDismissed: true, dismiss: 'close' }); });
                    popup.appendChild(closeButton);
                }

                if (options.icon) {
                    var icon = document.createElement('div');
                    icon.className = 'swal2-icon swal2-' + options.icon + ' swal2-icon-show';
                    icon.innerHTML = options.icon === 'success' ? '<span class="swal2-success-line-tip"></span><span class="swal2-success-line-long"></span>' :
                        options.icon === 'error' ? '<span class="swal2-x-mark"><span class="swal2-x-mark-line-left"></span><span class="swal2-x-mark-line-right"></span></span>' :
                        '<span class="swal2-icon-content">' + (options.icon === 'warning' ? '!' : options.icon === 'question' ? '?' : 'i') + '</span>';
                    popup.appendChild(icon);
                }

                var titleValue = options.titleText ?? options.title;
                if (titleValue != null && titleValue !== '') {
                    var title = document.createElement('h2');
                    title.className = 'swal2-title';
                    if (options.titleText != null) title.textContent = options.titleText;
                    else title.innerHTML = String(options.title);
                    if (custom && typeof custom === 'object') applyClasses(title, custom.title);
                    popup.appendChild(title);
                }

                var html = document.createElement('div');
                html.className = 'swal2-html-container';
                if (options.html != null) html.innerHTML = String(options.html);
                else if (options.text != null) html.textContent = String(options.text);
                if (custom && typeof custom === 'object') applyClasses(html, custom.htmlContainer);
                popup.appendChild(html);

                var input = null;
                if (options.input) {
                    if (options.input === 'textarea') input = document.createElement('textarea');
                    else if (options.input === 'select') input = document.createElement('select');
                    else {
                        input = document.createElement('input');
                        input.type = options.input === 'checkbox' ? 'checkbox' : options.input;
                    }
                    input.className = 'swal2-input';
                    if (options.inputValue != null) {
                        if (input.type === 'checkbox') input.checked = !!options.inputValue;
                        else input.value = String(options.inputValue);
                    }
                    if (options.inputPlaceholder) input.setAttribute('placeholder', options.inputPlaceholder);
                    Object.keys(options.inputAttributes || {}).forEach(function (key) { input.setAttribute(key, options.inputAttributes[key]); });
                    if (options.inputOptions && input.tagName === 'SELECT') {
                        Object.keys(options.inputOptions).forEach(function (key) {
                            var opt = document.createElement('option'); opt.value = key; opt.textContent = options.inputOptions[key]; input.appendChild(opt);
                        });
                    }
                    if (custom && typeof custom === 'object') applyClasses(input, custom.input);
                    popup.appendChild(input);
                }

                var validation = document.createElement('div');
                validation.className = 'swal2-validation-message';
                validation.style.display = 'none';
                popup.appendChild(validation);

                var actions = document.createElement('div');
                actions.className = 'swal2-actions';
                if (options.reverseButtons) actions.classList.add('swal2-actions-reverse');

                var confirm = document.createElement('button');
                confirm.type = 'button';
                confirm.className = 'swal2-confirm swal2-styled';
                confirm.textContent = options.confirmButtonText || 'OK';
                if (options.confirmButtonColor) confirm.style.backgroundColor = options.confirmButtonColor;
                if (custom && typeof custom === 'object') applyClasses(confirm, custom.confirmButton);

                var deny = document.createElement('button');
                deny.type = 'button';
                deny.className = 'swal2-deny swal2-styled';
                deny.textContent = options.denyButtonText || 'No';
                if (custom && typeof custom === 'object') applyClasses(deny, custom.denyButton);

                var cancel = document.createElement('button');
                cancel.type = 'button';
                cancel.className = 'swal2-cancel swal2-styled';
                cancel.textContent = options.cancelButtonText || 'Cancel';
                if (options.cancelButtonColor) cancel.style.backgroundColor = options.cancelButtonColor;
                if (custom && typeof custom === 'object') applyClasses(cancel, custom.cancelButton);

                if (options.showConfirmButton !== false) actions.appendChild(confirm);
                if (options.showDenyButton) actions.appendChild(deny);
                if (options.showCancelButton) actions.appendChild(cancel);
                if (actions.children.length) popup.appendChild(actions);

                container.appendChild(popup);
                document.body.appendChild(container);
                if (!toast) document.body.classList.add('swal2-shown', 'swal2-height-auto');

                if (options.animation !== false && !reducedMotion()) {
                    popup.classList.add('swal2-show');
                    var showClass = options.showClass || {};
                    if (typeof showClass === 'string') applyClasses(popup, showClass);
                    else {
                        applyClasses(container, showClass.backdrop);
                        applyClasses(popup, showClass.popup);
                    }
                }

                state.container = container;
                state.popup = popup;
                state.html = html;
                state.input = input;
                state.confirm = confirm;
                state.validation = validation;

                function dismiss(reason) { close({ isConfirmed: false, isDenied: false, isDismissed: true, dismiss: reason }); }

                confirm.addEventListener('click', function () {
                    if (state.loading) return;
                    var value = valueFromInput();
                    var validatorResult = safeCall(options.inputValidator, popup, [value]);
                    Promise.resolve(validatorResult).then(function (message) {
                        if (message) { Swal.showValidationMessage(message); return; }
                        if (typeof options.preConfirm !== 'function') {
                            close({ isConfirmed: true, isDenied: false, isDismissed: false, value: value });
                            return;
                        }
                        setLoading(true);
                        var result;
                        try { result = options.preConfirm(value); }
                        catch (error) { setLoading(false); Swal.showValidationMessage(error && error.message ? error.message : String(error)); return; }
                        Promise.resolve(result).then(function (preValue) {
                            setLoading(false);
                            if (preValue === false || (state.validation && state.validation.style.display !== 'none')) return;
                            close({ isConfirmed: true, isDenied: false, isDismissed: false, value: preValue === undefined ? value : preValue });
                        }).catch(function (error) {
                            setLoading(false);
                            Swal.showValidationMessage(error && error.message ? error.message : String(error));
                        });
                    });
                });
                deny.addEventListener('click', function () { close({ isConfirmed: false, isDenied: true, isDismissed: false, value: valueFromInput() }); });
                cancel.addEventListener('click', function () { dismiss('cancel'); });

                container.addEventListener('mousedown', function (event) {
                    if (event.target !== container) return;
                    var allowed = typeof options.allowOutsideClick === 'function' ? safeCall(options.allowOutsideClick, popup, []) : options.allowOutsideClick !== false;
                    if (allowed) dismiss('backdrop');
                });

                function onKey(event) {
                    if (event.key !== 'Escape' || !state.container) return;
                    var allowed = typeof options.allowEscapeKey === 'function' ? safeCall(options.allowEscapeKey, popup, []) : options.allowEscapeKey !== false;
                    if (allowed) { event.preventDefault(); dismiss('esc'); }
                }
                state.keyHandler = onKey;
                document.addEventListener('keydown', onKey);

                safeCall(options.didOpen, popup, [popup]);
                safeCall(options.didRender, popup, [popup]);

                if (options.timer && Number(options.timer) > 0) {
                    state.timer = window.setTimeout(function () { dismiss('timer'); }, Number(options.timer));
                }
                if (!toast) {
                    if (input) input.focus();
                    else if (options.focusConfirm !== false && options.showConfirmButton !== false) confirm.focus();
                    else popup.focus();
                }
            });
        }

        var Swal = {
            fire: fire,
            close: function () { close({ isConfirmed: false, isDenied: false, isDismissed: true, dismiss: 'close' }); },
            showLoading: function () { setLoading(true); },
            showValidationMessage: function (message) {
                if (!state.validation) return;
                state.validation.textContent = String(message == null ? '' : message);
                state.validation.style.display = message ? 'flex' : 'none';
                if (message) setLoading(false);
            },
            getContainer: function () { return state.container; },
            getPopup: function () { return state.popup; },
            getHtmlContainer: function () { return state.html; },
            isVisible: function () { return !!(state.container && document.documentElement.contains(state.container)); },
            isLoading: function () { return !!state.loading; },
            __zonelyLite: true
        };
        window.Swal = Swal;
        window.swal = Swal.fire;
    })();

    function installJQueryPlugins($) {
        if (!$ || !$.fn) return false;
        installBootstrapJQueryBridges($);
        installSelect2($);
        installDataTables($);
        runtime.jqueryReady = true;
        try { document.dispatchEvent(new CustomEvent('zonely:ui-runtime-ready', { detail: { version: VERSION } })); } catch (e) {}
        return true;
    }

    function installBootstrapJQueryBridges($) {
        var components = window.bootstrap || {};
        var map = {
            modal: 'Modal',
            offcanvas: 'Offcanvas',
            collapse: 'Collapse',
            dropdown: 'Dropdown',
            tab: 'Tab',
            tooltip: 'Tooltip',
            popover: 'Popover',
            carousel: 'Carousel'
        };

        Object.keys(map).forEach(function (pluginName) {
            var Component = components[map[pluginName]];
            if (!Component || ($.fn[pluginName] && !$.fn[pluginName].__zonelyLite)) return;

            $.fn[pluginName] = function (command, value) {
                this.each(function () {
                    var options = command && typeof command === 'object' ? command : {};
                    var instance = Component.getOrCreateInstance(this, options);
                    if (typeof command === 'string' && typeof instance[command] === 'function') {
                        instance[command](value);
                    }
                });
                return this;
            };
            $.fn[pluginName].__zonelyLite = true;
        });
    }

    function installSelect2($) {
        if ($.fn.select2 && $.fn.select2.__zonelyLite) return;

        function normalizeItem(item) {
            if (item == null) return { id: '', text: '' };
            if (typeof item !== 'object') return { id: item, text: String(item) };
            if (item.text == null) item.text = item.name != null ? item.name : (item.id != null ? String(item.id) : '');
            return item;
        }

        function renderTemplate(target, renderer, item) {
            target.innerHTML = '';
            var output = typeof renderer === 'function' ? safeCall(renderer, null, [item]) : item.text;
            if (output && output.jquery) output = output[0];
            if (output && output.nodeType) target.appendChild(output.cloneNode(true));
            else if (output != null) target.innerHTML = String(output);
        }

        class Select2Lite {
            constructor(element, options) {
                this.el = element;
                this.$el = $(element);
                this.options = $.extend(true, {
                    width: 'resolve',
                    allowClear: false,
                    minimumInputLength: 0,
                    placeholder: element.getAttribute('placeholder') || '',
                    closeOnSelect: true
                }, options || {});
                this.opened = false;
                this.request = null;
                this.timer = null;
                this._build();
                this._bind();
                this.refresh();
                this.$el.data('select2', this);
            }

            _build() {
                this.el.classList.add('select2-hidden-accessible');
                this.el.setAttribute('aria-hidden', 'true');
                this.el.setAttribute('tabindex', '-1');

                var container = document.createElement('span');
                container.className = 'select2 select2-container select2-container--default';
                container.setAttribute('dir', this.options.dir || 'ltr');
                var width = this.options.width;
                if (width === '100%') container.style.width = '100%';
                else if (width && width !== 'resolve') container.style.width = width;
                else container.style.width = this.el.style.width || '100%';

                var selectionWrap = document.createElement('span');
                selectionWrap.className = 'selection';
                var selection = document.createElement('span');
                selection.className = 'select2-selection ' + (this.el.multiple ? 'select2-selection--multiple' : 'select2-selection--single');
                selection.setAttribute('role', 'combobox');
                selection.setAttribute('aria-haspopup', 'true');
                selection.setAttribute('aria-expanded', 'false');

                var rendered = document.createElement('span');
                rendered.className = 'select2-selection__rendered';
                selection.appendChild(rendered);

                if (!this.el.multiple) {
                    var arrow = document.createElement('span');
                    arrow.className = 'select2-selection__arrow';
                    arrow.setAttribute('role', 'presentation');
                    arrow.innerHTML = '<b role="presentation"></b>';
                    selection.appendChild(arrow);
                }
                selectionWrap.appendChild(selection);
                container.appendChild(selectionWrap);

                this.container = container;
                this.selection = selection;
                this.rendered = rendered;
                this.el.insertAdjacentElement('afterend', container);
            }

            _bind() {
                var self = this;
                this._selectionClick = function (event) { event.preventDefault(); self.opened ? self.close() : self.open(); };
                this.selection.addEventListener('click', this._selectionClick);
                this._change = function () { self.refresh(); };
                this.el.addEventListener('change', this._change);
            }

            _selectedItems() {
                var self = this;
                return arrayFrom(this.el.options).filter(function (opt) { return opt.selected; }).map(function (opt) {
                    return normalizeItem($.extend({}, $(opt).data(), { id: opt.value, text: opt.text, element: opt, selected: true }));
                });
            }

            refresh() {
                var selected = this._selectedItems();
                this.rendered.innerHTML = '';
                var oldClear = this.selection.querySelector('.select2-selection__clear');
                if (oldClear && oldClear.parentNode) oldClear.parentNode.removeChild(oldClear);
                if (!selected.length || (selected.length === 1 && selected[0].id === '' && this.options.placeholder)) {
                    var placeholder = document.createElement('span');
                    placeholder.className = 'select2-selection__placeholder';
                    placeholder.textContent = this.options.placeholder || '';
                    this.rendered.appendChild(placeholder);
                    return;
                }
                if (this.el.multiple) {
                    var self = this;
                    selected.forEach(function (item) {
                        var choice = document.createElement('li');
                        choice.className = 'select2-selection__choice';
                        renderTemplate(choice, self.options.templateSelection, item);
                        self.rendered.appendChild(choice);
                    });
                } else renderTemplate(this.rendered, this.options.templateSelection, selected[0]);

                if (this.options.allowClear && selected.length && !this.el.multiple) {
                    var self = this;
                    var clear = document.createElement('button');
                    clear.type = 'button';
                    clear.className = 'select2-selection__clear';
                    clear.setAttribute('aria-label', 'Clear selection');
                    clear.innerHTML = '&times;';
                    clear.addEventListener('click', function (event) {
                        event.preventDefault();
                        event.stopPropagation();
                        self.clear();
                    });
                    this.selection.insertBefore(clear, this.rendered);
                }
            }

            _dropdownParent() {
                var parent = this.options.dropdownParent;
                if (parent && parent.jquery) parent = parent[0];
                return toElement(parent) || document.body;
            }

            _buildDropdown() {
                var shell = document.createElement('span');
                shell.className = 'select2-container select2-container--default select2-container--open';
                shell.style.position = 'absolute';
                shell.style.zIndex = '2147483000';
                var dropdown = document.createElement('span');
                dropdown.className = 'select2-dropdown select2-dropdown--below';

                var searchWrap = document.createElement('span');
                searchWrap.className = 'select2-search select2-search--dropdown';
                var input = document.createElement('input');
                input.className = 'select2-search__field';
                input.type = 'search';
                input.autocomplete = 'off';
                input.setAttribute('role', 'searchbox');
                searchWrap.appendChild(input);
                dropdown.appendChild(searchWrap);

                var results = document.createElement('span');
                results.className = 'select2-results';
                var list = document.createElement('ul');
                list.className = 'select2-results__options';
                list.setAttribute('role', 'listbox');
                results.appendChild(list);
                dropdown.appendChild(results);
                shell.appendChild(dropdown);

                this.dropdownShell = shell;
                this.dropdown = dropdown;
                this.searchInput = input;
                this.results = list;
                this._dropdownParent().appendChild(shell);
                this._position();
            }

            _position() {
                if (!this.dropdownShell) return;
                var rect = this.container.getBoundingClientRect();
                var parent = this._dropdownParent();
                var parentRect = parent === document.body ? { left: 0, top: 0 } : parent.getBoundingClientRect();
                var scrollLeft = parent === document.body ? window.scrollX : parent.scrollLeft;
                var scrollTop = parent === document.body ? window.scrollY : parent.scrollTop;
                this.dropdownShell.style.left = (rect.left - parentRect.left + scrollLeft) + 'px';
                this.dropdownShell.style.top = (rect.bottom - parentRect.top + scrollTop) + 'px';
                this.dropdownShell.style.width = rect.width + 'px';
            }

            open() {
                if (this.opened || this.el.disabled) return;
                this.opened = true;
                this.container.classList.add('select2-container--open');
                this.selection.setAttribute('aria-expanded', 'true');
                this._buildDropdown();
                this._bindDropdown();
                this.query('');
                emit(this.el, 'select2:open', null, false);
                var self = this;
                window.setTimeout(function () { if (self.searchInput) self.searchInput.focus(); }, 0);
            }

            close() {
                if (!this.opened) return;
                this.opened = false;
                this.container.classList.remove('select2-container--open');
                this.selection.setAttribute('aria-expanded', 'false');
                window.clearTimeout(this.timer);
                this.timer = null;
                if (this.request && typeof this.request.abort === 'function') try { this.request.abort(); } catch (e) {}
                if (this.dropdownShell && this.dropdownShell.parentNode) this.dropdownShell.parentNode.removeChild(this.dropdownShell);
                this.dropdownShell = this.dropdown = this.searchInput = this.results = null;
                if (this._outside) document.removeEventListener('mousedown', this._outside, true);
                emit(this.el, 'select2:close', null, false);
            }

            _bindDropdown() {
                var self = this;
                this.searchInput.addEventListener('input', function () {
                    window.clearTimeout(self.timer);
                    var delay = self.options.ajax && Number(self.options.ajax.delay || 0);
                    self.timer = window.setTimeout(function () { self.query(self.searchInput.value || ''); }, delay || 0);
                });
                this._outside = function (event) {
                    if (!self.opened) return;
                    if (self.container.contains(event.target) || (self.dropdownShell && self.dropdownShell.contains(event.target))) return;
                    self.close();
                };
                document.addEventListener('mousedown', this._outside, true);
            }

            query(term) {
                term = String(term || '');
                var minimum = Number(this.options.minimumInputLength || 0);
                if (term.length < minimum) {
                    this._renderMessage(minimum ? ('En az ' + minimum + (" "+(window.ZonelyI18n?.t("ui_c0c54cbf732729aa")??"karakter yazın")+"")) : '');
                    return;
                }
                if (this.options.ajax && this.options.ajax.url) this._queryAjax(term);
                else {
                    var items = arrayFrom(this.el.options).map(function (opt) {
                        return normalizeItem($.extend({}, $(opt).data(), { id: opt.value, text: opt.text, element: opt, disabled: opt.disabled, selected: opt.selected }));
                    }).filter(function (item) { return !term || String(item.text || '').toLowerCase().indexOf(term.toLowerCase()) !== -1; });
                    this._renderResults(items);
                }
            }

            _queryAjax(term) {
                var self = this, ajax = this.options.ajax || {};
                if (this.request && typeof this.request.abort === 'function') try { this.request.abort(); } catch (e) {}
                this._renderMessage((""+(window.ZonelyI18n?.t("ui_1fd83bd022541201")??"Aranıyor…")+""));
                var data = typeof ajax.data === 'function' ? ajax.data({ term: term, page: 1 }) : (ajax.data || { q: term });
                this.request = $.ajax({
                    url: typeof ajax.url === 'function' ? ajax.url({ term: term }) : ajax.url,
                    type: ajax.type || ajax.method || 'GET',
                    dataType: ajax.dataType || 'json',
                    data: data,
                    cache: ajax.cache !== false
                }).done(function (payload) {
                    var processed = typeof ajax.processResults === 'function' ? ajax.processResults(payload, { term: term, page: 1 }) : payload;
                    self._renderResults(processed && Array.isArray(processed.results) ? processed.results : (Array.isArray(processed) ? processed : []));
                }).fail(function (xhr, status) {
                    if (status !== 'abort') self._renderMessage((""+(window.ZonelyI18n?.t("ui_b27d025655f1ee74")??"Sonuç yüklenemedi")+""));
                });
            }

            _renderMessage(message) {
                if (!this.results) return;
                this.results.innerHTML = '<li class="select2-results__option select2-results__message" role="alert">' + escapeHtml(message) + '</li>';
            }

            _renderResults(items) {
                if (!this.results) return;
                var self = this;
                this.results.innerHTML = '';
                items = (items || []).map(normalizeItem);
                if (!items.length) { this._renderMessage((""+(window.ZonelyI18n?.t("ui_5fa395223d162a6a")??"Sonuç bulunamadı")+"")); return; }
                items.forEach(function (item) {
                    var li = document.createElement('li');
                    li.className = 'select2-results__option select2-results__option--selectable';
                    li.setAttribute('role', 'option');
                    li.setAttribute('aria-selected', item.selected ? 'true' : 'false');
                    if (item.disabled) { li.setAttribute('aria-disabled', 'true'); li.classList.remove('select2-results__option--selectable'); }
                    renderTemplate(li, self.options.templateResult, item);
                    if (!item.disabled) li.addEventListener('mousedown', function (event) { event.preventDefault(); self.select(item); });
                    self.results.appendChild(li);
                });
            }

            select(item) {
                item = normalizeItem(item);
                if (this.el.multiple) {
                    var option = arrayFrom(this.el.options).filter(function (opt) { return String(opt.value) === String(item.id); })[0];
                    if (!option) { option = new Option(item.text, item.id, true, true); this.el.add(option); }
                    $(option).data(item);
                    option.selected = true;
                } else {
                    var found = arrayFrom(this.el.options).filter(function (opt) { return String(opt.value) === String(item.id); })[0];
                    if (!found) { found = new Option(item.text, item.id, true, true); this.el.add(found); }
                    $(found).data(item);
                    this.el.value = String(item.id);
                    found.selected = true;
                }
                $(this.el).trigger({ type: 'select2:select', params: { data: item } });
                $(this.el).trigger('change');
                this.refresh();
                if (this.options.closeOnSelect !== false) this.close();
            }

            clear() {
                if (this.el.multiple) arrayFrom(this.el.options).forEach(function (opt) { opt.selected = false; });
                else this.el.value = '';
                $(this.el).trigger('select2:clear').trigger('change');
                this.refresh();
            }

            data() { return this._selectedItems(); }

            destroy() {
                this.close();
                this.selection.removeEventListener('click', this._selectionClick);
                this.el.removeEventListener('change', this._change);
                if (this.container && this.container.parentNode) this.container.parentNode.removeChild(this.container);
                this.el.classList.remove('select2-hidden-accessible');
                this.el.removeAttribute('aria-hidden');
                this.el.removeAttribute('tabindex');
                this.$el.removeData('select2');
            }
        }

        $.fn.select2 = function (arg) {
            var extra = Array.prototype.slice.call(arguments, 1);
            if (typeof arg === 'string') {
                var returnValue;
                this.each(function () {
                    var instance = $(this).data('select2');
                    if (!instance) return;
                    if (arg === 'destroy') instance.destroy();
                    else if (arg === 'open') instance.open();
                    else if (arg === 'close') instance.close();
                    else if (arg === 'data') returnValue = instance.data();
                    else if (arg === 'val') {
                        if (extra.length) { $(this).val(extra[0]).trigger('change'); instance.refresh(); }
                        else returnValue = $(this).val();
                    }
                });
                return returnValue === undefined || /^(destroy|open|close)$/.test(arg) ? this : returnValue;
            }
            return this.each(function () {
                var existing = $(this).data('select2');
                if (existing) existing.destroy();
                new Select2Lite(this, arg || {});
            });
        };
        $.fn.select2.__zonelyLite = true;
        $.fn.select2.defaults = { set: function () {}, reset: function () {} };
    }

    function installDataTables($) {
        if ($.fn.DataTable && $.fn.DataTable.__zonelyLite) return;

        var instances = new WeakMap();
        var serial = 0;

        function valueAt(obj, path) {
            if (path == null) return obj;
            if (typeof path === 'function') return path(obj);
            if (typeof path === 'number') return Array.isArray(obj) ? obj[path] : obj && obj[path];
            var parts = String(path).split('.');
            var value = obj;
            for (var i = 0; i < parts.length; i++) {
                if (value == null) return value;
                value = value[parts[i]];
            }
            return value;
        }

        function textValue(value) {
            if (value == null) return '';
            var div = document.createElement('div');
            div.innerHTML = String(value);
            return (div.textContent || div.innerText || '').trim();
        }

        class DataTableLite {
            constructor(table, options) {
                this.tableNode = table;
                this.$table = $(table);
                this.options = $.extend(true, {
                    paging: true,
                    pageLength: 10,
                    lengthChange: true,
                    info: true,
                    searching: true,
                    ordering: true,
                    processing: false,
                    serverSide: false,
                    autoWidth: false,
                    order: []
                }, options || {});
                this.id = table.id || ('DataTables_Table_' + (++serial));
                if (!table.id) table.id = this.id;
                this.pageIndex = 0;
                this.searchTerm = '';
                this.orderState = Array.isArray(this.options.order) ? this.options.order.slice() : [];
                this.drawCount = 0;
                this.recordsTotal = 0;
                this.recordsFiltered = 0;
                this.currentRows = [];
                this.originalHtml = table.innerHTML;
                this.originalClass = table.className;
                this.destroyed = false;
                this._firstDraw = true;
                this._build();
                this.api = this._makeApi();
                instances.set(table, this);
                this._bind();
                this.draw(true);
            }

            _columnCount() {
                if (Array.isArray(this.options.columns) && this.options.columns.length) return this.options.columns.length;
                var head = this.tableNode.querySelector('thead tr');
                if (head) return head.children.length;
                var row = this.tableNode.querySelector('tbody tr');
                return row ? row.children.length : 1;
            }

            _build() {
                var table = this.tableNode;
                table.classList.add('dataTable', 'zn-dt-table');
                var parent = table.parentNode;
                if (parent && parent.classList && parent.classList.contains('dataTables_wrapper')) this.wrapper = parent;
                else {
                    var wrapper = document.createElement('div');
                    wrapper.id = this.id + '_wrapper';
                    wrapper.className = 'dataTables_wrapper dt-bootstrap5 no-footer zn-dt';
                    parent.insertBefore(wrapper, table);
                    wrapper.appendChild(table);
                    this.wrapper = wrapper;
                }

                var top = document.createElement('div');
                top.className = 'row zn-dt-toolbar';
                var left = document.createElement('div');
                left.className = 'col-sm-12 col-md-6';
                var right = document.createElement('div');
                right.className = 'col-sm-12 col-md-6';
                var lengthAtBottom = document.documentElement.dataset.zonelyUi === 'bootstrap';
                var lengthControl = null;

                if (this.options.lengthChange !== false && this.options.paging !== false) {
                    var length = document.createElement('div');
                    length.className = 'dataTables_length';
                    var label = document.createElement('label');
                    var select = document.createElement('select');
                    select.className = 'form-select form-select-sm zn-dt-length';
                    [10, 25, 50, 100].forEach(function (value) { var option = new Option(String(value), String(value)); select.add(option); });
                    select.value = String(this.options.pageLength || 10);
                    label.appendChild(select);
                    length.appendChild(label);
                    lengthControl = length;
                    if (!lengthAtBottom) left.appendChild(length);
                    this.lengthSelect = select;
                }

                if (this.options.searching !== false) {
                    var filter = document.createElement('div');
                    filter.className = 'dataTables_filter';
                    var filterLabel = document.createElement('label');
                    var input = document.createElement('input');
                    input.type = 'search';
                    input.className = 'form-control form-control-sm zn-dt-search';
                    input.placeholder = (this.options.language && this.options.language.searchPlaceholder) || (""+(window.ZonelyI18n?.t("ui_43ed2fb1faa5cf0c")??"Tabloda ara")+"");
                    input.setAttribute('aria-label', 'Search');
                    filterLabel.appendChild(input);
                    filter.appendChild(filterLabel);
                    right.appendChild(filter);
                    this.searchInput = input;
                }

                if (left.children.length) top.appendChild(left);
                if (right.children.length) top.appendChild(right);
                if (top.children.length) this.wrapper.insertBefore(top, table);

                var bottom = document.createElement('div');
                bottom.className = 'row zn-dt-footer';
                if (lengthAtBottom && lengthControl) bottom.appendChild(lengthControl);
                var infoCol = document.createElement('div');
                infoCol.className = 'col-sm-12 col-md-5';
                var pageCol = document.createElement('div');
                pageCol.className = 'col-sm-12 col-md-7';
                if (this.options.info !== false) {
                    var info = document.createElement('div'); info.className = 'dataTables_info'; info.setAttribute('role', 'status'); infoCol.appendChild(info); this.infoNode = info;
                }
                if (this.options.paging !== false) {
                    var paginate = document.createElement('div'); paginate.className = 'dataTables_paginate paging_simple_numbers zn-dt-pagination'; pageCol.appendChild(paginate); this.paginateNode = paginate;
                }
                if (infoCol.children.length) bottom.appendChild(infoCol);
                if (pageCol.children.length) bottom.appendChild(pageCol);
                if (bottom.children.length) this.wrapper.appendChild(bottom);

                if (this.options.processing) {
                    var processing = document.createElement('div');
                    processing.id = this.id + '_processing';
                    processing.className = 'dataTables_processing card zn-dt-processing';
                    processing.style.display = 'none';
                    processing.innerHTML = ("<span class=\"zn-dt-processing-inner\"><span class=\"zn-dt-spinner\" aria-hidden=\"true\"></span><span class=\"zn-dt-processing-label\">"+(window.ZonelyI18n?.h("ui_4b66f6d066537275")??"Yükleniyor…")+"</span></span>");
                    this.wrapper.appendChild(processing);
                    this.processingNode = processing;
                }

                this._ensureHeader();
                this._captureClientRows();
                this.wrapper.setAttribute('data-zonely-datatable-ready', '1');
            }

            _ensureHeader() {
                var columns = this.options.columns || [];
                var thead = this.tableNode.tHead || this.tableNode.createTHead();
                var row = thead.rows[0] || thead.insertRow();
                var count = Math.max(this._columnCount(), columns.length || 0);
                while (row.cells.length < count) row.appendChild(document.createElement('th'));
                for (var i = 0; i < count; i++) {
                    var col = columns[i] || {};
                    if (col.title != null) row.cells[i].innerHTML = String(col.title);
                    var def = this._columnDef(i);
                    var orderable = this.options.ordering !== false && col.orderable !== false && def.orderable !== false;
                    row.cells[i].classList.toggle('sorting', orderable);
                    row.cells[i].classList.toggle('sorting_disabled', !orderable);
                    row.cells[i].setAttribute('data-dt-column', String(i));
                }
                this._syncHeaderOrderClasses();
            }

            _columnDef(index) {
                var defs = this.options.columnDefs || [];
                var result = {};
                var total = this._columnCount();
                defs.forEach(function (def) {
                    var targets = Array.isArray(def.targets) ? def.targets : [def.targets];
                    var matched = targets.some(function (target) {
                        if (target === '_all') return true;
                        var normalized = Number(target);
                        if (normalized < 0) normalized = total + normalized;
                        return normalized === index;
                    });
                    if (matched) result = $.extend({}, result, def);
                });
                return result;
            }

            _captureClientRows() {
                if (this.options.serverSide) return;
                if (Array.isArray(this.options.data)) {
                    this.clientData = this.options.data.slice();
                    return;
                }
                var rows = this.tableNode.tBodies.length ? arrayFrom(this.tableNode.tBodies[0].rows) : [];
                this.clientData = rows.map(function (row) {
                    return {
                        __zonelyDomRow: true,
                        html: row.innerHTML,
                        cells: arrayFrom(row.cells).map(function (cell) { return { html: cell.innerHTML, text: cell.textContent || '', order: cell.getAttribute('data-order') || cell.textContent || '' }; })
                    };
                });
            }

            _bind() {
                var self = this;
                if (this.searchInput) this.searchInput.addEventListener('input', function () {
                    self.searchTerm = this.value || '';
                    self.pageIndex = 0;
                    window.clearTimeout(self._searchTimer);
                    self._searchTimer = window.setTimeout(function () { self.draw(true); }, Number(self.options.searchDelay || 100));
                });
                if (this.lengthSelect) this.lengthSelect.addEventListener('change', function () {
                    self.options.pageLength = Number(this.value) || 10;
                    self.pageIndex = 0;
                    self.draw(true);
                });
                this._headerClick = function (event) {
                    var th = event.target.closest('th[data-dt-column],td[data-dt-column]');
                    if (!th || !self.tableNode.tHead || !self.tableNode.tHead.contains(th)) return;
                    var index = Number(th.getAttribute('data-dt-column'));
                    var col = (self.options.columns || [])[index] || {};
                    var def = self._columnDef(index);
                    if (self.options.ordering === false || col.orderable === false || def.orderable === false) return;
                    var current = self.orderState[0];
                    var dir = current && Number(current[0]) === index && String(current[1]).toLowerCase() === 'asc' ? 'desc' : 'asc';
                    self.orderState = [[index, dir]];
                    self.pageIndex = 0;
                    self._syncHeaderOrderClasses();
                    self.draw(true);
                };
                this.tableNode.addEventListener('click', this._headerClick);
            }

            _syncHeaderOrderClasses() {
                if (!this.tableNode.tHead) return;
                var order = this.orderState[0] || [];
                arrayFrom(this.tableNode.tHead.querySelectorAll('th[data-dt-column],td[data-dt-column]')).forEach(function (cell) {
                    var idx = Number(cell.getAttribute('data-dt-column'));
                    cell.classList.remove('sorting_asc', 'sorting_desc');
                    if (Number(order[0]) === idx) cell.classList.add(String(order[1]).toLowerCase() === 'desc' ? 'sorting_desc' : 'sorting_asc');
                });
            }

            _setProcessing(on) {
                if (this.processingNode) this.processingNode.style.display = on ? 'block' : 'none';
                if (this.wrapper) this.wrapper.classList.toggle('zn-dt-loading', !!on);
                this.$table.trigger('processing.dt', [this.settings(), !!on]);
            }

            _requestData() {
                var self = this;
                var ajax = this.options.ajax;
                if (!ajax) return Promise.resolve({ data: [], recordsTotal: 0, recordsFiltered: 0 });
                if (typeof ajax === 'string') ajax = { url: ajax };
                var length = Number(this.options.pageLength || 10);
                var payload = {
                    draw: ++this.drawCount,
                    start: this.pageIndex * length,
                    length: length,
                    search: { value: this.searchTerm || '', regex: false },
                    order: this.orderState.map(function (item) { return { column: Number(item[0]), dir: item[1] || 'asc' }; }),
                    columns: (this.options.columns || []).map(function (col, i) { return { data: col.data === null ? null : (col.data == null ? i : col.data), name: col.name || '', searchable: col.searchable !== false, orderable: col.orderable !== false, search: { value: '', regex: false } }; })
                };
                if (typeof ajax.data === 'function') {
                    var replaced = ajax.data(payload);
                    if (replaced !== undefined) payload = replaced;
                } else if (ajax.data && typeof ajax.data === 'object') payload = $.extend(true, payload, ajax.data);

                return new Promise(function (resolve) {
                    self._setProcessing(true);
                    var request = $.ajax({
                        url: ajax.url,
                        type: ajax.type || ajax.method || 'GET',
                        dataType: ajax.dataType || 'json',
                        data: payload,
                        cache: ajax.cache !== false
                    });
                    self._xhr = request;
                    request.done(function (json) {
                        var rows;
                        try {
                            if (typeof ajax.dataSrc === 'function') rows = ajax.dataSrc(json);
                            else if (typeof ajax.dataSrc === 'string' && ajax.dataSrc) rows = valueAt(json, ajax.dataSrc);
                            else rows = json && json.data != null ? json.data : json;
                        } catch (e) { rows = []; }
                        if (!Array.isArray(rows)) rows = [];
                        resolve({
                            data: rows,
                            recordsTotal: Number(json && (json.recordsTotal != null ? json.recordsTotal : json.iTotalRecords)) || rows.length,
                            recordsFiltered: Number(json && (json.recordsFiltered != null ? json.recordsFiltered : json.iTotalDisplayRecords)) || (Number(json && json.recordsTotal) || rows.length),
                            json: json
                        });
                        self.$table.trigger('xhr.dt', [self.settings(), json, request]);
                    }).fail(function (xhr, status, error) {
                        safeCall(ajax.error, ajax, [xhr, status, error]);
                        resolve({ data: [], recordsTotal: 0, recordsFiltered: 0, json: null });
                        self.$table.trigger('xhr.dt', [self.settings(), null, xhr]);
                    }).always(function () { self._setProcessing(false); });
                });
            }

            _clientSlice() {
                var self = this;
                var rows = (this.clientData || []).slice();
                var term = String(this.searchTerm || '').toLowerCase();
                if (term) rows = rows.filter(function (row) {
                    if (row && row.__zonelyDomRow) return row.cells.some(function (cell) { return String(cell.text || '').toLowerCase().indexOf(term) !== -1; });
                    var columns = self.options.columns || [];
                    if (!columns.length) return JSON.stringify(row).toLowerCase().indexOf(term) !== -1;
                    return columns.some(function (col, i) {
                        if (col.searchable === false || self._columnDef(i).searchable === false) return false;
                        var searchValue = col.data === null ? row : valueAt(row, col.data == null ? i : col.data);
                        return String(searchValue == null ? '' : searchValue).toLowerCase().indexOf(term) !== -1;
                    });
                });
                this.recordsTotal = (this.clientData || []).length;
                this.recordsFiltered = rows.length;
                if (this.orderState.length) {
                    var order = this.orderState[0], index = Number(order[0]), dir = String(order[1] || 'asc').toLowerCase() === 'desc' ? -1 : 1;
                    var col = (this.options.columns || [])[index] || {};
                    var def = this._columnDef(index);
                    if (col.orderable !== false && def.orderable !== false) rows.sort(function (a, b) {
                        var av, bv;
                        if (a && a.__zonelyDomRow) { av = a.cells[index] ? a.cells[index].order : ''; bv = b && b.cells[index] ? b.cells[index].order : ''; }
                        else {
                            av = col.data === null ? a : valueAt(a, col.data == null ? index : col.data);
                            bv = col.data === null ? b : valueAt(b, col.data == null ? index : col.data);
                        }
                        var an = Number(av), bn = Number(bv);
                        if (!isNaN(an) && !isNaN(bn) && String(av).trim() !== '' && String(bv).trim() !== '') return (an - bn) * dir;
                        return String(av == null ? '' : av).localeCompare(String(bv == null ? '' : bv), undefined, { numeric: true, sensitivity: 'base' }) * dir;
                    });
                }
                if (this.options.paging === false) return rows;
                var length = Number(this.options.pageLength || 10), start = this.pageIndex * length;
                return rows.slice(start, start + length);
            }

            _renderRows(rows) {
                var tbody = this.tableNode.tBodies[0] || this.tableNode.createTBody();
                tbody.innerHTML = '';
                var self = this;
                if (!rows.length) {
                    var tr = document.createElement('tr');
                    var td = document.createElement('td');
                    td.className = 'dataTables_empty zn-dt-empty-cell';
                    td.colSpan = Math.max(1, this._columnCount());
                    var message = (""+(window.ZonelyI18n?.t("ui_8b6031446cd075cf")??"Veri yok")+"");
                    td.innerHTML = '<div class="zn-dt-empty-state"><i data-feather="inbox"></i><strong>' + escapeHtml(message) + '</strong></div>';
                    tr.appendChild(td); tbody.appendChild(tr); this.wrapper.classList.add('zn-dt-is-empty');
                    if (window.feather && typeof window.feather.replace === 'function') safeCall(window.feather.replace, window.feather, [{ 'stroke-width': 1.8 }]);
                    return;
                }
                this.wrapper.classList.remove('zn-dt-is-empty');
                rows.forEach(function (rowData, rowIndex) {
                    var tr = document.createElement('tr');
                    if (rowData && rowData.__zonelyDomRow) tr.innerHTML = rowData.html;
                    else {
                        var columns = self.options.columns || [];
                        if (!columns.length && Array.isArray(rowData)) columns = rowData.map(function (_, i) { return { data: i }; });
                        columns.forEach(function (col, colIndex) {
                            var td = document.createElement('td');
                            var raw = col.data === null ? rowData : valueAt(rowData, col.data == null ? colIndex : col.data);
                            var value = raw;
                            if (typeof col.render === 'function') value = safeCall(col.render, null, [raw, 'display', rowData, { row: rowIndex, col: colIndex, settings: self.settings() }]);
                            if (value == null && col.defaultContent != null) value = col.defaultContent;
                            td.innerHTML = value == null ? '' : String(value);
                            if (col.className) td.className = col.className;
                            tr.appendChild(td);
                        });
                    }
                    safeCall(self.options.createdRow, self.tableNode, [tr, rowData, rowIndex]);
                    tbody.appendChild(tr);
                });
            }

            _renderMeta() {
                var total = this.recordsFiltered;
                var length = Number(this.options.pageLength || 10);
                var start = total ? this.pageIndex * length + 1 : 0;
                var end = this.options.paging === false ? total : Math.min(total, (this.pageIndex + 1) * length);
                if (this.infoNode) {
                    var lang = this.options.language || {};
                    var template = lang.info || '_START_ - _END_ / _TOTAL_';
                    this.infoNode.textContent = template.replace('_START_', start).replace('_END_', end).replace('_TOTAL_', total).replace('_MAX_', this.recordsTotal);
                }
                if (!this.paginateNode) return;
                this.paginateNode.innerHTML = '';
                var pages = this.options.paging === false ? 1 : Math.max(1, Math.ceil(total / length));
                if (this.pageIndex >= pages) this.pageIndex = Math.max(0, pages - 1);
                var ul = document.createElement('ul'); ul.className = 'pagination';
                var self = this;
                function button(label, page, disabled, active) {
                    var li = document.createElement('li'); li.className = 'paginate_button page-item' + (disabled ? ' disabled' : '') + (active ? ' active' : '');
                    var a = document.createElement('a'); a.href = '#'; a.className = 'page-link zn-dt-page-button'; a.textContent = label; a.setAttribute('role', 'link');
                    if (disabled) a.setAttribute('aria-disabled', 'true');
                    a.addEventListener('click', function (event) { event.preventDefault(); if (disabled || active) return; self.pageIndex = page; self.draw(false); });
                    li.appendChild(a); ul.appendChild(li);
                }
                button('‹', Math.max(0, this.pageIndex - 1), this.pageIndex <= 0, false);
                var first = Math.max(0, this.pageIndex - 2), last = Math.min(pages - 1, first + 4); first = Math.max(0, last - 4);
                for (var i = first; i <= last; i++) button(String(i + 1), i, false, i === this.pageIndex);
                button('›', Math.min(pages - 1, this.pageIndex + 1), this.pageIndex >= pages - 1, false);
                this.paginateNode.appendChild(ul);
            }

            draw(resetPaging) {
                if (this.destroyed) return this.api;
                if (resetPaging === true) this.pageIndex = 0;
                var self = this;
                if (this.options.serverSide) {
                    this._requestData().then(function (result) {
                        if (self.destroyed) return;
                        self.recordsTotal = result.recordsTotal;
                        self.recordsFiltered = result.recordsFiltered;
                        self.currentRows = result.data;
                        self._renderRows(result.data);
                        self._renderMeta();
                        self._afterDraw(result.json);
                    });
                } else {
                    var rows = this._clientSlice();
                    this.currentRows = rows;
                    this._renderRows(rows);
                    this._renderMeta();
                    this._afterDraw(null);
                }
                return this.api;
            }

            _afterDraw(json) {
                this._syncHeaderOrderClasses();
                safeCall(this.options.drawCallback, { api: () => this.api }, [this.settings()]);
                this.$table.trigger('draw.dt', [this.settings()]);
                if (this._firstDraw) {
                    this._firstDraw = false;
                    safeCall(this.options.initComplete, { api: () => this.api }, [this.settings(), json]);
                    this.$table.trigger('init.dt', [this.settings(), json]);
                }
                if (typeof window.zonelyRefreshDataTablesUI === 'function') safeCall(window.zonelyRefreshDataTablesUI, window, [this.wrapper]);
            }

            settings() {
                return {
                    nTable: this.tableNode,
                    oInstance: this.$table,
                    _iDisplayStart: this.pageIndex * Number(this.options.pageLength || 10),
                    _iDisplayLength: Number(this.options.pageLength || 10),
                    _iRecordsTotal: this.recordsTotal,
                    _iRecordsDisplay: this.recordsFiltered,
                    oFeatures: { bServerSide: !!this.options.serverSide, bFilter: this.options.searching !== false, bPaginate: this.options.paging !== false },
                    oInit: this.options
                };
            }

            _makeApi() {
                var self = this;
                var api = {};
                api.table = function () { return { node: function () { return self.tableNode; }, container: function () { return self.wrapper; } }; };
                api.search = function (value) { if (value === undefined) return self.searchTerm; self.searchTerm = String(value == null ? '' : value); if (self.searchInput) self.searchInput.value = self.searchTerm; self.pageIndex = 0; return api; };
                api.draw = function (reset) { return self.draw(reset === true); };
                api.clear = function () { self.clientData = []; self.recordsTotal = self.recordsFiltered = 0; self._renderRows([]); self._renderMeta(); return api; };
                api.destroy = function (remove) { self.destroy(remove); return api; };
                function normalizeApiEvents(eventName) {
                    return String(eventName || '').split(/\s+/).filter(Boolean).map(function (name) {
                        return name.indexOf('.') === -1 ? name + '.dt' : name;
                    }).join(' ');
                }
                api.on = function (eventName, handler) { self.$table.on(normalizeApiEvents(eventName), handler); return api; };
                api.off = function (eventName, handler) { self.$table.off(normalizeApiEvents(eventName), handler); return api; };
                api.settings = function () { return [self.settings()]; };
                api.data = function () { var data = self.options.serverSide ? self.currentRows : self.clientData; return { toArray: function () { return (data || []).slice(); } }; };
                api.order = function (value) { if (value === undefined) return self.orderState; self.orderState = Array.isArray(value[0]) ? value.slice() : [value]; self._syncHeaderOrderClasses(); return api; };
                api.page = function (value) { if (value === undefined) return self.pageIndex; self.pageIndex = Math.max(0, Number(value) || 0); return api; };
                api.page.info = function () { var length = Number(self.options.pageLength || 10), pages = Math.max(1, Math.ceil(self.recordsFiltered / length)); return { page: self.pageIndex, pages: pages, start: self.pageIndex * length, end: Math.min(self.recordsFiltered, (self.pageIndex + 1) * length), length: length, recordsTotal: self.recordsTotal, recordsDisplay: self.recordsFiltered }; };
                function columnsFn() { return columnsFn; }
                columnsFn.adjust = function () { self.$table.trigger('column-sizing.dt', [self.settings()]); return api; };
                api.columns = columnsFn;
                api.ajax = { reload: function (callback, resetPaging) { if (resetPaging !== false) self.pageIndex = 0; var once; if (typeof callback === 'function') { once = function () { self.$table.off('draw.dt.zonelyReload', once); callback(self.settings()); }; self.$table.on('draw.dt.zonelyReload', once); } self.draw(false); return api; } };
                api.responsive = { recalc: function () { return api; } };
                api.api = function () { return api; };
                return api;
            }

            destroy(remove) {
                if (this.destroyed) return;
                this.destroyed = true;
                if (this._xhr && typeof this._xhr.abort === 'function') try { this._xhr.abort(); } catch (e) {}
                this.tableNode.removeEventListener('click', this._headerClick);
                this.$table.off('.dt');
                instances.delete(this.tableNode);
                var wrapper = this.wrapper;
                if (remove) {
                    if (wrapper && wrapper.parentNode) wrapper.parentNode.removeChild(wrapper);
                    return;
                }
                if (wrapper && wrapper.parentNode) {
                    wrapper.parentNode.insertBefore(this.tableNode, wrapper);
                    wrapper.parentNode.removeChild(wrapper);
                }
                this.tableNode.className = this.originalClass;
                if (!this.options.serverSide) this.tableNode.innerHTML = this.originalHtml;
            }
        }

        function getOrCreate(table, options) {
            var current = instances.get(table);
            if (current && options && options.destroy) { current.destroy(false); current = null; }
            if (!current && options !== undefined) current = new DataTableLite(table, options || {});
            return current;
        }

        $.fn.DataTable = function (options) {
            if (!this.length) return null;
            var table = this[0];
            var instance = getOrCreate(table, options);
            if (!instance && options === undefined) instance = instances.get(table);
            return instance ? instance.api : null;
        };
        $.fn.DataTable.__zonelyLite = true;
        $.fn.DataTable.isDataTable = function (value) { var element = toElement(value); return !!(element && instances.has(element)); };
        $.fn.DataTable.tables = function () { var list = []; arrayFrom(document.querySelectorAll('table.dataTable')).forEach(function (table) { if (instances.has(table)) list.push(table); }); return list; };

        $.fn.dataTable = function (options) {
            var collection = this;
            var api = collection.length ? collection.DataTable(options) : null;
            collection.api = function () { return api; };
            collection.fnDestroy = function () { if (api) api.destroy(false); return collection; };
            collection.fnDraw = function () { if (api) api.draw(false); return collection; };
            collection.fnFilter = function (term) { if (api) api.search(term).draw(); return collection; };
            return collection;
        };
        $.fn.dataTable.__zonelyLite = true;
        $.fn.dataTable.isDataTable = $.fn.DataTable.isDataTable;
        $.fn.dataTable.tables = $.fn.DataTable.tables;
        $.fn.dataTable.ext = { errMode: 'none' };
        $.fn.dataTable.version = 'Zonely-Lite-' + VERSION;
        window.DataTable = function (element, options) { return $(element).DataTable(options); };
        window.DataTable.isDataTable = $.fn.DataTable.isDataTable;
    }

    if (window.jQuery) installJQueryPlugins(window.jQuery);
    else {
        var attempts = 0;
        var jqTimer = window.setInterval(function () {
            attempts++;
            if (window.jQuery) {
                window.clearInterval(jqTimer);
                installJQueryPlugins(window.jQuery);
            } else if (attempts > 800) window.clearInterval(jqTimer);
        }, 25);
    }

    function refresh(scope) {
        if (window.feather && typeof window.feather.replace === 'function') safeCall(window.feather.replace, window.feather, [{ 'stroke-width': 1.8 }]);
        if (window.lozad) safeCall(function () { window.lozad((scope && scope.querySelectorAll) ? scope.querySelectorAll('.lozad') : document.querySelectorAll('.lozad')).observe(); });
        if (scope?.querySelectorAll) {
            var editors = Array.from(scope.querySelectorAll('textarea[data-zonely-editor]'));
            if (scope.matches?.('textarea[data-zonely-editor]')) editors.unshift(scope);
            editors.forEach(function (editor) {
                if (!editor.hasAttribute('data-toggle')) editor.setAttribute('data-toggle', 'textEditor');
            });
            if (editors.length) {
                Promise.resolve().then(function () { return window.zonelyInitFroalaEditors?.(scope); }).catch(function () {}).then(function () {
                    if (typeof window.jQuery?.fn?.froalaEditor === 'function') return;
                    editors.forEach(function (editor) {
                        editor.classList.remove('d-none');
                        if (!editor.hasAttribute('rows')) editor.rows = 5;
                    });
                });
            }
        }
    }
    runtime.refresh = refresh;

    (function installSmoothPageScroll() {
        if (window.ZonelySmoothScroll && window.ZonelySmoothScroll.version === '2.0.0') return;

        var reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)');
        var coarsePointer = window.matchMedia && window.matchMedia('(hover: none) and (pointer: coarse)');
        var lenis = null;
        var scrollLerp = document.documentElement.dataset.zonelyTheme === 'Brivn' ? 0.14 : 0.085;

        function shouldUseLenis() {
            return !!window.Lenis &&
                (!reducedMotion || !reducedMotion.matches) &&
                (!coarsePointer || !coarsePointer.matches);
        }

        function createLenis() {
            if (lenis || !shouldUseLenis()) return lenis;

            lenis = new window.Lenis({
                autoRaf: true,
                anchors: false,
                smoothWheel: true,
                syncTouch: false,
                lerp: scrollLerp,
                wheelMultiplier: 0.9,
                prevent: function (node) {
                    return !!(node && node.closest && node.closest(
                        '.swal2-container, .modal, .offcanvas, .dropdown-menu, ' +
                        '.nav-popover, .product-search-popover'
                    ));
                }
            });

            window.zonelyLenis = lenis;
            runtime.smoothScroll = window.ZonelySmoothScroll;
            return lenis;
        }

        function destroyLenis() {
            if (!lenis) return;
            try { lenis.destroy(); } catch (e) {}
            lenis = null;
            window.zonelyLenis = null;
        }

        function sync() {
            var instance = createLenis();
            if (!instance) return;
            try { instance.resize(); } catch (e) {}
        }

        function scrollToPosition(value, immediate) {
            var instance = createLenis();
            if (!instance) {
                window.scrollTo({ top: Number(value) || 0, left: 0, behavior: immediate ? 'auto' : 'smooth' });
                return;
            }
            instance.scrollTo(Number(value) || 0, { immediate: !!immediate, force: true });
        }

        function setEnabled(next) {
            if (!next) {
                if (lenis) lenis.stop();
                return;
            }
            var instance = createLenis();
            if (instance) instance.start();
        }

        function updateForPreferences() {
            if (shouldUseLenis()) {
                var instance = createLenis();
                if (instance) instance.start();
            } else {
                destroyLenis();
            }
        }

        window.ZonelySmoothScroll = {
            version: '2.0.0',
            config: {
                engine: 'Lenis',
                lenisVersion: window.lenisVersion || '1.3.23',
                lerp: scrollLerp,
                wheelMultiplier: 0.9
            },
            sync: sync,
            scrollTo: scrollToPosition,
            setEnabled: setEnabled,
            get instance() { return lenis; }
        };

        runtime.smoothScroll = window.ZonelySmoothScroll;
        createLenis();

        document.addEventListener('spa:loaded', function () {
            window.requestAnimationFrame(sync);
        });
        document.addEventListener('visibilitychange', function () {
            if (!lenis) return;
            if (document.hidden) lenis.stop();
            else lenis.start();
        });
        window.addEventListener('pagehide', function () {
            if (lenis) lenis.stop();
        }, { passive: true });

        if (reducedMotion && typeof reducedMotion.addEventListener === 'function') {
            reducedMotion.addEventListener('change', updateForPreferences);
        }
        if (coarsePointer && typeof coarsePointer.addEventListener === 'function') {
            coarsePointer.addEventListener('change', updateForPreferences);
        }
    })();

    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', function () { refresh(document); }, { once: true });
    else refresh(document);
    document.addEventListener('spa:loaded', function (event) {
        closeViewOverlays(null, true);
        refresh(event.detail?.target || document);
    });
    document.addEventListener('shown.bs.offcanvas', function (event) { refresh(event.target); });
    document.addEventListener('shown.bs.modal', function (event) { refresh(event.target); });
})(window, document);
