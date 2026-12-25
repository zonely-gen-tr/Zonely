<?php
require_once __ROOT__ . '/Files/Middlewares/csrf/csrf.php';
$creditCsrf = new \CSRF('csrf-sessions', 'csrf-token');
$currency = trim((string)($settings['cashName'] ?? '')) ?: \mvc_translate('Kredi');
?>
<section class="ze-admin-editor-page" data-admin-editor="credit-give" data-editor-back="<?= $e($back) ?>">
    <a class="btn btn-icon btn-light ze-editor-back" href="<?= $e($back) ?>" data-panel-link aria-label="<?= $e(\mvc_translate('Geri')) ?>">
        <i data-feather="arrow-left" aria-hidden="true"></i>
    </a>
    <form class="card" data-panel-user-operation data-panel-credit-give data-return-url="<?= $e($back) ?>"
        data-options-url="<?= $e(mvc_endpoint_url('admin_drawer_options_api')) ?>"
        action="<?= $e(getControllers('Credits', 'CreditsGiveController')) ?>" method="post">
        <div class="card-header"><h1 class="card-title"><?= $e(\mvc_translate('Kredi Ver')) ?></h1></div>
        <div class="card-body d-grid gap-3">
            <div>
                <label class="form-label" for="za-credit-user"><?= $e(\mvc_translate('Kullanıcı')) ?></label>
                <select class="form-select" id="za-credit-user" data-panel-user-field
                    data-placeholder="<?= $e(\mvc_translate('Kullanıcı ara')) ?>" name="user" required><option value=""></option></select>
            </div>
            <div>
                <label class="form-label" for="za-credit-price"><?= $e(\mvc_translate('Tutar')) ?></label>
                <div class="input-group">
                    <input class="form-control" id="za-credit-price" name="price" type="number" min="0.01" step="0.01" required>
                    <span class="input-group-text"><?= $e($currency) ?></span>
                </div>
            </div>
            <div class="form-check form-switch d-flex align-items-center gap-2">
                <input class="form-check-input" id="za-credit-earnings" name="earnings" type="checkbox" value="1">
                <label class="form-check-label" for="za-credit-earnings"><?= $e(\mvc_translate('Kazanç olarak kaydet')) ?></label>
            </div>
            <div>
                <label class="form-label" for="za-credit-api"><?= $e(\mvc_translate('Ödeme sağlayıcısı')) ?></label>
                <select class="form-select" id="za-credit-api" name="api"><option value=""><?= $e(\mvc_translate('Seçiniz')) ?></option></select>
            </div>
            <div>
                <label class="form-label" for="za-credit-type"><?= $e(\mvc_translate('Ödeme yöntemi')) ?></label>
                <select class="form-select" id="za-credit-type" name="type"><option value="2"><?= $e(\mvc_translate('Kredi kartı')) ?></option></select>
            </div>
            <p class="za-status mb-0" role="status" data-panel-credit-status></p>
            <?= $creditCsrf->input('giveCredit') ?>
        </div>
        <div class="card-footer d-flex justify-content-end gap-2">
            <a class="btn btn-light" href="<?= $e($back) ?>" data-panel-link><?= $e(\mvc_translate('İptal')) ?></a>
            <button type="submit" class="btn btn-primary"><?= $e(\mvc_translate('Gönder')) ?></button>
        </div>
    </form>
</section>
