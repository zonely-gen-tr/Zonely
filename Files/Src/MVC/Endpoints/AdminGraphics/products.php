<?php

require_once __DIR__ . '/../../I18n/Runtime.php';

require_once dirname(__DIR__, 2) . '/Http/runtime.php';
require_once dirname(__DIR__, 2) . '/Admin/Support/DashboardPresentation.php';

header('Content-Type: application/json; charset=UTF-8');
header('Cache-Control: no-store');
try {
    if (empty($getAccount['id'])) {
        http_response_code(401);
        echo json_encode(['success' => false, 'message' => 'Oturum gerekli.']);
        exit;
    }
    if (!zonely_admin_endpoint_authorized($getAccount)) {
        http_response_code(403);
        echo json_encode(['success' => false, 'message' => \mvc_i18n_label('ui_af3381050a3ef4fa')]);
        exit;
    }
    $where = [];
    $params = [];
    foreach (['start' => '>=', 'end' => '<'] as $key => $operator) {
        $value = (string) ($_GET[$key] ?? '');
        if ($value === '')
            continue;
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
        if (!$date || $date->format('Y-m-d') !== $value) {
            http_response_code(422);
            echo json_encode(['success' => false, 'message' => \mvc_i18n_label('ui_fd2aed1f9eb8ed90')]);
            exit;
        }
        if ($key === 'end')
            $date = $date->modify('+1 day');
        $where[] = 'created_at ' . $operator . ' ?';
        $params[] = $date->format('Y-m-d H:i:s');
    }
    $query = $db->prepare('SELECT P.*, PC.name AS category_name, S.sales_count FROM products P
        INNER JOIN (SELECT productid, COUNT(*) AS sales_count FROM productlicenses'
        . ($where ? ' WHERE ' . implode(' AND ', $where) : '')
        . ' GROUP BY productid) S ON S.productid = P.id
        LEFT JOIN productcategories PC ON PC.id = P.categoryID
        ORDER BY S.sales_count DESC, P.id ASC');
    $query->execute($params);
    $payload = ['success' => true, 'labels' => [], 'data' => [], 'items' => [], 'total' => 0, 'unit' => 'sales'];
    foreach ($query->fetchAll(PDO::FETCH_ASSOC) as $product) {
        $label = zonely_admin_product_label($product);
        $count = (int) $product['sales_count'];
        $payload['labels'][] = $label;
        $payload['data'][] = $count;
        $item = ['id' => (int) $product['id'], 'name' => $label, 'category' => (string) ($product['category_name'] ?? ''), 'value' => $count];
        $cosmetics = json_decode((string) ($product['cosmetic_data'] ?? '[]'), true);
        $cosmetic = is_array($cosmetics) ? ($cosmetics[0] ?? []) : [];
        if (is_array($cosmetic) && trim((string) ($cosmetic['name'] ?? '')) === '' && isset($cosmetic['cosmetic_id'], $cosmetic['cosmetic_type'])) {
            $item['cosmetic'] = ['id' => (int) $cosmetic['cosmetic_id'], 'type' => (string) $cosmetic['cosmetic_type']];
        }
        $payload['items'][] = $item;
        $payload['total'] += $count;
    }
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
} catch (Throwable $error) {
    error_log('[Zonely Admin Products] ' . $error->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => \mvc_i18n_label('ui_38130ee4779f4602')]);
}
