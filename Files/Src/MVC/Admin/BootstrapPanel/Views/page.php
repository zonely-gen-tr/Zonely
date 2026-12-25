<main id="zonely_content" class="za-content" tabindex="-1"
    data-panel-page="<?= $e($view) ?>" data-title="<?= $e($title) ?>" data-path="<?= $e($path) ?>" data-group="<?= $e($group) ?>"
    data-parent-path="<?= $e($parentPath ?? $path) ?>" data-breadcrumb="<?= $e($view === 'dashboard' ? \mvc_translate('Kullanıcı Yönetimi') : $title) ?>">
    <?php require $views . '/' . $view . '.php'; ?>
</main>
