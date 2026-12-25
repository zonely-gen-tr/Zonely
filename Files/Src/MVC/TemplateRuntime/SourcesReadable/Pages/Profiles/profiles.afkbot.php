<?php

return [
    'prepare_mvcfragmentvars_next_mvcfragmentvars_afkaddons_decpaydafkaddons' => [
        'kind' => 'php',
        'code' => 'if (!headers_sent()) {
    header_remove(\'Content-Security-Policy\');
$__mvcFragmentVars = mvc_fragment(\'Pages/Profiles/profiles.afkbot/headers/send_content_security_policy\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);

}

if (!isset($getAccount[\'id\'])) {
    $next = $_SERVER[\'REQUEST_URI\'] ?? \'/profile\';
$__mvcFragmentVars = mvc_fragment(\'Pages/Profiles/profiles.afkbot/headers/send_location\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);

    exit;
}

$afkAddons = [];
if (isset($getSettings[\'addons\'])) {
    $decodedAfkAddons = json_decode((string)$getSettings[\'addons\'], true);
    $afkAddons = is_array($decodedAfkAddons) ? $decodedAfkAddons : [];
}
if ((int)($afkAddons[\'afkbot\'] ?? 0) !== 1) {
',
    ],
    'prepare_csrf_afklisturl_afkcreateurl_afkdeleteurl_afkcommandurl_afkfixedserver' => [
        'kind' => 'php',
        'code' => '    return;
}

$csrf = mvc_csrf();

$afkListUrl = getControllers("AFKBot", "AFKBotListController");
$afkCreateUrl = getControllers("AFKBot", "AFKBotCreateController");
$afkDeleteUrl = getControllers("AFKBot", "AFKBotDeleteController");
$afkCommandUrl = getControllers("AFKBot", "AFKBotCommandController");
$afkFixedServer = trim((string)($getSettings[\'ingameServer\'] ?? \'\'));
',
    ],
    'run_zonelypagestylesheet' => [
        'kind' => 'php',
        'code' => 'echo mvc_theme_plain_style_tag(\'Styles/Profiles/profiles.afkbot.php\', get_defined_vars(), \'data-zonely-page-style="1"\'); ',
    ],
    'value_csrf' => [
        'kind' => 'echo',
        'code' => ' $csrf->input(\'afkBotAction\'); ',
    ],
];
