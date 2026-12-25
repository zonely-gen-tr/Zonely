<?php

return [
    'controller_url_duets_play_skin_user_add_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo json_encode(getControllers("Duets", "PlaySkinUserAddController"));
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
    'value_duet_skin_refresh_user' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo addslashes(_("Geçersiz sunucu cevabı."));
ZONELY_DRAWER_CODE,
    ],
    'value_duet_skin_refresh_user_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo addslashes(_("Süresi doldu"));
ZONELY_DRAWER_CODE,
    ],
    'value_duet_skin_refresh_user_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo addslashes(_("gün"));
ZONELY_DRAWER_CODE,
    ],
    'value_duet_skin_refresh_user_tertiary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo addslashes(_("saat"));
ZONELY_DRAWER_CODE,
    ],
    'value_duet_skin_refresh_user_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo addslashes(_("dakika"));
ZONELY_DRAWER_CODE,
    ],
    'value_duet_skin_refresh_user_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo addslashes(_("saniye"));
ZONELY_DRAWER_CODE,
    ],
    'value_duet_skin_refresh_user_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo addslashes(_("Vergi"));
ZONELY_DRAWER_CODE,
    ],
    'value_duet_skin_refresh_user_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo addslashes(_("Cashback"));
ZONELY_DRAWER_CODE,
    ],
    'value_duet_skin_refresh_user_final' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo addslashes(_("gün"));
ZONELY_DRAWER_CODE,
    ],
    'value_duet_skin_refresh_user_current' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo addslashes(_("Ödeme Başarılı"));
ZONELY_DRAWER_CODE,
    ],
    'value_duet_skin_refresh_user_next' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo addslashes(_("Fiyat alınamadı."));
ZONELY_DRAWER_CODE,
    ],
    'value_duet_skin_refresh_user_previous' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo addslashes(_("Fiyat alınamadı."));
ZONELY_DRAWER_CODE,
    ],
    'value_duet_skin_refresh_user_base' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo addslashes(_("Fiyat alınamadı."));
ZONELY_DRAWER_CODE,
    ],
    'value_duet_skin_refresh_user_detail' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo addslashes(_("Fiyat alınamadı."));
ZONELY_DRAWER_CODE,
    ],
    'value_duet_skin_refresh_user_summary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo addslashes(_("Ödeme bilgisi oluşturulamadı."));
ZONELY_DRAWER_CODE,
    ],
    'value_duet_skin_refresh_user_display' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo addslashes(_("İşleniyor"));
ZONELY_DRAWER_CODE,
    ],
    'value_duet_skin_refresh_user_raw' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo addslashes(_("Yenileme tamamlandı."));
ZONELY_DRAWER_CODE,
    ],
    'value_duet_skin_refresh_user_formatted' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo addslashes(_("İşlem tamamlanamadı."));
ZONELY_DRAWER_CODE,
    ],
    'value_duet_skin_refresh_user_original' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo addslashes(_("İşlem tamamlanamadı."));
ZONELY_DRAWER_CODE,
    ],
    'value_duet_skin_refresh_user_selected' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo addslashes(_("Ürün"));
ZONELY_DRAWER_CODE,
    ],
    'value_duet_skin_refresh_user_active' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo addslashes(_("Fiyat"));
ZONELY_DRAWER_CODE,
    ],
    'value_duet_skin_refresh_user_default' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo addslashes(_("İndirim"));
ZONELY_DRAWER_CODE,
    ],
    'value_duet_skin_refresh_user_first' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo addslashes(_("Vergi"));
ZONELY_DRAWER_CODE,
    ],
    'value_duet_skin_refresh_user_second' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo addslashes(_("Ödenecek Tutar"));
ZONELY_DRAWER_CODE,
    ],
    'value_duet_skin_refresh_user_third' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo addslashes(_("Cashback"));
ZONELY_DRAWER_CODE,
    ],
    'value_duet_skin_refresh_user_fourth' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo addslashes(_("Eklenecek Süre"));
ZONELY_DRAWER_CODE,
    ],
    'value_duet_skin_refresh_user_fifth' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo addslashes(_("gün"));
ZONELY_DRAWER_CODE,
    ],
    'value_duet_skin_refresh_user_sixth' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo addslashes(_("Yazdırma penceresi açılamadı."));
ZONELY_DRAWER_CODE,
    ],
    'value_duet_skin_refresh_user_seventh' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo addslashes(_("Yenileme Faturası"));
ZONELY_DRAWER_CODE,
    ],
    'value_duet_skin_refresh_user_eighth' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo addslashes(_("Yenileme Faturası"));
ZONELY_DRAWER_CODE,
    ],
    'value_duet_skin_refresh_user_ninth' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo addslashes(_("Ödeme Başarılı"));
ZONELY_DRAWER_CODE,
    ],
    'value_duet_skin_refresh_user_tenth' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo addslashes(_("Bu belge elektronik ortamda oluşturulmuştur."));
ZONELY_DRAWER_CODE,
    ],
];
