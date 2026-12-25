<?php
require_once __ROOT__ . '/Files/Middlewares/csrf/csrf.php';
if (!function_exists("p2_load_ZonelyBilling")) { $__p2Unit = "@boot"; require dirname(__DIR__, 5)."/Controllers/ControllersAll.php"; } \p2_load_ZonelyBilling();
if (!function_exists("p2_load_ZonelyPriceDisplay")) { $__p2Unit = "@boot"; require dirname(__DIR__, 5)."/Controllers/ControllersAll.php"; } \p2_load_ZonelyPriceDisplay();

$csrf = new CSRF('csrf-sessions', 'csrf-token');
$text = static fn (string $key): string => mvc_theme_text($key);
$fields = [
    ['directPurchaseStatus', $text('admin_main_shopsettings_message'), 'switch'],
    ['guestDirectPurchaseStatus', \mvc_translate('Şifresiz giriş'), 'switch', 'directPurchaseStatus',
        \mvc_translate('Kullanıcı adıyla sepete ve doğrudan ödemeye devam edilir. Mağazanın etkin ve şifresiz ödemeyi destekleyen yöntemleri gösterilir. Bakiye ve sipariş geçmişi için hesap girişi gerekir.')],
    ['cashName', $text('credit_item_name'), 'text', null, null, $text('credit_other')],
    ['creditbonus', $text('bonus_credit'), 'switch'],
    ['creditbonusNumber', $text('bonus_credit_alternate') . ' (%)', 'number', 'creditbonus', null, $text('as_credit_enter')],
    ['minPay', $text('minimum_payment_amount'), 'number', null, null, $text('credit_upload_accept_delivered_minimum_payment_enter')],
    ['maxPay', $text('payment_amount_alternate'), 'number', null, null, $text('credit_upload_accept_delivered_payment_enter')],
    ['commissionStatus', $text('tax'), 'switch'],
    ['commission', $text('tax_alternate') . ' (%)', 'number', 'commissionStatus', null, $text('admin_main_shopsettings_payment')],
    ['cashbackStatus', $text('cashback'), 'switch'],
    ['cashback', $text('cashback_tertiary') . ' (%)', 'number', 'cashbackStatus', null, $text('credit_fallback')],
    ['popularProducts', $text('products_extended'), 'switch'],
    ['filters', $text('admin_main_shopsettings_product'), 'switch'],
    ['virgulluFiyat', $text('price_other'), 'switch'],
    ['hideCurrencySymbol', \mvc_translate('Para birimi sembolünü gizle'), 'switch'],
    ['billingInformationStatus', \mvc_translate('Fatura bilgilerini iste'), 'switch', null,
        \mvc_translate('Sipariş ve kredi ödemelerinde ad, soyad, telefon ve fatura adresi istenir. Üyeler bilgilerini profilden düzenleyebilir.')],
    ['shopMailSend', $text('purchase_email_send'), 'switch'],
    ['maxSiparis', $text('orders_user'), 'count', null, null, $text('total_user_enter')],
    ['maxKredi', $text('credit_user'), 'count', null, null, $text('total_user_enter')],
    ['maxKrediToplam', $text('max_credit_user'), 'count', null, null, $text('total_user_enter')],
];

$values = $settings;
$values['billingInformationStatus'] = (int)\ZonelyBilling::enabled($settings);
$values['creditbonusNumber'] = $values['creditbonus'] ?? 0;
$values['commissionStatus'] = $values['commission'] ?? 0;
$values['cashbackStatus'] = $values['cashback'] ?? 0;
$values['virgulluFiyat'] = zonelyPriceDisplayDecimals($settings) === 0;
$values['hideCurrencySymbol'] = zonelyHideCurrencySymbol($settings);
$hasLicense = (int)($settings['licenseStatus'] ?? 0) === 1;
if ($hasLicense) {
    array_push($fields,
        ['aidatStatus', $text('duration_other'), 'switch'],
        ['aidatSuresi', $text('admin_main_shopsettings_message_tertiary'), 'period', 'aidatStatus'],
        ['payAidat', $text('admin_main_shopsettings_message_additional'), 'count', 'aidatStatus', null,
            $text('credit_upload_accept_delivered_payment_enter_alternate')],
    );
}

$dependents = [];
$switchTips = [
    'guestDirectPurchaseStatus' => \mvc_translate('Bakiye ve sipariş geçmişi için hesap girişi gerekir.'),
    'billingInformationStatus' => \mvc_translate('Üyeler bilgilerini profilden düzenleyebilir.'),
];
foreach ($fields as $field) {
    if (isset($field[3])) $dependents[$field[3]][] = 'za-setting-row-' . $field[0];
}
?>
<form class="card za-settings" data-panel-save method="post" action="<?= $e(getControllers('Settings', 'ShopSettingsUpdateController')) ?>">
    <?= $csrf->input('updateShopSettings') ?>
    <?php if (!empty($GLOBALS['__ZONELY_LOCAL_PREVIEW__'])): ?><input type="hidden" name="bootstrapPreview" value="1"><?php endif; ?>
    <?php if (!$hasLicense): ?>
        <input type="hidden" name="aidatStatus" value="<?= (int)($settings['aidatStatus'] ?? 0) ?>">
        <input type="hidden" name="aidatSuresi" value="<?= $e($settings['aidatSuresi'] ?? '') ?>">
        <input type="hidden" name="payAidat" value="<?= $e($settings['payAidat'] ?? '') ?>">
    <?php endif; ?>
    <header class="card-header za-card-head">
        <h1><?= $e($title) ?></h1>
            <?php if((int)($account["id"]??0)===1):?><button type="button" class="btn btn-sm btn-light-primary flex-shrink-0" data-bs-toggle="modal" data-bs-target="#p2Connectlicense" aria-haspopup="dialog">Ürün lisansları</button><?php endif?>
        <label class="za-settings-search"><?= $icon('search') ?><input class="form-control" type="search" data-settings-search aria-controls="za-settings-fields" aria-label="<?= $e(\mvc_translate('Ayar ara')) ?>" placeholder="<?= $e($text('search')) ?>"></label>
    </header>
    <div id="za-settings-fields" class="card-body">
        <?php foreach ($fields as $field): ?>
            <?php
            [$name, $label, $kind, $toggle, $description, $placeholder] = $field + [3 => null, 4 => null, 5 => null];
            $id = 'za-setting-' . $name;
            $active = !$toggle || !empty($values[$toggle]);
            $help = $switchTips[$name] ?? $placeholder;
            $required = in_array($name, ['creditbonusNumber', 'shopURL'], true);
            ?>
            <div id="za-setting-row-<?= $e($name) ?>" class="za-setting-row" data-setting-field="<?= $e($name) ?>"
                <?php if ($toggle): ?>data-setting-dependent="<?= $e($toggle) ?>" <?= $active ? '' : 'hidden' ?><?php endif; ?>>
                <label class="form-label" for="<?= $id ?>"><?= $e($label) ?></label>
                <div class="za-setting-control">
                    <?php if ($kind === 'switch'): ?>
                        <div class="form-check form-switch">
                            <input id="<?= $id ?>" class="form-check-input" type="checkbox" role="switch" name="<?= $e($name) ?>" value="1"
                                <?= !empty($values[$name]) ? 'checked' : '' ?>
                                <?php if ($description): ?>aria-describedby="<?= $id ?>-help" data-tip="<?= $e($help) ?>"<?php endif; ?>
                                <?php if (isset($dependents[$name])): ?>aria-controls="<?= $e(implode(' ', $dependents[$name])) ?>"<?php endif; ?>>
                        </div>
                        <?php if ($description): ?><small class="za-setting-help" id="<?= $id ?>-help"><?= $e($description) ?></small><?php endif; ?>
                    <?php elseif ($kind === 'period'): ?>
                        <select id="<?= $id ?>" class="form-select" name="<?= $e($name) ?>" data-tip="<?= $e($label) ?>">
                            <option value=""><?= $e($text('giveaway_copy_message_secondary')) ?></option>
                            <?php foreach ([1 => $text('weekly'), 2 => $text('monthly'), 3 => $text('hosting_update_message_other'), 4 => \mvc_translate('Yıllık')] as $option => $periodLabel): ?>
                                <option value="<?= $option ?>" <?= (int)($values[$name] ?? 0) === $option ? 'selected' : '' ?>><?= $e($periodLabel) ?></option>
                            <?php endforeach; ?>
                        </select>
                    <?php else: ?>
                        <input id="<?= $id ?>" class="form-control" type="<?= $kind === 'text' ? 'text' : 'number' ?>" name="<?= $e($name) ?>"
                            value="<?= $e($values[$name] ?? '') ?>" placeholder="<?= $e($placeholder ?? '') ?>"
                            <?php if ($help): ?>data-tip="<?= $e($help) ?>"<?php endif; ?>
                            <?php if ($required): ?>data-setting-required <?= $active ? 'required' : '' ?><?php endif; ?>
                            <?php if ($kind === 'number'): ?>step="any"<?php endif; ?>
                            <?php if ($kind === 'count'): ?>min="1" max="99999"<?php endif; ?>>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
        <p class="za-settings-empty za-muted" data-settings-empty role="status" hidden><?= $e(\mvc_translate('Aramanıza uygun ayar bulunamadı.')) ?></p>
    </div>
    <div class="za-form-actions"><p role="status" class="za-status" data-form-status></p><button type="submit" name="updateSettings" value="1" class="btn btn-primary"><?= $e($text('save')) ?></button></div>
</form>

<?php if((int)($account["id"]??0)===1):?><div class="modal fade" id="p2Connectlicense" tabindex="-1" aria-labelledby="p2Titlelicense" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable"><div class="modal-content">
    <div class="modal-header"><h3 class="modal-title" id="p2Titlelicense">Ürün lisansları</h3>
      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Kapat"></button></div>
    <div class="modal-body" data-service-panel="license">
      <div data-panel-body><div class="d-flex justify-content-center py-4" aria-hidden="true"><span class="spinner-border spinner-border-sm text-muted"></span></div></div>
      <div data-panel-status role="status" hidden></div>
    </div>
  </div></div>
</div><?php endif?>
