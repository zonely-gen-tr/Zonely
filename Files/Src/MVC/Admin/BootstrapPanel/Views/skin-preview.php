<details class="za-product-optional za-product-field-wide" data-skin-viewer
    data-loading="<?= $e(\mvc_translate('Önizleme yükleniyor…')) ?>"
    data-unavailable="<?= $e(\mvc_translate('3B önizleme yüklenemedi.')) ?>"
    data-source-needed="<?= $e(\mvc_translate('Önizleme için bir skin seçiniz.')) ?>">
    <summary><?= $e(\mvc_translate('3B Önizleme')) ?></summary>
    <div class="za-skin-stage" data-skin-canvas></div>
    <div class="za-skin-controls" data-skin-controls hidden>
        <button class="btn za-button-neutral btn-sm" type="button" data-skin-rotation aria-pressed="false"><?= $e(\mvc_translate('Döndür')) ?></button>
        <button class="btn za-button-neutral btn-sm" type="button" data-skin-walk aria-pressed="false"><?= $e(\mvc_translate('Yürüt')) ?></button>
    </div>
    <p class="za-status" role="status" data-skin-status></p>
</details>
