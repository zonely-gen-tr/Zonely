<?php

return [
    'if_graphics_game_marketing' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$graphicsHostName = strtolower((string)($_SERVER['HTTP_HOST'] ?? ''));
$graphicsHostName = preg_replace('/:\d+$/', '', $graphicsHostName);
$graphicsHostName = preg_replace('/^www\./', '', $graphicsHostName);
$graphicsIsSandbox = (function_exists('zonely_mvc_is_sandbox_demo_host') && \zonely_mvc_is_sandbox_demo_host());
$graphicsDemoSelector = (string)($_COOKIE['demoSelector'] ?? '');
$graphicsShowPlayerPulse = ((int)($addons['ingame'] ?? 0) === 1)
    || trim((string)($getSettings['ingameServer'] ?? '')) !== ''
    || ($graphicsIsSandbox && !in_array($graphicsDemoSelector, ['2', '6'], true));
if ($graphicsShowPlayerPulse):
ZONELY_MVC_CODE,
    ],
    'end_if_graphics_game_marketing' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'prepare_graphics_host' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$graphicsHost = $_SERVER['HTTP_HOST'] ?? 'default';
$graphicsSiteKey = strtolower(trim($graphicsHost));
$graphicsSiteKey = preg_replace('/^www\./i', '', $graphicsSiteKey);
$graphicsSiteKey = preg_replace('/[^a-z0-9._-]+/', '-', $graphicsSiteKey);
$graphicsSiteKey = trim($graphicsSiteKey, '-.');
if ($graphicsSiteKey === '') {
  $graphicsSiteKey = 'default';
}
$graphicsSiteKey = substr($graphicsSiteKey, 0, 120);

if (!function_exists('graphicsControllerUrl')) {
  function graphicsControllerUrl(string $main, string $container, array $params = []): string
  {
    $base = function_exists('getControllers')
      ? getControllers($main, $container)
      : "/Files/Controllers/ControllersAll.php?main={$main}&container={$container}";

    if (!empty($params)) {
      $base .= (strpos($base, '?') === false ? '?' : '&') . http_build_query($params);
    }

    return $base;
  }
}

$graphicsDashboardEndpoint = !empty($GLOBALS['__ZONELY_LOCAL_PREVIEW__'])
  ? mvc_endpoint_url('admin_graphics_dashboard')
  : graphicsControllerUrl('Handlers', 'AdminHandlers', ['zonely_graphics_api' => 1]);
$graphicsDashboardUrl = static function (string $action) use ($graphicsDashboardEndpoint): string {
  return $graphicsDashboardEndpoint
    . (strpos($graphicsDashboardEndpoint, '?') === false ? '?' : '&')
    . 'action=' . rawurlencode($action);
};

$graphicsEndpoints = [
  'liveChart'      => $graphicsDashboardUrl('chart'),
  'graphicsPie'    => $graphicsDashboardUrl('products'),
  'productSales'   => $graphicsDashboardUrl('products'),
  'cosmeticsData'  => mvc_endpoint_url('cosmetics_data'),
  'wafStats'       => $graphicsDashboardUrl('traffic'),
  'summary'        => $graphicsDashboardUrl('summary'),
  'statsTrend'     => $graphicsDashboardUrl('trend'),
  'authSummary'    => $graphicsDashboardUrl('auth-summary'),
  'authTrend'      => $graphicsDashboardUrl('auth-trend'),
  'authFallback'   => $graphicsDashboardUrl('auth-trend'),
  'supportSummary' => $graphicsDashboardUrl('support-summary'),
  'supportTrend'   => $graphicsDashboardUrl('support-trend'),
  'topUsers'       => $graphicsDashboardUrl('top-users'),
  'roleUsers'      => graphicsControllerUrl('Perms', 'PermsRoleUsersController'),
  'usersList'      => $graphicsDashboardUrl('users'),
  'supportsList'   => $graphicsDashboardUrl('supports'),
  'premiumSupports' => $graphicsDashboardUrl('supports-premium'),
  'schedules'       => graphicsControllerUrl('Schedules', 'SchedulesController'),
  'ordersList'      => $graphicsDashboardUrl('orders'),
];
require_once rtrim((string)__ROOT__, '/\\') . '/Files/Src/MVC/Admin/Support/DashboardPresentation.php';
try {
    $graphicsRoleCatalog = zonely_admin_role_catalog($db);
} catch (Throwable $error) {
    error_log('[Zonely Admin Roles] ' . $error->getMessage());
    $graphicsRoleCatalog = [];
}
ZONELY_MVC_CODE,
    ],
    'if_in_array_logs_json_decode_get_merged_permissions_get_admin_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("logs", json_decode(getMergedPermissions($getAdmin["id"])))):
ZONELY_MVC_CODE,
    ],
    'end_if_admin_main_graphics' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_in_array_logs_json_decode_get_merged_permissions_get_admin_id_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("logs", json_decode(getMergedPermissions($getAdmin["id"])))):
ZONELY_MVC_CODE,
    ],
    'end_if_admin_main_graphics_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_in_array_logs_json_decode_get_merged_permissions_get_admin_id_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("logs", json_decode(getMergedPermissions($getAdmin["id"])))):
ZONELY_MVC_CODE,
    ],
    'prepare_sold_total_stmt' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$soldTotalStmt = $db->query("SELECT COUNT(*) FROM productlicenses");
          $totalSold = (int) $soldTotalStmt->fetchColumn();

          $bestStmt = $db->query("
    SELECT productid AS best_id, COUNT(*) AS sold_count
    FROM productlicenses
    GROUP BY productid
    ORDER BY sold_count DESC
    LIMIT 1
");
          $bestRow = $bestStmt->fetch(PDO::FETCH_ASSOC);
          $bestId  = $bestRow ? (int)$bestRow['best_id'] : null;

          if ($bestId !== null) {
            $productStmt = $db->prepare("
      SELECT
        P.*,
        PC.name        AS category_name,
        PC.id          AS kategoriID,
        P.name         AS namex,
        P.id           AS idx,
        P.image_id     AS image_idx,
        P.image_type   AS image_typex
      FROM products P
      INNER JOIN productcategories PC ON PC.id = P.categoryID
      ORDER BY
        CASE WHEN P.id = :bestId THEN 0 ELSE 1 END,
        P.id ASC
    ");
            $productStmt->execute(['bestId' => $bestId]);
          } else {
            $productStmt = $db->query("
      SELECT
        P.*,
        PC.name        AS category_name,
        PC.id          AS kategoriID,
        P.name         AS namex,
        P.id           AS idx,
        P.image_id     AS image_idx,
        P.image_type   AS image_typex
      FROM products P
      INNER JOIN productcategories PC ON PC.id = P.categoryID
      ORDER BY P.id ASC
    ");
          }
          $productList = $productStmt->fetchAll(PDO::FETCH_ASSOC);
ZONELY_MVC_CODE,
    ],
    'value_total_sold' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $totalSold;
ZONELY_MVC_CODE,
    ],
    'loop_foreach_product_list_as_product_index_product' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
foreach ($productList as $productIndex => $product):
ZONELY_MVC_CODE,
    ],
    'prepare_display_label' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$displayLabel = $product['namex'];
                          $printed = false;
                          $plugs = json_decode($product['plugin_data']  ?? '[]', true);
                          if (is_array($plugs) && count($plugs) > 0) {
                            $first = $plugs[0];
                            if (isset($first['order'])) {
                              $displayLabel = sprintf(
                                "%s",
                                ($first['name'] ?? '')
                              );
                              $printed = true;
                            }
                          }

                          if (!$printed) {
                            $skins = json_decode($product['skin_data'] ?? '[]', true);
                            if (is_array($skins) && count($skins) > 0) {
                              $first = $skins[0];
                              $labelPart = $first['mcname'] ?? $first['name'] ?? $product['namex'];
                              $displayLabel = sprintf("%s Skini", $labelPart);
                              $printed = true;
                            }
                          }

                          if (!$printed) {
                            $cos = json_decode($product['cosmetic_data'] ?? '[]', true);
                            if (is_array($cos) && count($cos) > 0) {
                              $first = $cos[0];
                              if ($first["name"]) {
                                $labelPart = $first["name"] . " " . _('Kozmetiği');
                              } else {
                                $labelPart = '<span
                                                                                                id="cosmetic_text_' . $product['idx'] . '"
                                                                                                data-id="' . $first["cosmetic_id"] . '"
                                                                                                data-type="' . $first["cosmetic_type"] . '"
                                                                                                class="cosmetic-container">
                                                                                            </span> ' . _('Kozmetiği');
                              }
                              $displayLabel = $labelPart;
                              $printed = true;
                            }
                          }
ZONELY_MVC_CODE,
    ],
    'prepare_pid' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$pid = (int)$product['idx'];
ZONELY_MVC_CODE,
    ],
    'prepare_is_active_product' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$isActiveProduct = ($productIndex === 0);
ZONELY_MVC_CODE,
    ],
    'value_is_active_product' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $isActiveProduct ? 'active' : '';
ZONELY_MVC_CODE,
    ],
    'value_product' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $product['idx'];
ZONELY_MVC_CODE,
    ],
    'value_product_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $product['idx'];
ZONELY_MVC_CODE,
    ],
    'value_product_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $product['idx'];
ZONELY_MVC_CODE,
    ],
    'if_isset_product_plugin_data_isset_product_cosmetic_data_isset_produ' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (!isset($product["plugin_data"]) && !isset($product["cosmetic_data"]) && !isset($product["skin_data"])):
ZONELY_MVC_CODE,
    ],
    'value_product_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $product["image_idx"] . '.' . $product["image_typex"];
ZONELY_MVC_CODE,
    ],
    'end_if_admin_main_graphics_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'value_display_label' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $displayLabel;
ZONELY_MVC_CODE,
    ],
    'value_product_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $product["category_name"];
ZONELY_MVC_CODE,
    ],
    'end_loop_admin_main_graphics' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'loop_foreach_product_list_as_product_index_product_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
foreach ($productList as $productIndex => $product):
ZONELY_MVC_CODE,
    ],
    'prepare_pid_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$pid = (int)$product['idx'];
ZONELY_MVC_CODE,
    ],
    'prepare_is_active_product_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$isActiveProduct = ($productIndex === 0);
ZONELY_MVC_CODE,
    ],
    'value_is_active_product_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $isActiveProduct ? 'show active' : '';
ZONELY_MVC_CODE,
    ],
    'value_pid' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $pid;
ZONELY_MVC_CODE,
    ],
    'value_product_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $product['idx'];
ZONELY_MVC_CODE,
    ],
    'end_loop_admin_main_graphics_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'value_get_settings' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getSettings["cashName"];
ZONELY_MVC_CODE,
    ],
    'value_get_settings_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getSettings["cashName"];
ZONELY_MVC_CODE,
    ],
    'end_if_admin_main_graphics_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
];
