<?php

return [
    'value_form_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $formId;
ZONELY_MVC_CODE,
    ],
    'value_drawer_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $drawerId;
ZONELY_MVC_CODE,
    ],
    'value_list_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $listId;
ZONELY_MVC_CODE,
    ],
    'value_section_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $sectionId;
ZONELY_MVC_CODE,
    ],
    'value_variant_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $variantId;
ZONELY_MVC_CODE,
    ],
    'value_variants_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo addslashes(_("Sunucudan geçersiz yanıt alındı."));
ZONELY_MVC_CODE,
    ],
    'value_variants_update_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo addslashes(_("Sürükleyerek sırala"));
ZONELY_MVC_CODE,
    ],
    'value_variants_update_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo addslashes(_("Seçenek Adı"));
ZONELY_MVC_CODE,
    ],
    'value_variants_update_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo addslashes(_("Örn: Başlangıç Paketi"));
ZONELY_MVC_CODE,
    ],
    'value_variants_update_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo addslashes(_("Seçenek Değeri"));
ZONELY_MVC_CODE,
    ],
    'value_variants_update_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo addslashes(_("Fiyat Farkı"));
ZONELY_MVC_CODE,
    ],
    'value_variants_update_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo addslashes(_("Sil"));
ZONELY_MVC_CODE,
    ],
    'value_drawer_id_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $drawerId;
ZONELY_MVC_CODE,
    ],
    'value_variants_update_final' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo addslashes(_("Yükleniyor"));
ZONELY_MVC_CODE,
    ],
    'controller_url_variants_variants_update_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Variants", "VariantsUpdateController");
ZONELY_MVC_CODE,
    ],
    'value_variants_update_detail' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo addslashes(_("Bir hata oluştu, lütfen tekrar deneyin."));
ZONELY_MVC_CODE,
    ],
];
