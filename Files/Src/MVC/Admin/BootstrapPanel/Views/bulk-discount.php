<?php
    require_once __ROOT__ . '/Files/Middlewares/csrf/csrf.php';
    $discountCsrf = new \CSRF('csrf-sessions', 'csrf-token');
    $discountExpiry = (string)($settings['globaldiscountsexpiry_at'] ?? '');
    $permanentDiscount = $discountExpiry === '' || str_starts_with($discountExpiry, '1000-01-01');
    $discountActive = (float)($settings['globaldiscounts'] ?? 0) > 0 && ($permanentDiscount || strtotime($discountExpiry) > time());
    $productSelection = (string)($settings['globaldiscountsProducts'] ?? '0');
    $demoDiscount = !empty($GLOBALS['__ZONELY_LOCAL_PREVIEW__']);
?>
<section class="card za-dashboard-discount" data-discount-page>
    <header class="card-header za-card-head">
        <h2><span class="za-glyph"><?= $icon('tag') ?></span><?= $e(_('Toplu indirim')) ?></h2>
        <a class="btn za-button-neutral" href="<?= $e('/admin/shop?panel=bootstrap' . ($currentPreview ? '&current=1' : '')) ?>" data-panel-link><?= $e(_('Ürünlere Dön')) ?></a>
    </header>
    <form class="card-body za-discount-form" data-discount-form method="post"
        action="<?= $e(getControllers('Products', 'ProductDiscountsAddController')) ?>"
        data-products-url="<?= $e(mvc_endpoint_url('products')) ?>">
        <?= $discountCsrf->input('discount') ?>
        <?php if ($demoDiscount): ?><input type="hidden" name="bootstrapDashboard" value="1"><?php endif; ?>
        <label class="form-label"><?= $e(_('İndirim durumu')) ?>
            <select class="form-select" name="globaldiscountsStatus"><option value="0"><?= $e(_('Pasif')) ?></option><option value="1" <?= $discountActive ? 'selected' : '' ?>><?= $e(_('Aktif')) ?></option></select>
        </label>
        <label class="form-label" data-discount-rate><?= $e(_('İndirim oranı (%)')) ?>
            <input class="form-control" type="number" name="globaldiscounts" min="0" max="100" step="1" value="<?= $e($settings['globaldiscounts'] ?? 0) ?>">
        </label>
        <label class="form-label"><?= $e(_('İndirim süresi')) ?>
            <select class="form-select" name="globaldiscountsDurationStatus"><option value="0"><?= $e(_('Süresiz')) ?></option><option value="1" <?= !$permanentDiscount ? 'selected' : '' ?>><?= $e(_('Bitiş tarihi belirle')) ?></option></select>
        </label>
        <div data-discount-date hidden>
            <label class="form-label" for="za-discount-expiry"><?= $e(_('Bitiş tarihi')) ?></label>
            <div class="za-discount-field">
                <input class="form-control" id="za-discount-expiry" type="text" name="globaldiscountsDuration"
                    placeholder="<?= $e(_('Tarih ve saat seçin')) ?>" autocomplete="off"
                    value="<?= $e($permanentDiscount ? '' : str_replace('T', ' ', $discountExpiry)) ?>">
                <button class="btn za-icon-button" data-discount-calendar type="button" aria-label="<?= $e(_('Takvimi aç')) ?>"><?= $icon('calendar') ?></button>
            </div>
        </div>
        <label class="form-label"><?= $e(_('Ürünler')) ?>
            <select class="form-select" name="globaldiscountsProductStatus"><option value="0"><?= $e(_('Tüm ürünler')) ?></option><option value="1" <?= $productSelection !== '0' && $productSelection !== '' ? 'selected' : '' ?>><?= $e(_('Seçili ürünler')) ?></option></select>
        </label>
        <div data-discount-products hidden>
            <div class="za-discount-field za-discount-search" data-zonely-search-native="true">
                <?= $icon('search') ?>
                <input class="form-control" type="search" data-discount-search aria-label="<?= $e(_('Ürün ara')) ?>" placeholder="<?= $e(_('Ürün ara')) ?>">
            </div>
            <div class="za-discount-tree" data-discount-tree></div>
        </div>
        <input type="hidden" name="globaldiscountsProducts" value="<?= $e($productSelection) ?>">
        <p class="za-status" data-discount-status role="status"></p>
        <button class="btn btn-primary" type="submit"><?= $e(_('Kaydet')) ?></button>
    </form>
</section>
