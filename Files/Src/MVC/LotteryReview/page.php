<?php
declare(strict_types=1);

if (!defined('ZONELY_LOTTERY_REVIEW')) {
    http_response_code(404);
    exit;
}

require __DIR__.'/runtime.php';
require_once __DIR__.'/lottery-i18n.php';
$language = zonelyLotteryLanguage();
$siteReview = ZONELY_LOTTERY_REVIEW === '/admin/lottery/site';
if ($siteReview):
?>
<div class="d-flex justify-content-end mb-4" data-lottery-review>
    <a class="btn btn-sm btn-light-primary" data-no-spa href="/admin/lottery">
        <?= $e($language === 'tr-TR' ? 'Piyango yönetimi' : 'Manage lottery') ?>
    </a>
</div>
<?php
endif;
require __DIR__.'/'.($siteReview ? 'lottery-view.php' : 'lottery-admin-view.php');
