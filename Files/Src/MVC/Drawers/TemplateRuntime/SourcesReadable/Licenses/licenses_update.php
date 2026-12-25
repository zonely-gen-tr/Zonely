<?php

return [
    'if_get_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (get("id")) :
ZONELY_MVC_CODE,
    ],
    'prepare_license_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$licenseID = $db->prepare("SELECT * FROM licenses WHERE id = ?");
    $licenseID->execute(array(get("id")));
    $getLicenseServer = $licenseID->fetch(PDO::FETCH_ASSOC);


    $expiryRestorerChech = $db->prepare("SELECT * FROM expiries WHERE licenseID = ? AND expiry_at > ? LIMIT 1");
    $expiryRestorerChech->execute(array($getLicenseServer["id"], date("Y-m-d H:i:s")));
    $getDuetStatus = $expiryRestorerChech->fetch();
    $userInfo = $db->prepare("SELECT * FROM userinfo WHERE userid = ?");
    $userInfo->execute(array($getLicenseServer["userid"]));
    $getUserInfo = $userInfo->fetch();
ZONELY_MVC_CODE,
    ],
    'request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get("id");
ZONELY_MVC_CODE,
    ],
    'value_get_license_server' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getLicenseServer["suspendStatus"] == '1') ? 'selected="selected"' : null;
ZONELY_MVC_CODE,
    ],
    'value_get_license_server_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getLicenseServer["suspendStatus"] != '1') ? 'selected="selected"' : null;
ZONELY_MVC_CODE,
    ],
    'value_get_duet_status' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getDuetStatus["expiry_at"];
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
                    echo $csrf->input('updateLicenses');
ZONELY_MVC_CODE,
    ],
    'end_if_licenses_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
];
