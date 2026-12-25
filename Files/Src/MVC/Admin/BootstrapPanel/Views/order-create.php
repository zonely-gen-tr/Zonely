<?php
require_once __ROOT__ . '/Files/Middlewares/csrf/csrf.php';
$orderCsrf = new \CSRF('csrf-sessions', 'csrf-token');
$currency = $settings['cashName'] ?? \mvc_translate('Kredi');
?>
<article class="card za-order-detail">
    <header class="card-header za-card-head">
        <h2><?= $e(!empty($userAction) ? \mvc_translate('Ürün Ver') : \mvc_translate('Sipariş Oluştur')) ?></h2>
        <a class="btn za-button-neutral" href="<?= $e($back) ?>" data-panel-link><?= $e(!empty($userAction) ? \mvc_translate('Kullanıcılara Dön') : \mvc_translate('Siparişlere Dön')) ?></a>
    </header>
    <form method="post" action="<?= $e(getControllers('Licenses', 'LicensesAddController')) ?>"
        data-order-operation="create" data-return-url="<?= $e($back) ?>" data-success="<?= $e(\mvc_translate('Sipariş oluşturuldu.')) ?>"
        data-order-create data-options-url="<?= $e(mvc_endpoint_url('admin_drawer_options_api')) ?>"
        data-user-search="<?= $e(mvc_endpoint_url('user_search')) ?>"
        data-price-url="<?= $e(getControllers('Licenses', 'LicensesLivePriceController')) ?>"
        data-price-fallback="<?= $e(\mvc_translate('Güncel fiyat alınamadı. Listedeki fiyatı kontrol edin.')) ?>">
        <?= $orderCsrf->input('insertLicenses') ?>
        <div class="za-order-detail-grid za-order-create-grid">
            <section class="za-order-detail-card">
                <div class="za-product-subheading">
                    <h3><?= $e(\mvc_translate('Ürünler')) ?></h3>
                    <button type="button" class="btn za-button-neutral btn-sm" data-order-add-item><?= $e(\mvc_translate('Ürün Ekle')) ?></button>
                </div>
                <div data-order-items></div>
                <button type="button" class="btn za-button-neutral btn-sm" data-order-options-retry hidden><?= $e(\mvc_translate('Ürünleri Yenile')) ?></button>
                <p class="za-status" data-order-prices role="status"></p>
            </section>
            <section class="za-order-detail-card za-order-create-summary">
                <label class="za-product-field"><span><?= $e(\mvc_translate('Kullanıcı')) ?></span>
                    <select name="user" class="form-select" data-user-picker required>
                        <option value=""></option>
                        <?php if (!empty($orderRecipient)): ?>
                            <option value="<?= $e($orderRecipient['id']) ?>" selected><?= $e($orderRecipient['username']) ?></option>
                        <?php endif; ?>
                    </select>
                </label>
                <label class="za-product-field"><span><?= $e(\mvc_translate('Durum')) ?></span>
                    <select name="order_status" class="form-select">
                        <option value="success"><?= $e(\mvc_translate('Başarılı')) ?></option>
                        <option value="failed"><?= $e(\mvc_translate('Başarısız')) ?></option>
                    </select>
                </label>
                <label class="za-product-field"><span><?= $e(\mvc_translate('Toplam')) ?></span>
                    <div class="input-group">
                        <input name="order_total" class="form-control" type="number" min="0" step="0.01" value="0.00">
                        <span class="input-group-text"><?= $e($currency) ?></span>
                    </div>
                </label>
                <p class="za-status" data-order-operation-status role="status"></p>
                <button type="submit" class="btn btn-primary" disabled><?= $e(!empty($userAction) ? \mvc_translate('Ürün Ver') : \mvc_translate('Oluştur')) ?></button>
            </section>
        </div>
        <template data-order-item-template>
            <div class="za-order-item" data-order-item>
                <label class="za-product-field"><span><?= $e(\mvc_translate('Ürün')) ?></span>
                    <select class="form-select" data-order-item-product required><option value=""><?= $e(\mvc_translate('Ürün seçin')) ?></option></select>
                </label>
                <label class="za-product-field"><span><?= $e(\mvc_translate('Adet')) ?></span>
                    <input class="form-control" type="number" min="1" step="1" value="1" data-order-item-quantity required>
                </label>
                <label class="za-product-field"><span><?= $e(\mvc_translate('Birim Fiyatı')) ?></span>
                    <input class="form-control" type="number" min="0" step="0.01" value="0.00" data-order-unit-price required>
                </label>
                <div class="za-product-field"><span><?= $e(\mvc_translate('Toplam')) ?></span>
                    <span><output data-order-line-total>0.00</output> <?= $e($currency) ?></span>
                </div>
                <button type="button" class="btn za-button-neutral btn-sm" data-order-remove-item><?= $e(\mvc_translate('Kaldır')) ?></button>
            </div>
        </template>
    </form>
</article>
