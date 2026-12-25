<?php

return [
    'run_if_load' => [
        'kind' => 'php',
        'code' => 'if ($getSettings["installStatus"] == 1) {
  load("/");
}
',
    ],
    'run_zonelypagestylesheet' => [
        'kind' => 'php',
        'code' => 'echo mvc_theme_plain_style_tag(\'Styles/Main/main.setup.php\', get_defined_vars(), \'data-zonely-page-style="1"\'); ',
    ],
    'prepare_alpha_base_first_selectond_langs' => [
        'kind' => 'php',
        'code' => '                if (session_status() === PHP_SESSION_NONE) session_start();

                function flag_emoji(string $alpha2): string
                {
                  $alpha2 = strtoupper(trim($alpha2));
                  if (!preg_match(\'/^[A-Z]{2}$/\', $alpha2)) {
                    return htmlspecialchars($alpha2, ENT_QUOTES, \'UTF-8\');
                  }
                  $base = 127462;
                  $first = mb_chr($base + ord($alpha2[0]) - 65, \'UTF-8\');
                  $second = mb_chr($base + ord($alpha2[1]) - 65, \'UTF-8\');
                  return $first . $second;
                }

                $langs = [
                  [
                    \'id\'         => 7,
                    \'userid\'     => 1,
                    \'name\'       => \'tr_TR\',
                    \'flag\'       => \'Turkey (\',
                    \'is_active\'  => 1,
                    \'is_default\' => 1,
                    \'created_at\' => \'2025-05-22 14:02:01\',
                  ],
                  [
                    \'id\'         => 8,
                    \'userid\'     => 1,
                    \'name\'       => \'en_US\',
                    \'flag\'       => \'United S\',
                    \'is_active\'  => 1,
                    \'is_default\' => 0,
                    \'created_at\' => \'2025-05-22 14:02:01\',
                  ],
                ];

                if (empty($_SESSION[\'countryFlags\'])) {
                  $defaultName = null;
                  foreach ($langs as $l) {
                    if (!empty($l[\'is_default\'])) {
                      $defaultName = $l[\'name\'];
                      break;
                    }
                  }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.setup/template/prepare_default_language\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);

                }
                ',
    ],
    'prepare_countryname_nameslang_btnclass' => [
        'kind' => 'php',
        'code' => 'foreach ($langs as $lang):
                    $countryName = htmlspecialchars($lang[\'flag\']);
                    $nameslang = $lang[\'name\'];
                    if ($lang[\'is_active\'] == 0) {
                      $btnClass = \'btn-secondary disabled\';
                    } else {
                      $btnClass = ($nameslang === $_SESSION[\'countryFlags\'])
                        ? \'btn-dark\'
                        : \'btn-light-youtube\';
                    }
                  ',
    ],
    'value_btnclass_css_class' => [
        'kind' => 'echo',
        'code' => ' $btnClass ',
    ],
    'value_nameslang_data_country_name' => [
        'kind' => 'echo',
        'code' => ' $nameslang ',
    ],
    'value_countryname_field_value' => [
        'kind' => 'echo',
        'code' => ' $countryName ',
    ],
    'end_prepare_countryname_nameslang_btnclass' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'value_session_countryflags_field_value' => [
        'kind' => 'echo',
        'code' => ' $_SESSION[\'countryFlags\']; ',
    ],
    'result_defined' => [
        'kind' => 'php',
        'code' => 'echo (defined(\'CURRENT_VERSION\') ? CURRENT_VERSION : \'0.0.0\'); ',
    ],
];
