<?php

declare(strict_types=1);

if (!defined('ZONELY_LOTTERY_REVIEW')) {
    http_response_code(404);
    exit;
}

require_once __DIR__ . '/lottery-i18n.php';
require_once __DIR__ . '/lottery-shared.php';

const ZONELY_DEMO_LOTTERY_TICKET_LIMIT = 5;
const ZONELY_DEMO_LOTTERY_TICKET_PRICE = 25;

function zonelyDemoLotterySettings(DateTimeImmutable $now): array
{
    $settings = [];
    foreach (zonelyLotteryAdminCatalog($now)['draws'] as $id => $draw) {
        if (!$settings)
            $settings = $draw + ['reviewId' => $id];
        if ($draw['enabled'] && $draw['endsAt'] > $now->getTimestamp()) {
            $settings = $draw + ['reviewId' => $id];
            break;
        }
    }
    return $settings + [
        'title' => 'Piyango',
        'server' => 0,
        'endsAt' => $now->getTimestamp(),
        'winnerCount' => 3,
        'limit' => ZONELY_DEMO_LOTTERY_TICKET_LIMIT,
        'price' => ZONELY_DEMO_LOTTERY_TICKET_PRICE,
        'enabled' => false,
        'free' => false,
        'paid' => false,
    ];
}

function zonelyDemoLotteryLoggedIn(): bool
{
    return (int) ($GLOBALS['getAccount']['id'] ?? 0) === 1;
}

function zonelyDemoLotteryAvatar(): string
{
    return getUserAvatar($GLOBALS['getAccount']['id'] ?? 0);
}

function zonelyDemoLotteryNavigation(array $data): array
{
    if (!zonelyDemoLotterySettings(new DateTimeImmutable())['enabled']) {
        return $data;
    }
    $item = [
        'id' => '983140',
        'title' => zonelyLotteryText('Piyango'),
        'icon' => 'fas fa-ticket-alt',
        'link' => '/lottery',
        'target' => '_self',
        'menu_type' => 'link',
        'parent_id' => null,
        'row_order' => '5',
    ];
    foreach (['menus' => 'Sayfalar', 'footermenus' => 'Hızlı Erişim'] as $table => $group) {
        $rows = $data[$table] ?? [];
        if (in_array($item['link'], array_column($rows, 'link'), true)) {
            continue;
        }
        $entry = $item;
        foreach ($rows as $row) {
            if (empty($row['parent_id']) && $row['title'] === $group) {
                $entry['parent_id'] = $row['id'];
                break;
            }
        }
        $data[$table][] = $entry;
    }
    return $data;
}

function zonelyDemoLotteryCredit(int $amount): array
{
    if (!function_exists("p2_load_ZonelyPriceDisplay")) {
        $__p2Unit = "@boot";
        require dirname(__DIR__, 3) . "/Controllers/ControllersAll.php";
    }
    \p2_load_ZonelyPriceDisplay();
    require_once __ROOT__ . '/Files/Src/MVC/I18n/DisplayCurrency.php';
    $settings = $GLOBALS['getSettings'];
    $name = trim((string) ($settings['cashName'] ?? '')) ?: 'Kredi';
    $display = ZonelyDisplayCurrency::context();
    $value = number_format($amount * $display['rate'], zonelyPriceDisplayDecimals($settings), ',', '.');
    if (!zonelyHideCurrencySymbol($settings)) {
        $value = $display['code'] === 'TRY' ? $value . ' ' . $display['symbol'] : $display['symbol'] . ' ' . $value;
    }
    return ['name' => $value . ' ' . $name, 'type' => '', 'icon' => 'credit-card'];
}

function zonelyDemoLotteryState(DateTimeImmutable $now): array
{
    $round = zonelyDemoLotterySettings($now)['reviewId'] ?? null;
    $stored = $_SESSION['demo_lottery'] ?? [];
    if (array_key_exists('reviewId', $stored) && $stored['reviewId'] === $round)
        return $stored;

    return $_SESSION['demo_lottery'] = [
        'reviewId' => $round,
        'tickets' => [],
        'claimDay' => null,
        'balance' => 0,
        'token' => bin2hex(random_bytes(24)),
    ];
}

function zonelyDemoLotterySnapshot(array $state, DateTimeImmutable $now): array
{
    $settings = zonelyDemoLotterySettings($now);
    $avatar = zonelyDemoLotteryAvatar();
    $ends = $now->setTimestamp($settings['endsAt']);
    $loggedIn = zonelyDemoLotteryLoggedIn();
    $name = (string) ($GLOBALS['getAccount']['username'] ?? '');
    $tickets = [];
    $recentBuyers = [];
    foreach ($state['tickets'] as $ticket) {
        $date = convertTime($ticket['claimedAt'], 1, true);
        $tickets[] = ['number' => $ticket['number'], 'date' => $date];
        $recentBuyers[] = ['name' => $name, 'avatar' => $avatar, 'number' => $ticket['number'],
            'mode' => $ticket['mode'], 'date' => $date];
    }
    $open = $settings['enabled'] && $now < $ends;
    $hasRoom = count($tickets) < $settings['limit'];
    return [
        'endsAt' => $ends->format(DATE_ATOM),
        'endsLabel' => convertTime($ends->format(DATE_ATOM), 1, true),
        'now' => $now->format(DATE_ATOM),
        'open' => $open,
        'total' => count($tickets),
        'ticketLimit' => $settings['limit'],
        'loggedIn' => $loggedIn,
        'tickets' => $loggedIn ? $tickets : [],
        'recentBuyers' => array_slice(array_reverse($recentBuyers), 0, 25),
        'freeEnabled' => $settings['free'],
        'paidEnabled' => $settings['paid'],
        'claimAvailable' => $settings['free'] && $open && $hasRoom && $state['claimDay'] !== $now->format('Y-m-d'),
        'paidAvailable' => $settings['paid'] && $open && $hasRoom && $state['balance'] >= $settings['price'],
        'paidPrice' => $settings['price'],
        'paidPriceLabel' => zonelyDemoLotteryCredit($settings['price'])['name'],
        'balance' => $loggedIn ? $state['balance'] : null,
        'balanceLabel' => $loggedIn ? zonelyDemoLotteryCredit($state['balance'])['name'] : '',
        'token' => $loggedIn ? $state['token'] : null,
        'results' => [],
    ];
}
