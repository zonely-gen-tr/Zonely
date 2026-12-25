<?php
if (!isset($permissions, $e, $icon) || !in_array('upgrades', $permissions, true)
    || !in_array('settings', $permissions, true)) {
    http_response_code(403);
    return;
}

require_once dirname(__DIR__) . '/Release.php';
$versions = [];
$allowCheck = true;
try {
    \p2_load_PremiumUpdate();
    $versions = \PremiumUpdate::versions();
    $license = $GLOBALS['p2license'] ?? null;
    if (is_array($license)) {
        $allowCheck = ($license['plan'] ?? '') === 'start'
            && str_starts_with((string) ($license['id'] ?? ''), 'start-');
    }
} catch (\Throwable $error) {
    error_log('Upgrade history unavailable: ' . get_class($error));
}
?>
<div class="updates-widget" data-release-page data-check="<?= $allowCheck ? '1' : '0' ?>">
    <div class="card show border-0 shadow-sm mb-4">
        <div class="card-body p-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-circle bg-body-tertiary text-body d-inline-flex align-items-center justify-content-center flex-shrink-0 p-4">
                    <?= $icon('upgrade') ?>
                </div>
                <div>
                    <h4 class="h6 mb-0"><?= $e(\mvc_translate('Yükseltmeler')) ?></h4>
                    <div class="small za-muted mt-1" data-release-current><?php if ($versions): ?><?= $e(\mvc_translate('Sürüm')) ?> <?= $e(\Zonely\MVC\Admin\BootstrapPanel\Release::version((int)$versions[0]['version'])) ?><?php endif ?></div>
                </div>
            </div>
            <button type="button" class="btn btn-primary btn-sm flex-shrink-0 d-none" data-release-install aria-haspopup="dialog"><?= $e(\mvc_translate('Yükselt')) ?></button>
        </div>
    </div>
<?php
    require_once dirname(__DIR__) . '/ReleaseNotes.php';
    $notes = \Zonely\MVC\Admin\BootstrapPanel\ReleaseNotes::catalog();
    ?>
    <div class="card show border-0 shadow-sm">
        <div class="card-body px-4 py-2">
            <div class="list-group list-group-flush" data-release-list aria-live="polite" aria-busy="false"
                 data-notes="<?= $e(json_encode($notes, JSON_UNESCAPED_UNICODE)) ?>">
                <?php foreach ($versions as $i => $item):
                    $version = \Zonely\MVC\Admin\BootstrapPanel\Release::version((int) $item['version']);
                ?>
                <div class="py-3<?= $i ? ' border-top' : '' ?>">
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <span class="fw-semibold"><?= $e(\mvc_translate('Sürüm')) ?> <?= $e($version) ?></span>
                        <?php if ($item['applied'] > 0): ?>
                            <time class="ms-auto za-muted small" datetime="<?= gmdate('c', $item['applied']) ?>"><?= date('d.m.Y', $item['applied']) ?></time>
                        <?php endif ?>
                        <span class="badge fw-medium p-2 <?= empty($item['applied']) ? 'ms-auto ' : '' ?><?= $i ? 'bg-secondary-subtle text-secondary-emphasis' : 'bg-success-subtle text-success-emphasis' ?>">
                            <?= $e(\mvc_translate($i ? 'Önceki sürüm' : 'Yüklü')) ?>
                        </span>
                    </div>
                    <?php if (!empty($notes[$version])): ?>
                    <details class="mt-2 small" data-version="<?= $e($version) ?>"<?= $i ? '' : ' open' ?>>
                        <summary class="za-muted"><?= $e(\mvc_translate('Sürüm notları')) ?></summary>
                        <ul class="mt-2 mb-0 ps-4 lh-lg text-break">
                            <?php foreach ($notes[$version] as $line): ?>
                            <li><?= $e($line) ?></li>
                            <?php endforeach ?>
                        </ul>
                    </details>
                    <?php endif ?>
                </div>
                <?php endforeach ?>
            </div>
            <div class="py-3 text-secondary<?= $versions ? ' d-none' : '' ?>" data-release-error role="status"><?php if (!$versions): ?><?= $e(\mvc_translate('Sürümler alınamadı. Lütfen tekrar deneyin.')) ?><?php endif ?></div>
        </div>
    </div>
</div>
