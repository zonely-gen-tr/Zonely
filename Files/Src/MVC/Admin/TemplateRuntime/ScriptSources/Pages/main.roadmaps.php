<?php

return [
    'controller_url_road_maps_road_maps_delete_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers('RoadMaps', 'RoadMapsDeleteController');
ZONELY_MVC_CODE,
    ],
    'controller_url_road_maps_road_maps_events_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers('RoadMaps', 'RoadMapsEventsController');
ZONELY_MVC_CODE,
    ],
    'controller_url_road_maps_road_maps_section_add_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers('RoadMaps', 'RoadMapsSectionAddController');
ZONELY_MVC_CODE,
    ],
    'controller_url_road_maps_road_maps_add_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers('RoadMaps', 'RoadMapsAddController');
ZONELY_MVC_CODE,
    ],
];
