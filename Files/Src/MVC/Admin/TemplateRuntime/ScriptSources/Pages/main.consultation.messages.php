<?php

return [
    'controller_url_consultations_consultations_messages_list_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Consultations", "ConsultationsMessagesListController");
ZONELY_MVC_CODE,
    ],
    'controller_url_consultations_consultations_messages_reorder_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Consultations", "ConsultationsMessagesReorderController");
ZONELY_MVC_CODE,
    ],
    'controller_url_consultations_consultations_messages_delete_selected_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Consultations", "ConsultationsMessagesDeleteSelectedController");
ZONELY_MVC_CODE,
    ],
];
