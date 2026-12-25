<?php

declare(strict_types=1);

if (!defined('ZONELY_LOTTERY_REVIEW')) {
    http_response_code(404);
    exit;
}

require_once __DIR__ . '/lottery-data.php';
require_once __DIR__ . '/lottery-discord.php';

function zonelyLotteryAdminServers(): array
{
    $servers = [];
    foreach ($GLOBALS['demoData']['servers'] ?? [] as $row) {
        $servers[(int) $row['id']] = (string) ($row['name'] ?? $row['title'] ?? $row['id']);
    }
    return $servers;
}

function zonelyLotteryServerLabel(array $ids): string
{
    return $ids
        ? implode(', ', array_intersect_key(zonelyLotteryAdminServers(), array_flip($ids)))
        : zonelyLotteryText('Tüm sunucular');
}

function zonelyLotteryAdminProducts(): array
{
    $products = [];
    foreach ($GLOBALS['demoData']['products'] ?? [] as $row) {
        $options = json_decode((string) ($row['plugin_data'] ?? '[]'), true) ?: [];
        foreach ($options as $index => $option) {
            $name = trim((string) ($option['name'] ?? $row['name'] ?? ''));
            if ($name === '')
                continue;
            $products[(int) $row['id'] . ':' . $index] = [
                'name' => $name,
                'image' => $option['image'] ?? '',
                'productId' => (int) $row['id'],
            ];
        }
    }
    return $products;
}

function zonelyLotteryAdminProductChoices(array $variants): array
{
    $representatives = [];
    foreach ($variants as $variant) {
        $representatives[$variant['productId']] ??= $variant;
    }
    $products = [];
    foreach ($GLOBALS['demoData']['products'] ?? [] as $row) {
        $id = (int) $row['id'];
        $variant = $representatives[$id] ?? [];
        $name = trim((string) ($row['name'] ?? ''));
        $products[$id] = [
            'name' => $variant['name'] ?? ($name !== '' ? $name : '#' . $id),
            'image' => $variant['image'] ?? '',
            'categoryId' => (int) ($row['categoryID'] ?? 0),
        ];
    }
    return $products;
}

function zonelyLotteryAdminState(array $catalog, DateTimeImmutable $now): array
{
    $servers = zonelyLotteryAdminServers();
    $groups = [];
    foreach ([0 => zonelyLotteryText('Tüm sunucular')] + $servers as $id => $name) {
        $groups[] = ['id' => $id, 'name' => $name];
    }
    $draws = [];
    foreach ($catalog['draws'] as $id => $record) {
        $record['discord'] = zonelyLotteryDiscordPublicSettings($record['discord'] ?? []);
        unset($record['cover'], $record['category'], $record['categoryId']);
        $date = $now->setTimestamp($record['endsAt']);
        $record['id'] = $id;
        $record['dateInput'] = $date->format('Y-m-d\TH:i');
        $record['dateLabel'] = convertTime($date->format(DATE_ATOM), 1, true);
        $record['serverLabels'] = zonelyLotteryServerLabel($record['servers']);
        $record['status'] = !$record['enabled'] ? 'closed' : ($record['endsAt'] > $now->getTimestamp() ? 'open' : 'expired');
        $draws[] = $record;
    }
    return ['draws' => $draws, 'serverGroups' => $groups];
}

function zonelyLotteryAdminCatalog(DateTimeImmutable $now): array
{
    if ($connection = zonelyLotterySharedDb())
        return zonelyLotterySharedCatalog($connection);
    $catalog = ['draws' => $_SESSION['demo_lottery_catalog']['draws'] ?? []];
    $servers = zonelyLotteryAdminServers();
    foreach ($catalog['draws'] as $id => &$draw) {
        if (!empty($draw['free']) && !empty($draw['paid']) && in_array($id, [1, 2], true)) {
            unset($catalog['draws'][$id]);
            continue;
        }
        $draw['servers'] = array_values(array_intersect($draw['servers'] ?? [(int) ($draw['server'] ?? 0)], array_keys($servers)));
        $draw['server'] = $draw['servers'][0] ?? 0;
        unset($draw['category'], $draw['categoryId']);
    }
    unset($draw);
    return $catalog;
}

function zonelyLotteryAdminCoverPath(array $record, int $id = 1): string
{
    if (!isset($record['cover']))
        return '';
    return $record['cover']['library'] ?? ($id === 1 ? '/admin/lottery/site' : '/admin/lottery/site?id=' . $id);
}

function zonelyLotteryPublicPrizes(array $record): array
{
    $products = zonelyLotteryAdminProducts();
    $choices = zonelyLotteryAdminProductChoices($products);
    $prizes = [];
    foreach ($record['rewards'] ?? [] as $reward) {
        switch ($reward['type']) {
            case 'credit':
                $prizes[] = zonelyDemoLotteryCredit($reward['amount']);
                break;
            case 'product':
                $product = $products[$reward['product']] ?? $choices[$reward['product']] ?? null;
                if ($product) {
                    $prizes[] = ['name' => $product['name'], 'type' => zonelyLotteryText('Ürün')] + ($product['image'] ? ['image' => $product['image']] : ['icon' => 'package']);
                }
                break;
            case 'command':
                $prizes[] = ['name' => zonelyLotteryText('Oyun içi ödül'), 'type' => '', 'icon' => 'gift'];
                break;
        }
    }
    return $prizes;
}

function zonelyLotteryAdminServerIds($value): array
{
    $options = zonelyLotteryAdminServers();
    if (!is_array($value))
        throw new InvalidArgumentException('Sunucu seçimi geçersiz.');
    $ids = [];
    foreach ($value as $id) {
        if (!is_string($id) || !ctype_digit($id) || !isset($options[(int) $id])) {
            throw new InvalidArgumentException('Seçilen sunucu bulunamadı.');
        }
        $ids[(int) $id] = (int) $id;
    }
    return array_values($ids);
}
