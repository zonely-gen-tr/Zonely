<dialog class="za-image-library" data-image-library data-url="<?= $e(mvc_endpoint_url('imglibrary')) ?>"
    data-empty="<?= $e(\mvc_translate('Görsel bulunamadı.')) ?>" data-loading="<?= $e(\mvc_translate('Görseller yükleniyor…')) ?>"
    data-invalid="<?= $e(\mvc_translate('Bu görsel dosyası kullanılamıyor.')) ?>" aria-labelledby="za-image-library-title">
    <header class="za-image-library-header">
        <h2 id="za-image-library-title"><?= $e(\mvc_translate('Görsel Kütüphanesi')) ?></h2>
        <button type="button" class="btn za-icon-button" aria-label="<?= $e(\mvc_translate('Kapat')) ?>" data-image-close><?= $icon('close') ?></button>
    </header>
    <div class="za-image-library-body">
        <div class="nav nav-tabs za-product-tablist" role="group" aria-label="<?= $e(\mvc_translate('Görsel Kaynağı')) ?>">
            <button type="button" class="nav-link active" data-image-tab="library" aria-pressed="true"><?= $e(\mvc_translate('Tüm Görseller')) ?></button>
            <button type="button" class="nav-link" data-image-tab="upload" aria-pressed="false"><?= $e(\mvc_translate('Dosya Yükle')) ?></button>
        </div>
        <div data-image-library-list>
            <input type="search" class="form-control" data-image-search aria-label="<?= $e(\mvc_translate('Görsel ara')) ?>" placeholder="<?= $e(\mvc_translate('Görsel ara')) ?>">
            <div class="za-image-grid" data-image-grid></div>
        </div>
        <div class="za-image-upload" data-image-upload hidden>
            <label class="za-product-upload za-product-upload-pick" data-image-drop>
                <?= $icon('image') ?>
                <strong><?= $e(\mvc_translate('Görseli sürükleyin ya da dosya seçin')) ?></strong>
                <input class="visually-hidden" type="file" aria-label="<?= $e(\mvc_translate('Görsel dosyası seçin')) ?>" data-image-file>
            </label>
            <div class="za-image-edit-stage">
                <img data-image-preview width="128" height="128" alt="<?= $e(\mvc_translate('Seçilen görsel')) ?>" hidden>
            </div>
            <div class="d-flex flex-wrap gap-2" data-image-edit-actions hidden>
                <button type="button" class="btn za-button-neutral btn-sm" data-image-crop><?= $e(\mvc_translate('Kırp')) ?></button>
                <button type="button" class="btn za-button-neutral btn-sm" data-image-rotate hidden><?= $e(\mvc_translate('Döndür')) ?></button>
                <button type="button" class="btn za-button-neutral btn-sm" data-image-reset hidden><?= $e(\mvc_translate('Sıfırla')) ?></button>
            </div>
        </div>
        <p class="za-status m-0" role="status" data-image-status></p>
    </div>
    <footer class="za-image-library-footer">
        <button type="button" class="btn za-button-neutral" data-image-cancel><?= $e(\mvc_translate('Vazgeç')) ?></button>
        <button type="button" class="btn btn-primary" data-image-use disabled><?= $e(\mvc_translate('Görseli Kullan')) ?></button>
    </footer>
</dialog>
