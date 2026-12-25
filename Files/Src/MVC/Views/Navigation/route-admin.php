<?php
$routeLabel = static fn (string $key): string => htmlspecialchars(mvc_i18n_label($key), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<section class="card shadow-sm" data-route-admin>
    <div class="card-header align-items-center">
        <h3 class="card-title"><?= $routeLabel('ui_5c81e5486c5c1fb7') ?></h3>
        <div class="card-toolbar gap-3">
            <select class="form-select" data-route-scope aria-label="<?= $routeLabel('ui_78d531b2ef55822e') ?>">
                <option value="theme"><?= $routeLabel('ui_160def9cc5173fe2') ?></option>
                <option value="admin"><?= $routeLabel('ui_7a3f4430455a6c31') ?></option>
            </select>
            <input class="form-control" type="search" data-route-search placeholder="<?= $routeLabel('ui_7a7f5dd2aa395b31') ?>" aria-label="<?= $routeLabel('ui_49b2f4e1d7408bee') ?>">
            <button type="button" class="btn btn-light-primary text-nowrap" data-route-add><i data-feather="plus"></i> <?= $routeLabel('ui_b26bd0ad683e0041') ?></button>
        </div>
    </div>
    <div class="card-body">
        <p data-route-notice role="status" aria-live="polite"></p>
        <div class="table-responsive">
            <table id="routeFiltersTable" class="table table-row-bordered align-middle" data-route-table>
                <thead><tr>
                    <th><?= $routeLabel('ui_81f15040ea64a48f') ?></th>
                    <th><?= $routeLabel('ui_ab1b3c537335007a') ?></th>
                    <th><?= $routeLabel('ui_aa2337e7b9a1e099') ?></th>
                    <th><?= $routeLabel('ui_1a6c32306196cf8a') ?></th>
                    <th class="text-end"><?= $routeLabel('ui_26086b20c3027bdd') ?></th>
                </tr></thead>
                <tbody data-route-rows></tbody>
            </table>
        </div>
    </div>
    <div class="modal fade" tabindex="-1" data-route-modal>
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <form class="modal-content" data-route-form>
                <div class="modal-header">
                    <h3 class="modal-title"><?= $routeLabel('ui_29f320cbba006d91') ?></h3>
                    <button type="button" class="btn btn-sm btn-icon" data-bs-dismiss="modal" aria-label="<?= $routeLabel('ui_8025c2941b975c10') ?>"><i data-feather="x"></i></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" value="0">
                    <input type="hidden" name="origin" value="custom">
                    <input type="hidden" name="kind" value="alias">
                    <input type="hidden" name="lastUrl" value="">
                    <label class="form-label w-100 mb-5" data-route-local hidden>
                        <?= $routeLabel('ui_1e406a889a4dd635') ?>
                        <input class="form-control mt-2" name="redirectPath" maxlength="500" autocomplete="off">
                    </label>
                    <label class="form-label w-100 mb-5">
                        <?= $routeLabel('ui_c3d8af7ca6add43b') ?>
                        <input class="form-control mt-2" name="name" maxlength="180" placeholder="<?= $routeLabel('ui_315ffdf1f3e41d79') ?>">
                    </label>
                    <label class="form-label w-100">
                        <span data-route-target-label><?= $routeLabel('ui_ffeff59d48ccb358') ?></span>
                        <input class="form-control mt-2" name="newUrl" maxlength="2000" required placeholder="/magaza">
                    </label>
                    <p class="text-muted mt-3 mb-0" data-route-parameters></p>
                    <p class="text-danger mt-3" data-route-form-notice role="status"></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal"><?= $routeLabel('ui_8025c2941b975c10') ?></button>
                    <button class="btn btn-primary" type="submit"><?= $routeLabel('ui_33802c4b04c94b46') ?></button>
                </div>
            </form>
        </div>
    </div>
</section>
