<?php
require_once __ROOT__ . '/Files/Middlewares/csrf/csrf.php';
$csrf = new \CSRF('csrf-sessions', 'csrf-token');
$backUrl = $back ?? '/admin/banneds?panel=bootstrap&current=1';
$methods = [
    1 => _('Normal Yasaklama'),
    2 => _('IP Yasaklama'),
    3 => _('HWID Yasaklama'),
    4 => _('Normal Susturma'),
    5 => _('IP Susturma'),
    6 => _('HWID Susturma'),
    7 => _('Normal Uyarı'),
    8 => _('IP Uyarısı'),
    9 => _('HWID Uyarısı'),
    10 => _('At'),
];
?>
<section class="ze-admin-editor-page" data-admin-editor="punishment-add" data-editor-back="<?= $e($backUrl) ?>">
    <a class="btn btn-icon btn-light ze-editor-back" href="<?= $e($backUrl) ?>" data-panel-link aria-label="<?= $e(_('Geri')) ?>">
        <i data-feather="arrow-left" aria-hidden="true"></i>
    </a>
    <form class="ze-punishment-form card" data-panel-user-operation data-return-url="<?= $e($backUrl) ?>"
        action="<?= $e(getControllers('Banneds', 'BannedsAddController')) ?>" method="post">
        <div class="card-header"><h1 class="card-title"><?= $e(_('Ceza Ver')) ?></h1></div>
        <div class="card-body d-grid gap-3">
            <div>
                <label class="form-label" for="za-punishment-user"><?= $e(_('Kullanıcı')) ?></label>
                <select class="form-select" id="za-punishment-user" data-panel-user-field
                    data-placeholder="<?= $e(_('Kullanıcı ara')) ?>" name="user" required><option value=""></option></select>
            </div>
            <div>
                <label class="form-label" for="za-punishment-reason"><?= $e(_('Engelleme İçeriği')) ?></label>
                <textarea class="form-control" id="za-punishment-reason" data-toggle="textEditor" name="bannedReason"></textarea>
            </div>
            <div>
                <label class="form-label" for="za-punishment-method"><?= $e(_('Yöntem')) ?></label>
                <select class="form-select" id="za-punishment-method" name="method">
                    <?php foreach ($methods as $code => $name): ?>
                        <option value="<?= $e($code) ?>"><?= $e($name) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="form-label" for="za-punishment-duration-status"><?= $e(_('Süre')) ?></label>
                <select class="form-select" id="za-punishment-duration-status" name="durationStatus"
                    data-zonely-duration-toggle="true">
                    <option value="0"><?= $e(_('Sınırsız')) ?></option>
                    <option value="1"><?= $e(_('Sınırlı')) ?></option>
                </select>
            </div>
            <div id="durationBlock" style="display:none">
                <label class="form-label" for="za-punishment-duration"><?= $e(_('Ceza Süresi')) ?></label>
                <input class="form-control" id="za-punishment-duration" name="duration" placeholder="10m">
            </div>
            <?= $csrf->input('insertBanneds') ?>
        </div>
        <div class="card-footer d-flex justify-content-end gap-2">
            <a class="btn btn-light" href="<?= $e($backUrl) ?>" data-panel-link><?= $e(_('İptal')) ?></a>
            <button type="submit" class="btn btn-light-danger"><?= $e(_('Kullanıcıyı Engelle')) ?></button>
        </div>
    </form>
</section>
