<?php
require_once __ROOT__ . '/Files/Src/MVC/Drawers/bootstrap.php';
$quickAnswersMarkup = \Zonely\MVC\Drawers\Core\DrawerKernel::instance()->renderer()->render('support_quick_answers', [
    'getAccount' => $account,
    'getAdmin' => $account,
    'getSettings' => $settings,
    'db' => $db,
    '__drawer_scope' => 'admin',
] + $GLOBALS);
$quickAnswersMarkup = preg_replace_callback(
    '~<div id="drawer_quickanswers_list"[^>]*>~',
    static fn (): string => '<div id="drawer_quickanswers_list" class="za-quick-answers-list">',
    $quickAnswersMarkup,
    1
) ?? $quickAnswersMarkup;
?>
<link rel="stylesheet" href="/Files/Assets/admin-panel/bootstrap-table-controls.css?v=4">
<link rel="stylesheet" href="/Files/Assets/admin-panel/bootstrap-quick-answers.css?v=2">
<section class="za-quick-answers-page" data-quick-answers-page data-back-label="<?= $e(\mvc_translate('Geri Dön')) ?>">
    <?= $quickAnswersMarkup ?>
</section>
