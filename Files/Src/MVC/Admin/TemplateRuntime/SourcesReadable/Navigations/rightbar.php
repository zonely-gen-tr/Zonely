<?php
require_once __DIR__.'/../../../../I18n/Runtime.php';


return [
    'if_player_bug_report_menu' => ['kind' => 'php', 'code' => 'if (zonely_admin_can_manage_player_bug_reports($getAdmin["id"] ?? $getAccount["id"] ?? 0)):'],
    'player_bug_report_menu_active' => ['kind' => 'echo', 'code' => 'zonely_admin_canonical_route($route ?? "") === "oyuncu-hata-bildirimleri" ? "active" : ""'],
    'end_player_bug_report_menu' => ['kind' => 'php', 'code' => 'endif;'],
    "render_traffic_menu" => ['kind'=>'php','code'=>'require_once __ROOT__.\'/Files/Src/MVC/Services/TrafficService.php\'; if (\\Zonely\\MVC\\Services\\TrafficService::authorized()) echo (\'<div class="menu-item"><a class="menu-link py-2 align-items-center gap-2" href="/admin/traffic"><span class="menu-title">\'.htmlspecialchars(\\mvc_i18n_label(\'ui_7f0e8d5d84f5fa1c\'), ENT_QUOTES | ENT_SUBSTITUTE, \'UTF-8\').\'</span></a></div>\');'],

    'if_rewardgames_permissions' => ['kind' => 'php', 'code' => '$rewardMenuUser = (int)($getAdmin["id"] ?? $getAccount["id"] ?? 0); $rewardMenuPermissions = $rewardMenuUser > 0 && function_exists("getMergedPermissions") ? zonely_admin_navigation_permissions($rewardMenuUser) : []; if (is_string($rewardMenuPermissions)) $rewardMenuPermissions = json_decode($rewardMenuPermissions, true); if (is_array($rewardMenuPermissions) && (in_array("games", $rewardMenuPermissions, true) || in_array("addons", $rewardMenuPermissions, true))):'],
    'end_rewardgames_permissions' => ['kind' => 'php', 'code' => 'endif;'],
    'choosetowin_menu_visibility' => ['kind' => 'echo', 'code' => 'empty($addons["choose_to_win"] ?? 0) ? \'hidden style="display:none!important"\' : \'\''],
    'spintowin_menu_visibility' => ['kind' => 'echo', 'code' => 'empty($addons["spin_to_win"] ?? 0) ? \'hidden style="display:none!important"\' : \'\''],
    'if_treas_settings' => ['kind' => 'php', 'code' => 'if (in_array("settings", zonely_admin_navigation_permissions($getAdmin["id"]), true)):'],
    'end_treas_settings' => ['kind' => 'php', 'code' => 'endif;'],
    'if_choosetowin_enabled'=>['kind'=>'php','code'=>'if (!empty($addons["choose_to_win"] ?? 0)):'],
    'end_choosetowin_enabled'=>['kind'=>'php','code'=>'endif;'],
    'if_spintowin_enabled'=>['kind'=>'php','code'=>'if (!empty($addons["spin_to_win"] ?? 0)):'],
    'end_spintowin_enabled'=>['kind'=>'php','code'=>'endif;'],
    'if_in_array_users_json_decode_get_merged_permissions_get_admin_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("users", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'request_route' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "main.account") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_in_array_perms_json_decode_get_merged_permissions_get_admin_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("perms", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'request_route_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "main.permissions") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'end_if_admin_rightbar_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_in_array_users_json_decode_get_merged_permissions_get_admin_id_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("users", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'request_route_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "main.tasks") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'end_if_admin_rightbar_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_in_array_engellemeler_json_decode_get_merged_permissions_get_admi' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("engellemeler", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'request_route_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "main.banneds") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'end_if_admin_rightbar_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_in_array_areas_json_decode_get_merged_permissions_get_admin_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("areas", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'request_route_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "main.areas") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'end_if_admin_rightbar_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'request_route_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "main.meeting") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'if_in_array_users_json_decode_get_merged_permissions_get_admin_id_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("users", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'end_if_admin_rightbar_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_in_array_users_json_decode_get_merged_permissions_get_admin_id_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("users", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'value_get_settings' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getSettings["cashName"];
ZONELY_MVC_CODE,
    ],
    'end_if_admin_rightbar_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_in_array_users_json_decode_get_merged_permissions_get_admin_id_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("users", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'end_if_admin_rightbar_final' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_in_array_histories_json_decode_get_merged_permissions_get_admin_i' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("histories", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'request_route_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "main.statistics") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'end_if_admin_rightbar_detail' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_addons_smm_panel_0_1' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (($addons["smmPanel"] ?? 0) == 1):
ZONELY_MVC_CODE,
    ],
    'if_in_array_products_json_decode_get_merged_permissions_get_admin_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("products", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'request_route_final' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "main.smm") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'end_if_admin_rightbar_summary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'end_if_admin_rightbar_current' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_in_array_products_json_decode_get_merged_permissions_get_admin_id_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("products", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'request_route_detail' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "main.store") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'end_if_admin_rightbar_next' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_in_array_products_json_decode_get_merged_permissions_get_admin_id_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("products", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'if_addons_advertising_1' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($addons["advertising"] == 1):
ZONELY_MVC_CODE,
    ],
    'request_route_summary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "main.advertising") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'end_if_admin_rightbar_previous' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_in_array_licenses_json_decode_get_merged_permissions_get_admin_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("licenses", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'request_route_current' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "main.license") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_in_array_histories_json_decode_get_merged_permissions_get_admin_i_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("histories", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'request_route_next' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "main.histories") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_in_array_packets_json_decode_get_merged_permissions_get_admin_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("packets", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'request_route_previous' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "main.packets") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_in_array_redemptions_json_decode_get_merged_permissions_get_admin' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("redemptions", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'additional_request_route' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "main.redemptions") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_in_array_campaing_json_decode_get_merged_permissions_get_admin_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("campaing", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'extended_additional_request_route' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "main.campaings") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_addons_tebex_store_status_1_addons_shopier_status_1' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($addons['tebexStoreStatus'] != 1 && $addons['shopierStatus'] != 1):
ZONELY_MVC_CODE,
    ],
    'if_in_array_creditdisplay_json_decode_get_merged_permissions_get_adm' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("creditdisplay", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'extended_extended_additional_request_route' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "main.creditdisplay") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_in_array_goals_json_decode_get_merged_permissions_get_admin_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("goals", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_additional_request_route' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "main.goals") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_in_array_variants_json_decode_get_merged_permissions_get_admin_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("variants", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_additional_request_route' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "main.variants") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_addons_smm_panel_0_0' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (($addons["smmPanel"] ?? 0) == 0):
ZONELY_MVC_CODE,
    ],
    'if_addons_ingame_1' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($addons["ingame"] != 1):
ZONELY_MVC_CODE,
    ],
    'if_in_array_hosting_json_decode_get_merged_permissions_get_admin_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("hosting", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_additional_request_route' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "main.hosting") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_addons_gold_status_1' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($addons["goldStatus"] == 1):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_additional_request_route' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "main.gold") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_addons_ingame_1_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($addons["ingame"] == 1):
ZONELY_MVC_CODE,
    ],
    'if_in_array_servers_json_decode_get_merged_permissions_get_admin_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("servers", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_additional_request_route' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "main.servers") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_in_array_shopsettings_json_decode_get_merged_permissions_get_admi' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("shopsettings", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "main.shopsettings") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_in_array_support_json_decode_get_merged_permissions_get_admin_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("support", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "main.support") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_in_array_support_json_decode_get_merged_permissions_get_admin_id_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("support", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "main.support") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_in_array_support_json_decode_get_merged_permissions_get_admin_id_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("support", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "main.support") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_in_array_supportcenter_json_decode_get_merged_permissions_get_adm' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("supportcenter", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "main.help") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_in_array_supportcenter_json_decode_get_merged_permissions_get_adm_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("supportcenter", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "main.support") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_addons_reportsystem_1' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($addons["reportsystem"] == 1):
ZONELY_MVC_CODE,
    ],
    'if_in_array_reports_json_decode_get_merged_permissions_get_admin_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("reports", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "main.reports") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_in_array_supportsettings_json_decode_get_merged_permissions_get_a' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("supportsettings", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "main.supportsettings") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_in_array_broadcasts_json_decode_get_merged_permissions_get_admin' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("broadcasts", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "broadcasts" && get("target") == "broadcasts") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_in_array_notifications_json_decode_get_merged_permissions_get_adm' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("notifications", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "main.bildiri") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_in_array_comments_json_decode_get_merged_permissions_get_admin_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("comments", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "main.broadcasts" && get("target") == "comment") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_in_array_consultations_json_decode_get_merged_permissions_get_adm' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("consultations", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "main.consultations") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_in_array_consultations_json_decode_get_merged_permissions_get_adm_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("consultations", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "main.consultation.messages") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_in_array_consultations_json_decode_get_merged_permissions_get_adm_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("consultations", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "main.consultation.sections") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_in_array_users_json_decode_get_merged_permissions_get_admin_id_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("users", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "main.creatorcenter") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_in_array_specialpages_json_decode_get_merged_permissions_get_admi' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("specialpages", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "main.specialpages") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_addons_smm_panel_0_0_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (($addons["smmPanel"] ?? 0) == 0):
ZONELY_MVC_CODE,
    ],
    'if_addons_ingame_1_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($addons["ingame"] != 1):
ZONELY_MVC_CODE,
    ],
    'if_addons_ingame_0' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($addons["ingame"] == 0):
ZONELY_MVC_CODE,
    ],
    'if_in_array_introductions_json_decode_get_merged_permissions_get_adm' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("introductions", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "main.introductions") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_in_array_reviews_json_decode_get_merged_permissions_get_admin_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("reviews", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "main.reviews" && get("target") == "reviews") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_in_array_references_json_decode_get_merged_permissions_get_admin' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("references", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "main.broadcasts" && get("target") == "references") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_in_array_appeals_json_decode_get_merged_permissions_get_admin_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("appeals", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "main.appeals" && get("target") == "appeals") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_in_array_appeals_json_decode_get_merged_permissions_get_admin_id_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("appeals", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "main.appeals" && get("target") == "appeals") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'lottery_addon_menu' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_LOTTERY_MENU'
$lotteryMenuAccount = (int)($getAccount['id'] ?? $getAdmin['id'] ?? 0);
if ($lotteryMenuAccount === 1 && function_exists('mvc_request_domain') &&
    strtolower((string)mvc_request_domain()) === 'themes.zonely.gen.tr'):
    $lotteryMenuDirectory = __ROOT__ . '/Files/Src/MVC/LotteryReview';
    require_once $lotteryMenuDirectory . '/addon-status.php';
    $lotteryMenuInstalled = zonelyLotteryAddonInstalled();
    $lotteryMenuPath = rtrim((string)parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/');
    $lotteryMenuActive = $lotteryMenuInstalled && in_array($lotteryMenuPath, ['/admin/lottery', '/admin/lottery/site'], true);
    $lotteryMenuLocale = str_replace('-', '_', (string)(function_exists('mvc_i18n_language_tag') ? mvc_i18n_language_tag() : ($_SESSION['countryFlags'] ?? 'tr_TR')));
    $lotteryMenuCopy = json_decode((string)file_get_contents($lotteryMenuDirectory . '/module-copy.json'), true);
    $lotteryMenuTitle = $lotteryMenuCopy[$lotteryMenuLocale]['title'] ?? $lotteryMenuCopy['en_US']['title'] ?? 'Lottery';
?>
<div class="menu-item<?= $lotteryMenuInstalled ? '' : ' d-none' ?>" data-lottery-addon-menu<?= $lotteryMenuInstalled ? '' : ' hidden' ?>>
    <a class="menu-link py-2 align-items-center gap-2<?= $lotteryMenuActive ? ' active' : '' ?>" href="/admin/lottery"<?= $lotteryMenuActive ? ' aria-current="page"' : '' ?>>
        <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="tag" class="w-20px h-20px"></i></span>
        <span class="menu-title"><?= htmlspecialchars($lotteryMenuTitle, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></span>
    </a>
</div>
<?php endif;
ZONELY_LOTTERY_MENU,
    ],

    'if_in_array_giveaways_json_decode_get_merged_permissions_get_admin_i' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("giveaways", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "main.giveaway") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_in_array_games_json_decode_get_merged_permissions_get_admin_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("games", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "main.minigames") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_addons_ingame_1_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($addons["ingame"] == 1):
ZONELY_MVC_CODE,
    ],
    'if_in_array_games_json_decode_get_merged_permissions_get_admin_id_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("games", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "main.games") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_addons_ingame_1_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($addons["ingame"] == 1):
ZONELY_MVC_CODE,
    ],
    'if_in_array_votes_json_decode_get_merged_permissions_get_admin_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("votes", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "main.votes") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_in_array_sliders_json_decode_get_merged_permissions_get_admin_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("sliders", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "main.sliders") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_in_array_sliders_json_decode_get_merged_permissions_get_admin_id_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("sliders", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "main.popup") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_addons_crates_1' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($addons["crates"] == 1):
ZONELY_MVC_CODE,
    ],
    'if_in_array_sliders_json_decode_get_merged_permissions_get_admin_id_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("sliders", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "main.crates") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_addons_scratch_1' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($addons["scratch"] == 1):
ZONELY_MVC_CODE,
    ],
    'if_in_array_sliders_json_decode_get_merged_permissions_get_admin_id_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("sliders", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "main.scratch") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_addons_mysteryboxes_1' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($addons["mysteryboxes"] == 1):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "main.mysteryboxes") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_addons_hunt_1' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($addons["hunt"] == 1):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "main.hunt") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_addons_bettings_1' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($addons["bettings"] == 1):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "main.bettings") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_addons_dailychests_1' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($addons["dailychests"] == 1):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "main.dailychests") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_in_array_roadmaps_json_decode_get_merged_permissions_get_admin_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("roadmaps", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "main.roadmaps") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_in_array_seasons_json_decode_get_merged_permissions_get_admin_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("seasons", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "main.seasons") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_in_array_suggestions_json_decode_get_merged_permissions_get_admin' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("suggestions", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "main.suggestions") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_in_array_suggestions_json_decode_get_merged_permissions_get_admin_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("suggestions", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "main.suggestions") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_in_array_routefilters_json_decode_get_merged_permissions_get_admi' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("routefilters", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "main.route-filters") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_addons_ingame_1_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($addons["ingame"] == 1):
ZONELY_MVC_CODE,
    ],
    'if_in_array_auctions_json_decode_get_merged_permissions_get_admin_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("auctions", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "main.auctions") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_in_array_auctions_json_decode_get_merged_permissions_get_admin_id_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("auctions", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_in_array_status_json_decode_get_merged_permissions_get_admin_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("status", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "main.status") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_addons_smm_panel_0_0_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (($addons["smmPanel"] ?? 0) == 0):
ZONELY_MVC_CODE,
    ],
    'if_addons_ingame_1_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($addons["ingame"] != 1):
ZONELY_MVC_CODE,
    ],
    'if_in_array_updates_json_decode_get_merged_permissions_get_admin_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("updates", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "main.update") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_in_array_domains_json_decode_get_merged_permissions_get_admin_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("domains", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "main.dns-editor") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_in_array_themesettings_json_decode_get_merged_permissions_get_adm' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("themesettings", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_in_array_themesettings_json_decode_get_merged_permissions_get_adm_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("themesettings", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "main.theme-settings") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_in_array_settings_json_decode_get_merged_permissions_get_admin_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("settings", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "main.main.settings") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_in_array_settings_json_decode_get_merged_permissions_get_admin_id_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("settings", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "main.main.waf") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_in_array_email_json_decode_get_merged_permissions_get_admin_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("mail", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "main.database") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_in_array_addons_json_decode_get_merged_permissions_get_admin_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("addons", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "cloudflare") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_in_array_addons_json_decode_get_merged_permissions_get_admin_id_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("addons", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "main.addons") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_in_array_ai_json_decode_get_merged_permissions_get_admin_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("ai", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "main.ai.insights") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_in_array_pages_json_decode_get_merged_permissions_get_admin_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("pages", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "main.page") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_in_array_pays_json_decode_get_merged_permissions_get_admin_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("pays", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "main.payment") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_in_array_routefilters_json_decode_get_merged_permissions_get_admi_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("routefilters", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "main.sourcetracker") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_in_array_currencies_json_decode_get_merged_permissions_get_admin' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("currencies", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "main.currencies") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_in_array_languages_json_decode_get_merged_permissions_get_admin_i' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("languages", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "main.languages") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_in_array_logs_json_decode_get_merged_permissions_get_admin_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("logs", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "main.logs") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_in_array_settings_json_decode_get_merged_permissions_get_admin_id_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("settings", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "main.schedules") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_in_array_apikeys_json_decode_get_merged_permissions_get_admin_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("apikeys", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "main.apikeys") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_in_array_convert_json_decode_get_merged_permissions_get_admin_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("convert", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "main.convert") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_in_array_upgrades_json_decode_get_merged_permissions_get_admin_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("upgrades", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "main.upgrade") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_in_array_templates_json_decode_get_merged_permissions_get_admin_i' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("templates", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "main.widgets" && get("target") == "widgets") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_in_array_templates_json_decode_get_merged_permissions_get_admin_i_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("templates", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "main.templates" && get("target") == "templates") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_in_array_templatechanges_json_decode_get_merged_permissions_get_a' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("templatechanges", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "main.templatechanges" && get("target") == "templatechanges") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_in_array_templates_json_decode_get_merged_permissions_get_admin_i_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("templates", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "main.outdated" && get("target") == "outdated") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_in_array_templates_json_decode_get_merged_permissions_get_admin_i_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("templates", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "main.images" && get("target") == "widgets") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_addons_cursors_0_1' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (($addons["cursors"] ?? 0) == 1):
ZONELY_MVC_CODE,
    ],
    'if_in_array_products_json_decode_get_merged_permissions_get_admin_id_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("products", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "main.cursors") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_in_array_templates_json_decode_get_merged_permissions_get_admin_i_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("templates", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (get("route") == "main.health-check" && get("target") == "health-check") ? "active" : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
];
