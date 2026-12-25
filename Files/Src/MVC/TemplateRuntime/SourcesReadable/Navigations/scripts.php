<?php
require_once __DIR__.'/../../../I18n/Runtime.php';


return array (
  'prepare_znrequesturi_znrequestedwith_znisxmlhttprequest_znisdrawerfragment' => 
  array (
    'kind' => 'php',
    'code' => '$znRequestUri = (string)($_SERVER[\'REQUEST_URI\'] ?? \'\');
$znRequestedWith = strtolower((string)($_SERVER[\'HTTP_X_REQUESTED_WITH\'] ?? \'\'));
$znIsXmlHttpRequest = $znRequestedWith === \'xmlhttprequest\';
$znIsDrawerFragment =
  defined(\'ZONELY_MVC_DRAWER_ENDPOINT\')
  && ZONELY_MVC_DRAWER_ENDPOINT;

if ($znIsXmlHttpRequest && $znIsDrawerFragment) {
',
  ),
  'prepare_znrequestpath_znishomerequest' => 
  array (
    'kind' => 'php',
    'code' => '  return;
}

$znRequestPath = (string)(parse_url($znRequestUri, PHP_URL_PATH) ?: \'/\');
$znIsHomeRequest = ((isset($route) && $route === \'main.home\') || rtrim($znRequestPath, \'/\') === \'\');
if ($znIsHomeRequest) {
',
  ),
  'server_logic' => 
  array (
    'kind' => 'php',
    'code' => '}
',
  ),
  'if_znishomerequest' =>
  array (
    'kind' => 'php',
    'code' => 'if ($znIsHomeRequest): ',
  ),
  'end_znishomerequest' =>
  array (
    'kind' => 'php',
    'code' => 'endif; ',
  ),
  'if_not_znishomerequest' =>
  array (
    'kind' => 'php',
    'code' => 'if (!$znIsHomeRequest): ',
  ),
  'end_not_znishomerequest' =>
  array (
    'kind' => 'php',
    'code' => 'endif; ',
  ),
  'run_home_spa_core_loader' =>
  array (
    'kind' => 'php',
    'code' => 'echo mvc_theme_plain_script_tag(\'Scripts/Global/spa-core.php\', \'spa-core\', \'navigations_scripts_login_form\', get_defined_vars(), \'type="application/zonely-spa-core" data-zonely-embedded-spa-core="1"\');',
  ),
  'if_not_empty_addons_cookies_addons_cookies_equal' => 
  array (
    'kind' => 'php',
    'code' => 'if (!empty($addons["cookies"]) && $addons["cookies"] == 1): ',
  ),
  'prepare_sellocale_cclang_supported_cc' => 
  array (
    'kind' => 'php',
    'code' => '  $selLocale = (string)($_SESSION[\'countryFlags\'] ?? \'\');

  $ccLang = strtolower(substr($selLocale, 0, 2));
  $SUPPORTED_CC = [
    \'cs\', // cs_CZ
    \'de\', // de_DE
    \'en\', // en_US
    \'es\', // es_ES
    \'fr\', // fr_FR
    \'hi\', // hi_IN
    \'hu\', // hu_HU
    \'it\', // it_IT
    \'ja\', // ja_JP
    \'nb\', // nb_NO 
    \'nl\', // nl_NL
    \'pl\', // pl_PL
    \'pt\', // pt_BR
    \'ro\', // ro_RO
    \'ru\', // ru_RU
    \'sv\', // sv_SE
    \'tr\', // tr_TR
    \'vi\', // vi_VN
    \'zh\', // zh_CN
  ];

  if ($ccLang === \'\' || $ccLang === false) {
    $ccLang = \'tr\';
  }

  if (!in_array($ccLang, $SUPPORTED_CC, true)) {
    $ccLang = \'en\';
  }
  ',
  ),
  'end_not_empty_addons_cookies_addons_cookies_equal' => 
  array (
    'kind' => 'php',
    'code' => 'endif; ',
  ),
  'prepare_mvcfragmentvars_candidates_popup' => 
  array (
    'kind' => 'php',
    'code' => '$__mvcFragmentVars = mvc_fragment(\'Navigations/scripts/data/load_rows\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);


$candidates = [];
foreach ($rows as $r) {
  if (!isset($_COOKIE[\'popup_\' . $r[\'id\']])) {
    $candidates[] = $r;
  }
}

$popup = null;
if (!empty($candidates)) {
  $popup = $candidates[array_rand($candidates)];
}

function e($s)
{
  return htmlspecialchars((string)$s ?? \'\', ENT_QUOTES, \'UTF-8\');
}
',
  ),
  'prepare_hasimage_imagepath' => 
  array (
    'kind' => 'php',
    'code' => 'if ($popup):
  $hasImage = !empty($popup[\'image\']) && !empty($popup[\'image_type\']);
  $imagePath = "/Files/Assets/img/home/popup/" . $popup[\'image\'] . "." . $popup[\'image_type\'];
',
  ),
  'if_hasimage' => 
  array (
    'kind' => 'php',
    'code' => 'if ($hasImage): ',
  ),
  'else_hasimage' => 
  array (
    'kind' => 'php',
    'code' => 'else: ',
  ),
  'end_hasimage' => 
  array (
    'kind' => 'php',
    'code' => 'endif; ',
  ),
  'if_not_hasimage' => 
  array (
    'kind' => 'php',
    'code' => 'if (!$hasImage): ',
  ),
  'end_not_hasimage' => 
  array (
    'kind' => 'php',
    'code' => 'endif; ',
  ),
  'if_hasimage_primary' => 
  array (
    'kind' => 'php',
    'code' => 'if ($hasImage): ',
  ),
  'value_imagepath_source' => 
  array (
    'kind' => 'echo',
    'code' => ' e($imagePath) ',
  ),
  'value_popup_name_alt_text' => 
  array (
    'kind' => 'echo',
    'code' => ' e($popup[\'name\'] ?: \'Popup\') ',
  ),
  'else_hasimage_primary' => 
  array (
    'kind' => 'php',
    'code' => 'else: ',
  ),
  'if_not_empty_popup_name' => 
  array (
    'kind' => 'php',
    'code' => 'if (!empty($popup[\'name\'])): ',
  ),
  'value_popup_name' => 
  array (
    'kind' => 'echo',
    'code' => ' e($popup[\'name\']) ',
  ),
  'end_not_empty_popup_name' => 
  array (
    'kind' => 'php',
    'code' => 'endif; ',
  ),
  'if_not_empty_popup_content' => 
  array (
    'kind' => 'php',
    'code' => 'if (!empty($popup[\'content\'])): ',
  ),
  'value_popup_content' => 
  array (
    'kind' => 'echo',
    'code' => ' nl2br(e($popup[\'content\'])) ',
  ),
  'end_not_empty_popup_content' => 
  array (
    'kind' => 'php',
    'code' => 'endif; ',
  ),
  'end_hasimage_primary' => 
  array (
    'kind' => 'php',
    'code' => 'endif; ',
  ),
  'end_prepare_hasimage_imagepath' => 
  array (
    'kind' => 'php',
    'code' => 'endif; ',
  ),
  'if_not_empty_addons_pwa_addons_pwa_equal' => 
  array (
    'kind' => 'php',
    'code' => 'if (!empty($addons["pwa"]) && $addons["pwa"] == 1): ',
  ),
  'end_not_empty_addons_pwa_addons_pwa_equal' => 
  array (
    'kind' => 'php',
    'code' => 'endif; ',
  ),
    'privacy_attributes' => ['kind'=>'php','code'=>'if(!function_exists("p2_load_ZonelyPrivacy")){$__p2Unit="@boot";require __ROOT__."/Files/Controllers/ControllersAll.php";}
\\p2_load_ZonelyPrivacy();
$znDb=$db??$GLOBALS["db"]??null;
$znRevision=\\ZonelyPrivacy::analyticsRevision($znDb,$getSettings);
$znPrivate=!empty($getAccount["id"])||!empty($GLOBALS["getAccount"]["id"])||!empty($_SESSION["login"]);
echo \'data-private="\'.(int)$znPrivate.\'" data-traffic="\'.\\ZonelyPrivacy::h(\\ZonelyPrivacy::trafficRevision($znDb)).\'" data-revision="\'.\\ZonelyPrivacy::h($znRevision).\'"\';'],
  'if_getsettings_analyticscheck_equal' => 
  array (
    'kind' => 'php',
    'code' => 'if (!empty($znRevision)) : ',
  ),
  'value_getsettings_analyticsoptions_source' => 
  array (
    'kind' => 'php',
    'code' => 'echo htmlspecialchars((string)$getSettings["analyticsoptions"],ENT_QUOTES,"UTF-8"); ', 
  ),
  'end_getsettings_analyticscheck_equal' => 
  array (
    'kind' => 'php',
    'code' => 'endif; ',
  ),
  'prepare_mvcfragmentvars' => 
  array (
    'kind' => 'php',
    'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Navigations/scripts/data/count_online_users\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
  ),
  'if_has_session_login' => 
  array (
    'kind' => 'php',
    'code' => 'if (isset($_SESSION["login"])): ',
  ),
  'end_has_session_login' => 
  array (
    'kind' => 'php',
    'code' => 'endif; ',
  ),
  'if_has_adminstatus' => 
  array (
    'kind' => 'php',
    'code' => 'if (isset($adminStatus)): ',
  ),
  'value_getsettings_cashname' => 
  array (
    'kind' => 'php',
    'code' => 'echo $getSettings["cashName"]; ',
  ),
  'value_getsettings_cashname_placeholder' => 
  array (
    'kind' => 'php',
    'code' => 'echo $getSettings["cashName"]; ',
  ),
  'prepare_mvcfragmentvars_primary' => 
  array (
    'kind' => 'php',
    'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Navigations/scripts/data/load_payment_settings\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
  ),
  'if_paymentsettings_rowcount' => 
  array (
    'kind' => 'php',
    'code' => 'if ($paymentSettings->rowCount() > 0) : ',
  ),
  'loop_paymentsettings_as_getpaymentsettings' => 
  array (
    'kind' => 'php',
    'code' => 'foreach ($paymentSettings as $getPaymentSettings) : ',
  ),
  'value_getpaymentsettings_slug_field_value' => 
  array (
    'kind' => 'php',
    'code' => 'echo $getPaymentSettings["slug"]; ',
  ),
  'value_getpaymentsettings_name' => 
  array (
    'kind' => 'php',
    'code' => 'echo $getPaymentSettings["name"]; ',
  ),
  'end_paymentsettings_as_getpaymentsettings' => 
  array (
    'kind' => 'php',
    'code' => 'endforeach; ',
  ),
  'end_paymentsettings_rowcount' => 
  array (
    'kind' => 'php',
    'code' => 'endif; ',
  ),
  'prepare_mvcfragmentvars_tertiary' => 
  array (
    'kind' => 'php',
    'code' => '$__mvcFragmentVars = mvc_fragment(\'Navigations/scripts/csrf/give_credit_input\', get_defined_vars(), mvc_tpl_current_legacy_dir(), mvc_tpl_current_legacy_file());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
  ),
  'prepare_mvcfragmentvars_alternate' => 
  array (
    'kind' => 'php',
    'code' => '$__mvcFragmentVars = mvc_fragment(\'Navigations/scripts/csrf/insert_banneds_input\', get_defined_vars(), mvc_tpl_current_legacy_dir(), mvc_tpl_current_legacy_file());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
  ),
  'prepare_mvcfragmentvars_detail' => 
  array (
    'kind' => 'php',
    'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Navigations/scripts/data/load_cats_raw\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
  ),
  'prepare_mvcfragmentvars_item' => 
  array (
    'kind' => 'php',
    'code' => '$__mvcFragmentVars = mvc_fragment(\'Navigations/scripts/csrf/insert_licenses_input\', get_defined_vars(), mvc_tpl_current_legacy_dir(), mvc_tpl_current_legacy_file());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
  ),
  'end_prepare_mvcfragmentvars_detail' => 
  array (
    'kind' => 'php',
    'code' => 'endif; ',
  ),
  'prepare_parents_children_childmap_badgecolors' => 
  array (
    'kind' => 'php',
    'code' => '    $parents = array_filter($menus, fn($m) => empty($m[\'parent_id\']));
    $children = array_filter($menus, fn($m) => !empty($m[\'parent_id\']));

    $childMap = [];
    foreach ($children as $child) {
      $childMap[$child[\'parent_id\']][] = $child;
    }

    $badgeColors = [\'bg-light-info\', \'bg-light-warning\', \'bg-light-success\', \'bg-light-primary\', \'bg-light-dark\', \'bg-light-danger\'];
    ',
  ),
  'loop_parents_as_parent' => 
  array (
    'kind' => 'php',
    'code' => 'foreach ($parents as $parent): ',
  ),
  'prepare_hasdropdown_active' => 
  array (
    'kind' => 'php',
    'code' => '      $hasDropdown = isset($childMap[$parent[\'id\']]);
      $active = get("route") == ltrim($parent["link"], "/") ? "active" : "";
      ',
  ),
  'if_hasdropdown' => 
  array (
    'kind' => 'php',
    'code' => 'if ($hasDropdown): ',
  ),
  'value_parent_title' => 
  array (
    'kind' => 'echo',
    'code' => ' htmlspecialchars($parent["title"]) ',
  ),
  'loop_parent_id_as_child' => 
  array (
    'kind' => 'php',
    'code' => 'foreach ($childMap[$parent[\'id\']] as $child): ',
  ),
  'prepare_colorclass_icon' => 
  array (
    'kind' => 'php',
    'code' => '              $colorClass = $badgeColors[array_rand($badgeColors)];
              $icon = !empty($child[\'icon\']) ? "<i class=\'{$child[\'icon\']} fs-5\'></i>" : \\mvc_i18n_label(\'ui_a4d5f9c192607b3e\');
              ',
  ),
  'if_child_menu_type_equal_modal' => 
  array (
    'kind' => 'php',
    'code' => 'if ($child[\'menu_type\'] === \'modal\'): ',
  ),
  'value_child_id_target' => 
  array (
    'kind' => 'echo',
    'code' => ' $child[\'id\'] ',
  ),
  'else_child_menu_type_equal_modal' => 
  array (
    'kind' => 'php',
    'code' => 'else: ',
  ),
  'value_child_link_url' => 
  array (
    'kind' => 'echo',
    'code' => ' $child["link"] ',
  ),
  'value_child_target' => 
  array (
    'kind' => 'echo',
    'code' => ' $child["target"] ',
  ),
  'end_child_menu_type_equal_modal' => 
  array (
    'kind' => 'php',
    'code' => 'endif; ',
  ),
  'value_colorclass_css_class' => 
  array (
    'kind' => 'echo',
    'code' => ' $colorClass ',
  ),
  'value_icon' => 
  array (
    'kind' => 'echo',
    'code' => ' $icon ',
  ),
  'value_child_title' => 
  array (
    'kind' => 'echo',
    'code' => ' htmlspecialchars($child["title"]) ',
  ),
  'if_not_empty_child_description' => 
  array (
    'kind' => 'php',
    'code' => 'if (!empty($child["description"])): ',
  ),
  'value_child_description' => 
  array (
    'kind' => 'echo',
    'code' => ' htmlspecialchars($child["description"]) ',
  ),
  'end_not_empty_child_description' => 
  array (
    'kind' => 'php',
    'code' => 'endif; ',
  ),
  'end_parent_id_as_child' => 
  array (
    'kind' => 'php',
    'code' => 'endforeach; ',
  ),
  'else_hasdropdown' => 
  array (
    'kind' => 'php',
    'code' => 'else: ',
  ),
  'value_parent_link_url' => 
  array (
    'kind' => 'echo',
    'code' => ' $parent["link"] ',
  ),
  'value_active_css_class' => 
  array (
    'kind' => 'echo',
    'code' => ' $active ',
  ),
  'if_not_empty_parent_icon' => 
  array (
    'kind' => 'php',
    'code' => 'if (!empty($parent["icon"])): ',
  ),
  'value_parent_icon_css_class' => 
  array (
    'kind' => 'echo',
    'code' => ' $parent["icon"] ',
  ),
  'end_not_empty_parent_icon' => 
  array (
    'kind' => 'php',
    'code' => 'endif; ',
  ),
  'value_parent_title_primary' => 
  array (
    'kind' => 'echo',
    'code' => ' htmlspecialchars($parent["title"]) ',
  ),
  'end_hasdropdown' => 
  array (
    'kind' => 'php',
    'code' => 'endif; ',
  ),
  'end_parents_as_parent' => 
  array (
    'kind' => 'php',
    'code' => 'endforeach; ',
  ),
  'prepare_discountproducts' => 
  array (
    'kind' => 'php',
    'code' => '$discountProducts = explode(",", $getSettings["globaldiscountsProducts"]);
',
  ),
  'if_addons_ingame_equal' => 
  array (
    'kind' => 'php',
    'code' => 'if ($addons["ingame"] == 1): ',
  ),
  'if_addons_statusbarh' => 
  array (
    'kind' => 'php',
    'code' => 'if ($addons["statusBarH"]): ',
  ),
  'end_addons_statusbarh' => 
  array (
    'kind' => 'php',
    'code' => 'endif; ',
  ),
  'end_addons_ingame_equal' => 
  array (
    'kind' => 'php',
    'code' => 'endif; ',
  ),
  'if_addons_ingame_equal_primary' => 
  array (
    'kind' => 'php',
    'code' => 'if ($addons["ingame"] == 1): ',
  ),
  'end_addons_ingame_equal_primary' => 
  array (
    'kind' => 'php',
    'code' => 'endif; ',
  ),
  'if_addons_contentblock_equal' => 
  array (
    'kind' => 'php',
    'code' => 'if ($addons["contentBlock"] == 1): ',
  ),
  'end_addons_contentblock_equal' => 
  array (
    'kind' => 'php',
    'code' => 'endif; ',
  ),
  'if_themesarray_themelogo_equal' => 
  array (
    'kind' => 'php',
    'code' => 'if ($themesArray["themeLogo"] == 1): ',
  ),
  'end_themesarray_themelogo_equal' => 
  array (
    'kind' => 'php',
    'code' => 'endif; ',
  ),
  'if_not_has_adminstatus' => 
  array (
    'kind' => 'php',
    'code' => 'if (!isset($adminStatus)): ',
  ),
  'if_addons_visitorsupport_equal' => 
  array (
    'kind' => 'php',
    'code' => 'if ($addons["visitorsupport"] == 1): ',
  ),
  'value_getsettings_logo_source' => 
  array (
    'kind' => 'php',
    'code' => 'echo htmlspecialchars(mvc_asset_file_component($getSettings[\'logo\'] ?? \'\'), ENT_QUOTES | ENT_SUBSTITUTE, \'UTF-8\'); ',
  ),
  'value_getsettings_logotype_source' => 
  array (
    'kind' => 'php',
    'code' => 'echo htmlspecialchars(mvc_asset_extension_component($getSettings[\'logoType\'] ?? \'png\', \'png\'), ENT_QUOTES | ENT_SUBSTITUTE, \'UTF-8\'); ',
  ),
  'value_getsettings_favicon_source' => 
  array (
    'kind' => 'php',
    'code' => 'echo $getSettings["favicon"]; ',
  ),
  'value_getsettings_favicontype_source' => 
  array (
    'kind' => 'php',
    'code' => 'echo $getSettings["faviconType"]; ',
  ),
  'value_getsettings_team' => 
  array (
    'kind' => 'php',
    'code' => 'echo $getSettings["team"]; ',
  ),
  'result_converttime' => 
  array (
    'kind' => 'php',
    'code' => 'echo convertTime(date("Y-m-d H:i:s"), 2, false); ',
  ),
  'prepare_mvcfragmentvars_state' => 
  array (
    'kind' => 'php',
    'code' => '$__mvcFragmentVars = mvc_fragment(\'Navigations/scripts/csrf/insert_support_input\', get_defined_vars(), mvc_tpl_current_legacy_dir(), mvc_tpl_current_legacy_file());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
  ),
  'end_addons_visitorsupport_equal' => 
  array (
    'kind' => 'php',
    'code' => 'endif; ',
  ),
  'end_not_has_adminstatus' => 
  array (
    'kind' => 'php',
    'code' => 'endif; ',
  ),
);
