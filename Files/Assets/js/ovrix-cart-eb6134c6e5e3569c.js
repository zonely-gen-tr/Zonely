(function($) {
    'use strict';

    const UNIFIED_DRAWER_ENDPOINT = '/Files/Src/MVC/Http/Endpoints/product-view-unified.php';
    const DRAWER_ENDPOINTS = {
        product: UNIFIED_DRAWER_ENDPOINT,
        packet: UNIFIED_DRAWER_ENDPOINT,
        minecraft: UNIFIED_DRAWER_ENDPOINT,
        'skin-affiliation': UNIFIED_DRAWER_ENDPOINT,
        skin: UNIFIED_DRAWER_ENDPOINT,
        cosmetic: UNIFIED_DRAWER_ENDPOINT,
        'gold-product': UNIFIED_DRAWER_ENDPOINT,
        'minecraft-gold': UNIFIED_DRAWER_ENDPOINT,
        'skin-affiliation-gold': UNIFIED_DRAWER_ENDPOINT,
        'skin-gold': UNIFIED_DRAWER_ENDPOINT,
        'cosmetic-gold': UNIFIED_DRAWER_ENDPOINT,
        auction: UNIFIED_DRAWER_ENDPOINT
    };
    const DRAWER_CONTAINER = '#zonely-product-drawer-container';
    const DIRECT_CHECKOUT_STORAGE_KEY = 'zonely_direct_checkout';
    const CART_API_URL = "" + ZonelyScript.value("navigations_scripts_direct_checkout", "carts_cartview_url") + "";

    const I18N = {
        cart_failed: "Bir hata oluştu, lütfen tekrar deneyin.",
        cart_update_failed: "Bir hata oluştu, lütfen tekrar deneyin.",
        continue: "Devam",
        coupon_failed: "Sunucu hatası: Kupon doğrulanamadı.",
        coupon_invalid_response: "Geçersiz sunucu yanıtı",
        coupon_limit: "Kupon kullanım sınırına ulaştı.",
        coupon_login: "Kupon kullanabilmek için giriş yapmalısınız!",
        coupon_not_found: "Kupon bulunamadı.",
        coupon_product: "Bu kupon, bu üründe geçerli değildir!",
        coupon_removed: "Kupon kaldırıldı.",
        coupon_success: "Kupon başarıyla eklendi!",
        coupon_used: "Bu kuponu daha önce kullandınız.",
        description_required: "Açıklama",
        domain_required: "Alan Adı",
        error_title: "HATA!",
        generic_error: "Bir hata oluştu, lütfen tekrar deneyin.",
        insufficient_balance: "Yetersiz bakiye",
        invalid_view: "Bir hata oluştu, lütfen tekrar deneyin.",
        license_required: "Bir hata oluştu, lütfen tekrar deneyin.",
        login_required: "Giriş gerekli",
        missing_product: "Ürün bulunamadı!",
        ok: "Tamam",
        out_of_stock_short: "Tükendi",
        packet_expired: "Bu kuponun kullanım limiti doldu!",
        packet_not_found: "Ürün bulunamadı!",
        purchase_success: "Ödemeniz tamamlandı ve ürününüz teslim edildi.",
        request_error: "Bir hata oluştu, lütfen tekrar deneyin.",
        stock_empty: "Tükendi",
        subproduct_missing: "Alt ürün bulunamadı!",
        success_title: "Başarılı",
        warning_title: "Uyarı",
    };

    const PRODUCT_TRIGGER_SELECTOR = [
    '.zonely-product-view',
    '.productView',
    '.packetsView',
    '.minecraftView',
    '.skinAffiliationView',
    '.skinView',
    '.cosmeticView',
    '.auctionsView',
    '.goldProductView',
    '.productGoldView',
    '.minecraftGoldView',
    '.skinAffiliationGoldView',
    '.skinGoldView',
    '.cosmeticGoldView'
    ].join(', ');

    let activeDrawerRequest = null;
    let activeCartRequest = null;
    let activeProductDialog = null;
    const quantityState = Object.create(null);

    function getSwal() {
        if (window.Swal && typeof window.Swal.fire === 'function') {
            return window.Swal;
        }
        if (window.swal && typeof window.swal.fire === 'function') {
            return window.swal;
        }
        return null;
    }

    function fire(options) {
        const swal = getSwal();
        if (swal) {
            return swal.fire(options);
        }
        window.alert(options.text || options.title || '');
        return $.Deferred().resolve({
            isConfirmed: true
        }).promise();
    }

    function showSuccess(message) {
        if (window.toastr && typeof window.toastr.success === 'function') {
            window.toastr.success(message);
            return;
        }
        fire({
            title: I18N.success_title,
            text: message,
            icon: 'success',
            confirmButtonText: I18N.ok
        });
    }

    function showError(message) {
        if (window.toastr && typeof window.toastr.error === 'function') {
            window.toastr.error(message);
            return;
        }
        fire({
            title: I18N.error_title,
            text: message,
            icon: 'error',
            confirmButtonColor: '#02b875',
            confirmButtonText: I18N.ok
        });
    }

    function showWarning(message) {
        if (window.toastr && typeof window.toastr.warning === 'function') {
            window.toastr.warning(message);
            return;
        }
        fire({
            title: I18N.warning_title,
            text: message,
            icon: 'warning',
            confirmButtonColor: '#02b875',
            confirmButtonText: I18N.ok
        });
    }

    function ensureContainer(selector) {
        let $container = $(selector);
        if (!$container.length) {
            $container = $('<div>', {
                id: selector.replace(/^#/, '')
            }).appendTo('body');
        }
        return $container.first();
    }

    function responseErrorMessage(response, fallback) {
        const template = document.createElement('template');
        template.innerHTML = String(response == null ? '' : response).trim();
        const errorNode = template.content.querySelector(
        '.zonely-drawer-error, .alert-danger, .alert-warning, [data-zonely-error]'
        );
        const text = errorNode ? String(errorNode.textContent || '').trim() : '';
        return text || fallback || I18N.generic_error;
    }

    function renderDrawerResponse($container, response) {
        const raw = String(response == null ? '' : response).trim();
        const template = document.createElement('template');
        template.innerHTML = raw;

        template.content.querySelectorAll(
        'script, noscript, link[rel="modulepreload"], link[rel="preload"][as="script"]'
        ).forEach(function(node) {
            node.remove();
        });

        const modal = template.content.querySelector('.zonely-shop-modal');
        if (!modal) {
            const message = responseErrorMessage(raw, I18N.generic_error);
            if (window.console && typeof window.console.error === 'function') {
                window.console.error('[Zonely Shop] Geçersiz drawer cevabı:', raw);
            }
            showError(message);
            $container.empty();
            return false;
        }

        $container.empty();
        if ($container[0]) {
            $container[0].appendChild(template.content.cloneNode(true));
        }
        return true;
    }

    function inferView($trigger) {
        const classMap = [
        ['minecraftGoldView', 'minecraft-gold'],
        ['skinAffiliationGoldView', 'skin-affiliation-gold'],
        ['skinGoldView', 'skin-gold'],
        ['cosmeticGoldView', 'cosmetic-gold'],
        ['goldProductView', 'gold-product'],
        ['productGoldView', 'gold-product'],
        ['skinAffiliationView', 'skin-affiliation'],
        ['minecraftView', 'minecraft'],
        ['skinView', 'skin'],
        ['cosmeticView', 'cosmetic'],
        ['packetsView', 'packet'],
        ['auctionsView', 'auction'],
        ['productView', 'product']
        ];

        for (let i = 0; i < classMap.length; i++) {
            if ($trigger.hasClass(classMap[i][0])) {
                return classMap[i][1];
            }
        }

        const explicit = String($trigger.attr('data-view') || '').trim();
        return explicit;
    }

    function isOutOfStock($element) {
        return $element.is(':disabled') ||
        $element.attr('aria-disabled') === 'true' ||
        String($element.attr('data-out-of-stock') || '') === '1';
    }

    function quantityKey(view, id, order) {
        return [String(view || ''), String(id || ''), String(order == null ? '' : order)].join(':');
    }

    function clampQuantity(value, max) {
        max = Math.max(1, Number(max) || 99);
        value = parseInt(value, 10);
        if (!Number.isFinite(value) || value < 1) {
            value = 1;
        }
        return Math.min(max, value);
    }

    function quantityContextForTrigger($trigger, view) {
        const id = $trigger.attr('data-id') || $trigger.data('id') || '';
        const orderValue = $trigger.attr('data-order');
        const order = orderValue !== undefined && orderValue !== null && String(orderValue) !== '' ?
        orderValue :
        ($trigger.data('order') !== undefined ? $trigger.data('order') : '');
        const fallbackKey = quantityKey(view, id, order);
        const $localControl = $trigger.closest('.card, .product-container, tr').find('.zonely-shop-quantity').first();
        const key = String($localControl.attr('data-quantity-key') || fallbackKey);
        const max = Math.max(1, Number($localControl.attr('data-max') || 99));
        const localValue = $localControl.find('.zonely-shop-quantity-input').val();
        const stored = quantityState[key];
        const quantity = clampQuantity(stored != null ? stored : localValue, max);

        quantityState[key] = quantity;
        return {
            key: key,
            quantity: quantity,
            max: max
        };
    }

    function controlKeys($control) {
        const keys = [];
        const primary = String($control.attr('data-quantity-key') || '').trim();
        const source = String($control.attr('data-source-quantity-key') || '').trim();
        if (primary) keys.push(primary);
        if (source && keys.indexOf(source) === -1) keys.push(source);
        return keys;
    }

    function updateQuantityControls(keys, quantity) {
        keys = Array.isArray(keys) ? keys.filter(Boolean) : [];
        if (!keys.length) return;

        $('.zonely-shop-quantity').each(function() {
            const $control = $(this);
            const ownKeys = controlKeys($control);
            if (!ownKeys.some(function(key) {
                return keys.indexOf(key) !== -1;
            })) {
                return;
            }

            const max = Math.max(1, Number($control.attr('data-max') || 99));
            const next = clampQuantity(quantity, max);
            $control.find('.zonely-shop-quantity-input').val(next);
            $control.find('.zonely-shop-quantity-minus').prop('disabled', next <= 1 || $control.attr('data-disabled') === '1');
            $control.find('.zonely-shop-quantity-plus').prop('disabled', next >= max || $control.attr('data-disabled') === '1');
        });
    }

    function setQuantity($control, value) {
        const max = Math.max(1, Number($control.attr('data-max') || 99));
        const quantity = clampQuantity(value, max);
        const keys = controlKeys($control);

        keys.forEach(function(key) {
            quantityState[key] = quantity;
        });
        updateQuantityControls(keys, quantity);

        const $modal = $control.closest('.zonely-shop-modal');
        if ($modal.length) {
            refreshModalPricing($modal);
        }

        return quantity;
    }

    function drawerRequestData($trigger, view) {
        const context = quantityContextForTrigger($trigger, view);
        const data = {
            view: view,
            id: $trigger.attr('data-id') || $trigger.data('id') || '',
            quantity: context.quantity,
            quantity_key: context.key
        };

        const order = $trigger.attr('data-order');
        if (order !== undefined && order !== null && String(order) !== '') {
            data.order = order;
        } else if ($trigger.data('order') !== undefined && String($trigger.data('order')) !== '') {
            data.order = $trigger.data('order');
        }

        return data;
    }

    function ensureProductDialogStyles() {
        if (document.getElementById('zonely-shop-swal-styles')) {
            return;
        }

        const css = `
        .swal2-container.zonely-shop-swal-container{z-index:2000000!important;padding:12px!important}
        .zonely-shop-swal-popup{width:min(680px,calc(100vw - 24px))!important;max-width:680px!important;padding:0!important;border:0!important;border-radius:22px!important;background:transparent!important;box-shadow:none!important;overflow:visible!important}
        .zonely-shop-swal-html{margin:0!important;padding:0!important;overflow:visible!important;text-align:left!important}
        .zonely-shop-swal-card{--zl-shop-bg:var(--bs-body-bg,#fff);--zl-shop-soft:var(--bs-gray-100,#f5f8fa);--zl-shop-line:rgba(127,127,127,.16);--zl-shop-text:var(--bs-gray-900,#181c32);--zl-shop-muted:var(--bs-gray-600,#7e8299);--zl-shop-primary:var(--bs-primary,#7239ea);display:flex;flex-direction:column;width:100%;max-height:min(88vh,900px);overflow:hidden;border:1px solid var(--zl-shop-line);border-radius:22px;background:var(--zl-shop-bg);color:var(--zl-shop-text);box-shadow:0 28px 90px rgba(0,0,0,.28)}
        .zonely-shop-swal-header{position:relative;display:flex;align-items:flex-start;justify-content:space-between;gap:18px;padding:26px 28px 22px;background:linear-gradient(135deg,color-mix(in srgb,var(--zl-shop-primary) 16%,var(--zl-shop-bg)),var(--zl-shop-bg) 72%);border-bottom:1px solid var(--zl-shop-line)}
        .zonely-shop-swal-heading{min-width:0}.zonely-shop-swal-kicker{display:block;margin-bottom:6px;color:var(--zl-shop-primary);font-size:11px;font-weight:800;letter-spacing:.11em;text-transform:uppercase}
        .zonely-shop-swal-title{margin:0;color:var(--zl-shop-text);font-size:clamp(23px,4vw,34px);font-weight:800;line-height:1.15;overflow-wrap:anywhere}.zonely-shop-swal-title a{color:inherit!important}
        .zonely-shop-swal-price-line{display:flex;align-items:center;flex-wrap:wrap;gap:9px;margin-top:12px}.zonely-shop-main-price{color:var(--zl-shop-primary);font-size:24px;font-weight:850;line-height:1}.zonely-shop-header-old-price,.zonely-shop-total-old{color:var(--zl-shop-muted);font-size:13px;text-decoration:line-through;text-decoration-thickness:1.5px}
        .zonely-shop-discount-chip{display:inline-flex;align-items:center;min-height:26px;padding:4px 9px;border-radius:999px;background:rgba(80,205,137,.14);color:#1f9d63;font-size:12px;font-weight:800}
        .zonely-shop-close-button{display:inline-flex;align-items:center;justify-content:center;flex:0 0 auto;width:36px;height:36px;padding:0;border:1px solid var(--zl-shop-line);border-radius:11px;background:color-mix(in srgb,var(--zl-shop-bg) 82%,transparent);color:var(--zl-shop-muted);font-size:25px;line-height:1;transition:.18s ease}.zonely-shop-close-button:hover{color:var(--zl-shop-text);transform:translateY(-1px)}
        .zonely-shop-swal-scroll{position:relative;z-index:1;overflow:auto;padding:22px 28px 26px;overscroll-behavior:contain;background:#fff!important;color:#181c32!important}.zonely-shop-product-title{color:#181c32!important}.zonely-shop-description{margin-bottom:18px;padding:14px 16px;border:1px solid var(--zl-shop-line);border-radius:14px;background:var(--zl-shop-soft);color:var(--zl-shop-muted);font-size:13px;line-height:1.65}
        .zonely-shop-section{margin-top:18px}.zonely-shop-section-title{display:block;margin:0 0 9px;color:var(--zl-shop-text);font-size:13px;font-weight:800}.zonely-shop-packet-list{display:grid;gap:8px;margin:0;padding:0;list-style:none}.zonely-shop-packet-list li{padding:10px 12px;border:1px solid var(--zl-shop-line);border-radius:11px;background:var(--zl-shop-soft);font-size:13px}
        .zonely-shop-price-card{overflow:hidden;border:1px solid var(--zl-shop-line);border-radius:16px;background:var(--zl-shop-bg)}.zonely-shop-price-row{display:flex;align-items:center;justify-content:space-between;gap:18px;padding:11px 14px;border-bottom:1px solid var(--zl-shop-line);font-size:13px}.zonely-shop-price-row>span{color:var(--zl-shop-muted)}.zonely-shop-price-row small{display:block;margin-top:2px;color:var(--zl-shop-muted);font-size:10px}.zonely-shop-price-row strong{color:var(--zl-shop-text);font-weight:800;text-align:right}.zonely-shop-price-row-discount strong,.zonely-shop-coupon-discount-row strong{color:#1f9d63}.zonely-shop-price-row .is-stock-ready{color:#1f9d63}.zonely-shop-price-row .is-stock-empty{color:#f1416c}
        .zonely-shop-price-total{display:flex;align-items:center;justify-content:space-between;gap:18px;padding:15px 14px;background:color-mix(in srgb,var(--zl-shop-primary) 8%,var(--zl-shop-bg))}.zonely-shop-price-total>span{font-size:13px;font-weight:800}.zonely-shop-price-total>div{display:flex;align-items:center;flex-wrap:wrap;justify-content:flex-end;gap:8px}.zonely-shop-new-price{color:var(--zl-shop-primary);font-size:18px;font-weight:900}
        .zonely-shop-fields-section{display:grid;gap:13px}.zonely-shop-field{display:grid;gap:7px;margin:0}.zonely-shop-field>span{font-size:12px;font-weight:800}.zonely-shop-field .form-control,.zonely-shop-coupon-input{min-height:46px;border-color:var(--zl-shop-line)!important;border-radius:12px!important;background:var(--zl-shop-bg)!important;color:var(--zl-shop-text)!important;box-shadow:none!important}
        .zonely-shop-coupon-control{display:flex;gap:8px}.zonely-shop-coupon-control .form-control{min-width:0}.zonely-shop-coupon-control .btn{flex:0 0 auto;border-radius:12px!important}.zonely-shop-coupon-message{display:block;margin-top:7px;font-size:11px}
        .zonely-shop-quantity-section{display:flex;align-items:center;justify-content:space-between;gap:18px;padding:13px 14px;border:1px solid var(--zl-shop-line);border-radius:16px;background:var(--zl-shop-soft)}.zonely-shop-quantity{width:242px;}.zonely-shop-quantity .btn{width:42px;padding-left:0!important;padding-right:0!important;border-radius:10px!important;font-size:18px;font-weight:900}.zonely-shop-quantity .form-control{min-width:48px;height:40px;padding:0 5px;border-color:var(--zl-shop-line)!important;background:var(--zl-shop-bg)!important;color:var(--zl-shop-text)!important;box-shadow:none!important}.zonely-shop-quantity input[type=number]::-webkit-inner-spin-button,.zonely-shop-quantity input[type=number]::-webkit-outer-spin-button{-webkit-appearance:none;margin:0}.zonely-shop-quantity input[type=number]{-moz-appearance:textfield}
        .zonely-shop-swal-footer{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:16px 20px;border-top:1px solid var(--zl-shop-line);background:var(--zl-shop-bg)}.zonely-shop-swal-footer>.zonely-shop-close-button{width:auto;height:auto;padding:10px 16px;font-size:13px}.zonely-shop-actions{display:flex;align-items:center;justify-content:flex-end;gap:9px}.zonely-shop-actions .btn{min-height:42px;border-radius:12px!important;font-weight:800}
        .zonely-shop-fallback-overlay{position:fixed;inset:0;z-index:2000000;display:flex;align-items:center;justify-content:center;padding:12px;background:rgba(0,0,0,.58);backdrop-filter:blur(5px)}
        @media(max-width:575.98px){.zonely-shop-swal-header{padding:21px 19px 18px}.zonely-shop-swal-scroll{padding:18px 17px 20px}.zonely-shop-swal-footer{align-items:stretch;flex-direction:column-reverse}.zonely-shop-swal-footer>.zonely-shop-close-button{display:none}.zonely-shop-actions{display:grid;grid-template-columns:1fr 1fr;width:100%}.zonely-shop-actions .zonely-shop-buy-button:only-child{grid-column:1/-1}.zonely-shop-coupon-control{display:grid;grid-template-columns:1fr auto}.zonely-shop-quantity-section{align-items:stretch;flex-direction:column}.zonely-shop-quantity{width:100%;flex-basis:auto}.zonely-shop-price-row,.zonely-shop-price-total{gap:10px}.zonely-shop-main-price{font-size:21px}}
        html[data-theme=dark] .zonely-shop-swal-card,[data-bs-theme=dark] .zonely-shop-swal-card,html.dark-theme .zonely-shop-swal-card,body.dark-theme .zonely-shop-swal-card,body.dark-mode .zonely-shop-swal-card,body.dark .zonely-shop-swal-card{--zl-shop-bg:#11141b;--zl-shop-soft:#1a1f29;--zl-shop-line:rgba(255,255,255,.10);--zl-shop-text:#f5f7fb;--zl-shop-muted:#a4adbd;color-scheme:dark}html[data-theme=dark] .zonely-shop-swal-card .zonely-shop-swal-scroll,[data-bs-theme=dark] .zonely-shop-swal-card .zonely-shop-swal-scroll,html.dark-theme .zonely-shop-swal-card .zonely-shop-swal-scroll,body.dark-theme .zonely-shop-swal-card .zonely-shop-swal-scroll,body.dark-mode .zonely-shop-swal-card .zonely-shop-swal-scroll,body.dark .zonely-shop-swal-card .zonely-shop-swal-scroll{background:#11141b!important;color:#f5f7fb!important}html[data-theme=dark] .zonely-shop-swal-card .zonely-shop-product-title,[data-bs-theme=dark] .zonely-shop-swal-card .zonely-shop-product-title,html.dark-theme .zonely-shop-swal-card .zonely-shop-product-title,body.dark-theme .zonely-shop-swal-card .zonely-shop-product-title,body.dark-mode .zonely-shop-swal-card .zonely-shop-product-title,body.dark .zonely-shop-swal-card .zonely-shop-product-title{color:#f5f7fb!important}
        `;
        $('<style>', {
            id: 'zonely-shop-swal-styles',
            text: css
        }).appendTo('head');
    }

    function closeProductDialog() {
        if (activeDrawerRequest && activeDrawerRequest.readyState !== 4) activeDrawerRequest.abort();
        clearProductUrl();
        const swal = getSwal();
        if (swal && typeof swal.close === 'function') {
            swal.close();
        }
        $('.zonely-shop-fallback-overlay').remove();
        activeProductDialog = null;
        ensureContainer(DRAWER_CONTAINER).empty();
    }

    function refreshModalPricing($modal) {
        const initial = $modal.data('zonely-initial-price') || {};
        const $quantityControl = $modal.find('.zonely-shop-quantity').first();
        const quantity = clampQuantity(
        $quantityControl.find('.zonely-shop-quantity-input').val() || $modal.attr('data-initial-quantity') || 1,
        $quantityControl.attr('data-max') || $modal.attr('data-quantity-max') || 99
        );
        const unitFinal = Number($modal.data('zonely-coupon-unit-amount'));
        const finalUnit = Number.isFinite(unitFinal) ? unitFinal : Number(initial.unitAmount || 0);
        const originalUnit = Number(initial.originalUnit || finalUnit);
        const baseUnit = Number(initial.baseUnit || 0);
        const discountUnit = Number(initial.discountUnit || 0);
        const taxUnit = Number(initial.taxUnit || 0);
        const couponUnit = Number.isFinite(unitFinal) ? Math.max(0, Number(initial.unitAmount || 0) - unitFinal) : 0;

        const finalTotal = Math.round(finalUnit * quantity * 100) / 100;
        const originalTotal = Math.round(originalUnit * quantity * 100) / 100;
        const baseTotal = Math.round(baseUnit * quantity * 100) / 100;
        const discountTotal = Math.round(discountUnit * quantity * 100) / 100;
        const taxTotal = Math.round(taxUnit * quantity * 100) / 100;
        const couponTotal = Math.round(couponUnit * quantity * 100) / 100;
        const display = function(amount) { return formatProductAmount($modal, amount); };

        $modal.find('.zonely-shop-new-price,.zonely-shop-main-price').text(display(finalTotal));
        $modal.find('.zonely-shop-old-price').each(function() {
            const $old = $(this);
            if (originalTotal > finalTotal) {
                $old.text(display(originalTotal)).show();
            } else {
                $old.hide().text('');
            }
        });
        $modal.find('.zonely-shop-base-amount').text(display(baseTotal));
        $modal.find('.zonely-shop-discount-amount').text('-' + display(discountTotal));
        $modal.find('.zonely-shop-tax-amount').text('+' + display(taxTotal));

        const $couponRow = $modal.find('.zonely-shop-coupon-discount-row');
        const couponApplied = couponTotal > 0;
        $couponRow.toggleClass('is-active', couponApplied).attr('aria-hidden', couponApplied ? 'false' : 'true');
        if (couponApplied) {
            $modal.find('.zonely-shop-coupon-discount-amount').text('-' + display(couponTotal));
            $couponRow.css('display', '');
        } else {
            $couponRow.css('display', 'none');
            $modal.find('.zonely-shop-coupon-discount-amount').text('');
        }

        $modal.attr('data-current-quantity', quantity);
        $modal.attr('data-current-total', finalTotal.toFixed(2));
    }

    function initializePriceState($modal) {
        const $control = $modal.find('.zonely-shop-quantity').first();
        const quantity = clampQuantity(
        $modal.attr('data-initial-quantity') || $control.find('.zonely-shop-quantity-input').val() || 1,
        $modal.attr('data-quantity-max') || $control.attr('data-max') || 99
        );

        $modal.data('zonely-initial-price', {
            unitAmount: Number($modal.attr('data-base-amount') || 0),
            originalUnit: Number($modal.attr('data-original-amount') || $modal.attr('data-base-amount') || 0),
            baseUnit: Number($modal.find('.zonely-shop-base-amount').attr('data-unit-amount') || 0),
            discountUnit: Number($modal.attr('data-discount-amount') || 0),
            taxUnit: Number($modal.attr('data-tax-amount') || 0)
        });
        $modal.removeData('zonely-coupon-unit-amount');
        setQuantity($control, quantity);
        refreshModalPricing($modal);
    }

    function initializeDrawer($container, view) {
        ensureProductDialogStyles();
        const $source = $container.find('.zonely-shop-modal').first();
        if (!$source.length) {
            showError(I18N.generic_error);
            return;
        }

        const swal = getSwal();
        if (!swal) {
            const $overlay = $('<div class="zonely-shop-fallback-overlay"></div>').appendTo('body');
            const $modal = $source.detach().appendTo($overlay);
            initializePriceState($modal);
            activeProductDialog = $modal;
            $(document).trigger('zonely:shop-drawer-loaded', [$modal, view]);
            return;
        }

        const html = $('<div>').append($source.clone()).html();
        $container.empty();

        fire({
            html: html,
            showConfirmButton: false,
            showCloseButton: false,
            allowOutsideClick: true,
            allowEscapeKey: true,
            heightAuto: false,
            width: 'auto',
            padding: 0,
            background: 'transparent',
            customClass: {
                container: 'zonely-shop-swal-container',
                popup: 'zonely-shop-swal-popup',
                htmlContainer: 'zonely-shop-swal-html'
            },
            didOpen: function(popup) {
                const $modal = $(popup).find('.zonely-shop-modal').first();
                initializePriceState($modal);
                activeProductDialog = $modal;

                try {
                    if ($.fn.select2) {
                        $modal.find('.select2').select2({
                            dropdownParent: $(popup)
                        });
                    }
                } catch (error) {}

                $(document).trigger('zonely:shop-drawer-loaded', [$modal, view]);
            },
            willClose: function() {
                clearProductUrl();
                activeProductDialog = null;
                $container.empty();
            }
        });
    }

    function ensureProductHistoryBase() {
        const current = location.pathname + location.search + location.hash;
        if (!history.state || !history.state.path) {
            history.replaceState(Object.assign({}, history.state, { path: current }), '', current);
        }
    }

    function prepareDeveloperProductPage(surface) {
        const productLayout = surface.querySelector('.zonely-shop-swal-scroll');
        if (!productLayout) return;
        surface.querySelectorAll('style[id^="zonely-css-styles-store-product_view_unified-"]').forEach(style => style.remove());

        const skinProduct = surface.querySelector('.zonely-shop-modal[data-resolved-view="skin"][data-product-id]');
        const skinMedia = skinProduct?.querySelector('.zonely-shop-product-media');
        if (skinMedia && /^\d+$/.test(skinProduct.dataset.productId)) {
            const stage = document.createElement('div');
            stage.className = 'skin-container developer-shop-skin';
            stage.dataset.skinUrl = '/Files/Controllers/ControllersAll.php?' + new URLSearchParams({
                main: 'Skin',
                container: 'FullSkin',
                productid: skinProduct.dataset.productId,
            });
            stage.dataset.width = '210';
            stage.dataset.height = '210';
            skinMedia.append(stage);
        }

        const purchasePanel = productLayout.querySelector(':scope > .zonely-shop-purchase-panel');
        if (purchasePanel) {
            const details = document.createElement('div');
            details.className = 'developer-shop-product-details vstack gap-3';
            details.append(...[...productLayout.children].filter(node => node !== purchasePanel));
            productLayout.prepend(details);
        }

        const classes = {
            '.zonely-shop-product-overview, .zonely-shop-section:not(.zonely-shop-quantity-section), .zonely-shop-unified-comparison': 'card p-3',
            '.zonely-shop-purchase-panel': 'card p-3 gap-3',
            '.zonely-shop-price-card, .zonely-shop-side-actions': 'vstack gap-3',
            '.zonely-shop-product-title': 'h3 mb-0',
            '.zonely-shop-product-description': 'text-body-secondary mt-2',
            '.zonely-shop-section-title, .zonely-shop-sales-options-title': 'h6 mb-2',
            '.zonely-shop-side-label': 'form-label fw-semibold',
            '.zonely-shop-coupon-control': 'input-group',
            '.zonely-shop-side-actions-buttons': 'd-grid gap-2',
            '.zonely-shop-side-actions-buttons .zonely-add-to-cart': 'btn-outline-secondary',
            '.zonely-shop-total-old': 'text-body-secondary text-decoration-line-through me-2',
            '.zonely-shop-price-total': 'border-top fw-semibold pt-3',
            '.zonely-shop-sales-options-group': 'vstack gap-3',
            '[data-zonely-sales-question], [data-zonely-sales-variant], [data-zonely-sales-extra]': 'py-2',
            '.zonely-shop-field': 'form-label d-grid gap-2 mb-0',
            '.zonely-sales-extra-card': 'd-flex flex-wrap align-items-center justify-content-between gap-2',
            '.zonely-sales-extra-description': 'small text-body-secondary',
            '.zonely-sales-extra-price': 'small fw-semibold text-primary-emphasis',
            '.zonely-sales-extra-toggle': 'form-check form-switch d-inline-flex align-items-center gap-2 mb-0',
            '.zonely-shop-unified-comparison-head': 'd-flex align-items-center justify-content-between gap-2 mb-2',
            '.zonely-shop-unified-comparison-head h3': 'h6 mb-0',
            '.zonely-shop-unified-comparison-head > span': 'badge text-bg-secondary',
            '.zonely-shop-unified-comparison-scroll': 'table-responsive',
        };
        for (const [selector, names] of Object.entries(classes)) {
            surface.querySelectorAll(selector).forEach(node => node.classList.add(...names.split(' ')));
        }
        surface.querySelectorAll('.form-switch > input[type="checkbox"]').forEach(input => input.setAttribute('role', 'switch'));

        const comparison = surface.querySelector('.zonely-shop-unified-comparison-grid');
        const corner = comparison?.querySelector('.zonely-shop-unified-comparison-corner');
        const variants = comparison?.querySelectorAll(':scope > .zonely-shop-unified-variant-card');
        if (!corner || !variants.length) return;

        const table = document.createElement('table');
        table.className = 'table table-bordered align-middle mb-0 developer-shop-comparison';
        const header = table.createTHead().insertRow();
        const heading = document.createElement('th');
        heading.scope = 'col';
        heading.append(...corner.childNodes);
        header.append(heading);

        variants.forEach(variant => {
            const cell = document.createElement('th');
            cell.scope = 'col';
            cell.className = variant.classList.contains('is-current') ? 'table-primary' : 'bg-body-tertiary';
            variant.classList.add('d-grid', 'gap-2', 'text-center');
            cell.append(variant);
            header.append(cell);
        });

        const body = table.createTBody();
        let row;
        for (const node of comparison.children) {
            if (node.classList.contains('zonely-shop-unified-feature-name')) {
                row = body.insertRow();
                const label = document.createElement('th');
                label.scope = 'row';
                label.title = node.title;
                label.textContent = node.textContent;
                row.append(label);
            } else if (row && node.classList.contains('zonely-shop-unified-feature-value')) {
                const cell = row.insertCell();
                cell.className = 'text-center';
                if (node.classList.contains('is-positive')) cell.classList.add('text-success');
                if (node.classList.contains('is-negative')) cell.classList.add('text-body-secondary');
                cell.textContent = node.textContent;
            }
        }
        comparison.replaceWith(table);
    }

    function mountProductPage(view, response) {
        const raw = String(response == null ? '' : response).trim();
        const template = document.createElement('template');
        template.innerHTML = raw;

        template.content.querySelectorAll(
        'script, noscript, link[rel="modulepreload"], link[rel="preload"][as="script"]'
        ).forEach(function(node) {
            node.remove();
        });

        const modal = template.content.querySelector('.zonely-shop-modal');
        if (!modal) {
            showError(responseErrorMessage(raw, I18N.generic_error));
            return false;
        }

        const target = document.getElementById('zonely_content') || document.getElementById('zonely_wrapper');
        if (!target) {
            showError(I18N.generic_error);
            return false;
        }

        const form = template.content.querySelector('.zonely-shop-product-form');
        const surface = form || modal;
        surface.querySelectorAll('.zonely-shop-close-floating').forEach(function(button) {
            button.remove();
        });

        const page = document.createElement('section');
        page.className = 'zonely-product-page';
        page.setAttribute('data-zonely-product-page', '1');

        const toolbar = document.createElement('div');
        toolbar.className = 'zonely-product-page-toolbar';
        toolbar.innerHTML = '<button type="button" class="zonely-product-page-back" data-zonely-product-back><i data-feather="arrow-left" aria-hidden="true"></i><span>Geri</span></button>';

        const content = document.createElement('div');
        content.className = 'zonely-product-page-content';
        prepareDeveloperProductPage(surface);
        if (view === 'auction') page.classList.add('developer-auction-detail');
        content.appendChild(surface);
        page.appendChild(toolbar);
        page.appendChild(content);

        target.innerHTML = '';
        target.appendChild(page);
        document.documentElement.removeAttribute('data-zonely-product-pending');

        try {
            if (window.feather && typeof window.feather.replace === 'function') {
                window.feather.replace({ 'stroke-width': 1.8 });
            }
        } catch (error) {}

        const $modal = $(page).find('.zonely-shop-modal').first();
        initializePriceState($modal);
        activeProductDialog = $modal;

        try {
            if ($.fn.select2) {
                $modal.find('.select2').select2({
                    dropdownParent: $(page)
                });
            }
        } catch (error) {}

        $(document).trigger('zonely:shop-drawer-loaded', [$modal, view]);
        $(document).trigger('zonely:product-page-loaded', [$modal, view]);

        try {
            if (typeof window.zonelyNormalizePageFlow === 'function') window.zonelyNormalizePageFlow();
            window.ZonelyUIComponents?.scroll.sync();
            window.scrollTo(0, 0);
        } catch (error) {}

        return true;
    }

    function loadProductPage(view, data, $trigger, fromUrl) {
        if (!view) {
            showError(I18N.invalid_view);
            return;
        }
        if (!data.id) {
            showError(I18N.missing_product);
            return;
        }

        if (activeDrawerRequest && activeDrawerRequest.readyState !== 4) {
            activeDrawerRequest.abort();
        }

        const endpoint = DRAWER_ENDPOINTS[view] || '';
        if (!endpoint) {
            showError(I18N.invalid_view);
            return;
        }

        $trigger = $trigger && $trigger.jquery ? $trigger : $();
        $trigger.addClass('is-loading').attr('aria-busy', 'true');
        try {
            if (window.NProgress && typeof window.NProgress.start === 'function') window.NProgress.start();
        } catch (error) {}

        activeDrawerRequest = $.ajax({
            url: endpoint,
            type: 'GET',
            data: data,
            dataType: 'html',
            cache: false
        }).done(function(response) {
            if (!mountProductPage(view, response)) return;

            const url = productUrl(data, $trigger);
            const nextPath = url.pathname + url.search + url.hash;
            if (!fromUrl && (location.pathname + location.search + location.hash) !== nextPath) {
                ensureProductHistoryBase();
                history.pushState(
                    Object.assign({}, history.state, { path: nextPath, zonelyProductPage: true }),
                    '',
                    nextPath
                );
            }
            productUrlKey = JSON.stringify({
                id: String(data.id),
                view: String(data.view),
                order: data.order == null ? '' : String(data.order)
            });
        }).fail(function(xhr, status) {
            if (status !== 'abort') {
                showError(responseErrorMessage(
                    xhr && xhr.responseText ? xhr.responseText : '',
                    I18N.request_error
                ));
            }
        }).always(function() {
            document.documentElement.removeAttribute('data-zonely-product-pending');
            $trigger.removeClass('is-loading').removeAttr('aria-busy');
            try {
                if (window.NProgress && typeof window.NProgress.done === 'function') window.NProgress.done();
            } catch (error) {}
        });
    }

    function navigateProductBack(sourceEl) {
        if (history.state && history.state.zonelyProductPage && history.length > 1) {
            history.back();
            return;
        }

        const fallback = productBaseUrl();
        const path = fallback.pathname + fallback.search + fallback.hash;
        if (window.ZonelySPA && typeof window.ZonelySPA.navigate === 'function') {
            window.ZonelySPA.navigate(path, { push: true, sourceEl: sourceEl || null });
        } else {
            window.location.href = fallback.href;
        }
    }

    function normalizeNumber(value) {
        if (typeof value === 'number') {
            return Number.isFinite(value) ? value : null;
        }

        let text = String(value == null ? '' : value).trim();
        if (!text) {
            return null;
        }

        text = text.replace(/\s/g, '');
        if (text.indexOf(',') !== -1 && text.indexOf('.') === -1) {
            text = text.replace(',', '.');
        }

        const match = text.match(/-?\d+(?:\.\d+)?/);
        if (!match) {
            return null;
        }

        const number = Number(match[0]);
        return Number.isFinite(number) ? number : null;
    }

    function formatProductAmount($modal, amount) {
        return window.ZonelyFormatProductPrice($modal[0], amount);
    }

    function couponMessage($modal, className, message) {
        $modal.find('.zonely-shop-coupon-message')
        .removeClass('text-danger text-success text-warning')
        .addClass(className)
        .text(message)
        .show();
    }

    function resetCouponView($modal) {
        const $input = $modal.find('.zonely-shop-coupon-input');
        $input.prop('readonly', false).css('border-color', '').val('');
        $modal.find('.zonely-shop-coupon-message').hide().text('');
        $modal.find('.zonely-shop-coupon-apply').show();
        $modal.find('.zonely-shop-coupon-remove').removeClass('is-visible').hide();
        $modal.removeData('zonely-coupon-applied');
        $modal.removeData('zonely-coupon-unit-amount');
        refreshModalPricing($modal);
        showSuccess(I18N.coupon_removed || 'Kupon kaldırıldı.');
    }

    function parseCouponResult(raw, mode, baseAmount) {
        const text = String(raw == null ? '' : raw).trim();
        const errorMap = {
            danger_coupon: I18N.coupon_not_found,
            danger_product: I18N.coupon_product,
            danger_use: I18N.coupon_used,
            danger_piece: I18N.coupon_limit,
            danger_login: I18N.coupon_login
        };

        if (errorMap[text]) {
            return {
                ok: false,
                message: errorMap[text]
            };
        }

        let parsed = null;
        try {
            parsed = JSON.parse(text);
        } catch (error) {}

        if (parsed && typeof parsed === 'object') {
            if (parsed.status && parsed.status !== 'success') {
                return {
                    ok: false,
                    message: parsed.message || I18N.coupon_failed
                };
            }

            if (mode === 'percent') {
                const percent = normalizeNumber(parsed.discount ?? parsed.percent ?? parsed.value);
                if (percent !== null && percent >= 0 && percent <= 100) {
                    return {
                        ok: true,
                        amount: Math.round(baseAmount * (100 - percent)) / 100
                    };
                }
            } else {
                const direct = normalizeNumber(parsed.new_total ?? parsed.credit ?? parsed.amount ?? parsed.value);
                if (direct !== null && direct >= 0) {
                    return {
                        ok: true,
                        amount: direct
                    };
                }
            }
        }

        const numeric = normalizeNumber(text);
        if (numeric === null) {
            return {
                ok: false,
                message: I18N.coupon_invalid_response
            };
        }

        if (mode === 'percent') {
            if (numeric < 0 || numeric > 100) {
                return {
                    ok: false,
                    message: I18N.coupon_invalid_response
                };
            }
            return {
                ok: true,
                amount: Math.round(baseAmount * (100 - numeric)) / 100
            };
        }

        return {
            ok: numeric >= 0,
            amount: numeric,
            message: I18N.coupon_invalid_response
        };
    }

    function purchasePayload($modal) {
        const payload = {};
        $modal.find('[data-zonely-buy-key]').each(function() {
            const $field = $(this);
            const key = String($field.attr('data-zonely-buy-key') || '').trim();
            if (!key) {
                return;
            }

            if ($field.is(':checkbox')) {
                payload[key] = $field.is(':checked') ? ($field.val() || 1) : 0;
            } else {
                payload[key] = $field.val() == null ? '' : $field.val();
            }
        });

        payload.view = String(payload.view || $modal.attr('data-resolved-view') || '').trim();
        payload.payment = String(payload.payment || $modal.attr('data-payment') || 'credit').trim();
        payload.productid = String(payload.productid || $modal.attr('data-product-id') || '').trim();

        const order = String(payload.orderid ?? $modal.attr('data-order') ?? '').trim();
        if (order !== '') {
            payload.orderid = order;
        }

        if (payload.view === 'packet') {
            payload.packets_id = String(payload.packets_id || payload.productid || '').trim();
        }

        const quantity = clampQuantity(
        payload.quantity || $modal.find('.zonely-shop-quantity-input').val() || 1,
        $modal.attr('data-quantity-max') || 99
        );
        payload.quantity = quantity;

        return payload;
    }

    function buildDirectCheckoutContext($modal) {
        const payload = purchasePayload($modal);
        const view = String(payload.view || $modal.attr('data-resolved-view') || '').trim();
        const amount = Number($modal.attr('data-current-total') || $modal.attr('data-base-amount') || 0);
        const title = String($modal.attr('data-direct-title') || $modal.find('.zonely-shop-swal-title').text() || '').trim();
        const image = String($modal.attr('data-direct-image') || '').trim();
        const quantity = clampQuantity(payload.quantity || 1, $modal.attr('data-quantity-max') || 99);

        return {
            version: 2,
            created_at: Date.now(),
            mode: 'product',
            title: title,
            image: image,
            view: view,
            product_id: String(payload.productid || $modal.attr('data-product-id') || '').trim(),
            order_id: String(payload.orderid || $modal.attr('data-order') || '').trim(),
            quantity: quantity,
            amount: Math.max(0, amount),
            currency: String($modal.attr('data-currency') || '').trim(),
            buy_url: String($modal.attr('data-buy-url') || '').trim(),
            payload: payload,
            return_url: view === 'auction' ? '/auctions' : '/products'
        };
    }

    function openDirectCheckout($modal) {
        const context = buildDirectCheckoutContext($modal);
        if (!context.buy_url || !context.product_id || context.amount < 0) {
            showError(I18N.generic_error);
            return false;
        }

        try {
            window.sessionStorage.setItem(DIRECT_CHECKOUT_STORAGE_KEY, JSON.stringify(context));
        } catch (error) {
            showError(I18N.generic_error);
            return false;
        }

        closeProductDialog();
        window.setTimeout(function() {
            window.location.assign('/credit/load?direct=1');
        }, 80);
        return true;
    }

    function parseServerResponse(result) {
        if (result && typeof result === 'object') {
            return {
                status: String(result.status || result.type || '').trim(),
                message: String(result.message || '').trim(),
                raw: '',
                data: result
            };
        }

        const raw = String(result == null ? '' : result).trim();
        let parsed = null;
        try {
            parsed = JSON.parse(raw);
        } catch (error) {}

        if (parsed && typeof parsed === 'object') {
            return {
                status: String(parsed.status || parsed.type || '').trim(),
                message: String(parsed.message || '').trim(),
                raw: raw,
                data: parsed
            };
        }

        return {
            status: raw,
            message: '',
            raw: raw,
            data: null
        };
    }

    function handlePurchaseResponse(response, $modal) {
        const status = response.status;
        const knownErrors = {
            error: I18N.generic_error,
            danger_login: I18N.login_required,
            unsuccessful: I18N.insufficient_balance,
            'domain-error': I18N.domain_required,
            'license-error': I18N.license_required,
            'desc-error': I18N.description_required,
            stock_error: I18N.stock_empty,
            danger_stock: I18N.stock_empty,
            danger_subproduct: I18N.subproduct_missing,
            danger_packet_not_found: I18N.packet_not_found,
            danger_packet_expired: I18N.packet_expired
        };

        if (knownErrors[status] || (response.data && status === 'error')) {
            const message = response.message || knownErrors[status] || I18N.generic_error;
            if (status === 'unsuccessful') {
                fire({
                    title: I18N.error_title,
                    text: message,
                    icon: 'error',
                    showCancelButton: true,
                    confirmButtonText: I18N.ok,
                    cancelButtonText: I18N.continue
                });
            } else if (status === 'domain-error' || status === 'license-error' || status === 'desc-error') {
                showWarning(message);
            } else {
                showError(message);
            }
            return;
        }

        if (/^(danger_|error|unsuccessful)/i.test(status)) {
            showError(response.message || I18N.generic_error);
            return;
        }

        closeProductDialog();
        showSuccess(response.message || I18N.purchase_success);

        window.setTimeout(function() {
            const resolvedView = String($modal.attr('data-resolved-view') || '').trim();
            const target = resolvedView === 'auction' ?
            (window.location.pathname + window.location.search) :
            '/products';

            if (typeof window.loadPage === 'function') {
                window.loadPage(target);
                return;
            }
            if (typeof loadPage === 'function') {
                loadPage(target);
                return;
            }
            window.location.href = target;
        }, 350);
    }

    function mountCartDrawerResponse(response) {
        const $cartContainer = ensureContainer('#cart-container');
        const host = document.createElement('div');
        host.innerHTML = String(response || '');

        const scripts = Array.from(host.querySelectorAll('script'));
        scripts.forEach(function(script) { script.parentNode && script.parentNode.removeChild(script); });

        $cartContainer.empty();
        Array.from(host.childNodes).forEach(function(node) {
            $cartContainer.get(0).appendChild(node);
        });

        function finalize() {
            try {
                if (typeof window.refreshDynamicContent === 'function') {
                    window.refreshDynamicContent();
                }
            } catch (e) {}

            try {
                if (window.KTDrawer && typeof window.KTDrawer.createInstances === 'function') {
                    window.KTDrawer.createInstances();
                    const cartDrawer = document.getElementById('drawer_carts_view') ||
                        $cartContainer.get(0).querySelector('[data-zonely-drawer="true"]');
                    if (cartDrawer && typeof window.KTDrawer.getInstance === 'function') {
                        const cartInstance = window.KTDrawer.getInstance(cartDrawer);
                        if (cartInstance && typeof cartInstance.show === 'function') {
                            cartInstance.show();
                        }
                    }
                }
            } catch (e) {
                if (window.ZonelyDebug === true && window.console && console.warn) console.warn('[ZNX] Cart drawer init failed:', e);
            }

            try {
                if (typeof window.zonelySafeFeatherRefresh === 'function') {
                    window.zonelySafeFeatherRefresh($cartContainer.get(0));
                } else if (window.feather && typeof window.feather.replace === 'function') {
                    window.feather.replace({ 'stroke-width': 1.8 });
                }
            } catch (e) {}
        }

        function runScript(index) {
            if (index >= scripts.length) {
                finalize();
                return;
            }

            const source = scripts[index];
            const src = source.getAttribute('src');
            if (src) {
                if (/feather-icons/i.test(src) && window.feather) {
                    runScript(index + 1);
                    return;
                }

                const script = document.createElement('script');
                Array.from(source.attributes || []).forEach(function(attr) {
                    if (attr.name.toLowerCase() !== 'src') script.setAttribute(attr.name, attr.value);
                });
                script.async = false;
                script.src = src;
                script.onload = function() {
                    script.remove();
                    runScript(index + 1);
                };
                script.onerror = function() {
                    if (window.ZonelyDebug === true && window.console && console.warn) console.warn('[ZNX] Cart runtime script failed:', src);
                    script.remove();
                    runScript(index + 1);
                };
                (document.head || document.documentElement).appendChild(script);
                return;
            }

            const code = source.textContent || source.innerText || '';
            if (code.trim()) {
                const inline = document.createElement('script');
                Array.from(source.attributes || []).forEach(function(attr) {
                    inline.setAttribute(attr.name, attr.value);
                });
                inline.text = code;
                (document.head || document.documentElement).appendChild(inline);
                inline.remove();
            }
            runScript(index + 1);
        }

        runScript(0);
        return $cartContainer;
    }

    function loadCartDrawer() {
        if (activeCartRequest && activeCartRequest.readyState !== 4) {
            activeCartRequest.abort();
        }

        activeCartRequest = $.ajax({
            url: '/Files/Src/MVC/Http/Endpoints/cart-view.php',
            type: 'GET',
            cache: false
        }).done(function(response) {
            const $cartContainer = mountCartDrawerResponse(response);
            $('.cart-count').text($cartContainer.find('.zc-item,.cart-item').length);
        }).fail(function(xhr, status) {
            if (status !== 'abort') {
                if (window.ZonelyDebug === true && window.console && console.warn) console.warn('[ZNX] Cart request failed:', xhr && xhr.status, xhr && xhr.responseText);
                showError(I18N.cart_update_failed);
            }
        });
    }

    function buildCartUrl($modal, buyNow) {
        let url = String($modal.attr('data-cart-url') || '');
        const key = String($modal.attr('data-cart-key') || '');
        const value = String($modal.attr('data-cart-value') || '');
        const order = String($modal.attr('data-cart-order') || '');

        if (!url || !key || !value) {
            return '';
        }

        url += '&action=add';
        url += '&' + encodeURIComponent(key) + '=' + encodeURIComponent(value);
        if (order !== '') {
            url += '&orderid=' + encodeURIComponent(order);
        }
        const quantity = clampQuantity(
        $modal.find('.zonely-shop-quantity-input').val() || 1,
        $modal.attr('data-quantity-max') || 99
        );
        url += '&quantity=' + encodeURIComponent(quantity);
        if (buyNow) {
            url += '&buy_now=1';
        }
        const salesPayload = purchasePayload($modal);
        ['selectedVariants', 'questionAnswers', 'selectedExtras'].forEach(function(field) {
            if (salesPayload[field] === undefined || salesPayload[field] === null || salesPayload[field] === '') {
                return;
            }
            url += '&' + encodeURIComponent(field) + '=' + encodeURIComponent(String(salesPayload[field]));
        });
        return url;
    }

    let cartFeedbackAudio = null;
    function prepareCartFeedbackAudio() {
        const AudioContextClass = window.AudioContext || window.webkitAudioContext;
        if (!AudioContextClass) return;
        try {
            cartFeedbackAudio = cartFeedbackAudio || new AudioContextClass();
            if (cartFeedbackAudio.state === 'suspended') cartFeedbackAudio.resume().catch(function() {});
        } catch (error) {}
    }

    function playCartFeedback() {
        window.ZonelyUIComponents?.pulseCart();
        if (typeof window.updateCartData === 'function') window.updateCartData(true);
        if (!cartFeedbackAudio || cartFeedbackAudio.state !== 'running') return;
        try {
            const now = cartFeedbackAudio.currentTime;
            [880, 1320].forEach(function(frequency, index) {
                const oscillator = cartFeedbackAudio.createOscillator();
                const gain = cartFeedbackAudio.createGain();
                oscillator.type = 'sine';
                oscillator.frequency.value = frequency;
                gain.gain.setValueAtTime(0.0001, now + index * 0.06);
                gain.gain.exponentialRampToValueAtTime(0.075, now + index * 0.06 + 0.012);
                gain.gain.exponentialRampToValueAtTime(0.0001, now + index * 0.06 + 0.2);
                oscillator.connect(gain);
                gain.connect(cartFeedbackAudio.destination);
                oscillator.start(now + index * 0.06);
                oscillator.stop(now + index * 0.06 + 0.21);
            });
        } catch (error) {}
    }

    function handleCartResponse(response, $modal, closeDialog, openCart) {
        closeDialog = closeDialog !== false;
        const status = response.status;
        if (status === 'success' || (response.data && status === 'success')) {
            if (closeDialog) {
                closeProductDialog();
            }
            playCartFeedback();
            if (openCart) loadCartDrawer();
            return;
        }

        if (status === 'danger_login') {
            showWarning(response.message || I18N.login_required);
            return;
        }

        if (status === 'danger_credit') {
            fire({
                title: I18N.error_title,
                text: response.message || I18N.insufficient_balance,
                icon: 'error',
                confirmButtonColor: '#02b875',
                confirmButtonText: I18N.ok
            }).then(function() {
                window.location.assign('/credit/load');
            });
            return;
        }

        const messages = {
            danger_stock: I18N.stock_empty,
            stock_error: I18N.stock_empty,
            danger_subproduct: I18N.subproduct_missing,
            danger_packet_not_found: I18N.packet_not_found,
            danger_packet_expired: I18N.packet_expired
        };
        showError(response.message || messages[status] || I18N.cart_failed);
    }

    function cardCartContext(button) {
        const $button = $(button);
        const $scope = $button.closest(
        '.product-container,.zonely-shop-variant-card,.card,tr'
        ).first();
        const $viewTrigger = $scope.find(PRODUCT_TRIGGER_SELECTOR).first();

        let view = String(
        $button.attr('data-view')
        || $viewTrigger.attr('data-view')
        || inferView($viewTrigger)
        || ''
        ).trim();

        let id = String(
        $button.attr('data-id')
        || $viewTrigger.attr('data-id')
        || ''
        ).trim();

        let order = String(
        $button.attr('data-order')
        || $viewTrigger.attr('data-order')
        || ''
        ).trim();

        if (!view) {
            if ($scope.find('.inputPackets').length) {
                view = 'packet';
            } else if ($scope.find('.inputSkin').length) {
                view = 'skin-affiliation';
            } else if ($scope.find('.inputOneSkin').length) {
                view = 'skin';
            } else if ($scope.find('.inputCosmetic').length) {
                view = 'cosmetic';
            } else if ($scope.find('.inputProductOrder').length) {
                view = 'minecraft';
            } else if ($scope.find('.inputProduct').length) {
                view = 'product';
            }
        }

        const inputMap = {
            product: '.inputProduct',
            minecraft: '.inputProduct',
            packet: '.inputPackets',
            'skin-affiliation': '.inputSkin',
            skin: '.inputOneSkin',
            cosmetic: '.inputCosmetic'
        };

        if (!id && inputMap[view]) {
            id = String($scope.find(inputMap[view]).first().val() || '').trim();
        }

        if (!order) {
            order = String($scope.find('.inputProductOrder').first().val() || '').trim();
        }

        const $quantity = $scope.find('.zonely-shop-quantity').first();
        const quantity = clampQuantity(
        $quantity.find('.zonely-shop-quantity-input').val() || 1,
        $quantity.attr('data-max') || 99
        );

        return {
            view: view,
            id: id,
            order: order,
            quantity: quantity
        };
    }

    function cardCartRequest(button) {
        const $button = $(button);
        if ($button.data('zonely-cart-busy') || isOutOfStock($button)) {
            return;
        }

        const context = cardCartContext(button);
        const view = context.view;
        const id = context.id;
        const order = context.order;
        const quantity = context.quantity;

        if (!view || !id) {
            showError(I18N.missing_product || I18N.cart_failed);
            return;
        }

        const keyMap = {
            product: 'productid',
            minecraft: 'productid',
            packet: 'packets_id',
            'skin-affiliation': 'skinaffiliation_id',
            skin: 'skin_id',
            cosmetic: 'cosmetic_id',
            auction: 'auctions_id'
        };
        const key = keyMap[view];
        if (!key) {
            showError(I18N.cart_failed);
            return;
        }

        const separator = CART_API_URL.indexOf('?') === -1 ? '?' : '&';
        let url = CART_API_URL
        + separator
        + 'action=add&'
        + encodeURIComponent(key)
        + '='
        + encodeURIComponent(id);

        if (order !== '') {
            url += '&orderid=' + encodeURIComponent(order);
        }
        url += '&quantity=' + encodeURIComponent(quantity);

        prepareCartFeedbackAudio();
        $button
        .data('zonely-cart-busy', true)
        .prop('disabled', true)
        .attr('aria-busy', 'true');

        $.ajax({
            type: 'GET',
            url: url,
            cache: false,
            dataType: 'text'
        }).done(function(result) {
            handleCartResponse(parseServerResponse(result), $(), false);
        }).fail(function(xhr) {
            const response = parseServerResponse(
            xhr && xhr.responseText ? xhr.responseText : ''
            );
            showError(response.message || I18N.request_error);
        }).always(function() {
            $button.removeData('zonely-cart-busy').removeAttr('aria-busy');
            if (String($button.attr('data-out-of-stock') || '') !== '1') {
                $button.prop('disabled', false);
            }
        });
    }

    window.ZonelyShopInteractionBridge = {
        adjustQuantity: function(control, delta) {
            const $control = $(control);
            const current = Number($control.find('.zonely-shop-quantity-input').val() || 1);
            setQuantity($control, current + delta);
        },
        addCardToCart: function(button) {
            cardCartRequest(button);
        }
    };

    if (!window.__zonelyShopCaptureInteractionsBound) {
        document.addEventListener('click', function(event) {
            const target = event.target && event.target.closest ?
            event.target.closest('.zonely-shop-quantity-minus,.zonely-shop-quantity-plus,.zonely-shop-card-cart-button,.zonely-shop-card-action-cart') :
            null;
            if (!target) {
                return;
            }

            event.preventDefault();
            event.stopPropagation();
            if (typeof event.stopImmediatePropagation === 'function') {
                event.stopImmediatePropagation();
            }

            const bridge = window.ZonelyShopInteractionBridge;
            if (!bridge) {
                return;
            }

            if (
            target.classList.contains('zonely-shop-card-cart-button')
            || target.classList.contains('zonely-shop-card-action-cart')
            ) {
                bridge.addCardToCart(target);
                return;
            }

            const control = target.closest('.zonely-shop-quantity');
            if (control) {
                bridge.adjustQuantity(control, target.classList.contains('zonely-shop-quantity-plus') ? 1 : -1);
            }
        }, true);
        window.__zonelyShopCaptureInteractionsBound = true;
    }

    $(document)
    .off('click.zonelyQuantityMinus', '.zonely-shop-quantity-minus')
    .on('click.zonelyQuantityMinus', '.zonely-shop-quantity-minus', function(event) {
        event.preventDefault();
        event.stopImmediatePropagation();
        const $control = $(this).closest('.zonely-shop-quantity');
        const current = Number($control.find('.zonely-shop-quantity-input').val() || 1);
        setQuantity($control, current - 1);
    })
    .off('click.zonelyQuantityPlus', '.zonely-shop-quantity-plus')
    .on('click.zonelyQuantityPlus', '.zonely-shop-quantity-plus', function(event) {
        event.preventDefault();
        event.stopImmediatePropagation();
        const $control = $(this).closest('.zonely-shop-quantity');
        const current = Number($control.find('.zonely-shop-quantity-input').val() || 1);
        setQuantity($control, current + 1);
    })
    .off('change.zonelyQuantityInput input.zonelyQuantityInput', '.zonely-shop-quantity-input')
    .on('change.zonelyQuantityInput input.zonelyQuantityInput', '.zonely-shop-quantity-input', function(event) {
        event.stopPropagation();
        setQuantity($(this).closest('.zonely-shop-quantity'), $(this).val());
    });

    $(function() {
        $('.zonely-shop-quantity').each(function() {
            const $control = $(this);
            setQuantity($control, $control.find('.zonely-shop-quantity-input').val() || 1);
        });
    });

    if (!window.__zonelyProductCanonicalCapture) {
        window.__zonelyProductCanonicalCapture = true;
        window.addEventListener('click', function(event) {
            const trigger = event.target && event.target.closest
            ? event.target.closest(PRODUCT_TRIGGER_SELECTOR)
            : null;
            if (!trigger || !trigger.matches('a[href]')) return;
            if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey || event.button > 0) return;

            event.preventDefault();
            event.stopImmediatePropagation();

            const $trigger = $(trigger);
            if (isOutOfStock($trigger)) {
                showWarning(I18N.out_of_stock_short);
                return;
            }
            const view = inferView($trigger);
            loadProductPage(view, drawerRequestData($trigger, view), $trigger, false);
        }, true);
    }

    $(document)
    .off('click.zonelyUnifiedDrawer', PRODUCT_TRIGGER_SELECTOR)
    .on('click.zonelyUnifiedDrawer', PRODUCT_TRIGGER_SELECTOR, function(event) {
        if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey || event.button > 0) return;
        event.preventDefault();
        event.stopImmediatePropagation();

        const $trigger = $(this);
        if (isOutOfStock($trigger)) {
            showWarning(I18N.out_of_stock_short);
            return;
        }

        const view = inferView($trigger);
        loadProductPage(view, drawerRequestData($trigger, view), $trigger, false);
    });

    $(document)
    .off('click.zonelyProductPageBack', '[data-zonely-product-back]')
    .on('click.zonelyProductPageBack', '[data-zonely-product-back]', function(event) {
        event.preventDefault();
        navigateProductBack(this);
    });

    $(document)
    .off('click.zonelyUnifiedClose', '.zonely-shop-close-button')
    .on('click.zonelyUnifiedClose', '.zonely-shop-close-button', function(event) {
        event.preventDefault();
        closeProductDialog();
    });

    $(document)
    .off('click.zonelyUnifiedCouponApply', '.zonely-shop-coupon-apply')
    .on('click.zonelyUnifiedCouponApply', '.zonely-shop-coupon-apply', function(event) {
        event.preventDefault();
        event.stopImmediatePropagation();

        const $button = $(this);
        const $modal = $button.closest('.zonely-shop-modal');
        const $input = $modal.find('.zonely-shop-coupon-input');
        const couponName = String($input.val() || '').trim();

        if (!couponName) {
            $input.css('border-color', 'red').trigger('focus');
            couponMessage($modal, 'text-warning', I18N.coupon_not_found);
            showWarning(I18N.coupon_not_found);
            return;
        }

        const initial = $modal.data('zonely-initial-price') || {};
        const baseAmount = Number(initial.amount || $modal.attr('data-base-amount') || 0);
        const payload = {
            couponName: couponName,
            productid: $modal.attr('data-product-id') || ''
        };
        const order = String($modal.attr('data-order') || '');
        if (order !== '') {
            payload.orderid = order;
        }

        $button.prop('disabled', true).attr('aria-busy', 'true');
        $.ajax({
            type: 'POST',
            url: $modal.attr('data-coupon-url') || '/Files/Src/MVC/Http/Endpoints/coupon.php',
            data: payload,
            dataType: 'text'
        }).done(function(result) {
            const coupon = parseCouponResult(
            result,
            String($modal.attr('data-coupon-mode') || 'direct'),
            baseAmount
            );

            if (!coupon.ok) {
                $input.css('border-color', 'red');
                couponMessage($modal, 'text-danger', coupon.message || I18N.coupon_failed);
                showError(coupon.message || I18N.coupon_failed);
                return;
            }

            $modal.data('zonely-coupon-unit-amount', Number(coupon.amount));
            refreshModalPricing($modal);
            $input.prop('readonly', true).css('border-color', '');
            $modal.find('.zonely-shop-coupon-apply').hide();
            $modal.find('.zonely-shop-coupon-remove').addClass('is-visible').show();
            $modal.data('zonely-coupon-applied', true);
            couponMessage($modal, 'text-success', I18N.coupon_success);
            showSuccess(I18N.coupon_success);
        }).fail(function() {
            couponMessage($modal, 'text-danger', I18N.coupon_failed);
            showError(I18N.coupon_failed);
        }).always(function() {
            $button.prop('disabled', false).removeAttr('aria-busy');
        });
    });

    $(document)
    .off('click.zonelyUnifiedCouponRemove', '.zonely-shop-coupon-remove')
    .on('click.zonelyUnifiedCouponRemove', '.zonely-shop-coupon-remove', function(event) {
        event.preventDefault();
        event.stopImmediatePropagation();
        resetCouponView($(this).closest('.zonely-shop-modal'));
    });

    $(document)
    .off('click.zonelyUnifiedBuy', '.zonely-shop-buy-button')
    .on('click.zonelyUnifiedBuy', '.zonely-shop-buy-button', function(event) {
        event.preventDefault();
        event.stopImmediatePropagation();

        const $button = $(this);
        const $modal = $button.closest('.zonely-shop-modal');
        if (isOutOfStock($button) || String($modal.attr('data-out-of-stock') || '') === '1') {
            showError(I18N.stock_empty);
            return;
        }

        if (
        String($modal.attr('data-direct-purchase-status') || '0') === '1' &&
        String($modal.attr('data-payment') || 'credit') === 'credit'
        ) {
            openDirectCheckout($modal);
            return;
        }

        const buyUrl = String($modal.attr('data-buy-url') || '');
        if (!buyUrl) {
            showError(I18N.generic_error);
            return;
        }

        $button.prop('disabled', true).attr('aria-busy', 'true');
        $.ajax({
            type: 'POST',
            url: buyUrl,
            data: purchasePayload($modal),
            dataType: 'text'
        }).done(function(result) {
            handlePurchaseResponse(parseServerResponse(result), $modal);
        }).fail(function(xhr) {
            const response = parseServerResponse(xhr && xhr.responseText ? xhr.responseText : '');
            showError(response.message || I18N.request_error);
        }).always(function() {
            if (String($modal.attr('data-out-of-stock') || '') !== '1') {
                $button.prop('disabled', false);
            }
            $button.removeAttr('aria-busy');
        });
    });

    $(document)
    .off('click.zonelyUnifiedCart', '.zonely-shop-cart-button')
    .on('click.zonelyUnifiedCart', '.zonely-shop-cart-button', function(event) {
        event.preventDefault();
        event.stopImmediatePropagation();

        const $button = $(this);
        const $modal = $button.closest('.zonely-shop-modal');
        if (isOutOfStock($button) || String($modal.attr('data-out-of-stock') || '') === '1') {
            showError(I18N.stock_empty);
            return;
        }

        const cartUrl = buildCartUrl(
        $modal,
        String($button.attr('data-buynow') || '') === 'true'
        );
        if (!cartUrl) {
            showError(I18N.cart_failed);
            return;
        }

        prepareCartFeedbackAudio();
        $button.prop('disabled', true).attr('aria-busy', 'true');
        $.ajax({
            type: 'GET',
            url: cartUrl,
            cache: false,
            dataType: 'text'
        }).done(function(result) {
            handleCartResponse(parseServerResponse(result), $modal, true, $button.attr('data-buynow') === 'true');
        }).fail(function() {
            showError(I18N.request_error);
        }).always(function() {
            if (String($modal.attr('data-out-of-stock') || '') !== '1') {
                $button.prop('disabled', false);
            }
            $button.removeAttr('aria-busy');
        });
    });

    $(document)
    .off('click.zonelyUnifiedCartOpen', '.cartCreate')
    .on('click.zonelyUnifiedCartOpen', '.cartCreate', function(event) {
        event.preventDefault();
        loadCartDrawer();
    });



    $(function() {
        if (typeof window.initZonelyFilter === 'function') {
            window.initZonelyFilter();
        }
    });
    let productUrlKey = '';

    function parseProductRoute(value) {
        let url;
        try {
            url = value instanceof URL ? value : new URL(String(value || ''), location.href);
        } catch (error) {
            return null;
        }

        const parts = url.pathname.split('/').filter(Boolean);
        const shopIndex = parts.findIndex(function(part) { return part.toLowerCase() === 'shop'; });
        if (shopIndex < 0) return null;

        let cursor = shopIndex + 1;
        let gold = false;
        if (String(parts[cursor] || '').toLowerCase() === 'gold') {
            gold = true;
            cursor += 1;
        }

        let compare = false;
        if (parts.length === cursor + 4 && String(parts[cursor + 3] || '').toLowerCase() === 'compare') {
            compare = true;
        } else if (parts.length !== cursor + 3) {
            return null;
        }
        if (url.searchParams && url.searchParams.get('compare') === '1') {
            compare = true;
        }

        const category = String(parts[cursor] || '');
        const id = String(parts[cursor + 1] || '');
        const slug = String(parts[cursor + 2] || '');
        if (!category || !slug || !/^[1-9]\d*$/.test(id)) return null;

        return {
            id: id,
            category: category,
            slug: slug,
            gold: gold,
            compare: compare,
            view: gold ? 'gold-product' : 'product',
            shopIndex: shopIndex,
            parts: parts
        };
    }

    function productBaseUrl() {
        const url = new URL(location.href);
        ['product', 'product_view', 'product_order', 'compare'].forEach(function(key) {
            url.searchParams.delete(key);
        });

        const route = parseProductRoute(url);
        if (route) {
            url.pathname = '/' + route.parts.slice(0, route.shopIndex + 1).join('/');
            url.search = '';
            url.hash = '';
        }
        return url;
    }

    function productScope($trigger) {
        if (!$trigger || !$trigger.jquery || !$trigger.length) return $();
        const $scope = $trigger.closest('.zl-shop-product,.zl-shop-product-column,.zl-digital-product,.zl-digital-card,.product-container,.card,tr');
        return $scope.length ? $scope : $trigger.parent();
    }

    function canonicalProductUrl($trigger, data) {
        const id = String(data && data.id != null ? data.id : '');
        if (!/^[1-9]\d*$/.test(id)) return null;
        const preferGold = String(data && data.view || '').indexOf('gold') !== -1;
        const candidates = [];

        function add(raw, priority) {
            if (!raw || raw === '#') return;
            try {
                const candidate = new URL(String(raw), location.href);
                if (candidate.origin !== location.origin) return;
                const route = parseProductRoute(candidate);
                if (!route || route.id !== id) return;
                candidate.pathname = candidate.pathname.replace(/\/compare\/?$/i, '');
                candidate.searchParams.delete('compare');
                candidates.push({
                    url: candidate,
                    score: Number(priority || 0) + (route.gold === preferGold ? 5 : 0)
                });
            } catch (error) {}
        }

        if ($trigger && $trigger.jquery && $trigger.length) {
            add($trigger.attr('data-product-url'), 30);
            add($trigger.attr('href'), 25);
            productScope($trigger).find('a[href]').each(function() {
                add(this.getAttribute('href'), 20);
            });
        }

        add(location.href, 15);
        if (!candidates.length) {
            $('a[href*="/shop/"]').each(function() {
                add(this.getAttribute('href'), 5);
            });
        }

        if (!candidates.length && $trigger && $trigger.jquery && $trigger.length) {
            const currentParts = location.pathname.split('/').filter(Boolean);
            const shopIndex = currentParts.findIndex(function(part) { return part.toLowerCase() === 'shop'; });
            const category = shopIndex >= 0 ? String(currentParts[currentParts.length - 1] || '') : '';
            const $scope = productScope($trigger);
            const title = String(
            $scope.find('.zl-shop-card-title').first().text() || $trigger.text() || ('urun-' + id)
            ).trim();
            const slug = title
            .toLocaleLowerCase('tr-TR')
            .replace(/[ğĞ]/g, 'g')
            .replace(/[üÜ]/g, 'u')
            .replace(/[şŞ]/g, 's')
            .replace(/[ıİ]/g, 'i')
            .replace(/[öÖ]/g, 'o')
            .replace(/[çÇ]/g, 'c')
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .replace(/[^a-z0-9]+/g, '-')
            .replace(/^-+|-+$/g, '') || ('urun-' + id);

            if (category && category.toLowerCase() !== 'shop' && category.toLowerCase() !== 'filters') {
                const fallback = new URL(location.origin);
                fallback.pathname = '/shop/' + encodeURIComponent(category) + '/' + encodeURIComponent(id) + '/' + encodeURIComponent(slug);
                candidates.push({ url: fallback, score: 1 });
            }
        }
        if (!candidates.length) return null;
        candidates.sort(function(a, b) { return b.score - a.score; });
        const best = candidates[0].url;
        best.pathname = best.pathname.replace(/\/compare\/?$/i, '');
        best.searchParams.delete('compare');

        if (!preferGold && $trigger && $trigger.jquery && $trigger.length) {
            const $scope = productScope($trigger);
            const title = String(
            ($trigger.hasClass('zl-shop-card-title') ? $trigger.text() : '')
            || $scope.find('.zl-shop-card-title').first().text()
            || $scope.find('.zonely-shop-variant-title').first().text()
            || ('urun-' + id)
            ).trim();
            const seoSlug = title
            .toLocaleLowerCase('tr-TR')
            .replace(/\u0131/g, 'i')
            .replace(/\u011f/g, 'g')
            .replace(/\u015f/g, 's')
            .replace(/\u00fc/g, 'u')
            .replace(/\u00f6/g, 'o')
            .replace(/\u00e7/g, 'c')
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .replace(/[^a-z0-9]+/g, '-')
            .replace(/^-+|-+$/g, '') || ('urun-' + id);

            if (parseProductRoute(best)) {
                best.pathname = best.pathname.replace(/\/[^/]+\/?$/, '/' + encodeURIComponent(seoSlug));
            }
        }
        return best;
    }

    function productUrl(data, $trigger) {
        const canonical = canonicalProductUrl($trigger, data);
        if (canonical) {
            if (data && data.compare) {
                const compareUrl = new URL(canonical.href);
                compareUrl.pathname = compareUrl.pathname.replace(/\/+$/, '') + '/compare';
                return compareUrl;
            }
            return canonical;
        }

        const url = productBaseUrl();
        url.searchParams.set('product', String(data.id));
        url.searchParams.set('product_view', String(data.view));
        if (data.order !== undefined && /^\d+$/.test(String(data.order))) {
            url.searchParams.set('product_order', data.order);
        }
        if (data && data.compare) {
            url.searchParams.set('compare', '1');
        }
        return url;
    }

    function clearProductUrl() {
        productUrlKey = '';
        const url = productBaseUrl();
        const path = url.pathname + url.search + url.hash;
        if ((location.pathname + location.search + location.hash) !== path) {
            history.replaceState(Object.assign({}, history.state, { path: path }), '', path);
        }
    }

    function routeProductOrder(route) {
        if (!route || !route.slug) return '';
        let routeSlug = '';
        try {
            routeSlug = decodeURIComponent(String(route.slug || '')).toLocaleLowerCase('tr-TR');
        } catch (error) {
            routeSlug = String(route.slug || '').toLocaleLowerCase('tr-TR');
        }

        function slugify(value) {
            return String(value || '')
            .trim()
            .toLocaleLowerCase('tr-TR')
            .replace(/\u0131/g, 'i')
            .replace(/\u011f/g, 'g')
            .replace(/\u015f/g, 's')
            .replace(/\u00fc/g, 'u')
            .replace(/\u00f6/g, 'o')
            .replace(/\u00e7/g, 'c')
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .replace(/[^a-z0-9]+/g, '-')
            .replace(/^-+|-+$/g, '');
        }

        let matchedOrder = '';
        $('.product-container.zonely-shop-variant-card, .zonely-shop-unified-variant-card').each(function() {
            const $card = $(this);
            const cardId = String(
                $card.find('.inputProduct').first().val()
                || $card.find('[data-id]').first().attr('data-id')
                || ''
            );
            if (cardId && cardId !== String(route.id)) return;

            const title = String($card.find('.zonely-shop-variant-title').first().text() || '').trim();
            if (!title || slugify(title) !== routeSlug) return;

            const order = String(
                $card.find('.inputProductOrder').first().val()
                ?? $card.attr('data-order')
                ?? $card.find('[data-order]').first().attr('data-order')
                ?? ''
            ).trim();
            if (/^\d+$/.test(order)) {
                matchedOrder = order;
                return false;
            }
        });
        return matchedOrder;
    }

    function preferredProductRouteSource($candidates, route) {
        if (!$candidates || !$candidates.jquery || !$candidates.length) return $();

        const preferGold = !!(route && route.gold);
        const genericView = preferGold ? 'gold-product' : 'product';
        let $generic = $();
        let $preferred = $();

        $candidates.each(function() {
            const $candidate = $(this);
            const candidateView = String(inferView($candidate) || '').trim();
            if (!candidateView) return;

            const candidateGold = candidateView.indexOf('gold') !== -1;
            if (candidateGold !== preferGold) return;

            if (candidateView !== genericView) {
                $preferred = $candidate;
                return false;
            }
            if (!$generic.length) $generic = $candidate;
        });

        if ($preferred.length) return $preferred;
        if ($generic.length) return $generic;
        return $candidates.first();
    }

    function dataFromCurrentProductRoute(route) {
        if (!route.gold) {
            const $meta = $('[data-zonely-product-route-meta]').filter(function() {
                return String($(this).attr('data-id') || '') === String(route.id);
            }).first();
            const metaView = String($meta.attr('data-view') || '').trim();
            if ($meta.length && Object.prototype.hasOwnProperty.call(DRAWER_ENDPOINTS, metaView)) {
                const routeOrder = routeProductOrder(route);
                const routeData = { id: route.id, view: metaView, quantity: 1, compare: !!route.compare };
                if (routeOrder !== '') routeData.order = routeOrder;
                return {
                    data: routeData,
                    view: metaView,
                    trigger: $()
                };
            }
        }
        const $sources = $(PRODUCT_TRIGGER_SELECTOR).filter(function() {
            return String($(this).attr('data-id') || $(this).data('id') || '') === String(route.id);
        });
        const $source = preferredProductRouteSource($sources, route);
        if ($source.length) {
            const view = inferView($source);
            const reqData = drawerRequestData($source, view);
            if (route.compare) reqData.compare = true;
            return { data: reqData, view: view, trigger: $source };
        }
        return {
            data: { id: route.id, view: route.view, quantity: 1, compare: !!route.compare },
            view: route.view,
            trigger: $()
        };
    }

    function syncProductUrl() {
        const url = new URL(location.href);
        const route = parseProductRoute(url);
        if (route?.gold) {
            const link = document.querySelector('[data-gold-product-link]');
            if (link) link.href = '/' + route.parts.filter((part, index) => index !== route.shopIndex + 1).join('/');
            document.documentElement.removeAttribute('data-zonely-product-pending');
            return;
        }
        const queryId = url.searchParams.get('product');
        if (!queryId && !route) {
            productUrlKey = '';
            activeProductDialog = null;
            if (activeDrawerRequest && activeDrawerRequest.readyState !== 4) activeDrawerRequest.abort();
            return;
        }

        let data;
        let view;
        let $source = $();
        if (queryId) {
            view = url.searchParams.get('product_view') || 'product';
            if (!/^[1-9]\d*$/.test(queryId) || !Object.prototype.hasOwnProperty.call(DRAWER_ENDPOINTS, view)) return;
            data = { id: queryId, view: view, quantity: 1 };
            if (url.searchParams.get('compare') === '1') data.compare = true;
            const order = url.searchParams.get('product_order');
            if (order !== null && /^\d+$/.test(order)) data.order = order;
        } else {
            const resolved = dataFromCurrentProductRoute(route);
            data = resolved.data;
            view = resolved.view;
            $source = resolved.trigger;
            if (!Object.prototype.hasOwnProperty.call(DRAWER_ENDPOINTS, view)) return;
        }

        const key = JSON.stringify({
            id: String(data.id),
            view: String(data.view),
            order: data.order == null ? '' : String(data.order),
            compare: data.compare ? '1' : '',
            path: route ? url.pathname : ''
        });
        if (productUrlKey === key && document.querySelector('[data-zonely-product-page]')) return;
        productUrlKey = key;
        loadProductPage(view, data, $source, true);
    }

    function promoteCanonicalProductLinks() {
        $('a[href]').each(function() {
            let url;
            try {
                url = new URL(this.getAttribute('href'), location.href);
            } catch (error) {
                return;
            }
            if (url.origin !== location.origin) return;
            const route = parseProductRoute(url);
            if (!route || route.gold || this.hasAttribute('data-gold-product-link')) return;

            const $link = $(this);
            const $scope = productScope($link);
            const $relatedCandidates = $scope.find(PRODUCT_TRIGGER_SELECTOR).filter(function() {
                return String($(this).attr('data-id') || $(this).data('id') || '') === route.id;
            });
            const $related = preferredProductRouteSource($relatedCandidates, route);
            const view = $related.length ? inferView($related) : route.view;

            $link.addClass('zonely-product-view')
            .attr('data-id', route.id)
            .attr('data-view', view)
            .attr('data-product-url', url.pathname + url.search + url.hash)
            ;
            if (route.compare) {
                $link.attr('data-compare', '1');
            }

            const order = $related.attr('data-order');
            if (order !== undefined && order !== null && String(order) !== '') {
                $link.attr('data-order', order);
            }
        });
    }

    function linkProductTriggers() {
        const current = new URL(location.href);
        if (!current.searchParams.has('product') && !parseProductRoute(current)) ensureProductHistoryBase();
        promoteCanonicalProductLinks();

        $(PRODUCT_TRIGGER_SELECTOR).each(function() {
            const trigger = $(this);
            const view = inferView(trigger);
            const data = drawerRequestData(trigger, view);
            if (!/^[1-9]\d*$/.test(String(data.id)) || !Object.prototype.hasOwnProperty.call(DRAWER_ENDPOINTS, view)) return;
            const isCompare = trigger.attr('data-compare') === '1' || String(trigger.attr('href') || '').indexOf('/compare') !== -1;
            if (isCompare) data.compare = true;
            const canonical = canonicalProductUrl(trigger, data);
            if (canonical) {
                const targetUrl = isCompare ? productUrl(data, trigger) : canonical;
                const cleanPath = targetUrl.pathname + targetUrl.search + targetUrl.hash;
                trigger.attr('data-product-url', cleanPath);
                if (trigger.is('a')) trigger.attr('href', cleanPath);
            } else if (trigger.is('a')) {
                trigger.attr('href', productUrl(data, trigger).href);
            }
        });
        syncProductUrl();
    }
    $(linkProductTriggers);
    $(document).off('spa:loaded.zonelyProductUrl').on('spa:loaded.zonelyProductUrl', linkProductTriggers);

})(jQuery);
