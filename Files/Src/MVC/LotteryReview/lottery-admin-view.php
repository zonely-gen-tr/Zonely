<?php
if (!defined('ZONELY_LOTTERY_REVIEW')) { http_response_code(404); exit; }

require_once __DIR__.'/lottery-admin-data.php';
$now = new DateTimeImmutable('now', new DateTimeZone('Europe/Istanbul'));
date_default_timezone_set($now->getTimezone()->getName());
$state = zonelyLotteryAdminState(zonelyLotteryAdminCatalog($now), $now);
$defaults = zonelyDemoLotterySettings($now);
$state['newDate'] = $now->modify('next sunday 21:00')->format('Y-m-d\TH:i');
$state['newDiscord'] = zonelyLotteryDiscordPublicSettings([]);
$servers = zonelyLotteryAdminServers();
$products = zonelyLotteryAdminProductChoices(zonelyLotteryAdminProducts());
$productCategoryNames = array_column($GLOBALS['demoData']['productcategories'] ?? [], 'name', 'id');
$productGroups = [];
foreach ($products as $id => $product) {
    $productGroups[$product['categoryId']][$id] = $product['name'];
}
$_SESSION['demo_lottery_admin_token'] ??= bin2hex(random_bytes(24));
$token = $e($_SESSION['demo_lottery_admin_token']);
$flash = $_SESSION['demo_lottery_admin_flash'] ?? null;
unset($_SESSION['demo_lottery_admin_flash']);
$serverOptions = static function () use ($servers, $e): void {
    foreach ($servers as $id => $name) echo '<option value="'.$e($id).'">'.$e($name).'</option>';
};

$t = static fn(string $label): string => $e(zonelyLotteryText($label));
?>
<div data-lottery-admin data-lottery-labels="<?= $e(json_encode(zonelyLotteryMessages(), JSON_UNESCAPED_UNICODE)) ?>" data-lottery-state="<?= $e(json_encode($state, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE)) ?>">
<div data-lottery-feedback class="alert<?= $flash ? ' alert-'.($flash['ok'] ? 'success' : 'danger') : '' ?>" role="status"<?= $flash ? '' : ' hidden' ?>><?= $e($flash['message'] ?? '') ?></div>
<div class="card shadow-sm" data-ze-group-catalog="[]">
    <div class="card-header align-items-center">
        <h3 class="card-title"><?= $t('Piyango') ?></h3>
        <div class="card-toolbar flex-row-fluid justify-content-end gap-5">
            <div class="ze-view-mode-switch" role="group" aria-label="<?= $t('Görünüm') ?>">
                <button type="button" class="ze-view-mode-btn is-active" data-ze-view="default"><?= $t('Varsayılan') ?></button>
                <button type="button" class="ze-view-mode-btn" data-ze-view="normal"><?= $t('Normal') ?></button>
            </div>
            <div class="d-flex align-items-center position-relative my-1 gap-3">
                <button type="button" class="btn btn-sm btn-light d-none" data-lottery-move-selected disabled><i data-feather="corner-up-right"></i><span><?= $t('Seçilenleri Taşı') ?></span></button>
                <button type="button" class="btn btn-sm btn-light ze-structure-button" data-lottery-route="ekle"><i data-feather="plus"></i><span><?= $t('Piyango Ekle') ?></span></button>
                <div>
                    <span class="svg-icon svg-icon-1 position-absolute ms-4 my-3"><i data-feather="search"></i></span>
                    <input type="search" id="lotteryDraws_arama" class="form-control form-control-solid ps-14" aria-label="<?= $t('Piyango ara') ?>" placeholder="<?= $t('Ara') ?>">
                </div>
            </div>
        </div>
    </div>
    <div class="card-body py-2">
            <table class="table table-row-bordered" id="lotteryDraws">
                <thead><tr class="text-gray-400 fw-bolder fs-7 text-uppercase">
                    <th><input type="checkbox" class="form-check-input" data-lottery-select-page aria-label="<?= $t('Bu sayfadaki piyangoları seç') ?>"></th>
                    <th><?= $t('Piyango') ?></th><th><?= $t('Sunucular') ?></th><th><?= $t('Durum') ?></th><th><?= $t('Kazanan') ?></th><th><?= $t('Tarih') ?></th><th data-ze-structured-omit><?= $t('İşlemler') ?></th>
                </tr></thead>
                <tbody></tbody>
            </table>
    </div>
</div>
<template data-lottery-table-row>
    <tr>
        <td><div class="form-check form-check-sm form-check-custom form-check-solid"><input type="checkbox" class="form-check-input selectRowCheckbox" data-lottery-check></div></td>
        <td class="fw-bolder"></td><td></td><td><span class="badge"></span></td><td></td><td></td>
        <td class="text-nowrap">
            <button type="button" class="btn btn-sm btn-light lottery-draw-edit" data-lottery-edit><?= $t('Düzenle') ?></button>
            <button type="button" class="btn btn-sm btn-light" data-lottery-move><?= $t('Taşı') ?></button>
        </td>
    </tr>
</template>

<form action="/admin/lottery" method="post" data-lottery-admin-form>
    <div id="drawer_lottery_edit" class="bg-white drawer drawer-end" data-zonely-drawer="true"
        data-zonely-drawer-activate="true"
        data-zonely-drawer-close="#drawer_lottery_edit_close" data-zonely-drawer-overlay="true"
        data-zonely-drawer-width="{default:'420px', 'md': '950px'}">
        <div class="card rounded-0 w-100">
            <div class="card-header align-items-center">
                <h3 class="card-title" data-drawer-title><?= $t('Piyango Ekle') ?></h3>
                <div class="card-toolbar">
                    <button type="button" class="btn btn-icon btn-active-light-primary" id="drawer_lottery_edit_close" data-zonely-drawer-dismiss="true" aria-label="<?= $t('Kapat') ?>">×</button>
                </div>
            </div>
            <div class="card-body overflow-auto">
                <input type="hidden" name="token" value="<?= $token ?>">
                <input type="hidden" name="drawId" value="0">
                <div class="row g-4">
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="draw-name"><?= $t('Piyango adı') ?></label>
                        <input class="form-control form-control-solid" id="draw-name" name="title" maxlength="90" required>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="draw-servers"><?= $t('Sunucular') ?></label>
                        <select id="draw-servers" class="form-select form-select-solid w-100" name="servers[]" multiple data-placeholder="<?= $t('Tüm sunucular') ?>"><?php $serverOptions(); ?></select>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="draw-date"><?= $t('Piyango tarihi') ?></label>
                        <input class="form-control form-control-solid" id="draw-date" name="endsAt" type="datetime-local" required>
                    </div>
                    <?php foreach (['winnerCount'=>['Kazanan adedi',12],'limit'=>['Oyuncu başına bilet limiti',100]] as $field => [$label, $max]): ?>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="draw-<?= $e($field) ?>"><?= $t($label) ?></label>
                            <input class="form-control form-control-solid" id="draw-<?= $e($field) ?>" type="number" name="<?= $e($field) ?>" min="1" max="<?= $max ?>" required value="<?= $e($defaults[$field]) ?>">
                        </div>
                    <?php endforeach; ?>
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="draw-ticket-mode"><?= $t('Bilet türü') ?></label>
                        <select id="draw-ticket-mode" name="ticketMode" class="form-select form-select-solid">
                            <option value="free"><?= $t('Ücretsiz') ?></option><option value="paid"><?= $t('Ücretli') ?></option>
                        </select>
                        <div class="mt-3" data-lottery-price hidden>
                            <label class="form-label" for="draw-price"><?= $t('Ücretli bilet (kredi)') ?></label>
                            <input class="form-control form-control-solid" id="draw-price" type="number" name="price" min="1" max="1000000" value="<?= ZONELY_DEMO_LOTTERY_TICKET_PRICE ?>" required disabled>
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="form-check form-switch">
                            <input class="form-check-input" id="draw-enabled" type="checkbox" name="enabled">
                            <label class="form-check-label" for="draw-enabled"><?= $t('Piyango açık') ?></label>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                            <h4 class="h5 mb-0"><?= $t('Ödüller') ?></h4>
                            <button type="button" class="btn btn-sm btn-light-primary" data-lottery-reward-add><?= $t('Ödül Ekle') ?></button>
                        </div>
                        <div class="d-flex flex-column gap-3" data-lottery-reward-list></div>
                        <template data-lottery-reward-template>
                            <div class="crate-reward-item rounded border p-4">
                                <div class="d-flex align-items-end gap-3 mb-3">
                                    <button type="button" class="btn btn-sm btn-icon btn-light crate-reward-handle" data-lottery-sort-handle aria-label="<?= $t('Ödülü taşı') ?>" title="<?= $t('Ödülü taşı') ?> (Alt + ↑/↓)"><i data-feather="menu"></i></button>
                                    <label class="flex-grow-1"><?= $t('Ödül türü') ?>
                                        <select class="form-select form-select-solid" data-reward-field="type">
                                            <option value="credit"><?= $t('Kredi') ?></option><option value="product"><?= $t('Ürün') ?></option><option value="command"><?= $t('Komut') ?></option>
                                        </select>
                                    </label>
                                    <button type="button" class="btn btn-sm btn-light-danger" data-lottery-reward-remove><?= $t('Kaldır') ?></button>
                                </div>
                                <div data-reward-when="credit">
                                    <label class="w-100"><?= $t('Kredi miktarı') ?><input type="number" min="1" max="1000000" class="form-control form-control-solid" data-reward-field="amount" value="100" required></label>
                                </div>
                                <div data-reward-when="product" hidden>
                                    <label class="w-100"><?= $t('Ürün seç') ?>
                                        <select class="form-select form-select-solid" data-reward-field="product" aria-label="<?= $t('Ürün seç') ?>" required>
                                            <option value=""><?= $t('Ürün seç') ?></option>
                                            <?php foreach ($productGroups as $groupId => $options): ?>
                                                <optgroup label="<?= $e($productCategoryNames[$groupId] ?? 'Kategorisiz') ?>">
                                                    <?php foreach ($options as $id => $name): ?>
                                                        <option value="<?= $e($id) ?>"><?= $e($name) ?></option>
                                                    <?php endforeach; ?>
                                                </optgroup>
                                            <?php endforeach; ?>
                                        </select>
                                    </label>
                                </div>
                                <div class="crate-reward-command-wrap mt-4" data-reward-when="command" hidden>
                                    <input type="hidden" data-reward-field="servers_json">
                                    <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
                                        <span class="fw-bold"><?= $t('Sunucu Komutları') ?></span>
                                        <button type="button" class="btn btn-sm btn-light-primary" data-crate-command-server-add><?= $t('Sunucu Ekle') ?></button>
                                    </div>
                                    <div class="crate-command-server-list d-flex flex-column gap-3"></div>
                                </div>
                            </div>
                        </template>
                    </div>
                    <div class="col-12">
                        <details class="border rounded-3" data-webhook-settings>
                            <summary class="d-flex justify-content-between align-items-center gap-2 p-3 fw-semibold list-unstyled">
                                <span><?= $t('Discord (isteğe bağlı)') ?></span>
                                <span data-webhook-chevron aria-hidden="true"><i data-feather="chevron-down"></i></span>
                            </summary>
                            <div class="px-3 pb-3">
                                <div class="row g-3">
                                    <?php foreach ([
                                        'announcement' => ['Sunucu duyuru kanalı', ['opening' => 'Piyango açılış mesajı', 'winner' => 'Kazanan mesajı']],
                                        'participant' => ['Katılım kanalı', ['participant' => 'Katılım mesajı']],
                                    ] as $channel => [$channelLabel, $messages]): ?>
                                        <div class="col-12">
                                            <fieldset class="rounded-3 border p-3 p-md-4 mb-0">
                                                <legend class="visually-hidden"><?= $t($channelLabel) ?></legend>
                                                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                                                    <div class="d-flex align-items-center gap-2 fw-semibold">
                                                        <span class="btn btn-icon btn-sm btn-light-primary pe-none" aria-hidden="true"><i data-feather="<?= $channel === 'announcement' ? 'bell' : 'users' ?>"></i></span>
                                                        <span><?= $t($channelLabel) ?></span>
                                                    </div>
                                                    <span class="badge badge-light-secondary" data-webhook-status="<?= $e($channel) ?>"><?= $t('Ayarlanmadı') ?></span>
                                                </div>
                                                <label class="form-label" for="discord-<?= $e($channel) ?>-url"><?= $t('Webhook adresi') ?></label>
                                                <input type="password" inputmode="url" autocapitalize="off" spellcheck="false" autocomplete="new-password" maxlength="220"
                                                    id="discord-<?= $e($channel) ?>-url" name="discord[<?= $e($channel) ?>Url]" class="form-control form-control-solid"
                                                    placeholder="https://discord.com/api/webhooks/…">
                                                <label class="form-check my-3" data-webhook-configured="<?= $e($channel) ?>" hidden>
                                                    <input type="checkbox" name="discord[<?= $e($channel) ?>Remove]" class="form-check-input">
                                                    <span class="form-check-label"><?= $t('Kayıtlı webhook’u kaldır') ?></span>
                                                </label>
                                                <div class="row g-3 mt-1">
                                                    <?php foreach ($messages as $event => $label): ?>
                                                        <div class="col-12<?= count($messages) > 1 ? ' col-lg-6' : '' ?>">
                                                            <label class="form-label" for="discord-template-<?= $e($event) ?>"><?= $t($label) ?></label>
                                                            <textarea class="form-control form-control-solid" rows="2" maxlength="500" data-zonely-editor="plain" data-webhook-template="<?= $e($event) ?>"
                                                                id="discord-template-<?= $e($event) ?>" name="discord[<?= $e($event) ?>]"></textarea>
                                                            <div class="form-control form-control-solid mt-2 border-start border-3 border-primary p-2">
                                                                <span class="small fw-semibold text-body-secondary"><?= $t('Önizleme') ?></span>
                                                                <output class="d-block small text-body text-break" for="discord-template-<?= $e($event) ?>" data-webhook-preview="<?= $e($event) ?>"></output>
                                                            </div>
                                                        </div>
                                                    <?php endforeach; ?>
                                                </div>
                                            </fieldset>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                                <div class="d-flex flex-wrap align-items-center gap-2 form-text mt-3">
                                    <span><?= $t('Kullanılabilir alanlar') ?></span>
                                    <?php foreach (['lottery', 'servers', 'player', 'ticket', 'prize', 'date', 'url'] as $placeholder): ?>
                                        <code class="badge badge-light text-body">{<?= $e($placeholder) ?>}</code>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </details>
                    </div>
                    <div class="col-12"><button type="submit" class="btn btn-primary"><?= $t('Kaydet') ?></button></div>
                </div>
            </div>
        </div>
    </div>
</form>

<template data-lottery-command-server>
    <div class="card crate-command-server-item">
        <div class="card-header border-0 d-flex justify-content-between align-items-center py-3">
            <div class="d-flex align-items-center gap-2">
                <button type="button" class="btn btn-sm btn-icon btn-light crate-command-server-handle" data-lottery-sort-handle aria-label="<?= $t('Sunucuyu taşı') ?>" title="<?= $t('Sunucuyu taşı') ?> (Alt + ↑/↓)"><i data-feather="menu"></i></button>
                <strong><?= $t('Sunucu') ?></strong>
            </div>
            <button type="button" class="btn btn-sm btn-light-danger" data-crate-command-server-remove><?= $t('Sunucuyu Kaldır') ?></button>
        </div>
        <div class="card-body pt-0">
            <label class="w-100 mb-3"><?= $t('Sunucu seç') ?>
                <select class="form-select crate-command-server-select" aria-label="<?= $t('Sunucu seç') ?>" required>
                    <option value=""><?= $t('Sunucu seç') ?></option><option value="0"><?= $t('Piyangonun sunucusu') ?></option><?php $serverOptions(); ?>
                </select>
            </label>
            <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                <span class="form-label mb-0"><?= $t('Komutlar') ?></span>
                <button type="button" class="btn btn-sm btn-light-primary" data-crate-command-add><?= $t('Komut Ekle') ?></button>
            </div>
            <ul class="list-group crate-command-list"></ul>
        </div>
    </div>
</template>
<template data-lottery-command-row>
    <li class="list-group-item d-flex flex-wrap gap-2 align-items-center crate-command-item">
        <button type="button" class="btn btn-sm btn-icon btn-light crate-command-handle" data-lottery-sort-handle aria-label="<?= $t('Komutu taşı') ?>" title="<?= $t('Komutu taşı') ?> (Alt + ↑/↓)"><i data-feather="menu"></i></button>
        <input type="text" class="form-control flex-fill w-auto crate-command-cmd" aria-label="<?= $t('Komut') ?>" placeholder="/give %player% diamond 1" maxlength="250" required>
        <input type="text" class="form-control flex-fill w-auto crate-command-desc" aria-label="<?= $t('Açıklama') ?>" placeholder="<?= $t('Açıklama') ?>" maxlength="160">
        <button type="button" class="btn btn-sm btn-light-danger" data-crate-command-remove><?= $t('Sil') ?></button>
    </li>
</template>

<div class="modal fade" id="lottery-move-dialog" tabindex="-1" aria-labelledby="lottery-move-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="/admin/lottery" method="post" class="modal-content" data-lottery-move-form>
            <div class="modal-header"><h4 id="lottery-move-title" class="modal-title"><?= $t('Piyangoları Taşı') ?></h4><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="<?= $t('Kapat') ?>"></button></div>
            <div class="modal-body">
                <input type="hidden" name="token" value="<?= $token ?>"><input type="hidden" name="operation" value="move">
                <div data-lottery-draw-ids></div>
                <label class="form-label" for="lottery-move-servers"><?= $t('Hedef sunucular') ?></label>
                <select id="lottery-move-servers" name="servers[]" class="form-select form-select-solid w-100" multiple data-placeholder="<?= $t('Tüm sunucular') ?>"><?php $serverOptions(); ?></select>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-primary"><?= $t('Taşı') ?></button></div>
        </form>
    </div>
</div>
</div>
<script src="/Files/Assets/lottery-review/admin.js?v=4" data-zonely-source="Scripts/Pages/main.lottery.php" defer></script>
