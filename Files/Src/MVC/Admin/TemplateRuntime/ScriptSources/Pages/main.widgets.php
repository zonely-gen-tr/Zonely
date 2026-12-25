<?php

return [
    'value_widget_types' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode($widgetTypes, JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'controller_url_widgets_widgets_list_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Widgets", "WidgetsListController");
ZONELY_MVC_CODE,
    ],
    'controller_url_widgets_widgets_reorder_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Widgets", "WidgetsReorderController");
ZONELY_MVC_CODE,
    ],
    'controller_url_widgets_widgets_delete_selected_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Widgets", "WidgetsDeleteSelectedController");
ZONELY_MVC_CODE,
    ],
    'controller_url_widgets_widgets_add_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Widgets", "WidgetsAddController");
ZONELY_MVC_CODE,
    ],
];
