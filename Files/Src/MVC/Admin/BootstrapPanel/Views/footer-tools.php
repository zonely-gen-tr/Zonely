<?php
$localPanel = !empty($GLOBALS['__ZONELY_LOCAL_PREVIEW__']);
require_once __ROOT__ . '/Files/Src/MVC/I18n/SiteLocale.php';
$localeNames = \ZonelySiteLocale::locales();
$selectedLocale = (string)($_SESSION['countryFlags'] ?? $_SESSION['language'] ?? 'tr_TR');
$panelLanguages = [];
if ($localPanel) {
    foreach ($localeNames as $locale => $meta) {
        if (\ZonelySiteLocale::available($locale)) $panelLanguages[$locale] = $meta['name'];
    }
} elseif ($db instanceof \PDO) {
    try {
        $languageRows = $db->query('SELECT name FROM languages WHERE COALESCE(is_active, 1) = 1 ORDER BY row_order, id');
        foreach ($languageRows->fetchAll(\PDO::FETCH_COLUMN) as $locale) {
            $panelLanguages[$locale] = $localeNames[$locale]['name'] ?? $locale;
        }
    } catch (\PDOException $error) {
        error_log('Zonely admin language menu: ' . $error->getMessage());
    }
}
?>
<div class="za-footer-tools">
    <?php if ($panelLanguages): ?>
        <select class="form-select form-select-sm" data-panel-language
            <?= $localPanel ? 'data-demo' : 'data-endpoint="' . $e(getControllers('Languages', 'LanguagesSwitchController')) . '"' ?>
            aria-label="<?= $e(\mvc_translate('Dil')) ?>">
            <?php foreach ($panelLanguages as $locale => $label): ?>
                <option value="<?= $e($locale) ?>" <?= $selectedLocale === $locale ? 'selected' : '' ?>><?= $e($label) ?></option>
            <?php endforeach; ?>
        </select>
    <?php endif; ?>
    <button class="btn za-icon-button" type="button" data-panel-appearance-open aria-haspopup="dialog"
        aria-controls="za-appearance-drawer" aria-label="<?= $e(\mvc_translate('Görünüm Paketleri')) ?>">
        <?= $icon('droplet') ?>
    </button>
</div>
