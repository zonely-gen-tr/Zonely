<?php

return [
    'load_admin_footer_dependencies' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$zonelyThemeSettingsCss = __ROOT__ . "/Files/Src/Admin/Styles/ThemeSettings/css.php";
if (is_file($zonelyThemeSettingsCss)) {
    require_once $zonelyThemeSettingsCss;
}
ZONELY_MVC_CODE,
    ],
    'if_session_status_php_session_none_session_start_langs_db_query_sele' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (session_status() === PHP_SESSION_NONE && !(function_exists('mvc_admin_render_session_read_only') && mvc_admin_render_session_read_only())) session_start();

          $langs = $db->query("SELECT id, name, flag, COALESCE(is_active,1) AS is_active, COALESCE(is_default,0) AS is_default FROM languages ORDER BY CASE WHEN row_order IS NULL THEN 1 ELSE 0 END, row_order ASC, id DESC")->fetchAll(PDO::FETCH_ASSOC);

          $activeLang = (string)($_SESSION['countryFlags'] ?? '');

          foreach ($langs as $lang):
            $name = (string)($lang['name'] ?? '');
            $flag = (string)($lang['flag'] ?? '');
            $isOn = (int)($lang['is_active'] ?? 1) === 1;

            $cls = 'lang-btn is-passive';
            if (!$isOn) $cls = 'lang-btn is-disabled';
            if ($isOn && $name !== '' && $name === $activeLang) $cls = 'lang-btn is-active';
ZONELY_MVC_CODE,
    ],
    'value_cls' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $cls;
ZONELY_MVC_CODE,
    ],
    'value_name' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($name, ENT_QUOTES);
ZONELY_MVC_CODE,
    ],
    'value_is_on' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $isOn ? '' : 'disabled';
ZONELY_MVC_CODE,
    ],
    'value_flag' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($flag, ENT_QUOTES);
ZONELY_MVC_CODE,
    ],
    'end_loop_admin_footer' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'if_date_h_i_22_00_date_h_i_06_00_avatar_display_files_assets_img_fav' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (date("H:i") >= '22:00' && date("H:i") <= '06:00') {
        $avatarDisplay = ('/Files/Assets/img/favicon/' . $getSettings["favicon"] . '.' . $getSettings["faviconType"]);
      } else {
        $avatarDisplay = ('/Files/Assets/img/favicon/' . $getSettings["favicon"] . '.' . $getSettings["faviconType"]);
      }
ZONELY_MVC_CODE,
    ],
    'value_get_account' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getUserProfileLink($getAccount["id"]);
ZONELY_MVC_CODE,
    ],
    'prepare_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
      $csrf = new CSRF('csrf-sessions', 'csrf-token');
      echo $csrf->input('insertSupport');
ZONELY_MVC_CODE,
    ],
];
