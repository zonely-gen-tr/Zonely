<?php
require_once __DIR__.'/../../I18n/Runtime.php';

$rewardGameMode=$rewardGameMode??(($_GET['mode']??'')==='SPIN'?'SPIN':'PICK');
$rewardGameKey=$rewardGameMode==='SPIN'?'spintowin':'choosetowin';
$rewardGameTitle=$rewardGameMode==='SPIN'?\mvc_i18n_label('ui_73fb2a9d663905b7'):\mvc_i18n_label('ui_e56f29c9c71e5904');
$rewardGameAdminAssets=true;
?>
<section id="rewardGamesAdmin" data-reward-app="admin" data-mode="<?= $rewardGameMode ?>" data-key="<?= $rewardGameKey ?>" data-api="/Files/Src/MVC/Http/Endpoints/reward-games.php">
 <div class="card shadow-sm">
  <div class="card-header align-items-center">
   <h3 class="card-title"><?= $rewardGameTitle ?></h3>
   <div class="card-toolbar flex-row-fluid justify-content-end gap-5"><div class="d-flex align-items-center position-relative my-1 gap-3 flex-wrap">
    <button type="button" class="btn btn-light-info" id="drawer_<?= $rewardGameKey ?>_add_button"><?= $rewardGameTitle ?> <?= htmlspecialchars(\mvc_i18n_label('ui_c872023ae0b9bb09'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></button>
    <button type="button" class="btn btn-light-danger d-none" id="deleteSelected<?= $rewardGameKey ?>Btn" data-rg-bulk-delete><?= htmlspecialchars(\mvc_i18n_label('ui_dd122751482c26c6'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?> <span data-rg-selected-count></span></button>
    <button type="button" class="btn btn-light-primary d-none" id="saveChanges<?= $rewardGameKey ?>Btn" data-rg-save-order><?= htmlspecialchars(\mvc_i18n_label('ui_161153de15cdb759'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></button>
    <input type="search" class="form-control form-control-solid rg-table-search" data-rg-search placeholder="Ara" aria-label="<?= $rewardGameTitle ?> ara">
   </div></div>
  </div>
  <div class="card-body py-2"><div data-rg-notice role="status" aria-live="polite"></div><div class="table-responsive">
   <table class="table table-row-bordered" id="<?= $rewardGameKey ?>Table" data-rg-table><thead><tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
    <th class="rg-handle-column"></th><th class="rg-check-column"><div class="form-check form-check-sm form-check-custom form-check-solid me-3"><input class="form-check-input" type="checkbox" data-rg-select-all aria-label="<?= htmlspecialchars(\mvc_i18n_label('ui_e4f64f0f7d8fc65e'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"></div></th>
    <th class="min-w-200px"><?= $rewardGameTitle ?></th><th class="min-w-120px"><?= htmlspecialchars(\mvc_i18n_label('ui_54dd16e5c074b590'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></th><th class="min-w-100px"><?= htmlspecialchars(\mvc_i18n_label('ui_b0b492028ebc7324'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></th><th class="min-w-180px"><?= htmlspecialchars(\mvc_i18n_label('ui_67caf553466a410f'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></th><th class="min-w-120px text-end"><?= htmlspecialchars(\mvc_i18n_label('ui_26086b20c3027bdd'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></th>
   </tr></thead><tbody class="fw-bold text-gray-600 align-middle"></tbody></table>
  </div></div>
 </div>
 <form id="<?= $rewardGameKey ?>CreateForm" data-rg-form novalidate>
  <div id="drawer_<?= $rewardGameKey ?>_add" class="bg-white drawer drawer-end" data-zonely-drawer="true" data-zonely-drawer-activate="true" data-zonely-drawer-toggle="#drawer_<?= $rewardGameKey ?>_add_button" data-zonely-drawer-close="#drawer_<?= $rewardGameKey ?>_add_close" data-zonely-drawer-overlay="true" data-zonely-drawer-width="{default:'96%', 'md':'1100px'}"><div class="card rounded-0 w-100">
   <div class="card-header pe-5"><div class="card-title"><span class="fs-4 fw-bolder" data-rg-form-title><?= $rewardGameTitle ?> <?= htmlspecialchars(\mvc_i18n_label('ui_c872023ae0b9bb09'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></span></div><div class="card-toolbar"><button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_<?= $rewardGameKey ?>_add_close" data-zonely-drawer-dismiss="true" aria-label="Kapat">×</button></div></div>
   <div class="card-body hover-scroll-overlay-y rg-drawer-body"><div class="border rounded p-4 mb-3 card col-12">
    <nav class="nav nav-tabs mb-3 border-0" role="tablist"><?php foreach(['general'=>\mvc_i18n_label('ui_078207ed8d40e776'),'pricing'=>\mvc_i18n_label('ui_f340595303e3ca1d'),'rewards'=>\mvc_i18n_label('ui_b26665f9b650a3c2'),'limits'=>\mvc_i18n_label('ui_efdf4c3616d28284')]as $tab=>$label): ?><button class="nav-link btn btn-active-light btn-color-muted" type="button" role="tab" data-rg-tab="<?= $tab ?>" aria-selected="<?= $tab==='general'?'true':'false' ?>"><?= $label ?></button><?php endforeach; ?></nav>
    <input type="hidden" name="id" value="0"><input type="hidden" name="mode" value="<?= $rewardGameMode ?>">
    <section data-rg-panel="general"><label class="form-label w-100 mb-4"><?= htmlspecialchars(\mvc_i18n_label('ui_c54a9486f6f6d7e5'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?><input class="form-control mt-2" name="name" maxlength="80" required></label><label class="form-check form-check-custom form-check-solid"><input class="form-check-input" name="active" type="checkbox" checked><span class="form-check-label"><?= htmlspecialchars(\mvc_i18n_label('ui_cdbc1ca42faa1700'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></span></label></section>
    <section data-rg-panel="pricing" hidden><label class="form-label w-100"><?= htmlspecialchars(\mvc_i18n_label('ui_85cf095da3e3fc42'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?><input class="form-control mt-2" name="price" type="number" min="0" max="1000000" step="0.01" value="0" required></label></section>
    <section data-rg-panel="rewards" hidden><button class="btn btn-light-primary mb-3" type="button" data-rg-add-reward><?= htmlspecialchars(\mvc_i18n_label('ui_2075776ff5633c4d'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></button><div data-rg-reward-fields></div></section>
    <section data-rg-panel="limits" hidden><label class="form-label w-100 mb-4"><?= htmlspecialchars(\mvc_i18n_label('ui_9f6d350920f2679b'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?><input class="form-control mt-2" name="interval" type="number" min="0" max="604800" value="86400" required></label><label class="form-label w-100 mb-4"><?= htmlspecialchars(\mvc_i18n_label('ui_c4d7e1d389f57a07'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?><input class="form-control mt-2" name="limit" type="number" min="0" max="1000000" value="0" required></label><label class="form-label w-100"><?= htmlspecialchars(\mvc_i18n_label('ui_0a6347b38473aeec'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?><input class="form-control mt-2" name="history_limit" type="number" min="1" max="50" value="10" required></label></section>
   </div></div>
   <div class="card-footer d-flex justify-content-between align-items-center gap-3"><button type="button" data-zonely-drawer-dismiss="true" class="btn btn-light-danger"><?= htmlspecialchars(\mvc_i18n_label('ui_8025c2941b975c10'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></button><span data-rg-form-notice role="status"></span><button type="submit" class="btn btn-light-primary"><?= htmlspecialchars(\mvc_i18n_label('ui_6b3a3bf1197dc307'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></button></div>
  </div></div>
 </form>
</section>
