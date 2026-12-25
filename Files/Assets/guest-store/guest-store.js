(() => {
    'use strict';

    const controller = '/Files/Controllers/ControllersAll.php';
    const guestEndpoint = `${controller}?main=Credits&container=GuestCheckoutController`;
    const payEndpoint = `${controller}?main=Credits&container=CreditsAddController&action=pay`;
    let guestSession;
    let pendingPurchase;
    let dialog;
    let busy = false;
    let authenticated = window.__zonelyHeaderAuthenticated === true;
    const currency = new Intl.NumberFormat('tr-TR', {style: 'currency', currency: 'TRY'});

    async function request(url, fields) {
        const response = await fetch(url, {
            method: fields ? 'POST' : 'GET',
            headers: {Accept: 'application/json'},
            body: fields ? new URLSearchParams(fields) : undefined,
            credentials: 'same-origin',
        });
        const result = await response.json().catch(() => null);
        if (!result) throw new Error('Mağaza yanıtı okunamadı. Tekrar deneyin.');
        if (!response.ok || (result.status && result.status !== 'success')) {
            throw new Error(result.message || 'İşlem tamamlanamadı. Tekrar deneyin.');
        }
        return result;
    }

    function getDialog() {
        if (dialog?.isConnected) return dialog;
        dialog = document.createElement('dialog');
        dialog.className = 'zonely-guest-dialog';
        dialog.setAttribute('aria-labelledby', 'zonely-guest-title');
        dialog.innerHTML = `
            <div class="zonely-guest-heading">
                <h2 id="zonely-guest-title">Şifresiz giriş</h2>
                <button type="button" data-guest-close aria-label="Kapat">×</button>
            </div>
            <form data-guest-select>
                <label for="zonely-guest-name">Kullanıcı adı</label>
                <input id="zonely-guest-name" name="username" maxlength="32" required autocomplete="off" autocapitalize="none" spellcheck="false">
                <button type="submit" class="zonely-guest-primary" disabled>Devam et</button>
            </form>
            <p class="zonely-guest-status" role="status" aria-live="polite"></p>
        `;
        dialog.querySelector('[data-guest-close]').addEventListener('click', () => dialog.close());
        dialog.querySelector('[data-guest-select]').addEventListener('submit', onDialogSubmit);
        document.body.append(dialog);
        return dialog;
    }

    function status(message = '') {
        getDialog().querySelector('.zonely-guest-status').textContent = message;
    }

    function openEntry(nickname = '') {
        const root = getDialog();
        const form = root.querySelector('[data-guest-select]');
        form.hidden = false;
        form.elements.username.value = nickname;
        root.querySelector('#zonely-guest-title').textContent = 'Şifresiz giriş';
        if (!root.open) root.showModal();
        return form;
    }

    async function goToPayment(purchase) {
        const response = await request(purchase.url, {...purchase.fields, guestCsrf: guestSession.csrf});
        const result = response.data || response;
        if (!result.quote || !result.checkoutUrl) throw new Error('Sipariş ödeme sayfası açılamadı.');
        window.location.assign(result.checkoutUrl);
    }

    async function show(purchase) {
        if (busy) return;
        busy = true;
        pendingPurchase = purchase;
        guestSession = null;
        let form = purchase ? null : openEntry();
        if (form) {
            form.querySelector('button[type="submit"]').disabled = true;
            status('Mağaza oturumu yükleniyor…');
        }
        try {
            guestSession = await request(guestEndpoint);
            if (purchase && guestSession.nickname) {
                await goToPayment(purchase);
                return;
            }
            if (!form) form = openEntry();
            else if (!form.elements.username.value) form.elements.username.value = guestSession.nickname;
            status();
        } catch (error) {
            if (!form) form = openEntry(guestSession?.nickname);
            status(error.message);
        } finally {
            if (form) form.querySelector('button[type="submit"]').disabled = !guestSession;
            busy = false;
        }
    }

    async function onDialogSubmit(event) {
        event.preventDefault();
        if (busy || !guestSession) return;
        busy = true;
        const form = event.currentTarget;
        const button = form.querySelector('button[type="submit"]');
        button.disabled = true;
        status('İşleniyor…');
        try {
            await request(`${guestEndpoint}&action=select`, {guestCsrf: guestSession.csrf, username: form.elements.username.value});
            if (pendingPurchase) await goToPayment(pendingPurchase);
            else {
                dialog.close();
                status();
            }
        } catch (error) {
            status(error.message);
        } finally {
            busy = false;
            button.disabled = false;
        }
    }

    function bindOrderForm(form) {
        const methods = form.elements.payment;
        const billing = form.querySelector('[data-zonely-billing-fields]');
        const email = form.querySelector('[data-billing-email]');
        const submit = form.querySelector('button[type="submit"]');
        const feedback = form.querySelector('[role="status"]');
        const total = form.querySelector('[data-guest-order-total]');
        const amount = Number(form.dataset.orderAmount);

        function updateMethod() {
            const method = methods.selectedOptions[0].dataset;
            const showAddress = form.dataset.billingRequired === '1' || method.contact === 'address';
            billing.hidden = !showAddress && method.contact !== 'phone';
            for (const row of billing.querySelectorAll('[data-billing-field]')) {
                const visible = showAddress || (method.contact === 'phone' && row.dataset.billingField === 'billing_phone');
                row.hidden = !visible;
                row.querySelector('input, textarea').disabled = !visible;
            }
            email.hidden = !method.contact;
            email.querySelector('input').disabled = email.hidden;
            email.querySelector('input').required = !email.hidden;
            const fee = Math.round(amount * Number(method.percent) + Number(method.fixed) * 100) / 100;
            total.textContent = currency.format(amount + fee);
        }

        methods.addEventListener('change', updateMethod);
        updateMethod();
        submit.disabled = false;
        form.addEventListener('submit', async event => {
            event.preventDefault();
            if (submit.disabled) return;
            submit.disabled = true;
            feedback.textContent = 'Ödeme açılıyor…';
            try {
                const result = await request(payEndpoint, Object.fromEntries(new FormData(form)));
                if (!result.url) throw new Error('Ödeme sayfası açılamadı.');
                window.location.assign(result.url);
            } catch (error) {
                feedback.textContent = error.message;
                submit.disabled = false;
            }
        });
    }

    const orderForm = document.querySelector('[data-guest-order-form]');
    if (orderForm) bindOrderForm(orderForm);

    function productPurchase(button) {
        const product = button.closest('[data-buy-url]');
        if (!product) return null;
        const url = new URL(product.dataset.buyUrl, location.href);
        if (url.origin !== location.origin || url.searchParams.get('container') !== 'UnifiedBuy') return null;
        const fields = {};
        for (const field of product.querySelectorAll('[data-zonely-buy-key]')) {
            fields[field.dataset.zonelyBuyKey] = field.type === 'checkbox' && !field.checked ? '0' : field.value;
        }
        return {url, fields: {...fields, view: fields.view || product.dataset.resolvedView,
            productid: fields.productid || product.dataset.productId, guestCheckoutQuote: '1'}};
    }

    function addEntryButtons() {
        if (authenticated) {
            document.querySelectorAll('[data-guest-entry]').forEach(button => button.remove());
            return;
        }
        for (const link of document.querySelectorAll('nav a[href], header a[href], a#loginButtonHeader, a[data-zonely-login]')) {
            if (!/\/login\/?$/.test(link.pathname) || link.origin !== location.origin
                || link.nextElementSibling?.matches('[data-guest-entry]')) continue;
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'zonely-guest-entry';
            button.dataset.guestEntry = '1';
            button.textContent = 'Şifresiz giriş';
            link.after(button);
        }
    }

    document.addEventListener('click', event => {
        const button = event.target.closest('[data-guest-entry], #btn-checkout, .zonely-shop-buy-button');
        if (authenticated || !button || button.disabled) return;
        let purchase = null;
        if (button.matches('#btn-checkout')) purchase = {url: `${controller}?main=Carts&container=CartView&action=guest_quote`, fields: {}};
        if (button.matches('.zonely-shop-buy-button')) {
            purchase = productPurchase(button);
            if (!purchase) return;
        }
        event.preventDefault();
        event.stopImmediatePropagation();
        show(purchase);
    }, true);

    let scheduled = false;
    const observer = new MutationObserver(() => {
        if (scheduled) return;
        scheduled = true;
        requestAnimationFrame(() => { scheduled = false; addEntryButtons(); });
    });
    observer.observe(document.body, {subtree: true, childList: true});
    document.addEventListener('zonely:auth-changed', event => {
        authenticated = event.detail?.authenticated === true;
        if (authenticated) {
            if (dialog?.open) dialog.close();
            pendingPurchase = null;
            guestSession = undefined;
        }
        addEntryButtons();
    });
    addEntryButtons();

    const query = new URLSearchParams(location.search);
    const invoice = query.get('guest-payment');
    if (invoice && query.has('payment-frame') && window.top !== window) {
        query.delete('payment-frame');
        window.top.location.replace(location.pathname + '?' + query.toString());
        return;
    }
    if (invoice && /^\d+$/.test(invoice)) {
        const root = getDialog();
        root.showModal();
        root.querySelector('[data-guest-select]').hidden = true;
        root.querySelector('#zonely-guest-title').textContent = 'Ödeme durumu';
        const states = {complete: 'Ödemeniz tamamlandı. Hesabınıza normal giriş yaparak işlemi görebilirsiniz.',
            credited: 'Ürün teslim edilemedi. Ödediğiniz tutar kredi olarak hesaba eklendi.',
            processing: 'Ödemeniz doğrulandı, sipariş hazırlanıyor.', pending: 'Ödeme onayı bekleniyor.'};
        const poll = async attempt => {
            try {
                const result = await request(`${guestEndpoint}&action=receipt&id=${encodeURIComponent(invoice)}`);
                status(query.has('cancelled') && result.state === 'pending' ? 'Ödeme iptal edildi.' : states[result.state]);
                if (!query.has('cancelled') && attempt < 15 && root.open && ['processing', 'pending'].includes(result.state)) {
                    setTimeout(() => poll(attempt + 1), 2000);
                }
            } catch (error) { status(error.message); }
        };
        poll(0);
    }
})();
