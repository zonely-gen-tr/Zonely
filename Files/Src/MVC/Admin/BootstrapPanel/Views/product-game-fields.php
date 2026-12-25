<?php
use Zonely\MVC\Admin\BootstrapPanel\ProductEditor;

$pluginItems = $json($product['plugin_data'] ?? []);
$skinItems = $json($product['skin_data'] ?? []);
$cosmeticItems = $json($product['cosmetic_data'] ?? []);
$gameTypeChoices = [
    '1' => mvc_theme_text('product_other'),
    '3' => mvc_theme_text('skin_secondary'),
    '2' => mvc_theme_text('skin_alternate'),
];
$gameTypeChoices['4'] = mvc_theme_text('product_copy_product_copy_product_copy_product_copy_product_copy_product_copy_product_copy_product_copy_product_copy_product_copy_message');

$gameSale = static function (string $prefix, array $entry, ?string $section = null) use ($input, $textarea, $selectInput, $text): void {
    $name = static fn (string $key): string => $prefix . '[' . $key . ']';
    $discount = $entry['discount_type'] ?? 'none';
    $limited = ($entry['stock_type'] ?? 'unlimited') === 'limited';
    if ($section === null || $section === 'general') {
        $input($name('name'), \mvc_translate('Ürün Adı'), $entry['name'] ?? '', 'text', 'required maxlength="180"');
        $textarea($name('details'), \mvc_translate('Ürün Açıklaması'), $text($entry['details'] ?? ''), 3, 'data-product-rich');
    }
    if ($section === null || $section === 'price') {
        $input($name('price'), \mvc_translate('Fiyat'), $entry['price'] ?? '0', 'number', 'min="0" step="0.01" required');
        $selectInput($name('discount_type'), \mvc_translate('İndirim Türü'), $discount, ['none' => \mvc_translate('Yok'), 'unlimited' => \mvc_translate('Süresiz'), 'limited' => \mvc_translate('Süreli')], 'data-game-discount');
        $input($name('discounted_price'), \mvc_translate('İndirimli Fiyat'), $entry['discounted_price'] ?? '', 'number', 'min="0.01" step="0.01" required data-product-condition="discount"');
        $input($name('discount_expiry'), \mvc_translate('İndirim Bitişi'), ProductEditor::date($entry['discount_expiry'] ?? ''), 'datetime-local', 'required data-product-condition="timed"');
    }
    if ($section === null || $section === 'stock') {
        $selectInput($name('stock_type'), \mvc_translate('Stok'), $limited ? 'limited' : 'unlimited', ['unlimited' => \mvc_translate('Sınırsız'), 'limited' => \mvc_translate('Sınırlı')], 'data-game-stock');
        $input($name('stock'), \mvc_translate('Stok Sayısı'), $limited ? ($entry['stock'] ?? 0) : '', 'number', 'min="0" step="1" required data-product-condition="stock"');
        $input($name('sale_duration'), \mvc_translate('Satış Süresi (gün)'), $entry['sale_duration'] ?? '', 'number', 'min="0" step="1"');
    }
};
$gameCommand = static function (array $command) use ($input, $e): void {
    ?>
    <div class="za-product-repeat-row" data-game-command>
        <?php $input('', \mvc_translate('Komut'), $command['cmd'] ?? '', 'text', 'required data-command-value'); ?>
        <?php $input('', \mvc_translate('Komut Açıklaması'), $command['desc'] ?? '', 'text', 'data-command-description'); ?>
        <button type="button" class="btn btn-outline-secondary btn-sm" data-product-remove-row><?= $e(\mvc_translate('Kaldır')) ?></button>
    </div>
    <?php
};
$gameServer = static function (string $prefix, array $server) use ($selectInput, $serverOptions, $gameCommand, $e): void {
    $id = $server['server_id'] ?? '';
    $choices = ['' => \mvc_translate('Sunucu seçin')] + $serverOptions;
    if ($id && !isset($choices[$id])) $choices[$id] = '#' . $id;
    ?>
    <div class="za-product-repeat-row" data-game-server>
        <?php $selectInput($prefix . '[id]', \mvc_translate('Sunucu'), $id, $choices, 'required'); ?>
        <div class="za-product-field-wide">
            <div class="za-product-subheading"><strong><?= $e(\mvc_translate('Teslimat Komutları')) ?></strong><button type="button" class="btn za-button-neutral btn-sm" data-game-add-command><?= $e(\mvc_translate('Komut Ekle')) ?></button></div>
            <div class="za-product-repeater" data-game-commands>
                <?php foreach (($server['commands'] ?? []) as $command) $gameCommand(is_array($command) ? $command : ['cmd' => $command]); ?>
            </div>
        </div>
        <button type="button" class="btn btn-outline-secondary btn-sm" data-product-remove-row><?= $e(\mvc_translate('Kaldır')) ?></button>
    </div>
    <?php
};
$gamePackage = static function (int $index, array $entry) use ($e, $input, $textarea, $selectInput, $gameSale, $salesFields, $roleOptions, $gameServer, $editing): void {
    $prefix = 'products[' . $index . ']';
    $required = $entry['required_products'] ?? [];
    ?>
    <section class="za-product-section za-game-package" data-game-package data-package-index="<?= $index ?>" data-product-tabbed data-product-pricing>
        <div class="za-product-subheading">
            <h3><button class="btn za-button-neutral btn-sm za-game-package-grip" type="button" draggable="true" data-game-package-grip
                aria-label="<?= $e(\mvc_translate('Paketi sırala')) ?>" aria-keyshortcuts="Alt+ArrowUp Alt+ArrowDown">⠿</button> <?= $e(\mvc_translate('Paket İçeriği')) ?></h3>
            <button type="button" class="btn btn-outline-secondary btn-sm" data-product-remove-row><?= $e(\mvc_translate('Kaldır')) ?></button>
        </div>
        <section class="za-product-section" data-product-tab="general">
        <h2><?= $e(\mvc_translate('Genel')) ?></h2>
        <div class="za-product-form-grid">
            <?php
            $gameSale($prefix, $entry, 'general');
            $input($prefix . '[discordRole]', \mvc_translate('Discord Rol ID'), $entry['discordRole'] ?? '');
            $selectInput($prefix . '[role_ids][]', \mvc_translate('Atanacak Roller'), (array)($entry['roles']['ids'] ?? []), $roleOptions, 'multiple data-game-roles');
            $input($prefix . '[image]', \mvc_translate('Görsel'), '', 'file', 'accept="image/*" data-product-cover-input');
            ?>
            <?php $packageImage = (string)($entry['image'] ?? ''); ?>
            <img class="za-product-cover" width="60" height="60" alt="<?= $e(\mvc_translate('Ürün görseli')) ?>" data-product-cover-preview
                <?= preg_match('~^/Files/Assets/img/store/products/[A-Za-z0-9_.-]+$~D', $packageImage) ? 'src="' . $e($packageImage) . '"' : 'hidden' ?>>
        </div>
        </section>
        <?php foreach (['price' => \mvc_translate('Fiyat'), 'stock' => \mvc_translate('Limit')] as $section => $label): ?>
            <section class="za-product-section" data-product-tab="<?= $e($section) ?>">
                <h2><?= $e($label) ?></h2>
                <div class="za-product-form-grid">
                    <?php $gameSale($prefix, $entry, $section); ?>
                    <?php if ($section === 'stock'):
                        $input($prefix . '[required_products]', \mvc_translate('Gerekli Ürün ID’leri'), is_array($required) ? implode(', ', array_filter($required, 'is_scalar')) : $required, 'text', 'data-game-product-ids');
                        $selectInput($prefix . '[require_only_one]', \mvc_translate('Gerekli Ürün Koşulu'), $entry['require_only_one'] ?? 0, ['0' => \mvc_translate('Tümü'), '1' => \mvc_translate('Herhangi Biri')]);
                    endif; ?>
                </div>
            </section>
        <?php endforeach; ?>
        <?php foreach (['variants' => \mvc_translate('Varyantlar'), 'question' => \mvc_translate('Sorular'), 'extra' => \mvc_translate('Ekstra Hizmetler')] as $group => $label): ?>
            <section class="za-product-section" data-product-tab="<?= $e($group) ?>">
                <h2><?= $e($label) ?></h2>
                <?php $salesFields($prefix, $entry, $group); ?>
            </section>
        <?php endforeach; ?>
        <section class="za-product-section" data-product-tab="delivery">
            <h2><?= $e(\mvc_translate('Komutlar')) ?></h2>
            <div class="za-product-subheading"><h3><?= $e(\mvc_translate('Teslimat Sunucuları')) ?></h3><button type="button" class="btn za-button-neutral btn-sm" data-game-add-server><?= $e(\mvc_translate('Sunucu Ekle')) ?></button></div>
            <div class="za-product-repeater" data-game-servers>
                <?php foreach (($entry['servers'] ?? []) as $order => $server) $gameServer($prefix . '[servers][' . $order . ']', $server); ?>
            </div>
        </section>
        <?php if ($editing): ?>
            <section class="za-product-section" data-product-tab="gui">
                <h2>GUI</h2>
                <label class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="<?= $e($prefix . '[zonely][showInGame]') ?>" value="1"
                        data-game-show-gui <?= !empty($entry['zonely']['showInGame']) ? 'checked' : '' ?>>
                    <?= $e(\mvc_translate('Oyunda göster')) ?>
                </label>
                <div class="za-product-form-grid" data-game-gui-fields <?= empty($entry['zonely']['showInGame']) ? 'hidden' : '' ?>>
                    <?php
                    $input($prefix . '[zonely][title]', \mvc_translate('Başlık'), $entry['zonely']['title'] ?? '');
                    $textarea($prefix . '[zonely][description]', \mvc_translate('Açıklama'), $entry['zonely']['description'] ?? '', 3);
                    $input($prefix . '[zonely][icon]', \mvc_translate('Simge'), $entry['zonely']['icon'] ?? '');
                    $input($prefix . '[zonely][modelId]', \mvc_translate('Model ID'), $entry['zonely']['modelId'] ?? '');
                    ?>
                </div>
            </section>
        <?php endif; ?>
    </section>
    <?php
};
?>
<fieldset class="za-product-branch" id="za-product-type-minecraft" data-product-kind="minecraft" <?= $createdType !== 'minecraft' ? 'hidden disabled' : '' ?>>
    <section class="za-product-section">
        <div class="za-product-form-grid">
            <?php $selectInput('categoryID', \mvc_translate('Kategori'), $category, $categoryOptions, 'required'); ?>
            <?php if ($creating): ?>
                <?php $selectInput('maintype', mvc_theme_text('appeals_copy_message'), (string)$gameType, $gameTypeChoices, 'data-game-type'); ?>
            <?php else: ?>
                <input type="hidden" name="maintype" value="<?= $gameType ?>" data-game-type>
                <p class="mb-0"><?= $e($gameTypeChoices[$gameType] ?? '') ?></p>
            <?php endif; ?>
        </div>
    </section>
    <?php if ($creating || $gameType === 1): ?>
        <fieldset class="za-product-branch" data-game-kind="1">
            <div class="za-product-subheading"><h2><?= $e(\mvc_translate('Oyun İçi Ürünler')) ?></h2><button type="button" class="btn za-button-neutral btn-sm" data-game-add-package><?= $e(\mvc_translate('Ürün Ekle')) ?></button></div>
            <div class="za-product-repeater" data-game-packages>
                <?php
                $usedPackageOrders = [];
                foreach ($pluginItems as $index => $entry) {
                    if (!is_array($entry)) continue;
                    $order = filter_var($entry['order'] ?? $index, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
                    if ($order === false || isset($usedPackageOrders[$order])) {
                        $order = max(array_merge([-1], array_keys($usedPackageOrders))) + 1;
                    }
                    $usedPackageOrders[$order] = true;
                    $gamePackage($order, $entry);
                }
                ?>
            </div>
            <div class="za-product-section" data-game-comparison <?= !$pluginItems ? 'hidden' : '' ?>>
                <div class="za-product-subheading"><h3><?= $e(\mvc_translate('Paket Karşılaştırması')) ?></h3><button type="button" class="btn za-button-neutral btn-sm" data-game-add-feature><?= $e(\mvc_translate('Özellik Ekle')) ?></button></div>
                <input type="hidden" name="<?= $editing ? 'comparisonFeatures2' : 'comparisonFeatures' ?>" value="<?= $e(json_encode($json($product['plugin_features'] ?? $product['featureComparison'] ?? []), JSON_UNESCAPED_UNICODE)) ?>" data-game-comparison-value>
                <div class="za-product-repeater" data-game-features></div>
            </div>
            <template data-game-package-template><?php $gamePackage(0, []); ?></template>
            <template data-game-server-template><?php $gameServer('servers', []); ?></template>
        </fieldset>
    <?php endif; ?>
    <?php foreach (['2' => 'skins', '3' => 'oneskins', '4' => 'cosmetics'] as $type => $prefix): ?>
        <?php if (!$creating && $gameType !== $type) continue; ?>
        <?php if ($creating && !isset($gameTypeChoices[$type])) continue; ?>
        <?php $entry = ($type === 4 ? $cosmeticItems : $skinItems)[0] ?? []; ?>
        <fieldset class="za-product-branch" data-game-kind="<?= $type ?>" data-product-tabbed data-product-pricing <?= $gameType !== $type ? 'hidden disabled' : '' ?>>
            <section class="za-product-section" data-product-tab="general">
            <h2><?= $e(\mvc_translate('Genel')) ?></h2>
            <div class="za-product-form-grid">
                <?php $gameSale($prefix, $entry, 'general'); ?>
                <?php if ($type === 2): ?>
                    <?php $input('skins[image]', \mvc_translate('Skin Görseli'), '', 'file', 'accept="image/*" data-product-cover-input'); ?>
                    <?php $skinImage = (string)($entry['image'] ?? ''); ?>
                    <?php if (!empty($GLOBALS['__ZONELY_LOCAL_PREVIEW__']) && preg_match('~^/Files/Assets/img/store/skins/(preview-[a-f0-9]+\.png)$~D', $skinImage, $demoImage)) {
                        $skinImage = getControllers('Products', 'ProductGalleryPreview') . '&image=' . $demoImage[1];
                    } ?>
                    <img class="za-product-cover" width="60" height="60" alt="<?= $e(\mvc_translate('Skin görseli')) ?>" data-product-cover-preview
                        <?= preg_match('~^/Files/Assets/img/store/skins/[A-Za-z0-9_.-]+$~D', $skinImage) || isset($demoImage[1]) ? 'src="' . $e($skinImage) . '"' : 'hidden' ?>>
                <?php elseif ($type === 3): ?>
                    <?php
                    $source = $entry['type'] ?? (!empty($entry['texture_value']) && empty($entry['mcname']) ? 'file' : 'name');
                    $keepTexture = ($editing || $copying) && $source === 'file' && !empty($entry['texture_value']) && !empty($entry['texture_sig']);
                    $decodedTexture = !empty($entry['texture_value']) ? $json(base64_decode((string)$entry['texture_value'], true)) : [];
                    $textureUrl = (string)($decodedTexture['textures']['SKIN']['url'] ?? '');
                    $textureUrl = preg_match('~^https?://textures\.minecraft\.net/texture/[a-f0-9]+$~iD', $textureUrl)
                        ? preg_replace('~^http:~', 'https:', $textureUrl) : '';
                    $selectInput('oneskins[type]', \mvc_translate('Skin Kaynağı'), $source, ['name' => \mvc_translate('Oyuncu Adı'), 'file' => \mvc_translate('PNG Dosyası')], 'data-skin-source');
                    $input('oneskins[mcname]', \mvc_translate('Minecraft Kullanıcı Adı'), $entry['mcname'] ?? '', 'text', 'required pattern="[A-Za-z0-9_]{1,16}" data-skin-choice="name"');
                    $input('oneskins[image]', \mvc_translate('Skin Dosyası'), '', 'file', ($keepTexture ? '' : 'required ') . 'accept="image/png" data-skin-choice="file" data-product-cover-input');
                    ?>
                    <img class="za-product-cover za-product-texture" width="64" height="64" alt="<?= $e(\mvc_translate('Skin dokusu')) ?>" data-product-cover-preview
                        <?= $textureUrl ? 'src="' . $e($textureUrl) . '"' : 'hidden' ?>>
                    <?php require __DIR__ . '/skin-preview.php'; ?>
                <?php else: ?>
                    <label class="za-product-field">
                        <span><?= $e(\mvc_translate('Kozmetik')) ?></span>
                        <select class="form-select" name="cosmetics[selected]" required data-product-cosmetic>
                            <option value=""><?= $e(\mvc_translate('Kozmetik seçin')) ?></option>
                            <?php if (isset($entry['cosmetic_type'], $entry['cosmetic_id'])): ?>
                                <option value="<?= $e(json_encode(['type' => $entry['cosmetic_type'], 'id' => $entry['cosmetic_id']])) ?>" selected>
                                    <?= $e($entry['cosmetic_type'] . ' #' . $entry['cosmetic_id']) ?>
                                </option>
                            <?php endif; ?>
                        </select>
                    </label>
                    <div class="za-cosmetic-images za-product-field-wide" role="img" aria-label="<?= $e(\mvc_translate('Kozmetik önizlemesi')) ?>"
                        data-product-cosmetic-images data-avatar-url="<?= $e(getControllers('Skin', '3dSkin') . '&scale=6&head=false&view') ?>" hidden></div>
                    <div class="za-product-field-wide" data-cosmetic-3d hidden>
                        <?php require __DIR__ . '/skin-preview.php'; ?>
                    </div>
                    <p class="za-status" role="status" data-product-cosmetic-status></p>
                <?php endif; ?>
            </div>
            </section>
            <?php foreach (['price' => \mvc_translate('Fiyat'), 'stock' => \mvc_translate('Limit')] as $section => $label): ?>
                <section class="za-product-section" data-product-tab="<?= $e($section) ?>">
                    <h2><?= $e($label) ?></h2>
                    <div class="za-product-form-grid"><?php $gameSale($prefix, $entry, $section); ?></div>
                </section>
            <?php endforeach; ?>
        </fieldset>
    <?php endforeach; ?>
</fieldset>
<template data-game-feature-template>
    <div class="za-product-repeat-row">
        <?php $input('featureName', \mvc_translate('Özellik'), '', 'text', 'required data-game-feature-name'); ?>
        <?php $input('featureDescription', \mvc_translate('Açıklama'), '', 'text', 'data-game-feature-description'); ?>
        <div class="za-product-field-wide za-product-form-grid" data-game-feature-values></div>
        <button type="button" class="btn btn-outline-secondary btn-sm" data-product-remove-row><?= $e(\mvc_translate('Kaldır')) ?></button>
    </div>
</template>
<template data-game-command-template><?php $gameCommand([]); ?></template>
