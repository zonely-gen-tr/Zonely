<dialog class="za-drawer za-appearance-drawer" id="za-appearance-drawer" data-panel-appearance-drawer aria-labelledby="za-appearance-title">
    <div class="za-appearance-frame">
        <header class="za-drawer-head">
            <h2 id="za-appearance-title"><?= $e(\mvc_translate('Tema Kişiselleştirme')) ?></h2>
            <button class="btn za-icon-button" type="button" data-panel-appearance-close aria-label="<?= $e(\mvc_translate('Kapat')) ?>" autofocus><?= $icon('close') ?></button>
        </header>
        <div class="za-drawer-body za-appearance-scroll">
            <section class="za-appearance-section" aria-labelledby="za-appearance-layout-title">
                <h3 id="za-appearance-layout-title"><?= $e(\mvc_translate('Yerleşim')) ?></h3>
                <div class="za-appearance-layouts" role="group" aria-labelledby="za-appearance-layout-title">
                    <?php foreach (['top' => \mvc_translate('Üst şerit'), 'rail' => \mvc_translate('Yan menü'), 'rail-compact' => \mvc_translate('Kompakt')] as $layout => $label): ?>
                        <button class="za-appearance-card" type="button" data-panel-nav-choice="<?= $e($layout) ?>" aria-pressed="<?= $layout === 'top' ? 'true' : 'false' ?>">
                            <span class="za-layout-preview" aria-hidden="true"><span></span><span></span><span></span></span>
                            <span class="za-appearance-name"><?= $e($label) ?></span>
                            <span class="za-appearance-check" aria-hidden="true"><?= $icon('check') ?></span>
                        </button>
                    <?php endforeach; ?>
                </div>
            </section>
            <section class="za-appearance-section" aria-labelledby="za-appearance-secondary-title">
                <h3 id="za-appearance-secondary-title"><?= $e(\mvc_translate('İkincil menü')) ?></h3>
                <div class="za-appearance-secondary" role="group" aria-labelledby="za-appearance-secondary-title">
                    <button class="btn btn-light" type="button" data-panel-secondary-choice="show" aria-pressed="true"><?= $e(\mvc_translate('Göster')) ?></button>
                    <button class="btn btn-light" type="button" data-panel-secondary-choice="hide" aria-pressed="false"><?= $e(\mvc_translate('Gizle')) ?></button>
                </div>
            </section>
            <section class="za-appearance-section" aria-labelledby="za-appearance-packs-title">
                <h3 id="za-appearance-packs-title"><?= $e(\mvc_translate('Görünüm Paketleri')) ?></h3>
                <div class="za-appearance-grid">
                    <?php foreach ($appearancePresets as $id => [$label, $accent, $background, $navigationColor, $surface, $input]): ?>
                        <button type="button" class="za-appearance-card" data-panel-preset="<?= $e($id) ?>"
                            aria-pressed="<?= $id === 'graphite' ? 'true' : 'false' ?>">
                            <span class="za-appearance-preview" aria-hidden="true"
                                style="--preview-accent:<?= $e($accent) ?>;--preview-bg:<?= $e($background) ?>;--preview-nav:<?= $e($navigationColor) ?>;--preview-input:<?= $e($input) ?>">
                                <span></span><span></span><span></span>
                            </span>
                            <span class="za-appearance-name"><?= $e(\mvc_translate($label)) ?></span>
                            <span class="za-appearance-check" aria-hidden="true"><?= $icon('check') ?></span>
                        </button>
                    <?php endforeach; ?>
                </div>
            </section>
        </div>
    </div>
</dialog>
