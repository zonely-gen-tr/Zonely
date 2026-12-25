<?php

declare(strict_types=1);

if (!defined('ZONELY_LOTTERY_REVIEW')) {
    http_response_code(404);
    exit;
}

require_once __DIR__ . '/lottery-admin-data.php';

$adminToken = $_SESSION['demo_lottery_admin_token'] ?? '';
if ($adminToken === '' || !is_string($_POST['token'] ?? null) || !hash_equals($adminToken, $_POST['token'])) {
    http_response_code(403);
    exit;
}

function lotteryAdminField(array $fields, string $key): string
{
    return is_scalar($fields[$key] ?? null) ? trim((string) $fields[$key]) : '';
}

function lotteryAdminInteger(array $fields, string $key, int $min, int $max = PHP_INT_MAX): ?int
{
    $result = filter_var(lotteryAdminField($fields, $key), FILTER_VALIDATE_INT, ['options' => ['min_range' => $min, 'max_range' => $max]]);
    return $result === false ? null : $result;
}

function lotteryAdminMove(array &$catalog, array $fields): void
{
    $ids = is_array($fields['draw_ids'] ?? null) ? $fields['draw_ids'] : [];
    $servers = zonelyLotteryAdminServerIds($fields['servers'] ?? []);
    if (!$ids) {
        throw new InvalidArgumentException('Taşınacak piyangoyu seç.');
    }
    foreach ($ids as $id) {
        if (!is_string($id) || !ctype_digit($id) || !isset($catalog['draws'][(int) $id])) {
            throw new InvalidArgumentException('Taşınacak piyango bulunamadı.');
        }
        $record = &$catalog['draws'][(int) $id];
        $record['servers'] = $servers;
        $record['server'] = $servers[0] ?? 0;
        unset($record);
    }
}

function lotteryAdminRewards(array $fields): array
{
    $submitted = $fields['rewards'] ?? [];
    if (!is_array($submitted) || count($submitted) > 12)
        throw new InvalidArgumentException('En fazla 12 ödül eklenebilir.');
    $products = zonelyLotteryAdminProducts();
    $productChoices = zonelyLotteryAdminProductChoices($products);
    $servers = zonelyLotteryAdminServers();
    $saved = [];
    foreach ($submitted as $reward) {
        if (!is_array($reward))
            throw new InvalidArgumentException('Ödül alanlarını kontrol et.');
        $type = lotteryAdminField($reward, 'type');
        switch ($type) {
            case 'credit':
                $amount = lotteryAdminInteger($reward, 'amount', 1, 1000000);
                if (!$amount)
                    throw new InvalidArgumentException('Kredi ödülünün miktarını gir.');
                $saved[] = ['type' => $type, 'amount' => $amount];
                break;
            case 'product':
                $product = lotteryAdminField($reward, 'product');
                if (!isset($products[$product]) && !isset($productChoices[$product]))
                    throw new InvalidArgumentException('Katalogdan bir ürün seç.');
                $saved[] = ['type' => $type, 'product' => $product];
                break;
            case 'command':
                $saved[] = ['type' => $type, 'servers' => lotteryAdminCommandServers($reward, $servers)];
                break;
            case '':
                break;
            default:
                throw new InvalidArgumentException('Ödül türü geçersiz.');
        }
    }
    return $saved;
}

function lotteryAdminCommandServers(array $reward, array $servers): array
{
    if (isset($reward['servers_json'])) {
        $groups = json_decode(lotteryAdminField($reward, 'servers_json'), true);
    } else {
        $lines = preg_split('/\R/u', lotteryAdminField($reward, 'commands')) ?: [];
        $groups = [['id' => lotteryAdminField($reward, 'server'), 'commands' => array_map(
            static fn(string $line): array => ['cmd' => $line], array_filter($lines, static fn(string $line): bool => trim($line) !== '')
        )]];
    }
    $error = 'Komut ödülü için her sunucuda en az bir geçerli komut gir.';
    if (!is_array($groups) || !$groups || count($groups) > count($servers) + 1)
        throw new InvalidArgumentException($error);
    $ordered = [];
    foreach ($groups as $group) {
        $id = is_array($group) ? lotteryAdminInteger($group, 'id', 0) : null;
        $rows = $group['commands'] ?? null;
        if ($id === null || ($id && !isset($servers[$id])) || !is_array($rows) || !$rows || count($rows) > 12) {
            throw new InvalidArgumentException($error);
        }
        $commands = [];
        foreach ($rows as $row) {
            $cmd = is_array($row) ? lotteryAdminField($row, 'cmd') : '';
            $desc = is_array($row) ? lotteryAdminField($row, 'desc') : '';
            if ($cmd === '' || strlen($cmd) > 250 || strlen($desc) > 400 || preg_match('/[\r\n]/', $cmd)) {
                throw new InvalidArgumentException($error);
            }
            $commands[] = ['cmd' => $cmd, 'desc' => $desc];
        }
        $ordered[] = ['id' => $id, 'commands' => $commands];
    }
    return $ordered;
}

$now = new DateTimeImmutable('now', new DateTimeZone('Europe/Istanbul'));
date_default_timezone_set($now->getTimezone()->getName());
$catalog = zonelyLotteryAdminCatalog($now);
$shared = zonelyLotterySharedDb();
$json = str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json');
$action = lotteryAdminField($_POST, 'operation') ?: 'save';
$message = 'Piyango kaydedildi.';
try {
    if ($action === 'move') {
        lotteryAdminMove($catalog, $_POST);
        if ($shared)
            zonelyLotterySharedMove($shared, $_POST['draw_ids'], zonelyLotteryAdminServerIds($_POST['servers'] ?? []));
        $message = 'Piyangolar taşındı.';
    } elseif ($action === 'save') {
        $id = lotteryAdminInteger($_POST, 'drawId', 0) ?? 0;
        $record = $catalog['draws'][$id] ?? [];
        $title = lotteryAdminField($_POST, 'title');
        $time = str_replace(' ', 'T', lotteryAdminField($_POST, 'endsAt'));
        $date = DateTimeImmutable::createFromFormat('!Y-m-d\TH:i', $time, $now->getTimezone());
        $winners = lotteryAdminInteger($_POST, 'winnerCount', 1, 12);
        $limit = lotteryAdminInteger($_POST, 'limit', 1, 100);
        $ticketMode = lotteryAdminField($_POST, 'ticketMode');
        $paid = $ticketMode === 'paid';
        $price = $paid ? lotteryAdminInteger($_POST, 'price', 1, 1000000) : ($record['price'] ?? ZONELY_DEMO_LOTTERY_TICKET_PRICE);
        if (($id && !$record) ||
                $title === '' ||
                strlen($title) > 200 ||
                !$date ||
                $date->format('Y-m-d\TH:i') !== $time ||
                !$winners ||
                !$limit ||
                !$price ||
                !in_array($ticketMode, ['free', 'paid'], true)) {
            throw new InvalidArgumentException('Piyango alanlarını kontrol et.');
        }
        $servers = zonelyLotteryAdminServerIds($_POST['servers'] ?? []);
        $rewards = lotteryAdminRewards($_POST);
        $discord = zonelyLotteryDiscordSettings($_POST['discord'] ?? [], $record['discord'] ?? []);
        $draw = [
            'title' => $title,
            'servers' => $servers,
            'server' => $servers[0] ?? 0,
            'endsAt' => $date->getTimestamp(),
            'winnerCount' => $winners,
            'limit' => $limit,
            'price' => $price,
            'enabled' => isset($_POST['enabled']),
            'free' => !$paid,
            'paid' => $paid,
            'cover' => $record['cover'] ?? null,
            'rewards' => $rewards,
            'discord' => $discord,
        ];
        if ($shared)
            $id = zonelyLotterySharedSave($shared, $id, $draw, $now);
        else
            $id = $id ?: max([0, ...array_keys($catalog['draws'])]) + 1;
        $catalog['draws'][$id] = $draw;
        if (!$shared && $draw['enabled'] && empty($record['enabled']) && $date > $now) {
            zonelyLotteryDiscordQueuePreview($draw, 'opening', [
                '{date}' => convertTime($date->format(DATE_ATOM), 1, true),
                '{servers}' => zonelyLotteryServerLabel($servers),
            ]);
        }
    } else {
        throw new InvalidArgumentException('İşlem desteklenmiyor.');
    }
    if ($shared)
        $catalog = zonelyLotterySharedCatalog($shared);
    else {
        $_SESSION['demo_lottery_catalog'] = $catalog;
    }
    $result = ['ok' => true, 'message' => zonelyLotteryText($message)];
    if ($json)
        $result['state'] = zonelyLotteryAdminState($catalog, $now);
} catch (InvalidArgumentException $error) {
    $result = ['ok' => false, 'message' => zonelyLotteryText($error->getMessage())];
}
if ($json) {
    http_response_code($result['ok'] ? 200 : 422);
    header('Content-Type: application/json; charset=UTF-8');
    header('Cache-Control: private, no-store');
    echo json_encode($result, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}
$_SESSION['demo_lottery_admin_flash'] = $result;
header('Location: /admin/lottery', true, 303);
