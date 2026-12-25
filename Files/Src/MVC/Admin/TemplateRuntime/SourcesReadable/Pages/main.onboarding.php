<?php

return [
    'prepare_setup_status_request' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
















if (!defined("__ROOT__")) {
  define("__ROOT__", $_SERVER["DOCUMENT_ROOT"] ?? dirname(__DIR__, 2));
}

if (!defined("ZONELY_SETUP_DEFAULT_LOGO")) {
  define("ZONELY_SETUP_DEFAULT_LOGO", "ae7d7b49bde260b78c702065631aee19");
}

if (!defined("ZONELY_SETUP_DEBUG")) {
  // TODO: Canlıya alırken false yap.
  define("ZONELY_SETUP_DEBUG", true);
}

$setupStatusRequest = isset($_GET["setup_onboarding_status"]);


if (!function_exists("zonelySetupBoolFromScalar")) {
  function zonelySetupBoolFromScalar($value)
  {
    if (is_bool($value)) return $value;
    if (is_numeric($value)) return ((int)$value) > 0;

    $normalized = strtolower(trim((string)$value));
    if ($normalized === "") return false;

    return in_array($normalized, ["1", "true", "yes", "on", "aktif", "active"], true);
  }
}

if (!function_exists("zonelySetupCount")) {
  function zonelySetupCount($db, $sql, array $params = [])
  {
    if (!($db instanceof PDO)) return 0;

    try {
      $stmt = $db->prepare($sql);
      $stmt->execute($params);
      return (int)$stmt->fetchColumn();
    } catch (Throwable $e) {
      return 0;
    }
  }
}

if (!function_exists("zonelySetupSettings")) {
  function zonelySetupSettings($db, $getSettings = null)
  {
    if (is_array($getSettings) && !empty($getSettings)) return $getSettings;
    if (!($db instanceof PDO)) return [];

    try {
      $stmt = $db->query("SELECT * FROM settings ORDER BY id DESC LIMIT 1");
      $settings = $stmt ? $stmt->fetch(PDO::FETCH_ASSOC) : [];
      return is_array($settings) ? $settings : [];
    } catch (Throwable $e) {
      return [];
    }
  }
}

if (!function_exists("zonelySetupJsonArray")) {
  function zonelySetupJsonArray($value)
  {
    if (is_array($value)) return $value;
    if (trim((string)$value) === "") return [];

    $decoded = json_decode((string)$value, true);
    return is_array($decoded) ? $decoded : [];
  }
}

if (!function_exists("zonelySetupBuildStatus")) {
  function zonelySetupBuildStatus($db, $getSettings = null)
  {
    $settings = zonelySetupSettings($db, $getSettings);
    $addons = zonelySetupJsonArray($settings["addons"] ?? "");

    $logoValue = trim((string)($settings["logo"] ?? ""));
    $logoNormalized = strtolower($logoValue);
    $defaultLogoNormalized = strtolower((string)ZONELY_SETUP_DEFAULT_LOGO);
    $logoIsDefault = $logoNormalized === $defaultLogoNormalized || strpos($logoNormalized, $defaultLogoNormalized) !== false;

    // LogoType'a bakmıyoruz. Logo boş değilse ve default logo değilse yapılmış sayıyoruz.
    $hasLogo = $logoValue !== "" && !$logoIsDefault;

    // Şimdilik öylesine ilerlesin diye tema ve tema rengini tamamlandı sayıyoruz.
    $hasTheme = true;
    $hasThemeColor = true;

    $hasPayment = zonelySetupCount($db, "SELECT COUNT(*) FROM paymentsettings WHERE status = ?", [1]) > 0;

    // Sunucu yapılandırma sadece oyun içi pazarlama/ingame aktifse görünür.
    $ingameEnabled = zonelySetupBoolFromScalar($addons["ingame"] ?? false);
    $hasServer = false;
    if ($ingameEnabled) {
      $hasServer = zonelySetupCount($db, "SELECT COUNT(*) FROM plugin_servers") > 0;
    }

    $steps = [
      "logo" => $hasLogo,
      "theme" => $hasTheme,
      "theme_color" => $hasThemeColor,
      "payment" => $hasPayment,
    ];

    if ($ingameEnabled) {
      $steps["server"] = $hasServer;
    }

    $steps["product_category"] = zonelySetupCount($db, "SELECT COUNT(*) FROM productcategories") > 0;
    $steps["product"] = zonelySetupCount($db, "SELECT COUNT(*) FROM products") > 0;
    $steps["support_category"] = zonelySetupCount($db, "SELECT COUNT(*) FROM supportcategories") > 0;
    $steps["broadcast"] = zonelySetupCount($db, "SELECT COUNT(*) FROM broadcasts") > 0;

    $result = [
      "success" => true,
      "steps" => $steps,
      "enabled_steps" => array_keys($steps),
      "server_visible" => $ingameEnabled,
    ];

    if (ZONELY_SETUP_DEBUG) {
      $result["debug"] = [
        "enabled" => true,
        "logo_present" => $logoValue !== "",
        "logo_is_default" => $logoIsDefault,
        "ingame_enabled" => $ingameEnabled,
        "theme_forced_complete" => true,
        "theme_color_forced_complete" => true,
      ];
    }

    return $result;
  }
}

if ($setupStatusRequest) {
  if (!headers_sent()) {
    header("Content-Type: application/json; charset=utf-8");
  }

  echo json_encode(
    zonelySetupBuildStatus($db ?? null, $getSettings ?? null),
    JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
  );
  exit;
}

$setupInitialStatus = zonelySetupBuildStatus($db ?? null, $getSettings ?? null);
$setupStatusUrl = $setupStatusUrl ?? "/admin?zonely_setup_status=1";
ZONELY_MVC_CODE,
    ],
    'value_setup_status_url' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($setupStatusUrl, ENT_QUOTES, "UTF-8");
ZONELY_MVC_CODE,
    ],
    'if_zonely_setup_debug' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (ZONELY_SETUP_DEBUG):
ZONELY_MVC_CODE,
    ],
    'end_if_admin_main_onboarding' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
];
