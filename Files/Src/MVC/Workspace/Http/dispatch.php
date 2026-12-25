<?php

require_once __DIR__ . '/../../I18n/Runtime.php';

if (!defined('ZONELY_WORKSPACE_RESPONSE_BUFFER_LEVEL')) {
    define('ZONELY_WORKSPACE_RESPONSE_BUFFER_LEVEL', ob_get_level());
    ob_start();
}
require_once dirname(__DIR__) . '/bootstrap.php';

use Zonely\MVC\Workspace\Core\JsonResponse;
use Zonely\MVC\Workspace\Core\Runtime;
use Zonely\MVC\Workspace\Security\RequestGuard;
use Zonely\MVC\Workspace\Services\FileWorkspaceService;
use Zonely\MVC\Workspace\Services\LanguageService;
use Zonely\MVC\Workspace\Services\ModuleService;
use Zonely\MVC\Workspace\Services\RouteFilterService;
use Zonely\MVC\Workspace\Services\SftpBridge;
use Zonely\MVC\Workspace\Services\ThemeService;
use Zonely\MVC\Workspace\Services\OfficialThemeService;
use Zonely\MVC\Workspace\Services\ThemeMarketplaceService;

$action = defined('ZONELY_WORKSPACE_ACTION') ? (string) ZONELY_WORKSPACE_ACTION : '';

try {
    $permission = 'templates';
    if ($action === 'bootstrap') {
        $scope = strtolower((string) ($_GET['scope'] ?? 'templates'));
        if ($scope === 'languages')
            $permission = 'languages';
        elseif ($scope === 'routefilters')
            $permission = 'routefilters';
        elseif ($scope === 'modules' || $scope === 'addons')
            $permission = 'addons';
    } elseif (strpos($action, 'language') !== false)
        $permission = 'languages';
    elseif (strpos($action, 'routefilter') !== false)
        $permission = 'routefilters';
    elseif (strpos($action, 'module') !== false)
        $permission = 'addons';
    elseif (strpos($action, 'file_') === 0) {
        $fileRoot = strtolower((string) ($_POST['root'] ?? $_GET['root'] ?? 'theme'));
        if ($fileRoot === 'languages')
            $permission = 'languages';
        elseif ($fileRoot === 'modules')
            $permission = 'addons';
    }
    Runtime::requirePermission($permission);
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
        RequestGuard::verify('workspace');
    }

    $workspaceDomain = strtolower((string) Runtime::domain());
    if (!function_exists('zonely_demo_domain')) {
        $__p2Unit = '@boot';
        require dirname(__DIR__, 4) . '/Controllers/ControllersAll.php';
    }
    $sandboxDemo = in_array($workspaceDomain, [\zonely_demo_domain(), 'www.' . \zonely_demo_domain()], true);
    $themeService = new ThemeService();
    $themeMarketplace = new ThemeMarketplaceService();
    $files = new FileWorkspaceService();
    $modules = new ModuleService();
    $languages = new LanguageService();
    $routeFilters = new RouteFilterService();
    $sftp = new SftpBridge();

    if (isset($_GET['catalog']) && in_array($action, ['themes_list', 'modules_list'], true)) {
        $op = (string) $_GET['catalog'];
        if ($sandboxDemo || (defined('ZONELY_PANEL_PREVIEW') && !in_array($op, ['state', 'refresh'], true))) {
            JsonResponse::error('Demo panelinde paylaşım kapalı.', 403);
        }
        JsonResponse::success(\Zonely\MVC\Workspace\Services\CommunityCatalog::route(
            $action === 'themes_list' ? 'theme' : 'module', $op, $themeService, $modules
        ));
    }
    $post = $_POST;
    $get = $_GET;
    $input = static function ($name, $default = '') use ($post, $get) {
        if (array_key_exists($name, $post))
            return $post[$name];
        if (array_key_exists($name, $get))
            return $get[$name];
        return $default;
    };
    $zipUpload = static function ($upload, $label) {
        if (!is_array($upload) || (int) ($upload['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            throw new RuntimeException($label . ' ZIP is required.');
        }
        $temporary = (string) ($upload['tmp_name'] ?? '');
        if ($temporary === '' || !is_uploaded_file($temporary)) {
            throw new RuntimeException($label . ' ZIP could not be verified.');
        }
        if (strtolower((string) pathinfo((string) ($upload['name'] ?? ''), PATHINFO_EXTENSION)) !== 'zip') {
            throw new RuntimeException($label . ' package must be a ZIP file.');
        }
        $size = max((int) ($upload['size'] ?? 0), (int) @filesize($temporary));
        if ($size < 1 || $size > 30 * 1024 * 1024) {
            throw new RuntimeException($label . ' ZIP cannot exceed 30 MB.');
        }
        return $temporary;
    };
    $releaseArchive = static function ($download) {
        if (isset($download['path']) && is_string($download['path'])) {
            @unlink($download['path']);
        }
        if (isset($download['lock']) && is_resource($download['lock'])) {
            @flock($download['lock'], LOCK_UN);
            @fclose($download['lock']);
        }
    };

    if ($sandboxDemo && in_array($action, array('theme_download', 'file_read', 'file_save', 'file_create', 'file_upload', 'file_delete', 'file_archive'), true)) {
        throw new RuntimeException(\mvc_i18n_label('ui_07f3c9ad62bc595a'));
    }

    switch ($action) {
        case 'bootstrap':
            JsonResponse::success(array(
                'csrf' => RequestGuard::token('workspace'),
                'domain' => Runtime::domain(),
                'sandboxDemo' => $sandboxDemo,
                'themes' => $themeMarketplace->enrichThemeList($themeService->listThemes()),
                'roots' => $files->roots((string) $input('theme', '')),
                'sftp' => $sftp->status(),
            ));
            break;
        case 'themes_list':
            $marketAction = strtolower(trim((string) $input('market_action', '')));
            if ($marketAction === '') {
                $list = $themeMarketplace->enrichThemeList($themeService->listThemes());
                if (!$sandboxDemo)
                    $list = (new OfficialThemeService())->append($list);
                JsonResponse::success($list);
                break;
            }
            $marketTheme = (string) $input('theme', $input('theme_id', ''));
            switch ($marketAction) {
                case 'preview':
                    $preview = $themeService->previewFile($marketTheme, (string) $input('mode', 'light'));
                    while (ob_get_level() > 0) {
                        @ob_end_clean();
                    }
                    header('Content-Type: ' . (string) $preview['mime']);
                    header('Content-Length: ' . (string) $preview['size']);
                    header('Cache-Control: private, max-age=300');
                    header('X-Content-Type-Options: nosniff');
                    readfile((string) $preview['path']);
                    exit;
                case 'detail':
                    JsonResponse::success($themeMarketplace->themeDetail($marketTheme, $themeService));
                    break 2;
                case 'update':
                    JsonResponse::success($themeMarketplace->updateTheme($marketTheme, $post, $_FILES, $themeService));
                    break 2;
                case 'remove_private':
                    if ($sandboxDemo || ($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
                        throw new RuntimeException(\mvc_i18n_label('ui_094bb72483dc8329'));
                    }
                    JsonResponse::success($themeMarketplace->removePrivateTheme($marketTheme, $themeService));
                    break 2;
                case 'unpublish':
                    JsonResponse::success($themeMarketplace->unpublish($marketTheme, $post, $themeService));
                    break 2;
                case 'acquire':
                    JsonResponse::success($themeMarketplace->acquire($marketTheme, $themeService));
                    break 2;
                case 'purchase':
                    JsonResponse::success($themeMarketplace->requestPurchase($marketTheme, $themeService));
                    break 2;
                case 'sales':
                    JsonResponse::success($themeMarketplace->sales($marketTheme, $themeService));
                    break 2;
                case 'grant_license':
                    JsonResponse::success($themeMarketplace->grantLicense($marketTheme, $post, $themeService));
                    break 2;
                case 'update_license':
                    JsonResponse::success($themeMarketplace->updateLicense($marketTheme, $post, $themeService));
                    break 2;
                case 'delete_license':
                    JsonResponse::success($themeMarketplace->deleteLicense($marketTheme, (string) $input('license_id', ''), $themeService));
                    break 2;
                case 'delete_licenses':
                    JsonResponse::success($themeMarketplace->deleteLicenses($marketTheme, $input('license_ids', array()), $themeService));
                    break 2;
                case 'renew':
                    JsonResponse::success($themeMarketplace->renew($marketTheme, $themeService));
                    break 2;
                case 'transfer':
                    JsonResponse::success($themeMarketplace->transfer($marketTheme, (string) $input('new_domain', ''), $themeService));
                    break 2;
                case 'releases':
                    JsonResponse::success($themeMarketplace->releases($marketTheme, $themeService));
                    break 2;
                case 'publish_release':
                    JsonResponse::success($themeMarketplace->publishRelease($marketTheme, $post, $_FILES, $themeService));
                    break 2;
                case 'delete_releases':
                    JsonResponse::success($themeMarketplace->deleteReleases($marketTheme, $input('release_ids', array()), $themeService));
                    break 2;
                case 'copyright_report':
                    JsonResponse::success($themeMarketplace->copyrightReport($marketTheme, $post, $themeService));
                    break 2;
                case 'integrity':
                    JsonResponse::success($themeMarketplace->integrityEvents($marketTheme, $themeService));
                    break 2;
                case 'block':
                    JsonResponse::success($themeMarketplace->blockTarget($marketTheme, $post, $themeService));
                    break 2;
                case 'unblock':
                    JsonResponse::success($themeMarketplace->unblockTargets($marketTheme, $input('block_ids', array()), $themeService));
                    break 2;
                case 'delete_integrity':
                    JsonResponse::success($themeMarketplace->deleteIntegrityEvents($marketTheme, $input('event_ids', array()), $themeService));
                    break 2;
                default:
                    throw new RuntimeException(\mvc_i18n_label('ui_4bc5efede4def0a6'));
            }
            break;
        case 'theme_select':
            if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST')
                JsonResponse::error('POST gerekli.', 405);
            $themeToSelect = $_POST['theme'] ?? '';
            if (!is_string($themeToSelect) || $themeToSelect === '' || $themeToSelect !== \Zonely\MVC\Workspace\Security\PathGuard::sanitizeSlug($themeToSelect, '')) {
                JsonResponse::error('Geçersiz tema.', 400);
            }
            $installed = !$sandboxDemo && (new OfficialThemeService())->installIfNeeded($themeToSelect);
            if (!$themeMarketplace->canUseTheme($themeToSelect, $themeService)) {
                throw new RuntimeException(\mvc_i18n_label('ui_36bd4451a1a1b6da'));
            }
            JsonResponse::success($themeService->select($themeToSelect) + ['installed' => $installed]);
            break;
        case 'theme_create':
            JsonResponse::success($themeService->create((string) $input('name'), (string) $input('base_theme', ''), array(
                'version' => (string) $input('version', ''),
                'author' => (string) $input('author'),
                'description' => (string) $input('description'),
                'public' => (bool) ((int) $input('public', 0)),
                'supports_light' => (bool) ((int) $input('supports_light', 1)),
                'supports_dark' => (bool) ((int) $input('supports_dark', 1)),
            )));
            break;
        case 'theme_upload':
            $themeZip = $zipUpload($_FILES['theme_zip'] ?? array(), 'Theme');
            $uploadMeta = array(
                'version' => (string) $input('version', ''),
                'author' => (string) $input('author'),
                'description' => (string) $input('description'),
            );
            foreach (array('public', 'supports_light', 'supports_dark') as $optionalBoolean) {
                $optionalValue = (string) $input($optionalBoolean, '');
                if ($optionalValue !== '')
                    $uploadMeta[$optionalBoolean] = (bool) ((int) $optionalValue);
            }
            JsonResponse::success($themeService->installZip($themeZip, (string) $input('name'), $uploadMeta));
            break;
        case 'theme_download':
            $downloadTheme = (string) $input('theme', $themeService->activeTheme());
            if (!$themeMarketplace->canDownload($downloadTheme, $themeService)) {
                throw new RuntimeException(\mvc_i18n_label('ui_b1caf8ce74c2cc4c'));
            }
            $download = $themeMarketplace->downloadTheme($downloadTheme, $themeService);
            while (ob_get_level() > 0) {
                @ob_end_clean();
            }
            header('Content-Type: application/zip');
            header('Content-Disposition: attachment; filename="' . str_replace('"', '', $download['name']) . '"');
            header('Content-Length: ' . (string) filesize($download['path']));
            header('Cache-Control: no-store, max-age=0');
            try {
                readfile($download['path']);
            } finally {
                $releaseArchive($download);
            }
            exit;
        case 'theme_delete':
            JsonResponse::success($themeService->delete((string) $input('theme')));
            break;
        case 'files_list':
            JsonResponse::success($files->listDirectory((string) $input('root', 'theme'), (string) $input('path'), (string) $input('theme')));
            break;
        case 'file_read':
            JsonResponse::success($files->readFile((string) $input('root'), (string) $input('path'), (string) $input('theme')));
            break;
        case 'file_save':
            JsonResponse::success($files->saveFile((string) $input('root'), (string) $input('path'), (string) $input('content'), (string) $input('hash'), (string) $input('theme')));
            break;
        case 'file_create':
            JsonResponse::success($files->createEntry((string) $input('root'), (string) $input('path'), (string) $input('type', 'file'), (string) $input('theme')));
            break;
        case 'file_upload':
            if (empty($_FILES['workspace_files']['tmp_name'])) {
                throw new RuntimeException('At least one file is required.');
            }
            $rawUploads = $_FILES['workspace_files'];
            $uploads = array();
            if (is_array($rawUploads['tmp_name'])) {
                foreach ($rawUploads['tmp_name'] as $index => $temporary) {
                    $uploads[] = array(
                        'name' => $rawUploads['name'][$index] ?? '',
                        'type' => $rawUploads['type'][$index] ?? '',
                        'tmp_name' => $temporary,
                        'error' => $rawUploads['error'][$index] ?? UPLOAD_ERR_NO_FILE,
                        'size' => $rawUploads['size'][$index] ?? 0,
                    );
                }
            } else {
                $uploads[] = $rawUploads;
            }

            if ((int) $input('archive', 0) === 1) {
                if (count($uploads) !== 1) {
                    throw new RuntimeException('Only one ZIP can be imported at a time.');
                }
                $upload = $uploads[0];
                if (empty($upload['tmp_name']) || !is_uploaded_file($upload['tmp_name'])) {
                    throw new RuntimeException('Uploaded ZIP could not be verified.');
                }
                if (strtolower((string) pathinfo((string) ($upload['name'] ?? ''), PATHINFO_EXTENSION)) !== 'zip') {
                    throw new RuntimeException('A ZIP file is required.');
                }
                JsonResponse::success($files->importArchive(
                    (string) $input('root', 'theme'),
                    (string) $input('path'),
                    $upload,
                    (string) $input('theme')
                ));
                break;
            }

            if (count($uploads) > 30) {
                throw new RuntimeException('A maximum of 30 files can be uploaded at once.');
            }
            $uploadBytes = 0;
            foreach ($uploads as $upload) {
                $uploadBytes += max((int) ($upload['size'] ?? 0), (int) @filesize((string) ($upload['tmp_name'] ?? '')));
            }
            if ($uploadBytes > 30 * 1024 * 1024) {
                throw new RuntimeException('The total upload cannot exceed 30 MB.');
            }
            $stored = array();
            foreach ($uploads as $upload) {
                if (empty($upload['tmp_name']) || !is_uploaded_file($upload['tmp_name'])) {
                    throw new RuntimeException('Uploaded file could not be verified.');
                }
                $stored[] = $files->uploadFile((string) $input('root'), (string) $input('path'), $upload, (string) $input('theme'));
            }
            JsonResponse::success(array('files' => $stored, 'count' => count($stored)));
            break;
        case 'file_delete':
            JsonResponse::success($files->deleteEntry((string) $input('root'), (string) $input('path'), (string) $input('theme')));
            break;
        case 'file_archive':
            $download = $files->exportArchive((string) $input('root', 'theme'), (string) $input('path'), (string) $input('theme'));
            while (ob_get_level() > 0) {
                @ob_end_clean();
            }
            header('Content-Type: application/zip');
            header('Content-Disposition: attachment; filename="' . str_replace('"', '', $download['name']) . '"');
            header('Content-Length: ' . (string) filesize($download['path']));
            header('Cache-Control: no-store, max-age=0');
            try {
                readfile($download['path']);
            } finally {
                $releaseArchive($download);
            }
            exit;
        case 'modules_list':
            JsonResponse::success($modules->listModules());
            break;
        case 'module_upload':
            $moduleZip = $zipUpload($_FILES['module_zip'] ?? array(), 'Module');
            JsonResponse::success($modules->install($moduleZip, (bool) ((int) $input('apply', 1)), (string) $input('theme')));
            break;
        case 'module_apply':
            JsonResponse::success($modules->apply((string) $input('module'), (string) $input('theme')));
            break;
        case 'module_disable':
            JsonResponse::success($modules->disable((string) $input('module')));
            break;
        case 'module_remove':
            JsonResponse::success($modules->remove((string) $input('module')));
            break;
        case 'languages_list':
            JsonResponse::success($languages->listLanguages());
            break;
        case 'language_create':
            JsonResponse::success($languages->create((string) $input('name'), (string) $input('flag')));
            break;
        case 'language_toggle':
            JsonResponse::success($languages->toggle((int) $input('id'), (bool) ((int) $input('status'))));
            break;
        case 'language_default':
            JsonResponse::success($languages->setDefault((int) $input('id')));
            break;
        case 'language_compile':
            JsonResponse::success($languages->compileLanguage((string) $input('name')));
            break;
        case 'language_delete':
            $ids = $input('ids', array());
            if (!is_array($ids))
                $ids = explode(',', (string) $ids);
            JsonResponse::success($languages->delete($ids));
            break;
        case 'language_reorder':
            $ids = $input('ids', array());
            if (!is_array($ids))
                $ids = explode(',', (string) $ids);
            JsonResponse::success($languages->reorder($ids));
            break;
        case 'language_translate':
            JsonResponse::success($languages->translateOffline((int) $input('id')));
            break;
        case 'routefilters_list':
            JsonResponse::success($routeFilters->listFilters((string) $input('search')));
            break;
        case 'routefilters_add':
            JsonResponse::success($routeFilters->add((string) $input('last_url'), (string) $input('new_url')));
            break;
        case 'routefilters_update':
            JsonResponse::success($routeFilters->update((int) $input('id'), (string) $input('last_url'), (string) $input('new_url')));
            break;
        case 'routefilters_delete':
            $ids = $input('ids', array());
            if (!is_array($ids))
                $ids = array_filter(array_map('trim', explode(',', (string) $ids)));
            JsonResponse::success($routeFilters->delete($ids));
            break;
        case 'routefilters_reorder':
            $ids = $input('ids', array());
            if (!is_array($ids))
                $ids = array_filter(array_map('trim', explode(',', (string) $ids)));
            JsonResponse::success($routeFilters->reorder($ids));
            break;
        default:
            JsonResponse::error('Workspace endpoint not found.', 404);
    }
} catch (Throwable $e) {
    JsonResponse::error($e->getMessage(), 400);
}
