<?php $communityBootstrap = \Zonely\MVC\Views\BootstrapInterior::start(require __DIR__ . '/bootstrap-layout.php'); ?>
<section class="community-profile-cards" data-community-season-cards
    <?= \Zonely\MVC\Views\BootstrapInterior::developerEnabled() ? 'data-season-card-links="false"' : '' ?>
    data-user-id="<?= (int)$communityProfileUser ?>" data-api="/Files/Src/MVC/Http/Endpoints/community.php">
    <p data-season-cards-notice role="status" aria-live="polite"></p>
    <div class="community-season-card-grid" data-season-cards></div>
</section>
<?php if ($communityBootstrap) ob_end_flush(); require __DIR__.'/public-assets.php'; ?>
