<?php

return [
    'prepare_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
getMergedPermissionsSelected($getAccount["id"], "themesettings");
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
$csrf = new CSRF('csrf-sessions', 'csrf-token');


$widgetTypes = require __ROOT__ . '/Files/Src/MVC/Config/widget-types.php';
ZONELY_MVC_CODE,
    ],
    'loop_foreach_widget_types_as_value_label' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
foreach ($widgetTypes as $value => $label) :
ZONELY_MVC_CODE,
    ],
    'value_value' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $value;
ZONELY_MVC_CODE,
    ],
    'value_label' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $label;
ZONELY_MVC_CODE,
    ],
    'end_loop_admin_main_widgets' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'value_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $csrf->input('insertWidget');
ZONELY_MVC_CODE,
    ],
    'community_widget_editor' => ['kind'=>'php','code'=><<<'ZONELY_COMMUNITY_CODE'
require __ROOT__.'/Files/Src/MVC/Views/Community/widget-editor.php';
ZONELY_COMMUNITY_CODE
    ],
];
