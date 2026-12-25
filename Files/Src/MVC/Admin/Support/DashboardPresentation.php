<?php

if (!function_exists('zonely_admin_product_label')) {
    function zonely_admin_product_label(array $product): string
    {
        $fallback = trim((string) ($product['name'] ?? $product['namex'] ?? ''));
        if ($fallback === '')
            $fallback = '#' . (int) ($product['id'] ?? $product['idx'] ?? 0);
        foreach (['plugin_data', 'skin_data', 'cosmetic_data'] as $kind) {
            $items = $product[$kind] ?? [];
            if (is_string($items))
                $items = json_decode($items, true);
            if (!is_array($items) || empty($items[0]) || !is_array($items[0]))
                continue;
            $first = $items[0];
            if ($kind === 'plugin_data') {
                $name = trim((string) ($first['name'] ?? ''));
                if (isset($first['order']) && $name !== '')
                    return $name;
            } elseif ($kind === 'skin_data') {
                $name = trim((string) ($first['mcname'] ?? $first['name'] ?? ''));
                return ($name !== '' ? $name : $fallback) . ' ' . _('Skini');
            } else {
                $name = trim((string) ($first['name'] ?? ''));
                return ($name !== '' ? $name : $fallback) . ' ' . _('Kozmetiği');
            }
        }
        return $fallback;
    }
}

if (!function_exists('zonely_admin_role_presentation')) {
    function zonely_admin_role_presentation(array $group): array
    {
        $name = (string) ($group['name'] ?? $group['role_name'] ?? '');
        $prefix = ['text' => $name, 'color' => '#94a3b8', 'style' => 'soft'];
        $html = trim((string) ($group['html'] ?? ''));
        if ($html !== '' && class_exists('DOMDocument')) {
            $previous = libxml_use_internal_errors(true);
            try {
                $dom = new DOMDocument('1.0', 'UTF-8');
                $dom->loadHTML('<?xml encoding="utf-8"?>' . $html, LIBXML_NONET);
                $node = (new DOMXPath($dom))->query("//*[contains(concat(' ',normalize-space(@class),' '),' role-prefix ')]")->item(0);
                if ($node) {
                    $label = trim($node->getAttribute('data-pfx-text') ?: $node->textContent);
                    if ($label !== '')
                        $prefix['text'] = $label;
                    $color = $node->getAttribute('data-pfx-color');
                    if (preg_match('/^#[a-f0-9]{6}$/i', $color))
                        $prefix['color'] = $color;
                    $style = strtolower($node->getAttribute('data-pfx-style'));
                    if (in_array($style, ['soft', 'solid', 'outline', 'gradient'], true))
                        $prefix['style'] = $style;
                }
            } finally {
                libxml_clear_errors();
                libxml_use_internal_errors($previous);
            }
        }
        return ['name' => $name, 'prefix' => $prefix, 'weight' => (int) ($group['weight'] ?? 0), 'default_role' => !empty($group['default_role'])];
    }
}

if (!function_exists('zonely_admin_role_catalog')) {
    function zonely_admin_role_catalog($db): array
    {
        $query = $db->query("SELECT g.*, COALESCE(w.weight, 0) AS weight FROM zonely_perms_groups g
            LEFT JOIN (SELECT name, MAX(CAST(SUBSTRING_INDEX(permission, '.', -1) AS UNSIGNED)) AS weight
                FROM zonely_perms_group_permissions WHERE permission LIKE 'weight.%' GROUP BY name) w ON w.name = g.name");
        $catalog = [];
        foreach ($query ? $query->fetchAll(PDO::FETCH_ASSOC) : [] as $row) {
            $catalog[(string) $row['name']] = zonely_admin_role_presentation($row);
        }
        return $catalog;
    }
}
