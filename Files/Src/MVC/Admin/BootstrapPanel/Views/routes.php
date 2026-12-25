<?php
$routeText = static fn (string $key): string => mvc_i18n_label($key);
$routeColumns = ['name' => $routeText('ui_81f15040ea64a48f'), 'canonical' => $routeText('ui_ab1b3c537335007a'),
    'path' => $routeText('ui_aa2337e7b9a1e099')];
?>
<section class="card" data-route-manager data-endpoint="/Files/Src/MVC/Http/Endpoints/navigation.php"
    data-message-edit="<?= $e(_('Rotayı Düzenle')) ?>"
    data-message-redirect="<?= $e($routeText('ui_d6ce181689e62211')) ?>"
    data-message-alias="<?= $e($routeText('ui_ffeff59d48ccb358')) ?>"
    data-message-params="<?= $e($routeText('ui_50dabe32f45d9953')) ?>"
    data-message-alias-hint="<?= $e($routeText('ui_22dab0a73db4c43a')) ?>"
    data-message-redirect-hint="<?= $e(_('Başka bir siteye ait HTTPS bağlantısını girin.')) ?>"
    data-message-missing="<?= $e(_('Bu rota artık listede bulunmuyor.')) ?>"
    data-message-updated="<?= $e(_('Rotalar güncellendi.')) ?>"
    data-empty-text="<?= $e($routeText('ui_348cb38265478b28')) ?>"
    data-message-saved-stale="<?= $e(_('Değişiklik kaydedildi. Güncel listeyi yüklemek için Yenile’yi seçin.')) ?>">
    <div data-route-list>
    <header class="card-header za-card-head za-route-toolbar">
        <h1><?= $e($title) ?></h1>
        <select class="form-select" data-route-scope aria-label="<?= $e($routeText('ui_78d531b2ef55822e')) ?>">
            <option value="theme"><?= $e($routeText('ui_160def9cc5173fe2')) ?></option>
            <option value="admin"><?= $e($routeText('ui_7a3f4430455a6c31')) ?></option>
        </select>
        <button class="btn za-icon-button za-route-search-toggle" type="button" data-route-search-toggle aria-controls="za-route-search" aria-expanded="false" aria-label="<?= $e(_('Rota ara')) ?>" data-tip="<?= $e(_('Rota ara')) ?>"><?= $icon('search') ?></button>
        <button class="btn za-button-neutral" type="button" data-route-add disabled><?= $icon('plus') ?> <?= $e($routeText('ui_b26bd0ad683e0041')) ?></button>
    </header>
    <div class="za-route-search" id="za-route-search" hidden><input class="form-control" type="search" data-route-search placeholder="<?= $e(_('Arama Yap')) ?>" aria-label="<?= $e(_('Rota ara')) ?>"></div>
    <p class="za-status" data-route-status role="status"><?= $e(_('Rotalar yükleniyor…')) ?></p>
    <button class="btn btn-outline-secondary za-route-retry" type="button" data-route-retry hidden><?= $e(_('Yenile')) ?></button>
    <div class="table-responsive">
        <table class="table align-middle za-route-table mb-0" role="table">
            <thead>
                <tr>
                    <?php foreach ($routeColumns as $key => $label): ?>
                        <th scope="col" <?= $key === 'name' ? 'aria-sort="ascending"' : '' ?>><button type="button" data-route-sort="<?= $e($key) ?>"><?= $e($label) ?> <span aria-hidden="true"></span></button></th>
                    <?php endforeach; ?>
                    <th scope="col"><?= $e($routeText('ui_1a6c32306196cf8a')) ?></th>
                    <th scope="col" class="text-end"><?= $e($routeText('ui_26086b20c3027bdd')) ?></th>
                </tr>
            </thead>
            <tbody role="rowgroup" data-route-rows></tbody>
        </table>
    </div>
    <template data-route-row>
        <tr role="row">
            <th scope="row" role="rowheader" data-route-name></th>
            <td role="cell"><span class="za-route-mobile-label"><?= $e($routeColumns['canonical']) ?></span><code data-route-canonical></code></td>
            <td role="cell"><span class="za-route-mobile-label"><?= $e($routeColumns['path']) ?></span><code data-route-path></code></td>
            <td role="cell">
                <label class="form-check form-switch mb-0 za-route-switch" data-route-status-control>
                    <input class="form-check-input" type="checkbox" role="switch" data-route-toggle>
                    <span data-route-enabled><?= $e($routeText('ui_cdbc1ca42faa1700')) ?></span>
                    <span data-route-disabled><?= $e($routeText('ui_944009dc0ea54160')) ?></span>
                </label>
            </td>
            <td role="cell">
                <details class="dropdown za-route-actions" data-sq-dt-actions="native">
                    <summary class="btn za-icon-button" aria-label="<?= $e(_('İşlemler')) ?>"><?= $icon('more') ?></summary>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><button type="button" class="dropdown-item" data-route-edit><?= $icon('edit') ?> <?= $e(_('Rotayı Düzenle')) ?></button></li>
                        <li><button type="button" class="dropdown-item text-danger" data-route-delete hidden><?= $e(_('Sil')) ?></button></li>
                    </ul>
                </details>
            </td>
        </tr>
    </template>
    <footer class="card-footer za-route-pagination">
        <label class="za-route-page-size"><?= $e(_('Sayfada')) ?>
        <select class="form-select form-select-sm w-auto" id="za-route-limit" data-route-limit aria-label="<?= $e(_('Sayfa başına rota')) ?>">
            <?php foreach ([10, 25, 50, 100] as $limit): ?><option><?= $limit ?></option><?php endforeach; ?>
        </select> <?= $e(_('kayıt')) ?></label>
        <span data-route-count aria-live="polite"></span>
        <div class="btn-group" role="group" aria-label="<?= $e(_('Sayfalar')) ?>">
            <button class="btn btn-outline-secondary btn-sm" type="button" data-route-prev disabled aria-label="<?= $e(_('Önceki sayfa')) ?>">‹</button>
            <span class="visually-hidden" data-route-page>1</span>
            <span class="za-route-page-links" data-route-page-links></span>
            <button class="btn btn-outline-secondary btn-sm" type="button" data-route-next disabled aria-label="<?= $e(_('Sonraki sayfa')) ?>">›</button>
        </div>
    </footer>
    </div>
    <section class="za-route-editor" data-route-editor aria-labelledby="za-route-title" hidden>
        <form data-route-form>
            <header class="card-header za-card-head">
                <h1 id="za-route-title"><?= $e(_('Rota Ekle')) ?></h1>
                <button class="btn za-button-neutral" type="button" data-route-return><?= $e(_('Rota Filtrelerine Dön')) ?></button>
            </header>
            <div class="za-drawer-body">
                <input type="hidden" name="id">
                <input type="hidden" name="kind">
                <input type="hidden" name="origin">
                <input type="hidden" name="lastUrl">
                <p class="za-route-context mb-0" data-route-context hidden><?= $e($routeColumns['canonical']) ?> <code data-route-current></code></p>
                <label class="form-label" data-route-source>
                    <?= $e(_('Kaynak Rota')) ?>
                    <input class="form-control" name="redirectPath" maxlength="500" autocomplete="off">
                </label>
                <label class="form-label">
                    <?= $e(_('Rota Adı')) ?>
                    <input class="form-control" name="name" maxlength="180">
                </label>
                <label class="form-label">
                    <span data-route-target><?= $e(_('Yeni Rota')) ?></span>
                    <input class="form-control" name="newUrl" maxlength="2000" required aria-describedby="za-route-hint">
                </label>
                <p class="za-muted mb-0" id="za-route-hint" data-route-hint></p>
                <p class="za-status" data-route-form-status role="status"></p>
            </div>
            <footer class="za-drawer-actions">
                <button type="button" class="btn btn-outline-secondary" data-route-return><?= $e(_('Vazgeç')) ?></button>
                <button type="submit" class="btn btn-primary"><?= $e(_('Kaydet')) ?></button>
            </footer>
        </form>
    </section>
    <section class="za-route-editor" data-route-confirm aria-labelledby="za-confirm-title" hidden>
        <header class="card-header za-card-head"><h1 id="za-confirm-title"><?= $e(_('Rota silinsin mi?')) ?></h1>
            <button class="btn za-button-neutral" type="button" data-route-return><?= $e(_('Rota Filtrelerine Dön')) ?></button>
        </header>
        <div class="za-drawer-body">
            <span data-route-delete-name></span>
            <code data-route-delete-path></code>
            <p class="za-muted mb-0" data-route-delete-copy="<?= $e($routeText('ui_590c96befa25085b')) ?>"
                data-route-redirect-copy="<?= $e(_('Yönlendirme kaldırılacak ve bu adres artık açılmayacak.')) ?>" data-route-delete-description></p>
            <p class="za-status" data-route-delete-status role="status"></p>
        </div>
        <footer class="za-drawer-actions">
            <button class="btn btn-outline-secondary" type="button" data-route-return><?= $e(_('Vazgeç')) ?></button>
            <button class="btn btn-danger" type="button" data-route-delete-submit><?= $e($routeText('ui_dd122751482c26c6')) ?></button>
        </footer>
    </section>
</section>
