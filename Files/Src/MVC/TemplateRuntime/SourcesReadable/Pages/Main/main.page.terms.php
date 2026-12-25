<?php

return [
    'prepare_mvcfragmentvars' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.page.terms/data/load_queryies\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'if_get_target_equal_agreements' => [
        'kind' => 'php',
        'code' => 'if (get("target") == \'sozlesmeler\') : ',
    ],
    'if_get_action_equal_registration' => [
        'kind' => 'php',
        'code' => 'if (get("action") == \'kayit\') : ',
    ],
    'value_getpageslistener_updated_kick' => [
        'kind' => 'php',
        'code' => 'echo convertTime($getPagesListener["updated_at"]); ',
    ],
    'value_getpageslistener_html_registration' => [
        'kind' => 'php',
        'code' => 'echo $getPagesListener["htmlKayit"]; ',
    ],
    'elseif_get_action_equal_privacy' => [
        'kind' => 'php',
        'code' => 'elseif (get("action") == \'gizlilik\') : ',
    ],
    'value_getpageslistener_updated_kick_primary' => [
        'kind' => 'php',
        'code' => 'echo convertTime($getPagesListener["updated_at"]); ',
    ],
    'value_get_pages_listener_privacy_html' => [
        'kind' => 'php',
        'code' => 'echo $getPagesListener["htmlGizlilik"];
if (!empty($getAccount["id"]) && !empty($getAccount["loginToken"])) {
    echo \'<p class="mt-3"><a data-no-spa="true" href="/Files/Controllers/ControllersAll.php?main=ZonelyPrivacy&amp;container=Requests">\',
        htmlspecialchars(_("Başvurularım"), ENT_QUOTES, "UTF-8"), "</a></p>";
}',
    ],
    'elseif_get_action_equal_sale' => [
        'kind' => 'php',
        'code' => 'elseif (get("action") == \'satis\') : ',
    ],
    'value_getpageslistener_updated_kick_tertiary' => [
        'kind' => 'php',
        'code' => 'echo convertTime($getPagesListener["updated_at"]); ',
    ],
    'value_get_pages_listener_sales_html' => [
        'kind' => 'php',
        'code' => 'echo $getPagesListener["htmlSatis"]; ',
    ],
    'else_get_action_equal_registration' => [
        'kind' => 'php',
        'code' => 'else : ',
    ],
    'run_load' => [
        'kind' => 'php',
        'code' => 'load("/404"); ',
    ],
    'end_get_action_equal_registration' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'else_get_target_equal_agreements' => [
        'kind' => 'php',
        'code' => 'else : ',
    ],
    'run_load_primary' => [
        'kind' => 'php',
        'code' => 'load("/404"); ',
    ],
    'end_get_target_equal_agreements' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
];
