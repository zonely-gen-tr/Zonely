<?php

declare(strict_types=1);

if (!defined('ZONELY_LOTTERY_REVIEW')) {
    http_response_code(404);
    exit;
}

function zonelyLotteryDiscordDefaults(): array
{
    return [
        'opening' => "{lottery} · {servers}\n{date} · {url}",
        'winner' => '{player} · {ticket} · {prize}',
        'participant' => '{player} · {lottery} · {ticket} · {servers}',
    ];
}

function zonelyLotteryDiscordPublicSettings(array $settings): array
{
    return [
        'announcementConfigured' => !empty($settings['announcementUrl']),
        'participantConfigured' => !empty($settings['participantUrl']),
        'templates' => ($settings['templates'] ?? []) + zonelyLotteryDiscordDefaults(),
    ];
}

function zonelyLotteryDiscordSettings($fields, array $previous): array
{
    if (!is_array($fields))
        throw new InvalidArgumentException('Discord ayarlarını kontrol et.');
    $settings = $previous;
    foreach (['announcement', 'participant'] as $channel) {
        $key = $channel . 'Url';
        $value = $fields[$key] ?? '';
        if (!is_string($value))
            throw new InvalidArgumentException('Geçerli bir Discord webhook adresi gir.');
        $value = trim($value);
        if (!empty($fields[$channel . 'Remove'])) {
            unset($settings[$key]);
        } elseif ($value !== '') {
            if (strlen($value) > 220 || !preg_match('~\Ahttps://discord\.com/api/(?:v10/)?webhooks/([0-9]{1,20})/[A-Za-z0-9_-]+\z~D', $value, $match)) {
                throw new InvalidArgumentException('Geçerli bir Discord webhook adresi gir.');
            }
            $settings[$key] = 'https://discord.com/api/webhooks/' . $match[1] . '/' . basename($value);
        }
    }
    if (isset($settings['announcementUrl'], $settings['participantUrl']) &&
            dirname($settings['announcementUrl']) === dirname($settings['participantUrl'])) {
        throw new InvalidArgumentException('Duyuru ve katılım için ayrı webhook adresleri kullan.');
    }
    foreach (zonelyLotteryDiscordDefaults() as $key => $fallback) {
        $template = $fields[$key] ?? ($previous['templates'][$key] ?? $fallback);
        if (!is_string($template) || !preg_match('~\A.{0,500}\z~usD', $template)) {
            throw new InvalidArgumentException('Discord mesajı en fazla 500 karakter olabilir.');
        }
        $settings['templates'][$key] = trim($template) ?: $fallback;
    }
    return $settings;
}

function zonelyLotteryDiscordQueuePreview(array $draw, string $event, array $values): void
{
    $settings = $draw['discord'] ?? [];
    $destination = $event === 'participant' ? 'participant' : 'announcement';
    if (empty($settings[$destination . 'Url']))
        return;
    $template = $settings['templates'][$event] ?? zonelyLotteryDiscordDefaults()[$event];
    $eventData = [
        'kind' => $event,
        'destination' => $destination,
        'message' => strtr($template, $values + ['{lottery}' => $draw['title'], '{url}' => '/lottery']),
        'allowed_mentions' => ['parse' => []],
    ];
    $queue = $_SESSION['demo_lottery_discord_queue'] ?? [];
    $queue[] = $eventData;
    $_SESSION['demo_lottery_discord_queue'] = array_slice($queue, -25);
}
