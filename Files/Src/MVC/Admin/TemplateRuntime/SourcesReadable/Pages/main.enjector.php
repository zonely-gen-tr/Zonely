<?php

return [
    'if_headers_sent_setcookie_zonely_ai_chats_v1_time_3600_get_merged_pe' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (!headers_sent()) {
  setcookie('zonely_ai_chats_v1', '', time() - 3600, '/');
}
getMergedPermissionsSelected($getAccount["id"], "histories");
$aiEndpoint = mvc_endpoint_url('ai_enjector');
$aiControllerUrl = function ($main, $container) {
  if (!function_exists('getControllers')) {
    return '';
  }
  $url = getControllers($main, $container);
  return $url ? html_entity_decode($url, ENT_QUOTES, 'UTF-8') : '';
};
$authSummaryUrl = $aiControllerUrl("Statistics", "StatisticsAuthSummaryController");
$summaryUrl = $aiControllerUrl("Statistics", "StatisticsSummaryController");
$trendUrl = $aiControllerUrl("Statistics", "StatisticsTrendController");
$monthlyUrl = $aiControllerUrl("Statistics", "StatisticsMonthlyReportController");
$authTrendUrl = $aiControllerUrl("Statistics", "StatisticsAuthTrendController");
$supportTrendUrl = $aiControllerUrl("Statistics", "StatisticsSupportTrendController");
$topUsersUrl = $aiControllerUrl("Statistics", "StatisticsTopUsersController");
$recentStatsUrl = $aiControllerUrl("Statistics", "StatisticsRecentController");
$chartsListUrl = $aiControllerUrl("Charts", "GraphicsListController");
$chartsVisitorsUrl = $aiControllerUrl("Charts", "GraphicsVisitorsController");
$graphicsPieUrl = $aiControllerUrl("Charts", "GraphicsPieListController");
$creditLeadersUrl = $aiControllerUrl("Charts", "CreditLeadersListController");
$campaignLeadersUrl = $aiControllerUrl("Charts", "MainListenerController");
$wafStatsUrl = $aiControllerUrl("Waf", "WafDashboardStatsController");
$broadcastsListUrl = $aiControllerUrl("broadcasts", "broadcastsListController");
$broadcastsAddUrl = $aiControllerUrl("broadcasts", "broadcastsAddController");
$broadcastCsrfToken = '';
$broadcastCsrfFields = [];
if (defined('__ROOT__')) {
  $csrfPath = rtrim((string)__ROOT__, '/\\') . "/Files/Middlewares/csrf/csrf.php";
  if (is_file($csrfPath)) {
    require_once($csrfPath);
    if (class_exists('CSRF')) {
      $broadcastCsrf = new CSRF('csrf-sessions', 'csrf-token');
      if (method_exists($broadcastCsrf, 'string')) {
        $broadcastCsrfToken = (string)$broadcastCsrf->string('insertbroadcasts');
      }
      if (method_exists($broadcastCsrf, 'input')) {
        $csrfHtml = (string)$broadcastCsrf->input('insertbroadcasts');
        if ($csrfHtml !== '' && preg_match_all('~<input[^>]+>~i', $csrfHtml, $nodes)) {
          foreach (($nodes[0] ?? []) as $node) {
            $name = '';
            $value = '';
            if (preg_match('~\bname\s*=\s*"([^"]+)"~i', $node, $mName)) {
              $name = html_entity_decode(trim((string)$mName[1]), ENT_QUOTES, 'UTF-8');
            }
            elseif (preg_match("~\\bname\\s*=\\s*'([^']+)'~i", $node, $mName2)) {
              $name = html_entity_decode(trim((string)$mName2[1]), ENT_QUOTES, 'UTF-8');
            }
            if (preg_match('~\bvalue\s*=\s*"([^"]*)"~i', $node, $mVal)) {
              $value = html_entity_decode((string)$mVal[1], ENT_QUOTES, 'UTF-8');
            }
            elseif (preg_match("~\\bvalue\\s*=\\s*'([^']*)'~i", $node, $mVal2)) {
              $value = html_entity_decode((string)$mVal2[1], ENT_QUOTES, 'UTF-8');
            }
            if ($name !== '' && !array_key_exists($name, $broadcastCsrfFields)) {
              $broadcastCsrfFields[$name] = $value;
            }
          }
        }
      }
    }
  }
}
ZONELY_MVC_CODE,
    ],
];
