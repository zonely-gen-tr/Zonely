<?php
require_once __ROOT__ . '/Files/Middlewares/csrf/csrf.php';
$csrf = new \CSRF('csrf-sessions', 'csrf-token');
$backUrl = $back ?? '/admin/banneds?panel=bootstrap&current=1';
$methods = [
    1 => \mvc_translate('Normal Yasaklama'),
    2 => \mvc_translate('IP Yasaklama'),
    3 => \mvc_translate('HWID Yasaklama'),
    4 => \mvc_translate('Normal Susturma'),
    5 => \mvc_translate('IP Susturma'),
    6 => \mvc_translate('HWID Susturma'),
    7 => \mvc_translate('Normal Uyarı'),
    8 => \mvc_translate('IP Uyarısı'),
    9 => \mvc_translate('HWID Uyarısı'),
    10 => \mvc_translate('At'),
];
?>
<section class="ze-admin-editor-page" data-admin-editor="punishment-add" data-editor-back="<?= $e($backUrl) ?>">
    <a class="btn btn-icon btn-light ze-editor-back" href="<?= $e($backUrl) ?>" data-panel-link aria-label="<?= $e(\mvc_translate('Geri')) ?>">
        <i data-feather="arrow-left" aria-hidden="true"></i>
    </a>
    <form class="ze-punishment-form card" data-panel-user-operation data-return-url="<?= $e($backUrl) ?>"
        action="<?= $e(getControllers('Banneds', 'BannedsAddController')) ?>" method="post">
        <div class="card-header"><h1 class="card-title"><?= $e(\mvc_translate('Ceza Ver')) ?></h1></div>
        <div class="card-body d-grid gap-3">
            <div>
                <label class="form-label" for="za-punishment-user"><?= $e(\mvc_translate('Kullanıcı')) ?></label>
                <select class="form-select" id="za-punishment-user" data-panel-user-field
                    data-placeholder="<?= $e(\mvc_translate('Kullanıcı ara')) ?>" name="user" required><option value=""></option></select>
            </div>
            <div>
                <label class="form-label" for="za-punishment-reason"><?= $e(\mvc_translate('Engelleme İçeriği')) ?></label>
                <textarea class="form-control" id="za-punishment-reason" data-toggle="textEditor" name="bannedReason"></textarea>
            </div>
            <div>
                <label class="form-label" for="za-punishment-method"><?= $e(\mvc_translate('Yöntem')) ?></label>
                <select class="form-select" id="za-punishment-method" name="method">
                    <?php foreach ($methods as $code => $name): ?>
                        <option value="<?= $e($code) ?>"><?= $e($name) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="form-label" for="za-punishment-duration-status"><?= $e(\mvc_translate('Süre')) ?></label>
                <select class="form-select" id="za-punishment-duration-status" name="durationStatus"
                    data-zonely-duration-toggle="true">
                    <option value="0"><?= $e(\mvc_translate('Sınırsız')) ?></option>
                    <option value="1"><?= $e(\mvc_translate('Sınırlı')) ?></option>
                </select>
            </div>
            <div id="durationBlock" style="display:none">
                <label class="form-label" for="za-punishment-duration"><?= $e(\mvc_translate('Ceza Süresi')) ?></label>
                <input class="form-control" id="za-punishment-duration" name="duration" placeholder="10m">
            </div>
            <?= $csrf->input('insertBanneds') ?>
        </div>
        <div class="card-footer d-flex justify-content-end gap-2">
            <a class="btn btn-light" href="<?= $e($backUrl) ?>" data-panel-link><?= $e(\mvc_translate('İptal')) ?></a>
            <button type="submit" class="btn btn-light-danger"><?= $e(\mvc_translate('Kullanıcıyı Engelle')) ?></button>
        </div>
    </form>
</section>
