<?php
[$controllerGroup, $controllerAction, $operationLabel] = $operationConfig;
if ($operation === 'toggle_suspend' && !empty($order['suspendStatus'])) $operationLabel = 'Askıyı Kaldır';
?>
<article class="card za-order-detail">
    <header class="card-header za-card-head">
        <h2><?= $e(\mvc_translate($operationLabel)) ?></h2>
        <a class="btn za-button-neutral" href="<?= $e($back) ?>" data-panel-link><?= $e(\mvc_translate('Siparişlere Dön')) ?></a>
    </header>
    <?php if (!$orderIds): ?>
        <p class="za-status p-3" role="status"><?= $e(empty($loadError) ? \mvc_translate('Sipariş bulunamadı.') : \mvc_translate('Sipariş yüklenemedi. Tekrar deneyin.')) ?></p>
    <?php else:
        require_once __ROOT__ . '/Files/Middlewares/csrf/csrf.php';
        $orderCsrf = new \CSRF('csrf-sessions', 'csrf-token');
        ?>
        <form class="za-order-operation" method="post" action="<?= $e(getControllers($controllerGroup, $controllerAction)) ?>"
            data-order-operation="<?= $e($operation) ?>" data-return-url="<?= $e($back) ?>"
            data-success="<?= $e(\mvc_translate('Sipariş işlemi tamamlandı.')) ?>"
            data-transfer-errors="<?= $e(json_encode([
                'sub_product_not_found' => \mvc_translate('Alt ürün bulunamadı.'),
                'server_connection_failed' => \mvc_translate('Oyun sunucusuna bağlanılamadı.'),
                'command_failed' => \mvc_translate('Teslimat komutu gönderilemedi.'),
                'no_servers_found' => \mvc_translate('Teslimat sunucusu bulunamadı.'),
            ], JSON_UNESCAPED_UNICODE)) ?>">
            <?= $orderCsrf->input($operation === 'move' ? 'moveProducts' : 'bootstrapOrders') ?>
            <?php if ($order): ?>
                <p><?= $e(\mvc_translate('Sipariş')) ?> #<?= $orderId ?> · <?= $e(\ov_selected_product_from_payload($order)['name']) ?></p>
            <?php else: ?>
                <p><?= $e(\mvc_translate('Siparişler')) ?> <?= $e(implode(', ', array_map(static fn ($id) => '#' . $id, $orderIds))) ?></p>
            <?php endif; ?>
            <?php if ($operation === 'move'): ?>
                <input type="hidden" name="id" value="<?= $orderId ?>">
                <label class="za-product-field"><span><?= $e(\mvc_translate('Hedef Kullanıcı ID')) ?></span>
                    <input class="form-control" name="userid" type="number" min="1" step="1" required>
                </label>
            <?php elseif ($operation === 'transfer'): ?>
                <input type="hidden" name="productid" value="<?= $orderId ?>">
                <input type="hidden" name="orderid" value="<?= (int)($order['subOrder'] ?? $order['product_license_minecraft'] ?? 0) ?>">
            <?php elseif (in_array($operation, ['delete', 'reorder'], true)): ?>
                <?php foreach ($orderIds as $id): ?>
                    <input type="hidden" name="<?= $operation === 'delete' ? 'ids[]' : 'reorderedIds[]' ?>" value="<?= $id ?>">
                <?php endforeach; ?>
            <?php else: ?>
                <input type="hidden" name="license_id" value="<?= $orderId ?>">
                <input type="hidden" name="action" value="<?= $e($operation) ?>">
            <?php endif; ?>
            <p class="za-status" data-order-operation-status role="status"></p>
            <div class="d-flex flex-wrap gap-2">
                <button type="submit" class="btn <?= $operation === 'delete' ? 'btn-danger' : 'btn-primary' ?>"><?= $e(\mvc_translate($operationLabel)) ?></button>
                <a class="btn za-button-neutral" href="<?= $e($back) ?>" data-panel-link><?= $e(\mvc_translate('Vazgeç')) ?></a>
            </div>
        </form>
    <?php endif; ?>
</article>
