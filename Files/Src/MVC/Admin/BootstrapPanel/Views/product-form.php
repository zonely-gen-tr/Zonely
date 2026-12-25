<?php
use Zonely\MVC\Admin\BootstrapPanel\ProductEditor;
use Zonely\MVC\Admin\BootstrapPanel\EditorAssets;

require_once dirname(__DIR__) . '/EditorAssets.php';
[$editorScript, $editorStyle] = EditorAssets::urls();

[$endpoint, $csrfScope, $heading] = ProductEditor::ACTIONS[$productAction];
$product = $productEditor['product'] ?? [];
$options = $productEditor['options'];
$creating = $productAction === 'ekle';
$copying = $productAction === 'kopyala';
$editing = $productAction === 'duzenle';
$kind = ($product['productType'] ?? null) === 'minecraft' ? 'minecraft' : 'software';
$modes = [];
if ($productEditor['digital']) $modes['software'] = mvc_theme_text('product_copy_message_variant');
if ($productEditor['smm'] && !$productEditor['digital']) $modes['software'] = \mvc_translate('SMM Panel');
if ($productEditor['game']) $modes['minecraft'] = mvc_theme_text('game_in_game_alternate');
if (!$modes) $modes['software'] = \mvc_translate('Dijital Ürün');
$mode = $creating ? array_key_first($modes) : $kind;
$smm = $productEditor['smm'] && ($creating || $kind === 'software');
$software = $creating ? isset($modes['software']) : $kind === 'software';
$digital = $software && ($productEditor['digital'] || !$smm);
$game = $creating ? isset($modes['minecraft']) : $kind === 'minecraft';
$gameType = (int)($product['gametype'] ?? 0) ?: 1;
$categoryOptions = ['' => \mvc_translate('Kategori seçin')] + ProductEditor::categories($options['categories']);
$category = $product['categoryID'] ?? (array_keys($categoryOptions)[1] ?? '');
$json = static fn ($value): array => ProductEditor::json($value);
$text = static fn ($value): string => html_entity_decode((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$labels = static fn (array $rows, string $key): array => array_column($rows, $key, 'id');
$roleOptions = $labels($options['roles'], 'permName');
$variantOptions = $labels($options['variants'], 'name');
$serverOptions = $labels($options['servers'], 'name');
$input = static function (string $name, string $title, $value = '', string $type = 'text', string $attributes = '') use ($e, $icon): void {
    $coverInput = $type === 'file' && str_contains($attributes, 'data-product-cover-input') && !str_contains($attributes, 'data-skin-choice');
    ?>
    <label class="za-product-field" <?= $coverInput ? 'data-product-cover-drop' : '' ?>>
        <span><?= $e($title) ?></span>
        <?php if ($coverInput): ?>
            <span class="za-product-cover-pick"><?= $icon('image') ?> <?= $e(\mvc_translate('Görsel seçin veya buraya sürükleyin')) ?></span>
        <?php endif; ?>
        <input class="<?= $coverInput ? 'visually-hidden' : 'form-control' ?>" name="<?= $e($name) ?>" type="<?= $e($type) ?>" <?= $type === 'file' ? 'aria-label="' . $e($title) . '"' : 'value="' . $e($value) . '"' ?> <?= $attributes ?>>
        <?php if ($type === 'file' && !str_contains($attributes, 'data-skin-choice')): ?>
            <button type="button" class="btn za-button-neutral btn-sm za-image-library-trigger" data-image-library-open><?= $icon('image') ?> <?= $e(\mvc_translate('Kütüphaneden Seç')) ?></button>
        <?php endif; ?>
        <?php if ($coverInput): ?>
            <button type="button" class="btn za-button-neutral btn-sm za-image-library-trigger" data-product-cover-reset hidden><?= $e(\mvc_translate('Seçimi Kaldır')) ?></button>
        <?php endif; ?>
    </label>
    <?php
};
$textarea = static function (string $name, string $title, $value, int $rows = 3, string $attributes = '') use ($e): void {
    ?>
    <label class="za-product-field za-product-field-wide">
        <span><?= $e($title) ?></span>
        <textarea class="form-control" name="<?= $e($name) ?>" rows="<?= $rows ?>" <?= $attributes ?>><?= $e($value) ?></textarea>
    </label>
    <?php
};
$selectInput = static function (string $name, string $title, $selected, array $choices, string $attributes = '') use ($e): void {
    $values = array_map('strval', (array)$selected);
    if (is_array($selected)) {
        foreach ($selected as $value) {
            if (!isset($choices[$value])) $choices[$value] = '#' . $value;
        }
    }
    ?>
    <label class="za-product-field">
        <span><?= $e($title) ?></span>
        <select class="form-select" name="<?= $e($name) ?>" <?= $attributes ?>>
            <?php foreach ($choices as $value => $label): ?>
                <option value="<?= $e($value) ?>" <?= in_array((string)$value, $values, true) ? 'selected' : '' ?>><?= $e($label) ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <?php
};
$salesFields = static function (string $prefix, array $values, ?string $section = null) use ($e, $json, $selectInput, $variantOptions): void {
    $name = static fn ($field) => $prefix !== '' ? $prefix . '[' . $field . ']' : $field;
    ?>
    <div class="za-product-form-grid" data-sales-fields>
        <?php if ($section === null || $section === 'variants') $selectInput($name('variantIDs') . '[]', \mvc_translate('Varyantlar'), $json($values['variant_ids'] ?? []), $variantOptions, 'multiple data-sales-variants'); ?>
        <?php foreach ([
            'question' => ['productQuestions', 'product_questions', \mvc_translate('Sipariş Soruları'), \mvc_translate('Soru Ekle')],
            'extra' => ['extraServices', 'extra_services', \mvc_translate('Ekstra Hizmetler'), \mvc_translate('Hizmet Ekle')],
        ] as $type => [$field, $key, $label, $add]): ?>
            <?php if ($section !== null && $section !== $type) continue; ?>
            <div class="za-product-field-wide" data-sales-collection="<?= $e($type) ?>">
                <div class="za-product-subheading"><h3><?= $e($label) ?></h3><button type="button" class="btn za-button-neutral btn-sm" data-sales-add><?= $e($add) ?></button></div>
                <input type="hidden" name="<?= $e($name($field)) ?>" value="<?= $e(json_encode($json($values[$key] ?? []), JSON_UNESCAPED_UNICODE)) ?>" data-sales-value>
                <div class="za-product-repeater" data-sales-rows></div>
            </div>
        <?php endforeach; ?>
    </div>
    <?php
};
$cover = preg_match('/^[a-zA-Z0-9_-]+$/D', (string)($product['image_id'] ?? '')) &&
    preg_match('/^[a-zA-Z0-9]+$/D', (string)($product['image_type'] ?? ''))
    ? '/Files/Assets/img/store/products/' . $product['image_id'] . '.' . $product['image_type'] : '';
$listUrl = '/admin/shop?panel=bootstrap';
$paid = (int)($product['paidFreeStatus'] ?? 0) !== 1;
$discount = (float)($product['discountedPrice'] ?? 0) > 0;
$discountDate = ProductEditor::date($product['discountexpiry_at'] ?? '');
$timed = $discountDate !== '';
$limited = isset($product['stock']) && $product['stock'] !== '' && (int)$product['stock'] >= 0;
$createdType = $mode === 'minecraft' ? 'minecraft' : 'software';
$developerId = (int)($product['developerID'] ?? $account['id']);
$allowed = ($creating || $product) && ($kind !== 'minecraft' || in_array($gameType, [0, 1, 2, 3, 4], true));
$localPreview = !empty($GLOBALS['__ZONELY_LOCAL_PREVIEW__']);
?>
<section class="card za-product-form" data-product-editor
    data-list-url="<?= $e($listUrl) ?>"
    data-success="<?= $e(\mvc_translate('Ürün kaydedildi.')) ?>"
    data-saving="<?= $e(\mvc_translate('Ürün kaydediliyor…')) ?>"
    data-rich-error="<?= $e(\mvc_translate('Editör yüklenemedi. Metin alanından devam edebilirsiniz.')) ?>"
    data-editor-script="<?= $e($editorScript) ?>" data-editor-style="<?= $e($editorStyle) ?>"
    data-library-label="<?= $e(\mvc_translate('Kütüphaneden Görsel Ekle')) ?>"
    data-user-search="<?= $e(mvc_endpoint_url('user_search')) ?>"
    data-gallery-url="<?= $e(getControllers('Products', 'ProductsImageUploadController')) ?>"
    data-gallery-preview="<?= !empty($GLOBALS['__ZONELY_LOCAL_PREVIEW__']) ? $e(getControllers('Products', 'ProductGalleryPreview') . '&image=') : '' ?>"
    data-gallery-invalid="<?= $e(\mvc_translate('Galeri için JPG, PNG, GIF veya WebP görseli seçin.')) ?>"
    data-gallery-remove="<?= $e(\mvc_translate('Kaldır')) ?>"
    data-gallery-preserve-last="<?= !$localPreview && $editing && $productEditor['images'] ? '1' : '0' ?>"
    data-gallery-preserve-message="<?= $e(\mvc_translate('Mevcut kayıt işlemi galerinin son görselini silemiyor. Önce başka bir görsel ekleyin.')) ?>"
    data-gallery-uploading="<?= $e(\mvc_translate('Görseller yükleniyor…')) ?>"
    data-package-required="<?= $e(\mvc_translate('En az bir oyun içi ürün ekleyin.')) ?>"
    data-provider-url="<?= $e(getControllers('SMM', 'ProviderSelectOptionsController')) ?>"
    data-service-url="<?= $e(getControllers('SMM', 'ProviderSelectServicesController')) ?>"
    data-cosmetics-url="<?= $e(mvc_endpoint_url('cosmetics_data')) ?>"
    data-cosmetics-error="<?= $e(\mvc_translate('Kozmetik listesi yüklenemedi.')) ?>"
    data-tabs-label="<?= $e(\mvc_translate('Ürün düzenleme sekmeleri')) ?>">
    <header class="card-header za-card-head">
        <h1><?= $e(\mvc_translate($heading)) ?></h1>
        <a class="btn za-button-neutral" href="<?= $e($listUrl) ?>" data-panel-link data-product-back><?= $e(\mvc_translate('Ürünlere Dön')) ?></a>
    </header>
    <?php if (!$allowed): ?>
        <p class="za-product-form-body mb-0" role="status"><?= $e($product ? \mvc_translate('Bu oyun içi ürün türünün düzenleme sayfası henüz hazır değil.') : \mvc_translate('Ürün bulunamadı.')) ?></p>
    <?php else: ?>
        <form action="<?= $e(getControllers('Products', $endpoint)) ?>" method="post" enctype="multipart/form-data" data-product-save-form>
            <?= $productsCsrf->input($csrfScope) ?>
            <?php if ($editing): ?><input type="hidden" name="id" value="<?= $productId ?>"><?php endif; ?>
            <?php if ($copying): ?><input type="hidden" name="source_id" value="<?= $productId ?>"><?php endif; ?>
            <div class="za-product-form-body">
                <input type="hidden" name="productType" value="<?= $e($createdType) ?>">
                <input type="hidden" data-product-mode value="<?= $e($mode) ?>">
                <?php if ($creating && count($modes) > 1): ?>
                    <div class="za-product-kind nav nav-tabs" role="tablist" aria-label="<?= $e(\mvc_translate('Ürün türü')) ?>">
                        <?php foreach ($modes as $key => $label): ?>
                            <button type="button" role="tab" class="nav-link<?= $key === $mode ? ' active' : '' ?>" data-product-mode-tab="<?= $e($key) ?>"
                                aria-controls="za-product-type-<?= $e($key) ?>" aria-selected="<?= $key === $mode ? 'true' : 'false' ?>"
                                tabindex="<?= $key === $mode ? '0' : '-1' ?>"><?= $e($label) ?></button>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <?php if ($software): ?>
                <fieldset class="za-product-branch" id="za-product-type-software" data-product-kind="software" data-product-tabbed data-product-pricing <?= $createdType === 'minecraft' ? 'hidden disabled' : '' ?>>
                    <div class="za-product-section">
                        <div class="za-product-form-grid">
                            <?php $selectInput('categoryIDs', \mvc_translate('Kategori'), $category, $categoryOptions, 'required'); ?>
                        </div>
                    </div>
                    <section class="za-product-section" data-product-tab="general">
                        <h2><?= $e(\mvc_translate('Genel')) ?></h2>
                        <div class="za-product-form-grid">
                            <div class="za-product-general">
                                <div class="za-product-general-fields">
                                    <?php if (!$smm || $digital): ?>
                                        <?php $selectInput('developerID', \mvc_translate('Geliştirici Hesabı'), $developerId, [$developerId => (string)getUserName($developerId)], 'required data-user-picker'); ?>
                                    <?php else: ?>
                                        <input type="hidden" name="developerID" value="<?= $developerId ?>">
                                    <?php endif; ?>
                                    <?php
                                    $input('name', \mvc_translate('Ürün Adı'), $product['name'] ?? '', 'text', 'required maxlength="180"');
                                    $input('init', \mvc_translate('Sürüm'), $product['init'] ?? '');
                                    $textarea('details', \mvc_translate('Ürün Açıklaması'), $text($product['details'] ?? ''), 4, 'required');
                                    ?>
                                </div>
                                <div class="za-product-general-cover">
                                    <img class="za-product-cover" width="100" height="100" <?= $cover ? 'src="' . $e($cover) . '"' : 'hidden' ?> alt="<?= $e(\mvc_translate('Kapak görseli')) ?>" data-product-cover-preview>
                                    <?php $input('image', \mvc_translate('Kapak Görseli'), '', 'file', 'accept="image/*" data-product-cover-input' . (!$editing ? ' required' : '')); ?>
                                </div>
                            </div>
                            <?php
                            $textarea('contents', \mvc_translate('İçerik'), $text($product['contents'] ?? ''), 5, 'data-product-rich');
                            $textarea('entry', \mvc_translate('Kısa Açıklama'), $text($product['entry'] ?? ''), 3, 'data-product-rich');
                            $selectInput('role_ids[]', \mvc_translate('Atanacak Roller'), $json($product['grant_role_ids'] ?? []), $roleOptions, 'multiple');
                            $input('discordRole', \mvc_translate('Discord Rol ID'), $product['discordRole'] ?? '');
                            ?>
                        </div>
                    </section>
                    <section class="za-product-section" data-product-tab="price">
                        <h2><?= $e(\mvc_translate('Fiyat')) ?></h2>
                        <div class="za-product-form-grid">
                            <?php $selectInput('paidFreeStatus', \mvc_translate('Satış Türü'), $paid ? '0' : '1', ['0' => \mvc_translate('Ücretli'), '1' => \mvc_translate('Ücretsiz')], 'data-product-paid'); ?>
                            <?php $input('price', \mvc_translate('Fiyat'), $product['price'] ?? '', 'number', 'min="0.01" step="0.01" required data-product-condition="paid"'); ?>
                            <?php $selectInput('discountStatus', \mvc_translate('İndirim'), $discount ? '1' : '0', ['0' => \mvc_translate('Yok'), '1' => \mvc_translate('Var')], 'data-product-discount data-product-condition="paid"'); ?>
                            <?php $input('discountedPrice', \mvc_translate('İndirimli Fiyat'), $product['discountedPrice'] ?? '', 'number', 'min="0.01" step="0.01" required data-product-condition="discount"'); ?>
                            <?php $selectInput('discountDurationStatus', \mvc_translate('İndirim Süresi'), $timed ? '1' : '0', ['0' => \mvc_translate('Süresiz'), '1' => \mvc_translate('Süreli')], 'data-product-timed data-product-condition="discount"'); ?>
                            <?php $input('discountDuration', \mvc_translate('İndirim Bitişi'), $discountDate, 'datetime-local', 'required data-product-condition="timed"'); ?>
                            <?php if (!$smm) $input('downloadURL', \mvc_translate('İndirme URL’si'), $product['downloadURL'] ?? '', 'url'); ?>
                        </div>
                    </section>
                    <section class="za-product-section" data-product-tab="stock">
                        <h2><?= $e(\mvc_translate('Limit')) ?></h2>
                        <div class="za-product-form-grid">
                            <?php $selectInput('stockStatus', \mvc_translate('Stok'), $limited ? '1' : '0', ['0' => \mvc_translate('Sınırsız'), '1' => \mvc_translate('Sınırlı')], 'data-product-stock'); ?>
                            <?php $input('stock', \mvc_translate('Stok Sayısı'), $limited ? $product['stock'] : '', 'number', 'min="0" step="1" required data-product-condition="stock"'); ?>
                            <?php $input('duration', \mvc_translate('Lisans Süresi (gün)'), $product['duration'] ?? '', 'number', 'min="0" step="1"'); ?>
                        </div>
                    </section>
                    <?php if ($smm): ?>
                        <section class="za-product-section" data-product-tab="providers">
                            <h2><?= $e(\mvc_translate('Servis Sağlayıcısı')) ?></h2>
                            <div class="za-product-form-grid" data-product-provider-fields>
                                <?php
                                $selectInput('service_type', \mvc_translate('Teslimat Türü'), $product['service_type'] ?? 'manual', ['manual' => \mvc_translate('Manuel'), 'provider' => \mvc_translate('Servis Sağlayıcısı')], 'data-product-service-type');
                                $selectInput('provider_id', \mvc_translate('Sağlayıcı'), $product['provider_id'] ?? '', ['' => \mvc_translate('Sağlayıcı seçin')] + (!empty($product['provider_id']) ? [$product['provider_id'] => '#' . $product['provider_id']] : []), 'data-product-provider required');
                                $selectInput('provider_service_id', \mvc_translate('Servis'), $product['provider_service_id'] ?? '', ['' => \mvc_translate('Servis seçin')] + (!empty($product['provider_service_id']) ? [$product['provider_service_id'] => '#' . $product['provider_service_id']] : []), 'data-product-service required');
                                $input('min_quantity', \mvc_translate('Minimum Adet'), $product['min_quantity'] ?? '', 'number', 'min="1" readonly data-product-provider-count');
                                $input('max_quantity', \mvc_translate('Maksimum Adet'), $product['max_quantity'] ?? '', 'number', 'min="1" readonly data-product-provider-count');
                                ?>
                                <p class="za-status za-product-field-wide" role="status" data-product-provider-status></p>
                            </div>
                        </section>
                    <?php endif; ?>
                    <?php foreach (['variants' => \mvc_translate('Varyantlar'), 'question' => \mvc_translate('Sorular'), 'extra' => \mvc_translate('Ekstra Hizmetler')] as $group => $title): ?>
                        <section class="za-product-section" data-product-tab="<?= $e($group) ?>">
                            <h2><?= $e($title) ?></h2>
                            <?php $salesFields('', $product, $group); ?>
                        </section>
                    <?php endforeach; ?>
                    <?php if ($digital || $productEditor['images']): ?>
                    <section class="za-product-section" data-product-tab="images">
                        <h2><?= $e(\mvc_translate('Görseller')) ?></h2>
                        <div class="za-product-form-grid">
                            <input type="hidden" name="resimler" value="<?= $e(implode(',', array_map($text, $productEditor['images']))) ?>" data-product-gallery>
                            <div class="za-product-upload za-product-field-wide" data-product-upload>
                                <label class="za-product-upload-pick">
                                    <?= $icon('image') ?>
                                    <span><strong><?= $e(\mvc_translate('Görselleri buraya sürükleyin ya da dosya seçin')) ?></strong><small><?= $e(\mvc_translate('Birden fazla görsel yükleyebilirsiniz.')) ?></small></span>
                                    <input type="file" name="galleryUpload" class="visually-hidden" aria-label="<?= $e(\mvc_translate('Galeriye Görsel Yükle')) ?>"
                                        accept="image/jpeg,image/png,image/gif,image/webp" multiple data-product-gallery-upload>
                                </label>
                                <button type="button" class="btn za-button-neutral btn-sm" data-image-library-open><?= $e(\mvc_translate('Kütüphaneden Seç')) ?></button>
                            </div>
                            <div class="za-product-field-wide za-product-subheading" data-gallery-selection hidden>
                                <label><input class="form-check-input" type="checkbox" data-gallery-select-all> <?= $e(\mvc_translate('Tümünü Seç')) ?></label>
                                <button type="button" class="btn btn-sm btn-outline-danger" data-gallery-delete-selected disabled><?= $e(\mvc_translate('Seçilenleri Sil')) ?> <span data-gallery-selected-count></span></button>
                            </div>
                            <div class="za-product-gallery za-product-field-wide" data-product-gallery-images></div>
                            <p class="za-status za-product-field-wide" role="status" data-product-gallery-status></p>
                        </div>
                    </section>
                    <?php endif; ?>
                    <?php if ($digital): ?>
                        <section class="za-product-section" data-product-tab="videos">
                            <h2><?= $e(\mvc_translate('Videolar')) ?></h2>
                            <div class="za-product-form-grid">
                                <div class="za-product-field-wide">
                                    <div class="za-product-subheading"><h3><?= $e(\mvc_translate('Videolar')) ?></h3><button type="button" class="btn za-button-neutral btn-sm" data-product-add-row="video"><?= $e(\mvc_translate('Video Ekle')) ?></button></div>
                                    <div class="za-product-repeater" data-product-rows="video">
                                        <?php $thumbnails = $json($product['videosImage'] ?? []); ?>
                                        <?php foreach ($json($product['videos'] ?? []) as $index => $video): ?>
                                            <div class="za-product-repeat-row">
                                                <?php $input('tableDataYoutube[]', \mvc_translate('Video URL’si'), $video['value'] ?? $video); ?>
                                                <?php $input('videoImageUrls[]', \mvc_translate('Kapak URL’si'), $thumbnails[$index]['value'] ?? ''); ?>
                                                <button type="button" class="btn btn-outline-secondary btn-sm" data-product-remove-row><?= $e(\mvc_translate('Kaldır')) ?></button>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <section class="za-product-section" data-product-tab="versions">
                            <h2><?= $e(\mvc_translate('Oyun ve Sürüm Bilgileri')) ?></h2>
                            <div class="za-product-form-grid">
                                <?php
                                $input('versions', \mvc_translate('Desteklenen Sürümler'), $product['versions'] ?? '', 'text', 'data-product-tags');
                                $input('tags', \mvc_translate('Etiketler'), $product['tags'] ?? '', 'text', 'data-product-tags');
                                $input('gamemodes', \mvc_translate('Oyun Modları'), $product['gamemodes'] ?? '', 'text', 'data-product-tags');
                                $input('fork', \mvc_translate('Sunucu Yazılımları'), $product['fork'] ?? '', 'text', 'data-product-tags');
                                ?>
                            </div>
                        </section>
                    <?php endif; ?>
                </fieldset>
                <?php endif; ?>

                <?php if ($game) require __DIR__ . '/product-game-fields.php'; ?>
                <p class="za-status" role="status" data-product-save-status></p>
            </div>
            <footer class="card-footer za-product-form-footer">

                <button class="btn btn-primary" type="submit"><?= $e($creating ? \mvc_translate('Yayınla') : \mvc_translate('Kaydet')) ?></button>
            </footer>
        </form>
        <template data-product-row-template="video">
            <div class="za-product-repeat-row">
                <?php $input('tableDataYoutube[]', \mvc_translate('Video URL’si')); ?>
                <?php $input('videoImageUrls[]', \mvc_translate('Kapak URL’si')); ?>
                <button type="button" class="btn btn-outline-secondary btn-sm" data-product-remove-row><?= $e(\mvc_translate('Kaldır')) ?></button>
            </div>
        </template>
        <template data-sales-template="question">
            <div class="za-product-repeat-row">
                <?php
                $input('question', \mvc_translate('Soru'), '', 'text', 'required data-sales-property');
                $selectInput('type', \mvc_translate('Yanıt Türü'), 'text', ['text' => \mvc_translate('Kısa Metin'), 'textarea' => \mvc_translate('Uzun Metin'), 'number' => \mvc_translate('Sayı'), 'select' => \mvc_translate('Seçim'), 'checkbox' => \mvc_translate('Onay'), 'date' => \mvc_translate('Tarih'), 'file' => \mvc_translate('Dosya')], 'data-sales-property');
                $textarea('options', \mvc_translate('Seçenekler (her satıra bir seçenek)'), '', 2, 'data-sales-property');
                ?>
                <label><input class="form-check-input" type="checkbox" name="required" data-sales-property> <?= $e(\mvc_translate('Zorunlu')) ?></label>
                <button type="button" class="btn btn-outline-secondary btn-sm" data-product-remove-row><?= $e(\mvc_translate('Kaldır')) ?></button>
            </div>
        </template>
        <template data-sales-template="extra">
            <div class="za-product-repeat-row">
                <?php
                $input('name', \mvc_translate('Hizmet Adı'), '', 'text', 'required data-sales-property');
                $input('price', \mvc_translate('Fiyat'), '0', 'number', 'min="0" step="0.01" required data-sales-property');
                $selectInput('mode', \mvc_translate('Seçim Şekli'), 'single', ['single' => \mvc_translate('Tek Seçim'), 'quantity' => \mvc_translate('Adet')], 'data-sales-property');
                $input('max_quantity', \mvc_translate('Maksimum Adet'), '1', 'number', 'min="1" data-sales-property');
                $textarea('description', \mvc_translate('Açıklama'), '', 2, 'data-sales-property');
                ?>
                <label><input class="form-check-input" type="checkbox" name="required" data-sales-property> <?= $e(\mvc_translate('Zorunlu')) ?></label>
                <button type="button" class="btn btn-outline-secondary btn-sm" data-product-remove-row><?= $e(\mvc_translate('Kaldır')) ?></button>
            </div>
        </template>
        <?php require __DIR__ . '/image-library.php'; ?>
    <?php endif; ?>
</section>
