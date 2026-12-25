<article class="card za-order-detail" data-order-detail>
    <header class="card-header za-card-head">
        <h2><?= $e(_('Sipariş')) ?> #<?= $orderId ?></h2>
        <a class="btn za-button-neutral" href="<?= $e($back) ?>" data-panel-link><?= $e(_('Siparişlere Dön')) ?></a>
    </header>
    <?php if (!$order): ?>
        <p class="za-status p-3" role="status">
            <?= $e(empty($loadError) ? _('Sipariş bulunamadı.') : _('Sipariş yüklenemedi. Tekrar deneyin.')) ?>
        </p>
    <?php else:
        $selected = \ov_selected_product_from_payload($order);
        $category = \ov_try_category_lookup($db, $order, $selected['category']);
        $options = \ov_json_array($order['purchase_options_json'] ?? '');
        $pricing = \ov_apply_purchase_snapshot_pricing(\ov_build_price_summary($db, $order, $selected, $settings), $options);
        $money = static fn ($amount): string => (string)\ov_price($amount) . ' ' . ($settings['cashName'] ?? _('Kredi'));
        [$statusTone, $statusLabel] = match (true) {
            (int)($order['suspendStatus'] ?? 0) > 0 => ['warning', _('Askıda')],
            !empty($order['is_expired']) => ['danger', _('Süresi Bitti')],
            ($order['order_status'] ?? '') === 'failed' => ['danger', _('Başarısız')],
            default => ['success', _('Başarılı')],
        };
        $buyerId = (int)($order['buyer_id'] ?? 0);
        $buyerName = $order['buyer_subname'] ?? ('#' . $buyerId);
        $contact = [
            _('E-posta') => $order['buyer_email'] ?? null,
            _('Telefon') => $order['buyer_phone'] ?? null,
            _('Adres') => $order['buyer_address'] ?? null,
            _('Son Giriş') => !empty($order['buyer_lastlogin']) ? \ov_time($order['buyer_lastlogin']) : null,
        ];
        $totals = [_('Ürün Fiyatı') => $money($pricing['base_price'])];
        if ($pricing['discount_amount'] > 0) {
            $totals[$pricing['discount_label']] = '−' . $money($pricing['discount_amount']);
            $totals[_('İndirimli Tutar')] = $money($pricing['net_price']);
        }
        if ($pricing['tax_amount'] > 0) $totals[_('Vergi')] = $money($pricing['tax_amount']);
        $totals[_('Ödenen Tutar')] = $money($pricing['paid_total']);
        if ($pricing['bonus_amount'] > 0) {
            $totals[$pricing['bonus_estimated'] ? _('Tahmini Bonus Kredi') : _('Bonus Kredi')] = $money($pricing['bonus_amount']);
            $totals[_('Net Maliyet')] = $money($pricing['net_cost']);
        }
        ?>
        <div class="za-order-detail-grid">
            <section class="za-order-detail-card">
                <h3><?= $e($selected['name']) ?></h3>
                <p class="za-order-summary">
                    <span class="za-order-badge za-order-<?= $e($statusTone) ?>"><?= $e($statusLabel) ?></span>
                    <span><?= $e(\ov_time($order['order_created_at'] ?? null)) ?></span>
                    <?php if ($category !== '' && $category !== '-'): ?><span><?= $e($category) ?></span><?php endif; ?>
                </p>
                <?php if (!empty($options['variants']) || !empty($options['extras']) || !empty($options['questions'])): ?>
                    <h4><?= $e(_('Satın Alma Seçenekleri')) ?></h4>
                    <dl>
                        <?php foreach ((array)($options['variants'] ?? []) as $variant): ?>
                            <?php if (!is_array($variant)) continue; ?>
                            <dt><?= $e($variant['name'] ?? _('Varyant')) ?></dt>
                            <dd><?= $e(\ov_purchase_variant_value($variant)) ?>
                                <?php if (!empty($variant['price_difference'])): ?>
                                    <span class="za-muted">(<?= $e($money($variant['price_difference'])) ?>)</span>
                                <?php endif; ?>
                            </dd>
                        <?php endforeach; ?>
                        <?php foreach ((array)($options['extras'] ?? []) as $extra): ?>
                            <?php if (!is_array($extra)) continue; ?>
                            <dt><?= $e($extra['name'] ?? _('Ek Hizmet')) ?></dt>
                            <dd><?= max(1, (int)($extra['quantity'] ?? 1)) ?> × <?= $e($money($extra['line_total'] ?? 0)) ?></dd>
                        <?php endforeach; ?>
                        <?php foreach ((array)($options['questions'] ?? []) as $question): ?>
                            <?php if (!is_array($question)) continue;
                                $answer = \ov_purchase_answer($question['answer'] ?? $question['value'] ?? null);
                                $url = $answer['url'];
                                $safe = preg_match('~^(?:/(?!/)|https?://[^/]+/)~i', $url) === 1
                                    && !preg_match('~[\\\\\x00-\x20]~', $url);
                            ?>
                            <dt><?= $e($question['label'] ?? $question['title'] ?? $question['name'] ?? _('Soru')) ?></dt>
                            <dd>
                                <?php if ($safe): ?>
                                    <a href="<?= $e($url) ?>" target="_blank" rel="noopener"><?= $e($answer['text']) ?></a>
                                <?php else: ?>
                                    <?= $e($answer['text']) ?>
                                <?php endif; ?>
                            </dd>
                        <?php endforeach; ?>
                    </dl>
                <?php endif; ?>
            </section>
            <section class="za-order-detail-card">
                <h3><?= $e(_('Ödeme Özeti')) ?></h3>
                <dl>
                    <?php foreach ($totals as $label => $value): ?>
                        <dt><?= $e($label) ?></dt><dd><?= $e($value) ?></dd>
                    <?php endforeach; ?>
                </dl>
            </section>
            <section class="za-order-detail-card">
                <h3><?= $e(_('Alıcı Bilgileri')) ?></h3>
                <p><?= $e($buyerName) ?> <span class="za-muted">#<?= $buyerId ?></span></p>
                <dl>
                    <?php foreach ($contact as $label => $value): ?>
                        <?php if ($value === null || $value === '') continue; ?>
                        <dt><?= $e($label) ?></dt><dd><?= $e($value) ?></dd>
                    <?php endforeach; ?>
                </dl>
            </section>
        </div>
    <?php endif; ?>
</article>
