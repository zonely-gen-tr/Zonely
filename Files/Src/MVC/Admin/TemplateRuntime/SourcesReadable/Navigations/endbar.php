<?php

return [
    'value_admin_endbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ZONELY_SETUP_ENDBAR_DEBUG ? ' is-debug-mode' : '';
ZONELY_MVC_CODE,
    ],
    'value_zonely_setup_endbar_status_url' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($zonelySetupEndbarStatusUrl, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'render_navigation_assets'=>['kind'=>'php','code'=>"require __ROOT__.'/Files/Src/MVC/Views/Navigation/assets.php';"],
];
