<div class="container-fluid px-0" data-bootstrap-route-content>
    <?php foreach (['categories-container', 'coupons-container', 'quickanswers-container', 'consultation-container'] as $host): ?>
        <div id="<?= $e($host) ?>" data-admin-ajax-form-host></div>
    <?php endforeach; ?>
    <?php if ($parentPath === '/admin/permissions'): ?>
        <link rel="stylesheet" href="/Files/Assets/admin-panel/bootstrap-permissions.css?v=16" data-bootstrap-route-style="/admin/permissions">
    <?php endif; ?>
    <?php if (in_array($parentPath, ['/admin/shop', '/admin/news', '/admin/broadcasts', '/admin/consultation', '/admin/consultations', '/admin/appeals', '/admin/suggestions', '/admin/auctions', '/admin/livesupports', '/admin/supports', '/admin/help', '/admin/lottery'], true)): ?>
        <link rel="stylesheet" href="/Files/Assets/admin-panel/bootstrap-structured-lists.css?v=3">
    <?php endif; ?>
    <?php if ($parentPath === '/admin/permissions' || stripos($pageContent, '<table') !== false): ?>
        <link rel="stylesheet" href="/Files/Assets/admin-panel/bootstrap-table-controls.css?v=4">
    <?php endif; ?>
    <?php if ($parentPath === '/admin/users'): ?>
        <link rel="stylesheet" href="/Files/Assets/admin-panel/bootstrap-users.css?v=2" data-bootstrap-route-style="/admin/users">
    <?php endif; ?>
    <?php if (!empty($punishmentForm)): ?>
        <?php require __DIR__ . '/punishment-form.php'; ?>
    <?php elseif (!empty($creditForm)): ?>
        <?php require __DIR__ . '/credit-give.php'; ?>
    <?php elseif (!empty($isQuickAnswersPage)): ?>
        <?php require __DIR__ . '/quick-answers-page.php'; ?>
    <?php elseif (!empty($isCouponsPage)): ?>
        <?php require __DIR__ . '/coupon-page.php'; ?>
    <?php else: ?>
        <?= $pageContent ?>
    <?php endif; ?>
</div>
