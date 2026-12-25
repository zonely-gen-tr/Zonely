<?php

return [
    'controller_url_duets_duets_user_add_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo json_encode(getControllers("Duets", "DuetsUserAddController"));
ZONELY_DRAWER_CODE,
    ],
    'value_account_credit' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo json_encode((float)($getAccount['credit'] ?? 0));
ZONELY_DRAWER_CODE,
    ],
    'value_expiry_at' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo json_encode($expiryAt ? (strtotime((string)$expiryAt) * 1000) : 0);
ZONELY_DRAWER_CODE,
    ],
    'value_settings_logo' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo json_encode(mvc_settings_asset_url(is_array($getSettings ?? null) ? $getSettings : [], 'logo', 'logoType', 'logo'));
ZONELY_DRAWER_CODE,
    ],
    'value_duet_user_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo addslashes(_("Geçersiz sunucu cevabı."));
ZONELY_DRAWER_CODE,
    ],
    'value_duet_user_update_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo addslashes(_("Süresi doldu"));
ZONELY_DRAWER_CODE,
    ],
    'value_duet_user_update_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo addslashes(_("gün"));
ZONELY_DRAWER_CODE,
    ],
    'value_duet_user_update_tertiary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo addslashes(_("saat"));
ZONELY_DRAWER_CODE,
    ],
    'value_duet_user_update_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo addslashes(_("dakika"));
ZONELY_DRAWER_CODE,
    ],
    'value_duet_user_update_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo addslashes(_("saniye"));
ZONELY_DRAWER_CODE,
    ],
    'value_duet_user_update_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo addslashes(_("Vergi"));
ZONELY_DRAWER_CODE,
    ],
    'value_duet_user_update_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo addslashes(_("Cashback"));
ZONELY_DRAWER_CODE,
    ],
    'value_duet_user_update_final' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo addslashes(_("gün"));
ZONELY_DRAWER_CODE,
    ],
    'value_duet_user_update_current' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo addslashes(_("Ödeme Başarılı"));
ZONELY_DRAWER_CODE,
    ],
    'value_duet_user_update_next' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo addslashes(_("Fiyat alınamadı."));
ZONELY_DRAWER_CODE,
    ],
    'value_duet_user_update_previous' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo addslashes(_("Fiyat alınamadı."));
ZONELY_DRAWER_CODE,
    ],
    'value_duet_user_update_base' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo addslashes(_("Fiyat alınamadı."));
ZONELY_DRAWER_CODE,
    ],
    'value_duet_user_update_detail' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo addslashes(_("Fiyat alınamadı."));
ZONELY_DRAWER_CODE,
    ],
    'value_duet_user_update_summary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo addslashes(_("Ödeme bilgisi oluşturulamadı."));
ZONELY_DRAWER_CODE,
    ],
    'value_duet_user_update_display' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo addslashes(_("İşleniyor"));
ZONELY_DRAWER_CODE,
    ],
    'value_duet_user_update_raw' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo addslashes(_("Yenileme tamamlandı."));
ZONELY_DRAWER_CODE,
    ],
    'value_duet_user_update_formatted' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo addslashes(_("İşlem tamamlanamadı."));
ZONELY_DRAWER_CODE,
    ],
    'value_duet_user_update_original' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo addslashes(_("İşlem tamamlanamadı."));
ZONELY_DRAWER_CODE,
    ],
    'value_duet_user_update_selected' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo addslashes(_("Ürün"));
ZONELY_DRAWER_CODE,
    ],
    'value_duet_user_update_active' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo addslashes(_("Fiyat"));
ZONELY_DRAWER_CODE,
    ],
    'value_duet_user_update_default' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo addslashes(_("İndirim"));
ZONELY_DRAWER_CODE,
    ],
    'value_duet_user_update_first' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo addslashes(_("Vergi"));
ZONELY_DRAWER_CODE,
    ],
    'value_duet_user_update_second' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo addslashes(_("Ödenecek Tutar"));
ZONELY_DRAWER_CODE,
    ],
    'value_duet_user_update_third' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo addslashes(_("Cashback"));
ZONELY_DRAWER_CODE,
    ],
    'value_duet_user_update_fourth' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo addslashes(_("Eklenecek Süre"));
ZONELY_DRAWER_CODE,
    ],
    'value_duet_user_update_fifth' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo addslashes(_("gün"));
ZONELY_DRAWER_CODE,
    ],
    'value_duet_user_update_sixth' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo addslashes(_("Yazdırma penceresi açılamadı."));
ZONELY_DRAWER_CODE,
    ],
    'value_duet_user_update_seventh' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo addslashes(_("Yenileme Faturası"));
ZONELY_DRAWER_CODE,
    ],
    'value_duet_user_update_eighth' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo addslashes(_("Yenileme Faturası"));
ZONELY_DRAWER_CODE,
    ],
    'value_duet_user_update_ninth' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo addslashes(_("Ödeme Başarılı"));
ZONELY_DRAWER_CODE,
    ],
    'value_duet_user_update_tenth' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo addslashes(_("Bu belge elektronik ortamda oluşturulmuştur."));
ZONELY_DRAWER_CODE,
    ],
];
