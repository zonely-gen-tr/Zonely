<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/Services/DiscordMirrorStore.php';

function zonelyLotteryAddonStore(): \Zonely\MVC\Services\DiscordMirrorStore
{
    return \Zonely\MVC\Services\DiscordMirrorStore::runtime();
}

function zonelyLotteryAddonInstalled(): bool
{
    return (zonelyLotteryAddonStore()->read('lottery-addon')['installed'] ?? false) === true;
}

function zonelyLotteryAddonSetInstalled(bool $installed): bool
{
    $store = zonelyLotteryAddonStore();
    return $store->locked('lottery-addon', static function () use ($store, $installed): bool {
        $store->write('lottery-addon', ['installed' => $installed]);
        return $installed;
    });
}

function zonelyLotteryAddonRequest(string $action, string $method): array
{
    if ($action !== 'status' && $action !== 'install')
        return [404, ['ok' => false]];
    $required = $action === 'status' ? 'GET' : 'POST';
    if ($method !== $required) {
        header('Allow: ' . $required);
        return [405, ['ok' => false]];
    }

    $csrf = $_SESSION['lottery_addon_csrf'] ??= bin2hex(random_bytes(24));
    if ($action === 'status') {
        return [200, ['ok' => true, 'data' => ['csrf' => $csrf, 'installed' => zonelyLotteryAddonInstalled()]]];
    }

    $raw = file_get_contents('php://input', false, null, 0, 4097);
    if ($raw === false || strlen($raw) > 4096)
        return [413, ['ok' => false]];
    $input = json_decode($raw, true);
    if (!is_string($input['csrf'] ?? null) || !hash_equals($csrf, $input['csrf']))
        return [403, ['ok' => false]];
    if (!is_bool($input['installed'] ?? null))
        return [422, ['ok' => false]];

    return [200, ['ok' => true, 'data' => ['installed' => zonelyLotteryAddonSetInstalled($input['installed'])]]];
}
