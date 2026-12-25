<?php

declare(strict_types=1);

namespace Zonely\MVC\Admin\Support;

use Zonely\MVC\Drawers\Core\DrawerKernel;

final class EditorPage
{
    private const EDITORS = [
        'main.shop.php' => [
            'create' => [null, 'products', null, '/admin/shop'],
            'edit' => ['product_update', 'products', 'products', '/admin/shop'],
            'copy' => ['product_copy', 'products', 'products', '/admin/shop'],
        ],
        'main.news.php' => [
            'create' => [null, 'broadcasts', null, '/admin/broadcasts'],
            'edit' => [null, 'broadcasts', 'broadcasts', '/admin/broadcasts'],
            'copy' => [null, 'broadcasts', 'broadcasts', '/admin/broadcasts'],
            'comments' => [null, 'broadcasts', 'broadcasts', '/admin/broadcasts'],
        ],
        'main.livesupports.php' => [
            'ticket' => ['support_update', 'support', 'supports', '/admin/supports'],
        ],
    ];

    public static function fromRequest(string $page): ?array
    {
        $uri = $_SERVER['REQUEST_URI'] ?? '';
        $path = rtrim((string) parse_url($uri, PHP_URL_PATH), '/');
        foreach (self::EDITORS[$page] ?? [] as $action => $editor) {
            [,, $table, $back] = $editor;
            $prefix = $back . '/' . $action;
            if ($table === null && $path === $prefix) {
                return [$editor, null, $page, $action];
            }
            if ($table !== null && str_starts_with($path, $prefix . '/')) {
                return [$editor, substr($path, strlen($prefix) + 1), $page, $action];
            }
        }

        parse_str((string) parse_url($uri, PHP_URL_QUERY), $query);
        $action = $query['editor'] ?? null;
        if (!is_string($action) || !isset(self::EDITORS[$page][$action])) {
            return null;
        }
        return [self::EDITORS[$page][$action], $query['id'] ?? null, $page, $action];
    }

    public static function renderProductCategory(string $action, ?string $id, array $context): bool
    {
        $accountId = (int) ($context['getAccount']['id'] ?? 0);
        if ($accountId <= 0 || \getMergedPermissionsCheck($accountId, 'products') !== 'true')
            return false;
        if (($action === 'category-create') !== ($id === null))
            return false;
        if ($id !== null) {
            $check = $context['db']->prepare('SELECT 1 FROM productcategories WHERE id = ?');
            $check->execute([$id]);
            if (!$check->fetchColumn())
                return false;
        }

        require_once dirname(__DIR__, 2) . '/Drawers/bootstrap.php';
        $drawer = match ($action) {
            'category-create' => 'product_categories',
            'category-edit' => 'product_categories_update',
            'category-copy' => 'product_categories_copy',
        };
        $previousGet = $_GET;
        if ($id !== null)
            $_GET['id'] = $id;
        try {
            $context = $context + $GLOBALS;
            $context['__drawer_scope'] = 'admin';
            $markup = DrawerKernel::instance()->renderer()->render($drawer, $context);
        } finally {
            $_GET = $previousGet;
        }

        $backLabel = htmlspecialchars(\mvc_i18n_label('ui_0da320eebcf9f5a8'), ENT_QUOTES, 'UTF-8');
        echo '<section class="ze-admin-editor-page ze-category-page" data-admin-category-editor data-editor-back="/admin/shop">';
        echo '<a class="btn btn-icon btn-light ze-editor-back" href="/admin/shop" aria-label="' . $backLabel . '"><i data-feather="arrow-left" aria-hidden="true"></i></a>';
        echo '<div data-ze-panel-modal-only="1">', $markup, '</div></section>';
        return true;
    }

    public static function render(array $editor, string $content, array $context): void
    {
        [[$drawer, $permission, $table, $back], $id, $page, $action] = $editor;
        $accountId = (int) ($context['getAccount']['id'] ?? 0);
        if ($accountId <= 0 || \getMergedPermissionsCheck($accountId, $permission) !== 'true') {
            \load('/404');
            return;
        }

        if ($table !== null) {
            if (!is_string($id) || !preg_match('/^[1-9][0-9]{0,17}$/D', $id)) {
                http_response_code(404);
                return;
            }
            $statement = $context['db']->prepare("SELECT 1 FROM {$table} WHERE id = ?");
            $statement->execute([$id]);
            if (!$statement->fetchColumn()) {
                http_response_code(404);
                return;
            }
        }

        $markup = '';
        if ($drawer !== null) {
            require_once dirname(__DIR__, 2) . '/Drawers/bootstrap.php';
            $previousGet = $_GET;
            $_GET['id'] = $id;
            try {
                $context += $GLOBALS;
                $context['__drawer_scope'] = 'admin';
                $context['zonelyStandaloneEditor'] = true;
                $markup = DrawerKernel::instance()->renderer()->render($drawer, $context);
            } finally {
                $_GET = $previousGet;
            }
        }

        printf('<section class="ze-admin-editor-page" data-admin-editor="%s" data-editor-back="%s" data-editor-id="%s">',
            $action, $back, $table !== null ? $id : '');
        $backLabel = str_starts_with(\mvc_i18n_language_tag(), 'tr')
            ? 'Geri'
            : \mvc_i18n_label('ui_0da320eebcf9f5a8');
        printf('<a class="btn btn-icon btn-light ze-editor-back" href="%s" aria-label="%s"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-left" aria-hidden="true"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg></a>',
            $back, htmlspecialchars($backLabel, ENT_QUOTES, 'UTF-8'));
        if ($page === 'main.shop.php') {
            extract($context, EXTR_SKIP);
            $zonelyShopEditor = $action;
            require $content;
        } elseif ($page === 'main.news.php' && $action !== 'comments') {
            extract($context, EXTR_SKIP);
            $zonelyBroadcastEditor = $action;
            $zonelyBroadcastEditorId = $id;
            require $content;
        }
        echo $markup, '</section>';
    }
}
