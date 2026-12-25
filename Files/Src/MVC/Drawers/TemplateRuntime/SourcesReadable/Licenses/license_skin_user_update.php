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
    $skinSystem = $db->prepare("SELECT * FROM zonely_skins WHERE license_id = ?");
    $skinSystem->execute(array(get("id")));
    $getSkin = $skinSystem->fetch();
ZONELY_DRAWER_CODE,
    ],
    'prepare_skin_url' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
$skinUrl = getControllers("Skin", "FullSkin") . "&player=" . getMinecraftRealName($getAccount["id"]);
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
    'value_skin_type' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo ($getSkin["type"] ?? 'file') === 'file' ? 'selected' : '';
ZONELY_DRAWER_CODE,
    ],
    'value_skin_type_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo ($getSkin["type"] ?? 'file') === 'name' ? 'selected' : '';
ZONELY_DRAWER_CODE,
    ],
    'value_skin_type_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo ($getSkin["type"] ?? 'file') === 'name' ? 'd-none' : '';
ZONELY_DRAWER_CODE,
    ],
    'value_skin_name' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $getSkin["name"];
ZONELY_DRAWER_CODE,
    ],
    'value_skin_url' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $skinUrl;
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
    'end_license_skin_user_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
endif;
ZONELY_DRAWER_CODE,
    ],
];
