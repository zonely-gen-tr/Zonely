<?php

return [
    'value_ai_endpoint' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode($aiEndpoint);
ZONELY_MVC_CODE,
    ],
    'value_auth_summary_url' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode($authSummaryUrl);
ZONELY_MVC_CODE,
    ],
    'value_summary_url' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode($summaryUrl);
ZONELY_MVC_CODE,
    ],
    'value_trend_url' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode($trendUrl);
ZONELY_MVC_CODE,
    ],
    'value_monthly_url' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode($monthlyUrl);
ZONELY_MVC_CODE,
    ],
    'value_auth_trend_url' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode($authTrendUrl);
ZONELY_MVC_CODE,
    ],
    'value_support_trend_url' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode($supportTrendUrl);
ZONELY_MVC_CODE,
    ],
    'value_top_users_url' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode($topUsersUrl);
ZONELY_MVC_CODE,
    ],
    'value_recent_stats_url' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode($recentStatsUrl);
ZONELY_MVC_CODE,
    ],
    'value_charts_list_url' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode($chartsListUrl);
ZONELY_MVC_CODE,
    ],
    'value_charts_visitors_url' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode($chartsVisitorsUrl);
ZONELY_MVC_CODE,
    ],
    'value_graphics_pie_url' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode($graphicsPieUrl);
ZONELY_MVC_CODE,
    ],
    'value_credit_leaders_url' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode($creditLeadersUrl);
ZONELY_MVC_CODE,
    ],
    'value_campaign_leaders_url' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode($campaignLeadersUrl);
ZONELY_MVC_CODE,
    ],
    'value_waf_stats_url' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode($wafStatsUrl);
ZONELY_MVC_CODE,
    ],
    'value_broadcasts_list_url' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode($broadcastsListUrl);
ZONELY_MVC_CODE,
    ],
    'value_broadcasts_add_url' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode($broadcastsAddUrl);
ZONELY_MVC_CODE,
    ],
    'value_broadcast_csrf_fields' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode($broadcastCsrfFields, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
ZONELY_MVC_CODE,
    ],
    'value_broadcast_csrf_token' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode($broadcastCsrfToken);
ZONELY_MVC_CODE,
    ],
];
