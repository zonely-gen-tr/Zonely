<?php

return [
    'prepare_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
$csrf = new CSRF('csrf-sessions', 'csrf-token');
if (!isset($getAccount["id"])) {
    load("/404");
}
ZONELY_DRAWER_CODE,
    ],
    'if_get_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
if (get("id")) :
ZONELY_DRAWER_CODE,
    ],
    'prepare_license_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
$licenseID = $db->prepare("SELECT * FROM auction_items WHERE id = ?");
    $licenseID->execute(array(get("id")));
    $getLabellastedbuys = $licenseID->fetch(PDO::FETCH_ASSOC);

    if (!$getLabellastedbuys || $getLabellastedbuys["user_id"] != $getAccount["id"]) {
        load("/404");
    }
ZONELY_DRAWER_CODE,
    ],
    'value_request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo get("id");
ZONELY_DRAWER_CODE,
    ],
    'value_labellastedbuys_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $getLabellastedbuys["id"];
ZONELY_DRAWER_CODE,
    ],
    'value_labellastedbuys_custom_title' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $getLabellastedbuys["custom_title"];
ZONELY_DRAWER_CODE,
    ],
    'value_labellastedbuys_description' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $getLabellastedbuys["description"];
ZONELY_DRAWER_CODE,
    ],
    'value_settings_cash_name' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $getSettings["cashName"];
ZONELY_DRAWER_CODE,
    ],
    'value_labellastedbuys_credit_cost' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $getLabellastedbuys["credit_cost"];
ZONELY_DRAWER_CODE,
    ],
    'value_request_id_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo get('id');
ZONELY_DRAWER_CODE,
    ],
    'prepare_csrf_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
                    $csrf = new CSRF('csrf-sessions', 'csrf-token');
                    echo $csrf->input('updateAuctions');
ZONELY_DRAWER_CODE,
    ],
    'end_auction_user_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
endif;
ZONELY_DRAWER_CODE,
    ],
];
