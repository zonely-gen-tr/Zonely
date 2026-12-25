<?php

return [
    'controller_url_licenses_licenses_update_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Licenses", "LicensesUpdateController");
ZONELY_MVC_CODE,
    ],
    'controller_url_duets_duets_reset_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Duets", "DuetsResetController");
ZONELY_MVC_CODE,
    ],
];
