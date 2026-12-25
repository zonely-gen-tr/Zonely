<?php

return [
    'prepare_csrf_addons_tokenparam_mvcfragmentvars_rec' => [
        'kind' => 'php',
        'code' => '$csrf = mvc_csrf();
$addons = json_decode($getSettings[\'addons\'], true);
if (empty($addons[\'mail\'])) {
  load(\'/404\');
  return;
}

$tokenParam = get(\'token\');
if ($tokenParam) {
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.verify/data/load_user_verification_addons_tokenparam_rec\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);

  $stmt->execute([$tokenParam]);
  $rec = $stmt->fetch(PDO::FETCH_ASSOC);

  if ($rec) {
    if ((int)$rec[\'verified\'] === 0) {
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.verify/data/update_user_verification\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);

      $message = _(\'E-posta başarıyla doğrulandı! Siteye erişebilirsiniz.\');
    } else {
      $message = _(\'E-posta zaten doğrulanmış.\');
    }
',
    ],
    'value_message' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($message, ENT_QUOTES, \'UTF-8\') ',
    ],
    'if_has_getaccount_id' => [
        'kind' => 'php',
        'code' => 'if (isset($getAccount[\'id\'])): ',
    ],
    'else_has_getaccount_id' => [
        'kind' => 'php',
        'code' => 'else: ',
    ],
    'end_has_getaccount_id' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'run_zonelypagestylesheet' => [
        'kind' => 'php',
        'code' => 'echo mvc_theme_plain_style_tag(\'Styles/Main/main.verify.php\', get_defined_vars(), \'data-zonely-page-style="1"\'); ',
    ],
    'prepare_mvcfragmentvars_row_csrf' => [
        'kind' => 'php',
        'code' => '  } else {
    load(\'/404\');
  }
  return;
}

if (!isset($getAccount[\'id\'])) {
  load(\'/login\');
  return;
}
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.verify/data/load_user_verification_prepare_row_csrf\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);

$stmt->execute([$getAccount[\'id\']]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);
if ($row && (int)$row[\'verified\'] === 1) {
  load(\'/profile\');
  return;
}

$csrf = mvc_csrf();
echo "<input id=\"zn-mail-csrf\" type=\"hidden\" value=\"".ZonelyPrivacy::h($_COOKIE[\'csrf_cookie\'] ?? \'\')."\">";
',
    ],
    'run_zonelypagestylesheet_primary' => [
        'kind' => 'php',
        'code' => 'echo mvc_theme_plain_style_tag(\'Styles/Main/main.verify.php\', get_defined_vars(), \'data-zonely-page-style="1"\'); ',
    ],
];
