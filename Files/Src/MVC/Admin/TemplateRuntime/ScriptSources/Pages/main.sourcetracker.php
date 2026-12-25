<?php

return [
    'controller_url_source_tracker_source_tracker_sources_list_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers('SourceTracker', 'SourceTrackerSourcesListController');
ZONELY_MVC_CODE,
    ],
    'controller_url_source_tracker_source_tracker_settings_save_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers('SourceTracker', 'SourceTrackerSettingsSaveController');
ZONELY_MVC_CODE,
    ],
    'controller_url_source_tracker_source_tracker_source_add_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers('SourceTracker', 'SourceTrackerSourceAddController');
ZONELY_MVC_CODE,
    ],
    'controller_url_source_tracker_source_tracker_responses_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers('SourceTracker', 'SourceTrackerResponsesController');
ZONELY_MVC_CODE,
    ],
    'controller_url_source_tracker_source_tracker_source_delete_selected_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers('SourceTracker', 'SourceTrackerSourceDeleteSelectedController');
ZONELY_MVC_CODE,
    ],
    'controller_url_source_tracker_source_tracker_source_reorder_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers('SourceTracker', 'SourceTrackerSourceReorderController');
ZONELY_MVC_CODE,
    ],
];
