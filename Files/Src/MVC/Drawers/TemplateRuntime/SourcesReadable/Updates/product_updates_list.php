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
$licenseID = $db->prepare("SELECT * FROM products WHERE id = ?");
    $licenseID->execute(array(get("id")));
    $getLabellastedbuys = $licenseID->fetch();
ZONELY_DRAWER_CODE,
    ],
    'end_product_updates_list' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
endif;
ZONELY_DRAWER_CODE,
    ],
];
