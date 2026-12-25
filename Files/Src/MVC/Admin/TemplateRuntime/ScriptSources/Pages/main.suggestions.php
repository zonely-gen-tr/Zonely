<?php

return [
    'controller_url_suggestions_suggestions_list_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Suggestions", "SuggestionsListController");
ZONELY_MVC_CODE,
    ],
    'controller_url_suggestions_suggestions_reorder_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Suggestions", "SuggestionsReorderController");
ZONELY_MVC_CODE,
    ],
    'controller_url_suggestions_suggestions_delete_selected_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Suggestions", "SuggestionsDeleteSelectedController");
ZONELY_MVC_CODE,
    ],
];
