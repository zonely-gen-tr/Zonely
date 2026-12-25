<?php
use Zonely\MVC\Services\DiscordMirrorI18n;

if (!isset($linked, $csrf)) { http_response_code(404); exit; }
$assets = '/Files/Src/MVC/Views/DiscordMirror';
$escape = static fn($value) => htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$feather = static fn(string $name): string => '<svg class="feather" aria-hidden="true" focusable="false" viewBox="0 0 24 24"><use href="'
    . $assets . '/feather.svg#' . $name . '"></use></svg>';
?>
<!doctype html>
<html lang="<?= DiscordMirrorI18n::locale() ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= DiscordMirrorI18n::escaped('title') ?></title>
    <link rel="stylesheet" href="<?= $assets ?>/chat.css">
    <?php if ($linked): ?><script defer src="<?= $assets ?>/chat.js?v=2"></script><?php endif; ?>
</head>
<body>
<header class="topbar">
    <a class="back" href="/"><?= $feather('arrow-left') ?> <?= DiscordMirrorI18n::escaped('back') ?></a>
    <span class="app-title"><?= DiscordMirrorI18n::escaped('title') ?></span>
    <a class="top-settings" href="/profile/linked-accounts"><?= DiscordMirrorI18n::escaped('linked_accounts') ?></a>
</header>
<?php if (!$linked): ?>
<main class="link-state">
    <h1><?= DiscordMirrorI18n::escaped('link_account') ?></h1>
    <p><?= DiscordMirrorI18n::escaped('link_detail') ?></p>
    <a class="primary" href="/profile/linked-accounts"><?= DiscordMirrorI18n::escaped('open_linked_accounts') ?></a>
</main>
<?php else: ?>
<main class="workspace" data-api="/Files/Src/MVC/Http/Endpoints/discord-mirror.php" data-csrf="<?= $escape($csrf) ?>" data-icon-sprite="<?= $assets ?>/feather.svg"
      data-copy="<?= DiscordMirrorI18n::client(['connect_error', 'member', 'no_messages', 'threads', 'no_threads',
          'opening_channel', 'loading_messages', 'sending', 'retry_ready', 'no_channels']) ?>">
    <aside class="channels" id="discord-channels" aria-label="<?= DiscordMirrorI18n::escaped('channels') ?>">
        <div class="server">
            <span class="server-icon" data-server-icon aria-hidden="true"><?= $feather('message-circle') ?></span>
            <div><small><?= DiscordMirrorI18n::escaped('server') ?></small><strong data-server-name><?= DiscordMirrorI18n::escaped('loading_channels') ?></strong></div>
        </div>
        <nav class="channel-list" data-channels></nav>
    </aside>
    <section class="conversation" aria-label="<?= DiscordMirrorI18n::escaped('chat') ?>">
        <header class="conversation-bar">
            <button class="channel-toggle" type="button" aria-controls="discord-channels" aria-expanded="false"><?= $feather('menu') ?> <?= DiscordMirrorI18n::escaped('channels') ?></button>
            <span class="channel-symbol" data-channel-symbol aria-hidden="true"><?= $feather('hash') ?></span>
            <h1 data-channel-name><?= DiscordMirrorI18n::escaped('choose_channel') ?></h1>
            <a class="discord-link" data-discord-link target="_blank" rel="noopener noreferrer" hidden><?= DiscordMirrorI18n::escaped('open_discord') ?> <?= $feather('external-link') ?></a>
        </header>
        <div class="timeline" data-timeline tabindex="0" aria-label="<?= DiscordMirrorI18n::escaped('history') ?>">
            <button class="older" type="button" data-older hidden><?= $feather('arrow-up') ?> <?= DiscordMirrorI18n::escaped('older') ?></button>
            <div class="messages" data-messages></div>
        </div>
        <div class="conversation-footer">
            <p class="state" data-state role="status" aria-live="polite"></p>
            <form class="composer" data-composer hidden>
                <label class="sr-only" for="discord-message"><?= DiscordMirrorI18n::escaped('message') ?></label>
                <textarea rows="1" maxlength="2000" id="discord-message" placeholder="<?= DiscordMirrorI18n::escaped('message_placeholder') ?>" required></textarea>
                <details class="emoji" data-emoji-menu><summary aria-label="<?= DiscordMirrorI18n::escaped('choose_emoji') ?>"><?= $feather('smile') ?></summary><div class="emoji-popover" data-emojis></div></details>
                <button class="primary" type="submit"><?= $feather('send') ?> <?= DiscordMirrorI18n::escaped('send') ?></button>
            </form>
        </div>
    </section>
</main>
<?php endif; ?>
</body>
</html>
