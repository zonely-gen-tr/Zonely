<?php
require_once __DIR__.'/../../I18n/Runtime.php';

$rewardGameMode = in_array($rewardGameMode ?? '', ['SPIN', 'PICK'], true) ? $rewardGameMode : '';
$rewardGameTitle = $rewardGameMode === 'SPIN' ? \mvc_i18n_label('ui_73fb2a9d663905b7') : ($rewardGameMode === 'PICK' ? \mvc_i18n_label('ui_e56f29c9c71e5904') : \mvc_i18n_label('ui_d2115b8dd1af40f7'));
?>
<main id="rewardGames" data-reward-app="public" data-mode="<?= $rewardGameMode ?>" data-api="/Files/Src/MVC/Http/Endpoints/reward-games.php">
 <div class="rg-head"><h1><?= $rewardGameTitle ?></h1><strong data-rg-balance></strong></div>
 <div data-rg-notice role="status" aria-live="polite"></div>
 <div class="rg-grid" data-rg-games></div>
 <section class="rg-panel" data-rg-play hidden>
  <div class="rg-head"><h2 data-rg-title></h2><button type="button" data-rg-close><?= htmlspecialchars(\mvc_i18n_label('ui_8025c2941b975c10'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></button></div>
  <div class="rg-play-layout"><div><div class="rg-wheel-wrap" data-rg-wheel-wrap><span class="rg-wheel-pointer" aria-hidden="true">▼</span><div class="rg-wheel" data-rg-wheel><span class="rg-wheel-hub"><?= htmlspecialchars(\mvc_i18n_label('ui_91ad48683ae375dc'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></span></div></div><div class="rg-picks" data-rg-picks></div></div>
   <div><h3><?= htmlspecialchars(\mvc_i18n_label('ui_b26665f9b650a3c2'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></h3><ul class="rg-rewards" data-rg-pool></ul><p data-rg-limits></p><button type="button" class="rg-primary" data-rg-start><?= htmlspecialchars(\mvc_i18n_label('ui_14dcf8b20c1c1e9e'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></button><p data-rg-result role="status" aria-live="polite"></p></div>
  </div>
  <h3><?= htmlspecialchars(\mvc_i18n_label('ui_7fd1ecadf4a8fa04'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></h3><div data-rg-recent></div>
 </section>
</main>
