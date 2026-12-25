<?php
if (!defined('ZONELY_LOTTERY_REVIEW')) { http_response_code(404); exit; }

require_once __DIR__.'/lottery-admin-data.php';
$escape = static fn(string $value): string => htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
$lotterySettings = zonelyDemoLotterySettings(new DateTimeImmutable('now', new DateTimeZone('Europe/Istanbul')));
$prizes = array_slice(zonelyLotteryPublicPrizes($lotterySettings), 0, $lotterySettings['winnerCount']);
$coverUrl = zonelyLotteryAdminCoverPath($lotterySettings);
$serverIds = $lotterySettings['servers'] ?? ($lotterySettings['server'] ? [$lotterySettings['server']] : []);
$lotteryServers = array_intersect_key(zonelyLotteryAdminServers(), array_flip($serverIds));

$t = static fn(string $label): string => $escape(zonelyLotteryText($label));
if (!isset($lotterySettings['reviewId'])): ?>
    <main class="developer-page developer-page--event">
        <div class="developer-page-body">
            <h1 class="developer-page-title mb-4"><?= $t('Piyango') ?></h1>
            <p class="text-body-secondary mb-0"><?= $t('Henüz kayıt yok.') ?></p>
        </div>
    </main>
<?php return; endif;
?>
<main class="developer-page developer-page--event" data-developer-view="main.lottery" data-lottery-demo data-lottery-lang="<?= $escape(zonelyLotteryLanguage()) ?>" data-lottery-labels="<?= $escape(json_encode(zonelyLotteryMessages(), JSON_UNESCAPED_UNICODE)) ?>">
    <div class="developer-page-body">
        <div data-lottery-overview>
            <h1 class="developer-page-title mb-4"><?= $t('Piyango') ?></h1>
            <div class="row g-4">
                <div class="col-12 col-xl-9">
                    <section class="card mb-4" aria-labelledby="round-title">
                        <?php if ($coverUrl): ?>
                            <div class="ratio ratio-21x9"><img class="card-img-top object-fit-cover" src="<?= $escape($coverUrl) ?>" alt=""></div>
                        <?php endif; ?>
                        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <h2 id="round-title" class="card-title"><?= $t($lotterySettings['title']) ?></h2>
                            <span class="badge text-bg-success" data-round-status><?= $t('Katılım açık') ?></span>
                        </div>
                        <div class="card-body">
                            <div class="d-flex flex-wrap justify-content-between align-items-center column-gap-4 row-gap-3">
                                <div>
                                    <span class="small text-body-secondary d-block"><?= $t('Piyango tarihi') ?></span>
                                    <time class="fw-semibold" data-round-date>–</time>
                                </div>
                                <div class="d-flex gap-2" aria-label="<?= $t('Kalan süre') ?>">
                                    <?php foreach (['Gün', 'Saat', 'Dakika', 'Saniye'] as $index => $label): ?>
                                        <div class="bg-body-tertiary rounded-2 text-center px-2 py-1">
                                            <strong class="d-block font-monospace fs-5" data-count="<?= $index ?>">–</strong>
                                            <span class="small text-body-secondary"><?= $t($label) ?></span>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer">
                            <div class="d-flex flex-wrap align-items-center gap-2">
                                <?php foreach ($lotteryServers ?: [zonelyLotteryText('Tüm sunucular')] as $server): ?>
                                    <span class="badge text-bg-secondary"><?= $escape($server) ?></span>
                                <?php endforeach; ?>
                                <button type="button" class="btn btn-outline-secondary ms-auto" data-open-lottery-tickets><?= $t('Biletlerim') ?></button>
                                <span class="small text-body-secondary ms-md-auto"><strong data-round-total>–</strong> <?= $t('toplam bilet') ?></span>
                            </div>
                        </div>
                    </section>

                    <section class="mb-4" aria-labelledby="lottery-products-title">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                            <h2 id="lottery-products-title" class="h5 mb-0"><?= $t('Biletler') ?></h2>
                            <span class="small text-body-secondary" data-lottery-wallet hidden><?= $t('Bakiye') ?> <strong data-lottery-balance></strong></span>
                        </div>
                        <div class="row g-3">
                            <div class="col-12 col-md-6" data-free-product>
                                <article class="card h-100"><div class="card-body d-flex flex-wrap align-items-center justify-content-between gap-3">
                                    <div><span class="badge text-bg-success mb-2"><?= $t('Ücretsiz') ?></span><h3 class="h6 mb-0"><?= $t('Günlük Bilet') ?></h3></div>
                                    <button type="button" class="btn btn-primary" data-lottery-claim disabled><?= $t('Ücretsiz Bilet Al') ?></button>
                                </div></article>
                            </div>
                            <div class="col-12 col-md-6" data-paid-product>
                                <article class="card h-100"><div class="card-body d-flex flex-wrap align-items-center justify-content-between gap-3">
                                    <div><span class="badge text-bg-primary mb-2"><?= $t('Ücretli') ?></span><h3 class="h6 mb-0" data-lottery-price></h3></div>
                                    <button type="button" class="btn btn-outline-primary" data-lottery-buy disabled><?= $t('Ücretli Bilet Al') ?></button>
                                </div></article>
                            </div>
                        </div>
                    </section>

                    <section class="mb-4" aria-labelledby="rewards-title">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <h2 id="rewards-title" class="h5 mb-0"><?= $t('Ödüller') ?></h2>
                            <span class="badge text-bg-success"><?= $escape((string)$lotterySettings['winnerCount']) ?> <?= zonelyLotteryLanguage() === 'tr-TR' ? 'kazanan' : $t('Kazananlar') ?></span>
                        </div>
                        <div class="row g-3">
                            <?php foreach ($prizes as $index => $reward): ?>
                                <div class="col-12 col-md-4" data-lottery-reward>
                                    <article class="card h-100">
                                        <div class="card-body d-flex align-items-center gap-3">
                                            <?php if (isset($reward['icon'])): ?>
                                                <span class="d-inline-flex align-items-center justify-content-center rounded-2 bg-body-tertiary p-3 flex-shrink-0 text-primary">
                                                    <i class="d-inline-block" data-feather="<?= $escape($reward['icon']) ?>" data-developer-action-icon aria-hidden="true"></i>
                                                </span>
                                            <?php else: ?>
                                                <img class="object-fit-contain flex-shrink-0" src="<?= $escape($reward['image']) ?>" width="56" height="56" alt="">
                                            <?php endif; ?>
                                            <div>
                                                <div class="small text-body-secondary">#<?= $index + 1 ?></div>
                                                <h3 class="h6 fw-bold my-1"><?= $escape($reward['name']) ?></h3>
                                                <?php if ($reward['type'] !== ''): ?>
                                                    <span class="small text-body-secondary"><?= $escape($reward['type']) ?></span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </article>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </section>

                    <section class="card" aria-labelledby="results-title">
                        <div class="card-header"><h2 id="results-title" class="card-title"><?= $t('Piyango Sonuçları') ?></h2></div>
                        <div class="card-body py-0">
                            <ul class="list-group list-group-flush" data-lottery-results></ul>
                        </div>
                    </section>
                </div>
                <aside class="col-12 col-xl-3" aria-labelledby="recent-buyers-title">
                    <section class="card side-card">
                        <div class="card-header side-head">
                            <h2 id="recent-buyers-title" class="card-title"><?= $t('Son Bilet Alanlar') ?></h2>
                            <i class="side-head-mark" data-feather="users" data-developer-action-icon aria-hidden="true"></i>
                        </div>
                        <div class="card-body py-0">
                            <ul class="list-group list-group-flush" data-lottery-recent></ul>
                        </div>
                    </section>
                </aside>
            </div>
        </div>

        <section class="card col-12 col-md-8 col-xl-5 mx-auto text-center my-4 my-md-5" aria-labelledby="lottery-confirmation-title" data-lottery-confirmation hidden>
            <div class="card-body py-5">
                <div class="d-inline-flex rounded-circle p-3 mb-3 bg-success-subtle text-success-emphasis">
                    <i class="d-inline-block" data-feather="check" data-developer-action-icon aria-hidden="true"></i>
                </div>
                <h1 id="lottery-confirmation-title" class="h4" aria-describedby="lottery-issued-number" tabindex="-1"><?= $t('Biletin hazır') ?></h1>
                <div id="lottery-issued-number" class="display-4 fw-bold font-monospace my-3" data-issued-number></div>
                <div class="d-flex flex-wrap justify-content-center gap-2 mt-4">
                    <button type="button" class="btn btn-outline-secondary" data-lottery-back><?= $t('Piyangoya Dön') ?></button>
                    <button type="button" class="btn btn-primary" data-open-lottery-tickets><?= $t('Biletlerim') ?></button>
                </div>
            </div>
        </section>

        <div class="modal fade" id="lottery-tickets" tabindex="-1" aria-labelledby="lottery-tickets-title" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <h2 id="lottery-tickets-title" class="modal-title h5"><?= $t('Biletlerim') ?></h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="<?= $t('Kapat') ?>"></button>
                    </div>
                    <div class="modal-body">
                        <div class="small text-body-secondary mb-2" data-ticket-count></div>
                        <ul class="list-group list-group-flush" data-lottery-tickets></ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
<script src="/Files/Assets/lottery-review/player.js?v=1" defer></script>
