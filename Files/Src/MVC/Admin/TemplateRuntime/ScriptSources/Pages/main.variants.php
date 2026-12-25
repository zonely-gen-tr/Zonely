<?php

return [
    'value_admin_main_variants' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo addslashes(_("Sunucudan geçersiz yanıt alındı."));
ZONELY_MVC_CODE,
    ],
    'value_admin_main_variants_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo addslashes(_("Sürükleyerek sırala"));
ZONELY_MVC_CODE,
    ],
    'value_admin_main_variants_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo addslashes(_("Seçenek Adı"));
ZONELY_MVC_CODE,
    ],
    'value_admin_main_variants_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo addslashes(_("Örn: Başlangıç Paketi"));
ZONELY_MVC_CODE,
    ],
    'value_admin_main_variants_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo addslashes(_("Seçenek Değeri"));
ZONELY_MVC_CODE,
    ],
    'value_admin_main_variants_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo addslashes(_("Fiyat Farkı"));
ZONELY_MVC_CODE,
    ],
    'value_admin_main_variants_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo addslashes(_("Sil"));
ZONELY_MVC_CODE,
    ],
    'controller_url_variants_variants_list_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Variants", "VariantsListController");
ZONELY_MVC_CODE,
    ],
    'value_admin_main_variants_final' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo addslashes(_("Seçimli"));
ZONELY_MVC_CODE,
    ],
    'value_admin_main_variants_detail' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo addslashes(_("Sayısal"));
ZONELY_MVC_CODE,
    ],
    'value_admin_main_variants_summary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo addslashes(_("Metin"));
ZONELY_MVC_CODE,
    ],
    'value_admin_main_variants_current' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo addslashes(_("Bir hata oluştu, lütfen tekrar deneyin."));
ZONELY_MVC_CODE,
    ],
    'controller_url_variants_variants_delete_selected_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Variants", "VariantsDeleteSelectedController");
ZONELY_MVC_CODE,
    ],
    'value_admin_main_variants_next' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo addslashes(_("Seçilen varyantlar silindi."));
ZONELY_MVC_CODE,
    ],
    'value_admin_main_variants_previous' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo addslashes(_("Silme işlemi başarısız oldu."));
ZONELY_MVC_CODE,
    ],
    'additional_value_admin_main_variants' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo addslashes(_("Silme işlemi başarısız oldu."));
ZONELY_MVC_CODE,
    ],
    'extended_additional_value_admin_main_variants' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo addslashes(_("Sıralanacak kayıt bulunamadı."));
ZONELY_MVC_CODE,
    ],
    'controller_url_variants_variants_reorder_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Variants", "VariantsReorderController");
ZONELY_MVC_CODE,
    ],
    'extended_extended_additional_value_admin_main_variants' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo addslashes(_("Sıralama güncellenemedi."));
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_additional_value_admin_main_variants' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo addslashes(_("Yükleniyor"));
ZONELY_MVC_CODE,
    ],
    'controller_url_variants_variants_add_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Variants", "VariantsAddController");
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_additional_value_admin_main_variants' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo addslashes(_("Bir hata oluştu, lütfen tekrar deneyin."));
ZONELY_MVC_CODE,
    ],
];
