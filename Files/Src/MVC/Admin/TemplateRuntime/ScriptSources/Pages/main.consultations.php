<?php

return [
    'controller_url_consultations_consultations_list_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Consultations", "ConsultationsListController");
ZONELY_MVC_CODE,
    ],
    'controller_url_consultations_consultations_reorder_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Consultations", "ConsultationsReorderController");
ZONELY_MVC_CODE,
    ],
    'controller_url_consultations_consultations_messages_delete_selected_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Consultations", "ConsultationsMessagesDeleteSelectedController");
ZONELY_MVC_CODE,
    ],
    'controller_url_consultations_consultations_messages_reorder_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Consultations", "ConsultationsMessagesReorderController");
ZONELY_MVC_CODE,
    ],
    'controller_url_consultations_consultations_delete_selected_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Consultations", "ConsultationsDeleteSelectedController");
ZONELY_MVC_CODE,
    ],
];
