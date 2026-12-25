<?php

return [
    'prepare_rows' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$rows = $db->query("
    SELECT id, name, content, image, image_type
    FROM popup
    ORDER BY 
      CASE WHEN row_order IS NULL THEN 1 ELSE 0 END,
      row_order ASC,
      id DESC
")->fetchAll(PDO::FETCH_ASSOC);

$candidates = [];
foreach ($rows as $r) {
  if (!isset($_COOKIE['popup_' . $r['id']])) {
    $candidates[] = $r;
  }
}

$popup = null;
if (!empty($candidates)) {
  $popup = $candidates[array_rand($candidates)];
}

function e($s)
{
  return htmlspecialchars((string)$s ?? '', ENT_QUOTES, 'UTF-8');
}
ZONELY_MVC_CODE,
    ],
    'if_popup_has_image_empty_popup_image_empty_popup_image_type_image_pa' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($popup):
  $hasImage = !empty($popup['image']) && !empty($popup['image_type']);
  $imagePath = "/Files/Assets/img/home/popup/" . $popup['image'] . "." . $popup['image_type'];
ZONELY_MVC_CODE,
    ],
    'if_has_image' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($hasImage):
ZONELY_MVC_CODE,
    ],
    'else_admin_scripts' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
else:
ZONELY_MVC_CODE,
    ],
    'end_if_admin_scripts' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_has_image_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (!$hasImage):
ZONELY_MVC_CODE,
    ],
    'end_if_admin_scripts_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_has_image_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($hasImage):
ZONELY_MVC_CODE,
    ],
    'value_image_path' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo e($imagePath);
ZONELY_MVC_CODE,
    ],
    'value_popup' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo e($popup['name'] ?: 'Popup');
ZONELY_MVC_CODE,
    ],
    'else_admin_scripts_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
else:
ZONELY_MVC_CODE,
    ],
    'if_empty_popup_name' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (!empty($popup['name'])):
ZONELY_MVC_CODE,
    ],
    'value_popup_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo e($popup['name']);
ZONELY_MVC_CODE,
    ],
    'end_if_admin_scripts_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_empty_popup_content' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (!empty($popup['content'])):
ZONELY_MVC_CODE,
    ],
    'value_popup_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo nl2br(e($popup['content']));
ZONELY_MVC_CODE,
    ],
    'end_if_admin_scripts_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'end_if_admin_scripts_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'end_if_admin_scripts_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_empty_addons_pwa_addons_pwa_1' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (!empty($addons["pwa"]) && $addons["pwa"] == 1):
ZONELY_MVC_CODE,
    ],
    'end_if_admin_scripts_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_get_settings_analyticscheck_1' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($getSettings["analyticscheck"] == 1) :
ZONELY_MVC_CODE,
    ],
    'value_get_settings' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getSettings["analyticsoptions"];
ZONELY_MVC_CODE,
    ],
    'end_if_admin_scripts_final' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'prepare_document_online_users' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (!empty($getAccount['id'])) {
  $online = $db->prepare("INSERT INTO onlineuserslist (userid, expiry_at, created_at) VALUES (?, ?, ?)
    ON DUPLICATE KEY UPDATE expiry_at = VALUES(expiry_at), created_at = VALUES(created_at)");
  $online->execute([$getAccount['id'], createTime(14), date('Y-m-d H:i:s')]);
} else {
  $ip = $_SERVER['REMOTE_ADDR'];
  $ua = $_SERVER['HTTP_USER_AGENT'];
  $oneHourAgo = date('Y-m-d H:i:s', strtotime('-1 hour'));
  $db->prepare("DELETE FROM visitors WHERE visit_time < ?")->execute([$oneHourAgo]);

  $check = $db->prepare("SELECT COUNT(*) FROM visitors WHERE ip_address = ? AND visit_time >= ?");
  $check->execute([$ip, $oneHourAgo]);
  $exists = $check->fetchColumn();
  if ($exists == 0) {
    $insertVisitor = $db->prepare("INSERT INTO visitors (ip_address, user_agent) VALUES (?, ?)");
    $insertVisitor->execute([$ip, $ua]);
  }
}
ZONELY_MVC_CODE,
    ],
    'if_isset_session_login' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (isset($_SESSION["login"])):
ZONELY_MVC_CODE,
    ],
    'end_if_admin_scripts_detail' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_isset_admin_status' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (isset($adminStatus)):
ZONELY_MVC_CODE,
    ],
    'controller_url_credits_credits_give_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Credits", "CreditsGiveController");
ZONELY_MVC_CODE,
    ],
    'controller_url_credits_credits_give_controller_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Credits", "CreditsGiveController");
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
    'prepare_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
          $csrf = new CSRF('csrf-sessions', 'csrf-token');
          echo $csrf->input('giveCredit');
ZONELY_MVC_CODE,
    ],
    'controller_url_banneds_banneds_add_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Banneds", "BannedsAddController");
ZONELY_MVC_CODE,
    ],
    'controller_url_banneds_banneds_add_controller_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Banneds", "BannedsAddController");
ZONELY_MVC_CODE,
    ],
    'prepare_csrf_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
          $csrf = new CSRF('csrf-sessions', 'csrf-token');
          echo $csrf->input('insertBanneds');
ZONELY_MVC_CODE,
    ],
    'prepare_csrf_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
  $csrf = new CSRF('csrf-sessions', 'csrf-token');

  $cashName = $getSettings["cashName"] ?? 'Kredi';
ZONELY_MVC_CODE,
    ],
    'controller_url_licenses_licenses_add_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Licenses", "LicensesAddController");
ZONELY_MVC_CODE,
    ],
    'controller_url_licenses_licenses_add_controller_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Licenses", "LicensesAddController");
ZONELY_MVC_CODE,
    ],
    'value_cash_name' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($cashName, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $csrf->input('insertLicenses');
ZONELY_MVC_CODE,
    ],
    'value_cash_name_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($cashName, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'end_if_admin_scripts_summary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_isset_admin_status_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (!isset($adminStatus)):
ZONELY_MVC_CODE,
    ],
    'if_addons_visitorsupport_1' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($addons["visitorsupport"] == 1):
ZONELY_MVC_CODE,
    ],
    'end_if_admin_scripts_current' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'end_if_admin_scripts_next' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'prepare_parents' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
// Admin pages do not load the public header's menu data.
$navigationMenus = is_array($menus ?? null)
    ? $menus
    : $db->query("SELECT * FROM menus ORDER BY CASE WHEN row_order IS NULL THEN 1 ELSE 0 END, row_order ASC, id DESC")->fetchAll(PDO::FETCH_ASSOC);
$parents = array_filter($navigationMenus, fn($m) => empty($m['parent_id']));
    $children = array_filter($navigationMenus, fn($m) => !empty($m['parent_id']));

    $childMap = [];
    foreach ($children as $child) {
      $childMap[$child['parent_id']][] = $child;
    }

    $badgeColors = ['bg-light-info', 'bg-light-warning', 'bg-light-success', 'bg-light-primary', 'bg-light-dark', 'bg-light-danger'];
ZONELY_MVC_CODE,
    ],
    'loop_foreach_parents_as_parent' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
foreach ($parents as $parent):
ZONELY_MVC_CODE,
    ],
    'prepare_has_dropdown' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$hasDropdown = isset($childMap[$parent['id']]);
      $active = get("route") == ltrim($parent["link"], "/") ? "navbar-zonelyshadow" : "";
ZONELY_MVC_CODE,
    ],
    'if_has_dropdown' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($hasDropdown):
ZONELY_MVC_CODE,
    ],
    'value_parent' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($parent["title"]);
ZONELY_MVC_CODE,
    ],
    'loop_foreach_child_map_parent_id_as_child' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
foreach ($childMap[$parent['id']] as $child):
ZONELY_MVC_CODE,
    ],
    'prepare_color_class' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$colorClass = $badgeColors[array_rand($badgeColors)];
              $icon = !empty($child['icon']) ? "<i class='{$child['icon']} fs-5'></i>" : "📁";
ZONELY_MVC_CODE,
    ],
    'if_child_menu_type_modal' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($child['menu_type'] === 'modal'):
ZONELY_MVC_CODE,
    ],
    'value_child' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $child['id'];
ZONELY_MVC_CODE,
    ],
    'else_admin_scripts_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
else:
ZONELY_MVC_CODE,
    ],
    'value_child_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $child["link"];
ZONELY_MVC_CODE,
    ],
    'value_child_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $child["target"];
ZONELY_MVC_CODE,
    ],
    'end_if_admin_scripts_previous' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'value_color_class' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $colorClass;
ZONELY_MVC_CODE,
    ],
    'value_icon' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $icon;
ZONELY_MVC_CODE,
    ],
    'value_child_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($child["title"]);
ZONELY_MVC_CODE,
    ],
    'if_empty_child_description' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (!empty($child["description"])):
ZONELY_MVC_CODE,
    ],
    'value_child_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($child["description"]);
ZONELY_MVC_CODE,
    ],
    'additional_end_if_admin_scripts' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'end_loop_admin_scripts' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'else_admin_scripts_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
else:
ZONELY_MVC_CODE,
    ],
    'value_parent_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $parent["link"];
ZONELY_MVC_CODE,
    ],
    'value_active' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $active;
ZONELY_MVC_CODE,
    ],
    'if_empty_parent_icon' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (!empty($parent["icon"])):
ZONELY_MVC_CODE,
    ],
    'value_parent_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $parent["icon"];
ZONELY_MVC_CODE,
    ],
    'extended_additional_end_if_admin_scripts' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'value_parent_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($parent["title"]);
ZONELY_MVC_CODE,
    ],
    'extended_extended_additional_end_if_admin_scripts' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'end_loop_admin_scripts_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'prepare_discount_products' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$discountProducts = explode(",", $getSettings["globaldiscountsProducts"]);
ZONELY_MVC_CODE,
    ],
    'prepare_host' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$host = strtolower($_SERVER['HTTP_HOST'] ?? '');
ZONELY_MVC_CODE,
    ],
    'if_isset_admin_status_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ((isset($adminStatus))):
ZONELY_MVC_CODE,
    ],
    'prepare_font_inter' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$fontInter = '"Inter", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif';
              $fontManrope = '"Manrope", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif';
              $fontSora = '"Sora", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif';
              $fontPoppins = 'Poppins, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif';
              $fontJakarta = '"Plus Jakarta Sans", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif';
              $fontDMSans = '"DM Sans", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif';
              $fontSpace = '"Space Grotesk", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif';
              $fontOutfit = '"Outfit", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif';
              $fontUrbanist = '"Urbanist", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif';
              $fontRubik = '"Rubik", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif';
              $fontNunito = '"Nunito Sans", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif';
              $fontPolysans = '"Polysans neutral", "Polysans median", "Polysans slim", Arial, sans-serif';
              $fontJetbrains = '"Jetbrainsmono", "SFMono-Regular", Consolas, monospace';
              $fontTobias = '"Tobias", Georgia, "Times New Roman", serif';
              $fontPpcirka = '"Ppcirka", "Polysans neutral", Arial, sans-serif';
              $adminThemeCards = [
                ["preset" => "graphite", "name" => "Graphite Sky", "mode" => "dark", "primary" => "#7dd3fc", "bgBody" => "#08090b", "bgSidebar" => "#0d0f12", "bgSoft" => "#15181d", "inputBg" => "#1d2229", "border" => "#2b313a", "textMain" => "#f8fafc", "textMuted" => "#94a3b8", "textSoft" => "#cbd5e1", "font" => $fontManrope, "headingFont" => $fontManrope],
                ["preset" => "violet", "name" => "Violet Flow", "mode" => "dark", "primary" => "#a78bfa", "bgBody" => "#0b0712", "bgSidebar" => "#100b19", "bgSoft" => "#181124", "inputBg" => "#21182f", "border" => "#332644", "textMain" => "#faf5ff", "textMuted" => "#c4b5fd", "textSoft" => "#ddd6fe", "font" => $fontSora, "headingFont" => $fontSora],
                ["preset" => "amber", "name" => "Amber Pulse", "mode" => "dark", "primary" => "#fbbf24", "bgBody" => "#0f0b05", "bgSidebar" => "#130e07", "bgSoft" => "#1e160c", "inputBg" => "#2a1f12", "border" => "#3a2a16", "textMain" => "#fff7ed", "textMuted" => "#d6b98a", "textSoft" => "#fde68a", "font" => $fontPoppins, "headingFont" => $fontPoppins],
                ["preset" => "mint", "name" => "Mint Glass", "mode" => "dark", "primary" => "#34d399", "bgBody" => "#06100d", "bgSidebar" => "#081512", "bgSoft" => "#0d211c", "inputBg" => "#123029", "border" => "#1f4038", "textMain" => "#ecfdf5", "textMuted" => "#8bd8bd", "textSoft" => "#bbf7d0", "font" => $fontJakarta, "headingFont" => $fontJakarta],
                ["preset" => "cyan", "name" => "Cyan Night", "mode" => "dark", "primary" => "#22d3ee", "bgBody" => "#041015", "bgSidebar" => "#06141b", "bgSoft" => "#0c1f28", "inputBg" => "#112b36", "border" => "#1d4554", "textMain" => "#ecfeff", "textMuted" => "#8bd7e6", "textSoft" => "#c5f6ff", "font" => $fontDMSans, "headingFont" => $fontDMSans],
                ["preset" => "ruby", "name" => "Ruby Grid", "mode" => "dark", "primary" => "#fb7185", "bgBody" => "#0d070a", "bgSidebar" => "#12090d", "bgSoft" => "#1b1016", "inputBg" => "#261820", "border" => "#3f2430", "textMain" => "#fff1f2", "textMuted" => "#fda4af", "textSoft" => "#fecdd3", "font" => $fontSpace, "headingFont" => $fontSpace],
                ["preset" => "teal", "name" => "Teal Forge", "mode" => "dark", "primary" => "#2dd4bf", "bgBody" => "#050f10", "bgSidebar" => "#071415", "bgSoft" => "#0c2021", "inputBg" => "#123033", "border" => "#1d4b4d", "textMain" => "#f0fdfa", "textMuted" => "#8ddbd2", "textSoft" => "#bff6ed", "font" => $fontOutfit, "headingFont" => $fontOutfit],
                ["preset" => "indigo", "name" => "Indigo Lab", "mode" => "dark", "primary" => "#818cf8", "bgBody" => "#080914", "bgSidebar" => "#0d0f1d", "bgSoft" => "#15182b", "inputBg" => "#1d2138", "border" => "#30365a", "textMain" => "#eef2ff", "textMuted" => "#aeb8ff", "textSoft" => "#c7d2fe", "font" => $fontUrbanist, "headingFont" => $fontUrbanist],
                ["preset" => "coral", "name" => "Coral Night", "mode" => "dark", "primary" => "#fb923c", "bgBody" => "#100806", "bgSidebar" => "#150b08", "bgSoft" => "#20130e", "inputBg" => "#2d1a12", "border" => "#4a2b1b", "textMain" => "#fff7ed", "textMuted" => "#fdba74", "textSoft" => "#fed7aa", "font" => $fontRubik, "headingFont" => $fontRubik],
                ["preset" => "steel", "name" => "Steel Mono", "mode" => "dark", "primary" => "#e5e7eb", "bgBody" => "#070809", "bgSidebar" => "#0b0d10", "bgSoft" => "#12161b", "inputBg" => "#1a2027", "border" => "#2c343e", "textMain" => "#f8fafc", "textMuted" => "#94a3b8", "textSoft" => "#cbd5e1", "font" => $fontJetbrains, "headingFont" => $fontJetbrains],
                ["preset" => "frost", "name" => "Blue Frost", "mode" => "dark", "primary" => "#60a5fa", "bgBody" => "#06101b", "bgSidebar" => "#081522", "bgSoft" => "#0e2032", "inputBg" => "#142b42", "border" => "#24415e", "textMain" => "#eff6ff", "textMuted" => "#93c5fd", "textSoft" => "#bfdbfe", "font" => $fontNunito, "headingFont" => $fontNunito],
                ["preset" => "noir", "name" => "Noir Ledger", "mode" => "dark", "primary" => "#f5f5f4", "bgBody" => "#080807", "bgSidebar" => "#0d0c0b", "bgSoft" => "#171512", "inputBg" => "#211f1b", "border" => "#34312b", "textMain" => "#fafaf9", "textMuted" => "#a8a29e", "textSoft" => "#d6d3d1", "font" => $fontPolysans, "headingFont" => $fontPolysans],
                ["preset" => "orchid", "name" => "Orchid Prism", "mode" => "dark", "primary" => "#c084fc", "bgBody" => "#0d0712", "bgSidebar" => "#120a19", "bgSoft" => "#1d1027", "inputBg" => "#2a1738", "border" => "#422156", "textMain" => "#faf5ff", "textMuted" => "#d8b4fe", "textSoft" => "#e9d5ff", "font" => $fontTobias, "headingFont" => $fontTobias],
                ["preset" => "copper", "name" => "Copper Studio", "mode" => "dark", "primary" => "#f97316", "bgBody" => "#100906", "bgSidebar" => "#160c08", "bgSoft" => "#21140f", "inputBg" => "#301c13", "border" => "#4d2d1c", "textMain" => "#fff7ed", "textMuted" => "#fdba74", "textSoft" => "#fed7aa", "font" => $fontPpcirka, "headingFont" => $fontPpcirka],
              ];
              foreach ($adminThemeCards as $adminThemeCard):
                $themeKey = htmlspecialchars($adminThemeCard["preset"], ENT_QUOTES);
                $themeName = htmlspecialchars($adminThemeCard["name"], ENT_QUOTES);
                $themePresetJson = htmlspecialchars(json_encode($adminThemeCard, JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8');
                $themeStyle = sprintf(
                  '--theme-primary:%s;--theme-bg:%s;--theme-sidebar:%s;--theme-soft:%s;--theme-input:%s;--theme-border:%s;--theme-text:%s;--theme-muted:%s;font-family:%s;',
                  htmlspecialchars($adminThemeCard["primary"], ENT_QUOTES),
                  htmlspecialchars($adminThemeCard["bgBody"], ENT_QUOTES),
                  htmlspecialchars($adminThemeCard["bgSidebar"], ENT_QUOTES),
                  htmlspecialchars($adminThemeCard["bgSoft"], ENT_QUOTES),
                  htmlspecialchars($adminThemeCard["inputBg"], ENT_QUOTES),
                  htmlspecialchars($adminThemeCard["border"], ENT_QUOTES),
                  htmlspecialchars($adminThemeCard["textMain"], ENT_QUOTES),
                  htmlspecialchars($adminThemeCard["textMuted"], ENT_QUOTES),
                  htmlspecialchars($adminThemeCard["font"], ENT_QUOTES)
                );
ZONELY_MVC_CODE,
    ],
    'value_theme_key' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $themeKey;
ZONELY_MVC_CODE,
    ],
    'value_theme_preset_json' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $themePresetJson;
ZONELY_MVC_CODE,
    ],
    'value_theme_style' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $themeStyle;
ZONELY_MVC_CODE,
    ],
    'value_theme_name' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $themeName;
ZONELY_MVC_CODE,
    ],
    'end_loop_admin_scripts_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_additional_end_if_admin_scripts' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_addons_ingame_1' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($addons["ingame"] == 1):
ZONELY_MVC_CODE,
    ],
    'if_addons_status_bar_h' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($addons["statusBarH"]):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_additional_end_if_admin_scripts' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_additional_end_if_admin_scripts' => [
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
    'extended_extended_extended_extended_extended_extended_additional_end_if_admin_scripts' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_addons_content_block_1' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($addons["contentBlock"] == 1):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_scripts' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_themes_array_theme_logo_1' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($themesArray["themeLogo"] == 1):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_scripts' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'prepare_host_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$host = strtolower($_SERVER['HTTP_HOST'] ?? '');
ZONELY_MVC_CODE,
    ],
    'if_host_sandbox_zonely_gen_tr_host_www_sandbox_zonely_gen_tr' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (function_exists('zonely_mvc_is_sandbox_demo_host') && \zonely_mvc_is_sandbox_demo_host()):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_scripts' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
];
