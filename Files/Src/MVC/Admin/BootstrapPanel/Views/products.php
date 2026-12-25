<?php
$label = static fn (string $key): string => mvc_theme_text($key);
$columns = [
    'avatar' => $label('avatar'),
    'account' => $label('account'),
    'name' => $label('product'),
    'category' => $label('category'),
    'price' => $label('cost_alternate'),
    'stock' => $label('stock'),
    'date' => $label('publish_date'),
];
?>
<section data-product-catalog
    data-tree-url="<?= $e(getControllers('Products', 'ProductsHierarchyListController')) ?>"
    data-table-url="<?= $e(getControllers('Products', 'ProductsListController')) ?>"
    data-delete-url="<?= $e(getControllers('Products', 'ProductsDeleteSelectedController')) ?>"
    data-category-table-url="<?= $e(getControllers('Products', 'CategoriesListController')) ?>"
    data-category-delete-url="<?= $e(getControllers('Products', 'CategoriesDeleteSelectedController')) ?>"
    data-product-move-url="<?= $e(getControllers('Products', 'ProductsSetCategoryController')) ?>"
    data-category-move-url="<?= $e(getControllers('Products', 'CategoriesSetParentController')) ?>"
    data-product-order-url="<?= $e(getControllers('Products', 'ProductsReorderController')) ?>"
    data-category-order-url="<?= $e(getControllers('Products', 'CategoriesReorderController')) ?>"
    data-empty="<?= $e(\mvc_translate('Ürün bulunamadı.')) ?>"
    data-empty-categories="<?= $e(\mvc_translate('Kategori bulunamadı.')) ?>"
    data-uncategorized="<?= $e(\mvc_translate('Kategorisiz')) ?>"
    data-records="<?= $e(\mvc_translate('kayıt')) ?>"
    data-loading="<?= $e(\mvc_translate('Ürünler yükleniyor…')) ?>"
    data-selection="<?= $e(\mvc_translate('Ürün seç')) ?>"
    data-actions="<?= $e(\mvc_translate('Ürün işlemleri')) ?>"
    data-category-actions="<?= $e(\mvc_translate('Kategori işlemleri')) ?>"
    data-category-selection="<?= $e(\mvc_translate('Kategori seç')) ?>"
    data-category-empty="<?= $e(\mvc_translate('Üst kategori yok')) ?>"
    data-category-cycle="<?= $e(\mvc_translate('Kategori kendi alt kategorisine taşınamaz.')) ?>"
    data-moved="<?= $e(\mvc_translate('Taşıma tamamlandı.')) ?>"
    data-ordered="<?= $e(\mvc_translate('Sıralama kaydedildi.')) ?>"
    data-category-deleted="<?= $e(\mvc_translate('Seçilen kategoriler silindi.')) ?>"
    data-deleted="<?= $e(\mvc_translate('Seçilen ürünler silindi.')) ?>"
    data-missing="<?= $e(\mvc_translate('Ürün artık listede bulunmuyor.')) ?>">
    <div data-product-list>
    <header class="za-products-toolbar">
        <div class="btn-group za-products-views" role="group" aria-label="<?= $e(\mvc_translate('Ürün görünümü')) ?>">
            <button type="button" class="btn" data-product-view="tree" aria-pressed="true"><?= $e($label('default_alternate')) ?></button>
            <button type="button" class="btn" data-product-view="table" aria-pressed="false"><?= $e($label('admin_main_shop_message')) ?></button>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a class="btn za-button-neutral" href="/admin/shop?panel=bootstrap&amp;islem=kategori-ekle" data-panel-link data-panel-product-form><?= $icon('plus') ?> <?= $e(\mvc_translate('Kategori Ekle')) ?></a>
            <a class="btn za-button-neutral" href="/admin/shop?panel=bootstrap&amp;islem=ekle" data-panel-link data-panel-product-form><?= $icon('plus') ?> <?= $e(\mvc_translate('Ürün Ekle')) ?></a>
        </div>
    </header>
    <div class="card za-products-card">
        <header class="card-header za-card-head za-products-table-head" data-product-table-head hidden>
            <div class="btn-group za-products-views" role="group" aria-label="<?= $e(\mvc_translate('Ürün yönetimi')) ?>">
                <button type="button" class="btn" data-product-view="table" aria-pressed="false"><?= $icon('box') ?> <?= $e(\mvc_translate('Ürünler')) ?></button>
                <button type="button" class="btn" data-product-view="categories" aria-pressed="false"><?= $icon('layers') ?> <?= $e(\mvc_translate('Kategoriler')) ?></button>
            </div>
            <div class="btn-group za-products-views" role="group" aria-label="<?= $e(\mvc_translate('Kategori görünümü')) ?>" data-category-views hidden>
                <button type="button" class="btn" data-category-tree-view aria-pressed="false"><?= $e(\mvc_translate('Varsayılan')) ?></button>
                <button type="button" class="btn" data-product-view="categories-table" aria-pressed="false"><?= $e(\mvc_translate('Tablo')) ?></button>
            </div>
            <label class="za-products-search">
                <span class="visually-hidden"><?= $e($label('search')) ?></span>
                <input type="search" class="form-control" data-product-search placeholder="<?= $e($label('search')) ?>">
            </label>
            <button type="button" class="btn btn-outline-danger" data-product-delete-selected hidden><?= $e($label('selected_delete')) ?> <span data-product-selection-count></span></button>
        </header>
        <div class="za-products-feedback">
            <p class="za-status" role="status" data-product-status><?= $e(\mvc_translate('Ürünler yükleniyor…')) ?></p>
            <button type="button" class="btn btn-sm za-button-neutral" data-product-retry hidden><?= $e(\mvc_translate('Yenile')) ?></button>
        </div>
        <div class="za-products-tree" data-product-tree></div>
        <div data-product-table hidden>
            <div class="table-responsive">
                <table class="table align-middle za-products-table mb-0">
                    <thead><tr>
                        <th scope="col"><input type="checkbox" class="form-check-input" data-product-select-all aria-label="<?= $e(\mvc_translate('Bu sayfadaki ürünleri seç')) ?>"></th>
                        <?php foreach ($columns as $key => $column): ?>
                            <?php if ($key === 'name'): ?><th scope="col" data-category-column hidden><?= $e(\mvc_translate('Kategori Adı')) ?></th><?php endif; ?>
                            <th scope="col" <?= in_array($key, ['name', 'category', 'price', 'stock'], true) ? 'data-product-column' : '' ?>><?= $e($column) ?></th>
                        <?php endforeach; ?>
                        <th scope="col" class="text-end"><?= $e($label('actions')) ?></th>
                    </tr></thead>
                    <tbody data-product-rows></tbody>
                </table>
            </div>
            <footer class="card-footer za-route-pagination">
                <label class="za-route-page-size">
                    <span class="visually-hidden"><?= $e(\mvc_translate('Sayfa başına ürün')) ?></span>
                    <select class="form-select form-select-sm w-auto" data-product-limit>
                        <?php foreach ([10, 25, 50, 100] as $limit): ?><option><?= $limit ?></option><?php endforeach; ?>
                    </select>
                </label>
                <span data-product-count aria-live="polite"></span>
                <div class="btn-group za-products-pager" role="group" aria-label="<?= $e(\mvc_translate('Sayfalar')) ?>">
                    <button class="btn btn-outline-secondary btn-sm" type="button" data-product-prev disabled aria-label="<?= $e(\mvc_translate('Önceki sayfa')) ?>">‹</button>
                    <span data-product-page aria-current="page">1</span>
                    <button class="btn btn-outline-secondary btn-sm" type="button" data-product-next disabled aria-label="<?= $e(\mvc_translate('Sonraki sayfa')) ?>">›</button>
                </div>
            </footer>
        </div>
    </div>
    </div>
    <section class="card za-route-editor" data-product-confirm aria-labelledby="za-product-delete-title" hidden>
        <form data-product-confirm-form>
            <?= $productsCsrf->input('deleteProducts') ?>
            <header class="card-header za-card-head">
                <h1 id="za-product-delete-title" data-product-confirm-title
                    data-product-title="<?= $e(\mvc_translate('Seçilen ürünler silinsin mi?')) ?>"
                    data-category-title="<?= $e(\mvc_translate('Seçilen kategoriler silinsin mi?')) ?>"><?= $e(\mvc_translate('Seçilen ürünler silinsin mi?')) ?></h1>
                <button type="button" class="btn za-button-neutral" data-product-return><?= $e(\mvc_translate('Ürünlere Dön')) ?></button>
            </header>
            <div class="za-drawer-body">
                <ul class="mb-0" data-product-confirm-items></ul>
                <p class="za-status" role="status" data-product-confirm-status></p>
            </div>
            <footer class="za-drawer-actions">
                <button type="submit" class="btn btn-danger"><?= $e($label('delete')) ?></button>
            </footer>
        </form>
    </section>
    <section class="card za-route-editor" data-product-move aria-labelledby="za-product-move-title" hidden>
        <form data-product-move-form>
            <?= $productsCsrf->input('moveProducts') ?>
            <header class="card-header za-card-head">
                <h1 id="za-product-move-title" data-product-move-title
                    data-product-title="<?= $e(\mvc_translate('Ürünü Kategoriye Taşı')) ?>"
                    data-category-title="<?= $e(\mvc_translate('Kategoriye Üst Kategori Seç')) ?>"><?= $e(\mvc_translate('Ürünü Kategoriye Taşı')) ?></h1>
                <button type="button" class="btn za-button-neutral" data-product-return><?= $e(\mvc_translate('Ürünlere Dön')) ?></button>
            </header>
            <div class="za-drawer-body">
                <strong data-move-subject></strong>
                <label class="form-label">
                    <?= $e(\mvc_translate('Hedef Kategori')) ?>
                    <select class="form-select" data-move-target size="6"></select>
                </label>
                <p class="za-status" role="status" data-move-status></p>
            </div>
            <footer class="za-drawer-actions">
                <button type="submit" class="btn btn-primary"><?= $e(\mvc_translate('Taşı')) ?></button>
            </footer>
        </form>
    </section>
    <template data-product-tree-group>
        <details open>
            <summary class="za-product-line">
                <span class="za-product-grip" draggable="true" data-catalog-grip aria-hidden="true"><?= $icon('menu') ?></span>
                <span class="za-products-glyph"><?= $icon('layers') ?></span>
                <span data-product-category-name></span>
                <span class="za-products-actions" data-product-actions></span>
                <span class="za-products-expand"><?= $icon('chevron') ?></span>
            </summary>
            <div class="za-products-children" data-product-children></div>
        </details>
    </template>
    <template data-product-tree-row>
        <article class="za-product-line">
            <span class="za-product-grip" draggable="true" data-catalog-grip aria-hidden="true"><?= $icon('menu') ?></span>
            <span class="za-products-glyph"><?= $icon('box') ?></span>
            <span class="za-products-item">
                <span data-product-name></span>
                <span class="za-products-price" data-product-price></span>
            </span>
            <span class="za-products-actions" data-product-actions></span>
        </article>
    </template>
    <template data-product-actions-template>
        <button type="button" class="btn za-icon-button za-product-menu-toggle"
            aria-label="<?= $e(\mvc_translate('Ürün işlemleri')) ?>" aria-expanded="false" data-product-menu-toggle><?= $icon('more') ?></button>
        <div class="za-product-menu" data-product-menu popover="auto" role="group" aria-label="<?= $e(\mvc_translate('Ürün işlemleri')) ?>">
            <a class="za-product-menu-item" data-product-open="duzenle" data-panel-link data-panel-product-form autofocus><?= $icon('edit') ?> <?= $e(\mvc_translate('Düzenle')) ?></a>
            <a class="za-product-menu-item" data-product-open="kopyala" data-panel-link data-panel-product-form><?= $icon('layers') ?> <?= $e(\mvc_translate('Kopyala')) ?></a>
            <button type="button" class="za-product-menu-item" data-product-move-open><?= $icon('external') ?> <?= $e(\mvc_translate('Kategoriye Taşı')) ?></button>
            <button type="button" class="za-product-menu-item" data-product-order="-1"><?= $icon('chevron') ?> <?= $e(\mvc_translate('Yukarı Al')) ?></button>
            <button type="button" class="za-product-menu-item" data-product-order="1"><?= $icon('chevron') ?> <?= $e(\mvc_translate('Aşağı Al')) ?></button>
            <button type="button" class="za-product-menu-item za-product-menu-danger" data-product-delete><?= $icon('close') ?> <?= $e($label('delete')) ?></button>
        </div>
    </template>
</section>
