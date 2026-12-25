<?php
if (!defined('__ROOT__')) exit;

$locale = function_exists('mvc_i18n_language_tag') ? mvc_i18n_language_tag() : 'tr-TR';
// The web-join rewrite sets internal routing arguments in place of the public query.
parse_str((string)parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_QUERY), $publicQuery);
$requestedLocale = $publicQuery['zsd_lang'] ?? null;
if (is_string($requestedLocale) && class_exists('ZonelySiteLocale')) {
    $locale = ZonelySiteLocale::locales()[$requestedLocale]['tag'] ?? $locale;
}
$catalog = json_decode((string)file_get_contents(__DIR__.'/messages.json'), true, flags: JSON_THROW_ON_ERROR);
$language = strtolower(substr($locale, 0, 2));
$messages = $catalog[$language] ?? $catalog['en'];
$escape = static fn($value): string => htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$text = static fn(string $key): string => $escape($messages[$key]);
$settings = is_array($getSettings ?? null) ? $getSettings : [];
$themeRoot = mvc_tpl_current_theme_root();
$clientTheme = strtolower(basename(str_replace('\\', '/', $themeRoot)));
$brand = trim((string)($settings['team'] ?? '')) ?: 'Zonely';
$logo = mvc_settings_asset_url($settings, 'logo', 'logoType', 'logo');
$address = trim((string)($settings['ingameServer'] ?? ''));
$dnsPattern = '/\A(?:[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\.)+[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\.?(?::(\d{1,5}))?\z/i';
$ipv6Pattern = '/\A\[([a-f0-9:.]+)\](?::(\d{1,5}))?\z/i';
$port = null;
if (preg_match($dnsPattern, $address, $match)) {
    $port = $match[1] ?? null;
} elseif (preg_match($ipv6Pattern, $address, $match) && filter_var($match[1], FILTER_VALIDATE_IP, FILTER_FLAG_IPV6)) {
    $port = $match[2] ?? null;
} else {
    $address = '';
}
if ($port !== null && ((int)$port < 1 || (int)$port > 65535)) $address = '';
$serverLabel = $address !== '' ? $address : $brand;
if (preg_match('/\A(?:play|mc|java|join)\.([a-z0-9-]+)\./i', $address, $name)) {
    $serverLabel = ucfirst($name[1]);
}
$beacon = 'https://beaconlauncher.r0binh00d.online/mc/chromium-client/';
$recommendedMods = 'visualclient,appleskin,zoomx_smooth,betterf3,shulkerboxtooltip,inventoryhud';
$defaultLaunch = $beacon.'#'.http_build_query(
    ['join' => $address, 'joinName' => $serverLabel, 'mods' => $recommendedMods], '', '&', PHP_QUERY_RFC3986
);
$assets = '/Files/Assets/web-join/';
$version = (string)filemtime(__ROOT__.$assets.'client.css');
$scriptVersion = (string)filemtime(__ROOT__.$assets.'client.js');
?>
<link rel="stylesheet" href="<?= $escape($assets.'client.css?v='.$version) ?>">
<main class="zwc" id="zwc-page" data-web-join lang="<?= $escape($locale) ?>" data-zwc-theme="<?= $escape($clientTheme) ?>"
      data-messages="<?= $escape(json_encode($messages, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR)) ?>"
      data-launcher="<?= $escape($beacon) ?>" data-mods="<?= $escape($recommendedMods) ?>">
    <div class="zwc-shell">
        <header class="zwc-heading">
            <?php if ($logo !== ''): ?><img src="<?= $escape($logo) ?>" width="144" height="48" alt="<?= $escape($brand) ?>"><?php endif; ?>
            <h1><?= $text('title') ?></h1>
        </header>

        <div class="zwc-columns">
            <section class="zwc-panel" aria-labelledby="zwc-connect">
                <h2 id="zwc-connect"><?= $text('connect') ?></h2>
                <div class="zwc-controls">
                    <label for="zwc-mode"><?= $text('client') ?></label>
                    <select id="zwc-mode" data-client-mode>
                        <option value="modded"><?= $text('modded') ?></option>
                        <option value="standard"><?= $text('standard') ?></option>
                    </select>
                    <label for="zwc-server"><?= $text('server') ?></label>
                    <select id="zwc-server" data-server-choice<?= $address === '' ? ' disabled' : '' ?>>
                        <option value="<?= $escape($address) ?>"><?= $address === '' ? $text('noServer') : $escape($serverLabel) ?></option>
                    </select>
                </div>

                <div class="zwc-server-card">
                    <div class="zwc-server-icon" aria-hidden="true"><img alt="" hidden data-server-icon></div>
                    <div class="zwc-server-meta">
                        <div class="zwc-server-line">
                            <strong data-server-name><?= $escape($serverLabel) ?></strong>
                            <span class="zwc-status" data-server-status="" role="status"><?= $address === '' ? $text('noServer') : $text('checking') ?></span>
                        </div>
                        <div class="zwc-motd" data-server-motd></div>
                        <span class="zwc-player-count" data-server-players></span>
                    </div>
                </div>
                <a class="zwc-launch" <?= $address === '' ? 'aria-disabled="true"' : 'href="'.$escape($defaultLaunch).'"' ?> target="_blank" rel="noopener noreferrer" data-launch>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 4.5v15l12-7.5z"/></svg>
                    <?= $text('launch') ?>
                </a>
            </section>

            <section class="zwc-panel zwc-guide" aria-labelledby="zwc-guide">
                <h2 id="zwc-guide"><?= $text('guide') ?></h2>
                <ol>
                    <li><strong><?= $text('step1Title') ?></strong><p><?= $text('step1') ?></p></li>
                    <li><strong><?= $text('step2Title') ?></strong><p><?= $text('step2') ?></p></li>
                </ol>
            </section>
        </div>
    </div>
</main>
<script src="<?= $escape($assets.'client.js?v='.$scriptVersion) ?>" defer></script>
