<?php
require_once __DIR__.'/../../I18n/Runtime.php';


            $loginToken = $_COOKIE['rememberMe'] ?? $_SESSION['login'] ?? null;
            $getAdmin = [];
            if ($loginToken !== null) {
                $userslistearch = $db->prepare("SELECT A.*, ASe.loginToken FROM userslist A INNER JOIN userssesions ASe ON A.id = ASe.userid WHERE ASe.loginToken = ? AND ASe.created_ip = ? AND ASe.expiry_at > ?");
                $userslistearch->execute([$loginToken, getIP(), date('Y-m-d H:i:s')]);
                $account = $userslistearch->fetch();
                $getAdmin = is_array($account) ? $account : [];
                $getAccount = $getAdmin;
            }
            if (
                !empty($GLOBALS['__ZONELY_LOCAL_PREVIEW__'])
                && empty($getAdmin['id'])
                && isset($GLOBALS['getAccount'])
                && is_array($GLOBALS['getAccount'])
            ) {
                $getAdmin = $GLOBALS['getAccount'];
            }
            if (empty($getSettings) || !is_array($getSettings)) {
                $settings = $db->query('SELECT * FROM settings ORDER BY id DESC LIMIT 1');
                $getSettings = $settings->fetch();
            }
            if (!is_array($getSettings)) { $getSettings = []; }
            if (function_exists('mvc_normalize_settings_asset_fields')) { $getSettings = mvc_normalize_settings_asset_fields($getSettings); }
            $adminSettingsAddons = json_decode((string)($getSettings['addons'] ?? '{}'), true);
            if (!is_array($adminSettingsAddons)) { $adminSettingsAddons = []; }
            if (isset($addons) && is_string($addons)) {
                $decodedAdminAddons = json_decode($addons, true);
                $addons = is_array($decodedAdminAddons) ? $decodedAdminAddons : [];
            } elseif (!isset($addons) || !is_array($addons)) {
                $addons = [];
            }
            $addons = array_replace($adminSettingsAddons, $addons);
            $addons += ['advertising' => 0, 'launcher' => 0, 'cookies' => 0, 'pwa' => 0, 'ingame' => 0, 'game' => ''];

            










            if (
                isset($GLOBALS['REAL_PDO_DB'])
                && $GLOBALS['REAL_PDO_DB'] instanceof PDO
            ) {
                $sandboxAccount = (
                    is_array($getAccount)
                    && isset($getAccount['id'])
                )
                    ? $getAccount
                    : (
                        is_array($getAdmin)
                        && isset($getAdmin['id'])
                            ? $getAdmin
                            : false
                    );

                $GLOBALS['db']          = $GLOBALS['REAL_PDO_DB'];
                $GLOBALS['getAdmin']    = $getAdmin;
                $GLOBALS['getAccount']  = $sandboxAccount;
                $GLOBALS['getSettings'] = $getSettings;

                




                $db          =& $GLOBALS['db'];
                $getAdmin    =& $GLOBALS['getAdmin'];
                $getAccount  =& $GLOBALS['getAccount'];
                $getSettings =& $GLOBALS['getSettings'];

                unset($sandboxAccount);
            }

            $permissionAccountId = 0;
            if (is_array($getAccount) && isset($getAccount['id'])) {
                $permissionAccountId = (int)$getAccount['id'];
            } elseif (is_array($getAdmin) && isset($getAdmin['id'])) {
                $permissionAccountId = (int)$getAdmin['id'];
                $getAccount = $getAdmin;
                $GLOBALS['getAccount'] = $getAdmin;
            }

            if ($permissionAccountId <= 0) {
                load('/404');
                exit;
            }

            require_once __ROOT__ . '/Files/Src/MVC/Admin/Core/AdminPageContext.php';
            if (!empty($GLOBALS['__ZONELY_LOCAL_PREVIEW__'])) {
                $perms = ['local-preview'];
            } else {
                $perms = zonely_admin_navigation_permissions($permissionAccountId);
            }

            if (!is_array($perms) || count($perms) === 0) {
                load('/404');
                exit;
            }

            if (isset($_SERVER['HTTP_X_ZONELY_STREAM']) &&
    rtrim((string) parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/') === '/admin/upgrade') {
    require_once __ROOT__ . '/Files/Src/MVC/Admin/BootstrapPanel/StreamUpdate.php';
    \Zonely\MVC\Admin\BootstrapPanel\StreamUpdate::respond($getAdmin, $perms);
}

if (!empty($_GET['zonely_graphics_api'])) {
                $GLOBALS['db'] = $db;
                if (isset($loggedDb) && $loggedDb instanceof PDO) {
                    $GLOBALS['loggedDb'] = $loggedDb;
                } elseif (!isset($GLOBALS['loggedDb']) || !($GLOBALS['loggedDb'] instanceof PDO)) {
                    $GLOBALS['loggedDb'] = $db;
                }
                $GLOBALS['getAdmin'] = $getAdmin;
                $GLOBALS['getAccount'] = $getAccount;
                $GLOBALS['getSettings'] = $getSettings;
                require __ROOT__ . '/Files/Src/MVC/Endpoints/AdminGraphics/dashboard.php';
                exit;
            }

            $lotteryReviewPath = rtrim((string)parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/');
            if (in_array($lotteryReviewPath, ['/admin/lottery', '/admin/lottery/site', '/admin/lottery/state'], true)) {
                $lotteryReviewDomain = strtolower((string)(function_exists('mvc_request_domain') ? mvc_request_domain() : ''));
                if ($lotteryReviewDomain !== 'themes.zonely.gen.tr' || $permissionAccountId !== 1) {
                    http_response_code(404);
                    exit;
                }
                define('ZONELY_LOTTERY_REVIEW', $lotteryReviewPath);
                header('Cache-Control: private, no-store, max-age=0');
                header('X-Robots-Tag: noindex, nofollow, noarchive');
                $lotteryReviewMethod = $_SERVER['REQUEST_METHOD'] ?? 'GET';
                require_once __ROOT__ . '/Files/Src/MVC/LotteryReview/addon-status.php';
                $lotteryRequestQuery = (string)parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_QUERY);
                parse_str($lotteryRequestQuery, $lotteryRequestParameters);
                $lotteryAddonAction = $lotteryRequestParameters['lottery_addon'] ?? null;
                if ($lotteryReviewPath === '/admin/lottery' && is_string($lotteryAddonAction)) {
                    header('Content-Type: application/json; charset=UTF-8');
                    try {
                        [$status, $response] = zonelyLotteryAddonRequest($lotteryAddonAction, $lotteryReviewMethod);
                    } catch (Throwable $error) {
                        error_log('[Zonely] Lottery addon state could not be updated.');
                        [$status, $response] = [500, ['ok' => false]];
                    }
                    http_response_code($status);
                    echo json_encode($response, JSON_THROW_ON_ERROR);
                    exit;
                }
                if (!zonelyLotteryAddonInstalled()) {
                    http_response_code(404);
                    exit;
                }
                if ($lotteryReviewPath === '/admin/lottery/state' && in_array($lotteryReviewMethod, ['GET', 'POST'], true)) {
                    require __ROOT__ . '/Files/Src/MVC/LotteryReview/runtime.php';
                    require __ROOT__ . '/Files/Src/MVC/LotteryReview/lottery.php';
                    exit;
                }
                if ($lotteryReviewPath === '/admin/lottery' && $lotteryReviewMethod === 'POST') {
                    require __ROOT__ . '/Files/Src/MVC/LotteryReview/runtime.php';
                    require __ROOT__ . '/Files/Src/MVC/LotteryReview/lottery-admin-save.php';
                    exit;
                }
                if (!in_array($lotteryReviewMethod, ['GET', 'HEAD'], true)) {
                    http_response_code(405);
                    header('Allow: GET, HEAD');
                    exit;
                }
            }

            $adminStatus = true;
            $themeName = function_exists('mvc_active_theme_name') ? mvc_active_theme_name() : '';

            function loadContent($route)
            {
                global $getSettings, $getAccount, $db, $getAdmin;
                if (defined('ZONELY_LOTTERY_REVIEW')) {
                    require __ROOT__ . '/Files/Src/MVC/LotteryReview/page.php';
                    return true;
                }
                $contentDirectory = __ROOT__ . '/Files/Src/Admin/Pages/';
                $targetFile = zonely_admin_resolve_page_file($route, $contentDirectory);

                if (!$targetFile || !is_file($targetFile)) {
                    return false;
                }

                $GLOBALS['zonelyAdminResolvedPage'] = basename($targetFile);
                $GLOBALS['zonelyAdminResolvedRoute'] = preg_replace('/^main\.|\.php$/', '', basename($targetFile));
                $__mvcAdminContent = mvc_admin_compiled_path($targetFile);
                require_once __ROOT__ . '/Files/Src/MVC/Admin/Support/PreparedPanels.php';
                require_once __ROOT__ . '/Files/Src/MVC/Admin/Support/EditorPage.php';
                $adminPage = basename($targetFile);
                $editor = \Zonely\MVC\Admin\Support\EditorPage::fromRequest($adminPage);
                if ($editor !== null) {
                    \Zonely\MVC\Admin\Support\EditorPage::render($editor, $__mvcAdminContent,
                        compact('getAccount', 'getAdmin', 'getSettings', 'db'));
                    return true;
                }
                if (\Zonely\MVC\Admin\Support\PreparedPanels::hasPanels($adminPage)) {
                    $bufferLevel = ob_get_level();
                    ob_start();
                    try {
                        require $__mvcAdminContent;
                        $markup = (string)ob_get_clean();
                    } catch (\Throwable $error) {
                        while (ob_get_level() > $bufferLevel) ob_end_clean();
                        throw $error;
                    }
                    echo $markup, \Zonely\MVC\Admin\Support\PreparedPanels::render($adminPage, $markup,
                        compact('getAccount', 'getAdmin', 'getSettings', 'db'));
                } else {
                    require $__mvcAdminContent;
                }
                return true;
            }
            $route = zonely_admin_route_from_request('graphics');
            if (zonely_admin_canonical_route($route) === 'oyuncu-hata-bildirimleri' && !zonely_admin_can_manage_player_bug_reports($permissionAccountId)) {
                load('/404');
                exit;
            }
            $GLOBALS['route'] = $route;
            if ((!defined('ZONELY_LOTTERY_REVIEW') || $lotteryReviewPath === '/admin/lottery')
                && ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET') {
                require_once __ROOT__ . '/Files/Src/MVC/Admin/BootstrapPanel/Panel.php';
                if (\Zonely\MVC\Admin\BootstrapPanel\Panel::isRequested()) {
                    $panelPermissions = !empty($GLOBALS['__ZONELY_LOCAL_PREVIEW__'])
                        ? zonely_admin_navigation_permissions($permissionAccountId) : $perms;
                    if (\Zonely\MVC\Admin\BootstrapPanel\Panel::render(
                        $route, $getAccount, $getSettings, $panelPermissions, $db, static fn (?string $contentRoute = null) => loadContent($contentRoute ?? $route), $addons
                    )) {
                        return;
                    }
                }
            }
            if (!defined('ZONELY_LOTTERY_REVIEW') && function_exists('mvc_admin_render_session_release')) mvc_admin_render_session_release($route, $permissionAccountId);

            if (isset($_GET['zonely_setup_status'])) {
                if (!headers_sent()) {
                    header('Content-Type: application/json; charset=utf-8');
                    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
                }
                echo json_encode(zonely_admin_setup_status($db, $getSettings, $addons), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
                exit;
            }

            $zonelyAdminMeta = zonely_admin_document_meta($route, $getSettings, $db);
            $seoTitle = (string)$zonelyAdminMeta['title'];
            $seoDescription = (string)$zonelyAdminMeta['description'];
            $seoImage = (string)$zonelyAdminMeta['image'];
            $GLOBALS['seoTitle'] = $seoTitle;
            $GLOBALS['seoDescription'] = $seoDescription;
            $GLOBALS['seoImage'] = $seoImage;

            if (!defined('ZONELY_SETUP_ENDBAR_DEBUG')) {
                define('ZONELY_SETUP_ENDBAR_DEBUG', false);
            }
            $themesArray = json_decode((string)($getSettings["themes"] ?? "{}"), true);
            if (!is_array($themesArray)) { $themesArray = []; }
            $themesArray += ["themeLogo" => 0, "defaultTheme" => 1, "breadcrumbs" => 0];
            $themeClass = '';
            if (isset($_COOKIE['theme'])) {
                if ($_COOKIE['theme'] === 'dark') {
                    $themeClass = 'dark-theme';
                } else {
                    $themeClass = null;
                }
            } else {
                if (!empty($themesArray["defaultTheme"]) && $themesArray["defaultTheme"] == 2) {
                    $themeClass = 'dark-theme';
                }
                if ($themesArray["defaultTheme"] == 1) {
                    $themeClass = 'null';
                }
            }
           echo "<style>
body {
padding-right:0px !important;
}
</style>";
      
$zonelySpaPartialRequest = (string)($_SERVER['HTTP_X_ZONELY_SPA'] ?? '') === '1';
if ($zonelySpaPartialRequest) {
    if (!headers_sent()) {
        header('X-Zonely-SPA-Partial: 1');
        header('Vary: X-Zonely-SPA', false);
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    }

    $zonelySpaTitle = isset($seoTitle) ? (string)$seoTitle : 'Zonely';
    echo '<!doctype html><html><head><meta charset="utf-8">'
        . '<meta name="zonely-spa-partial" content="1">'
        . '<title>'
        . htmlspecialchars($zonelySpaTitle, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')
        . '</title></head><body>'
        . '<div id="zonely_content"><div class="container-fluid">';

    if (!loadContent($route)) {
        load('/404');
    }

    echo '</div></div></body></html>';
    return;
}

$zonelySetupEndbarInitialStatus = zonely_admin_setup_status($db, $getSettings, $addons);
$zonelySetupEndbarStatusUrl = '/admin?zonely_setup_status=1';
$GLOBALS['zonelySetupEndbarInitialStatus'] = $zonelySetupEndbarInitialStatus;
$GLOBALS['zonelySetupEndbarStatusUrl'] = $zonelySetupEndbarStatusUrl;

$zonelyHeadBufferLevel = ob_get_level();
ob_start();

try {
    require mvc_admin_template_file('Navigations/head.php');

    $zonelyRenderedHead = ob_get_clean();
} catch (Throwable $exception) {
    while (ob_get_level() > $zonelyHeadBufferLevel) {
        ob_end_clean();
    }

    throw $exception;
}

$zonelyRenderedHead = is_string($zonelyRenderedHead)
    ? $zonelyRenderedHead
    : '';

if (
    (!isset($getAccount) || !is_array($getAccount) || empty($getAccount['id']))
    && isset($getAdmin)
    && is_array($getAdmin)
    && !empty($getAdmin['id'])
) {
    $getAccount = $getAdmin;
    $GLOBALS['getAccount'] = $getAdmin;
}







if (
    isset($GLOBALS['REAL_PDO_DB'])
    && $GLOBALS['REAL_PDO_DB'] instanceof PDO
) {
    $db = $GLOBALS['REAL_PDO_DB'];
    $GLOBALS['db'] = $db;
}   
echo $zonelyRenderedHead;
            echo '<body id="zonely_body" class="page-loading-enabled page-loading header-fixed toolbar-enabled aside-enabled aside-fixed aside-primary-enabled aside-secondary-enabled sq-theme-shell' . ' ' . $themeClass . '">';
            echo '<script>(function(d){var mode=d.documentElement.getAttribute("data-sq-mode");if(mode==="light"||mode==="dark"){d.body.classList.toggle("dark-theme",mode==="dark");d.body.setAttribute("data-theme",mode);d.body.setAttribute("data-bs-theme",mode);d.body.setAttribute("data-sq-preset",d.documentElement.getAttribute("data-sq-preset")||"graphite");d.body.setAttribute("data-sq-nav-layout",d.documentElement.getAttribute("data-sq-nav-layout")||"rail");}})(document);</script>';
            require mvc_admin_template_file('Navigations/header.loader.php');
            echo '<div class="d-flex flex-column flex-root" id="zonely_scrolls"><div class="wrapper d-flex flex-column flex-row-fluid" id="zonely_wrapper">';
            echo '<div class="page sq-layout-container d-flex flex-row flex-column-fluid">';
            require mvc_admin_template_file('Navigations/header.php');
            zonely_admin_navigation_permissions(0, true);
            require mvc_admin_template_file('Navigations/sidebar.php');
            echo '<div class="d-flex flex-column flex-column-fluid sq-main-container"> <div class="content fs-6 d-flex flex-column-fluid" id="zonely_content"> <div class="container-fluid">';
            echo '<script>(function(d,w){
                var layout=d.querySelector(".sq-layout-container"),header=d.getElementById("zonely_header2"),aside=d.getElementById("zonely_aside"),main=layout&&layout.querySelector(".sq-main-container");
                if(!layout||!header||!aside||!main)return;
                var nav=d.documentElement.getAttribute("data-sq-nav-layout")||"rail";
                var desktop=w.innerWidth>=992;
                if(!header.__sqHomeAnchor){var marker=d.createComment("sq-header-home");header.parentNode.insertBefore(marker,header);header.__sqHomeAnchor=marker;}
                if(desktop&&nav==="rail")main.insertBefore(header,main.firstChild);
                else if(desktop&&nav==="rail-compact")layout.insertBefore(header,aside.nextSibling);
                else layout.insertBefore(header,layout.firstChild);
                if(desktop&&nav==="rail-compact"){
                    var actions=header.querySelector(".sq-header-actions"),dock=aside.querySelector((":scope > "+(window.ZonelyI18n?.h("ui_9256f0e2668c2fb6")??".aside-primary")+""));
                    if(actions&&dock){
                        if(!actions.__sqCompactDockAnchor){var anchor=d.createComment("sq-header-actions-home");actions.parentNode.insertBefore(anchor,actions);actions.__sqCompactDockAnchor=anchor;}
                        dock.appendChild(actions);actions.classList.add("sq-compact-dock-actions");
                    }
                }
                if(w.feather&&typeof w.feather.replace==="function"){
                    try{w.feather.replace({element:header,"stroke-width":1.8});w.feather.replace({element:aside,"stroke-width":1.8});}catch(e){}
                }
            })(document,window);</script>';

            if (!loadContent($route)) {
                load("/404");
            }
            echo '
<script>
window.CURRENT_VERSION = "' . (defined('CURRENT_VERSION') ? CURRENT_VERSION : '0.0.0') . '";
function loadUpdateContent() {
  const container = document.getElementById("updates-list-container");
  const updateHeader = document.getElementById("update-header");
  const updatesList = document.getElementById("updates-list");

  if (!container || !updateHeader || !updatesList) return;
const currentVersion = window.CURRENT_VERSION || "0.0.0";
  fetch("https://zonely.gen.tr/allapi.php?key=3f9c1d16-b7d3-4cb2-91c8-9e69e4ea6b4b&domain=" + window.location.hostname + "&check=1&list=1")
    .then(res => res.json())
    .then(data => {
      if (data.status === "success") {
        const updates = data.updates;
        
        const isUpToDate = (updates[0].version === currentVersion);
        const iconBadge = isUpToDate ? `
          <span class="symbol-badge badge badge-circle bg-success top-100 start-100">
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path opacity="0.5" d="M12.8956 13.4982L10.7949 11.2651C10.2697 10.7068 9.38251 10.7068 8.85731 11.2651C8.37559 11.7772 8.37559 12.5757 8.85731 13.0878L12.7499 17.2257C13.1448 17.6455 13.8118 17.6455 14.2066 17.2257L21.1427 9.85252C21.6244 9.34044 21.6244 8.54191 21.1427 8.02984C20.6175 7.47154 19.7303 7.47154 19.2051 8.02984L14.061 13.4982C13.7451 13.834 13.2115 13.834 12.8956 13.4982Z" fill="currentColor"/>
              <path d="M7.89557 13.4982L5.79487 11.2651C5.26967 10.7068 4.38251 10.7068 3.85731 11.2651C3.37559 11.7772 3.37559 12.5757 3.85731 13.0878L7.74989 17.2257C8.14476 17.6455 8.81176 17.6455 9.20663 17.2257L16.1427 9.85252C16.6244 9.34044 16.6244 8.54191 16.1427 8.02984C15.6175 7.47154 14.7303 7.47154 14.2051 8.02984L9.06096 13.4982C8.74506 13.834 8.21146 13.834 7.89557 13.4982Z" fill="currentColor"/>
            </svg>
          </span>` 
        : `
          <span class="symbol-badge badge badge-circle bg-danger top-100 start-100">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
              <rect opacity="0.5" x="6" y="17.3137" width="16" height="2" rx="1" transform="rotate(-45 6 17.3137)" fill="currentColor"/>
              <rect x="7.41422" y="6" width="16" height="2" rx="1" transform="rotate(45 7.41422 6)" fill="currentColor"/>
            </svg>
          </span>`;

        updateHeader.innerHTML = `
          <div class="col-12 d-flex align-items-center justify-content-between gap-4">
          <div class="col-8 d-flex align-items-center gap-6">
            <div class="symbol symbol-70px align-middle">
              <div class="symbol-label">
                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M14.5 20.7259C14.6 21.2259 14.2 21.826 13.7 21.926C13.2 22.026 12.6 22.0259 12.1 22.0259C9.5 22.0259 6.9 21.0259 5 19.1259C1.4 15.5259 1.09998 9.72592 4.29998 5.82592L5.70001 7.22595C3.30001 10.3259 3.59999 14.8259 6.39999 17.7259C8.19999 19.5259 10.8 20.426 13.4 19.926C13.9 19.826 14.4 20.2259 14.5 20.7259ZM18.4 16.8259L19.8 18.2259C22.9 14.3259 22.7 8.52593 19 4.92593C16.7 2.62593 13.5 1.62594 10.3 2.12594C9.79998 2.22594 9.4 2.72595 9.5 3.22595C9.6 3.72595 10.1 4.12594 10.6 4.02594C13.1 3.62594 15.7 4.42595 17.6 6.22595C20.5 9.22595 20.7 13.7259 18.4 16.8259Z" fill="currentColor"/>
                  <path opacity="0.3" d="M2 3.62592H7C7.6 3.62592 8 4.02592 8 4.62592V9.62589L2 3.62592ZM16 14.4259V19.4259C16 20.0259 16.4 20.4259 17 20.4259H22L16 14.4259Z" fill="currentColor"/>
                </svg>
              </div>
              ${iconBadge}
            </div>

            <div>
              <h4 class="mb-1">${isUpToDate ? (""+(window.ZonelyI18n?.t("ui_ec35d2d06602eeb9")??"Sistem güncel!")+"") : (""+(window.ZonelyI18n?.t("ui_66a95da56476fafc")??"Yükseltmeler mevcut!")+"")}</h4>
              <p class="mb-0">${(window.ZonelyI18n?.h("ui_655246611e911898")??"En Son Sürüm:")} <b>${updates[0].version}</b></p>
            </div>
</div>
            ${isUpToDate ? "" : `
              <div class="ms-auto">
                <a class="btn btn-dark btn-sm" id="updateBtn">${(window.ZonelyI18n?.h("ui_64cd04a75e4876ec")??"Yükselt")}</a>
              </div>
            `}
          </div>
        `;

        updatesList.innerHTML = "";
        updates.forEach(update => {
          const wrapper = document.createElement("div");
          wrapper.className = "col-12";

          const box = document.createElement("div");
          box.className = "card show card-body";
          box.innerHTML = `
            <div class="d-flex justify-content-between">
              <strong>${(window.ZonelyI18n?.h("ui_6788d9c855ce2e1e")??"Sürüm:")} ${update.version}</strong>
              <span>${new Date(update.created_at).toLocaleDateString("tr-TR", {
                year: "numeric", month: "long", day: "numeric"
              })}</span>
            </div>
            <div class="mt-2 col-12">
              <div class="bg-black rounded p-6 mt-1">${update.content}</div>
            </div>
          `;
          wrapper.appendChild(box);
          updatesList.appendChild(wrapper);
        });

      } else {
        updateHeader.innerHTML = `
          <h4>${(window.ZonelyI18n?.h("ui_6e5a57decc0db42c")??"Yükseltme bilgisi alınamadı")}</h4>
          <p>${data.message || (""+(window.ZonelyI18n?.t("ui_fb35b09ab09a7f63")??"API yanıt vermedi.")+"")}</p>
        `;
      }
    })
    .catch(err => {
      updateHeader.innerHTML = `
        <h4>${(window.ZonelyI18n?.h("ui_d0f808846ddb2ff8")??"Bağlantı hatası")}</h4>
        <p>${(window.ZonelyI18n?.h("ui_375ae814dc785e97")??"API erişilemedi.")}</p>
      `;
      console.error((""+(window.ZonelyI18n?.t("ui_be22845870d6072a")??"API hatası:")+""), err);
    });
}
    function applyUpdate() {
  const btn = document.getElementById("updateBtn");
  if (!btn) return;

  Swal.fire({
    title: (""+(window.ZonelyI18n?.t("ui_fdab7ed19b80a567")??"Yükseltme Başlatılıyor...")+""),
    text: (""+(window.ZonelyI18n?.t("ui_3987f55b02dca1db")??"Lütfen sayfayı kapatmayın.")+""),
    allowOutsideClick: false,
    allowEscapeKey: false,
    didOpen: () => {
      Swal.showLoading();
    }
  });

  fetch("' . getControllers('Upgrades', 'UpgradesAddController') . '", { method: "POST" })
    .then(res => res.json())
    .then(data => {
      if (data.status === "success") {
        Swal.fire({
          title: (""+(window.ZonelyI18n?.t("ui_19de2fc5e6865dc3")??"Yükseltme Tamamlandı!")+""),
          text: data.message,
          icon: "success"
        }).then(() => {
          location.reload(); 
        });
      } else if (data.status === "up_to_date") {
        Swal.fire((""+(window.ZonelyI18n?.t("ui_bd173ec370b82200")??"Güncel")+""), (""+(window.ZonelyI18n?.t("ui_00d992c8bcaea89d")??"Zaten en son sürümdesiniz.")+""), "info");
      } else {
        Swal.fire((""+(window.ZonelyI18n?.t("ui_a3bcab034def8d7c")??"Hata")+""), data.message || (""+(window.ZonelyI18n?.t("ui_67b217ca2f0e52ac")??"Bilinmeyen bir hata oluştu.")+""), "error");
      }
    })
    .catch(err => {
      console.error((""+(window.ZonelyI18n?.t("ui_849b84ac91d689c9")??"Yükseltme Hatası:")+""), err);
      Swal.fire((""+(window.ZonelyI18n?.t("ui_a3bcab034def8d7c")??"Hata")+""), (""+(window.ZonelyI18n?.t("ui_891b176c56dae82f")??"Sunucuya ulaşılamadı.")+""), "error");
    });
}

document.addEventListener("click", function(e) {
  if (e.target.id === "updateBtn") {
    e.preventDefault();
    applyUpdate();
  }
});
loadUpdateContent();
</script>';
            echo '
<div id="product-discounts-container"></div>
<script type="text/javascript">
  var $options = {
    language: "tr",
    theme: "dark",
    toolbarSticky: false,
    toolbarButtons: ["paragraphFormat", "fontFamily", "fontSize", "color", "bold", "italic", "underline", "strikeThrough", "|", "align", "formatOL", "formatUL", "quote", "insertLink", "insertImage", "insertVideo", "embedly", "insertTable", "|", "emoticons", "insertHR", "clearFormatting", "spellChecker", "help", "html", "|", "undo"],
    placeholderText: "' . _("İçeriği giriniz.") . '",
    imageUploadURL: "/Files/Api/froalaeditor.php?target=image&action=upload"
  };
  $(".codeEditor").each(function() {
    $(this).froalaEditor($options);
  });

  Coloris({
    el: ".coloris",
    swatches: [
      "#264653",
      "#2a9d8f",
      "#e9c46a",
      "#f4a261",
      "#e76f51",
      "#d62828",
      "#023e8a",
      "#0077b6",
      "#0096c7",
      "#00b4d8",
      "#48cae4"
    ]
  });
  Coloris.setInstance(".instance3", {
    theme: "pill",
    themeMode: "dark",
    formatToggle: true,
    selectInput: true,
    clearButton: true,
    clearLabel: (""+(window.ZonelyI18n?.t("ui_6e231a5ceda8b78b")??"Sıfırla")+""),
    swatches: [
      "#067bc2",
      "#84bcda",
      "#80e377",
      "#ecc30b",
      "#f37748",
      "#d56062"
    ]
  });
</script>
<script>
function shouldHideBreadcrumbForPath(pathname) {
      const path = String(pathname || window.location.pathname || "").split("?")[0].replace(/\\/+$/, "") || "/";
      return path === "/graphics"
        || path.indexOf("/graphics/") === 0
        || path === "/zonely-ai"
        || path.indexOf("/zonely-ai/") === 0
        || path === "/page-builder"
        || path.indexOf("/page-builder/") === 0;
    }

function setContentBreadcrumbVisibility(state) {
      const hidden = state === "hidden" || state === "hide" || state === false;
      const root = document.documentElement;
      const breadcrumb = document.getElementById("sq-content-breadcrumb");
      const legacyBreadcrumb = document.getElementById("breadcrumbsLoad");

      root.setAttribute("data-sq-content-breadcrumb", hidden ? "hidden" : "visible");

      if (breadcrumb) {
        breadcrumb.classList.toggle("d-none", hidden);
        breadcrumb.style.display = hidden ? "none" : "";
      }

      if (legacyBreadcrumb) {
        legacyBreadcrumb.classList.toggle("d-none", hidden);
        legacyBreadcrumb.style.display = hidden ? "none" : "";
      }
    }

function refreshBreadcrumbVisibilityForUrl(url) {
      const path = (() => {
        try {
          return new URL(url || window.location.href, window.location.origin).pathname;
        } catch (e) {
          return window.location.pathname;
        }
      })();

      if (shouldHideBreadcrumbForPath(path)) {
        setContentBreadcrumbVisibility("hidden");
      } else {
        setContentBreadcrumbVisibility("visible");
      }
    }

function initAsideAutoHide(state) {
      const nextState = (state === "show" || state === true) ? "show" : "hide";
      const hideSecondary = nextState === "hide";

      if (hideSecondary) {
        setContentBreadcrumbVisibility("hidden");
      } else {
        refreshBreadcrumbVisibilityForUrl(window.location.pathname);
      }

      if (typeof window.zonelySetAsideSecondaryState === "function") {
        window.zonelySetAsideSecondaryState(nextState);
        return;
      }

      const root = document.documentElement;
      const aside = document.getElementById("zonely_aside");
      const secondary = aside ? aside.querySelector(".aside-secondary") : document.querySelector("#zonely_aside .aside-secondary");
      const toggleElement = document.getElementById("zonely_aside_toggle");
      const btnShow = document.getElementById("sq-aside-show") || document.getElementById("btn-aside-show");
      const btnHide = document.getElementById("sq-aside-hide") || document.getElementById("btn-aside-hide");

      root.setAttribute("data-sq-secondary", hideSecondary ? "hidden" : "visible");
      document.cookie = "asideSecondary=" + (hideSecondary ? "hide" : "show") + ";path=/;max-age=31536000";

      try {
        const rawPrefs = localStorage.getItem("zonelyAdminUiPrefs");
        const prefs = rawPrefs ? JSON.parse(rawPrefs) : {};
        prefs.secondarySidebar = hideSecondary ? "hide" : "show";
        localStorage.setItem("zonelyAdminUiPrefs", JSON.stringify(prefs));
      } catch (e) {}

      if (secondary) {
        secondary.classList.toggle("d-none", hideSecondary);
        secondary.setAttribute("aria-hidden", hideSecondary ? "true" : "false");
      }

      if (toggleElement) {
        toggleElement.classList.add("d-none");

        if (typeof KTToggle !== "undefined") {
          try {
            KTToggle.createInstances();
            const toggle = KTToggle.getInstance(toggleElement);
            if (toggle) {
              if (hideSecondary && typeof toggle.disable === "function") toggle.disable();
              if (!hideSecondary && typeof toggle.enable === "function") toggle.enable();
            }
          } catch (e) {}
        }
      }

      if (btnShow && btnHide) {
        btnShow.classList.toggle("active", !hideSecondary);
        btnHide.classList.toggle("active", hideSecondary);
        btnShow.classList.toggle("btn-light-info", !hideSecondary);
        btnShow.classList.toggle("btn-light", hideSecondary);
        btnHide.classList.toggle("btn-light-info", hideSecondary);
        btnHide.classList.toggle("btn-light", !hideSecondary);
      }

      if (typeof window.zonelyRefreshAsideActive === "function") {
        window.zonelyRefreshAsideActive(window.location.pathname);
      }
    }

window.shouldHideBreadcrumbForPath = shouldHideBreadcrumbForPath;
window.setContentBreadcrumbVisibility = setContentBreadcrumbVisibility;
window.refreshBreadcrumbVisibilityForUrl = refreshBreadcrumbVisibilityForUrl;
window.initAsideAutoHide = initAsideAutoHide;





var optionFormat = function(item) {
  if (!item.id) {
    return item.text;
  }
  var span = document.createElement("span");
  var imgUrl = item.avatar;
  var template = "";
  template += "<img data-src=\'" + imgUrl + ("\' class=\'rounded h-30px me-2 lozad\' alt=\'"+(window.ZonelyI18n?.h("ui_7c60c5ec8bdff17e")??"avatar")+"\'/>");
  template += item.text;
  if (item.is_online) {
    template += (" <span class=\'badge bg-primary\'>"+(window.ZonelyI18n?.h("ui_cdbc1ca42faa1700")??"Aktif")+"</span>");
  }
  span.innerHTML = template;
const lozadImages = span.querySelectorAll(".lozad");
  const observer = lozad(lozadImages, {
      loaded: function(el) {
      }
  });
  observer.observe();
  return $(span);
};
$("#zonely_docs_select2_users").select2({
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

</script>';

            echo '<style>
@media (min-width: 992px) {
  .header-fixed:not(.sq-theme-shell)[data-zonely-sticky-header="on"] .wrapper {
    padding-top: 118px !important;
  }

  .header-fixed:not(.sq-theme-shell)[data-zonely-sticky-header="on"] #zonely_content {
    padding-top: 118px !important;
  }

  .header-fixed:not(.sq-theme-shell)[data-zonely-sticky-header="on"] .wrapper #zonely_content {
    padding-top: 0 !important;
  }
}
  #pre-menu {
  display: none !important;
}
</style>';
            ?>




            <div id="productx-container"></div>
            <?php
            echo '<script>

    window.addEventListener("DOMContentLoaded", function () {
        fetch("' . getControllers("Upgrades", "UpgradesController") . '")
            .then(res => res.json())
            .then(data => {';
            if ($getSettings["updatesNotification"] != 0) {
                echo 'if (data.status === "update_available") {
                    Swal.fire({
                        title: (""+(window.ZonelyI18n?.t("ui_8d1359353a87a1de")??"Yeni Sürüm Mevcut!")+""),
                        html: `
                            <b>${(window.ZonelyI18n?.h("ui_ade37bd291c9a04f")??"Mevcut Sürüm:")}</b> ${data.current}<br>
                            <b>${(window.ZonelyI18n?.h("ui_f2ab59f660614b2d")??"Yeni Sürüm:")}</b> ${data.latest}<br><br>
                            ${(window.ZonelyI18n?.h("ui_660e3b244e2cd858")??"Yükseltme sayfasına gitmek ister misiniz?")}
                        `,
                        icon: "info",
                        showCancelButton: true,
                        confirmButtonText: (""+(window.ZonelyI18n?.t("ui_d3b556bbe592f23c")??"Evet, git")+""),
                        cancelButtonText: (""+(window.ZonelyI18n?.t("ui_d9062b8d64a4a7de")??"Hayır")+"")
                    }).then((result) => {
                        if (result.isConfirmed) {
                            loadPage("/admin/upgrade");
                        }
                    });
                }';
            }
            echo '})
            .catch(err => {
                console.error((""+(window.ZonelyI18n?.t("ui_787c6b9b9c7ce37b")??"Yükseltme kontrol hatası:")+""), err);
            });
    });
    
</script>';
            ?>

            <script>
                $(document).ready(function() {


                    function optionFormat(item) {
                        if (!item.id) return item.text;

                        const span = document.createElement('span');
                        let template = '';

                        template += `<img data-src="${item.avatar}" class="rounded h-30px me-2 lozad" alt="${(window.ZonelyI18n?.h("ui_7c60c5ec8bdff17e")??"avatar")}"/>`;
                        template += item.text;

                        if (item.is_online) {
                            template += ' <span class="badge bg-primary"><?= _("Aktif"); ?></span>';
                        }

                        span.innerHTML = template;

                        const lozadImages = span.querySelectorAll(".lozad");
                        const observer = lozad(lozadImages, {
                            loaded: function() {}
                        });
                        observer.observe();

                        return $(span);
                    }

                    function initUserSelect2(selector, placeholderText = "<?= _("Kullanıcı arayın."); ?>") {
                        $(selector).select2({
                            ajax: {
                                url: '/Files/Api/usersearch.php',
                                dataType: 'json',
                                delay: 250,
                                data: function(params) {
                                    return {
                                        q: params.term
                                    };
                                },
                                processResults: function(data) {
                                    return {
                                        results: data.users.map(user => ({
                                            id: user.id,
                                            text: user.name,
                                            avatar: user.avatar,
                                            is_online: user.is_online
                                        }))
                                    };
                                },
                                cache: true
                            },
                            templateSelection: optionFormat,
                            templateResult: optionFormat,
                            placeholder: placeholderText
                        });
                    }

                    $('[data-zonely-select2="true"]').each(function() {
                        initUserSelect2(this);
                    });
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
                        $textEditor.froalaEditor($options);
                    }
                    if ($textEditor.length) {
                        $textEditor.each(function() {
                            init($(this));
                        });
                    }
                })();
            </script>
            <?php if (!isset($adminStatus)): ?>
                <?php if ($addons["visitorsupport"] == 1): ?>
                    <form id="supportsAddForm" action="" style="zoom:115%;" method="post" enctype="multipart/form-data">
                        <div id="support-menu" class="support-menu card shadow-sm p-0 border-0" style="z-index:200;">
                            <div class="card-header">
                                <h3 class="card-title"><img alt="<?= htmlspecialchars(\mvc_i18n_label('ui_c85538a63e573ec3'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>" src="<?php echo htmlspecialchars(mvc_settings_asset_url(is_array($getSettings ?? null) ? $getSettings : [], 'logo', 'logoType', 'logo'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>" class="elhamteguluglu h-30px"></h3>
                            </div>
                            <div class="card-body scroll-y px-2" data-zonely-element="messages" data-zonely-scroll="true" data-zonely-scroll-height="auto" id="zonely_drawer_chat_messenger_body" style="max-height: 300px !important;">
                                <?php
                                if (date("H:i") >= '22:00' && date("H:i") <= '06:00') {
                                    $avatarDisplay = ('/Files/Assets/img/favicon/' . $getSettings["favicon"] . '.' . $getSettings["faviconType"]);
                                } else {
                                    $avatarDisplay = ('/Files/Assets/img/favicon/' . $getSettings["favicon"] . '.' . $getSettings["faviconType"]);
                                }
                                ?>
                                <div class="d-flex justify-content-start mb-10" data-message-id="1">
                                    <div class="d-flex flex-column align-items-start">
                                        <div class="d-flex align-items-center mb-2">
                                            <div class="symbol symbol-50px align-middle" style="margin-right:10px;"><img data-src="<?php echo $avatarDisplay; ?>" class="symbol-label lozad"></div>
                                            <div class="d-flex align-items-center align-middle">
                                                <span class="fw-bolder fs-6 text-dark px-4 py-2 rounded bg-light bg-opacity-10">
                                                    <?= htmlspecialchars(\mvc_i18n_label('ui_f26f3e791a67cbc9'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
                                                </span>
                                                <span class="fw-bolder" style="margin-left:5px;">
                                                    <?php echo $getSettings["team"]; ?>
                                                </span>
                                                <p class="text-muted fs-7 mt-5" style="margin-left:20px;"><?php echo convertTime(date("Y-m-d H:i:s"), 2, false); ?></p>
                                            </div>
                                        </div>
                                        <div class="p-5 rounded bg-light-info text-white fw-semibold mw-lg-400px text-start" data-zonely-element="message-text">
                                            <p><?= _("Merhaba 👋, size ne konuda yardımcı olabilirim?") ?></p>
                                        </div>
                                    </div>
                                </div>
                                <div id="firstMessageContainer">
                                </div>
                                <div id="messagesContainer">
                                </div>
                            </div>
                            <div class="col-12 d-flex justify-content-center gap-4 align-items-center py-2">
                                Chat
                                <svg class="inline-block h-20px" version="1.1" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <g transform="translate(0 -1028.4)">
                                        <path d="m7 1028.4-5 12h8l-4 10 14-14h-9l6-8z" fill="#f1c40f"></path>
                                        <path d="m7 1028.4-5 12h3l5-12zm3 12-4 10 3-3 4-7z" fill="#f39c12"></path>
                                        <path d="m10 1040.4-0.4062 1h2.9062l0.5-1h-3z" fill="#e67e22"></path>
                                    </g>
                                </svg>
                                by <a href="/" class="text-capitalize text-dark"><?php echo $getSettings["team"]; ?></a>
                            </div>
                            <div class="card-footer p-0">
                                <?php require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
                                $csrf = new CSRF('csrf-sessions', 'csrf-token');
                                echo $csrf->input('insertSupport');
                                ?>
                                <div class="px-4" id="alertContainer"></div>
                                <textarea id="textareaMessageSupport" class="form-control" name="message" placeholder="<?= _("Mesajınızı yazınız."); ?>"></textarea>
                            </div>
                        </div>
                    </form>
                <?php endif; ?>
            <?php endif; ?>

            <?php
            echo '




</div></div>';

            require mvc_admin_template_file('Navigations/endbar.php');

            require mvc_admin_template_file('Navigations/footer.php');
            echo '

</div></div></div></div><div id="categories-container"></div><div id="coupons-container"></div>

<script>


if (document.getElementById("codeEditor3")) {
  var editor = CodeMirror.fromTextArea(document.getElementById("codeEditor3"), {
    lineNumbers: true,
    mode: "javascript",
    theme: "default",
    tabSize: 2
  });
  editor.setSize(1000, 100);
}

if (document.getElementById("codeEditor2")) {
  var editor2 = CodeMirror.fromTextArea(document.getElementById("codeEditor2"), {
    lineNumbers: true,
    mode: "css",
    theme: "default",
    tabSize: 2
  });
  editor2.setSize(null, 100);
}
</script>
</body>';

    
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
            ('~<script\\b([^>]*)>(.*?)</script\\s*>'.htmlspecialchars(\mvc_i18n_label('ui_88dedc67ea212070'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8').''),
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
require mvc_admin_template_file('Navigations/scripts.php');
?>
<script>
$(document).ready(function() {
  var selectedProducts = $('input[name="globaldiscountsProducts"]').val();
  var selectedArray = selectedProducts ? selectedProducts.split(',') : [];

  var tree = null;
  var treeElement = $('#jstree_ajax_discountAdd');
  if (treeElement.length && $.fn && typeof $.fn.jstree === 'function') {
  tree = treeElement.jstree({
    core: {
      check_callback: true,
      data: {
        url: function(node) {
          return '/Files/Api/products.php';
        },
        data: function(node) {
          return {
            parent: node.id
          };
        }
      }
    },
    types: {
      default: {
        icon: 'fe-outline fa fa-folder text-primary'
      },
      file: {
        icon: 'fe-outline fa fa-file text-primary'
      }
    },
    plugins: ['wholerow', 'checkbox', 'types', 'search']
  });

  $('#searchBoxAddDiscount').on('keyup', function() {
    var searchText = $(this).val();
    tree.jstree('search', searchText);
  });

  $('form').on('submit', function() {
    var selectedNodes = $('#jstree_ajax_discountAdd').jstree('get_selected');
    $('input[name="globaldiscountsProducts"]').val(selectedNodes.join(','));
  });

  tree.on('ready.jstree', function() {
    if (selectedArray.length) {
      selectedArray.forEach(function(id) {
        tree.jstree('select_node', id);
      });
    }
  });
  }

  // Manual credit grants are submitted only by the shared drawer handler.

  $('#discountForm').submit(function(e) {
    e.preventDefault();
    var formData = new FormData(this);
    var csrfToken = $('input[name="csrf_token"]').val();
    formData.append('csrf_token', csrfToken);

    $.ajax({
      url: <?= json_encode(getControllers('Products', 'ProductDiscountsAddController'), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?>,
      type: 'POST',
      data: formData,
      processData: false,
      contentType: false,
      success: function(response) {
        var data = typeof response === 'string' ? JSON.parse(response) : response;
        if (data.status === 'success') {
          oTable.ajax.reload();
          toastr.success(data.message);
          $('#discountForm')[0].reset();
          refreshDrawerInstances();
          var drawerElement = document.querySelector('#drawer_discount');
          var drawer = window.KTDrawer ? KTDrawer.getInstance(drawerElement) : null;
          if (drawer && typeof drawer.hide === 'function') drawer.hide();
        } else {
          toastr.error(data.message);
        }
      },
      error: function() {
        toastr.error((""+(window.ZonelyI18n?.t("ui_c8c48b98fc71eaaa")??"Bir hata oluştu, lütfen tekrar deneyin.")+""));
      }
    });
  });
});
</script>
<?php


            echo '
<script>
function initAllSteppers() {
    document.querySelectorAll(\'.stepper-pills\').forEach(function(stepperEl) {
        var stepper = new KTStepper(stepperEl);

        stepper.on("kt.stepper.next", function () {
            stepper.goNext();
        });

        stepper.on("kt.stepper.previous", function () {
            stepper.goPrevious();
        });
    });
}
function initializeSplideForShopPage() {
    if (typeof window.Splide === \'function\' && document.getElementById(\'main-carousel\') && document.getElementById(\'thumbnail-carousel\')) {
        var main = new Splide(\'#main-carousel\', {
            type: \'fade\',
            heightRatio: 0.5,
            pagination: false,
            arrows: false,
            cover: true,
            lazyLoad: true,
        });

        var thumbnails = new Splide(\'#thumbnail-carousel\', {
            rewind: true,
            fixedWidth: 104,
            fixedHeight: 58,
            isNavigation: true,
            gap: 10,
            focus: \'center\',
            pagination: false,
            cover: true,
            lazyLoad: true,
            dragMinThreshold: {
                mouse: 4,
                touch: 10,
            },
            breakpoints: {
                640: {
                    fixedWidth: 66,
                    fixedHeight: 38,
                },
            },
        });

        main.sync(thumbnails);
        
        main.mount();
        thumbnails.mount();
        
  const observer = lozad(\'.lozad\', {
    loaded: function(el) {
      el.style.opacity = 1;
      localStorage.setItem(\'imageLoaded\', \'true\');
    }
  });
  observer.observe();
    }
}
     document.addEventListener(\'DOMContentLoaded\', function() {
initializeSplideForShopPage();
                                        
                                    });
function initializeUserMenu() {
    document.querySelectorAll(\'.user-span\').forEach(span => {
        span.removeEventListener(\'mouseenter\', handleMouseEnter);
        span.addEventListener(\'mouseenter\', handleMouseEnter);

        span.removeEventListener(\'click\', handleSpanClick);
        span.addEventListener(\'click\', handleSpanClick);
    });

    document.removeEventListener(\'click\', handleDocumentClick);
    document.addEventListener(\'click\', handleDocumentClick);
}

function handleMouseEnter(event) {
    event.stopPropagation();
    const userId = this.getAttribute(\'data-user-id\');
    document.querySelectorAll(\'.user-menu\').forEach(menu => menu.remove());

    fetch(\'/Files/Api/userframe.php?user_id=\' + userId)
        .then(response => {
            if (!response.ok) throw new Error((""+(window.ZonelyI18n?.t("ui_b6c756a40542ace6")??"API isteği başarısız oldu")+""));
            return response.text();
        })
        .then(html => {
            createUserMenu(this, html);
        })
        .catch(error => console.error(\'' . _("Hata") . ":', error));
}

function createUserMenu(span, html) {
    const menuElement = document.createElement('div');
    menuElement.classList.add('user-menu', 'menu', 'menu-sub', 'menu-sub-dropdown', 'menu-column', 
        'menu-rounded', 'menu-gray-600', 'menu-state-bg-light-primary', 'fw-bold', 'w-300px', 'show');
    menuElement.setAttribute('data-zonely-menu', 'true');
    menuElement.style.position = 'absolute';
    menuElement.style.zIndex = '105';
    menuElement.style.visibility = 'hidden';
    menuElement.innerHTML = html;
    document.body.appendChild(menuElement);

    const rect = span.getBoundingClientRect();
    menuElement.style.top = (window.scrollY + rect.bottom + 10) + 'px';
    menuElement.style.left = (window.scrollX + rect.left) + 'px';
    menuElement.style.visibility = 'visible';

    menuElement.addEventListener('click', function(event) {
        event.stopPropagation();
    });
}

function handleSpanClick(event) {
    event.stopPropagation();
    document.querySelectorAll('.user-menu').forEach(menu => menu.remove());
}

function handleDocumentClick(event) {
    if (!event.target.closest('.user-menu') && !event.target.closest('.user-span')) {
        document.querySelectorAll('.user-menu').forEach(menu => menu.remove());
    }
}
function getSpaContentNode(root, selector) {
    if (!root || !root.querySelector) return null;
    if (selector) return root.querySelector(selector);
    return root.querySelector('#zonely_content') || root.querySelector('#zonely_wrapper');
}

function extractContentFromResponse(responseText, selector) {
    const tempDiv = document.createRange().createContextualFragment(responseText);
    const newContent = getSpaContentNode(tempDiv, selector);
    return newContent ? newContent.innerHTML : '';
}
function normalizeDatatableActionText(text) {
    return String(text || '')
        .normalize('NFD')
        .replace(/[\\u0300-\\u036f]/g, '')
        .toLowerCase()
        .replace(/\\s+/g, ' ')
        .trim();
}

function isDatatableInteractiveWidget(element) {
    return !!(element && element.closest && element.closest([
        '.select2-container',
        '.select2-dropdown',
        '.select2-results',
        '.select2-search',
        '.select2-selection',
        '.select2-selection__choice',
        '.select2-search__field',
        '.select2-hidden-accessible',
        '[data-control=\"select2\"]',
        '[data-zonely-select2=\"true\"]',
        '.dropdown:not(.sq-dt-actions)',
        '.dropdown-menu:not(.sq-dt-actions-menu)',
        '[data-bs-toggle=\"dropdown\"]',
        '[data-toggle=\"dropdown\"]',
        '.bootstrap-select',
        '.tagify',
        '.tagify__dropdown',
        '.daterangepicker',
        '.flatpickr-calendar',
        '.swal2-container',
        '.fr-popup',
        '.fr-modal',
        '.fr-dropdown',
        '.fr-dropdown-menu',
        '.tox',
        '.tox-tinymce-aux'
    ].join(', ')));
}

function datatableCellHasInteractiveWidget(cell) {
    return !!(cell && cell.querySelector && cell.querySelector([
        'select',
        '.select2-container',
        '.select2-hidden-accessible',
        '[data-control=\"select2\"]',
        '[data-zonely-select2=\"true\"]',
        '.dropdown:not(.sq-dt-actions)',
        '.dropdown-menu:not(.sq-dt-actions-menu)',
        '[data-bs-toggle=\"dropdown\"]',
        '[data-toggle=\"dropdown\"]',
        '.bootstrap-select',
        '.tagify'
    ].join(', ')));
}

function getDatatableActionLabel(action) {
    const attrLabel = action.getAttribute('aria-label') ||
        action.getAttribute('title') ||
        action.getAttribute('data-bs-original-title') ||
        action.getAttribute('data-original-title');
    const cleanAttr = String(attrLabel || '').trim();

    if (cleanAttr) return cleanAttr;

    const text = String(action.textContent || '').replace(/\\s+/g, ' ').trim();
    if (text && text.length <= 32) return text;

    const className = String(action.className || '').toLowerCase();
    const labelMap = [
        [/copy|clone|duplicate/, 'Kopyala'],
        [/edit|update|duzenle|d[uü]zenle/, 'D\\u00fczenle'],
        [/delete|remove|destroy|trash|sil/, 'Sil'],
        [/view|show|detail|inspect|incele|goruntule|g[oö]r/, '\\u0130ncele'],
        [/log|history|kayit/, 'Kay\\u0131tlar'],
        [/download|export|indir/, '\\u0130ndir'],
        [/upload|import|yukle/, 'Y\\u00fckle'],
        [/approve|accept|onay/, 'Onayla'],
        [/reject|decline|red/, 'Reddet'],
        [/status|toggle|aktif|passive/, 'Durum'],
        [/message|mail|reply|cevap/, 'Mesaj'],
        [/distribute|send|dagit/, 'Da\\u011f\\u0131t'],
        [/ban|block|engel/, 'Engelle']
    ];

    for (const item of labelMap) {
        if (item[0].test(className)) return item[1];
    }

    return '\\u0130\\u015flem';
}

function isDatatableActionElement(element) {
    if (!element || element.closest('[data-sq-dt-actions]')) return false;
    if (isDatatableInteractiveWidget(element)) return false;
    if (element.classList.contains('row-datatable')) return false;
    if (element.matches('input, select, textarea')) return false;
    if (element.matches('.select2-container, .select2-selection, .select2-hidden-accessible, [data-control=\"select2\"], [data-zonely-select2=\"true\"]')) return false;

    const className = String(element.className || '').toLowerCase();
    const hasActionClass = /(copy|edit|delete|remove|view|show|detail|log|status|approve|reject|download|upload|message|mail|reply|ban|block|toggle|distribute)/.test(className);

    return hasActionClass ||
        element.classList.contains('btn-icon') ||
        (element.matches('a, button, [role=\"button\"]') && element.hasAttribute('data-id'));
}

function getDatatableCellActions(cell) {
    if (!cell || cell.querySelector('[data-sq-dt-actions]')) return [];
    if (datatableCellHasInteractiveWidget(cell)) return [];

    return Array.from(cell.querySelectorAll(':scope > a, :scope > button, :scope > [role=\"button\"], :scope > .btn'))
        .filter(isDatatableActionElement);
}

function closeDatatableActionDropdowns(exceptWrap) {
    document.querySelectorAll('[data-sq-dt-actions].is-open').forEach(function(wrap) {
        if (exceptWrap && wrap === exceptWrap) return;
        wrap.classList.remove('is-open');
        const menu = getDatatableActionMenu(wrap);
        const toggle = wrap.querySelector('.sq-dt-actions-toggle');
        if (menu) {
            menu.classList.remove('show');
            menu.removeAttribute('style');
            if (menu.parentNode === document.body) {
                menu.remove();
            }
        }
        if (toggle) toggle.setAttribute('aria-expanded', 'false');
    });

    document.querySelectorAll('body > .sq-dt-actions-menu.show').forEach(function(menu) {
        const ownerId = menu.getAttribute('data-sq-dt-owner');
        const owner = ownerId ? document.querySelector('[data-sq-dt-actions-id=\"' + ownerId + '\"]') : null;
        if (!owner || (exceptWrap && owner !== exceptWrap)) {
            menu.classList.remove('show');
            menu.removeAttribute('style');
            menu.remove();
        }
    });
}

function getDatatableActionMenu(wrap) {
    if (!wrap) return null;
    if (wrap.__sqDtActionMenu) return wrap.__sqDtActionMenu;

    const ownerId = wrap.getAttribute('data-sq-dt-actions-id');
    if (ownerId) {
        const menu = document.querySelector('.sq-dt-actions-menu[data-sq-dt-owner=\"' + ownerId + '\"]');
        if (menu) {
            wrap.__sqDtActionMenu = menu;
            return menu;
        }
    }

    return wrap.querySelector('.sq-dt-actions-menu');
}

function positionDatatableActionMenu(wrap) {
    if (!wrap || !wrap.classList.contains('is-open')) return;
    if (!document.documentElement.contains(wrap)) {
        closeDatatableActionDropdowns();
        return;
    }

    const toggle = wrap.querySelector('.sq-dt-actions-toggle');
    const menu = getDatatableActionMenu(wrap);
    if (!toggle || !menu) return;

    const viewportWidth = document.documentElement.clientWidth || window.innerWidth;
    const viewportHeight = document.documentElement.clientHeight || window.innerHeight;
    const margin = 8;
    const gap = 6;
    const toggleRect = toggle.getBoundingClientRect();

    menu.style.visibility = 'hidden';
    if (menu.parentNode !== document.body) {
        document.body.appendChild(menu);
    }
    menu.style.display = 'block';
    menu.style.position = 'fixed';
    menu.style.right = 'auto';
    menu.style.bottom = 'auto';
    menu.classList.add('show');

    const menuWidth = Math.max(menu.offsetWidth || 0, 150);
    const menuHeight = menu.offsetHeight || menu.getBoundingClientRect().height;

    let left = toggleRect.left + (toggleRect.width / 2) - (menuWidth / 2);
    left = Math.max(margin, Math.min(left, viewportWidth - menuWidth - margin));

    let top = toggleRect.bottom + gap;
    if (top + menuHeight > viewportHeight - margin) {
        top = toggleRect.top - menuHeight - gap;
    }
    top = Math.max(margin, Math.min(top, viewportHeight - menuHeight - margin));

    menu.style.width = menuWidth + 'px';
    menu.style.left = left + 'px';
    menu.style.top = top + 'px';
    menu.style.visibility = '';
}

function triggerDatatableSourceAction(actionItem) {
    const sourceAction = actionItem && actionItem.__sqDtSourceAction;
    if (!sourceAction) return;

    try {
        sourceAction.click();
    } catch (e) {
        sourceAction.dispatchEvent(new MouseEvent('click', {
            bubbles: true,
            cancelable: true,
            view: window
        }));
    }
}

function positionOpenDatatableActionMenus() {
    document.querySelectorAll('[data-sq-dt-actions].is-open').forEach(positionDatatableActionMenu);
}

function initDatatableActionDropdownEvents() {
    if (window.__sqDtActionDropdownEvents) return;
    window.__sqDtActionDropdownEvents = true;

    document.addEventListener('click', function(event) {
        if (isDatatableInteractiveWidget(event.target)) {
            closeDatatableActionDropdowns();
            return;
        }

        const actionItem = event.target.closest('.sq-dt-action-item');
        if (actionItem) {
            event.preventDefault();
            event.stopPropagation();
            triggerDatatableSourceAction(actionItem);
            setTimeout(function() {
                closeDatatableActionDropdowns();
            }, 80);
            return;
        }

        const toggle = event.target.closest('.sq-dt-actions-toggle');

        if (toggle) {
            event.preventDefault();
            event.stopPropagation();

            const wrap = toggle.closest('[data-sq-dt-actions]');
            const menu = getDatatableActionMenu(wrap);
            if (!wrap || !menu) return;

            const open = wrap.classList.contains('is-open');
            if (open) {
                closeDatatableActionDropdowns();
                return;
            }

            closeDatatableActionDropdowns();
            wrap.classList.add('is-open');
            menu.classList.add('show');
            toggle.setAttribute('aria-expanded', 'true');
            positionDatatableActionMenu(wrap);
            window.requestAnimationFrame(function() {
                positionDatatableActionMenu(wrap);
            });
            return;
        }

        if (!event.target.closest('[data-sq-dt-actions]') && !event.target.closest('.sq-dt-actions-menu')) {
            closeDatatableActionDropdowns();
        }
    }, true);

    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') closeDatatableActionDropdowns();
    });

    document.addEventListener('scroll', function() {
        positionOpenDatatableActionMenus();
    }, true);

    window.addEventListener('resize', function() {
        positionOpenDatatableActionMenus();
    });

    if (window.jQuery) {
        $(document)
            .off('select2:opening.sqDtActions select2:open.sqDtActions')
            .on('select2:opening.sqDtActions select2:open.sqDtActions', function() {
                closeDatatableActionDropdowns();
            });
    }
}

function buildDatatableActionDropdown(cell, actions) {
    if (!cell || !actions.length || cell.querySelector('[data-sq-dt-actions]')) return;

    window.__sqDtActionId = (window.__sqDtActionId || 0) + 1;
    const ownerId = 'sq-dt-actions-' + window.__sqDtActionId;

    const wrap = document.createElement('div');
    wrap.className = 'sq-dt-actions dropdown';
    wrap.setAttribute('data-sq-dt-actions', 'true');
    wrap.setAttribute('data-sq-dt-actions-id', ownerId);

    const toggle = document.createElement('button');
    toggle.type = 'button';
    toggle.className = 'sq-dt-actions-toggle';
    toggle.setAttribute('aria-label', '\\u0130\\u015flemler');
    toggle.setAttribute('aria-expanded', 'false');
    toggle.innerHTML = '<i data-feather=\"more-horizontal\"></i>';

    const menu = document.createElement('div');
    menu.className = 'dropdown-menu dropdown-menu-end sq-dt-actions-menu';
    menu.setAttribute('data-sq-dt-owner', ownerId);
    menu.setAttribute('role', 'menu');

    const source = document.createElement('div');
    source.className = 'sq-dt-actions-source';
    source.hidden = true;

    actions.forEach(function(action, index) {
        const label = getDatatableActionLabel(action);
        const item = document.createElement('button');
        item.type = 'button';
        item.className = 'sq-dt-action-item';
        item.setAttribute('data-sq-dt-action-item', 'true');
        item.setAttribute('data-sq-dt-action-index', String(index));
        item.setAttribute('data-sq-dt-owner', ownerId);
        item.setAttribute('role', 'menuitem');
        item.innerHTML = '<span class=\"sq-dt-action-label\"></span>';
        item.querySelector('.sq-dt-action-label').textContent = label;
        item.__sqDtSourceAction = action;
        menu.appendChild(item);

        action.classList.add('sq-dt-action-source-item');
        action.setAttribute('data-sq-dt-source-action', 'true');
        action.setAttribute('data-sq-dt-action-index', String(index));
        source.appendChild(action);
    });

    wrap.__sqDtActionMenu = menu;
    wrap.appendChild(toggle);
    wrap.appendChild(source);

    cell.innerHTML = '';
    cell.classList.add('sq-dt-actions-cell');
    cell.appendChild(wrap);
}

function enhanceDatatableActionMenus(root) {
    initDatatableActionDropdownEvents();
    closeDatatableActionDropdowns();

    const scope = root && root.querySelectorAll ? root : document;
    const tables = Array.from(scope.querySelectorAll('table.dataTable, .dataTables_wrapper table, table[id]'));

    tables.forEach(function(table) {
        const headers = Array.from(table.querySelectorAll('thead th'));
        const actionIndexes = headers
            .map(function(th, index) {
                const label = normalizeDatatableActionText(th.textContent || th.getAttribute('aria-label'));
                return /^(islemler|actions|action)$/.test(label) || label.indexOf('islemler') !== -1 ? index : -1;
            })
            .filter(function(index) { return index >= 0; });

        actionIndexes.forEach(function(index) {
            if (headers[index]) headers[index].classList.add('sq-dt-actions-th');
        });

        Array.from(table.querySelectorAll('tbody tr')).forEach(function(row) {
            const cells = Array.from(row.children).filter(function(child) {
                return child && child.matches && child.matches('td, th');
            });

            actionIndexes.forEach(function(index) {
                const cell = cells[index];
                const actions = getDatatableCellActions(cell);
                if (actions.length) buildDatatableActionDropdown(cell, actions);
            });

            cells.forEach(function(cell) {
                if (cell.classList.contains('sq-dt-actions-cell')) return;
                const actions = getDatatableCellActions(cell);
                if (actions.length >= 2) buildDatatableActionDropdown(cell, actions);
            });
        });
    });

    if (window.feather && typeof window.feather.replace === 'function') {
        try {
            window.feather.replace({ width: 16, height: 16, 'stroke-width': 2 });
        } catch (e) {}
    }
}

window.enhanceDatatableActionMenus = enhanceDatatableActionMenus;
  $(document).on('draw.dt', function () {
    initializeUserMenu();
    enhanceDatatableActionMenus(document);
});
function runScriptsInHTML(html, selector) {
    const contentDiv = getSpaContentNode(html, selector);
    if (contentDiv) {
        const scriptTags = Array.from(contentDiv.querySelectorAll('script'));
        scriptTags.forEach(script => {
            const broadcastscript = document.createElement('script');
            Array.from(script.attributes || []).forEach(attr => {
                broadcastscript.setAttribute(attr.name, attr.value);
            });
            if (script.src) {
                broadcastscript.src = script.src;
                broadcastscript.async = false;
            } else {
                broadcastscript.text = script.textContent || script.innerHTML || '';
            }
            document.body.appendChild(broadcastscript);
        });
    }
}

function refreshDrawerInstances() {
    if (typeof window.zonelyPrepareDrawers === \"function\") {
        window.zonelyPrepareDrawers(document);
    }

    if (typeof window.zonelyCreateDrawerInstances === \"function\") {
        window.zonelyCreateDrawerInstances();
        if (typeof window.zonelyNormalizeLayerStack === \"function\") {
            setTimeout(function() {
                window.zonelyNormalizeLayerStack();
            }, 120);
        }
        return;
    }

    if (window.KTDrawer && typeof KTDrawer.createInstances === \"function\") {
        KTDrawer.createInstances();
    }

    if (typeof window.zonelyNormalizeLayerStack === \"function\") {
        setTimeout(function() {
            window.zonelyNormalizeLayerStack();
        }, 120);
    }
}

    function disablePlusMinusOnNumberInputs(selector = 'input[type=\"number\"]') {
    document.querySelectorAll(selector).forEach(function(input) {
      input.addEventListener('keydown', function(e) {
        if (e.key === '+' || e.key === '-') {
          e.preventDefault();
        }
      });
      input.addEventListener('paste', function(e) {
        const pasted = (e.clipboardData || window.clipboardData).getData('text');
        if (/[+\\-]/.test(pasted)) {
          e.preventDefault();
        }
      });
      input.addEventListener('input', function() {
        const cleaned = this.value.replace(/[+\\-]/g, '');
        if (this.value !== cleaned) {
          this.value = cleaned;
        }
      });
    });
  }
    function initCopyAndStatusWidgets() {
    \$(\".copy-ip\").on(\"click\", function() {
        const ip = \$(this).data(\"ip\");
        if (!ip) return;
        const tempInput = \$(\"<input>\");
        \$(\"body\").append(tempInput);
        tempInput.val(ip).select();
        document.execCommand(\"copy\");
        tempInput.remove();
        Swal.fire({
            icon: \"success\",
            title: \"" . _('IP Adresi Kopyalandı!') . '",
            text: ip,
            timer: 2000,
            showConfirmButton: false
        });
    });

    $("[data-discord-id]").each(function() {
        const $el = $(this);
        const guildId = $el.data("discord-id");
        const apiUrl = `https://discord.com/api/guilds/${guildId}/widget.json`;
        fetch(apiUrl)
            .then(res => res.json())
            .then(data => {
                const totalCount = data.members.length;
                const onlineCount = data.presence_count;
                $el.html(`${onlineCount}`);
            })
            .catch(() => {
                $el.html("0");
            });
    });

    $("[data-players]").each(function() {
        const $el = $(this);
        const serverIp = $el.data("players");
        const apiUrl = `https://api.mcsrvstat.us/2/${serverIp}`;
        fetch(apiUrl)
            .then(res => res.json())
            .then(data => {
                if (data && data.online) {
                    const onlinePlayers = (data.players && data.players.online) || 0;
                    const maxPlayers    = (data.players && data.players.max)    || 0;
                    $el.html(`${onlinePlayers}/${maxPlayers}`);
                } else {
                    $el.html("KAPALI!");
                }
            })
            .catch(() => {
                $el.html((""+(window.ZonelyI18n?.t("ui_a0b2a45f4ac1f49a")??"ERİŞİLEMEDİ!")+""));
            });
    });
}
function refreshDynamicContent() {
    refreshBreadcrumbVisibilityForUrl(window.location.pathname);
    attachListeners(); 
    updateActiveLinks(); 
    smoothScrollToTop(); 
    initializeUserMenu(); 
    initCopyAndStatusWidgets();
    enhanceDatatableActionMenus(document);
    disablePlusMinusOnNumberInputs();
    if (typeof lozad !== \'undefined\') {
        lozad().observe();
    }
}


function smoothScrollToTop() {
    const scroller = document.querySelector(\'.sq-main-container\') || document.scrollingElement || document.documentElement;
    if (scroller && scroller !== document.documentElement && scroller !== document.body) {
        scroller.scrollTo({ top: 0, behavior: \'smooth\' });
    } else {
        window.scrollTo({ top: 0, behavior: \'smooth\' });
    }
}

function updateActiveLinks() {
    const currentUrl = window.location.pathname;

    document.querySelectorAll(\'#zonely_header a, #zonely_content a, #zonely_wrapper a, #productInfo a\').forEach(link => {
     if (link.closest(\'#breadcrumbsLoad\') || link.closest(\'#productInfo\')) return;
        link.classList.toggle(\'navbar-zonelyshadow\', link.getAttribute(\'href\') === currentUrl);
    });

    document.querySelectorAll(\'#zonely_aside_wordspace a\').forEach(link => {
        link.classList.toggle(\'active\', link.getAttribute(\'href\') === currentUrl);
    });
}
function attachListeners() {
    // Legacy per-link SPA listeners are retired. The delegated MVC SPA runtime
    // is the single navigation owner.
    document.querySelectorAll(\'[data-zonely-legacy-spa-bound]\').forEach(function(link) {
        try { link.removeEventListener(\'click\', handleClick); } catch (e) {}
        link.removeAttribute(\'data-zonely-legacy-spa-bound\');
    });
}

    var isProcessings = false;
 function injectSpaClickTransitionStyles() {
    if (document.getElementById("spaClickTransitionStyles")) return;

    const style = document.createElement("style");
    style.id = "spaClickTransitionStyles";

    style.innerHTML = `
        #zonely_content .spa-click-leave,
        #zonely_wrapper .spa-click-leave {
            opacity: 0 !important;
            filter: blur(7px) !important;
            transform: translateY(16px) !important;
            transition:
                opacity 220ms ease,
                filter 280ms ease,
                transform 300ms cubic-bezier(0.22, 1, 0.36, 1) !important;
            pointer-events: none;
        }

        #zonely_content .spa-click-enter,
        #zonely_wrapper .spa-click-enter {
            opacity: 0 !important;
            filter: blur(8px) !important;
            transform: translateY(-12px) !important;
        }

        #zonely_content .spa-click-enter.spa-click-enter-active,
        #zonely_wrapper .spa-click-enter.spa-click-enter-active {
            opacity: 1 !important;
            filter: blur(0) !important;
            transform: translateY(0) !important;
            transition:
                opacity 340ms ease,
                filter 420ms ease,
                transform 500ms cubic-bezier(0.16, 1, 0.3, 1) !important;
        }

        @media (prefers-reduced-motion: reduce) {
            .spa-click-leave,
            .spa-click-enter,
            .spa-click-enter.spa-click-enter-active {
                opacity: 1 !important;
                filter: none !important;
                transform: none !important;
                transition: none !important;
                pointer-events: auto !important;
            }
        }
    `;

    document.head.appendChild(style);
}

function isSpaIgnoredLink(element, url) {
    if (!element) return true;
    if (!url) return true;

    try {
        const parsed = new URL(url, window.location.origin);
        if (parsed.origin !== window.location.origin) return true;
    } catch (e) {
        return true;
    }

    if (
        url === "#" ||
        url.indexOf("javascript:") === 0 ||
        url.indexOf("mailto:") === 0 ||
        url.indexOf("tel:") === 0
    ) {
        return true;
    }

    if (
        element.closest(".drawer") ||
        element.closest("[data-zonely-drawer]") ||
        element.closest("[data-kt-drawer]") ||
        element.closest(".modal") ||
        element.closest(".modal-backdrop") ||
        element.closest(".offcanvas") ||
        element.closest(".dropdown-menu") ||
        element.closest(".select2-container") ||
        element.closest(".select2-dropdown") ||
        element.closest(".swal2-container")
    ) {
        return true;
    }

    if (
        element.hasAttribute("data-no-spa") ||
        element.hasAttribute("download") ||
        element.getAttribute("target") === "_blank" ||
        element.getAttribute("data-bs-toggle") ||
        element.getAttribute("data-toggle") ||
        element.getAttribute("data-zonely-drawer-show") ||
        element.getAttribute("data-zonely-drawer-toggle") ||
        element.getAttribute("data-zonely-drawer-dismiss") ||
        element.getAttribute("data-zonely-menu-trigger") ||
        element.getAttribute("data-zonely-menu-dismiss") ||
        element.getAttribute("data-kt-drawer-show") ||
        element.getAttribute("data-kt-drawer-toggle") ||
        element.getAttribute("data-kt-menu-trigger") ||
        element.getAttribute("data-kt-menu-dismiss") ||
        element.getAttribute("data-kt-drawer-dismiss") ||
        element.getAttribute("data-bs-dismiss")
    ) {
        return true;
    }

    return false;
}

function getSpaSafeAnimationItems(contentDiv) {
    if (!contentDiv) return [];

    let items = Array.from(contentDiv.querySelectorAll((":scope > .card, :scope > .row, :scope > .container, :scope > "+(window.ZonelyI18n?.h("ui_9a28d4fd615465ba")??".container-fluid")+"")));

    if (!items.length) {
        items = Array.from(contentDiv.querySelectorAll(".card"));
    }

    return items.filter(function(item) {
        return !item.closest(".drawer, [data-kt-drawer], .modal, .offcanvas, .dropdown-menu, .select2-container, .select2-dropdown, .swal2-container");
    });
}

function spaClickLeave(contentDiv) {
    injectSpaClickTransitionStyles();

    const items = getSpaSafeAnimationItems(contentDiv);

    items.forEach(function(item) {
        item.classList.remove("show");
        item.classList.remove("spa-click-enter");
        item.classList.remove("spa-click-enter-active");
        item.classList.remove("spa-click-leave");

        item.style.opacity = "";
        item.style.transform = "";
        item.style.filter = "";

        item.offsetHeight;

        item.classList.add("spa-click-leave");
    });
}

function spaClickEnter(contentDiv) {
    injectSpaClickTransitionStyles();

    const items = getSpaSafeAnimationItems(contentDiv);

    items.forEach(function(item, index) {
        item.classList.remove("spa-click-leave");
        item.classList.remove("spa-click-enter");
        item.classList.remove("spa-click-enter-active");

        item.style.opacity = "";
        item.style.transform = "";
        item.style.filter = "";

        item.offsetHeight;

        item.classList.add("spa-click-enter");

        setTimeout(function() {
            item.classList.add("spa-click-enter-active");
        }, Math.min(index * 12, 60));

        setTimeout(function() {
            item.classList.remove("spa-click-enter");
            item.classList.remove("spa-click-enter-active");

            item.style.opacity = "";
            item.style.transform = "";
            item.style.filter = "";
        }, 620 + Math.min(index * 12, 60));
    });
}

function handleClick(event) {
    if (event && typeof event.preventDefault === \'function\') event.preventDefault();
    const url = this && this.getAttribute ? this.getAttribute(\'href\') : \'\';
    if (!url) return false;
    if (typeof window.zonelyAdminSpaNavigate === \'function\') {
        window.zonelyAdminSpaNavigate(url, null, true);
        return false;
    }
    window.location.href = url;
    return false;
}
function updateBreadcrumbs(url, title) {
    const breadcrumbsLoad = document.getElementById(\'breadcrumbsLoad\');

    if (shouldHideBreadcrumbForPath(url)) {
        setContentBreadcrumbVisibility(\'hidden\');
        return;
    }

    setContentBreadcrumbVisibility(\'visible\');

    const prefix = \'' . htmlspecialchars($getSettings['team'], ENT_QUOTES, 'UTF-8') . " • ';
    if (title.startsWith(prefix)) {
        title = title.replace(prefix, '');
    }

    const maxItems = 3;
    const storageKey = 'breadcrumbHistory';
    let history = JSON.parse(localStorage.getItem(storageKey)) || [];

    if (!history.length || history[history.length - 1].url !== url) {
        history.push({ title, url });
    }

    if (history.length > maxItems) {
        history = history.slice(history.length - maxItems);
    }

    localStorage.setItem(storageKey, JSON.stringify(history));

    const ol = document.createElement('ol');
    ol.className = 'breadcrumb breadcrumb-dot text-muted fs-6 fw-semibold';

    history.forEach((item, index) => {
        const isLast = index === history.length - 1;
        const li = document.createElement('li');
        li.classList.add('breadcrumb-item');

        if (isLast) {
            li.classList.add('text-muted');
            li.textContent = item.title;
        } else {
            const a = document.createElement('a');
            a.href = item.url;
            a.className = 'text-gray-900 fw-bold fs-6';
            a.textContent = item.title;
            li.appendChild(a);
        }

        ol.appendChild(li);
    });

    const breadcrumbsDiv = document.getElementById('breadcrumbs');
    breadcrumbsDiv.innerHTML = '';
    breadcrumbsDiv.appendChild(ol);
}
function loadPage(url, postData) {
    if (!url) return false;
    if (typeof window.zonelyAdminSpaNavigate === 'function') {
        return window.zonelyAdminSpaNavigate(url, postData || null, true);
    }
    window.location.href = url;
    return false;
}

window.loadPage = loadPage;
window.loadPageFull = loadPage;

function closeModals() {
    if (typeof window.zonelyCloseDrawers === \"function\") {
        window.zonelyCloseDrawers();
    }

    const modals = document.querySelectorAll('.modal');
    modals.forEach(modal => {
        if (modal.classList.contains('show')) {
            $(modal).modal('hide');
        }
    });

    document.body.classList.remove('modal-open');
    document.body.classList.remove('drawer-open');
    Array.from(document.body.attributes || []).forEach(attr => {
        if (attr.name.indexOf('drawer') !== -1 && attr.value === 'on') {
            document.body.removeAttribute(attr.name);
        }
    });

    document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
    document.querySelectorAll('.drawer-overlay, .drawer-backdrop').forEach(el => el.remove());

    setTimeout(() => {
        const currentStyle = document.body.getAttribute('style');
        if (currentStyle) {
            const broadcaststyle = currentStyle
                .split(';')
                .map(s => s.trim())
                .filter(s => !s.startsWith('overflow'))
                .join('; ');
            document.body.setAttribute('style', broadcaststyle);
        }

        if (typeof window.zonelyNormalizeLayerStack === \"function\") {
            window.zonelyNormalizeLayerStack({
                forceDrawerCleanup: true,
                forceModalCleanup: true
            });
        }
    }, 500);
}


document.addEventListener('DOMContentLoaded', function () {
    refreshBreadcrumbVisibilityForUrl(window.location.pathname);
    attachListeners();
    refreshDynamicContent();
});
function load_nf() {
  var _nfAudioSrc = '/Files/Assets/sounds/success.mp3';
  var _nfAudio = null, _nfAudioError = false, _ctx = null, _gain = null, _srcNode = null;

  try {
    _nfAudio = new Audio(_nfAudioSrc);
    _nfAudio.preload = 'auto';
    _nfAudio.volume = 1.0;
    _nfAudio.addEventListener('error', function(){ _nfAudioError = true; });

    var AC = window.AudioContext || window.webkitAudioContext;
    if (AC) {
      _ctx = new AC();
      _gain = _ctx.createGain();
      _gain.gain.value = 2.8;            // <<< ses boost
      _srcNode = _ctx.createMediaElementSource(_nfAudio);
      _srcNode.connect(_gain);
      _gain.connect(_ctx.destination);
    }
  } catch(e){}

  function _ring(){
    if (!_nfAudio || _nfAudioError) return;
    try {
      if (_ctx && _ctx.state === 'suspended') { _ctx.resume().catch(function(){}); }
      _nfAudio.currentTime = 0;
      var p = _nfAudio.play();
      if (p && typeof p.catch === 'function') p.catch(function(){});
    } catch(e){}
  }

  var _prevCounts = { notification: null, sender: null };
  var _inited     = { notification: false, sender: false };

  function load_unseen(type, view) {
    if (typeof view === 'undefined') view = '';
    var cfg = {
      notification: {
        url: '/Files/Src/MVC/Http/Endpoints/notifications-fetch.php',
        contentKey: 'notification',
        countKey: 'unseen_notification',
        container: '.beta_main',
        badgeContainer: '.bildiri_main',
        badgeClass: 'bg-danger',
        clickSelector: '.zonely_notification'
      },
      sender: {
        url: '/Files/Src/MVC/Http/Endpoints/notifications-sent.php',
        contentKey: 'sender',
        countKey: 'unseen_sender',
        container: '.beta_main_sender',
        badgeContainer: '.bildiri_main_sender',
        badgeClass: 'bg-info',
        clickSelector: '.zonely_notification_sender'
      }
    }[type];

    \$.ajax({
      url: cfg.url,
      method: 'POST',
      data: { view: view },
      dataType: 'json',
      success: function(data) {
        \$(cfg.container).html(data[cfg.contentKey]);

        var cnt = parseInt(data[cfg.countKey], 10) || 0;
        if (cnt > 0) {
          \$(cfg.badgeContainer).html(
            '<span class=\"symbol-badge badge badge-circle ' + cfg.badgeClass + ' start-0\">' + cnt + '</span>'
          );
        } else {
          \$(cfg.badgeContainer).empty();
        }

        if (_inited[type]) {
          if (_prevCounts[type] !== null && cnt > _prevCounts[type]) { _ring(); }
        } else {
          _inited[type] = true;
        }
        _prevCounts[type] = cnt;
      }
    });
  }

  load_unseen('notification');
  load_unseen('sender');

  ['notification','sender'].forEach(function(type) {
    var sel = (type === 'notification' ? '.zonely_notification' : '.zonely_notification_sender');
    \$(document).on('click', sel, function() {
      var badgeSel = (type === 'notification' ? '.bildiri_main' : '.bildiri_main_sender');
      \$(badgeSel).empty();
      load_unseen(type, 'yes');
      _prevCounts[type] = 0;
    });
  });

  setInterval(function() {
    load_unseen('notification');
    load_unseen('sender');
  }, 15000);
}
function loadLoginUI() {
    fetch(\"" . getControllers("HeaderProfile", "HeaderProfileController") . '")
        .then(response => response.json())
        .then(data => {
        load_nf();
            if (!data.success) return;

            const userHeader = document.getElementById("userheader");
            if (userHeader) userHeader.style.display = "block";

            const userToggle = document.getElementById("zonely_header_user_menu_toggle");
            if (userToggle) userToggle.style.display = "block";

            if (data.avatar) {
                document.querySelectorAll("#userimg").forEach(el => {
                    el.setAttribute("src", data.avatar);
                });
            }


            const loginButton = document.getElementById("loginButtonHeader");
            if (loginButton) loginButton.style.display = "none";

            const permPages = document.getElementById("permissionpages");
            if (permPages && data.permissions_html) {
                permPages.innerHTML = data.permissions_html;
            }

            const actToggle = document.getElementById("zonely_activities_toggle");
            const actSender = document.getElementById("zonely_activities_toggle_sender");
            if (actToggle) actToggle.style.display = "block";
            if (actSender) actSender.style.display = "block";

            document.querySelectorAll("#profilecurrency").forEach(el => {
                el.style.display = "none";
            });
          if (data.name) {
    document.querySelectorAll(\'#usernamees\').forEach(el => {
        el.innerHTML = data.name;
    });
}

        })
        .catch(error => {
            console.error((""+(window.ZonelyI18n?.t("ui_91406263adece5f5")??"logininfo API hatası:")+""), error);
        });
}

document.addEventListener("DOMContentLoaded", loadLoginUI);


// popstate is owned by the delegated MVC SPA runtime.
</script>
';


            echo "
<script>
$(document).ready(function () {
    var logoutUrl = " . json_encode(getControllers("Logout", "LogoutUserController"), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . ";
    var logoutErrorMessage = " . json_encode(_('Bir hata oluştu, çıkış yapılamadı.'), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . ";
    var logoutSuccessMessage = " . json_encode(_('Çıkış yapıldı.'), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . ";
    var logoutConfirmMessage = " . json_encode(_('Çıkış yapmak istediğinize emin misiniz?'), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . ";
    var logoutConfirmButton = " . json_encode(_('Çıkış Yap'), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . ";
    var logoutCancelButton = " . json_encode(_('İptal'), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . ";
    // Keep the lock across SPA script replays.
    window.__znAdminLogoutPending = window.__znAdminLogoutPending || false;

    function showLogoutError(message) {
        if (window.toastr && typeof toastr.error === 'function') {
            toastr.error(message || logoutErrorMessage);
            return;
        }

        alert(message || logoutErrorMessage);
    }

    function closeLogoutNotice() {
        if (window.toastr && typeof toastr.clear === 'function') {
            toastr.clear();
        }
    }

    function setLogoutConfirmState(disabled) {
        $('#confirmLogoutBtn, #cancelLogoutBtn').prop('disabled', disabled).toggleClass('disabled', disabled);
    }

    function runLogoutRequest() {
        if (window.__znAdminLogoutPending) return;
        window.__znAdminLogoutPending = true;
        setLogoutConfirmState(true);

        $.ajax({
            url: logoutUrl,
            type: 'POST',
            dataType: 'json',
            success: function (response) {
                if (response && response.status === 'success') {
                    // Authentication changes require a fresh document, including the header.
                    window.location.replace('/');
                    return;
                }

                window.__znAdminLogoutPending = false;
                setLogoutConfirmState(false);
                showLogoutError((response && response.message) ? response.message : logoutErrorMessage);
            },
            error: function () {
                window.__znAdminLogoutPending = false;
                setLogoutConfirmState(false);
                showLogoutError(logoutErrorMessage);
            }
        });
    }

    $(document)
        .off('click.sqLogout', '#logoutButton, [data-sq-logout]')
        .on('click.sqLogout', '#logoutButton, [data-sq-logout]', function (event) {
            event.preventDefault();
            event.stopPropagation();

            var confirmHtml = [
                '<div class=\"text-center\">',
                '<p class=\"mb-3\">' + logoutConfirmMessage + '</p>',
                '<button type=\"button\" id=\"confirmLogoutBtn\" class=\"btn btn-danger btn-sm me-2\">' + logoutConfirmButton + '</button>',
                '<button type=\"button\" id=\"cancelLogoutBtn\" class=\"btn btn-sm btn-secondary\">' + logoutCancelButton + '</button>',
                '</div>'
            ].join('');

            if (window.toastr && typeof toastr.info === 'function') {
                closeLogoutNotice();
                toastr.info(confirmHtml, '', {
                    closeButton: true,
                    timeOut: 0,
                    extendedTimeOut: 0,
                    tapToDismiss: false,
                    positionClass: 'toast-bottom-right',
                    escapeHtml: false
                });
                return;
            }

            if (window.confirm(logoutConfirmMessage)) {
                runLogoutRequest();
            }
        });

    $(document)
        .off('click.sqLogoutConfirm', '#confirmLogoutBtn')
        .on('click.sqLogoutConfirm', '#confirmLogoutBtn', function (event) {
            event.preventDefault();
            event.stopPropagation();
            runLogoutRequest();
        });

    $(document)
        .off('click.sqLogoutCancel', '#cancelLogoutBtn')
        .on('click.sqLogoutCancel', '#cancelLogoutBtn', function (event) {
            event.preventDefault();
            event.stopPropagation();
            closeLogoutNotice();
        });
});


</script>";





            if (in_array('status', $perms, true)) {
                $statusCheckUrl = json_encode(getControllers('Status', 'StatusCheckController'), JSON_HEX_TAG | JSON_UNESCAPED_SLASHES);
                $statusCheckDay = json_encode($permissionAccountId . ':' . date('Y-m-d'));
                echo <<<HTML
<script>
window.addEventListener('load', function () {
    var storageKey = 'zonely-admin-status-check';
    var checkDay = {$statusCheckDay};
    try {
        if (sessionStorage.getItem(storageKey) === checkDay) return;
    } catch (error) {}

    function runCheck() {
        fetch({$statusCheckUrl}, {redirect: 'error', priority: 'low'})
            .then(function (response) { return response.ok ? response.json() : null; })
            .then(function (result) {
                if (Array.isArray(result)) sessionStorage.setItem(storageKey, checkDay);
            })
            .catch(function () {});
    }

    if (typeof requestIdleCallback === 'function') {
        requestIdleCallback(runCheck, {timeout: 5000});
    } else {
        window.setTimeout(runCheck, 1500);
    }
}, {once: true});
</script>
HTML;
            }


            ?>

<?php
