<?php

return [
    'prepare_map_s_open_s_cpay' => [
        'kind' => 'php',
        'code' => 'function mc2html(string $s): string
{
  $map = [
    \'0\' => \'#000000\',
    \'1\' => \'#0000AA\',
    \'2\' => \'#00AA00\',
    \'3\' => \'#00AAAA\',
    \'4\' => \'#AA0000\',
    \'5\' => \'#AA00AA\',
    \'6\' => \'#FFAA00\',
    \'7\' => \'#AAAAAA\',
    \'8\' => \'#555555\',
    \'9\' => \'#5555FF\',
    \'a\' => \'#55FF55\',
    \'b\' => \'#55FFFF\',
    \'c\' => \'#FF5555\',
    \'d\' => \'#FF55FF\',
    \'e\' => \'#FFFF55\',
    \'f\' => \'#FFFFFF\',
  ];
  $s = nl2br(htmlspecialchars($s, ENT_QUOTES));
  $open = [\'color\' => [], \'bold\' => [], \'strike\' => [], \'underline\' => [], \'italic\' => []];
  $s = preg_replace_callback(\'/§([0-9a-fknlmor])/i\', function ($m) use (&$open, $map) {
    $code = strtolower($m[1]);
    switch ($code) {
      case \'r\':
        $close = \'\';
        $close .= str_repeat(\'</i>\', count($open[\'italic\']));
        $close .= str_repeat(\'</u>\', count($open[\'underline\']));
        $close .= str_repeat(\'</s>\', count($open[\'strike\']));
        $close .= str_repeat(\'</b>\', count($open[\'bold\']));
        $close .= str_repeat(\'</span>\', count($open[\'color\']));
        foreach ($open as &$arr) {
          $arr = [];
        }
        return $close;
      case \'l\':
        $open[\'bold\'][] = true;
        return \'<b>\';
      case \'m\':
        $open[\'strike\'][] = true;
        return \'<s>\';
      case \'n\':
        $open[\'underline\'][] = true;
        return \'<u>\';
      case \'o\':
        $open[\'italic\'][] = true;
        return \'<i>\';
      default:
        if (isset($map[$code])) {
          $open[\'color\'][] = true;
          return \'<span style="color:\' . $map[$code] . \'">\';
        }
    }
    return \'\';
  }, $s);
  foreach ([\'italic\' => \'i\', \'underline\' => \'u\', \'strike\' => \'s\', \'bold\' => \'b\', \'color\' => \'span\'] as $key => $tag) {
    $s .= str_repeat("</$tag>", count($open[$key]));
  }
  return $s;
}
session_start();
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.banned/data/load_punishment\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);

$query->execute([getMinecraftRealName($getAccount["id"])]);
$row = $query->fetch(PDO::FETCH_ASSOC);


$reason      = $row[\'reason\'];
$durationRaw = $row[\'duration\'];
$hasDuration = !empty($durationRaw) ? 1 : 0;
if ($hasDuration) {
  if (!preg_match(\'/^(\\d+)([dmsy])$/\', $durationRaw, $m)) {
  }
  $num  = (int)$m[1];
  $unit = $m[2];

  $start = new DateTime($row[\'date\']);
  switch ($unit) {
    case \'d\':
      $interval = new DateInterval("P{$num}D");
      break;
    case \'m\':
      $interval = new DateInterval("PT{$num}M");
      break;
    case \'s\':
      $interval = new DateInterval("PT{$num}S");
      break;
    case \'y\':
      $interval = new DateInterval("P{$num}Y");
      break;
    default:
  }
  $expiry = (clone $start)->add($interval);
  $now    = new DateTime();

  if ($now > $expiry) {
  }

  $diff = $now->diff($expiry);
  if ($diff->d > 0) {
    $remainingRaw = $diff->d . \'d\';
  } elseif ($diff->h > 0) {
    $remainingRaw = $diff->h . \'h\';
  } elseif ($diff->i > 0) {
    $remainingRaw = $diff->i . \'m\';
  } else {
    $remainingRaw = $diff->s . \'s\';
  }
}
',
    ],
    'run_zonelypagestylesheet' => [
        'kind' => 'php',
        'code' => 'echo mvc_theme_plain_style_tag(\'Styles/Main/main.banned.php\', get_defined_vars(), \'data-zonely-page-style="1"\'); ',
    ],
    'value_getsettings_team' => [
        'kind' => 'php',
        'code' => 'echo $getSettings["team"]; ',
    ],
    'value_reason' => [
        'kind' => 'php',
        'code' => 'echo mc2html($reason); ',
    ],
    'if_hasduration' => [
        'kind' => 'php',
        'code' => 'if ($hasDuration): ',
    ],
    'value_remainingraw' => [
        'kind' => 'echo',
        'code' => ' humanDuration($remainingRaw) ',
    ],
    'else_hasduration' => [
        'kind' => 'php',
        'code' => 'else: ',
    ],
    'end_hasduration' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_server_http_host' => [
        'kind' => 'php',
        'code' => 'echo $_SERVER[\'HTTP_HOST\']; ',
    ],
    'prepare_developer_banned_languages' => [
        'kind' => 'php',
        'code' => '$developerBannedLanguages = [];
            $languageRows = $db->query("SELECT name, flag, is_active FROM languages ORDER BY row_order, id")->fetchAll(PDO::FETCH_ASSOC);
            $activeLanguage = (string)($_SESSION["countryFlags"] ?? "");
            foreach ($languageRows as $languageRow) {
                if (isset($languageRow["is_active"]) && (int)$languageRow["is_active"] !== 1) continue;
                $languageRow["active"] = $languageRow["name"] === $activeLanguage ? "is-active" : "";
                $developerBannedLanguages[] = $languageRow;
            }',
    ],
    'prepare_mvcfragmentvars' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.banned/render/filter_button_class_secondary\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'prepare_mvcfragmentvars_primary' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.banned/render/filter_button_class\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
];
