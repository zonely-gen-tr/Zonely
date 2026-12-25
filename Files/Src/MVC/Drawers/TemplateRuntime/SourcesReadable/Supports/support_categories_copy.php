<?php

return [
    'prepare_csrf' => [
        'kind' => 'php',
        'code' => '$csrf = isset($csrf) && $csrf instanceof CSRF ? $csrf : new CSRF("csrf-sessions", "csrf-token"); getMergedPermissionsSelected($getAccount["id"], "support");',
    ],
    'if_get_id' => [
        'kind' => 'php',
        'code' => 'if (get("id")):',
    ],
    'prepare_product_category' => [
        'kind' => 'php',
        'code' => '$stmt = $db->prepare("SELECT * FROM supportcategories WHERE id = ?"); $stmt->execute([get("id")]); $supportCategoryCopy = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];',
    ],
    'value_product_category_name' => [
        'kind' => 'php',
        'code' => 'echo htmlspecialchars((string)($supportCategoryCopy["name"] ?? ""), ENT_QUOTES, "UTF-8");',
    ],
    'csrf_insert_support_categories_input' => [
        'kind' => 'php',
        'code' => 'echo $csrf->input("insertSupportCategories");',
    ],
    'end_support_categories_copy' => [
        'kind' => 'php',
        'code' => 'endif;',
    ],
];
