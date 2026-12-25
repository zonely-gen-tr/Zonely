<?php
$guestEscape = [ZonelyBilling::class, 'e'];
$guestTitle = match (true) {
    ($guestOrder['mode'] ?? '') === 'cart' => _('Sepet ödemesi'),
    ($guestOrder['view'] ?? '') === 'auction' => _('Mezat ödemesi'),
    default => _('Sipariş ödemesi'),
};
?>
<main class="zonely-guest-payment-page zonely-billing-page" data-developer-view="profiles.credits">
    <header class="zonely-billing-title zonely-guest-payment-title">
        <h1><?= $guestEscape($guestTitle) ?></h1>
        <a href="/shop"><?= $guestEscape(_('Mağazaya dön')) ?></a>
    </header>
    <?php if (!$guestOrder || !$guestMethods): ?>
        <p class="zonely-billing-card" role="status"><?= $guestEscape($guestOrder
            ? _('Şu anda şifresiz ödeme yöntemi bulunmuyor.')
            : _('Ödeme oturumunun süresi doldu. Ürünü veya sepeti yeniden açın.')) ?></p>
    <?php else: ?>
        <form class="zonely-guest-payment-grid" data-guest-order-form method="post"
            action="/Files/Controllers/ControllersAll.php?main=Credits&amp;container=CreditsAddController&amp;action=pay"
            data-billing-required="<?= $guestBillingRequired ? '1' : '0' ?>"
            data-order-amount="<?= $guestEscape((string)$guestOrder['amount']) ?>">
            <input type="hidden" name="guestCheckout" value="1">
            <input type="hidden" name="guestCsrf" value="<?= $guestEscape($guestCsrf) ?>">
            <input type="hidden" name="quote" value="<?= $guestEscape($guestOrder['reference']) ?>">
            <section class="zonely-billing-card zonely-guest-payment-details">
                <div class="zonely-billing-field">
                    <label for="zonely-guest-payment-method"><?= $guestEscape(_('Ödeme yöntemi')) ?></label>
                    <select id="zonely-guest-payment-method" class="form-select" name="payment">
                        <?php foreach ($guestMethods as $method): ?>
                            <option value="<?= (int)$method['id'] ?>"
                                data-contact="<?= $guestEscape($method['contact']) ?>"
                                data-percent="<?= $guestEscape((string)$method['percent']) ?>"
                                data-fixed="<?= $guestEscape((string)$method['fixed']) ?>"><?= $guestEscape($method['label']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <?= ZonelyBilling::formFields('guest', [], true, $guestBillingRequired) ?>
            </section>
            <section class="zonely-billing-card zonely-guest-payment-summary" aria-labelledby="zonely-guest-summary-title">
                <h2 id="zonely-guest-summary-title"><?= $guestEscape(_('Ödeme özeti')) ?></h2>
                <dl>
                    <div><dt><?= $guestEscape(_('Alıcı')) ?></dt><dd><?= $guestEscape($guestOrder['recipient']) ?></dd></div>
                    <div><dt><?= $guestEscape(_('Ödenecek tutar')) ?></dt><dd data-guest-order-total><?= number_format((float)$guestOrder['amount'], 2, ',', '.') ?> ₺</dd></div>
                </dl>
                <button type="submit" class="btn btn-primary" disabled><?= $guestEscape(_('Ödemeye geç')) ?></button>
                <p class="zonely-guest-status" role="status" aria-live="polite"></p>
            </section>
        </form>
    <?php endif; ?>
</main>
