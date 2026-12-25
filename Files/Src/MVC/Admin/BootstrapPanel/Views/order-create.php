<?php
require_once __ROOT__ . '/Files/Middlewares/csrf/csrf.php';
$orderCsrf = new \CSRF('csrf-sessions', 'csrf-token');
$currency = $settings['cashName'] ?? _('Kredi');
?>
<article class="card za-order-detail">
    <header class="card-header za-card-head">
        <h2><?= $e(!empty($userAction) ? _('Ürün Ver') : _('Sipariş Oluştur')) ?></h2>
        <a class="btn za-button-neutral" href="<?= $e($back) ?>" data-panel-link><?= $e(!empty($userAction) ? _('Kullanıcılara Dön') : _('Siparişlere Dön')) ?></a>
    </header>
    <form method="post" action="<?= $e(getControllers('Licenses', 'LicensesAddController')) ?>"
        data-order-operation="create" data-return-url="<?= $e($back) ?>" data-success="<?= $e(_('Sipariş oluşturuldu.')) ?>"
        data-order-create data-options-url="<?= $e(mvc_endpoint_url('admin_drawer_options_api')) ?>"
        data-user-search="<?= $e(mvc_endpoint_url('user_search')) ?>"
        data-price-url="<?= $e(getControllers('Licenses', 'LicensesLivePriceController')) ?>"
        data-price-fallback="<?= $e(_('Güncel fiyat alınamadı. Listedeki fiyatı kontrol edin.')) ?>">
        <?= $orderCsrf->input('insertLicenses') ?>
        <div class="za-order-detail-grid za-order-create-grid">
            <section class="za-order-detail-card">
                <div class="za-product-subheading">
                    <h3><?= $e(_('Ürünler')) ?></h3>
                    <button type="button" class="btn za-button-neutral btn-sm" data-order-add-item><?= $e(_('Ürün Ekle')) ?></button>
                </div>
                <div data-order-items></div>
                <button type="button" class="btn za-button-neutral btn-sm" data-order-options-retry hidden><?= $e(_('Ürünleri Yenile')) ?></button>
                <p class="za-status" data-order-prices role="status"></p>
            </section>
            <section class="za-order-detail-card za-order-create-summary">
                <label class="za-product-field"><span><?= $e(_('Kullanıcı')) ?></span>
                    <select name="user" class="form-select" data-user-picker required>
                        <option value=""></option>
                        <?php if (!empty($orderRecipient)): ?>
                            <option value="<?= $e($orderRecipient['id']) ?>" selected><?= $e($orderRecipient['username']) ?></option>
                        <?php endif; ?>
                    </select>
                </label>
                <label class="za-product-field"><span><?= $e(_('Durum')) ?></span>
                    <select name="order_status" class="form-select">
                        <option value="success"><?= $e(_('Başarılı')) ?></option>
                        <option value="failed"><?= $e(_('Başarısız')) ?></option>
                    </select>
                </label>
                <label class="za-product-field"><span><?= $e(_('Toplam')) ?></span>
                    <div class="input-group">
                        <input name="order_total" class="form-control" type="number" min="0" step="0.01" value="0.00">
                        <span class="input-group-text"><?= $e($currency) ?></span>
                    </div>
                </label>
                <p class="za-status" data-order-operation-status role="status"></p>
                <button type="submit" class="btn btn-primary" disabled><?= $e(!empty($userAction) ? _('Ürün Ver') : _('Oluştur')) ?></button>
            </section>
        </div>
        <template data-order-item-template>
            <div class="za-order-item" data-order-item>
                <label class="za-product-field"><span><?= $e(_('Ürün')) ?></span>
                    <select class="form-select" data-order-item-product required><option value=""><?= $e(_('Ürün seçin')) ?></option></select>
                </label>
                <label class="za-product-field"><span><?= $e(_('Adet')) ?></span>
                    <input class="form-control" type="number" min="1" step="1" value="1" data-order-item-quantity required>
                </label>
                <label class="za-product-field"><span><?= $e(_('Birim Fiyatı')) ?></span>
                    <input class="form-control" type="number" min="0" step="0.01" value="0.00" data-order-unit-price required>
                </label>
                <div class="za-product-field"><span><?= $e(_('Toplam')) ?></span>
                    <span><output data-order-line-total>0.00</output> <?= $e($currency) ?></span>
                </div>
                <button type="button" class="btn za-button-neutral btn-sm" data-order-remove-item><?= $e(_('Kaldır')) ?></button>
            </div>
        </template>
    </form>
</article>
