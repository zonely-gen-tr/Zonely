<?php
$label = static fn (string $key): string => mvc_theme_text($key);
$addons = json_decode((string)($settings['addons'] ?? ''), true);
$columns = [
    'account' => $label('account'),
    'product' => $label('product'),
    'total' => $label('total_alternate'),
    'method' => $label('payment_method'),
    'status' => $label('status'),
];
if (!empty($addons['smmPanel'])) $columns['delivery'] = $label('admin_main_orders_message_tertiary');
$columns += [
    'renewal' => $label('users_view_users_view_users_view_users_view_users_view_users_view_message'),
    'date' => $label('date'),
    'actions' => $label('actions'),
];
?>
<section class="card za-orders" data-orders-list
    data-list-url="<?= $e(getControllers('AdminOrders', 'LicensesListController')) ?>"
    data-loading="<?= $e(\mvc_translate('Siparişler yükleniyor…')) ?>"
    data-empty="<?= $e(\mvc_translate('Sipariş bulunamadı.')) ?>"
    data-records="<?= $e(\mvc_translate('kayıt')) ?>"
    data-provider="<?= $e(\mvc_translate('Sağlayıcı')) ?>"
    data-manual-waiting="<?= $e(\mvc_translate('İşlem Bekliyor')) ?>"
    data-manual-done="<?= $e(\mvc_translate('Tamamlandı')) ?>"
    data-manual-canceled="<?= $e(\mvc_translate('İptal Edildi')) ?>"
    data-variant="<?= $e(\mvc_translate('Varyant')) ?>"
    data-extra="<?= $e(\mvc_translate('Ek Hizmet')) ?>"
    data-view="<?= $e($label('view')) ?>"
    data-action-labels="<?= $e(json_encode(array_map(static fn ($action) => \mvc_translate($action[2]), \Zonely\MVC\Admin\BootstrapPanel\OrderActions::ACTIONS) + [
        'resume' => \mvc_translate('Askıyı Kaldır'), 'menu' => \mvc_translate('Sipariş işlemleri'), 'select' => \mvc_translate('Siparişi seç'), 'sort' => \mvc_translate('Siparişi sırala'),
    ], JSON_UNESCAPED_UNICODE)) ?>">
    <header class="card-header za-card-head">
        <h2><?= $e($label('latest_order_records')) ?></h2>
        <div class="d-flex flex-wrap gap-2">
            <a class="btn za-button-neutral" href="<?= $e($back . '&islem=ekle') ?>" data-orders-create data-panel-link data-order-detail-link><?= $e(\mvc_translate('Sipariş Oluştur')) ?></a>
            <label class="za-orders-select-all"><input type="checkbox" class="form-check-input" data-orders-select-all> <?= $e(\mvc_translate('Bu sayfayı seç')) ?></label>
            <a class="btn btn-outline-danger" data-orders-delete data-panel-link data-order-detail-link hidden><?= $e(\mvc_translate('Seçilenleri Sil')) ?> <span data-orders-selection></span></a>
            <a class="btn za-button-neutral" data-orders-reorder data-panel-link data-order-detail-link hidden><?= $e(\mvc_translate('Sıralamayı Kaydet')) ?></a>
        </div>
        <label class="za-products-search">
            <span class="visually-hidden"><?= $e($label('search')) ?></span>
            <input type="search" class="form-control" data-orders-search placeholder="<?= $e($label('search')) ?>">
        </label>
    </header>
    <div class="za-products-feedback">
        <p class="za-status" role="status" data-orders-feedback></p>
        <button type="button" class="btn btn-sm za-button-neutral" data-orders-retry hidden><?= $e(\mvc_translate('Yenile')) ?></button>
    </div>
    <div class="table-responsive za-orders-table-wrap">
        <table class="table za-orders-table mb-0" aria-label="<?= $e($label('latest_order_records')) ?>">
            <thead><tr>
                <th scope="col" data-order-column="select"><span class="visually-hidden"><?= $e(\mvc_translate('Seçim')) ?></span></th>
                <th scope="col" data-order-column="avatar"><span class="visually-hidden"><?= $e($label('avatar')) ?></span></th>
                <?php foreach ($columns as $key => $title): ?>
                    <th scope="col" data-order-column="<?= $e($key) ?>"><?= $e($title) ?></th>
                <?php endforeach; ?>
            </tr></thead>
            <tbody data-orders-rows></tbody>
        </table>
    </div>
    <footer class="za-orders-footer">
        <details class="za-orders-columns">
            <summary class="btn btn-sm za-button-neutral" aria-label="<?= $e(\mvc_translate('Sütunlar')) ?>"><?= $icon('layout') ?></summary>
            <div class="za-orders-column-list">
                <?php foreach ($columns as $key => $title): ?>
                    <?php if (in_array($key, ['account', 'product', 'actions'], true)) continue; ?>
                    <label><input class="form-check-input" type="checkbox" value="<?= $e($key) ?>" checked> <?= $e($title) ?></label>
                <?php endforeach; ?>
            </div>
        </details>
        <label class="za-orders-size"><span><?= $e(\mvc_translate('Sayfada')) ?></span>
            <select class="form-select form-select-sm" data-orders-size>
                <?php foreach ([10, 25, 50, 100] as $size): ?>
                    <option value="<?= $size ?>"><?= $size ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <span class="za-muted" data-orders-count aria-live="polite"></span>
        <nav class="za-orders-pagination" aria-label="<?= $e(\mvc_translate('Sipariş sayfaları')) ?>">
            <button class="btn btn-sm za-button-neutral" type="button" data-orders-prev aria-label="<?= $e(\mvc_translate('Önceki sayfa')) ?>" disabled>‹</button>
            <span data-orders-page>1</span>
            <button class="btn btn-sm za-button-neutral" type="button" data-orders-next aria-label="<?= $e(\mvc_translate('Sonraki sayfa')) ?>" disabled>›</button>
        </nav>
    </footer>
</section>
