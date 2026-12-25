<?php

return [
 'render_linked_accounts_menu'=>['kind'=>'php','code'=>"require_once __ROOT__.'/Files/Src/MVC/Services/LinkedAccountService.php'; \\Zonely\\MVC\\Services\\LinkedAccountService::menu();"],
 'render_linked_accounts_bootstrap_menu'=>['kind'=>'php','code'=>"require_once __ROOT__.'/Files/Src/MVC/Services/LinkedAccountService.php'; \\Zonely\\MVC\\Services\\LinkedAccountService::menu(true);"],
    'if_spintowin_enabled'=>['kind'=>'php','code'=>'if (!empty($addons["spin_to_win"] ?? 0)):'],
    'end_spintowin_enabled'=>['kind'=>'php','code'=>'endif;'],
    'if_choosetowin_enabled'=>['kind'=>'php','code'=>'if (!empty($addons["choose_to_win"] ?? 0)):'],
    'end_choosetowin_enabled'=>['kind'=>'php','code'=>'endif;'],
    'if_sidebar_notifications_enabled'=>['kind'=>'php','code'=>'if (!empty($addons["notifications"])):'],
    'end_sidebar_notifications_enabled'=>['kind'=>'php','code'=>'endif;'],
    'if_sidebar_inboxes_enabled'=>['kind'=>'php','code'=>'if (!empty($addons["inboxes"])):'],
    'end_sidebar_inboxes_enabled'=>['kind'=>'php','code'=>'endif;'],
    'run_if_function_exists_zonelyincludeoverrideforroute_basename' => [
        'kind' => 'php',
        'code' => '',
    ],
    'request_route_css_class' => [
        'kind' => 'php',
        'code' => 'echo (get("route") == "profile") ? "active" : null; ',
    ],
    'request_route' => [
        'kind' => 'php',
        'code' => 'echo (get("route") == "chest") ? "active" : null; ',
    ],
    'prepare_count_link' => [
        'kind' => 'php',
        'code' => 'if (!empty($getAccount["id"]) && class_exists("ZonelyBilling") && ZonelyBilling::enabled($getSettings ?? [])) ZonelyBilling::sidebar();
$count = isset($mvcCreditCount) ? (int)$mvcCreditCount : (int)mvc_data(\'mvcCreditCount\', 0);
$link = isset($mvcCreditHref) ? $mvcCreditHref : mvc_data(\'mvcCreditHref\', ($count > 0 ? \'/credit/go\' : \'/credit/load\'));
',
    ],
    'if_not_has_addons_credit_load_addons_credit_load' => [
        'kind' => 'php',
        'code' => 'if (!isset($addons[\'credit_load\']) || (int)$addons[\'credit_load\'] === 1): ',
    ],
    'run_if_get' => [
        'kind' => 'php',
        'code' => '                                                                            if (get(\'target\') === \'credit\' && get(\'action\') === ($count > 0 ? \'go\' : \'load\')) {
                                                                                echo \'active\';
                                                                            }
                                                                            ',
    ],
    'value_link_url' => [
        'kind' => 'php',
        'code' => 'echo $link; ',
    ],
    'value_getsettings_cashname' => [
        'kind' => 'php',
        'code' => 'echo $getSettings["cashName"]; ',
    ],
    'end_run_get' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_addons_support_equal' => [
        'kind' => 'php',
        'code' => 'if ($addons["support"] == 1): ',
    ],
    'request_route_primary' => [
        'kind' => 'php',
        'code' => 'echo (get("route") == "support") ? "active" : null; ',
    ],
    'end_addons_support_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'request_route_tertiary' => [
        'kind' => 'php',
        'code' => 'echo (get("route") == "redemptions") ? "active" : null; ',
    ],
    'request_route_alternate' => [
        'kind' => 'php',
        'code' => 'echo (get("route") == "appeals") ? "active" : null; ',
    ],
    'if_addons_friends_equal' => [
        'kind' => 'php',
        'code' => 'if ($addons["friends"] == 1): ',
    ],
    'end_addons_friends_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_addons_crates_equal' => [
        'kind' => 'php',
        'code' => 'if ($addons["crates"] == 1): ',
    ],
    'request_route_detail' => [
        'kind' => 'php',
        'code' => 'echo (get("route") == "crates") ? "active" : null; ',
    ],
    'end_addons_crates_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_addons_scratch_equal' => [
        'kind' => 'php',
        'code' => 'if ($addons["scratch"] == 1): ',
    ],
    'request_route_item' => [
        'kind' => 'php',
        'code' => 'echo (get("route") == "scratch") ? "active" : null; ',
    ],
    'end_addons_scratch_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_addons_mysteryboxes_equal' => [
        'kind' => 'php',
        'code' => 'if ($addons["mysteryboxes"] == 1): ',
    ],
    'request_route_state' => [
        'kind' => 'php',
        'code' => 'echo (get("route") == "mysteryboxes") ? "active" : null; ',
    ],
    'end_addons_mysteryboxes_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_addons_dailychests_equal' => [
        'kind' => 'php',
        'code' => 'if ($addons["dailychests"] == 1): ',
    ],
    'request_route_content' => [
        'kind' => 'php',
        'code' => 'echo (get("route") == "dailychests") ? "active" : null; ',
    ],
    'end_addons_dailychests_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_addons_advertising_equal' => [
        'kind' => 'php',
        'code' => 'if ($addons["advertising"] == 1): ',
    ],
    'request_route_label' => [
        'kind' => 'php',
        'code' => 'echo (get("route") == "advertising") ? "active" : null; ',
    ],
    'end_addons_advertising_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_addons_afkbot_equal' => [
        'kind' => 'php',
        'code' => 'if ($addons["afkbot"] == 1): ',
    ],
    'request_route_action' => [
        'kind' => 'php',
        'code' => 'echo (get("route") == "afkbot") ? "active" : null; ',
    ],
    'end_addons_afkbot_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_addons_discordesle_equal_empty_getaccount_discord_id' => [
        'kind' => 'php',
        // Render the secure shared shortcut; suppress the old tokenless markup
        // in both built-in templates and existing domain overrides.
        'code' => "require_once __ROOT__.'/Files/Src/MVC/Services/LinkedAccountService.php'; \Zonely\MVC\Services\LinkedAccountService::discordMenu(); if (false):",
    ],
    'end_addons_discordesle_equal_empty_getaccount_discord_id' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_addons_cosmetics_equal' => [
        'kind' => 'php',
        'code' => 'if ($addons["cosmetics"] == 1): ',
    ],
    'request_route_result' => [
        'kind' => 'php',
        'code' => 'echo (get("route") == "cosmetics") ? "active" : null; ',
    ],
    'end_addons_cosmetics_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_addons_goldstatus_equal' => [
        'kind' => 'php',
        'code' => 'if ($addons["goldStatus"] == 1): ',
    ],
    'request_route_fallback' => [
        'kind' => 'php',
        'code' => 'echo (get("route") == "freecoins") ? "active" : null; ',
    ],
    'end_addons_goldstatus_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_addons_hosting_equal_getsettings_domaincreator_equal' => [
        'kind' => 'php',
        'code' => 'if ($addons["hosting"] == 1 || $getSettings["domainCreator"] == 1): ',
    ],
    'if_addons_hosting_equal' => [
        'kind' => 'php',
        'code' => 'if ($addons["hosting"] == 1): ',
    ],
    'request_route_next' => [
        'kind' => 'php',
        'code' => 'echo (get("route") == "sunucu") ? "active" : null; ',
    ],
    'end_addons_hosting_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_getsettings_domaincreator_equal' => [
        'kind' => 'php',
        'code' => 'if ($getSettings["domainCreator"] == 1): ',
    ],
    'request_route_additional' => [
        'kind' => 'php',
        'code' => 'echo (get("route") == "domain") ? "active" : null; ',
    ],
    'end_getsettings_domaincreator_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'end_addons_hosting_equal_getsettings_domaincreator_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_is_null_addons_social_addons_social_equal' => [
        'kind' => 'php',
        'code' => 'if (is_null($addons["social"]) || $addons["social"] == 1): ',
    ],
    'end_is_null_addons_social_addons_social_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_addons_creditgive_equal_not_has_addons_creditgive' => [
        'kind' => 'php',
        'code' => 'if ($addons["creditGive"] == 1 || !isset($addons["creditGive"])): ',
    ],
    'text_send' => [
        'kind' => 'echo',
        'code' => ' $getSettings["cashName"] . _(\' Gönder\'); ',
    ],
    'end_addons_creditgive_equal_not_has_addons_creditgive' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'request_route_extended' => [
        'kind' => 'php',
        'code' => 'echo (get("route") == "log") ? "active" : null; ',
    ],
    'prepare_mvccustomsidebar' => [
        'kind' => 'php',
        'code' => '$__mvcCustomSidebar = is_file(__ROOT__ . \'/Files/Src/MVC/Config/sidebar.custom.php\')
    ? require __ROOT__ . \'/Files/Src/MVC/Config/sidebar.custom.php\'
    : array();
if (is_array($__mvcCustomSidebar) && !empty($__mvcCustomSidebar)):
    foreach ($__mvcCustomSidebar as $__mvcSection):
        if (isset($__mvcSection[\'visible\']) && !$__mvcSection[\'visible\']) continue;
',
    ],
    'if_not_empty_mvcselecttion_title' => [
        'kind' => 'php',
        'code' => 'if (!empty($__mvcSection[\'title\'])): ',
    ],
    'value_mvcselecttion_title' => [
        'kind' => 'echo',
        'code' => ' mvc_e($__mvcSection[\'title\']); ',
    ],
    'end_not_empty_mvcselecttion_title' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'loop_mvcselecttion_items_as_mvcitem' => [
        'kind' => 'php',
        'code' => 'foreach ((array)($__mvcSection[\'items\'] ?? array()) as $__mvcItem): ',
    ],
    'run_if_isset' => [
        'kind' => 'php',
        'code' => 'if (isset($__mvcItem[\'visible\']) && !$__mvcItem[\'visible\']) continue; ',
    ],
    'prepare_mvcfragmentvars' => [
        'kind' => 'php',
        'code' => '$__mvcFragmentVars = mvc_fragment(\'Navigations/sidebar/prepare/determine_active_navigation_item\', get_defined_vars(), mvc_tpl_current_legacy_dir(), mvc_tpl_current_legacy_file());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'value_mvcactive_css_class' => [
        'kind' => 'echo',
        'code' => ' $__mvcActive ? \'active\' : \'\'; ',
    ],
    'value_mvcitem_url' => [
        'kind' => 'echo',
        'code' => ' mvc_e($__mvcItem[\'url\'] ?? \'#\'); ',
    ],
    'value_mvcitem_title' => [
        'kind' => 'echo',
        'code' => ' mvc_e($__mvcItem[\'title\'] ?? \'\'); ',
    ],
    'end_run_isset' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'run_unset' => [
        'kind' => 'php',
        'code' => 'endforeach; endif; unset($__mvcCustomSidebar, $__mvcSection, $__mvcItem, $__mvcActive); ',
    ],
];
