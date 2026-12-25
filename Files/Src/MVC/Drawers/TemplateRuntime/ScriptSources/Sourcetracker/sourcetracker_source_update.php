<?php

return [
    'value_initial_options' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode($initialOptions ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG);
ZONELY_MVC_CODE,
    ],
    'controller_url_source_tracker_source_tracker_source_update_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("SourceTracker", "SourceTrackerSourceUpdateController");
ZONELY_MVC_CODE,
    ],
];
