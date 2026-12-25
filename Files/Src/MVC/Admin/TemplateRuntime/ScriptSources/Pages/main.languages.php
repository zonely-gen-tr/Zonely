<?php

return [
    'value_msgids' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode($msgids, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
ZONELY_MVC_CODE,
    ],
    'controller_url_languages_languages_list_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Languages", "LanguagesListController");
ZONELY_MVC_CODE,
    ],
    'controller_url_languages_languages_set_default_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers('Languages', 'LanguagesSetDefaultController');
ZONELY_MVC_CODE,
    ],
    'controller_url_languages_languages_toggle_status_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers('Languages', 'LanguagesToggleStatusController');
ZONELY_MVC_CODE,
    ],
    'controller_url_languages_languages_reorder_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Languages", "LanguagesReorderController");
ZONELY_MVC_CODE,
    ],
    'controller_url_languages_languages_delete_selected_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Languages", "LanguagesDeleteSelectedController");
ZONELY_MVC_CODE,
    ],
    'controller_url_languages_languages_add_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Languages", "LanguagesAddController");
ZONELY_MVC_CODE,
    ],
];
