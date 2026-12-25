<?php

return [
    'prepare_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
getMergedPermissionsSelected($getAccount["id"], "themesettings");
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
$csrf = new CSRF('csrf-sessions', 'csrf-token');
$themesArray = json_decode($getSettings["themes"], true);
$rawHost = $_SERVER['HTTP_HOST'] ?? ($_SERVER['SERVER_NAME'] ?? 'localhost');
if (strpos($rawHost, ',') !== false) $rawHost = trim(explode(',', $rawHost)[0]);
$h = strtolower(trim($rawHost));
if (strpos($h, 'www.') === 0) $h = substr($h, 4);
$domainSafe = preg_replace('~[^a-z0-9\.\-]~', '-', $h);
$domainSafe = trim($domainSafe, '.-');
$host = strtolower($_SERVER['HTTP_HOST'] ?? '');
ZONELY_MVC_CODE,
    ],
    'prepare_csrf_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
getMergedPermissionsSelected($getAccount["id"], "themesettings");
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
$csrf = new CSRF('csrf-sessions', 'csrf-token');

$themesArray = json_decode($getSettings["themes"], true);
if (!is_array($themesArray)) {
  $themesArray = [];
}
$addons = json_decode($getSettings["addons"], true);
if (!is_array($addons)) {
  $addons = [];
}

$previewBase = "/";
if (!empty($_SERVER["DOCUMENT_ROOT"])) {
  $docRoot = str_replace("\\", "/", rtrim($_SERVER["DOCUMENT_ROOT"], "/"));
  $rootPath = str_replace("\\", "/", rtrim(__ROOT__, "/"));
  if ($docRoot !== "" && strpos($rootPath, $docRoot) === 0) {
    $relPath = substr($rootPath, strlen($docRoot));
    $relPath = "/" . trim($relPath, "/");
    $previewBase = ($relPath === "/") ? "/" : $relPath . "/";
  }
}

$fontBase = $themesArray["font_base"] ?? "Poppins, sans-serif";
$fontHeading = $themesArray["font_heading"] ?? "Playfair Display, serif";
$fontSizeBase = $themesArray["font_size_base"] ?? "16";
$fontSizeH1 = $themesArray["font_size_h1"] ?? "34";
$fontSizeH2 = $themesArray["font_size_h2"] ?? "28";
$fontSizeH3 = $themesArray["font_size_h3"] ?? "22";
$fontSizeP = $themesArray["font_size_p"] ?? "16";

$themeBaseName = function_exists('mvc_theme_base_name') ? (string)mvc_theme_base_name() : '';
$selectedThemeName = function_exists('mvc_active_theme_name')
  ? (string)mvc_active_theme_name()
  : $themeBaseName;
  $paletteLight = [
    "--bs-blue" => _("Mavi"),
    "--bs-indigo" => _("Çivit"),
    "--bs-purple" => _("Mor"),
    "--bs-pink" => _("Pembe"),
    "--bs-red" => _("Kırmızı"),
    "--bs-orange" => _("Turuncu"),
    "--bs-yellow" => _("Sarı"),
    "--bs-green" => _("Yeşil"),
    "--bs-teal" => _("Turkuaz"),
    "--bs-cyan" => _("Camgöbeği"),
    "--bs-gray" => _("Gri"),
    "--bs-gray-dark" => _("Koyu Gri"),
    "--bs-gray-100" => _("Gri 10"),
    "--bs-gray-200" => _("Gri 20"),
    "--bs-gray-300" => _("Gri 30"),
    "--bs-gray-400" => _("Gri 40"),
    "--bs-gray-500" => _("Gri 50"),
    "--bs-gray-600" => _("Gri 60"),
    "--bs-gray-700" => _("Gri 70"),
    "--bs-gray-800" => _("Gri 80"),
    "--bs-gray-900" => _("Gri 90"),
  ];

  $paletteDark = [
    "--bs-dark-blue" => _("Mavi"),
    "--bs-dark-indigo" => _("Çivit"),
    "--bs-dark-purple" => _("Mor"),
    "--bs-dark-pink" => _("Pembe"),
    "--bs-dark-red" => _("Kırmızı"),
    "--bs-dark-orange" => _("Turuncu"),
    "--bs-dark-yellow" => _("Sarı"),
    "--bs-dark-green" => _("Yeşil"),
    "--bs-dark-teal" => _("Turkuaz"),
    "--bs-dark-cyan" => _("Camgöbeği"),
    "--bs-dark-gray" => _("Gri"),
    "--bs-dark-gray-dark" => _("Koyu Gri"),
    "--bs-dark-gray-100" => _("Gri 10"),
    "--bs-dark-gray-200" => _("Gri 20"),
    "--bs-dark-gray-300" => _("Gri 30"),
    "--bs-dark-gray-400" => _("Gri 40"),
    "--bs-dark-gray-500" => _("Gri 50"),
    "--bs-dark-gray-600" => _("Gri 60"),
    "--bs-dark-gray-700" => _("Gri 70"),
    "--bs-dark-gray-800" => _("Gri 80"),
    "--bs-dark-gray-900" => _("Gri 90"),
  ];

  $importantLight = [
    "--bs-secondary" => _("İkincil"),
    "--bs-success" => _("Başarılı"),
    "--bs-info" => _("Bilgi"),
    "--bs-warning" => _("Uyarı"),
    "--bs-danger" => _("Tehlike"),
    "--bs-body-bg" => _("Gövde Arkaplanı"),
    "--bs-body-color" => _("Gövde Metni"),
  ];

  $importantDark = [
    "--bs-dark-secondary" => _("İkincil"),
    "--bs-dark-success" => _("Başarılı"),
    "--bs-dark-info" => _("Bilgi"),
    "--bs-dark-warning" => _("Uyarı"),
    "--bs-dark-danger" => _("Tehlike"),
    "--bs-dark-body-bg" => _("Gövde Arkaplanı"),
    "--bs-dark-body-color" => _("Gövde Metni"),
  ];

$mainSwatches = [
  "#22c55e",
  "#22d3ee",
  "#3b82f6",
  "#60a5fa",
  "#8b5cf6",
  "#ef4444",
  "#f97316",
  "#eab308",
  "#f472b6",
  "#10b981",
  "#4ade80",
  "#a3e635",
  "#2563eb",
  "#f59e0b",
  "#fb7185",
  "#fca5a5",
  "#9ca3af",
  "#94a3b8",
  "#64748b",
  "#0ea5e9",
  "#14b8a6"
];

$logoAnimHtml = "";
$contentAnimHtml = "";

function renderLogoAnimHtml($themesArray, $getSettings)
{
ZONELY_MVC_CODE,
    ],
    'prepare_t_raw' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$t_raw = $themesArray ?? [];
  $t = is_array($t_raw) ? $t_raw : (json_decode($t_raw, true) ?: []);

  $flag_exists = array_key_exists('logo_anim_enable', $t);
  $t['logo_anim_enable'] = isset($t['logo_anim_enable']) ? (int)$t['logo_anim_enable'] : 1;
  $t['logo_anim_height'] = isset($t['logo_anim_height']) ? (int)$t['logo_anim_height'] : 96;
  $t['reduce_motion']    = isset($t['reduce_motion'])    ? (int)$t['reduce_motion']    : 0;

  $logoSrc = mvc_settings_asset_url(is_array($getSettings ?? null) ? $getSettings : [], 'logo', 'logoType', 'logo') . '?v=' . time();

  if (!$flag_exists) {
    $seed_layers = [
      ['type' => 'nabiz', 'duration' => 2500, 'delay' => 0, 'mode' => 'loop']
    ];
  } else {
    $seed_layers = [
      ['type' => 'yakinas',     'duration' => 800,  'delay' => 0, 'mode' => 'enter'],
      ['type' => 'yukari-kay',  'duration' => 700,  'delay' => 0, 'mode' => 'chain'],
      ['type' => 'serit-paril', 'duration' => 1100, 'delay' => 0, 'mode' => 'loop'],
    ];
  }

  if (!isset($t['logo_anim_layers']) || empty($t['logo_anim_layers'])) {
    $t['logo_anim_layers'] = $seed_layers;
  } else {
    if (is_string($t['logo_anim_layers'])) {
      $decoded = json_decode($t['logo_anim_layers'], true);
      if (is_array($decoded)) $t['logo_anim_layers'] = $decoded;
    }
    if (!is_array($t['logo_anim_layers']) || count($t['logo_anim_layers']) === 0) {
      $t['logo_anim_layers'] = $seed_layers;
    }
  }
ZONELY_MVC_CODE,
    ],
    'value_logo_src' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($logoSrc);
ZONELY_MVC_CODE,
    ],
    'value_t' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)$t['logo_anim_enable'];
ZONELY_MVC_CODE,
    ],
    'value_t_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($t['logo_anim_enable'] ? 'checked' : '');
ZONELY_MVC_CODE,
    ],
    'value_t_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)$t['logo_anim_height'];
ZONELY_MVC_CODE,
    ],
    'value_t_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)$t['reduce_motion'];
ZONELY_MVC_CODE,
    ],
    'value_t_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($t['reduce_motion'] ? 'checked' : '');
ZONELY_MVC_CODE,
    ],
    'value_t_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars(json_encode($t["logo_anim_layers"], JSON_UNESCAPED_UNICODE));
ZONELY_MVC_CODE,
    ],
    'run_admin_main_themes' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
}

ob_start();
ZONELY_MVC_CODE,
    ],
    'prepare_t' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$t = $themesArray ?? [];

  $t['anim_cards_enable']    = $t['anim_cards_enable']    ?? 1;
  $t['anim_cards_type']      = $t['anim_cards_type']      ?? 'fade';
  $t['anim_cards_easing']    = $t['anim_cards_easing']    ?? 'cubic-bezier(0.22,1,0.36,1)';
  $t['anim_cards_duration']  = $t['anim_cards_duration']  ?? 500;
  $t['anim_cards_stagger']   = $t['anim_cards_stagger']   ?? 60;
  $t['anim_cards_trigger']   = $t['anim_cards_trigger']   ?? 'inview';
  $t['anim_cards_once']      = $t['anim_cards_once']      ?? 1;
  $t['anim_cards_direction'] = $t['anim_cards_direction'] ?? 'any';
  $t['anim_cards_reset_out'] = $t['anim_cards_reset_out'] ?? 0;
  $t['anim_cards_threshold'] = $t['anim_cards_threshold'] ?? 0.15;
  $t['anim_cards_offset']    = $t['anim_cards_offset']    ?? 0;

  $t['anim_hover_enable']        = $t['anim_hover_enable']        ?? 1;
  $t['anim_hover_type']          = $t['anim_hover_type']          ?? 'tilt';
  $t['anim_hover_scale']         = $t['anim_hover_scale']         ?? 1.02;
  $t['anim_hover_duration']      = $t['anim_hover_duration']      ?? 180;
  $t['anim_hover_tilt_mode']     = $t['anim_hover_tilt_mode']     ?? 'follow';
  $t['anim_hover_tilt_strength'] = $t['anim_hover_tilt_strength'] ?? 1.00;
  $t['anim_hover_tilt_z']        = $t['anim_hover_tilt_z']        ?? 0;
  $t['anim_hover_tilt_alt']      = $t['anim_hover_tilt_alt']      ?? 1;

  $t['anim_hover_master_off']    = $t['anim_hover_master_off']    ?? 0;

  $t['skeleton_enable']      = $t['skeleton_enable']      ?? 0;
  $t['skeleton_for_images']  = $t['skeleton_for_images']  ?? 1;
  $t['skeleton_for_text']    = $t['skeleton_for_text']    ?? 1;
  $t['skeleton_shimmer']     = $t['skeleton_shimmer']     ?? 1;
  $t['skeleton_radius']      = $t['skeleton_radius']      ?? 10;
  $t['skeleton_duration']    = $t['skeleton_duration']    ?? 1200;

  $t['reduce_motion']        = $t['reduce_motion']        ?? 0;
ZONELY_MVC_CODE,
    ],
    'value_themes_array' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($themesArray['anim_cards_enable'] == 1) ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'value_themes_array_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($themesArray["anim_cards_enable"] == 1) ? '' : 'style="display:none;"';
ZONELY_MVC_CODE,
    ],
    'prepare_types' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$types = [
              'fade'        => _('Soluklaş (Fade)'),
              'slide-up'    => _('Yukarı Kay'),
              'slide-right' => _('Sağa Kay'),
              'zoom-in'     => _('Yakınlaş (Zoom In)'),
              'flip'        => _('Çevir (Flip)'),
            ];
            foreach ($types as $k => $v) {
              $sel = ($t['anim_cards_type'] === $k) ? 'selected' : '';
              echo "<option value=\"$k\" $sel>$v</option>";
            }
ZONELY_MVC_CODE,
    ],
    'value_t_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($t['anim_cards_trigger'] === 'load'  ? 'selected' : '');
ZONELY_MVC_CODE,
    ],
    'value_t_final' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($t['anim_cards_trigger'] === 'inview' ? 'selected' : '');
ZONELY_MVC_CODE,
    ],
    'prepare_dirs' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$dirs = ['any' => _('Her Yön'), 'down' => _('Aşağı Kayarken'), 'up' => _('Yukarı Kayarken')];
            foreach ($dirs as $k => $v) {
              $sel = ($t['anim_cards_direction'] === $k) ? 'selected' : '';
              echo "<option value=\"$k\" $sel>$v</option>";
            }
ZONELY_MVC_CODE,
    ],
    'value_themes_array_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($themesArray['anim_cards_once'] == 1) ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'value_themes_array_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($themesArray['anim_cards_reset_out'] == 1) ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'value_t_detail' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)$t['anim_cards_duration'];
ZONELY_MVC_CODE,
    ],
    'value_t_summary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)$t['anim_cards_duration'];
ZONELY_MVC_CODE,
    ],
    'value_t_current' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)$t['anim_cards_stagger'];
ZONELY_MVC_CODE,
    ],
    'value_t_next' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)$t['anim_cards_stagger'];
ZONELY_MVC_CODE,
    ],
    'value_t_previous' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($t['anim_cards_threshold']);
ZONELY_MVC_CODE,
    ],
    'additional_value_t' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($t['anim_cards_threshold']);
ZONELY_MVC_CODE,
    ],
    'extended_additional_value_t' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)$t['anim_cards_offset'];
ZONELY_MVC_CODE,
    ],
    'extended_extended_additional_value_t' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)$t['anim_cards_offset'];
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_additional_value_t' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($t['anim_cards_easing']);
ZONELY_MVC_CODE,
    ],
    'prepare_presets' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$presets = [
            'yumusak' => [_('Yumuşak'), 'cubic-bezier(0.22,1,0.36,1)'],
            'standart' => [_('Standart'), 'cubic-bezier(0.4,0,0.2,1)'],
            'dinamik' => [_('Dinamik'), 'cubic-bezier(0.12,0.8,0.2,1)'],
            'spring'  => [_('Yay'), 'cubic-bezier(0.34,1.56,0.64,1)'],
            'hizli'   => [_('Hızlı'), 'cubic-bezier(0.15,0.85,0.25,1)'],
            'linear'  => [_('Doğrusal'), 'linear'],
          ];
          foreach ($presets as $key => $pr) {
            $checked = ($t['anim_cards_easing'] === $pr[1]) ? 'checked' : '';
            echo '
    ' . _('<input type="radio" class="btn-check rounded" name="easing_preset" id="ease_') . $key . _('" value="') . $pr[1] . '" ' . $checked . _('>
    <label class="btn btn-sm btn-light btn-active-info kt-ease-pill" for="ease_') . $key . _('" data-ease="') . $pr[1] . '">' . $pr[0] . _('</label>') . '
  ';
          }
ZONELY_MVC_CODE,
    ],
    'value_themes_array_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($themesArray['reduce_motion'] == 1) ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'value_themes_array_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($themesArray['anim_hover_enable'] == 1) ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'value_themes_array_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($themesArray['anim_hover_master_off'] == 1) ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'prepare_h_types' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$hTypes = ['lift' => _('Kaldır'), 'shadow' => _('Gölge'), 'tilt' => _('Eğim')];
            foreach ($hTypes as $k => $v) {
              $sel = ($t['anim_hover_type'] === $k) ? 'selected' : '';
              echo "<option value=\"$k\" $sel>$v</option>";
            }
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_additional_value_t' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($t['anim_hover_tilt_mode'] === 'follow' ? 'selected' : '');
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_additional_value_t' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($t['anim_hover_tilt_mode'] === 'fixed'  ? 'selected' : '');
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_additional_value_t' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($t['anim_hover_tilt_strength']);
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_additional_value_t' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($t['anim_hover_tilt_strength']);
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_additional_value_t' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)$t['anim_hover_tilt_z'];
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_t' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)$t['anim_hover_tilt_z'];
ZONELY_MVC_CODE,
    ],
    'value_themes_array_final' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($themesArray['anim_hover_tilt_alt'] == 1) ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_t' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($t['anim_hover_scale']);
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_t' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($t['anim_hover_scale']);
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_t' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)$t['anim_hover_duration'];
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_t' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)$t['anim_hover_duration'];
ZONELY_MVC_CODE,
    ],
    'value_themes_array_detail' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($themesArray['skeleton_enable'] == 1) ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'value_themes_array_summary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($themesArray['skeleton_for_images'] == 1) ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'value_themes_array_current' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($themesArray['skeleton_for_text'] == 1) ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'value_themes_array_next' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($themesArray['skeleton_shimmer'] == 1) ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_t' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)$t['skeleton_radius'];
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_t' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)$t['skeleton_radius'];
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_t' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)$t['skeleton_duration'];
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_t' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)$t['skeleton_duration'];
ZONELY_MVC_CODE,
    ],
    'value_themes_array_previous' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($themesArray['anim_cards_enable'] == 1) ? '' : 'style="display:none;"';
ZONELY_MVC_CODE,
    ],
    'prepare_content_anim_html' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$contentAnimHtml = ob_get_clean();

ob_start();
renderLogoAnimHtml($themesArray, $getSettings);
$logoAnimHtml = ob_get_clean();

function namespaceMenuHtml($html, $prefix)
{
  if ($prefix === "") {
    return $html;
  }

  $ids = [
    "drawer_menus_add_button",
    "kanban-container",
    "menusForm",
    "drawer_menus_add",
    "drawer_menus_add_close",
    "menu_title",
    "featherPickerWrap",
    "menu_icon",
    "iconpickerBtn",
    "iconpickerPreview",
    "iconSearch",
    "iconSearchClear",
    "iconGrid",
    "iconPager",
    "firstIcons",
    "prevIcons",
    "pageNow",
    "pageTotal",
    "nextIcons",
    "lastIcons",
    "menu_type",
    "modalTypeContainer",
    "modal_type",
    "modalTextContainer",
    "modal_text",
    "buttonTableContainer",
    "buttonsTable",
    "addButtonRow",
    "menuLinkWrapper",
    "menu_link",
    "menuLinkWrapper2",
    "menu_target",
    "menu_description",
    "parent_menu",
    "rgb",
    "menus-container"
  ];

  $idSet = array_fill_keys($ids, true);

  $html = preg_replace_callback('/\bid=(["\'])([^"\']+)\1/', function ($m) use ($prefix, $idSet) {
    $id = $m[2];
    if (isset($idSet[$id])) {
      return 'id=' . $m[1] . $prefix . $id . $m[1];
    }
    return $m[0];
  }, $html);

  $html = preg_replace_callback('/\bfor=(["\'])([^"\']+)\1/', function ($m) use ($prefix, $idSet) {
    $id = $m[2];
    if (isset($idSet[$id])) {
      return 'for=' . $m[1] . $prefix . $id . $m[1];
    }
    return $m[0];
  }, $html);

  foreach ($ids as $id) {
    $html = str_replace('#' . $id, '#' . $prefix . $id, $html);
  }

  $fnNames = [
    "faClassToIconName",
    "renderBoards",
    "initSortable",
    "updateAllOrder",
    "editMenu",
    "deleteMenu",
    "loadMenus"
  ];

  $html = preg_replace_callback('/<script\b([^>]*)>(.*?)<\/script>/is', function ($m) use ($prefix, $ids, $fnNames) {
    $script = $m[2];
    foreach ($ids as $id) {
      $script = preg_replace('/\b' . preg_quote($id, '/') . '\b/', $prefix . $id, $script);
    }
    $script = str_replace('board-', $prefix . 'board-', $script);
    foreach ($fnNames as $fn) {
      $script = preg_replace('/\b' . preg_quote($fn, '/') . '\b/', $prefix . $fn, $script);
    }
    return '<script' . $m[1] . '>' . $script . '</script>';
  }, $html);

  return $html;
}
ZONELY_MVC_CODE,
    ],
    'if_empty_get_settings_favicon_empty_get_settings_favicon_type' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (!empty($getSettings["favicon"]) && !empty($getSettings["faviconType"])):
ZONELY_MVC_CODE,
    ],
    'value_get_settings' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getSettings["favicon"], ENT_QUOTES);
ZONELY_MVC_CODE,
    ],
    'value_get_settings_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getSettings["faviconType"], ENT_QUOTES);
ZONELY_MVC_CODE,
    ],
    'value_admin_main_themes' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo time();
ZONELY_MVC_CODE,
    ],
    'else_admin_main_themes' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
else:
ZONELY_MVC_CODE,
    ],
    'end_if_admin_main_themes' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'value_get_settings_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getSettings["team"] ?? _("Zonely"), ENT_QUOTES);
ZONELY_MVC_CODE,
    ],
    'value_get_settings_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getSettings["team"] ?? "", ENT_QUOTES);
ZONELY_MVC_CODE,
    ],
    'value_get_settings_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getSettings["slogan"] ?? "", ENT_QUOTES);
ZONELY_MVC_CODE,
    ],
    'if_empty_addons_ingame_int_addons_ingame_1' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (!empty($addons["ingame"]) && (int)$addons["ingame"] === 1):
ZONELY_MVC_CODE,
    ],
    'value_get_settings_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getSettings["ingameServer"] ?? "", ENT_QUOTES);
ZONELY_MVC_CODE,
    ],
    'else_admin_main_themes_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
else:
ZONELY_MVC_CODE,
    ],
    'value_get_settings_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getSettings["ingameServer"] ?? "", ENT_QUOTES);
ZONELY_MVC_CODE,
    ],
    'end_if_admin_main_themes_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'prepare_theme_tags_value' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$themeTagsValue = $getSettings["tags"] ?? "";
                    $themeTagsValue = html_entity_decode($themeTagsValue, ENT_QUOTES);
                    $themeTagsValue = html_entity_decode($themeTagsValue, ENT_QUOTES);
ZONELY_MVC_CODE,
    ],
    'value_theme_tags_value' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($themeTagsValue, ENT_QUOTES);
ZONELY_MVC_CODE,
    ],
    'value_get_settings_final' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getSettings["desc"] ?? "", ENT_QUOTES);
ZONELY_MVC_CODE,
    ],
    'value_get_settings_detail' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getSettings["adress"] ?? "";
ZONELY_MVC_CODE,
    ],
    'if_strcasecmp_string_selected_theme_name_norix_0' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (strcasecmp((string)$selectedThemeName, "Norix") === 0):
ZONELY_MVC_CODE,
    ],
    'value_get_settings_summary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getSettings["pagetitle"] ?? "", ENT_QUOTES);
ZONELY_MVC_CODE,
    ],
    'value_get_settings_current' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getSettings["pagesubtitle"] ?? "", ENT_QUOTES);
ZONELY_MVC_CODE,
    ],
    'end_if_admin_main_themes_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'value_get_settings_next' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars(($getSettings["mail"] ?? "") !== '0' ? ($getSettings["mail"] ?? "") : "", ENT_QUOTES);
ZONELY_MVC_CODE,
    ],
    'value_get_settings_previous' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars(($getSettings["phone"] ?? "") !== '0' ? ($getSettings["phone"] ?? "") : "", ENT_QUOTES);
ZONELY_MVC_CODE,
    ],
    'additional_value_get_settings' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars(($getSettings["whatsapp"] ?? "") !== '0' ? ($getSettings["whatsapp"] ?? "") : "", ENT_QUOTES);
ZONELY_MVC_CODE,
    ],
    'prepare_csrf_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
                  $csrf = new CSRF('csrf-sessions', 'csrf-token');
                  echo $csrf->input('updateSettings');
ZONELY_MVC_CODE,
    ],
    'extended_additional_value_get_settings' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars(mvc_asset_file_component($getSettings['logo'] ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'extended_extended_additional_value_get_settings' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars(mvc_asset_extension_component($getSettings['logoType'] ?? 'png', 'png'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_admin_main_themes_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo time();
ZONELY_MVC_CODE,
    ],
    'prepare_visible_theme_keys' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$visibleThemeKeys = array_merge(
              array_keys($paletteLight),
              array_keys($paletteDark),
              array_keys($importantLight),
              array_keys($importantDark),
              [
                "colorPalette",
                "--bs-primary",
                "--bs-dark-primary",
                "defaultTheme",
                "collapse",
                "container_width",
                "align_left",
                "align_right",
                "center",
                "themeLogo",
                "font_base",
                "font_heading",
                "font_size_base",
                "font_size_h1",
                "font_size_h2",
                "font_size_h3",
                "font_size_p"
              ]
            );
            $visibleThemeKeys = array_flip($visibleThemeKeys);
            foreach ($themesArray as $k => $v) {
              if (isset($visibleThemeKeys[$k])) {
                continue;
              }
              $val = is_array($v) ? json_encode($v, JSON_UNESCAPED_UNICODE) : $v;
              echo '<input type="hidden" data-theme-hidden="1" name="' . htmlspecialchars((string)$k, ENT_QUOTES) . '" value="' . htmlspecialchars((string)$val, ENT_QUOTES) . '">';
            }
ZONELY_MVC_CODE,
    ],
    'prepare_csrf_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
            $csrf = new CSRF('csrf-sessions', 'csrf-token');

            echo $csrf->input('updateThemeSettings');
ZONELY_MVC_CODE,
    ],
    'additional_value_themes_array' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (($themesArray["defaultTheme"] ?? 1) == 1) ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'extended_additional_value_themes_array' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (($themesArray["defaultTheme"] ?? 1) == 2) ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'extended_extended_additional_value_themes_array' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($themesArray["colorPalette"] ?? 1, ENT_QUOTES);
ZONELY_MVC_CODE,
    ],
    'prepare_primary_light' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$primaryLight = $themesArray['--bs-primary'] ?? '#ff00ea';
                  $primaryDark = $themesArray['--bs-dark-primary'] ?? '#00dbde';
ZONELY_MVC_CODE,
    ],
    'value_primary_light' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($primaryLight, ENT_QUOTES);
ZONELY_MVC_CODE,
    ],
    'loop_foreach_main_swatches_as_sw' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
foreach ($mainSwatches as $sw):
ZONELY_MVC_CODE,
    ],
    'value_sw' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($sw, ENT_QUOTES);
ZONELY_MVC_CODE,
    ],
    'value_sw_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($sw, ENT_QUOTES);
ZONELY_MVC_CODE,
    ],
    'end_loop_admin_main_themes' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'value_primary_light_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($primaryLight, ENT_QUOTES);
ZONELY_MVC_CODE,
    ],
    'value_primary_dark' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($primaryDark, ENT_QUOTES);
ZONELY_MVC_CODE,
    ],
    'loop_foreach_main_swatches_as_sw_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
foreach ($mainSwatches as $sw):
ZONELY_MVC_CODE,
    ],
    'value_sw_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($sw, ENT_QUOTES);
ZONELY_MVC_CODE,
    ],
    'value_sw_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($sw, ENT_QUOTES);
ZONELY_MVC_CODE,
    ],
    'end_loop_admin_main_themes_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'value_primary_dark_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($primaryDark, ENT_QUOTES);
ZONELY_MVC_CODE,
    ],
    'loop_foreach_palette_light_as_key_label' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
foreach ($paletteLight as $key => $label):
ZONELY_MVC_CODE,
    ],
    'value_label' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $label;
ZONELY_MVC_CODE,
    ],
    'value_key' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $key;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_additional_value_themes_array' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($themesArray[$key] ?? '', ENT_QUOTES);
ZONELY_MVC_CODE,
    ],
    'value_key_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $key;
ZONELY_MVC_CODE,
    ],
    'end_loop_admin_main_themes_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'loop_foreach_palette_dark_as_key_label' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
foreach ($paletteDark as $key => $label):
ZONELY_MVC_CODE,
    ],
    'value_label_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $label;
ZONELY_MVC_CODE,
    ],
    'value_key_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $key;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_additional_value_themes_array' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($themesArray[$key] ?? '', ENT_QUOTES);
ZONELY_MVC_CODE,
    ],
    'value_key_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $key;
ZONELY_MVC_CODE,
    ],
    'end_loop_admin_main_themes_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'loop_foreach_important_light_as_key_label' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
foreach ($importantLight as $key => $label):
ZONELY_MVC_CODE,
    ],
    'value_label_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $label;
ZONELY_MVC_CODE,
    ],
    'value_key_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $key;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_additional_value_themes_array' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($themesArray[$key] ?? '', ENT_QUOTES);
ZONELY_MVC_CODE,
    ],
    'value_key_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $key;
ZONELY_MVC_CODE,
    ],
    'end_loop_admin_main_themes_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'loop_foreach_important_dark_as_key_label' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
foreach ($importantDark as $key => $label):
ZONELY_MVC_CODE,
    ],
    'value_label_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $label;
ZONELY_MVC_CODE,
    ],
    'value_key_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $key;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_additional_value_themes_array' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($themesArray[$key] ?? '', ENT_QUOTES);
ZONELY_MVC_CODE,
    ],
    'value_key_final' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $key;
ZONELY_MVC_CODE,
    ],
    'end_loop_admin_main_themes_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_additional_value_themes_array' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($themesArray['container_width'] ?? '', ENT_QUOTES);
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_additional_value_themes_array' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (($themesArray["collapse"] ?? 0) == 1) ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_themes_array' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (($themesArray["collapse"] ?? 0) == 1) ? '' : 'style="display:none;"';
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_themes_array' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (($themesArray["align_left"] ?? 0) == 1) ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_themes_array' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (($themesArray["align_right"] ?? 0) == 1) ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_themes_array' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (($themesArray["center"] ?? 0) == 1) ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_additional_value_get_settings' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getSettings["headerBg"];
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_additional_value_get_settings' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getSettings["headerBgType"];
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_additional_value_get_settings' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getSettings["lightthemesBg"];
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_additional_value_get_settings' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getSettings["lightthemesBgType"];
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_additional_value_get_settings' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getSettings["themesBg"];
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_settings' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getSettings["themesBgType"];
ZONELY_MVC_CODE,
    ],
    'value_font_base' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($fontBase === "Poppins, sans-serif") ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_font_base_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($fontBase === "Manrope, sans-serif") ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_font_base_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($fontBase === "Sora, sans-serif") ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_font_base_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($fontBase === "Space Grotesk, sans-serif") ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_font_heading' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($fontHeading === "Playfair Display, serif") ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_font_heading_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($fontHeading === "DM Serif Display, serif") ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_font_heading_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($fontHeading === "Cormorant Garamond, serif") ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_font_heading_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($fontHeading === "Spectral, serif") ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_font_size_base' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($fontSizeBase, ENT_QUOTES);
ZONELY_MVC_CODE,
    ],
    'value_font_size_h1' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($fontSizeH1, ENT_QUOTES);
ZONELY_MVC_CODE,
    ],
    'value_font_size_h2' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($fontSizeH2, ENT_QUOTES);
ZONELY_MVC_CODE,
    ],
    'value_font_size_h3' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($fontSizeH3, ENT_QUOTES);
ZONELY_MVC_CODE,
    ],
    'value_font_size_p' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($fontSizeP, ENT_QUOTES);
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_settings' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars(($getSettings["facebook"] ?? "") !== '0' ? ($getSettings["facebook"] ?? "") : "", ENT_QUOTES);
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_settings' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars(($getSettings["twitter"] ?? "") !== '0' ? ($getSettings["twitter"] ?? "") : "", ENT_QUOTES);
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_settings' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars(($getSettings["instagram"] ?? "") !== '0' ? ($getSettings["instagram"] ?? "") : "", ENT_QUOTES);
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_settings' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars(($getSettings["youtube"] ?? "") !== '0' ? ($getSettings["youtube"] ?? "") : "", ENT_QUOTES);
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_settings' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars(($getSettings["discord"] ?? "") !== '0' ? ($getSettings["discord"] ?? "") : "", ENT_QUOTES);
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_settings' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getSettings["css"];
ZONELY_MVC_CODE,
    ],
    'value_preview_base' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($previewBase, ENT_QUOTES);
ZONELY_MVC_CODE,
    ],
    'value_preview_base_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($previewBase, ENT_QUOTES);
ZONELY_MVC_CODE,
    ],
    'value_font_base_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($fontBase, ENT_QUOTES);
ZONELY_MVC_CODE,
    ],
    'value_font_heading_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($fontHeading, ENT_QUOTES);
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_settings' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars(mvc_asset_file_component($getSettings['logo'] ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_settings' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars(mvc_asset_extension_component($getSettings['logoType'] ?? 'png', 'png'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_admin_main_themes_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo time();
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_settings' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars(mvc_asset_file_component($getSettings['logo'] ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_settings' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars(mvc_asset_extension_component($getSettings['logoType'] ?? 'png', 'png'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_admin_main_themes_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo time();
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_settings' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars(mvc_asset_file_component($getSettings['logo'] ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_settings' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars(mvc_asset_extension_component($getSettings['logoType'] ?? 'png', 'png'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_admin_main_themes_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo time();
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_themes_array' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (($themesArray["themeLogo"] ?? 0) == 1) ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'prepare_menus' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$menus = $db->query("SELECT * FROM menus ORDER BY id DESC");
            foreach ($menus as $menu):
ZONELY_MVC_CODE,
    ],
    'run_admin_main_themes_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo  $menu['id']
ZONELY_MVC_CODE,
    ],
    'run_admin_main_themes_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo  $menu['title']
ZONELY_MVC_CODE,
    ],
    'end_loop_admin_main_themes_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'prepare_csrf_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
        $csrf = new CSRF('csrf-sessions', 'csrf-token');
        echo $csrf->input('insertMenus');
ZONELY_MVC_CODE,
    ],
    'prepare_menus_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$menus = $db->query("SELECT * FROM menus ORDER BY id DESC");
            foreach ($menus as $menu):
ZONELY_MVC_CODE,
    ],
    'run_admin_main_themes_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo  $menu['id']
ZONELY_MVC_CODE,
    ],
    'run_admin_main_themes_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo  $menu['title']
ZONELY_MVC_CODE,
    ],
    'end_loop_admin_main_themes_final' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'prepare_csrf_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
        $csrf = new CSRF('csrf-sessions', 'csrf-token');
        echo $csrf->input('insertMenus');
ZONELY_MVC_CODE,
    ],
];
