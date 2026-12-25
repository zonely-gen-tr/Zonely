<?php
require_once __DIR__.'/../../I18n/Runtime.php';

if (!headers_sent()) {
    header('Speculation-Rules: "/Files/Src/MVC/Http/Endpoints/speculation-rules.php"');
}
            
?>


            <?php
            $zonelyTiming_public_prepare = class_exists('ZonelyRequestTiming', false) ? ZonelyRequestTiming::begin('public_prepare') : 0;
try {
$zonelyTiming_public_settings = class_exists('ZonelyRequestTiming', false) ? ZonelyRequestTiming::begin('public_settings') : 0;
try {
$settings = $db->query("SELECT * FROM settings ORDER BY id DESC LIMIT 1");
            $getSettings = $settings->fetch();
if (zonely_mvc_is_sandbox_demo_host() && is_array($getSettings)) {
    require_once __DIR__.'/SandboxContext.php';
    $getSettings = \ZonelySandboxContext::settings($getSettings);
}
} finally {
    if ($zonelyTiming_public_settings) ZonelyRequestTiming::end('public_settings', $zonelyTiming_public_settings);
}
            if (!is_array($getSettings)) { $getSettings = []; }
            if (function_exists('mvc_normalize_settings_asset_fields')) { $getSettings = mvc_normalize_settings_asset_fields($getSettings); }
            if (!is_array($getAccount ?? null)) { $getAccount = []; }
            $settingsAddons = json_decode((string)($getSettings['addons'] ?? '{}'), true);
            if (!is_array($settingsAddons)) { $settingsAddons = []; }
            if (isset($addons) && is_string($addons)) {
                $decodedAddons = json_decode($addons, true);
                $addons = is_array($decodedAddons) ? $decodedAddons : [];
            } elseif (!isset($addons) || !is_array($addons)) {
                $addons = [];
            }
            $addons = array_replace($settingsAddons, $addons);
            $addons += [
                'advertising' => 0, 'launcher' => 0, 'cookies' => 0, 'pwa' => 0,
                'mail' => 0, 'mailupdate' => 0, 'ingame' => 0, 'game' => ''
            ];
            if (!isset($themesArray) || !is_array($themesArray)) {
                $themesArray = json_decode((string)($getSettings['themes'] ?? '{}'), true);
            }
            if (!is_array($themesArray)) { $themesArray = []; }
            $themesArray += ['themeLogo' => 0, 'defaultTheme' => 1, 'breadcrumbs' => 0];
            $GLOBALS['getSettings'] = $getSettings;
            $GLOBALS['getAccount'] = $getAccount;
            $GLOBALS['addons'] = $addons;
            $GLOBALS['themesArray'] = $themesArray;
            $zonelyTiming_public_widgets = class_exists('ZonelyRequestTiming', false) ? ZonelyRequestTiming::begin('public_widgets') : 0;
try {
if (!isset($GLOBALS['__WIDGETS_BY_TYPE__'])) {
  $widgetsByType = [];
  $customWidgets = [
    'short' => [],
    'wide' => [],
  ];

  try {
    $widgetRows = $db->query("SELECT widget_type, area, is_passive, custom_html FROM widgets ORDER BY CASE WHEN row_order IS NULL THEN 1 ELSE 0 END, row_order ASC, id DESC");
    if ($widgetRows) {
      foreach ($widgetRows as $row) {
        if ((int)($row['is_passive'] ?? 0) === 1) {
          continue;
        }
        $type = $row['widget_type'] ?? '';
        if ($type === '') {
          continue;
        }
        if (!isset($widgetsByType[$type])) {
          $widgetsByType[$type] = true;
        }
        if ($type === 'custom') {
          $area = ($row['area'] ?? 'short') === 'wide' ? 'wide' : 'short';
          $customWidgets[$area][] = $row;
        }
      }
      $GLOBALS['__ZONELY_HOME_WIDGET_SNAPSHOT__'] = [
        'db' => $db, 'types' => $widgetsByType,
      ];
    }
  } catch (Exception $e) {
  }

  $GLOBALS['__WIDGETS_BY_TYPE__'] = $widgetsByType;
  $GLOBALS['__CUSTOM_WIDGETS__'] = $customWidgets;
}


} finally {
    if ($zonelyTiming_public_widgets) ZonelyRequestTiming::end('public_widgets', $zonelyTiming_public_widgets);
}if (!function_exists('isWidgetActive')) {
  function isWidgetActive($type)
  {
    $widgetsByType = $GLOBALS['__WIDGETS_BY_TYPE__'] ?? [];
    return !empty($widgetsByType[$type]);
  }
}

if (!function_exists('getCustomWidgets')) {
  function getCustomWidgets($area)
  {
    $customWidgets = $GLOBALS['__CUSTOM_WIDGETS__'] ?? ['short' => [], 'wide' => []];
    return $customWidgets[$area] ?? [];
  }
}

            $currentPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
            if ($getSettings["installStatus"] != 1 && $currentPath !== "/zonely/setup") {
                load("/zonely/setup");
                exit;
            }

if (is_string($addons)) {
    $decoded = json_decode($addons, true);
    $addons  = (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) ? $decoded : [];
} elseif (!is_array($addons)) {
    $addons = [];
}

$ingame  = (int)($addons['ingame'] ?? 0);
$rawGame = (string)($addons['game'] ?? '');
$gameKey = strtolower(trim($rawGame));
if ($gameKey === '') {
    $gameKey = 'minecraft';
}

$currentPath       = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$verifyCollectPath = '/verify/mail';
$verifyStatusBase  = '/mail/verify';
$isOnCollect       = ($currentPath === $verifyCollectPath);
$isOnStatus        = (strpos($currentPath, $verifyStatusBase) === 0);

if (!empty($getSettings['installStatus']) && (int)$getSettings['installStatus'] === 1
    && !empty($_SESSION['login']) && !empty($getAccount['id'])) {

    if ((int)($addons['mailupdate'] ?? 0) === 1) {
        if (!$isOnCollect) {
    if (empty($getAccount['email'])) {
            load($verifyCollectPath);
    }
        }
    }

    if (empty($getAccount['email'])) {

        $shouldForceCollect =
            ($gameKey === 'minecraft')
            || ($gameKey !== 'minecraft' && $ingame === 1);

        if ($shouldForceCollect && !$isOnCollect) {
            load($verifyCollectPath);
        }

    } else {
        if ((int)($addons['mail'] ?? 0) === 1) {

            if (!$isOnStatus) {
                $stmt = $db->prepare("SELECT token, verified FROM user_verifications WHERE userid = ? LIMIT 1");
                $stmt->execute([$getAccount['id']]);
                $row = $stmt->fetch(PDO::FETCH_ASSOC);

                if (!$row || (int)$row['verified'] !== 1) {
                    if (!$row) {
                        $token = bin2hex(random_bytes(16));
                        $db->prepare("
                            INSERT INTO user_verifications (userid, token, created_at, verified)
                            VALUES (?, ?, NOW(), 0)
                        ")->execute([$getAccount['id'], $token]);

                    try {
                        \ZonelyPrivacy::sendVerification($db, $getAccount, $getSettings, $token);
                    } catch (\Throwable $e) {
                        error_log('[Zonely] Doğrulama postası gönderilemedi.');
                    }
                    }

                    load($verifyStatusBase);
                }
            } else {
                $chk = $db->prepare("SELECT verified FROM user_verifications WHERE userid = ? LIMIT 1");
                $chk->execute([$getAccount['id']]);
                $v = $chk->fetch(PDO::FETCH_ASSOC);
            }
        }
    }
}




            $zonelyTiming_public_menus = class_exists('ZonelyRequestTiming', false) ? ZonelyRequestTiming::begin('public_menus') : 0;
try {
$menus = $db->query("SELECT * FROM menus ORDER BY 
CASE WHEN row_order IS NULL THEN 1 ELSE 0 END, 
row_order ASC, id DESC")->fetchAll(PDO::FETCH_ASSOC);
            $footermenus = $db->query("SELECT * FROM footermenus ORDER BY 
CASE WHEN row_order IS NULL THEN 1 ELSE 0 END, 
row_order ASC, id DESC")->fetchAll(PDO::FETCH_ASSOC);
            $zonelyFooterMenuRows = $footermenus;

            
} finally {
    if ($zonelyTiming_public_menus) ZonelyRequestTiming::end('public_menus', $zonelyTiming_public_menus);
}$user_agent = $_SERVER['HTTP_USER_AGENT'];
            $bots = ['Lighthouse', 'Chrome-Lighthouse', 'Google Page Speed'];
            $is_bot = false;

            foreach ($bots as $bot) {
                if (stripos($user_agent, $bot) !== false) {
                    $is_bot = true;
                    break;
                }
            }



            $zonelyTiming_public_auth = class_exists('ZonelyRequestTiming', false) ? ZonelyRequestTiming::begin('public_auth') : 0;
try {
if (isset($_COOKIE["rememberMe"]) || isset($_SESSION["login"])) {
                $loginToken = ((isset($_COOKIE["rememberMe"])) ? $_COOKIE["rememberMe"] : ((isset($_SESSION["login"])) ? $_SESSION["login"] : null));
                $userslistearch = $db->prepare("SELECT A.*, ASe.loginToken FROM userslist A INNER JOIN userssesions ASe ON A.id = ASe.userid WHERE ASe.loginToken = ? AND ASe.created_ip = ? AND ASe.expiry_at > ?");
                $userslistearch->execute(array($loginToken, getIP(), date("Y-m-d H:i:s")));
                $getAccount = $userslistearch->fetch();
                if (!is_array($getAccount)) { $getAccount = []; }
                $GLOBALS['getAccount'] = $getAccount;
            }

            
} finally {
    if ($zonelyTiming_public_auth) ZonelyRequestTiming::end('public_auth', $zonelyTiming_public_auth);
}$zonelyTiming_public_pages = class_exists('ZonelyRequestTiming', false) ? ZonelyRequestTiming::begin('public_pages') : 0;
try {
$queryies = $db->query("SELECT * FROM pages WHERE 1");
            $getPagesListener = $queryies->fetch();
} finally {
    if ($zonelyTiming_public_pages) ZonelyRequestTiming::end('public_pages', $zonelyTiming_public_pages);
}
$baseTheme = function_exists('mvc_theme_base_name') ? mvc_theme_base_name() : '';
$themeName = function_exists('mvc_active_theme_name') ? mvc_active_theme_name() : $baseTheme;
$themeName = preg_replace('/[^a-zA-Z0-9_-]/', '', trim((string)$themeName));
if ($themeName === '' || (function_exists('mvc_theme_available_for_domain') && !mvc_theme_available_for_domain($themeName))) {
    $themeName = $baseTheme;
}
$themeBaseDirectory = function_exists('mvc_core_themes_root') ? mvc_core_themes_root() : (__ROOT__ . '/Files/Src/Views/Themes');
$tenantDomain = function_exists('mvc_request_domain') ? mvc_request_domain() : preg_replace('/[^a-z0-9.\-]/', '', strtolower((string)($_SERVER['HTTP_HOST'] ?? 'localhost')));
if ($tenantDomain === '') $tenantDomain = 'localhost';
$GLOBALS['themeName'] = $themeName;
} finally {
    if ($zonelyTiming_public_prepare) ZonelyRequestTiming::end('public_prepare', $zonelyTiming_public_prepare);
}

            function loadContent($route)
            {
                global $getSettings, $themeName, $getAccount, $db, $getPagesListener, $themesArray, $enumBanned, $hwidBanned, $ipBanned, $reasonTimer;

                $route = strtolower(trim((string)$route));
                if ($route === '' || !preg_match('/^[a-z0-9._-]+$/', $route)) return false;
                if ($route === ZonelyBilling::ROUTE && isset($GLOBALS['zonelyBillingProfile'])) {
                    require __DIR__ . '/../../Views/Billing/profile.php';
                    return true;
                }
                if ($route === 'profiles.credits' && !empty($GLOBALS['zonelyGuestOrderPayment'])) {
                    if (!function_exists("p2_load_ZonelyGuestPayment")) { $__p2Unit = "@boot"; require __ROOT__."/Files/Controllers/ControllersAll.php"; } \p2_load_ZonelyGuestPayment();
                    $guestOrder = ZonelyGuestCheckout::activeOrder();
                    $guestMethods = $guestOrder ? ZonelyGuestPayment::methods($db) : [];
                    $guestBillingRequired = ZonelyBilling::enabled($getSettings);
                    $guestCsrf = ZonelyGuestCheckout::csrf();
                    require __DIR__ . '/../../Views/Billing/guest-order.php';
                    return true;
                }

                $roots = function_exists('mvc_theme_read_roots') ? array_reverse(mvc_theme_read_roots($themeName)) : array();
                $routeFile = (pathinfo($route, PATHINFO_EXTENSION) === 'php') ? $route : ($route . '.php');
                $directCandidates = array($routeFile);
                if (strpos($route, '.') === false) {
                    $directCandidates[] = 'entries.' . $route . '.php';
                    $directCandidates[] = 'profiles.' . $route . '.php';
                    $directCandidates[] = 'main.' . $route . '.php';
                }
                $directCandidates = array_values(array_unique(array_filter($directCandidates, function ($candidate) {
                    return is_string($candidate) && preg_match('/^[a-z0-9._-]+\.php$/', $candidate) === 1;
                })));

                foreach ($roots as $root) {
                    foreach (array('Entries', 'Profiles', 'Main') as $section) {
                        $dir = rtrim((string)$root, '/\\') . '/Pages/' . $section . '/';
                        if (!is_dir($dir)) continue;
                        foreach ($directCandidates as $candidate) {
                            if ($candidate === 'index.php') continue;
                            $path = $dir . $candidate;
                            if (!is_file($path)) continue;
                            $__mvcContent = mvc_theme_compiled_path($path);
                            require $__mvcContent;
                            return true;
                        }
                    }
                }

                foreach ($roots as $root) {
                    foreach (array('Entries', 'Profiles', 'Main') as $section) {
                        $dir = rtrim((string)$root, '/\\') . '/Pages/' . $section . '/';
                        if (!is_dir($dir)) continue;
                        $files = @scandir($dir);
                        if (!is_array($files)) continue;
                        foreach ($files as $file) {
                            if (pathinfo($file, PATHINFO_EXTENSION) !== 'php' || $file === 'index.php') continue;
                            if (strpos(strtolower($file), $route) === false) continue;
                            $__mvcContent = mvc_theme_compiled_path($dir . $file);
                            require $__mvcContent;
                            return true;
                        }
                    }
                }
                return false;
            }

            $route = isset($_GET['route']) ? $_GET['route'] : 'home';
            require_once __DIR__ . '/../../Support/PublicPageShell.php';
            $zonelyHasSiteShell = mvc_public_has_site_shell((string)$route);
            $zonelyShell = $zonelyHasSiteShell ? 'site' : 'standalone';
        $addons = json_decode($getSettings['addons'] ?? '{}', true);
        $tebexEnabled = isset($addons['tebexStoreStatus']) && (int)$addons['tebexStoreStatus'] === 1;
$shopierEnabled = isset($addons['shopierStatus']) && (int)$addons['shopierStatus'] === 1;

if ($route == 'profiles.credits' && empty($GLOBALS['zonelyGuestOrderPayment'])) {
    if ($tebexEnabled) {
        go("/credit/go"); 
    } elseif ($shopierEnabled) {
        go("/credit/go"); 
    }
}
if (!function_exists('zonelyPageStylesheet')) {
    function zonelyPageStylesheet(string $relativePath): void
    {
        static $emitted = array();
        $relativePath = str_replace('\\', '/', trim($relativePath, '/'));
        if ($relativePath === '' || strpos($relativePath, '..') !== false || isset($emitted[$relativePath])) return;

        $themeNameValue = isset($GLOBALS['themeName']) ? preg_replace('/[^A-Za-z0-9_-]/', '', (string)$GLOBALS['themeName']) : '';
        if ($themeNameValue === '' && function_exists('mvc_active_theme_name')) $themeNameValue = mvc_active_theme_name();
        $roots = function_exists('mvc_theme_read_roots') ? array_reverse(mvc_theme_read_roots($themeNameValue)) : array();
        $localPath = '';
        foreach ($roots as $root) {
            $candidate = rtrim((string)$root, '/\\') . '/Pages/Styles/' . $relativePath;
            if (is_file($candidate)) { $localPath = $candidate; break; }
        }
        if ($localPath === '') return;

        $documentRoot = rtrim(str_replace('\\', '/', (string)($_SERVER['DOCUMENT_ROOT'] ?? '')), '/');
        $normalizedLocal = str_replace('\\', '/', $localPath);
        if ($documentRoot === '' || strpos($normalizedLocal, $documentRoot . '/') !== 0) return;
        $webPath = substr($normalizedLocal, strlen($documentRoot));
        $version = @filemtime($localPath) ?: 1;
        $emitted[$relativePath] = true;
        echo '<link rel="stylesheet" data-zonely-page-style href="' . htmlspecialchars($webPath . '?v=' . rawurlencode((string)$version), ENT_QUOTES, 'UTF-8') . '">' . PHP_EOL;
    }
}

            $zonelyMaintenanceAccountId = (is_array($getAccount) && isset($getAccount['id']))
                ? (int)$getAccount['id']
                : 0;
            $zonelyMaintenanceRoute = strtolower(trim((string)$route));
            $zonelyMaintenanceAllowedRoutes = [
                'main.maintenance',
                'main.page.error',
                'entries.login',
                
                'main.demo-selector'
            ];
            if (
                $getSettings["maintenance"] == 1
                && (
                    !isset($_SESSION["login"])
                    || $zonelyMaintenanceAccountId <= 0
                    || getMergedPermissionsCheck($zonelyMaintenanceAccountId, "support") == false
                )
                && !in_array($zonelyMaintenanceRoute, $zonelyMaintenanceAllowedRoutes, true)
            ) {
                load('/maintenance');
                return;
            }
            
if ($route == 'main.setup') {
     
    $zonelyTiming_view_content = class_exists('ZonelyRequestTiming', false) ? ZonelyRequestTiming::begin('view_content') : 0;
try {
$contentLoaded = loadContent($route);
} finally {
    if ($zonelyTiming_view_content) ZonelyRequestTiming::end('view_content', $zonelyTiming_view_content);
}
    exit();
     }






$zonelyRequestPath = (string)(parse_url((string)($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH) ?: '/');
$zonelyIsHomeRequest = rtrim($zonelyRequestPath, '/') === '';
$zonelyHomePriorityImage = '';
if ($zonelyIsHomeRequest && isset($db)) {
    try {
        $zonelyHomeSliders = $db->query("SELECT * FROM sliders ORDER BY row_order IS NULL, row_order ASC, id DESC")->fetchAll(PDO::FETCH_ASSOC);
        $GLOBALS['__ZONELY_HOME_SLIDERS__'] = $zonelyHomeSliders;
        $GLOBALS['__ZONELY_HOME_SLIDERS_DB__'] = $db;
        if (!empty($zonelyHomeSliders)) {
            $zonelySliderImage = preg_replace('/[^a-zA-Z0-9_-]/', '', (string)($zonelyHomeSliders[0]['image'] ?? ''));
            $zonelySliderType = preg_replace('/[^a-zA-Z0-9]/', '', (string)($zonelyHomeSliders[0]['image_type'] ?? ''));
            if ($zonelySliderImage !== '' && $zonelySliderType !== '') {
                $zonelyHomePriorityImage = '/Files/Assets/img/home/sliders/' . $zonelySliderImage . '.' . $zonelySliderType;
            }
        }
    } catch (Throwable $e) {
        $GLOBALS['__ZONELY_HOME_SLIDERS__'] = [];
        unset($GLOBALS['__ZONELY_HOME_SLIDERS_DB__']);
    }
}
$GLOBALS['zonelyIsHomeRequest'] = $zonelyIsHomeRequest;
$GLOBALS['zonelyHomePriorityImage'] = $zonelyHomePriorityImage;

          $zonelyTiming_view_head = class_exists('ZonelyRequestTiming', false) ? ZonelyRequestTiming::begin('view_head') : 0;
try {
require mvc_theme_bridge_file('Navigations/head.php');
} finally {
    if ($zonelyTiming_view_head) ZonelyRequestTiming::end('view_head', $zonelyTiming_view_head);
}
            
$isProfiles = (strpos($route, 'profiles.') === 0);
$isLoggedIn = !empty($getAccount['id']);

if ($isProfiles || $isLoggedIn) {
  echo '
  <script src="https://code.iconify.design/2/2.1.0/iconify.min.js"></script>
';

}


            echo '<script>
function initZonelyFilter() {
  const form = document.getElementById("filtersForm");
  const button = document.getElementById("filtersButton");
  if (!form || !button || button.dataset.zonelyFilterReady === "1") return;
  const $button = $(button);
  button.dataset.zonelyFilterReady = "1";
  const originalButtonText = $button.html();
  let isProcessing       = false;

  $button.on("click", function(e) {
    e.preventDefault();
    if (isProcessing) {
      toastr.warning("Lütfen tekrar kullanmak için biraz bekleyin.");
      return;
    }
    isProcessing = true;

    const spinner = \'<div class="d-flex align-items-center gap-2">\' +
      \'<span class="spinner-border text-info fs-2" style="width:1.5rem;height:1.5rem;"></span>'.htmlspecialchars(\mvc_i18n_label('ui_651300c0c9a1d5c4'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8').'</div>\';
    $button.html(spinner);

    NProgress.start();
    const formData = new FormData(form);
    const csrf     = $("input[name=\'csrf_token\']").val();
    formData.append("csrf_token", csrf);

    $.ajax({
      url: "' . getControllers("Filters", "FiltersAddController") . _('",
      type: "POST",
      data: formData,
      processData: false,
      contentType: false,
      success: function(response) {
        const data = JSON.parse(response);
        setTimeout(function() {
          $button.html(originalButtonText);
          isProcessing = false;
        }, 500);
        NProgress.done();
        if (data.status === "success") {
          toastr.success(data.message);
          loadPage("/shop/filters");
        } else {
          toastr.error(data.message);
        }
      },
      error: function(xhr, status, error) {
        setTimeout(function() {
          $button.html(originalButtonText);
          isProcessing = false;
        }, 500);
        NProgress.done();
        toastr.error("Bir hata oluştu: " + error);
      }
    });
  });
}

</script>');
           

            echo '<style>
@media (min-width: 992px) {
  .header-fixed[data-zonely-sticky-header="on"] .wrapper {
    padding-top: 0px !important;
  }

  .header-fixed[data-zonely-sticky-header="on"] #zonely_content {
    padding-top: 70px !important;
  }

  .header-fixed[data-zonely-sticky-header="on"] .wrapper #zonely_content {
    padding-top: 0 !important;
  }
}
</style>';

            $themeClass = '';
            if (isset($_COOKIE['theme'])) {
                if ($_COOKIE['theme'] === 'dark') {
                    $themeClass = _('dark-theme');
                }
            } else {
                if (!empty($themesArray["defaultTheme"]) && $themesArray["defaultTheme"] == 2) {
                    $themeClass = 'dark-theme';
                }
                if ($route == _('main.setup')) {
                    $themeClass = 'dark-theme';
                }
            }
            if (strcasecmp((string)$themeName, (string)$baseTheme) !== 0) {
                
            echo '<body id="zonely_body" data-zonely-page-shell="' . $zonelyShell . '">';
            if ($route != "main.demo-selector") {

            $zonelyTiming_view_loader = class_exists('ZonelyRequestTiming', false) ? ZonelyRequestTiming::begin('view_loader') : 0;
try {
require mvc_theme_bridge_file('Navigations/header.loader.php');
} finally {
    if ($zonelyTiming_view_loader) ZonelyRequestTiming::end('view_loader', $zonelyTiming_view_loader);
}
            $voiceValue = $getSettings["voice"] ?? null;

$voiceEnabled = (
    $voiceValue === null ||
    $voiceValue === '' ||
    (int) $voiceValue === 1
);

if (!$voiceEnabled) {
    echo <<<'HTML'
<script>
(function () {
    'use strict';

    function muteMedia(media) {
        if (!media) {
            return;
        }

        try {
            media.muted = true;
            media.defaultMuted = true;
            media.volume = 0;

            if (typeof media.pause === 'function') {
                media.pause();
            }
        } catch (error) {
            // Medya nesnesi müdahaleye izin vermiyorsa görmezden gel.
        }
    }

    


    if (
        window.HTMLMediaElement &&
        HTMLMediaElement.prototype &&
        typeof HTMLMediaElement.prototype.play === 'function'
    ) {
        HTMLMediaElement.prototype.play = function () {
            muteMedia(this);
            return Promise.resolve();
        };
    }

    


    if (typeof window.Audio === 'function') {
        const OriginalAudio = window.Audio;

        const MutedAudio = function () {
            const audio = new OriginalAudio(...arguments);
            muteMedia(audio);
            return audio;
        };

        MutedAudio.prototype = OriginalAudio.prototype;

        try {
            Object.setPrototypeOf(MutedAudio, OriginalAudio);
        } catch (error) {
            // Eski tarayıcılarda gerekmez.
        }

        window.Audio = MutedAudio;
    }

    function mutePageMedia() {
        document.querySelectorAll('audio, video').forEach(muteMedia);
    }

    


    document.addEventListener('play', function (event) {
        if (
            event.target instanceof HTMLMediaElement
        ) {
            muteMedia(event.target);
        }
    }, true);

    document.addEventListener('volumechange', function (event) {
        if (
            event.target instanceof HTMLMediaElement &&
            (
                event.target.muted === false ||
                event.target.volume > 0
            )
        ) {
            muteMedia(event.target);
        }
    }, true);

    


    const mediaObserver = new MutationObserver(function (mutations) {
        mutations.forEach(function (mutation) {
            mutation.addedNodes.forEach(function (node) {
                if (!(node instanceof Element)) {
                    return;
                }

                if (node.matches('audio, video')) {
                    muteMedia(node);
                }

                node.querySelectorAll('audio, video').forEach(muteMedia);
            });
        });
    });

    function initializeMediaMute() {
        mutePageMedia();

        if (document.documentElement) {
            mediaObserver.observe(document.documentElement, {
                childList: true,
                subtree: true
            });
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener(
            'DOMContentLoaded',
            initializeMediaMute,
            { once: true }
        );
    } else {
        initializeMediaMute();
    }

    window.addEventListener('load', mutePageMedia);
})();
</script>
HTML;
}








$announcementEnabled = (
    isset($getSettings["announcement"]) &&
    (int) $getSettings["announcement"] === 1
);

$announcementMessage = trim(
    (string) (
        $getSettings["announcement_message"]
        ?? ''
    )
);

$announcementMessage = html_entity_decode($announcementMessage, ENT_QUOTES | ENT_HTML5, 'UTF-8');
$announcementMessage = preg_replace('~</?(?:p|div|br)\b[^>]*>~i', ' ', $announcementMessage);
$announcementMessage = trim(preg_replace('/\s+/u', ' ', strip_tags($announcementMessage)));

$announcementColor = trim(
    (string) (
        $getSettings["announcement_color"]
        ?? '#3b82f6'
    )
);




if (!preg_match('/^#[a-fA-F0-9]{6}$/', $announcementColor)) {
    $announcementColor = '#3b82f6';
}




$announcementHex = ltrim($announcementColor, '#');

$announcementRed = hexdec(substr($announcementHex, 0, 2));
$announcementGreen = hexdec(substr($announcementHex, 2, 2));
$announcementBlue = hexdec(substr($announcementHex, 4, 2));

$announcementBrightness = (
    ($announcementRed * 299) +
    ($announcementGreen * 587) +
    ($announcementBlue * 114)
) / 1000;

$announcementTextColor = (
    $announcementBrightness > 165
    ? '#111827'
    : '#ffffff'
);








if (
    $zonelyHasSiteShell &&
    $announcementEnabled &&
    $announcementMessage !== ''
):
?>
    <style>
        .zonely-announcement-bar {
            --zonely-announcement-color:
                <?= htmlspecialchars(
                    $announcementColor,
                    ENT_QUOTES,
                    'UTF-8'
                ); ?>;

            --zonely-announcement-text:
                <?= htmlspecialchars(
                    $announcementTextColor,
                    ENT_QUOTES,
                    'UTF-8'
                ); ?>;

            position: relative;
            width: 100%;
            min-height: 46px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            isolation: isolate;
            padding: 10px 20px;
            color: var(--zonely-announcement-text);
            background:
                linear-gradient(
                    110deg,
                    rgba(255, 255, 255, 0.13),
                    transparent 38%
                ),
                var(--zonely-announcement-color);
            box-shadow:
                0 8px 24px rgba(0, 0, 0, 0.12),
                inset 0 -1px 0 rgba(255, 255, 255, 0.14);
            z-index: 100;
        }

        .zonely-announcement-bar::before {
            content: "";
            position: absolute;
            top: 0;
            left: -160px;
            width: 120px;
            height: 100%;
            pointer-events: none;
            background: linear-gradient(
                90deg,
                transparent,
                rgba(255, 255, 255, 0.22),
                transparent
            );
            transform: skewX(-20deg);
            animation: zonelyAnnouncementShine 7s ease-in-out infinite;
            z-index: -1;
        }

        .zonely-announcement-bar::after {
            content: "";
            position: absolute;
            inset: 0;
            pointer-events: none;
            background:
                radial-gradient(
                    circle at 15% 50%,
                    rgba(255, 255, 255, 0.12),
                    transparent 26%
                ),
                radial-gradient(
                    circle at 85% 50%,
                    rgba(0, 0, 0, 0.08),
                    transparent 30%
                );
            z-index: -1;
        }

        .zonely-announcement-content {
            position: relative;
            width: 100%;
            max-width: 1400px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            text-align: center;
        }

        .zonely-announcement-icon {
            width: 27px;
            height: 27px;
            flex: 0 0 27px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            color: inherit;
            background: rgba(255, 255, 255, 0.16);
            box-shadow:
                inset 0 0 0 1px rgba(255, 255, 255, 0.16),
                0 3px 12px rgba(0, 0, 0, 0.08);
            animation: zonelyAnnouncementPulse 2.5s ease-in-out infinite;
        }

        .zonely-announcement-icon svg {
            width: 15px;
            height: 15px;
            display: block;
            fill: currentColor;
        }

        .zonely-announcement-message {
            color: inherit;
            font-size: 13px;
            font-weight: 600;
            line-height: 1.5;
            letter-spacing: 0.01em;
            word-break: break-word;
        }

        @keyframes zonelyAnnouncementShine {
            0%,
            68% {
                left: -160px;
            }

            100% {
                left: calc(100% + 160px);
            }
        }

        @keyframes zonelyAnnouncementPulse {
            0%,
            100% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.08);
            }
        }

        @media (max-width: 767px) {
            .zonely-announcement-bar {
                min-height: 42px;
                padding: 9px 12px;
            }

            .zonely-announcement-content {
                gap: 8px;
            }

            .zonely-announcement-icon {
                width: 24px;
                height: 24px;
                flex-basis: 24px;
            }

            .zonely-announcement-icon svg {
                width: 13px;
                height: 13px;
            }

            .zonely-announcement-message {
                font-size: 12px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .zonely-announcement-bar::before,
            .zonely-announcement-icon {
                animation: none;
            }
        }
    </style>

    <div
        class="zonely-announcement-bar"
        role="status"
        aria-live="polite"
    >
        <div class="zonely-announcement-content">
            <span
                class="zonely-announcement-icon"
                aria-hidden="true"
            >
                <svg viewBox="0 0 24 24">
                    <path d="M19.5 3.5a1 1 0 0 0-1.46-.9l-3.48 1.9H9a4 4 0 0 0-4 4v1a4 4 0 0 0 3 3.87V18a3 3 0 0 0 3 3h1a1 1 0 0 0 1-1v-6.5h1.56l3.48 1.9a1 1 0 0 0 1.46-.9v-11ZM11 19a1 1 0 0 1-1-1v-4.5h1V19Zm6.5-6.19-2.2-1.2a1 1 0 0 0-.48-.12H9a2 2 0 0 1-2-2v-1a2 2 0 0 1 2-2h5.82a1 1 0 0 0 .48-.12l2.2-1.2v7.64ZM21 7a1 1 0 0 1 1 1v2a1 1 0 1 1-2 0V8a1 1 0 0 1 1-1Z"/>
                </svg>
            </span>

            <span class="zonely-announcement-message">
                <?= htmlspecialchars(
                    $announcementMessage,
                    ENT_QUOTES,
                    'UTF-8'
                ); ?>
            </span>
        </div>
    </div>
<?php
endif;
echo '<style>
.zonensevdalisindirim {
color: var(--bg-warning) !important; 
</style>
';
            if ($zonelyHasSiteShell) {
                $zonelyTiming_view_header = class_exists('ZonelyRequestTiming', false) ? ZonelyRequestTiming::begin('view_header') : 0;
try {
require mvc_theme_bridge_file('Navigations/header.php');
} finally {
    if ($zonelyTiming_view_header) ZonelyRequestTiming::end('view_header', $zonelyTiming_view_header);
}
            }
            }
            echo '<div class="page" id="zonely_content">
            ';
            } else {
                
            $zonelyBodyClass = $zonelyHasSiteShell ? 'page-loading-enabled page-loading header-fixed header-tablet-and-mobile-fixed' : 'page-loading-enabled page-loading';
            echo '<body id="zonely_body" data-zonely-page-shell="' . $zonelyShell . '" class="' . $zonelyBodyClass . ' ' . $themeClass . '">';
            $zonelyTiming_view_loader = class_exists('ZonelyRequestTiming', false) ? ZonelyRequestTiming::begin('view_loader') : 0;
try {
require mvc_theme_bridge_file('Navigations/header.loader.php');
} finally {
    if ($zonelyTiming_view_loader) ZonelyRequestTiming::end('view_loader', $zonelyTiming_view_loader);
}
            echo '<div class="d-flex flex-column flex-root" id="zonely_scrolls" style="height: 100%;width:100%;">';
            
            if ($zonelyHasSiteShell && $route !== "main.demo-selector") {
            $zonelyTiming_view_header = class_exists('ZonelyRequestTiming', false) ? ZonelyRequestTiming::begin('view_header') : 0;
try {
require mvc_theme_bridge_file('Navigations/header.php');
} finally {
    if ($zonelyTiming_view_header) ZonelyRequestTiming::end('view_header', $zonelyTiming_view_header);
}
            }

            echo '<div class="d-flex flex-column flex-column-fluid">
			<div class="page fs-6 d-flex flex-column-fluid" id="zonely_content">';
            }
            $modalCollections = [
                ['items' => $menus, 'prefix' => 'zonely_modal_'],
                ['items' => $footermenus, 'prefix' => 'zonely_footer_modal_'],
            ];
            foreach ($zonelyHasSiteShell ? $modalCollections : [] as $modalCollection) {
            foreach ($modalCollection['items'] as $modalMenu) {
                if ($modalMenu['menu_type'] === 'modal') {
                    echo _('<div class="modal fade" tabindex="-1" style="') . (($addons["ingame"] == 1) ? _('top:50px;') : '') . _('" id="') . $modalCollection['prefix'] . (int)$modalMenu['id'] . '">';
                    echo '<div class="modal-dialog modal-dialog-centered">';
                    echo '<div class="modal-content">';
                    echo '<div class="modal-header">';
                    echo '<h5 class="modal-title">' . htmlspecialchars($modalMenu['title']) . '</h5>';
                    echo ('<div class="btn btn-icon btn-sm btn-active-light-success ms-2" data-bs-dismiss="modal" aria-label="'.htmlspecialchars(\mvc_i18n_label('ui_a695258f28d81703'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8').'">');
                    echo '<span class="svg-icon svg-icon-2x"></span>';
                    echo _('</div>');
                    echo _('</div>');
                    echo '<div class="modal-body">';
                    echo '<div class="row">';

                    if ($modalMenu['modal_type'] === 'text') {
                        echo '<div>' . nl2br(htmlspecialchars($modalMenu['modal_text'])) . _('</div>');
                    } elseif ($modalMenu['modal_type'] === 'buttons') {
                        $buttons = json_decode($modalMenu['button_json'], true);
                        echo '<div class="d-flex justify-content-around">';
                        if (!empty($buttons) && is_array($buttons)) {
                            foreach ($buttons as $btn) {
                                $btnUrl = (string)($btn['url'] ?? '#');
                                echo '<a href="' . htmlspecialchars($btnUrl, ENT_QUOTES, 'UTF-8') . '" class="col-3 btn btn-outline btn-outline-dashed ' . htmlspecialchars((string)($btn['color'] ?? ''), ENT_QUOTES, 'UTF-8') . '">' . htmlspecialchars((string)($btn['title'] ?? ''), ENT_QUOTES, 'UTF-8') . '</a>';
                            }
                        }
                        echo _('</div>');
                    }

                    echo _('</div>');
                    echo _('</div>');
                    echo '<div class="modal-footer">';
                    echo '<button type="button" class="btn btn-light" data-bs-dismiss="modal">' . _('Kapat') . _('</button>');
                    echo _('</div>');
                    echo _('</div>');
                    echo _('</div>');
                    echo _('</div>');
                }
            }
            }
            
            if ($route == _('profiles.domains') || $route == _('profiles.goldbanks') || $route == _('profiles.home') || $route == _('profiles.hosting') || $route == _('profiles.redemptions') || $route == _('profiles.livesupports') || $route == _('profiles.appeals') || $route == _('profiles.logs') || $route == _('profiles.myproducts') || $route == _('profiles.mycosmetics')) {
            } else if ($route == _('entries.login') || $route == _('entries.logout') || $route == _('entries.recover') || $route == _('entries.register') || $route == _('main.banned') || $route == _('main.maintenance') || $route == _('main.page.error')) {

                echo '<div class="col-12 row">';
            } else {
            }
           

            if (preg_match('/^profiles\..+$/', $route) && empty($GLOBALS['zonelyGuestOrderPayment'])) {
                $zonelyTiming_view_sidebar = class_exists('ZonelyRequestTiming', false) ? ZonelyRequestTiming::begin('view_sidebar') : 0;
try {
require mvc_theme_bridge_file('Navigations/sidebar.php');
} finally {
    if ($zonelyTiming_view_sidebar) ZonelyRequestTiming::end('view_sidebar', $zonelyTiming_view_sidebar);
}
                echo '<div class="wrapper d-flex flex-column flex-row-fluid" id="zonely_wrapper">';
            }
            if ($route == "main.shop") {
                echo '<div class="wrapper d-flex flex-column flex-row-fluid" id="zonely_wrapper">';
            }

            $overrideLoaded = false;

if (!$overrideLoaded) {

    $currentHost = $_SERVER['HTTP_HOST']
        ?? $_SERVER['SERVER_NAME']
        ?? '';

    if (strpos((string) $currentHost, ',') !== false) {
        $currentHost = explode(',', (string) $currentHost, 2)[0];
    }

    $currentHost = strtolower(trim((string) $currentHost));
    $currentHost = preg_replace('/:\d+$/', '', $currentHost);

    $isSandbox = false;

    if ($isSandbox) {

        



        if (
            isset($GLOBALS['getAccount'])
            && is_array($GLOBALS['getAccount'])
            && isset($GLOBALS['getAccount']['id'])
        ) {
            $getAccount =& $GLOBALS['getAccount'];
        }

        



        if (!is_array($getAccount) || !isset($getAccount['id'])) {

            $sandboxLoginToken = !empty($_SESSION['login'])
                ? trim((string) $_SESSION['login'])
                : (
                    !empty($_COOKIE['rememberMe'])
                        ? trim((string) $_COOKIE['rememberMe'])
                        : null
                );

            if ($sandboxLoginToken) {
                try {
                    $sandboxAccountStmt = $db->prepare("
                        SELECT
                            A.*,
                            ASe.loginToken,
                            ASe.created_ip,
                            ASe.expiry_at
                        FROM userslist A
                        INNER JOIN userssesions ASe
                            ON A.id = ASe.userid
                        WHERE ASe.loginToken = ?
                          AND ASe.created_ip = ?
                          AND ASe.expiry_at > ?
                        ORDER BY ASe.id DESC
                        LIMIT 1
                    ");

                    $sandboxAccountStmt->execute([
                        $sandboxLoginToken,
                        getIP(),
                        date('Y-m-d H:i:s')
                    ]);

                    $sandboxAccount = $sandboxAccountStmt->fetch(
                        PDO::FETCH_ASSOC
                    );

                    if (
                        is_array($sandboxAccount)
                        && isset($sandboxAccount['id'])
                    ) {
                        $getAccount = $sandboxAccount;

                        



                        $GLOBALS['getAccount'] = $sandboxAccount;

                        $getAccount =& $GLOBALS['getAccount'];
                    }
                } catch (Throwable $e) {
                    error_log(
                        'Sandbox loadContent account error: '
                        . $e->getMessage()
                    );
                }
            }
        }
    }

    $zonelyTiming_view_content = class_exists('ZonelyRequestTiming', false) ? ZonelyRequestTiming::begin('view_content') : 0;
try {
$contentLoaded = loadContent($route);
} finally {
    if ($zonelyTiming_view_content) ZonelyRequestTiming::end('view_content', $zonelyTiming_view_content);
}

} else {
    $contentLoaded = true;
}

if (!$contentLoaded) {
    $zonelyFailedRoute = strtolower(trim((string)$route));

    if ($zonelyFailedRoute === 'main.maintenance') {
        http_response_code(503);
        header('Retry-After: 3600');
        echo ('<main style="min-height:100vh;display:grid;place-items:center;padding:24px;text-align:center"><section><h1>'.htmlspecialchars(\mvc_i18n_label('ui_6e6ef7751a3f80fa'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8').'</h1><p>'.htmlspecialchars(\mvc_i18n_label('ui_9e418a2b46404a7b'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8').'</p></section></main>');
    } elseif ($zonelyFailedRoute === 'main.page.error') {
        http_response_code(404);
        echo ('<main style="min-height:100vh;display:grid;place-items:center;padding:24px;text-align:center"><section><h1>404</h1><p>'.htmlspecialchars(\mvc_i18n_label('ui_4ac8ea92e068d41b'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8').'</p><a href="/">'.htmlspecialchars(\mvc_i18n_label('ui_c6b79664f9ecb37c'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8').'</a></section></main>');
    } else {
        load('/404');
        return;
    }
}

if (in_array($zonelyMaintenanceRoute, ['main.maintenance', 'main.page.error'], true)) {
    echo mvc_public_maintenance_wordmark();
}

            echo '

<script type="text/javascript">
$(document).ready(function() {

if (typeof initAllSteppers === "function") initAllSteppers();
    $("select[data-control=\"select2\"]").select2({
        placeholder: "Bir seçenek girin", 
        allowClear: true 
    });

    $("select[data-control=\"select2\"]").on("select2:select", function(e) {
        var selectedValue = e.params.data.id; 
    });
});

  var $options = {
    language: "tr",
    theme: "dark",
    toolbarSticky: false,
    toolbarButtons: ["paragraphFormat", "fontFamily", "fontSize", "color", "bold", "italic", "underline", "strikeThrough", "|", "align", "formatOL", "formatUL", "quote", "insertLink", "insertImage", "insertVideo", "embedly", "insertTable", "|", "emoticons", "insertHR", "clearFormatting", "spellChecker", "help", "html", "|", "undo"],
    placeholderText: "' . _("İçeriği giriniz.") . '",
    imageUploadURL: "/Files/Api/froalaeditor.php?target=image&action=upload",
    height: 200,
  };
  $(".codeEditor").each(function() {
    var $field = $(this);
    if ($.fn.froalaEditor && !$field.data("froala.editor")) $field.froalaEditor($options);
  });
  var FroalaEditor = (function() {
    var $textEditor = $("[data-toggle=\'textEditor\']");
    var $placeholder = $textEditor.attr("placeholder");

    function init($textEditor) {
      var $theme;
      $theme = "dark";
      var $options = {
        language: "tr",
        theme: $theme,
        heightMin: 150,
        heightMax: 300,
        toolbarSticky: false,
        toolbarButtons: ["paragraphFormat", "fontFamily", "fontSize", "color", "bold", "italic", "underline", "strikeThrough", "|", "align", "formatOL", "formatUL", "quote", "insertLink", "insertImage", "insertVideo", "embedly", "insertTable", "|", "emoticons", "insertHR", "clearFormatting", "spellChecker", "help", "html", "|", "undo", "redo"],
        placeholderText: $placeholder,
        imageUploadURL: "/Files/Api/froalaeditor.php?target=image&action=upload"
      };
      if ($.fn.froalaEditor && !$textEditor.data("froala.editor")) $textEditor.froalaEditor($options);
    }
    if ($textEditor.length) {
      $textEditor.each(function() {
        init($(this));
      });
    }
  })();

</script>
<script>
var editorElem3 = document.getElementById("codeEditor3");
if (editorElem3) {
  var editor = CodeMirror.fromTextArea(editorElem3, {
    lineNumbers: true,
    mode: "javascript",
    theme: "default",
    tabSize: 2
  });
  editor.setSize(1000, 100);
}

var editorElem2 = document.getElementById("codeEditor2");
if (editorElem2) {
  var editor2 = CodeMirror.fromTextArea(editorElem2, {
    lineNumbers: true,
    mode: "css",
    theme: "default",
    tabSize: 2
  });
  editor2.setSize(null, 100);
}

  function runCode() {
    const code = editor.getValue();
    try {
      eval(code);
    } catch (e) {
      alert("Hata: " + e.message);
    }
  }
  var optionFormat = function(item) {
    if (!item.id) {
      return item.text;
    }
    var span = document.createElement("span");
    span.className = "d-inline-flex align-items-center min-w-0";
    var imgUrl = String(item.avatar || "").trim();
    if (imgUrl) {
      var image = document.createElement("img");
      image.src = imgUrl;
      image.alt = "avatar";
      image.className = "rounded h-30px me-2 flex-shrink-0";
      image.loading = "lazy";
      image.decoding = "async";
      image.addEventListener("error", function() {
        image.style.display = "none";
      }, { once: true });
      span.appendChild(image);
    }
    var nameHost = document.createElement("span");
    nameHost.className = "zn-credit-user-name min-w-0";
    nameHost.innerHTML = String(item.text || "");
    nameHost.querySelectorAll("script,style,iframe,object,embed,link,meta").forEach(function(node) { node.remove(); });
    nameHost.querySelectorAll("*").forEach(function(node) {
      Array.from(node.attributes || []).forEach(function(attribute) {
        var attributeName = String(attribute.name || "").toLowerCase();
        var attributeValue = String(attribute.value || "").trim().toLowerCase();
        if (attributeName.indexOf("on") === 0 || ((attributeName === "href" || attributeName === "src") && attributeValue.indexOf("javascript:") === 0)) {
          node.removeAttribute(attribute.name);
        }
      });
    });
    span.appendChild(nameHost);
    if (item.is_online) {
      var badge = document.createElement("span");
      badge.className = "badge bg-primary ms-2";
      badge.textContent = "Aktif";
      span.appendChild(badge);
    }
    return $(span);
  };
  if (document.getElementById("zonely_docs_select2_users")) $("#zonely_docs_select2_users").select2({
    ajax: {
      url: "/Files/Api/usersearch.php",
      dataType: "json",
      delay: 250,
      data: function(params) {
        return {
          q: params.term
        };
      },
      processResults: function(data) {
        var results = [];
        $.each(data.users, function(index, user) {
          results.push({
            id: user.id,
            text: user.name,
            avatar: user.avatar,
            is_online: user.is_online
          });
        });
        return {
          results: results
        };
      },
      cache: true
    },
    templateSelection: optionFormat,
    templateResult: optionFormat,
    placeholder: "' . _("Kullanıcı arayın.") . '"
  });
</script>

';
            ?>

            <?php
            if (!($route == _('main.banned'))) {
                if (session_status() !== PHP_SESSION_ACTIVE
                    && !(function_exists('mvc_public_render_session_read_only') && mvc_public_render_session_read_only())) {
                    session_start();
                }

                if (isset($_SESSION["login"])) {
                    $query = $db->prepare("SELECT * FROM punishments WHERE target = ?");
                    $query->execute([getMinecraftRealName($getAccount["id"])]);
                    $row = $query->fetch(PDO::FETCH_ASSOC);

                    if ($row) {
                        if (empty($row['duration'])) {
            $currentPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
            if ($currentPath !== "/banned") {
                            load("/banned");
            }
                            exit;
                        }

                        if (preg_match('/^(\d+)([dmsy])$/', $row['duration'], $m)) {
                            $num  = (int)$m[1];
                            $unit = $m[2];
                        } else {
            $currentPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
            if ($currentPath !== "/banned") {
                            load("/banned");
            }
                            exit;
                        }

                        $start = new DateTime($row['date']);
                        switch ($unit) {
                            case 'd':
                                $interval = new DateInterval("P{$num}D");
                                break;
                            case 'm':
                                $interval = new DateInterval("PT{$num}M");
                                break;
                            case 's':
                                $interval = new DateInterval("PT{$num}S");
                                break;
                            case 'y':
                                $interval = new DateInterval("P{$num}Y");
                                break;
                            default:
            $currentPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
            if ($currentPath !== "/banned") {
                                load("/banned");
            }
                                exit;
                        }
                        $expiry = (clone $start)->add($interval);

                        if (new DateTime() <= $expiry) {
            $currentPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
            if ($currentPath !== "/banned") {
                            load("/banned");
            }
                            exit;
                        }
                    }
                }
            }

            ?>





            <?php if ($zonelyHasSiteShell): ?>
            <?php
            endif;
            if ($zonelyHasSiteShell) {
                $zonelyTiming_view_footer = class_exists('ZonelyRequestTiming', false) ? ZonelyRequestTiming::begin('view_footer') : 0;
try {
require mvc_theme_bridge_file('Navigations/footer.php');
} finally {
    if ($zonelyTiming_view_footer) ZonelyRequestTiming::end('view_footer', $zonelyTiming_view_footer);
}
            }



            echo _('</body>');
            




if (!function_exists('zonelyTemplateJsStartSession')) {
    function zonelyTemplateJsStartSession()
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return true;
        }

        if (headers_sent()) {
            return false;
        }

        return @session_start();
    }
}

if (!function_exists('zonelyTemplateJsPruneStore')) {
    function zonelyTemplateJsPruneStore(&$store)
    {
        if (!is_array($store)) {
            $store = [];
            return;
        }

        uasort(
            $store,
            static function ($left, $right) {
                return (int)($left['created'] ?? 0)
                    <=> (int)($right['created'] ?? 0);
            }
        );

        $maximumEntries = 64;
        $maximumStoredBytes = 8 * 1024 * 1024;

        $calculateBytes = static function ($entries) {
            $total = 0;

            foreach ($entries as $entry) {
                if (!is_array($entry)) {
                    continue;
                }

                $total += (int)($entry['stored_bytes'] ?? 0);
            }

            return $total;
        };

        while (
            count($store) > $maximumEntries
            || $calculateBytes($store) > $maximumStoredBytes
        ) {
            array_shift($store);
        }
    }
}

if (!function_exists('zonelyTemplateJsStore')) {
    function zonelyTemplateJsStore($javascript)
    {
        $javascript = (string)$javascript;

        if (
            trim($javascript) === ''
            || strlen($javascript) > (4 * 1024 * 1024)
            || !zonelyTemplateJsStartSession()
        ) {
            return '';
        }

        if (
            !isset($_SESSION['zonely_template_js'])
            || !is_array($_SESSION['zonely_template_js'])
        ) {
            $_SESSION['zonely_template_js'] = [];
        }

        $hash = hash('sha256', $javascript);

        if (
            isset($_SESSION['zonely_template_js'][$hash])
            && is_array($_SESSION['zonely_template_js'][$hash])
        ) {
            $_SESSION['zonely_template_js'][$hash]['created'] = time();

            return $hash;
        }

        $compressed = false;
        $payload = $javascript;

        if (function_exists('gzdeflate')) {
            $compressedPayload = @gzdeflate(
                $javascript,
                6
            );

            if (
                is_string($compressedPayload)
                && strlen($compressedPayload) < strlen($javascript)
            ) {
                $compressed = true;
                $payload = $compressedPayload;
            }
        }

        $encodedPayload = base64_encode($payload);

        $_SESSION['zonely_template_js'][$hash] = [
            'compressed' => $compressed,
            'payload' => $encodedPayload,
            'stored_bytes' => strlen($encodedPayload),
            'created' => time(),
        ];

        zonelyTemplateJsPruneStore(
            $_SESSION['zonely_template_js']
        );

        if (
            !isset($_SESSION['zonely_template_js'][$hash])
            || !is_array($_SESSION['zonely_template_js'][$hash])
        ) {
            return '';
        }

        return $hash;
    }
}

if (!function_exists('zonelyExternalizeRenderedScripts')) {
    function zonelyExternalizeRenderedScripts(
        $html,
        $minimumBytes = 2048
    ) {
        $html = (string)$html;
        $minimumBytes = max(0, (int)$minimumBytes);

        if (
            $html === ''
            || stripos($html, '<script') === false
        ) {
            return $html;
        }

        



        if (!zonelyTemplateJsStartSession()) {
            return $html;
        }

        $processedHtml = preg_replace_callback(
            '~<script\b([^>]*)>(.*?)</script\s*>~is',
            static function ($matches) use ($minimumBytes) {
                $fullScriptTag = isset($matches[0])
                    ? (string)$matches[0]
                    : '';

                $attributes = isset($matches[1])
                    ? trim((string)$matches[1])
                    : '';

                $javascript = isset($matches[2])
                    ? (string)$matches[2]
                    : '';

                


                if (
                    preg_match(
                        '/(?:^|\s)src\s*=/i',
                        $attributes
                    )
                ) {
                    return $fullScriptTag;
                }

                



                if (strlen($javascript) < $minimumBytes) {
                    return $fullScriptTag;
                }

                







                if (
                    preg_match(
                        '/(?:^|\s)(?:'
                        . 'data-inline-js'
                        . '|cookie-consent'
                        . '|nonce'
                        . '|data-cfasync'
                        . '|async'
                        . '|defer'
                        . '|nomodule'
                        . '|integrity'
                        . '|crossorigin'
                        . '|referrerpolicy'
                        . '|onload'
                        . '|onerror'
                        . '|id'
                        . ')(?:\s|=|$)/i',
                        $attributes
                    )
                ) {
                    return $fullScriptTag;
                }

                



                if (
                    preg_match(
                        '/(?:^|\s)type\s*=\s*(["\'])(.*?)\1/is',
                        $attributes,
                        $typeMatch
                    )
                ) {
                    $type = strtolower(
                        trim((string)($typeMatch[2] ?? ''))
                    );

                    $allowedTypes = [
                        '',
                        'text/javascript',
                        'application/javascript',
                        'text/ecmascript',
                        'application/ecmascript',
                    ];

                    if (!in_array($type, $allowedTypes, true)) {
                        return $fullScriptTag;
                    }
                }

                



                if (
                    preg_match(
                        '/\b(?:document\.)?currentScript\b|'
                        . '\bimport\s*\.\s*meta\b/',
                        $javascript
                    )
                ) {
                    return $fullScriptTag;
                }

                $hash = zonelyTemplateJsStore($javascript);

                


                if ($hash === '') {
                    return $fullScriptTag;
                }

                $url = '/Files/Api/js-template.php?key='
                    . rawurlencode($hash);

                $attributeText = $attributes !== ''
                    ? ' ' . $attributes
                    : '';

                



                return '<script'
                    . $attributeText
                    . ' src="'
                    . htmlspecialchars(
                        $url,
                        ENT_QUOTES | ENT_SUBSTITUTE,
                        'UTF-8'
                    )
                    . '" data-zonely-template-js="'
                    . htmlspecialchars(
                        $hash,
                        ENT_QUOTES | ENT_SUBSTITUTE,
                        'UTF-8'
                    )
                    . '"></script>';
            },
            $html
        );

        return is_string($processedHtml)
            ? $processedHtml
            : $html;
    }
}

$zonelyTiming_view_scripts = class_exists('ZonelyRequestTiming', false) ? ZonelyRequestTiming::begin('view_scripts') : 0;
try {
require mvc_theme_bridge_file('Navigations/scripts.php');
} finally {
    if ($zonelyTiming_view_scripts) ZonelyRequestTiming::end('view_scripts', $zonelyTiming_view_scripts);
}
            if ((int)($addons["advertising"] ?? 0) === 1) {
    $zonelyTiming_view_advertising = class_exists('ZonelyRequestTiming', false) ? ZonelyRequestTiming::begin('view_advertising') : 0;
try {
{ $__p2Unit = "Files/Api/advertising.autoload.php"; require __ROOT__."/Files/Controllers/ControllersAll.php"; }
} finally {
    if ($zonelyTiming_view_advertising) ZonelyRequestTiming::end('view_advertising', $zonelyTiming_view_advertising);
}
}
            $logoutUrl = zonely_mvc_is_sandbox_demo_host() && zonely_mvc_sandbox_demo_is_inner_preview()
                ? '/logout?zsd_preview=1'
                : '/logout';
            $logoutPrompt = _('Çıkış yapmak istediğinize emin misiniz?');
            $logoutConfig = json_encode([
                'url' => $logoutUrl,
                'prompt' => $logoutPrompt,
                'confirm' => _('Çıkış Yap'),
                'cancel' => _('İptal'),
            ], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_INVALID_UTF8_SUBSTITUTE);
            echo <<<'ZONELY_LOGOUT'
<script>
(function (config) {
    if (window.__zonelyPublicLogout) return;
    window.__zonelyPublicLogout = true;
    let pending = false;
    window.addEventListener('click', async event => {
        const button = event.target.closest?.('#logoutButton');
        if (!button) return;
        // Capture before theme listeners on document so logout uses a fresh page.
        event.preventDefault();
        event.stopImmediatePropagation();
        if (pending) return;
        pending = true;
        let confirmed = false;
        try {
            if (typeof window.Swal?.fire === 'function') {
                const result = await window.Swal.fire({
                    text: config.prompt,
                    showCancelButton: true,
                    confirmButtonText: config.confirm,
                    cancelButtonText: config.cancel,
                    reverseButtons: true
                });
                confirmed = result.isConfirmed;
            } else {
                confirmed = window.confirm(config.prompt);
            }
        } finally {
            if (!confirmed) pending = false;
        }
        if (confirmed) window.location.replace(config.url);
    }, true);
})(
ZONELY_LOGOUT;
            echo $logoutConfig . ');</script>';

            ?>


        <?php
