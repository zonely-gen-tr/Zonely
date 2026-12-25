<?php

return [
    'value_updates_widget_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($updatesWidgetId, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_zonely_api_url' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode($zonelyApiUrl, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
ZONELY_MVC_CODE,
    ],
];
