<?php

return [
    'controller_url_popup_popup_list_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Popup", "PopupListController");
ZONELY_MVC_CODE,
    ],
    'controller_url_popup_popup_reorder_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Popup", "PopupReorderController");
ZONELY_MVC_CODE,
    ],
    'controller_url_popup_popup_delete_selected_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Popup", "PopupDeleteSelectedController");
ZONELY_MVC_CODE,
    ],
    'controller_url_popup_popup_add_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Popup", "PopupAddController");
ZONELY_MVC_CODE,
    ],
];
