<?php

declare(strict_types=1);

if (!defined('ZONELY_LOTTERY_REVIEW')) {
    http_response_code(404);
    exit;
}

function zonelyLotteryLanguage(): string
{
    return str_replace('_', '-', (string) ($_SESSION['demo_lottery_locale'] ?? $_SESSION['countryFlags'] ?? 'tr_TR'));
}

function zonelyLotteryMessages(): array
{
    static $catalog;
    $catalog ??= json_decode((string) file_get_contents(__DIR__ . '/lottery-locales.json'), true, flags: JSON_THROW_ON_ERROR);
    $key = substr(zonelyLotteryLanguage(), 0, 2);
    return array_combine($catalog['keys'], $catalog['locales'][$key] ?? $catalog['locales']['en']);
}

function zonelyLotteryText(string $message): string
{
    return zonelyLotteryMessages()[$message] ?? $message;
}
