<?php

return [
    'controller_url_supports_supports_premium_list_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(getControllers("Supports", "SupportsPremiumListController"), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
ZONELY_MVC_CODE,
    ],
    'value_admin_main_livesupports' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(_("Son Müşteri Destek Kayıtları"), JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'controller_url_supports_supports_list_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(getControllers("Supports", "SupportsListController"), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
ZONELY_MVC_CODE,
    ],
    'value_admin_main_livesupports_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(_("Son Destek Kayıtları"), JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'value_admin_main_livesupports_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(_("Destek talepleri yüklenirken bir hata oluştu."), JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'value_admin_main_livesupports_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(_("Bir hata oluştu, lütfen tekrar deneyin."), JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'value_admin_main_livesupports_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(_("Bir hata oluştu, lütfen tekrar deneyin."), JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'value_admin_main_livesupports_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(_("Hata: Hiç ID alınamadı!"), JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'value_admin_main_livesupports_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(_("Başarısız!"), JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'controller_url_supports_supports_reorder_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(getControllers("Supports", "SupportsReorderController"), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
ZONELY_MVC_CODE,
    ],
    'value_admin_main_livesupports_final' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(_("Sıralama başarıyla güncellendi!"), JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'value_admin_main_livesupports_detail' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(_("Başarılı"), JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'value_admin_main_livesupports_summary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(_("Sıralama güncellenirken hata oluştu!"), JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'value_admin_main_livesupports_current' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(_("Başarısız!"), JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'controller_url_supports_supports_delete_selected_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(getControllers("Supports", "SupportsDeleteSelectedController"), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
ZONELY_MVC_CODE,
    ],
    'value_admin_main_livesupports_next' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(_("Seçilen öğeler başarıyla silindi."), JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'value_admin_main_livesupports_previous' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(_("Bilinmeyen hata"), JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'additional_value_admin_main_livesupports' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(_("Silme işlemi sırasında bir hata oluştu:"), JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'extended_additional_value_admin_main_livesupports' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(_("Silme işlemi başarısız oldu. Hata:"), JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
];
