<?php

return [
    'value_cursor_type_meta' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode($cursorTypeMeta, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
ZONELY_MVC_CODE,
    ],
    'controller_url_cursors_cursors_list_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Cursors", "CursorsListController");
ZONELY_MVC_CODE,
    ],
    'value_cursor_empty_image' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($cursorEmptyImage, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'controller_url_cursors_cursors_delete_selected_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Cursors", "CursorsDeleteSelectedController");
ZONELY_MVC_CODE,
    ],
    'controller_url_cursors_cursors_add_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Cursors", "CursorsAddController");
ZONELY_MVC_CODE,
    ],
];
