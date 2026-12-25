<details class="za-product-optional za-product-field-wide" data-skin-viewer
    data-loading="<?= $e(_('Önizleme yükleniyor…')) ?>"
    data-unavailable="<?= $e(_('3B önizleme yüklenemedi.')) ?>"
    data-source-needed="<?= $e(_('Önizleme için bir skin seçiniz.')) ?>">
    <summary><?= $e(_('3B Önizleme')) ?></summary>
    <div class="za-skin-stage" data-skin-canvas></div>
    <div class="za-skin-controls" data-skin-controls hidden>
        <button class="btn za-button-neutral btn-sm" type="button" data-skin-rotation aria-pressed="false"><?= $e(_('Döndür')) ?></button>
        <button class="btn za-button-neutral btn-sm" type="button" data-skin-walk aria-pressed="false"><?= $e(_('Yürüt')) ?></button>
    </div>
    <p class="za-status" role="status" data-skin-status></p>
</details>
