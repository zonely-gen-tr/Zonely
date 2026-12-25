<?php

return [
    'if_get_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (get("id")) :
ZONELY_MVC_CODE,
    ],
    'prepare_product' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$product = $db->prepare("SELECT * FROM credits WHERE id = ?");
    $product->execute(array(get("id")));
    $getNotifications = $product->fetch();
    $dataJson = json_decode($getNotifications["data"], true);
ZONELY_MVC_CODE,
    ],
    'request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get("id");
ZONELY_MVC_CODE,
    ],
    'value_data_json' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $dataJson[0]["name"];
ZONELY_MVC_CODE,
    ],
    'value_data_json_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $dataJson[0]["number"];
ZONELY_MVC_CODE,
    ],
    'value_data_json_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $dataJson[0]["bonus"];
ZONELY_MVC_CODE,
    ],
    'value_data_json_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $dataJson[0]["image"];
ZONELY_MVC_CODE,
    ],
    'value_data_json_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $dataJson[0]["details"];
ZONELY_MVC_CODE,
    ],
    'value_data_json_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $dataJson[0]["price"];
ZONELY_MVC_CODE,
    ],
    'value_data_json_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($dataJson[0]['discount_type'] === 'unlimited') ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_data_json_final' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($dataJson[0]['discount_type'] === 'limited') ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_data_json_detail' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $dataJson[0]["discounted_price"];
ZONELY_MVC_CODE,
    ],
    'value_data_json_summary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($dataJson[0]['discount_type'] === 'limited') ? 'style="display:none;"' : '';
ZONELY_MVC_CODE,
    ],
    'value_data_json_current' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $dataJson[0]["discount_expiry"];
ZONELY_MVC_CODE,
    ],
    'value_data_json_next' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($dataJson[0]['discount_type'] === 'limited') ? 'style="display:none;"' : '';
ZONELY_MVC_CODE,
    ],
    'value_data_json_previous' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($dataJson[0]['stock_type'] === 'unlimited') ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'additional_value_data_json' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($dataJson[0]['stock_type'] === 'limited') ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'extended_additional_value_data_json' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $dataJson[0]["stock"];
ZONELY_MVC_CODE,
    ],
    'extended_extended_additional_value_data_json' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($dataJson[0]['stock_type'] === 'limited') ? 'style="display:none;"' : '';
ZONELY_MVC_CODE,
    ],
    'request_id_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get('id');
ZONELY_MVC_CODE,
    ],
    'prepare_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
                    $csrf = new CSRF('csrf-sessions', 'csrf-token');
                    echo $csrf->input('updateCredits');
ZONELY_MVC_CODE,
    ],
    'end_if_credits_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
];
