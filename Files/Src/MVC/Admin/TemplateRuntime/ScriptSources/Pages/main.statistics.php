<?php

return [
    'controller_url_statistics_statistics_summary_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Statistics", "StatisticsSummaryController");
ZONELY_MVC_CODE,
    ],
    'controller_url_statistics_statistics_trend_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Statistics", "StatisticsTrendController");
ZONELY_MVC_CODE,
    ],
    'controller_url_statistics_statistics_monthly_report_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Statistics", "StatisticsMonthlyReportController");
ZONELY_MVC_CODE,
    ],
    'controller_url_statistics_statistics_list_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Statistics", "StatisticsListController");
ZONELY_MVC_CODE,
    ],
    'controller_url_statistics_statistics_top_users_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Statistics", "StatisticsTopUsersController");
ZONELY_MVC_CODE,
    ],
    'controller_url_statistics_statistics_meta_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Statistics", "StatisticsMetaController");
ZONELY_MVC_CODE,
    ],
    'controller_url_statistics_statistics_export_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Statistics", "StatisticsExportController");
ZONELY_MVC_CODE,
    ],
    'controller_url_statistics_statistics_support_summary_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Statistics", "StatisticsSupportSummaryController");
ZONELY_MVC_CODE,
    ],
    'controller_url_statistics_statistics_support_trend_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Statistics", "StatisticsSupportTrendController");
ZONELY_MVC_CODE,
    ],
    'controller_url_statistics_statistics_auth_summary_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Statistics", "StatisticsAuthSummaryController");
ZONELY_MVC_CODE,
    ],
    'controller_url_statistics_statistics_auth_trend_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Statistics", "StatisticsAuthTrendController");
ZONELY_MVC_CODE,
    ],
    'value_cash_name' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode((string)$cashName, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
ZONELY_MVC_CODE,
    ],
];
