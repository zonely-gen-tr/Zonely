<?php

return [
    'value_cursor_type_meta' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode($cursorTypeMeta ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG);
ZONELY_MVC_CODE,
    ],
    'controller_url_cursors_cursors_update_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Cursors", "CursorsUpdateController");
ZONELY_MVC_CODE,
    ],
];
