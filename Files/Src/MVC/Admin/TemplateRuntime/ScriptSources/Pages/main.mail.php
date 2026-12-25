<?php

return [
    'value_google_email_endpoints' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode($googleMailEndpoints, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
ZONELY_MVC_CODE,
    ],
    'controller_url_settings_email_editor_settings_update_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Settings", "MailEditorSettingsUpdateController");
ZONELY_MVC_CODE,
    ],
];
