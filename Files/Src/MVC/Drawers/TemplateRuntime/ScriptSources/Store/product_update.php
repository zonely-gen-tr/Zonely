<?php

return [
    'value_zonely_available_product_variants' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode($zonelyAvailableProductVariants, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
ZONELY_MVC_CODE,
    ],
    'value_product_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(_("Henüz kullanılabilir varyant bulunmuyor."), JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'value_product_update_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(_("Seçimli"), JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'value_product_update_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(_("Sayısal"), JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'value_product_update_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(_("Metin"), JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'value_product_update_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(_("Soru"), JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'value_product_update_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(_("Sipariş sırasında sorulacak bilgiyi yazınız."), JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'value_product_update_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(_("Cevap Türü"), JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'value_product_update_final' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(_("Kısa Metin"), JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'value_product_update_detail' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(_("Uzun Metin"), JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'value_product_update_summary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(_("Sayı"), JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'value_product_update_current' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(_("Tekli Seçim"), JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'value_product_update_next' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(_("Onay Kutusu"), JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'value_product_update_previous' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(_("Tarih"), JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'additional_value_product_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(_("Dosya Yükleme"), JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'extended_additional_value_product_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(_("Zorunlu"), JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'extended_extended_additional_value_product_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(_("Seçenekler"), JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_additional_value_product_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(_("Her satıra bir seçenek yazınız."), JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_additional_value_product_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(_("Sil"), JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_additional_value_product_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(_("Hizmet Adı"), JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_additional_value_product_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(_("Örn: Hızlı Teslimat"), JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_additional_value_product_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(_("Fiyat"), JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_additional_value_product_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(_("Seçim"), JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_product_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(_("Tek Seçim"), JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_product_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(_("Adetli"), JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_product_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(_("Maksimum Adet"), JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_product_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(_("Açıklama"), JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_product_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(_("Hizmet hakkında kısa bilgi yazınız."), JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'prepare_json' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$json = $getProduct['grant_role_ids'] ?? '[]';
                                                                            $arr  = json_decode($json, true);
                                                                            echo json_encode(is_array($arr) ? $arr : [], JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'controller_url_perms_perms_list_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Perms", "PermsListController");
ZONELY_MVC_CODE,
    ],
    'request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get('id');
ZONELY_MVC_CODE,
    ],
    'request_id_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get('id');
ZONELY_MVC_CODE,
    ],
    'request_id_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get('id');
ZONELY_MVC_CODE,
    ],
    'request_id_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get('id');
ZONELY_MVC_CODE,
    ],
    'request_id_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get('id');
ZONELY_MVC_CODE,
    ],
    'request_id_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get('id');
ZONELY_MVC_CODE,
    ],
    'request_id_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get('id');
ZONELY_MVC_CODE,
    ],
    'request_id_final' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get('id');
ZONELY_MVC_CODE,
    ],
    'request_id_detail' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get('id');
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
    'request_id_summary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get('id');
ZONELY_MVC_CODE,
    ],
    'controller_url_products_products_image_upload_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Products", "ProductsImageUploadController");
ZONELY_MVC_CODE,
    ],
    'value_is_minecraft' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $isMinecraft ? 'true' : 'false';
ZONELY_MVC_CODE,
    ],
    'request_id_current' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get('id');
ZONELY_MVC_CODE,
    ],
    'request_id_next' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get('id');
ZONELY_MVC_CODE,
    ],
    'controller_url_products_products_update_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Products", "ProductsUpdateController");
ZONELY_MVC_CODE,
    ],
    'request_id_previous' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get('id');
ZONELY_MVC_CODE,
    ],
    'additional_request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get('id');
ZONELY_MVC_CODE,
    ],
    'extended_additional_request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get('id');
ZONELY_MVC_CODE,
    ],
    'extended_extended_additional_request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get('id');
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_additional_request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get('id');
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_additional_request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get('id');
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_additional_request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get('id');
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_additional_request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get('id');
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_additional_request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get('id');
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_additional_request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get('id');
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get('id');
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get('id');
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get('id');
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get('id');
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get('id');
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get('id');
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get('id');
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get('id');
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get('id');
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get('id');
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get('id');
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get('id');
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get('id');
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get('id');
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get('id');
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get('id');
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get('id');
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get('id');
ZONELY_MVC_CODE,
    ],
    'controller_url_perms_perms_list_controller_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Perms", "PermsListController");
ZONELY_MVC_CODE,
    ],
    'value_servers' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode($servers, JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'value_plugin_data' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
/* Keep stored product data opaque to the script template's percent-token passes. */
$json = json_encode(is_array($pluginData) ? $pluginData : [], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG);
echo str_replace('%', '\u0025', $json === false ? '[]' : $json);
ZONELY_MVC_CODE,
    ],
    'value_plugin_features' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(is_array($pluginFeatures) ? $pluginFeatures : [], JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'value_skin_url' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode($skinUrl);
ZONELY_MVC_CODE,
    ],
    'value_area_value' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode($areaValue ?? "");
ZONELY_MVC_CODE,
    ],
];
