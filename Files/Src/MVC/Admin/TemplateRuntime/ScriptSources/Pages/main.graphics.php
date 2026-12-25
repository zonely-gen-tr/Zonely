<?php

return [
    'value_graphics_role_catalog' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode($graphicsRoleCatalog ?? [], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
ZONELY_MVC_CODE,
    ],
    'value_graphics_current_admin_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)($getAdmin['id'] ?? $getAccount['id'] ?? 0);
ZONELY_MVC_CODE,
    ],
    'value_get_settings' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getSettings["cashName"];
ZONELY_MVC_CODE,
    ],
    'controller_url_charts_graphics_sales_list_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (isset($graphicsDashboardUrl) && is_callable($graphicsDashboardUrl))
    ? $graphicsDashboardUrl('product-sales')
    : mvc_endpoint_url('admin_graphics_dashboard') . '?action=product-sales';
ZONELY_MVC_CODE,
    ],
    'value_get_settings_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getSettings["cashName"];
ZONELY_MVC_CODE,
    ],
    'value_get_settings_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getSettings["cashName"];
ZONELY_MVC_CODE,
    ],
    'controller_url_charts_graphics_pie_list_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (isset($graphicsDashboardUrl) && is_callable($graphicsDashboardUrl))
    ? $graphicsDashboardUrl('pie')
    : mvc_endpoint_url('admin_graphics_dashboard') . '?action=pie';
ZONELY_MVC_CODE,
    ],
    'value_get_settings_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getSettings["cashName"];
ZONELY_MVC_CODE,
    ],
    'value_get_settings_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getSettings["cashName"];
ZONELY_MVC_CODE,
    ],
    'value_get_settings_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getSettings["cashName"];
ZONELY_MVC_CODE,
    ],
    'value_get_settings_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getSettings["cashName"];
ZONELY_MVC_CODE,
    ],
    'value_graphics_endpoints' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode($graphicsEndpoints);
ZONELY_MVC_CODE,
    ],
    'value_get_settings_final' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode($getSettings["cashName"]);
ZONELY_MVC_CODE,
    ],
    'controller_url_charts_credit_leaders_list_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (isset($graphicsDashboardUrl) && is_callable($graphicsDashboardUrl))
    ? $graphicsDashboardUrl('credit-leaders')
    : mvc_endpoint_url('admin_graphics_dashboard') . '?action=credit-leaders';
ZONELY_MVC_CODE,
    ],
    'value_get_settings_detail' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getSettings["cashName"];
ZONELY_MVC_CODE,
    ],
    'value_get_settings_summary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getSettings["cashName"];
ZONELY_MVC_CODE,
    ],
    'value_get_settings_current' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getSettings["cashName"];
ZONELY_MVC_CODE,
    ],
    'value_graphics_endpoints_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode($graphicsEndpoints);
ZONELY_MVC_CODE,
    ],
    'value_graphics_player_pulse_config' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$graphicsGame = strtolower(trim((string)($addons['game'] ?? 'minecraft')));
if ($graphicsGame === '') {
    $graphicsGame = 'minecraft';
}
$graphicsServer = trim((string)($getSettings['ingameServer'] ?? ''));
echo json_encode([
    'game' => $graphicsGame,
    'server' => $graphicsServer,
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
ZONELY_MVC_CODE,
    ],
    'prepare_users_url' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$usersUrl = (string)($graphicsEndpoints['usersList'] ?? '');
ZONELY_MVC_CODE,
    ],
    'value_users_url' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $usersUrl;
ZONELY_MVC_CODE,
    ],
];
