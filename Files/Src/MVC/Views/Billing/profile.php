<?php
[$billingValues, $billingMessage, $billingSaved] = $GLOBALS['zonelyBillingProfile'];
$billingEscape = [ZonelyBilling::class, 'e'];
?>
<main class="zonely-billing-page" data-developer-view="profiles.billing">
    <header class="zonely-billing-title">
        <h1><?= $billingEscape(_('Fatura Bilgilerim')) ?></h1>
        <p><?= $billingEscape(_('Sipariş ve kredi yükleme işlemlerinde kullanacağın iletişim ve adres bilgilerini yönet.')) ?></p>
    </header>
    <form class="zonely-billing-card" method="post" action="<?= ZonelyBilling::PROFILE_PATH ?>">
        <?php if ($billingMessage !== ''): ?>
            <p class="zonely-billing-feedback" role="<?= $billingSaved ? 'status' : 'alert' ?>"><?= $billingEscape($billingMessage) ?></p>
        <?php endif; ?>
        <?= $GLOBALS['zonelyBillingCsrf']->input('saveBilling') ?>
        <?= ZonelyBilling::formFields('profile', $billingValues) ?>
        <div class="zonely-billing-actions"><button type="submit" class="btn btn-primary"><?= $billingEscape(_('Bilgileri kaydet')) ?></button></div>
    </form>
</main>
