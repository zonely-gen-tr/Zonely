(function (window, document) {
    'use strict';
    if (window.ZonelyUIComponents) return;

    function alert(options) {
        return window.Swal?.fire?.(options) ?? null;
    }

    function notice({ type = 'success', title, message, timer = 2000, customClass }) {
        return alert({
            icon: type, titleText: title, text: message, timer,
            showConfirmButton: false, customClass,
        });
    }

    function copiedServerAddress(address, title) {
        return alert({
            icon: 'success', position: 'center', titleText: title, text: address,
            timer: 2000, showConfirmButton: false,
            customClass: { container: 'zn-copy-ip-backdrop', popup: 'zn-copy-ip-swal' },
            showClass: { popup: 'zn-copy-ip-enter', backdrop: 'swal2-backdrop-show', icon: 'swal2-icon-show' },
            hideClass: { popup: 'zn-copy-ip-exit', backdrop: 'swal2-backdrop-hide', icon: 'swal2-icon-hide' },
        });
    }

    let activeNavigationMounted = false;
    function mountActiveNavigation() {
        if (activeNavigationMounted) return;
        activeNavigationMounted = true;
        function normalize(path) {
            const theme = document.documentElement.dataset.zonelyTheme;
            const parts = path.split('/').filter(Boolean);
            if (theme && parts[0]?.toLowerCase() === theme.toLowerCase()) parts.shift();
            if (parts[0] === 'broadcast') parts[0] = 'broadcasts';
            return '/' + parts.join('/');
        }
        function sync() {
            const navigation = document.querySelector('#zonely_header');
            document.querySelectorAll('[data-shop-current="is-active"]').forEach(link => link.setAttribute('aria-current', 'page'));
            const current = normalize(window.location.pathname);
            const accountLinks = [...document.querySelectorAll('.developer-account-links a[href^="/"]')];
            accountLinks.forEach(link => {
                link.removeAttribute('aria-current');
                link.classList.remove('active', 'here');
            });
            const accountPath = current.replace(/^\/support\/[1-9]\d*$/, '/support');
            accountLinks.find(link => normalize(link.pathname) === accountPath)?.setAttribute('aria-current', 'page');
            if (!navigation) return;
            let bestLink;
            let bestScore = -1;
            for (const link of navigation.querySelectorAll('a.zn-nav-link[href], .mega-link[href]')) {
                link.removeAttribute('aria-current');
                const href = link.getAttribute('href');
                if (!href || href.startsWith('#') || link.hasAttribute('data-bs-toggle')) continue;
                let url;
                try { url = new URL(href, window.location.href); } catch { continue; }
                if (url.origin !== window.location.origin || !/^https?:$/.test(url.protocol)) continue;
                const path = normalize(url.pathname);
                const score = current === path || (path !== '/' && current.startsWith(path + '/')) ? path.length : -1;
                if (score > bestScore) {
                    bestLink = link;
                    bestScore = score;
                }
            }
            navigation.querySelectorAll('[data-zonely-current-section]').forEach(node => node.removeAttribute('data-zonely-current-section'));
            bestLink?.setAttribute('aria-current', 'page');
            bestLink?.closest('.pages-mega')?.querySelector('.pages-trigger')?.setAttribute('data-zonely-current-section', '');
        }
        if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', sync, { once: true });
        else sync();
        document.addEventListener('spa:loaded', sync);
        window.addEventListener('popstate', sync);
    }

    function setUnreadBadge(slot, value) {
        if (!slot) return;
        const count = Math.max(0, Math.trunc(Number(value) || 0));
        if (!count) {
            slot.replaceChildren();
            return;
        }
        const badge = slot.firstElementChild || document.createElement('span');
        badge.className = 'zonely-unread-badge';
        badge.textContent = count > 99 ? '99+' : String(count);
        badge.setAttribute('aria-label', String(count));
        if (!badge.parentElement) slot.replaceChildren(badge);
    }

    // Delegate from the document so newly rendered headers work after SPA navigation.
    const accountTrigger = '#zonely_header_user_menu_toggle';

    function openAccount(trigger, open) {
        const action = trigger.closest('.nav-action');
        if (!action) return;
        if (open) {
            document.querySelectorAll('.nav-action.open').forEach(other => {
                if (other !== action) other.classList.remove('open');
            });
        }
        action.classList.toggle('open', open);
        trigger.setAttribute('aria-expanded', String(open));
        if (open) window.zonelyRefreshHeaderAccount?.();
    }

    function closeAccount(restoreFocus) {
        document.querySelectorAll(accountTrigger + '[aria-expanded="true"]').forEach(trigger => {
            openAccount(trigger, false);
            if (restoreFocus) trigger.focus();
        });
    }

    document.addEventListener('click', event => {
        const trigger = event.target.closest?.(accountTrigger);
        if (trigger) {
            event.preventDefault();
            openAccount(trigger, !trigger.closest('.nav-action')?.classList.contains('open'));
            event.stopPropagation();
        } else if (!event.target.closest?.('#developer-account-menu')) {
            closeAccount(false);
        }
    }, true);

    document.addEventListener('keydown', event => {
        if (event.key === 'Escape') closeAccount(true);
    });
    document.addEventListener('zonely:content:loaded', () => closeAccount(false));
    document.addEventListener('zonely:auth-changed', event => {
        if (!event.detail?.authenticated) closeAccount(false);
    });

    function renderAccountRoleName(name, role) {
        const label = document.createElement('span');
        label.className = 'zn-account-name';
        label.textContent = name;
        if (!role) return label;

        const {nameStyle, nameValue, flowSeconds} = role.dataset;
        const hex = value => typeof value === 'string' && /^#(?:[a-f0-9]{3}|[a-f0-9]{6}|[a-f0-9]{8})$/i.test(value);
        if (!nameStyle || nameStyle === 'solid') {
            const color = nameValue || role.style.color;
            if (hex(color)) label.style.color = color;
            return label;
        }
        if (nameStyle !== 'gradient' && nameStyle !== 'holo') return label;

        let palette;
        try { palette = JSON.parse(nameValue); } catch { return label; }
        const colors = nameStyle === 'gradient' ? [palette?.from, palette?.to] : palette?.stops;
        const count = nameStyle === 'gradient' ? 2 : 3;
        if (!Array.isArray(colors) || colors.length < count || !colors.slice(0, count).every(hex)) return label;

        const [first, second, third] = colors;
        const duration = Number(flowSeconds);
        label.classList.add('role-name');
        label.dataset.nameStyle = nameStyle;
        label.style.backgroundImage = third && count === 3
            ? `linear-gradient(90deg, ${first} 0%, ${second} 33%, ${third} 66%, ${first} 100%)`
            : `linear-gradient(90deg, ${first} 0%, ${second} 50%, ${first} 100%)`;
        label.style.backgroundSize = '200% 100%';
        label.style.backgroundPosition = '0% 50%';
        label.style.textShadow = `0 0 8px color-mix(in srgb, ${first} 35%, transparent), 0 0 16px color-mix(in srgb, ${third && count === 3 ? third : second} 22%, transparent)`;
        if (Number.isFinite(duration) && duration > 0) label.style.animation = `role-flow ${duration}s linear infinite`;
        return label;
    }

    function mountQuickProfile(endpoint) {
        if (window.__zonelyQuickProfileReady) return;
        window.__zonelyQuickProfileReady = true;
        const selector = '.user-span[data-user-id]';
        let current, openTimer, closeTimer;
        const text = (key, fallback) => window.ZonelyI18n?.t(key) || fallback;

        function close(restoreFocus = false) {
            clearTimeout(openTimer);
            clearTimeout(closeTimer);
            if (!current) return;
            const old = current;
            current = null;
            old.fetch.abort();
            old.menu.remove();
            if (old.trigger.isConnected) {
                old.trigger.setAttribute('aria-expanded', 'false');
                if (restoreFocus) old.trigger.focus();
            }
        }

        function place() {
            if (!current) return;
            const {menu, trigger} = current;
            const anchor = trigger.getBoundingClientRect();
            if (!trigger.isConnected || anchor.bottom < 0 || anchor.top > innerHeight) {
                close();
                return;
            }
            const {width, height} = menu.getBoundingClientRect();
            const left = Math.max(12, Math.min(anchor.left, innerWidth - width - 12));
            const below = anchor.bottom + 6;
            const above = anchor.top - height - 6;
            const top = below + height <= innerHeight - 12 || above < 12 ? below : above;
            menu.style.left = Math.round(left) + 'px';
            menu.style.top = Math.round(Math.max(12, Math.min(top, innerHeight - height - 12))) + 'px';
        }

        function message(menu, key, fallback, retry = false) {
            const content = document.createElement(retry ? 'button' : 'div');
            content.className = retry ? 'zn-user-quick-profile__retry' : 'zn-user-quick-profile--loading';
            content.textContent = text(key, fallback);
            if (retry) content.type = 'button';
            else content.setAttribute('role', 'status');
            menu.replaceChildren(content);
        }

        function open(trigger, pinned) {
            const id = trigger.dataset.userId;
            if (!id) return;
            if (current?.trigger === trigger) {
                current.pinned ||= pinned;
                clearTimeout(closeTimer);
                return;
            }
            close();
            const menu = document.createElement('div');
            menu.className = 'user-menu zn-quick-profile-menu';
            menu.dataset.zonelyMenu = 'true';
            menu.setAttribute('role', 'dialog');
            menu.setAttribute('aria-label', text('ui_bf65aa04bd88111d', 'Profil'));
            message(menu, 'ui_4b66f6d066537275', 'Yükleniyor…');
            document.body.append(menu);
            current = {menu, trigger, pinned, fetch: new AbortController()};
            const active = current;
            trigger.setAttribute('aria-expanded', 'true');
            place();
            const url = new URL(endpoint, location.origin);
            url.searchParams.set('user_id', id);
            fetch(url, {credentials: 'same-origin', signal: active.fetch.signal}).then(response => {
                if (response.status === 404) return '';
                if (!response.ok) throw new Error('Profile request failed');
                return response.text();
            }).then(html => {
                if (current !== active) return;
                const fragment = document.createElement('template');
                fragment.innerHTML = html;
                const profile = fragment.content.querySelector('.zn-user-quick-profile');
                if (!profile) { close(); return; }
                menu.replaceChildren(profile);
                refreshRelativeTimes(menu);
                window.zonelyRefreshDbIcons?.(menu);
                place();
            }).catch(error => {
                if (current !== active || error.name === 'AbortError') return;
                message(menu, 'ui_b5365d0b7f094589', 'Profil yüklenemedi · Tekrar dene', true);
                place();
            });
        }

        function initialize() {
            document.querySelectorAll(selector).forEach(trigger => {
                trigger.setAttribute('aria-haspopup', 'dialog');
                if (!trigger.hasAttribute('aria-expanded')) trigger.setAttribute('aria-expanded', 'false');
                if (!trigger.hasAttribute('tabindex') && !trigger.matches('a,button')) trigger.tabIndex = 0;
            });
        }

        window.initializeUserMenu = initialize;
        if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', initialize, {once: true});
        else initialize();
        document.addEventListener('zonely:content:loaded', () => { close(); initialize(); });

        document.addEventListener('pointerover', event => {
            if (event.pointerType !== 'mouse') return;
            if (current?.menu.contains(event.target)) { clearTimeout(closeTimer); return; }
            const trigger = event.target.closest?.(selector);
            if (!trigger || trigger.contains(event.relatedTarget)) return;
            if (current?.pinned) return;
            clearTimeout(openTimer);
            clearTimeout(closeTimer);
            openTimer = setTimeout(() => open(trigger, false), 110);
        });
        document.addEventListener('pointerout', event => {
            if (event.pointerType !== 'mouse') return;
            const trigger = event.target.closest?.(selector);
            if (trigger && !trigger.contains(event.relatedTarget)) clearTimeout(openTimer);
            if (!current || current.pinned) return;
            const {menu} = current;
            if (!menu.contains(event.target) && !current.trigger.contains(event.target)) return;
            if (menu.contains(event.relatedTarget) || current.trigger.contains(event.relatedTarget)) return;
            clearTimeout(closeTimer);
            closeTimer = setTimeout(close, 230);
        });
        document.addEventListener('click', event => {
            const trigger = event.target.closest?.(selector);
            if (trigger) {
                event.preventDefault();
                if (current?.trigger === trigger && current.pinned) close();
                else open(trigger, true);
                return;
            }
            if (current?.menu.contains(event.target)) {
                if (event.target.closest('.zn-user-quick-profile__retry')) {
                    const old = current.trigger;
                    close();
                    open(old, true);
                }
                if (event.target.closest('a')) close();
                return;
            }
            close();
        });
        document.addEventListener('keydown', event => {
            if (event.key === 'Escape' && current) close(true);
            if (['Enter', ' '].includes(event.key) && event.target.matches?.(selector)) {
                event.preventDefault();
                open(event.target, true);
                current?.menu.querySelector('a,button')?.focus();
            }
        });
        document.addEventListener('scroll', place, true);
        window.addEventListener('resize', place);
    }


    const cartAnimations = new WeakMap();
    function animateCartPart(node, frames, duration) {
        if (!node?.animate || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
        cartAnimations.get(node)?.cancel();
        cartAnimations.set(node, node.animate(frames, { duration, easing: 'ease-out' }));
    }

    function pulseCart() {
        document.querySelectorAll('[data-zonely-cart-count]').forEach(slot => {
            const icon = slot.closest('button')?.querySelector('.feather-shopping-cart');
            animateCartPart(icon, [
                { transform: 'scale(1) rotate(0)' },
                { transform: 'scale(1.27) rotate(-12deg)' },
                { transform: 'scale(1.22) rotate(10deg)' },
                { transform: 'scale(1.13) rotate(-6deg)' },
                { transform: 'scale(1) rotate(0)' },
            ], 480);
        });
    }

    function setCartCount(value, animate = false) {
        const count = Math.max(0, Math.trunc(Number(value) || 0));
        document.querySelectorAll('[data-zonely-cart-count]').forEach(slot => {
            const previous = Number(slot.dataset.zonelyCartCount);
            if (previous === count) return;
            slot.dataset.zonelyCartCount = String(count);
            if (!count) {
                slot.replaceChildren();
                return;
            }
            const badge = slot.firstElementChild || document.createElement('span');
            badge.className = 'badge zonely-cart-count-badge';
            badge.textContent = count > 99 ? '99+' : String(count);
            if (!badge.parentElement) slot.replaceChildren(badge);
            if (animate && count > previous) {
                animateCartPart(badge, [
                    { transform: 'translateY(35%) scale(.72)', opacity: .5 },
                    { transform: 'translateY(-15%) scale(1.16)', opacity: 1 },
                    { transform: 'translateY(0) scale(1)', opacity: 1 },
                ], 360);
            }
        });
    }

    let publicDrawersMounted = false;
    function mountPublicDrawers() {
        if (publicDrawersMounted) return;
        publicDrawersMounted = true;
        const pendingClose = new WeakSet();
        document.addEventListener('zonely:drawer:shown', event => {
            const instance = event.detail?.instance;
            if (instance && pendingClose.delete(instance)) instance.hide();
        });
        document.addEventListener('keydown', event => {
            if (event.key !== 'Escape' || event.defaultPrevented ||
                document.querySelector('.swal2-container, .modal.show, .modal.hiding, .offcanvas.show, .offcanvas.hiding, .select2-container--open')) return;
            const drawer = [...document.querySelectorAll('.drawer.zonely-drawer-on[data-zonely-drawer="true"]')].at(-1);
            const instance = drawer && window.KTDrawer?.getInstance?.(drawer);
            if (!instance?.isShown) return;
            if (instance.isTransitioning) pendingClose.add(instance);
            else instance.hide();
            event.preventDefault();
        });
    }

    let carouselControlsMounted = false;
    function mountCarouselControls() {
        if (carouselControlsMounted) return;
        carouselControlsMounted = true;
        document.addEventListener('click', event => {
            const control = event.target.closest('[data-zonely-carousel] [data-bs-slide], [data-zonely-carousel] [data-bs-slide-to]');
            if (!control || !window.bootstrap?.__zonelyLite) return;
            const slider = control.closest('[data-zonely-carousel]');
            const carousel = window.bootstrap.Carousel.getOrCreateInstance(slider);
            event.preventDefault();
            if (control.hasAttribute('data-bs-slide-to')) carousel.to(Number(control.dataset.bsSlideTo));
            else if (control.dataset.bsSlide === 'prev') carousel.prev();
            else carousel.next();
        });
        document.addEventListener('slid.bs.carousel', event => {
            if (!event.target.matches('[data-zonely-carousel]')) return;
            for (const button of event.target.querySelectorAll('[data-bs-slide-to]')) {
                if (button.classList.contains('active')) button.setAttribute('aria-current', 'true');
                else button.removeAttribute('aria-current');
            }
        });
    }

    // The shared runtime owns Lenis, motion preferences and SPA scroll sync.
    // Themes pick the scrollbar presentation through their own CSS.
    let scrollIndicator;
    function mountScrollIndicator() {
        if (scrollIndicator) {
            if (!scrollIndicator.isConnected) document.body.append(scrollIndicator);
            return;
        }
        scrollIndicator = document.createElement('div');
        const thumb = document.createElement('div');
        scrollIndicator.className = 'zonely-scroll-indicator';
        scrollIndicator.setAttribute('aria-hidden', 'true');
        thumb.className = 'zonely-scroll-thumb';
        scrollIndicator.append(thumb);
        document.body.append(scrollIndicator);

        let frame = 0;
        let hideTimer;
        let drag;
        let nearEdge = false;
        function hide() {
            window.clearTimeout(hideTimer);
            scrollIndicator.classList.remove('is-scrolling');
        }

        function scheduleHide() {
            window.clearTimeout(hideTimer);
            if (!drag && !nearEdge && !thumb.matches(':hover')) hideTimer = window.setTimeout(hide, 650);
        }

        function reveal() {
            const root = document.scrollingElement;
            const range = root ? root.scrollHeight - root.clientHeight : 0;
            if (range <= 0 || document.documentElement.dataset.zonelyScrollbar !== 'auto-hide') {
                hide();
                return;
            }
            mountScrollIndicator();
            const progress = Math.max(0, Math.min(1, root.scrollTop / range));
            scrollIndicator.style.setProperty('--zonely-scroll-thumb-size', 100 * root.clientHeight / root.scrollHeight + '%');
            scrollIndicator.style.setProperty('--zonely-scroll-progress', String(progress));
            scrollIndicator.classList.add('is-scrolling');
            scheduleHide();
        }

        document.addEventListener('pointermove', event => {
            if (event.pointerType === 'touch' || drag) return;
            const close = document.documentElement.dir === 'rtl'
                ? event.clientX <= 24
                : event.clientX >= window.innerWidth - 24;
            if (close === nearEdge) return;
            nearEdge = close;
            if (close) reveal();
            else scheduleHide();
        }, { passive: true });
        document.documentElement.addEventListener('pointerleave', () => {
            nearEdge = false;
            scheduleHide();
        });
        thumb.addEventListener('pointerenter', () => window.clearTimeout(hideTimer));
        thumb.addEventListener('pointerleave', scheduleHide);
        thumb.addEventListener('pointerdown', event => {
            if (event.button !== 0 || drag) return;
            const root = document.scrollingElement;
            const travel = scrollIndicator.clientHeight - thumb.getBoundingClientRect().height;
            const range = root.scrollHeight - root.clientHeight;
            if (travel <= 0 || range <= 0) return;
            drag = { pointerId: event.pointerId, start: event.clientY, top: root.scrollTop, scale: range / travel };
            thumb.setPointerCapture(event.pointerId);
            scrollIndicator.classList.add('is-dragging');
            window.clearTimeout(hideTimer);
            event.preventDefault();
        });
        thumb.addEventListener('pointermove', event => {
            if (event.pointerId !== drag?.pointerId) return;
            const top = drag.top + (event.clientY - drag.start) * drag.scale;
            const motor = window.ZonelyUIRuntime?.smoothScroll;
            if (motor?.scrollTo) motor.scrollTo(top, true);
            else window.scrollTo({ top, behavior: 'instant' });
        });
        thumb.addEventListener('lostpointercapture', event => {
            if (event.pointerId !== drag?.pointerId) return;
            drag = null;
            scrollIndicator.classList.remove('is-dragging');
            scheduleHide();
        });

        window.addEventListener('scroll', () => {
            if (frame) return;
            frame = window.requestAnimationFrame(() => {
                frame = 0;
                reveal();
            });
        }, { passive: true });
        document.addEventListener('spa:loaded', () => {
            window.cancelAnimationFrame(frame);
            frame = 0;
            if (drag && thumb.hasPointerCapture(drag.pointerId)) thumb.releasePointerCapture(drag.pointerId);
            hide();
            if (document.documentElement.dataset.zonelyScrollbar === 'auto-hide') {
                mountScrollIndicator();
                if (nearEdge) reveal();
            }
        });
    }

    const scroll = Object.freeze({
        mount({ scrollbar = 'auto' } = {}) {
            document.documentElement.dataset.zonelyScrollbar = scrollbar;
            function ready() {
                if (scrollbar === 'auto-hide') mountScrollIndicator();
                scroll.sync();
            }
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', ready, { once: true });
            } else {
                ready();
            }
        },
        sync() {
            window.ZonelyUIRuntime?.smoothScroll?.sync();
        },
        reset() {
            const motor = window.ZonelyUIRuntime?.smoothScroll;
            if (motor?.instance) motor.scrollTo(0, true);
            else window.scrollTo({ top: 0, left: 0, behavior: 'instant' });
        },
    });

    function installToastr({ closeLabel = 'Close' } = {}) {
        const toastr = window.toastr ?? {};
        if (toastr.zonelyShared) return toastr;
        const types = ['success', 'error', 'warning', 'info'];
        let active;

        function show(type, message, title, options = {}) {
            const settings = { ...toastr.options, ...options };
            active?.close();
            const element = document.createElement('div');
            const text = document.createElement('div');
            element.className = 'zonely-toast';
            element.dataset.type = types.includes(type) ? type : 'info';
            element.setAttribute('role', type === 'error' || type === 'warning' ? 'alert' : 'status');
            if (title && message && title !== message) {
                const heading = document.createElement('strong');
                heading.className = 'zonely-toast-title';
                heading.textContent = title;
                text.append(heading);
            }
            const description = document.createElement('div');
            description.className = 'zonely-toast-message';
            description.textContent = message || title || '';
            text.append(description);
            element.append(text);

            let timer;
            const toast = { close, element };
            function close() {
                if (active !== toast) return;
                active = null;
                window.clearTimeout(timer);
                element.remove();
                if (typeof settings.onHidden === 'function') settings.onHidden.call(element);
            }

            if (settings.closeButton !== false) {
                const button = document.createElement('button');
                button.type = 'button';
                button.className = 'zonely-toast-close';
                button.setAttribute('aria-label', closeLabel);
                button.textContent = '×';
                element.append(button);
            }
            element.addEventListener('click', event => {
                if (event.target.closest('.zonely-toast-close')) {
                    close();
                    return;
                }
                if (typeof settings.onclick === 'function') settings.onclick.call(element, event);
                if (settings.tapToDismiss !== false) close();
            });

            active = toast;
            document.body.append(element);
            window.requestAnimationFrame(() => {
                if (active === toast && typeof settings.onShown === 'function') settings.onShown.call(element);
            });
            const timeout = Number(settings.timeOut ?? 3000);
            if (timeout > 0) timer = window.setTimeout(close, timeout);
            return toast;
        }

        toastr.options ??= {};
        for (const type of types) toastr[type] = (message, title, options) => show(type, message, title, options);
        toastr.remove = toastr.clear = () => active?.close();
        toastr.zonelyShared = true;
        window.toastr = toastr;
        window.showTopNotice = (message, type, options) => show(type, message, '', options);
        return toastr;
    }

    function languageMenu({ source, target, endpoint, label, triggerClasses = [] }) {
        if (!source || !target || !endpoint || target.querySelector('.footer-language-menu')) return;

        let names;
        try {
            names = new Intl.DisplayNames([(document.documentElement.lang || 'tr').replaceAll('_', '-')], { type: 'language' });
        } catch {}
        const items = [...source.querySelectorAll('.lang-switch:not(:disabled)')].map(button => {
            const locale = button.dataset.countryName;
            const [language, region] = (locale ?? '').split(/[_-]/);
            const suppliedFlag = button.dataset.countryFlag?.toLowerCase() ?? '';
            const flag = /^[a-z]{2}$/.test(suppliedFlag) ? suppliedFlag : (region || language).toLowerCase();
            let name = button.textContent.trim();
            if (!name || name === locale) {
                try { name = names?.of(language) || locale; } catch { name = locale; }
            }
            return {
                locale,
                flag: /^[a-z]{2}$/.test(flag ?? '') ? flag : '',
                name,
                active: button.classList.contains('is-active'),
            };
        }).filter(item => item.locale);
        if (!items.length) return;
        const current = items.find(item => item.active) || items[0];
        const menu = document.createElement('div');
        const trigger = document.createElement('button');
        const list = document.createElement('div');
        menu.className = 'footer-language-menu';
        trigger.id = 'lang_select_button';
        trigger.type = 'button';
        trigger.className = 'footer-language-trigger';
        trigger.classList.add(...triggerClasses);
        trigger.setAttribute('aria-label', label + ' · ' + current.name);
        trigger.setAttribute('aria-controls', 'footer-language-options');
        trigger.setAttribute('aria-expanded', 'false');
        list.id = 'footer-language-options';
        list.className = 'footer-language-list';
        list.setAttribute('data-lenis-prevent', '');
        list.hidden = true;

        function renderItem(element, item) {
            if (item.flag) {
                const flag = document.createElement('span');
                flag.className = 'country-select footer-country-flag';
                flag.innerHTML = '<span class="flag" aria-hidden="true"></span>';
                flag.firstElementChild.classList.add(item.flag);
                element.append(flag);
            }
            const name = document.createElement('span');
            name.textContent = item.name;
            element.append(name);
        }

        function toggle(open, restoreFocus = false) {
            list.hidden = !open;
            trigger.setAttribute('aria-expanded', String(open));
            if (restoreFocus) trigger.focus();
        }

        async function select(item) {
            toggle(false, true);
            if (item === current || trigger.disabled) return;
            trigger.disabled = true;
            try {
                const response = await window.fetch(endpoint, {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: new URLSearchParams({ lang: item.locale }),
                });
                const result = await response.json();
                if (!response.ok || result.status !== 'success') throw new Error(result.message || label);
                window.location.reload();
            } catch (error) {
                trigger.disabled = false;
                alert({ icon: 'error', titleText: label, text: error.message });
            }
        }

        renderItem(trigger, current);
        const options = items.map(item => {
            const option = document.createElement('button');
            option.type = 'button';
            option.className = 'footer-language-option';
            if (item === current) option.setAttribute('aria-current', 'true');
            renderItem(option, item);
            option.addEventListener('click', () => select(item));
            list.append(option);
            return option;
        });
        menu.append(trigger, list);
        target.replaceChildren(menu);
        trigger.addEventListener('click', () => toggle(list.hidden));
        menu.addEventListener('keydown', event => {
            if (event.key === 'Escape' && !list.hidden) {
                event.preventDefault();
                toggle(false, true);
            }
            if (!['ArrowDown', 'ArrowUp', 'Home', 'End'].includes(event.key)) return;
            event.preventDefault();
            toggle(true);
            const index = options.indexOf(document.activeElement);
            const next = event.key === 'Home' ? 0 : event.key === 'End' ? options.length - 1
                : (index + (event.key === 'ArrowDown' ? 1 : index < 0 ? 0 : -1) + options.length) % options.length;
            options[next].focus();
        });
        menu.addEventListener('focusout', event => {
            if (!menu.contains(event.relatedTarget)) toggle(false);
        });
    }

    function mountStorefrontControls() {
        const menuSelector = '.zn-navbar :is(.mega-menu.show, .pages-mega:is(.open, .hover-open, .is-open) > .mega-menu)';
        let frame = 0;

        function fitMenus() {
            frame = 0;
            const width = document.documentElement.clientWidth;
            const height = window.innerHeight;
            for (const menu of document.querySelectorAll(menuSelector)) {
                if (!menu.getClientRects().length) continue;
                const style = window.getComputedStyle(menu);
                if (style.position === 'static') {
                    menu.style.removeProperty('--public-mega-shift');
                    menu.style.removeProperty('--public-mega-height');
                    continue;
                }
                const rect = menu.getBoundingClientRect();
                const previousShift = parseFloat(menu.style.getPropertyValue('--public-mega-shift')) || 0;
                const left = rect.left - previousShift;
                const edge = 10;
                const shift = Math.max(edge - left, Math.min(0, width - edge - left - rect.width));
                menu.style.setProperty('--public-mega-shift', shift + 'px');
                menu.style.setProperty('--public-mega-height', 'min(32rem, ' + Math.max(0, height - rect.top - edge) + 'px)');
            }
        }

        function scheduleFit() {
            if (!frame) frame = window.requestAnimationFrame(fitMenus);
        }

        // Capture the selection even when SPA links stop propagation.
        document.addEventListener('click', event => {
            if (!(event.target instanceof Element)) return;
            const item = event.target.closest('a[href], button.dropdown-item, [role="menuitem"]');
            if (!item || item.matches(':disabled, .disabled, [aria-disabled="true"], [data-bs-toggle="dropdown"]')) return;
            if (item.closest('form') && item.type !== 'submit' && !item.matches('a[href]')) return;
            const menu = item.closest('.dropdown-menu, .nav-popover');
            if (!menu) return;

            const dropdown = menu.closest('.dropdown, .pages-mega, .nav-action, .dropup, .dropstart, .dropend');
            const trigger = dropdown?.querySelector(':scope > [data-bs-toggle="dropdown"]')
                || menu.previousElementSibling?.closest('[data-bs-toggle="dropdown"]');
            window.setTimeout(() => {
                if (trigger) window.bootstrap?.Dropdown?.getInstance(trigger)?.hide();
                dropdown?.classList.remove('hover-open', 'is-open', 'open');
                menu.closest('details[open]')?.removeAttribute('open');
            }, 0);
        }, true);

        let supportObserver;
        let currentIcon;
        function mountSupportIcon() {
            const icon = document.querySelector('#support-btn #icon');
            if (currentIcon === icon) return;
            supportObserver?.disconnect();
            currentIcon = icon;
            if (!icon) return;
            const button = icon.closest('button');
            function refreshIcon() {
                button.setAttribute('aria-expanded', String(button.classList.contains('zone-active')));
                const placeholder = icon.querySelector('i[data-feather]');
                const name = placeholder?.dataset.feather;
                if (name !== 'x' && name !== 'message-circle') return;
                const featherIcon = window.feather?.icons[name];
                if (featherIcon) placeholder.outerHTML = featherIcon.toSvg();
            }
            supportObserver = new MutationObserver(refreshIcon);
            supportObserver.observe(icon, {childList: true});
            supportObserver.observe(button, {attributes: true, attributeFilter: ['class']});
            refreshIcon();
        }

        function refresh() {
            mountSupportIcon();
            scheduleFit();
        }

        for (const event of ['show.bs.dropdown', 'shown.bs.dropdown', 'shown.bs.offcanvas']) {
            document.addEventListener(event, scheduleFit);
        }
        for (const event of ['pointerover', 'focusin', 'click']) {
            document.addEventListener(event, event => {
                if (event.target.closest('.pages-mega')) scheduleFit();
            });
        }
        window.addEventListener('resize', scheduleFit, {passive: true});
        window.addEventListener('scroll', scheduleFit, {passive: true, capture: true});
        document.addEventListener('spa:loaded', refresh);
        document.addEventListener('zonely:content:loaded', refresh);
        document.addEventListener('DOMContentLoaded', refresh, {once: true});
        window.addEventListener('load', () => {
            if (currentIcon?.querySelector('i[data-feather]')) {
                currentIcon = undefined;
                mountSupportIcon();
            }
        }, {once: true});
        refresh();
    }

    function refreshRelativeTimes(root = document) {
        const dates = root.querySelectorAll('[data-zonely-relative-time]');
        if (!dates.length) return;
        let formatter;
        try {
            formatter = new Intl.RelativeTimeFormat(document.documentElement.lang || undefined, {numeric:'always'});
        } catch (error) {
            return;
        }
        const units = [['year', 31536000], ['month', 2592000], ['week', 604800], ['day', 86400], ['hour', 3600], ['minute', 60], ['second', 1]];
        const now = Date.now() / 1000;
        for (const date of dates) {
            const timestamp = Number(date.dataset.zonelyRelativeTime);
            if (!Number.isFinite(timestamp) || timestamp <= 0) continue;
            const age = Math.max(0, Math.floor(now - timestamp));
            const [unit, size] = units.find(([, seconds]) => age >= seconds) || units.at(-1);
            const relative = formatter.format(-Math.floor(age / size), unit);
            const clock = date.dataset.zonelyTimeClock;
            date.textContent = clock ? relative + ' · ' + clock : relative;
        }
    }

    for (const event of ['DOMContentLoaded', 'spa:loaded', 'zonely:content:loaded']) {
        document.addEventListener(event, () => refreshRelativeTimes());
    }
    refreshRelativeTimes();

    mountStorefrontControls();

    window.ZonelyUIComponents = Object.freeze({ renderAccountRoleName, mountQuickProfile, alert, notice, copiedServerAddress, mountActiveNavigation, mountPublicDrawers, mountCarouselControls, setUnreadBadge, pulseCart, setCartCount, languageMenu, scroll, installToastr });
})(window, document);


// Store prices use the same display fields in the product page and the drawer.
window.ZonelyFormatProductPrice = function (element, amount) {
    const data = element?.dataset ?? {};
    const isGold = data.payment === 'gold';
    const rate = Math.max(0, Number(data.displayCurrencyRate)) || 1;
    const price = Math.max(0, Number(amount) || 0) * (isGold ? 1 : rate);
    const decimals = data.priceDecimals === '0' ? 0 : 2;
    const number = new Intl.NumberFormat('tr-TR', {
        minimumFractionDigits: decimals,
        maximumFractionDigits: decimals,
    }).format(price);
    const name = String(data.currency || '').trim();
    const rawSymbol = String(data.displayCurrencySymbol || '').trim();
    if (isGold) return [number, name || rawSymbol].filter(Boolean).join(' ');
    const code = String(data.displayCurrencyCode || '').trim().toUpperCase();
    const symbol = code === 'TRY' ? '₺' : (!rawSymbol || /^[?\uFFFD]+$/.test(rawSymbol) ? code : rawSymbol);
    if (data.hideCurrencySymbol === '1' || !symbol || symbol === name) return [number, name].filter(Boolean).join(' ');
    const visible = data.displayCurrencyPosition === 'prefix' ? [symbol, number, name] : [number, symbol, name];
    return visible.filter(Boolean).join(' ');
};
