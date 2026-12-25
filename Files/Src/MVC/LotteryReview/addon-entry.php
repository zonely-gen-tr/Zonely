<?php

declare(strict_types=1);

if ((int) ($getAccount['id'] ?? 0) !== 1 ||
        !function_exists('mvc_request_domain') ||
        strtolower((string) mvc_request_domain()) !== 'themes.zonely.gen.tr') {
    return null;
}

$lotteryLocale = function_exists('mvc_i18n_language_tag') ? mvc_i18n_language_tag() : ($_SESSION['countryFlags'] ?? 'tr_TR');
$lotteryLocale = str_replace('-', '_', (string) $lotteryLocale);
$lotteryCopy = json_decode((string) file_get_contents(__DIR__ . '/module-copy.json'), true, 512, JSON_THROW_ON_ERROR);
$lotteryText = $lotteryCopy[$lotteryLocale] ?? $lotteryCopy['en_US'];

require_once __DIR__ . '/addon-status.php';

return [
    'type' => 'toggle',
    'id' => 'lottery',
    'slug' => 'lottery',
    'checked' => zonelyLotteryAddonInstalled(),
    'version' => '1.0.0',
    'icon' => 'tag',
    'category' => 'game',
    'label' => $lotteryText['title'],
    'description' => $lotteryText['summary'],
    'details' => $lotteryText['details'],
    'compatibility' => $lotteryText['core'],
    'docs_url' => $lotteryText['doc'],
    'docs_label' => $lotteryText['docsLabel'],
    'banner' => 'https://zonely.gen.tr/Files/Assets/img/modules/lottery-banner.webp',
    'settings_url' => '/admin/lottery',
    'developer' => 'Zonely',
];
