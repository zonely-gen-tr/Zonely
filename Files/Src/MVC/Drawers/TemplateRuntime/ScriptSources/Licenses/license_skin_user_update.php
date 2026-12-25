<?php

return [
    'controller_url_licenses_licenses_skin_user_update_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo getControllers("Licenses", "LicensesSkinUserUpdateController");
ZONELY_DRAWER_CODE,
    ],
    'value_skin_url' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo json_encode($skinUrl);
ZONELY_DRAWER_CODE,
    ],
    'value_area_value' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo json_encode($areaValue ?? "");
ZONELY_DRAWER_CODE,
    ],
];
