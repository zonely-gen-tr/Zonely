<?php
use Zonely\MVC\Admin\BootstrapPanel\ProductEditor;

[$controller, $scope, $heading] = ProductEditor::CATEGORY_ACTIONS[$productAction];
$isNew = $productAction === 'kategori-ekle';
$editing = $productAction === 'kategori-duzenle';
$gui = ProductEditor::json($category['gui'] ?? null);
$mainPage = '/admin/shop?panel=bootstrap';
$cover = '';
$imageId = (string)($category['image_id'] ?? '');
$extension = (string)($category['image_type'] ?? '');
if (preg_match('/^[A-Za-z0-9_-]+$/D', $imageId) && preg_match('/^[A-Za-z0-9]+$/D', $extension)) {
    $name = $imageId . '.' . $extension;
    $cover = !empty($GLOBALS['__ZONELY_LOCAL_PREVIEW__']) && str_starts_with($name, 'preview-')
        ? getControllers('Products', 'ProductGalleryPreview') . '&image=' . $name
        : '/Files/Assets/img/store/categories/' . $name;
}
?>
<section class="card za-product-form" data-product-editor
    data-list-url="<?= $e($mainPage) ?>" data-return-view="categories"
    data-success="<?= $e(\mvc_translate('Kategori kaydedildi.')) ?>"
    data-saving="<?= $e(\mvc_translate('Kategori kaydediliyor…')) ?>"
    data-rich-error="<?= $e(\mvc_translate('Editör yüklenemedi. Metin alanından devam edebilirsiniz.')) ?>"
    data-library-label="<?= $e(\mvc_translate('Kütüphaneden Görsel Ekle')) ?>"
    data-gallery-url="<?= $e(getControllers('Products', 'ProductsImageUploadController')) ?>"
    data-gallery-preview="<?= !empty($GLOBALS['__ZONELY_LOCAL_PREVIEW__']) ? $e(getControllers('Products', 'ProductGalleryPreview') . '&image=') : '' ?>"
    data-gallery-invalid="<?= $e(\mvc_translate('JPG, PNG, GIF veya WebP görseli seçin.')) ?>"
    data-tabs-label="<?= $e(\mvc_translate('Kategori düzenleme sekmeleri')) ?>">
    <header class="card-header za-card-head">
        <h1><?= $e(\mvc_translate($heading)) ?></h1>
        <a class="btn za-button-neutral" href="<?= $e($mainPage . '&gorunum=kategoriler') ?>" data-panel-link data-product-back><?= $e(\mvc_translate('Kategorilere Dön')) ?></a>
    </header>
    <?php if (!$isNew && !$category): ?>
        <p class="za-product-form-body mb-0" role="status"><?= $e(\mvc_translate('Kategori bulunamadı.')) ?></p>
    <?php else: ?>
        <form action="<?= $e(getControllers('Products', $controller)) ?>" method="post" enctype="multipart/form-data" data-product-save-form>
            <?= $productsCsrf->input($scope) ?>
            <?php if ($editing): ?><input type="hidden" name="id" value="<?= $categoryId ?>"><?php endif; ?>
            <div class="za-product-form-body" data-product-tabbed>
                <section class="za-product-section" data-product-tab="general">
                    <h2><?= $e(\mvc_translate('Genel')) ?></h2>
                    <div class="za-product-form-grid">
                        <label class="za-product-field">
                            <span><?= $e(\mvc_translate('Kategori Adı')) ?></span>
                            <input class="form-control" name="name" maxlength="180" required value="<?= $e($category['name'] ?? '') ?>">
                        </label>
                        <label class="za-product-field">
                            <span><?= $e(\mvc_translate('Üst Kategori')) ?></span>
                            <select class="form-select" name="categoryID">
                                <option value="0"><?= $e(\mvc_translate('Yok')) ?></option>
                                <?php foreach ($categoryOptions as $id => $label): ?>
                                    <option value="<?= $id ?>" <?= (int)($category['parentID'] ?? 0) === $id ? 'selected' : '' ?>><?= $e($label) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </label>
                        <label class="za-product-field">
                            <span><?= $e(\mvc_translate('İçerik')) ?></span>
                            <textarea class="form-control" name="content" rows="5" required data-product-rich><?= $e(html_entity_decode((string)($category['content'] ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')) ?></textarea>
                        </label>
                        <label class="za-product-field">
                            <span><?= $e(\mvc_translate('Kategori Görseli')) ?></span>
                            <input class="form-control" type="file" name="image" accept="image/*" aria-label="<?= $e(\mvc_translate('Kategori Görseli')) ?>" data-product-cover-input <?= $editing ? '' : 'required' ?>>
                            <button type="button" class="btn za-button-neutral btn-sm za-image-library-trigger" data-image-library-open><?= $icon('image') ?> <?= $e(\mvc_translate('Kütüphaneden Seç')) ?></button>
                        </label>
                        <img class="za-product-cover" width="60" height="60" <?= $cover ? 'src="' . $e($cover) . '"' : 'hidden' ?> alt="<?= $e(\mvc_translate('Kategori görseli')) ?>" data-product-cover-preview>
                    </div>
                </section>
                <section class="za-product-section" data-product-tab="gui" data-category-gui>
                    <h2><?= $e(\mvc_translate('GUI')) ?></h2>
                    <div class="form-check form-switch mb-3">
                        <label class="form-check-label">
                            <input class="form-check-input" type="checkbox" name="zonely[showInGame]" value="1" <?= !empty($gui['showInGame']) ? 'checked' : '' ?>>
                            <?= $e(\mvc_translate('Oyunda göster')) ?>
                        </label>
                    </div>
                    <div class="za-product-form-grid" data-category-gui-fields>
                        <label class="za-product-field"><span><?= $e(\mvc_translate('Başlık')) ?></span><input class="form-control" name="zonely[title]" value="<?= $e($gui['title'] ?? '') ?>"></label>
                        <label class="za-product-field"><span><?= $e(\mvc_translate('Açıklama')) ?></span><textarea class="form-control" name="zonely[description]" rows="3"><?= $e($gui['description'] ?? '') ?></textarea></label>
                        <label class="za-product-field"><span><?= $e(\mvc_translate('Simge')) ?></span><input class="form-control" name="zonely[icon]" list="za-category-icons" value="<?= $e($gui['icon'] ?? '') ?>" data-category-icon></label>
                        <datalist id="za-category-icons"></datalist>
                        <label class="za-product-field"><span><?= $e(\mvc_translate('Model ID')) ?></span><input class="form-control" name="zonely[modelId]" value="<?= $e($gui['modelId'] ?? '') ?>"></label>
                    </div>
                </section>
                <p class="za-status" role="status" data-product-save-status></p>
            </div>
            <footer class="card-footer za-product-form-footer"><button class="btn btn-primary" type="submit"><?= $e(\mvc_translate('Kaydet')) ?></button></footer>
        </form>
        <?php require __DIR__ . '/image-library.php'; ?>
    <?php endif; ?>
</section>
