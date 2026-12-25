<?php

return [
    'controller_url_2_fa_2_facontroller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo getControllers("2FA", "2FAController");
ZONELY_DRAWER_CODE,
    ],
    'controller_url_2_fa_2_farecover_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo getControllers("2FA", "2FARecoverController");
ZONELY_DRAWER_CODE,
    ],
    'controller_url_2_fa_2_faemail_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo getControllers("2FA", "2FAEmailController");
ZONELY_DRAWER_CODE,
    ],
];
