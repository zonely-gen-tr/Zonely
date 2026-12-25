<?php

require_once __DIR__ . '/../../I18n/Runtime.php';

require_once dirname(__DIR__, 2) . '/Http/runtime.php';
require_once dirname(__DIR__, 2) . '/Admin/Support/DashboardPresentation.php';

header('Content-Type: application/json; charset=UTF-8');
header('Cache-Control: no-store');

function zgd_json($payload, int $status = 200): void
{
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function zgd_local_demo(): bool
{
    return !empty($GLOBALS['__ZONELY_LOCAL_PREVIEW__']);
}

function zgd_site_db(): ?PDO
{
    $db = $GLOBALS['loggedDb'] ?? $GLOBALS['db'] ?? null;
    return $db instanceof PDO ? $db : null;
}

function zgd_range(): array
{
    $today = new DateTimeImmutable('today');
    $start = $today->modify('-30 days');
    $end = $today;
    foreach (['start', 'end'] as $key) {
        $raw = trim((string) ($_GET[$key] ?? ''));
        if ($raw === '')
            continue;
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $raw);
        if (!$date || $date->format('Y-m-d') !== $raw) {
            zgd_json(['success' => false, 'message' => \mvc_i18n_label('ui_fd2aed1f9eb8ed90')], 422);
        }
        if ($key === 'start')
            $start = $date;
        else
            $end = $date;
    }
    if ($start > $end)
        zgd_json(['success' => false, 'message' => \mvc_i18n_label('ui_64c4a5fd698e9948')], 422);
    return [$start, $end, $end->modify('+1 day')];
}

function zgd_in_range(array $row, DateTimeImmutable $start, DateTimeImmutable $until, string $field = 'created_at'): bool
{
    $ts = strtotime((string) ($row[$field] ?? ''));
    return $ts !== false && $ts >= $start->getTimestamp() && $ts < $until->getTimestamp();
}

function zgd_demo_rows(string $key): array
{
    $data = $GLOBALS['demoData'] ?? [];
    $rows = isset($data[$key]) && is_array($data[$key]) ? $data[$key] : [];
    if ($rows)
        return array_values($rows);
    if ($key === 'lastcredits')
        return array_values($GLOBALS['__ZONELY_DEMO_CREDIT_ROWS__'] ?? []);
    if ($key === 'productlicenses')
        return array_values($GLOBALS['__ZONELY_DEMO_ORDER_ROWS__'] ?? []);
    return [];
}

function zgd_table_exists(PDO $db, string $table): bool
{
    static $cache = [];
    if (isset($cache[$table]))
        return $cache[$table];
    if (!preg_match('/^[A-Za-z0-9_]+$/', $table))
        return false;
    try {
        $stmt = $db->prepare('SHOW TABLES LIKE ?');
        $stmt->execute([$table]);
        return $cache[$table] = (bool) $stmt->fetchColumn();
    } catch (Throwable $e) {
        return $cache[$table] = false;
    }
}

function zgd_column_exists(PDO $db, string $table, string $column): bool
{
    static $cache = [];
    $key = $table . '.' . $column;
    if (isset($cache[$key]))
        return $cache[$key];
    if (!preg_match('/^[A-Za-z0-9_]+$/', $table) || !preg_match('/^[A-Za-z0-9_]+$/', $column))
        return false;
    try {
        $stmt = $db->prepare("SHOW COLUMNS FROM `$table` LIKE ?");
        $stmt->execute([$column]);
        return $cache[$key] = (bool) $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (Throwable $e) {
        return $cache[$key] = false;
    }
}

function zgd_paid(array $row): float
{
    $gain = (float) ($row['gain'] ?? 0);
    return round($gain > 0 ? $gain : (float) ($row['price'] ?? 0), 2);
}

function zgd_credited(array $row): float
{
    $price = (float) ($row['price'] ?? 0);
    return round($price > 0 ? $price : (float) ($row['gain'] ?? 0), 2);
}

function zgd_money(float $value): string
{
    return function_exists('formatPrice') ? (string) formatPrice($value) : number_format($value, 2, ',', '.') . ' ₺';
}

function zgd_group_key(string $date, string $group): string
{
    $ts = strtotime($date);
    if ($ts === false)
        return '';
    return $group === 'monthly' ? date('Y-m', $ts) : date('Y-m-d', $ts);
}

function zgd_sales_bucket(string $date, string $range): array
{
    $ts = strtotime($date);
    if ($ts === false)
        return ['', ''];
    if ($range === 'weekly') {
        $key = date('o-W', $ts);
        $monday = strtotime(date('o-\WW-1', $ts));
        return [$key, $monday ? date('d.m.Y', $monday) : $key];
    }
    if ($range === 'yearly')
        return [date('Y', $ts), date('Y', $ts)];
    return [date('Y-m', $ts), date('M Y', $ts)];
}

function zgd_credit_rows(DateTimeImmutable $start, DateTimeImmutable $until): array
{
    if (zgd_local_demo()) {
        return array_values(array_filter(zgd_demo_rows('lastcredits'), fn($row) => zgd_in_range((array) $row, $start, $until)));
    }
    $db = zgd_site_db();
    if (!$db instanceof PDO || !zgd_table_exists($db, 'lastcredits'))
        return [];
    $stmt = $db->prepare('SELECT * FROM lastcredits WHERE created_at >= ? AND created_at < ? ORDER BY created_at ASC');
    $stmt->execute([$start->format('Y-m-d H:i:s'), $until->format('Y-m-d H:i:s')]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
}

function zgd_products(): array
{
    if (zgd_local_demo())
        return zgd_demo_rows('products');
    $db = zgd_site_db();
    if (!$db instanceof PDO || !zgd_table_exists($db, 'products'))
        return [];
    return $db->query('SELECT * FROM products ORDER BY id ASC')->fetchAll(PDO::FETCH_ASSOC) ?: [];
}

function zgd_product_price(array $product): float
{
    $discount = (float) ($product['discountedPrice'] ?? 0);
    $price = $discount > 0 ? $discount : (float) ($product['price'] ?? 0);
    if ($price > 0)
        return round($price, 2);
    foreach (['plugin_data', 'skin_data', 'cosmetic_data'] as $field) {
        $items = $product[$field] ?? [];
        if (is_string($items))
            $items = json_decode($items, true);
        if (!is_array($items))
            continue;
        foreach ($items as $item) {
            if (!is_array($item))
                continue;
            $candidate = (float) ($item['price'] ?? $item['unit_total'] ?? 0);
            if ($candidate > 0)
                return round($candidate, 2);
        }
    }
    return 0.0;
}

function zgd_sales_rows(DateTimeImmutable $start, DateTimeImmutable $until): array
{
    $products = zgd_products();
    $productMap = [];
    foreach ($products as $product)
        $productMap[(int) ($product['id'] ?? 0)] = $product;

    if (zgd_local_demo()) {
        $rows = [];
        foreach (zgd_demo_rows('lastedbuys') as $row) {
            $row = (array) $row;
            if (!zgd_in_range($row, $start, $until))
                continue;
            $rows[] = [
                'id' => (int) ($row['id'] ?? 0),
                'userid' => (int) ($row['userid'] ?? 0),
                'productid' => (int) ($row['productid'] ?? 0),
                'created_at' => (string) ($row['created_at'] ?? ''),
                'gross' => round(max(0, (float) ($row['price'] ?? 0)), 2),
                'count' => 1,
            ];
        }
        if ($rows)
            return $rows;

        foreach (zgd_demo_rows('productlicenses') as $row) {
            $row = (array) $row;
            if (!zgd_in_range($row, $start, $until))
                continue;
            $productId = (int) ($row['productid'] ?? $row['product_id'] ?? 0);
            $product = $productMap[$productId] ?? [];
            $rows[] = [
                'id' => (int) ($row['id'] ?? 0),
                'userid' => (int) ($row['userid'] ?? 0),
                'productid' => $productId,
                'created_at' => (string) ($row['created_at'] ?? ''),
                'gross' => zgd_product_price($product),
                'count' => max(1, (int) ($row['count'] ?? 1)),
            ];
        }
        return $rows;
    }

    $db = zgd_site_db();
    if (!$db instanceof PDO)
        return [];
    if (zgd_table_exists($db, 'lastedbuys')) {
        try {
            $stmt = $db->prepare('SELECT id, userid, productid, price, created_at FROM lastedbuys WHERE created_at >= ? AND created_at < ? ORDER BY created_at ASC');
            $stmt->execute([$start->format('Y-m-d H:i:s'), $until->format('Y-m-d H:i:s')]);
            $rows = [];
            foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
                $rows[] = [
                    'id' => (int) $row['id'],
                    'userid' => (int) $row['userid'],
                    'productid' => (int) $row['productid'],
                    'created_at' => (string) $row['created_at'],
                    'gross' => round(max(0, (float) $row['price']), 2),
                    'count' => 1,
                ];
            }
            if ($rows)
                return $rows;
        } catch (Throwable $e) {
        }
    }
    if (!zgd_table_exists($db, 'productlicenses'))
        return [];
    try {
        $stmt = $db->prepare('SELECT id, userid, productid, created_at FROM productlicenses WHERE created_at >= ? AND created_at < ? ORDER BY created_at ASC');
        $stmt->execute([$start->format('Y-m-d H:i:s'), $until->format('Y-m-d H:i:s')]);
        $rows = [];
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $productId = (int) ($row['productid'] ?? 0);
            $rows[] = [
                'id' => (int) $row['id'],
                'userid' => (int) $row['userid'],
                'productid' => $productId,
                'created_at' => (string) $row['created_at'],
                'gross' => zgd_product_price($productMap[$productId] ?? []),
                'count' => 1,
            ];
        }
        return $rows;
    } catch (Throwable $e) {
        return [];
    }
}

function zgd_recent_sales_rows(int $limit = 50): array
{
    $limit = max(1, min(250, $limit));
    $products = zgd_products();
    $productMap = [];
    foreach ($products as $product)
        $productMap[(int) ($product['id'] ?? 0)] = $product;

    if (zgd_local_demo()) {
        $source = zgd_demo_rows('lastedbuys');
        $useLastedBuys = !empty($source);
        if (!$useLastedBuys)
            $source = zgd_demo_rows('productlicenses');
        usort($source, fn($a, $b) => strcmp((string) ($b['created_at'] ?? ''), (string) ($a['created_at'] ?? '')));
        $rows = [];
        foreach (array_slice($source, 0, $limit) as $row) {
            $row = (array) $row;
            $productId = (int) ($row['productid'] ?? $row['product_id'] ?? 0);
            $rows[] = [
                'id' => (int) ($row['id'] ?? 0),
                'userid' => (int) ($row['userid'] ?? 0),
                'productid' => $productId,
                'created_at' => (string) ($row['created_at'] ?? ''),
                'gross' => $useLastedBuys
                    ? round(max(0, (float) ($row['price'] ?? 0)), 2)
                    : zgd_product_price($productMap[$productId] ?? []),
                'count' => max(1, (int) ($row['count'] ?? 1)),
            ];
        }
        return $rows;
    }

    $db = zgd_site_db();
    if (!$db instanceof PDO)
        return [];
    if (zgd_table_exists($db, 'lastedbuys')) {
        try {
            $stmt = $db->query('SELECT id, userid, productid, price, created_at FROM lastedbuys ORDER BY created_at DESC LIMIT ' . $limit);
            $rows = [];
            foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) ?: [] as $row) {
                $rows[] = [
                    'id' => (int) ($row['id'] ?? 0),
                    'userid' => (int) ($row['userid'] ?? 0),
                    'productid' => (int) ($row['productid'] ?? 0),
                    'created_at' => (string) ($row['created_at'] ?? ''),
                    'gross' => round(max(0, (float) ($row['price'] ?? 0)), 2),
                    'count' => 1,
                ];
            }
            if ($rows)
                return $rows;
        } catch (Throwable $e) {
        }
    }
    if (!zgd_table_exists($db, 'productlicenses'))
        return [];
    try {
        $stmt = $db->query('SELECT id, userid, productid, created_at FROM productlicenses ORDER BY created_at DESC LIMIT ' . $limit);
        $rows = [];
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) ?: [] as $row) {
            $productId = (int) ($row['productid'] ?? 0);
            $rows[] = [
                'id' => (int) ($row['id'] ?? 0),
                'userid' => (int) ($row['userid'] ?? 0),
                'productid' => $productId,
                'created_at' => (string) ($row['created_at'] ?? ''),
                'gross' => zgd_product_price($productMap[$productId] ?? []),
                'count' => 1,
            ];
        }
        return $rows;
    } catch (Throwable $e) {
        return [];
    }
}

function zgd_user_rows(): array
{
    if (zgd_local_demo())
        return zgd_demo_rows('userslist');
    $db = zgd_site_db();
    if (!$db instanceof PDO || !zgd_table_exists($db, 'userslist'))
        return [];
    return $db->query('SELECT * FROM userslist ORDER BY id DESC LIMIT 250')->fetchAll(PDO::FETCH_ASSOC) ?: [];
}

function zgd_registration_rows(DateTimeImmutable $start, DateTimeImmutable $until): array
{
    if (zgd_local_demo()) {
        return array_values(array_filter(zgd_demo_rows('userslist'), fn($row) => zgd_in_range((array) $row, $start, $until)));
    }
    $db = zgd_site_db();
    if (!$db instanceof PDO || !zgd_table_exists($db, 'userslist'))
        return [];
    $stmt = $db->prepare('SELECT id, created_at FROM userslist WHERE created_at >= ? AND created_at < ? ORDER BY created_at ASC');
    $stmt->execute([$start->format('Y-m-d H:i:s'), $until->format('Y-m-d H:i:s')]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
}

function zgd_user_counts(DateTimeImmutable $start, DateTimeImmutable $until): array
{
    if (zgd_local_demo()) {
        $rows = zgd_demo_rows('userslist');
        $new = count(array_filter($rows, fn($row) => zgd_in_range((array) $row, $start, $until)));
        return [count($rows), $new];
    }
    $db = zgd_site_db();
    if (!$db instanceof PDO || !zgd_table_exists($db, 'userslist'))
        return [0, 0];
    $total = (int) $db->query('SELECT COUNT(*) FROM userslist')->fetchColumn();
    $stmt = $db->prepare('SELECT COUNT(*) FROM userslist WHERE created_at >= ? AND created_at < ?');
    $stmt->execute([$start->format('Y-m-d H:i:s'), $until->format('Y-m-d H:i:s')]);
    return [$total, (int) $stmt->fetchColumn()];
}

function zgd_support_rows(): array
{
    if (zgd_local_demo())
        return zgd_demo_rows('supports');
    $db = zgd_site_db();
    if (!$db instanceof PDO || !zgd_table_exists($db, 'supports'))
        return [];
    return $db->query('SELECT * FROM supports ORDER BY id DESC LIMIT 250')->fetchAll(PDO::FETCH_ASSOC) ?: [];
}

function zgd_support_range_rows(DateTimeImmutable $start, DateTimeImmutable $until): array
{
    if (zgd_local_demo()) {
        return array_values(array_filter(zgd_demo_rows('supports'), fn($row) => zgd_in_range((array) $row, $start, $until)));
    }
    $db = zgd_site_db();
    if (!$db instanceof PDO || !zgd_table_exists($db, 'supports'))
        return [];
    $stmt = $db->prepare('SELECT * FROM supports WHERE created_at >= ? AND created_at < ? ORDER BY created_at ASC');
    $stmt->execute([$start->format('Y-m-d H:i:s'), $until->format('Y-m-d H:i:s')]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
}

function zgd_auth_rows(): array
{
    if (zgd_local_demo()) {
        $sessions = zgd_demo_rows('userssesions');
        if ($sessions) {
            $rows = [];
            foreach ($sessions as $row) {
                $row = (array) $row;
                $createdAt = (string) ($row['created_at'] ?? '');
                if ($createdAt === '' || strtotime($createdAt) === false)
                    continue;
                $rows[] = [
                    'userid' => (int) ($row['userid'] ?? 0),
                    'created_at' => $createdAt,
                ];
            }
            if ($rows)
                return $rows;
        }

        $synthetic = array_values($GLOBALS['__ZONELY_DEMO_AUTH_ROWS__'] ?? []);
        if ($synthetic)
            return $synthetic;

        $rows = [];
        foreach (zgd_demo_rows('userslist') as $user) {
            $user = (array) $user;
            $createdAt = (string) ($user['lastlogin'] ?? $user['last_login'] ?? '');
            if ($createdAt === '' || strtotime($createdAt) === false)
                continue;
            $rows[] = [
                'userid' => (int) ($user['id'] ?? 0),
                'created_at' => $createdAt,
            ];
        }
        return $rows;
    }
    $db = zgd_site_db();
    if (!$db instanceof PDO)
        return [];

    if (zgd_table_exists($db, 'userssesions') &&
            zgd_column_exists($db, 'userssesions', 'userid') &&
            zgd_column_exists($db, 'userssesions', 'created_at')) {
        try {
            $rows = $db->query(
                'SELECT userid, created_at FROM userssesions '
                . 'WHERE created_at IS NOT NULL ORDER BY created_at DESC LIMIT 5000'
            )->fetchAll(PDO::FETCH_ASSOC) ?: [];
            if ($rows)
                return $rows;
        } catch (Throwable $e) {
        }
    }

    $tables = [
        'loginlogs',
        'login_logs',
        'loginlog',
        'logins',
        'login_history',
        'loginhistory',
        'user_logins',
        'userlogins',
        'users_logins',
        'userlogin',
        'signin_logs',
        'signinlog',
        'auth_logs',
        'authlog',
        'login_records',
        'user_login_history',
    ];
    $timeCandidates = ['created_at', 'login_at', 'logged_at', 'login_time', 'last_login', 'time', 'date', 'created'];
    $userCandidates = ['user_id', 'userid', 'uid', 'userId', 'account_id', 'member_id', 'id_user'];

    foreach ($tables as $table) {
        if (!zgd_table_exists($db, $table))
            continue;
        $time = '';
        foreach ($timeCandidates as $candidate)
            if (zgd_column_exists($db, $table, $candidate)) {
                $time = $candidate;
                break;
            }
        if ($time === '')
            continue;
        $user = '';
        foreach ($userCandidates as $candidate)
            if (zgd_column_exists($db, $table, $candidate)) {
                $user = $candidate;
                break;
            }
        try {
            $selectUser = $user !== '' ? "`$user` AS userid" : '0 AS userid';
            return $db->query("SELECT $selectUser, `$time` AS created_at FROM `$table` ORDER BY `$time` DESC LIMIT 5000")->fetchAll(PDO::FETCH_ASSOC) ?: [];
        } catch (Throwable $e) {
        }
    }

    if (zgd_table_exists($db, 'userslist')) {
        foreach (['last_login', 'lastlogin', 'last_login_at', 'last_login_date', 'last_login_time', 'login_at', 'logged_at', 'last_seen', 'last_activity', 'lastLogin', 'lastLoginAt'] as $time) {
            if (!zgd_column_exists($db, 'userslist', $time))
                continue;
            try {
                return $db
                    ->query("SELECT id AS userid, `$time` AS created_at FROM userslist WHERE `$time` IS NOT NULL ORDER BY `$time` DESC LIMIT 5000")
                    ->fetchAll(PDO::FETCH_ASSOC) ?: [];
            } catch (Throwable $e) {
            }
        }
    }
    return [];
}

function zgd_summary(DateTimeImmutable $start, DateTimeImmutable $end, DateTimeImmutable $until): array
{
    $rows = zgd_credit_rows($start, $until);
    $success = $fail = $refund = 0;
    $revenue = $credited = $bonus = 0.0;
    $users = [];
    $byDay = [];
    foreach ($rows as $row) {
        $status = (int) ($row['status'] ?? 0);
        $paid = zgd_paid($row);
        $credit = zgd_credited($row);
        $extra = max(0, $credit - $paid);
        if ($status === 1) {
            $success++;
            $revenue += $paid;
            $credited += $credit;
            $bonus += $extra;
        } elseif ($status === 2)
            $refund++;
        else
            $fail++;
        $users[(int) ($row['userid'] ?? 0)] = true;
        if ($status === 1) {
            $day = zgd_group_key((string) ($row['created_at'] ?? ''), 'daily');
            if ($day !== '')
                $byDay[$day] = ($byDay[$day] ?? 0) + $paid;
        }
    }
    $sales = zgd_sales_rows($start, $until);
    $purchaseTotal = array_sum(array_map(fn($row) => (float) ($row['gross'] ?? 0), $sales));
    $purchaseCount = array_sum(array_map(fn($row) => (int) ($row['count'] ?? 1), $sales));
    $topDay = '-';
    if ($byDay) {
        arsort($byDay);
        $day = (string) array_key_first($byDay);
        $topDay = date('d.m.Y', strtotime($day)) . ' (' . zgd_money((float) $byDay[$day]) . ')';
    }
    [, $newUsers] = zgd_user_counts($start, $until);

    $days = $start->diff($end)->days + 1;
    $prevEnd = $start->modify('-1 day');
    $prevStart = $prevEnd->modify('-' . max(0, $days - 1) . ' days');
    $prevRows = zgd_credit_rows($prevStart, $prevEnd->modify('+1 day'));
    $prevRevenue = 0.0;
    $prevCount = count($prevRows);
    foreach ($prevRows as $row)
        if ((int) ($row['status'] ?? 0) === 1)
            $prevRevenue += zgd_paid($row);
    $compareRevenue = $prevRevenue > 0 ? (($revenue - $prevRevenue) / $prevRevenue) * 100 : ($revenue > 0 ? 100 : 0);
    $compareCount = $prevCount > 0 ? ((count($rows) - $prevCount) / $prevCount) * 100 : (count($rows) > 0 ? 100 : 0);
    $avg = $success > 0 ? $revenue / $success : 0;
    return [
        'total_revenue' => round($revenue, 2),
        'total_revenue_formatted' => zgd_money($revenue),
        'total_credited' => round($credited, 2),
        'total_credited_formatted' => zgd_money($credited),
        'total_bonus' => round($bonus, 2),
        'total_bonus_formatted' => zgd_money($bonus),
        'bonus_count' => 0,
        'purchase_total' => round($purchaseTotal, 2),
        'purchase_total_formatted' => zgd_money($purchaseTotal),
        'purchase_count' => $purchaseCount,
        'purchase_modifier_total' => 0,
        'purchase_modifier_total_formatted' => zgd_money(0),
        'purchase_variant_count' => 0,
        'purchase_question_count' => 0,
        'purchase_extra_count' => 0,
        'purchase_unique_users' => count(array_unique(array_column($sales, 'userid'))),
        'total_count' => count($rows),
        'success_count' => $success,
        'fail_count' => $fail,
        'refund_count' => $refund,
        'success_rate' => count($rows) ? round($success * 100 / count($rows), 1) : 0,
        'refund_rate' => count($rows) ? round($refund * 100 / count($rows), 1) : 0,
        'avg_order' => round($avg, 2),
        'avg_order_formatted' => zgd_money($avg),
        'unique_users' => count(array_filter(array_keys($users))),
        'new_users' => $newUsers,
        'top_day_label' => $topDay,
        'compare_revenue_pct' => round($compareRevenue, 1),
        'compare_count_pct' => round($compareCount, 1),
    ];
}

try {
    $account = $GLOBALS['getAccount'] ?? [];
    if (!zgd_local_demo()) {
        if (empty($account['id']))
            zgd_json(['success' => false, 'message' => 'Oturum gerekli.'], 401);
        if (!zonely_admin_endpoint_authorized($account))
            zgd_json(['success' => false, 'message' => \mvc_i18n_label('ui_af3381050a3ef4fa')], 403);
    }

    $action = strtolower(trim((string) ($_GET['action'] ?? 'summary')));
    if (function_exists('mvc_admin_render_session_release'))
        mvc_admin_render_session_release('graphics-api', (int) ($account['id'] ?? 0));
    if ($action === 'traffic' || $action === 'users') {
        if (!function_exists('p2_load_PremiumTraffic')) {
            $__p2Unit = '@boot';
            require dirname(__DIR__, 4) . '/Controllers/ControllersAll.php';
        }
        p2_load_PremiumTraffic();
        if ($action === 'traffic') {
            $stats = PremiumTraffic::stats();
            zgd_json(['status' => 'success', 'timeseries' => $stats['timeseries'], 'country_counts' => $stats['country_counts']]);
        }
    }
    if (in_array($action, ['users', 'supports', 'supports-premium', 'orders'], true)) {
        $end = new DateTimeImmutable('today');
        $start = $end->modify('-30 days');
        $until = $end->modify('+1 day');
    } elseif (in_array($action, ['products', 'pie', 'product-sales', 'top-users'], true)) {
        $start = new DateTimeImmutable('1970-01-01');
        $end = new DateTimeImmutable('today');
        $until = $end->modify('+1 day');
    } elseif ($action === 'credit-leaders') {
        $end = new DateTimeImmutable('today');
        $range = strtolower(trim((string) ($_GET['range'] ?? 'monthly')));
        if ($range === 'weekly')
            $start = $end->modify('-7 days');
        elseif ($range === 'yearly')
            $start = $end->modify('-1 year');
        elseif ($range === 'monthly')
            $start = $end->modify('-1 month');
        else
            $start = $end;
        $until = $end->modify('+1 day');
    } else {
        [$start, $end, $until] = zgd_range();
    }

    if ($action === 'summary')
        zgd_json(zgd_summary($start, $end, $until));

    if ($action === 'chart') {
        $credits = [];
        foreach (zgd_credit_rows($start, $until) as $row) {
            $row['paid_amount'] = zgd_paid($row);
            $row['credited_amount'] = zgd_credited($row);
            $credits[] = $row;
        }
        $users = [];
        foreach (zgd_registration_rows($start, $until) as $row)
            $users[] = ['created_at' => $row['created_at'] ?? ''];
        $salesMap = [];
        foreach (zgd_sales_rows($start, $until) as $row) {
            $day = zgd_group_key((string) ($row['created_at'] ?? ''), 'daily');
            if ($day === '')
                continue;
            if (!isset($salesMap[$day]))
                $salesMap[$day] = ['amount' => 0.0, 'count' => 0];
            $salesMap[$day]['amount'] += (float) ($row['gross'] ?? 0);
            $salesMap[$day]['count'] += (int) ($row['count'] ?? 1);
        }
        $sales = [];
        foreach ($salesMap as $day => $row)
            $sales[] = ['created_at' => $day . ' 00:00:00', 'amount' => round($row['amount'], 2), 'count' => $row['count']];
        zgd_json(['lastcredits' => $credits, 'userslist' => $users, 'sales' => $sales]);
    }

    if ($action === 'trend') {
        $group = (string) ($_GET['group'] ?? 'daily');
        if ($group !== 'monthly')
            $group = 'daily';
        $map = [];
        foreach (zgd_credit_rows($start, $until) as $row) {
            $key = zgd_group_key((string) ($row['created_at'] ?? ''), $group);
            if ($key === '')
                continue;
            if (!isset($map[$key]))
                $map[$key] = ['revenue' => 0, 'credited' => 0, 'bonus' => 0, 'counts' => 0, 'success' => 0, 'fail' => 0, 'refund' => 0, 'users' => [], 'purchase_total' => 0, 'purchase_count' => 0];
            $status = (int) ($row['status'] ?? 0);
            $map[$key]['counts']++;
            $map[$key]['users'][(int) ($row['userid'] ?? 0)] = true;
            if ($status === 1) {
                $paid = zgd_paid($row);
                $credit = zgd_credited($row);
                $map[$key]['success']++;
                $map[$key]['revenue'] += $paid;
                $map[$key]['credited'] += $credit;
                $map[$key]['bonus'] += max(0, $credit - $paid);
            } elseif ($status === 2)
                $map[$key]['refund']++;
            else
                $map[$key]['fail']++;
        }
        foreach (zgd_sales_rows($start, $until) as $row) {
            $key = zgd_group_key((string) ($row['created_at'] ?? ''), $group);
            if ($key === '')
                continue;
            if (!isset($map[$key]))
                $map[$key] = ['revenue' => 0, 'credited' => 0, 'bonus' => 0, 'counts' => 0, 'success' => 0, 'fail' => 0, 'refund' => 0, 'users' => [], 'purchase_total' => 0, 'purchase_count' => 0];
            $map[$key]['purchase_total'] += (float) ($row['gross'] ?? 0);
            $map[$key]['purchase_count'] += (int) ($row['count'] ?? 1);
        }
        ksort($map);
        $out = ['labels' => [], 'revenue' => [], 'credited' => [], 'bonus' => [], 'counts' => [], 'success_counts' => [], 'fail_counts' => [], 'refund_counts' => [], 'unique_users' => [], 'purchase_total' => [], 'purchase_counts' => [], 'purchase_modifier_total' => []];
        foreach ($map as $key => $row) {
            $out['labels'][] = $key;
            $out['revenue'][] = round($row['revenue'], 2);
            $out['credited'][] = round($row['credited'], 2);
            $out['bonus'][] = round($row['bonus'], 2);
            $out['counts'][] = $row['counts'];
            $out['success_counts'][] = $row['success'];
            $out['fail_counts'][] = $row['fail'];
            $out['refund_counts'][] = $row['refund'];
            $out['unique_users'][] = count(array_filter(array_keys($row['users'])));
            $out['purchase_total'][] = round($row['purchase_total'], 2);
            $out['purchase_counts'][] = $row['purchase_count'];
            $out['purchase_modifier_total'][] = 0;
        }
        zgd_json($out);
    }

    if ($action === 'auth-summary' || $action === 'auth-trend') {
        [$totalUsers, $newUsers] = zgd_user_counts($start, $until);
        $registrations = zgd_registration_rows($start, $until);
        $authRows = array_values(array_filter(zgd_auth_rows(), fn($row) => zgd_in_range((array) $row, $start, $until)));
        if ($action === 'auth-summary') {
            $unique = [];
            foreach ($authRows as $row) {
                $uid = (int) ($row['userid'] ?? 0);
                if ($uid > 0)
                    $unique[$uid] = true;
            }
            zgd_json(['total_users' => $totalUsers, 'new_users' => $newUsers, 'login_count' => count($authRows), 'unique_logins' => count($unique), 'login_available' => count($authRows) > 0]);
        }
        $group = (string) ($_GET['group'] ?? 'daily');
        if ($group !== 'monthly')
            $group = 'daily';
        $map = [];
        foreach ($registrations as $row) {
            $key = zgd_group_key((string) ($row['created_at'] ?? ''), $group);
            if ($key === '')
                continue;
            if (!isset($map[$key]))
                $map[$key] = ['reg' => 0, 'login' => 0, 'users' => []];
            $map[$key]['reg']++;
        }
        foreach ($authRows as $row) {
            $key = zgd_group_key((string) ($row['created_at'] ?? ''), $group);
            if ($key === '')
                continue;
            if (!isset($map[$key]))
                $map[$key] = ['reg' => 0, 'login' => 0, 'users' => []];
            $map[$key]['login']++;
            $uid = (int) ($row['userid'] ?? 0);
            if ($uid > 0)
                $map[$key]['users'][$uid] = true;
        }
        ksort($map);
        $out = ['labels' => [], 'registrations' => [], 'logins' => [], 'unique_logins' => [], 'total_users' => $totalUsers, 'new_users' => $newUsers, 'login_available' => count($authRows) > 0];
        foreach ($map as $key => $row) {
            $out['labels'][] = $key;
            $out['registrations'][] = $row['reg'];
            $out['logins'][] = $row['login'];
            $out['unique_logins'][] = count($row['users']);
        }
        zgd_json($out);
    }

    if ($action === 'support-summary' || $action === 'support-trend') {
        $rows = zgd_support_range_rows($start, $until);
        $stats = ['total' => count($rows), 'open' => 0, 'answered' => 0, 'user_reply' => 0, 'closed' => 0, 'banned' => 0, 'avg_close_minutes' => null, 'avg_close_label' => '-'];
        $trend = [];
        foreach ($rows as $row) {
            $status = (int) ($row['statusID'] ?? $row['status'] ?? 1);
            if ($status === 2)
                $stats['answered']++;
            elseif ($status === 3) {
                $stats['user_reply']++;
                $stats['open']++;
            } elseif ($status === 4)
                $stats['closed']++;
            else
                $stats['open']++;
            $key = zgd_group_key((string) ($row['created_at'] ?? ''), (($_GET['group'] ?? 'daily') === 'monthly' ? 'monthly' : 'daily'));
            if ($key === '')
                continue;
            if (!isset($trend[$key]))
                $trend[$key] = ['total' => 0, 'open' => 0, 'answered' => 0, 'user_reply' => 0, 'closed' => 0];
            $trend[$key]['total']++;
            if ($status === 2)
                $trend[$key]['answered']++;
            elseif ($status === 3) {
                $trend[$key]['user_reply']++;
                $trend[$key]['open']++;
            } elseif ($status === 4)
                $trend[$key]['closed']++;
            else
                $trend[$key]['open']++;
        }
        if ($action === 'support-summary')
            zgd_json($stats);
        ksort($trend);
        $out = ['labels' => [], 'values' => [], 'open' => [], 'answered' => [], 'user_reply' => [], 'closed' => [], 'avg_close' => []];
        foreach ($trend as $key => $row) {
            $out['labels'][] = $key;
            $out['values'][] = $row['total'];
            $out['open'][] = $row['open'];
            $out['answered'][] = $row['answered'];
            $out['user_reply'][] = $row['user_reply'];
            $out['closed'][] = $row['closed'];
            $out['avg_close'][] = 0;
        }
        zgd_json($out);
    }

    if ($action === 'top-users') {
        $map = [];
        foreach (zgd_credit_rows($start, $until) as $row) {
            if ((int) ($row['status'] ?? 0) !== 1)
                continue;
            $uid = (int) ($row['userid'] ?? 0);
            if ($uid <= 0)
                continue;
            if (!isset($map[$uid]))
                $map[$uid] = ['count' => 0, 'revenue' => 0.0];
            $map[$uid]['count']++;
            $map[$uid]['revenue'] += zgd_paid($row);
        }
        uasort($map, fn($a, $b) => $b['revenue'] <=> $a['revenue']);
        $out = [];
        foreach (array_slice($map, 0, 10, true) as $uid => $row) {
            $out[] = ['user_id' => $uid, 'userid' => $uid, 'user_html' => function_exists('getUserProfileLink') ? getUserProfileLink($uid) : ('#' . $uid), 'total_count' => $row['count'], 'total_revenue' => round($row['revenue'], 2), 'total_revenue_formatted' => zgd_money($row['revenue'])];
        }
        zgd_json($out);
    }

    if ($action === 'products') {
        $sales = zgd_sales_rows($start, $until);
        $countMap = [];
        foreach ($sales as $row) {
            $pid = (int) ($row['productid'] ?? 0);
            if ($pid > 0)
                $countMap[$pid] = ($countMap[$pid] ?? 0) + (int) ($row['count'] ?? 1);
        }
        $payload = ['success' => true, 'labels' => [], 'data' => [], 'items' => [], 'total' => 0, 'unit' => 'sales'];
        foreach (zgd_products() as $product) {
            $pid = (int) ($product['id'] ?? 0);
            $count = (int) ($countMap[$pid] ?? 0);
            if ($count <= 0)
                continue;
            $label = zonely_admin_product_label($product);
            $payload['labels'][] = $label;
            $payload['data'][] = $count;
            $payload['items'][] = ['id' => $pid, 'name' => $label, 'category' => (string) ($product['category_name'] ?? ''), 'value' => $count];
            $payload['total'] += $count;
        }
        zgd_json($payload);
    }

    if ($action === 'pie') {
        $salesMap = [];
        foreach (zgd_sales_rows($start, $until) as $row) {
            $pid = (int) ($row['productid'] ?? 0);
            if ($pid <= 0)
                continue;
            if (!isset($salesMap[$pid]))
                $salesMap[$pid] = ['count' => 0, 'total' => 0.0];
            $salesMap[$pid]['count'] += (int) ($row['count'] ?? 1);
            $salesMap[$pid]['total'] += (float) ($row['gross'] ?? 0);
        }
        $palette = ['#00C9A7', '#F39C12', '#4D9DE0', '#D72638', '#FFC107', '#8E44AD', '#1ABC9C', '#2C3E50'];
        $out = ['labels' => [], 'data' => [], 'sales_counts' => [], 'colors' => [], 'total' => 0.0];
        $index = 0;
        foreach (zgd_products() as $product) {
            $pid = (int) ($product['id'] ?? 0);
            $sale = $salesMap[$pid] ?? null;
            if (!$sale || $sale['count'] <= 0)
                continue;
            $out['labels'][] = trim((string) ($product['name'] ?? '')) ?: ('#' . $pid);
            $out['data'][] = round((float) $sale['total'], 2);
            $out['sales_counts'][] = (int) $sale['count'];
            $out['colors'][] = $palette[$index % count($palette)];
            $out['total'] += (float) $sale['total'];
            $index++;
        }
        $out['total'] = round($out['total'], 2);
        zgd_json($out);
    }

    if ($action === 'product-sales') {
        $productId = (int) ($_GET['productid'] ?? 0);
        if ($productId <= 0)
            zgd_json(['error' => \mvc_i18n_label('ui_4961eda5db2d3d4e')], 422);
        $range = strtolower(trim((string) ($_GET['range'] ?? 'monthly')));
        if (!in_array($range, ['weekly', 'monthly', 'yearly'], true))
            $range = 'monthly';
        $buckets = [];
        foreach (zgd_sales_rows($start, $until) as $row) {
            if ((int) ($row['productid'] ?? 0) !== $productId)
                continue;
            [$key, $label] = zgd_sales_bucket((string) ($row['created_at'] ?? ''), $range);
            if ($key === '')
                continue;
            if (!isset($buckets[$key]))
                $buckets[$key] = ['label' => $label, 'gross' => 0.0, 'tax' => 0.0, 'net' => 0.0, 'count' => 0];
            $gross = (float) ($row['gross'] ?? 0);
            $buckets[$key]['gross'] += $gross;
            $buckets[$key]['net'] += $gross;
            $buckets[$key]['count'] += (int) ($row['count'] ?? 1);
        }
        ksort($buckets);
        $labels = [];
        $gross = [];
        $tax = [];
        $net = [];
        $counts = [];
        foreach ($buckets as $row) {
            $labels[] = $row['label'];
            $gross[] = round($row['gross'], 2);
            $tax[] = round($row['tax'], 2);
            $net[] = round($row['net'], 2);
            $counts[] = $row['count'];
        }
        zgd_json(['months' => $labels, 'revenue' => $gross, 'gross' => $gross, 'tax' => $tax, 'net' => $net, 'profit' => $net, 'sales_count' => $counts, 'total_revenue' => round(array_sum($gross), 2), 'total_tax' => round(array_sum($tax), 2), 'total_net' => round(array_sum($net), 2), 'total_sales_count' => array_sum($counts)]);
    }

    if ($action === 'credit-leaders') {
        $map = [];
        foreach (zgd_credit_rows($start, $until) as $row) {
            if ((int) ($row['status'] ?? 0) !== 1)
                continue;
            $uid = (int) ($row['userid'] ?? 0);
            if ($uid <= 0)
                continue;
            if (!isset($map[$uid]))
                $map[$uid] = ['credit' => 0.0, 'paid' => 0.0, 'count' => 0];
            $map[$uid]['credit'] += zgd_credited($row);
            $map[$uid]['paid'] += zgd_paid($row);
            $map[$uid]['count']++;
        }
        uasort($map, fn($a, $b) => $b['credit'] <=> $a['credit']);
        $out = [];
        foreach (array_slice($map, 0, 5, true) as $uid => $row) {
            $name = function_exists('getUserProfileLinkTwo') ? getUserProfileLinkTwo($uid) : (function_exists('getUserProfileLink') ? getUserProfileLink($uid) : ('#' . $uid));
            $avatar = function_exists('getUserAvatar') ? getUserAvatar($uid) : '';
            $frame = '';
            if (function_exists('getUserAvatarFrameUrl')) {
                $url = (string) (getUserAvatarFrameUrl($uid) ?? '');
                if ($url !== '')
                    $frame = '<img data-src="' . htmlspecialchars($url, ENT_QUOTES, 'UTF-8') . '" class="lozad avatar-frame-overlay" alt="">';
            }
            $out[] = ['userID' => $uid, 'userName' => $name, 'userAvatar' => $avatar, 'userFrame' => $frame, 'totalPrice' => number_format($row['credit'], 2, ',', '.'), 'totalPaid' => number_format($row['paid'], 2, ',', '.'), 'totalProcess' => $row['count'], 'profileLink' => '/view/profile/' . $uid];
        }
        zgd_json($out);
    }

    if ($action === 'users') {
        $rows = zgd_user_rows();
        usort($rows, fn($a, $b) => strcmp((string) ($b['created_at'] ?? ''), (string) ($a['created_at'] ?? '')));
        $length = max(1, min(100, (int) ($_GET['length'] ?? 50)));
        $startIndex = max(0, (int) ($_GET['start'] ?? 0));
        $data = [];
        foreach (array_slice($rows, $startIndex, $length) as $row) {
            $uid = (int) ($row['id'] ?? 0);
            $row['avatar'] = function_exists('getUserAvatar') ? getUserAvatar($uid) : '';
            $row['profile_link'] = function_exists('getUserProfileLink') ? getUserProfileLink($uid) : '';
            $row['username'] = $row['username'] ?? $row['nick'] ?? $row['subname'] ?? (\mvc_i18n_label('ui_b8a7a17f8bccb97b') . $uid);
            $row['registration_country'] = PremiumTraffic::country($row['created_ip'] ?? null);
            $data[] = array_intersect_key($row, array_flip(['id', 'mcid', 'user_id', 'avatar', 'avatar_url', 'username', 'profile_link', 'created_at', 'registration_country']));
        }
        zgd_json(['draw' => (int) ($_GET['draw'] ?? 1), 'recordsTotal' => count($rows), 'recordsFiltered' => count($rows), 'data' => $data]);
    }

    if ($action === 'supports' || $action === 'supports-premium') {
        $rows = $action === 'supports' ? zgd_support_rows() : (zgd_local_demo() ? zgd_demo_rows('supportspremium') : []);
        $length = max(1, min(100, (int) ($_GET['length'] ?? 10)));
        $startIndex = max(0, (int) ($_GET['start'] ?? 0));
        $data = [];
        foreach (array_slice($rows, $startIndex, $length) as $row) {
            $uid = (int) ($row['userid'] ?? 0);
            $status = (int) ($row['statusID'] ?? $row['status'] ?? 1);
            $row['username'] = $row['username'] ?? (function_exists('getUserName') ? getUserName($uid) : '');
            $row['status_text'] = $status === 4 ? \mvc_i18n_label('ui_5614b703d067a8f9') : ($status === 2 ? \mvc_i18n_label('ui_2feb06998e10834f') : ($status === 3 ? \mvc_i18n_label('ui_731518336e1ffd2e') : \mvc_i18n_label('ui_e6d7c0b4b5f9b965')));
            $data[] = $row;
        }
        zgd_json(['draw' => (int) ($_GET['draw'] ?? 1), 'recordsTotal' => count($rows), 'recordsFiltered' => count($rows), 'data' => $data]);
    }

    if ($action === 'orders') {
        $products = [];
        foreach (zgd_products() as $product)
            $products[(int) ($product['id'] ?? 0)] = $product;
        $rows = zgd_recent_sales_rows(50);
        $data = [];
        foreach ($rows as $row) {
            $product = $products[(int) ($row['productid'] ?? 0)] ?? [];
            $label = $product ? zonely_admin_product_label($product) : (\mvc_i18n_label('ui_85c576d87584ff63') . (int) ($row['id'] ?? 0));
            $data[] = ['id' => (int) ($row['id'] ?? 0), 'licenseID' => (int) ($row['id'] ?? 0), 'userid' => (int) ($row['userid'] ?? 0), 'product_title' => $label, 'productName' => $label, 'realProductName' => (string) ($product['name'] ?? $label), 'created_at' => (string) ($row['created_at'] ?? ''), 'tarih' => (string) ($row['created_at'] ?? ''), 'total' => zgd_money((float) ($row['gross'] ?? 0)), 'price' => zgd_money((float) ($row['gross'] ?? 0)), 'amount' => zgd_money((float) ($row['gross'] ?? 0)), 'status_text' => \mvc_i18n_label('ui_e99c67e65f011797'), 'is_expired' => 0, 'can_process' => 0];
        }
        zgd_json(['draw' => (int) ($_GET['draw'] ?? 1), 'recordsTotal' => count($data), 'recordsFiltered' => count($data), 'data' => $data]);
    }

    zgd_json(['success' => false, 'message' => \mvc_i18n_label('ui_acee794aef7f65e3')], 404);
} catch (Throwable $error) {
    error_log('[Zonely Admin Dashboard API] ' . $error->getMessage());
    zgd_json(['success' => false, 'message' => \mvc_i18n_label('ui_dca9d91c1cd94047')], 500);
}
