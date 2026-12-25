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
$licenseID = $db->prepare("SELECT * FROM licenses WHERE id = ?");
    $licenseID->execute(array(get("id")));
    $getLabellastedbuys = $licenseID->fetch(PDO::FETCH_ASSOC);

    if (!$getLabellastedbuys || $getLabellastedbuys["userid"] != $getAccount["id"]) {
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
    'value_labellastedbuys_domain_adress' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $getLabellastedbuys["domainAdress"];
ZONELY_DRAWER_CODE,
    ],
    'value_labellastedbuys_license_ip' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $getLabellastedbuys["licenseIP"];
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
                    echo $csrf->input('updateLicenses');
ZONELY_DRAWER_CODE,
    ],
    'end_license_user_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
endif;
ZONELY_DRAWER_CODE,
    ],
];
