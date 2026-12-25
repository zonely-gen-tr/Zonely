<?php

return [
    'value_product_comparison_money' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$money = ['symbol' => trim((string) ($getSettings['cashName'] ?? '')) ?: _('Kredi'), 'rate' => 1, 'prefix' => false];
if ((int) ($getSettings['directPurchaseStatus'] ?? 0) === 1) {
    $money = ['symbol' => '₺', 'rate' => 1, 'prefix' => false];
    try {
        $query = $db->prepare('SELECT code, rate, symbol FROM currencies WHERE code = ? AND is_active = 1 LIMIT 1');
        $query->execute([mvc_currency_code($_COOKIE['active_currency'] ?? 'TRY')]);
        if ($currency = $query->fetch(PDO::FETCH_ASSOC)) {
            $currency = mvc_currency_normalize_row($currency);
            $money = ['symbol' => $currency['symbol'], 'rate' => max(0, (float) $currency['rate']) ?: 1, 'prefix' => $currency['code'] !== 'TRY'];
        }
    } catch (Throwable $error) {
        // Fall back to the base currency if the configured currency is unavailable.
    }
    if (!empty($getSettings['hideCurrencySymbol'])) $money['symbol'] = '';
}
echo json_encode($money, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_THROW_ON_ERROR);
ZONELY_MVC_CODE,
    ],
    'value_zonely_available_product_variants' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode($zonelyAvailableProductVariants, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
ZONELY_MVC_CODE,
    ],
    'value_admin_main_shop' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(_("Henüz kullanılabilir varyant bulunmuyor."), JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'value_admin_main_shop_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(_("Seçimli"), JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'value_admin_main_shop_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(_("Sayısal"), JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'value_admin_main_shop_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(_("Metin"), JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'value_admin_main_shop_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(_("Soru"), JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'value_admin_main_shop_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(_("Sipariş sırasında sorulacak bilgiyi yazınız."), JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'value_admin_main_shop_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(_("Cevap Türü"), JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'value_admin_main_shop_final' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(_("Kısa Metin"), JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'value_admin_main_shop_detail' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(_("Uzun Metin"), JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'value_admin_main_shop_summary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(_("Sayı"), JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'value_admin_main_shop_current' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(_("Tekli Seçim"), JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'value_admin_main_shop_next' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(_("Onay Kutusu"), JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'value_admin_main_shop_previous' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(_("Tarih"), JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'additional_value_admin_main_shop' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(_("Dosya Yükleme"), JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'extended_additional_value_admin_main_shop' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(_("Zorunlu"), JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'extended_extended_additional_value_admin_main_shop' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(_("Seçenekler"), JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_additional_value_admin_main_shop' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(_("Her satıra bir seçenek yazınız."), JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_additional_value_admin_main_shop' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(_("Sil"), JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_additional_value_admin_main_shop' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(_("Hizmet Adı"), JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_additional_value_admin_main_shop' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(_("Örn: Hızlı Teslimat"), JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_additional_value_admin_main_shop' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(_("Fiyat"), JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_additional_value_admin_main_shop' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(_("Seçim"), JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_admin_main_shop' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(_("Tek Seçim"), JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_admin_main_shop' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(_("Adetli"), JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_admin_main_shop' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(_("Maksimum Adet"), JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_admin_main_shop' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(_("Açıklama"), JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_admin_main_shop' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(_("Hizmet hakkında kısa bilgi yazınız."), JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'value_provider_options_endpoint' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $providerOptionsEndpoint;
ZONELY_MVC_CODE,
    ],
    'value_provider_services_endpoint' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $providerServicesEndpoint;
ZONELY_MVC_CODE,
    ],
    'controller_url_perms_perms_list_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Perms", "PermsListController");
ZONELY_MVC_CODE,
    ],
    'value_addons' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $addons["ingame"] ? '1' : '0';
ZONELY_MVC_CODE,
    ],
    'controller_url_perms_perms_list_controller_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Perms", "PermsListController");
ZONELY_MVC_CODE,
    ],
    'prepare_servers' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$servers = $db->query("SELECT id, name FROM plugin_servers ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode($servers, JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'if_addons_smm_panel_1' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($addons["smmPanel"] != 1):
ZONELY_MVC_CODE,
    ],
    'controller_url_products_products_image_upload_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Products", "ProductsImageUploadController");
ZONELY_MVC_CODE,
    ],
    'end_if_admin_main_shop' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'controller_url_products_products_hierarchy_list_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Products", "ProductsHierarchyListController");
ZONELY_MVC_CODE,
    ],
    'controller_url_products_products_set_category_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Products", "ProductsSetCategoryController");
ZONELY_MVC_CODE,
    ],
    'controller_url_products_categories_set_parent_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Products", "CategoriesSetParentController");
ZONELY_MVC_CODE,
    ],
    'controller_url_products_categories_reorder_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Products", "CategoriesReorderController");
ZONELY_MVC_CODE,
    ],
    'controller_url_products_products_delete_selected_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Products", "ProductsDeleteSelectedController");
ZONELY_MVC_CODE,
    ],
    'controller_url_products_categories_delete_selected_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Products", "CategoriesDeleteSelectedController");
ZONELY_MVC_CODE,
    ],
    'controller_url_products_products_list_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Products", "ProductsListController");
ZONELY_MVC_CODE,
    ],
    'controller_url_products_products_reorder_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Products", "ProductsReorderController");
ZONELY_MVC_CODE,
    ],
    'controller_url_products_products_delete_selected_controller_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Products", "ProductsDeleteSelectedController");
ZONELY_MVC_CODE,
    ],
    'controller_url_products_products_add_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Products", "ProductsAddController");
ZONELY_MVC_CODE,
    ],
    'value_skin_url' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode($skinUrl);
ZONELY_MVC_CODE,
    ],
];
