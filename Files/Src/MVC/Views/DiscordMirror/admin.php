<?php
use Zonely\MVC\Services\DiscordMirrorI18n;

require_once dirname(__DIR__, 2) . '/Services/DiscordMirrorService.php';

if (!\Zonely\MVC\Services\DiscordMirrorService::canManage($GLOBALS['getAccount'] ?? [])) {
    http_response_code(403);
    echo '<div class="alert alert-danger">' . DiscordMirrorI18n::escaped('manage_settings') . '</div>';
    return;
}
$mirror = \Zonely\MVC\Services\DiscordMirrorService::runtime()->status();
if (!$mirror['installed']) {
    echo '<div class="alert alert-light">' . DiscordMirrorI18n::escaped('install_first') . '</div>';
    return;
}
$mirrorSetupOpen = $mirror['enabled'] || !$mirror['connected'];
$mirrorCsrf = $_SESSION['discord_mirror_csrf'] ??= bin2hex(random_bytes(24));
$mirrorEsc = static fn($value) => htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<div class="card shadow-sm" data-discord-mirror-admin>
    <div class="card-body">
        <form data-discord-mirror-form data-connected="<?= $mirror['connected'] ? '1' : '0' ?>"
              data-copy="<?= DiscordMirrorI18n::client(['saving', 'save_error', 'saved_token', 'connected', 'disabled']) ?>"
              method="post" action="/Files/Src/MVC/Http/Endpoints/discord-mirror.php?action=configure">
            <input type="hidden" name="csrf" value="<?= $mirrorEsc($mirrorCsrf) ?>">
            <table class="table table-row-bordered align-middle mb-0">
                <tbody class="fw-bold text-gray-600">
                    <tr>
                        <td class="col-5"><label for="discordMirrorEnabled"><?= DiscordMirrorI18n::escaped('enable') ?></label></td>
                        <td class="col-7 text-end">
                            <div class="form-check form-switch form-check-custom form-check-solid m-0 justify-content-end">
                                <input class="form-check-input" type="checkbox" id="discordMirrorEnabled" name="enabled" <?= $mirrorSetupOpen ? 'checked' : '' ?>>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="discordMirrorGuild"><?= DiscordMirrorI18n::escaped('guild_id') ?></label></td>
                        <td><input class="form-control form-control-solid" id="discordMirrorGuild" name="guild" inputmode="numeric" maxlength="20" pattern="[1-9][0-9]{14,19}" value="<?= $mirrorEsc($mirror['guild']) ?>"></td>
                    </tr>
                    <tr>
                        <td><label for="discordMirrorToken"><?= DiscordMirrorI18n::escaped('bot_token') ?></label></td>
                        <td>
                            <input class="form-control form-control-solid" id="discordMirrorToken" name="token" type="password" autocomplete="new-password" maxlength="282" aria-describedby="discordMirrorHelp" placeholder="<?= $mirror['connected'] ? DiscordMirrorI18n::escaped('saved_token') : '' ?>">
                            <small class="form-text fw-normal" id="discordMirrorHelp"><?= DiscordMirrorI18n::escaped('bot_help') ?></small>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="discordMirrorPosting" title="<?= DiscordMirrorI18n::escaped('webhook_permission') ?>"><?= DiscordMirrorI18n::escaped('webhook_posting') ?></label></td>
                        <td class="text-end">
                            <div class="form-check form-switch form-check-custom form-check-solid m-0 justify-content-end">
                                <input class="form-check-input" type="checkbox" id="discordMirrorPosting" name="posting" <?= $mirror['posting'] ? 'checked' : '' ?>>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="d-flex flex-wrap justify-content-end align-items-center gap-3 mt-4">
                <p class="text-muted mb-0 me-auto" data-discord-admin-state role="status" aria-live="polite"></p>
                <a class="btn btn-light" data-discord-open href="/discord" data-no-spa <?= $mirror['enabled'] ? '' : 'hidden' ?>><?= DiscordMirrorI18n::escaped('open_chat') ?></a>
                <button class="btn btn-primary" type="submit"><?= DiscordMirrorI18n::escaped('save') ?></button>
            </div>
        </form>
    </div>
    <script data-zonely-spa-replay="1" data-zonely-source="DiscordMirror"><?php readfile(__DIR__ . '/admin.js'); ?></script>
</div>
