<?php
$paytrOnly = $context === 'paytr-member';
$companySelected = ($values['billing_type'] ?? 'individual') === 'company';
?>
<fieldset class="zonely-billing-fields" <?= $paytrOnly ? 'data-paytr-contact hidden disabled' : 'data-zonely-billing-fields' ?>>
    <legend><?= $escape($paytrOnly ? _('PayTR iletişim bilgileri') : _('Fatura bilgileri')) ?></legend>
    <?php if (in_array($context, ['checkout', 'guest'], true)): ?>
        <p class="zonely-billing-note"><?= $escape($context === 'checkout'
            ? _('Bu bilgiler ödeme için kullanılır ve sonraki ödemeler için hesabına kaydedilir.')
            : _('Bu bilgileri yalnızca bu işlem için kullanacağız.')) ?></p>
    <?php endif; ?>
    <?php if ($allowCompany && !$paytrOnly): ?>
        <div class="zonely-billing-field zonely-billing-type">
            <label for="<?= $context ?>-billing-type"><?= $escape(_('Fatura türü')) ?></label>
            <select id="<?= $context ?>-billing-type" name="billing_type" data-billing-type>
                <option value="individual"><?= $escape(_('Bireysel')) ?></option>
                <option value="company" <?= $companySelected ? 'selected' : '' ?>><?= $escape(_('Kurumsal')) ?></option>
            </select>
        </div>
    <?php endif; ?>
    <div class="zonely-billing-grid">
        <?php foreach (self::fields() as $name => [$label, $autocomplete, $limit, $required]):
            if ($paytrOnly && in_array($name, ['adin', 'soyadin'], true)) continue;
            $id = $context === 'checkout' && $name === 'adin' ? 'inputName'
                : ($context === 'checkout' && $name === 'soyadin' ? 'inputSurname' : $context . '-' . $name);
            $value = $escape($values[$name] ?? ''); ?>
            <div class="zonely-billing-field" data-billing-field="<?= $name ?>">
                <label for="<?= $id ?>"><?= $escape($label) ?>
                    <?php if (!$required): ?><small><?= $escape(_('İsteğe bağlı')) ?></small><?php endif; ?>
                </label>
                <?php if ($autocomplete === 'street-address'): ?>
                    <textarea id="<?= $id ?>" name="<?= $name ?>" autocomplete="<?= $autocomplete ?>" maxlength="<?= $limit ?>" rows="3" required><?= $value ?></textarea>
                <?php else: ?>
                    <input id="<?= $id ?>" name="<?= $name ?>" type="<?= $autocomplete === 'tel' ? 'tel' : 'text' ?>"
                        autocomplete="<?= $autocomplete ?>" maxlength="<?= $limit ?>" value="<?= $value ?>" <?= $required ? 'required' : '' ?>>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
    <?php if ($allowCompany && !$paytrOnly): ?>
        <fieldset class="zonely-billing-grid zonely-billing-company" data-billing-company <?= $companySelected ? '' : 'hidden disabled' ?>>
            <legend><?= $escape(_('Şirket bilgileri')) ?></legend>
            <?php foreach (self::companyFields() as $name => [$label, $autocomplete, $limit, $required]):
                $id = $context . '-' . $name; ?>
                <div class="zonely-billing-field">
                    <label for="<?= $id ?>"><?= $escape($label) ?></label>
                    <input id="<?= $id ?>" name="<?= $name ?>" type="text" autocomplete="<?= $autocomplete ?>"
                        <?= $name === 'billing_tax_number' ? 'inputmode="numeric" pattern="[0-9]{10}"' : '' ?>
                        maxlength="<?= $limit ?>" value="<?= $escape($values[$name] ?? '') ?>" <?= $required ? 'required' : '' ?>>
                </div>
            <?php endforeach; ?>
        </fieldset>
    <?php endif; ?>
</fieldset>
<?php if ($includeGuestEmail): ?>
    <div class="zonely-billing-field zonely-billing-email" data-billing-email hidden>
        <label for="guest-checkout-email"><?= $escape(_('Ödeme e-postası')) ?></label>
        <input id="guest-checkout-email" type="email" name="checkout_email" autocomplete="email" maxlength="254" disabled>
    </div>
<?php endif; ?>
