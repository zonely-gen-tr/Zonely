<?php
require_once __DIR__.'/../../I18n/Runtime.php';

$communityProfileUser=$communityProfileUser??null;
$communityPassOnly=$communityPassOnly??(($_GET['route']??'')==='main.season-pass');
if (\Zonely\MVC\Views\BootstrapInterior::developerEnabled()) {
    require __DIR__ . '/developer-seasons.php';
    require __DIR__ . '/public-assets.php';
    return;
}
$communityBootstrap = \Zonely\MVC\Views\BootstrapInterior::start(require __DIR__ . '/bootstrap-layout.php');
?>
<section class="zn-seasons-page community-seasons season-experience container-xxl py-4" data-community-seasons data-detail-id="<?= $communityPassOnly?0:(int)($_GET['season']??0) ?>" data-view="<?= $communityPassOnly?'pass':'ranking' ?>" data-logged-user-id="<?= (int)($GLOBALS['getAccount']['id']??0) ?>" data-api="/Files/Src/MVC/Http/Endpoints/community.php" <?php if($communityProfileUser!==null): ?>data-user-id="<?= (int)$communityProfileUser ?>" data-profile-mode="1"<?php endif; ?>>
 <p class="season-notice" data-community-notice role="status" aria-live="polite"></p>
 <?php if(!$communityPassOnly): ?>
 <div data-season-index>
  <div class="season-index-heading"><h2><?= htmlspecialchars(\mvc_i18n_label('ui_d4c25eeefd2a3476'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></h2></div>
  <div class="season-discovery-grid" data-season-gallery></div>
 </div>
 <div class="season-ranking-surface" data-season-board hidden>
  <div class="season-board-toolbar">
   <label class="season-picker"><span class="visually-hidden"><?= htmlspecialchars(\mvc_i18n_label('ui_113bb4036d8fdb8a'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></span><select class="form-select" data-community-season aria-label="<?= htmlspecialchars(\mvc_i18n_label('ui_79e10cabce4f3be4'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"></select></label>
   <label class="season-picker season-week-picker"><span class="visually-hidden"><?= htmlspecialchars(\mvc_i18n_label('ui_46a07cdf9a154d5d'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></span><select class="form-select" data-community-period aria-label="<?= htmlspecialchars(\mvc_i18n_label('ui_4a6d60a9ea08708e'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"></select></label>
  </div>
  <div data-season-detail hidden>
   <div class="season-podium-scene"><div class="season-podium-light" aria-hidden="true"></div><div data-community-podium class="season-podium" aria-label="<?= htmlspecialchars(\mvc_i18n_label('ui_bed19fd4e5b92b9d'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"></div></div>
   <div class="season-ranking-table" data-community-table-wrap>
    <div class="season-table-toolbar"><h3><?= htmlspecialchars(\mvc_i18n_label('ui_e4d9e3141fc01edf'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></h3><label class="season-table-search"><span class="visually-hidden"><?= htmlspecialchars(\mvc_i18n_label('ui_075ed42ee9767f2f'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></span><input class="form-control" type="search" placeholder="<?= htmlspecialchars(\mvc_i18n_label('ui_075ed42ee9767f2f'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>" data-community-search aria-label="<?= htmlspecialchars(\mvc_i18n_label('ui_075ed42ee9767f2f'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"></label></div>
    <div class="table-responsive"><table class="table align-middle" data-community-table><thead></thead><tbody></tbody></table></div>
   </div>
   <section class="season-end-rewards" data-season-end-rewards aria-label="<?= htmlspecialchars(\mvc_i18n_label('ui_070f0ce47e8386a6'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"><h3><?= htmlspecialchars(\mvc_i18n_label('ui_070f0ce47e8386a6'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></h3><div class="season-end-reward-grid" data-season-end-reward-list></div></section>
  </div>
 </div>
 <?php else: ?>
 <div class="season-pass-picker"><label class="form-label" for="community-pass-select">Sezon Bileti</label><select id="community-pass-select" class="form-select" data-community-season aria-label="<?= htmlspecialchars(\mvc_i18n_label('ui_79e10cabce4f3be4'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"><option value=""><?= htmlspecialchars(\mvc_i18n_label('ui_115e62b3f075bf7e'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></option></select></div>
 <div class="season-discovery-grid" data-season-gallery></div>
 <div data-season-detail hidden>
  <div class="card season-pass-surface" data-community-pass><div class="card-header align-items-center"><h3 class="card-title" data-pass-title>Sezon Bileti</h3><div class="card-toolbar"><button type="button" class="btn btn-primary" data-pass-buy hidden></button></div></div><div class="card-body"><div class="d-flex flex-wrap justify-content-between gap-3 mb-3"><strong data-pass-level></strong><span data-pass-progress-text></span></div><progress data-pass-progress class="community-progress" value="0" max="100"></progress><h4 class="my-5" data-pass-rewards-title><?= htmlspecialchars(\mvc_i18n_label('ui_a48aa2f156020f95'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></h4><div class="community-reward-track" data-pass-track tabindex="0" aria-label="<?= htmlspecialchars(\mvc_i18n_label('ui_bcc8998838bccf6e'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"></div><p data-pass-notice role="status" aria-live="polite"></p></div></div>
 </div>
 <?php endif; ?>
</section>
<?php if ($communityBootstrap) ob_end_flush(); require __DIR__.'/public-assets.php'; ?>
