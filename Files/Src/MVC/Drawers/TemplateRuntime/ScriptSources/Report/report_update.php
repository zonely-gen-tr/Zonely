<?php

return [
    'controller_url_reports_reports_detail_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers('Reports', 'ReportsDetailController');
ZONELY_MVC_CODE,
    ],
    'controller_url_reports_reports_update_status_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers('Reports', 'ReportsUpdateStatusController');
ZONELY_MVC_CODE,
    ],
    'value_report_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo max(0, (int)($reportId ?? get('id')));
ZONELY_MVC_CODE,
    ],
];
