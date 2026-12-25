<?php

declare(strict_types=1);

namespace Zonely\MVC\Admin\Support;

use Zonely\MVC\Drawers\Core\DrawerKernel;

final class PreparedPanels
{
    private const PAGES = [
        'main.shop.php' => ['categoriesButton', 'product_categories', 'products'],
        'main.auctions.php' => ['auctionsButton', 'auction_servers', 'auctions'],
    ];

    public static function hasPanels(string $page): bool
    {
        return isset(self::PAGES[$page]);
    }

    public static function render(string $page, string $markup, array $context): string
    {
        [$trigger, $drawer, $permission] = self::PAGES[$page];
        if (!preg_match('~\bid\s*=\s*(["\'])' . preg_quote($trigger, '~') . '\1~', $markup))
            return '';
        $accountId = (int) ($context['getAccount']['id'] ?? 0);
        if ($accountId <= 0 || \getMergedPermissionsCheck($accountId, $permission) !== 'true')
            return '';

        try {
            require_once dirname(__DIR__, 2) . '/Drawers/bootstrap.php';
            $context += $GLOBALS;
            $context['__drawer_scope'] = 'admin';
            $context['csrf'] = $GLOBALS['csrf'] ?? null;
            $rendered = DrawerKernel::instance()->renderer()->render($drawer, $context);
            return trim($rendered) === '' ? '' : '<template data-zonely-prepared-panel="' . $trigger . '">' . $rendered . '</template>';
        } catch (\Throwable $error) {
            error_log('[Zonely Admin] Could not prepare drawer ' . $drawer . ': ' . get_class($error));
            return '';
        }
    }
}
