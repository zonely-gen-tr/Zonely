<?php

return [
    'prepare_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
getMergedPermissionsSelected($getAccount['id'], 'users');
require_once(__ROOT__ . '/Files/Middlewares/csrf/csrf.php');
$csrf = new CSRF('csrf-sessions', 'csrf-token');
$creatorControllerUrl = getControllers('CreatorCenter', 'CreatorCenterController');
$creatorRolesControllerUrl = getControllers('Perms', 'PermsListController');
try {
    // SPA aynı sayfayı yeniden bastığında eski DOM kimlikleriyle çakışmaması için
    // her render işleminde benzersiz bir arayüz kimliği oluşturulur.
    $creatorUiUid = bin2hex(random_bytes(5));
} catch (Throwable $creatorUidError) {
    $creatorUiUid = substr(md5(__FILE__ . microtime(true) . mt_rand()), 0, 10);
}

// Ürün seçenekleri çek sisteminde kullanılan renderTree() çıktısından birebir oluşturulur.
$creatorProductOptionsHtml = '<option></option>';
$creatorProductOptionsBufferLevel = ob_get_level();
try {
    if (function_exists('renderTree') && isset($db) && $db instanceof PDO) {
        $creatorCategoryStmt = $db->query(
            'SELECT `id`,`parentID`,`name` FROM `productcategories` ORDER BY `parentID`,`row_order`,`name`'
        );
        $creatorCategoriesRaw = $creatorCategoryStmt ? ($creatorCategoryStmt->fetchAll(PDO::FETCH_ASSOC) ?: []) : [];
        $creatorCategoriesById = [];
        foreach ($creatorCategoriesRaw as $creatorCategory) {
            $creatorCategory['children'] = [];
            $creatorCategoriesById[(int)$creatorCategory['id']] = $creatorCategory;
        }
        $creatorCategoryTree = [];
        foreach ($creatorCategoriesById as $creatorCategoryId => &$creatorCategory) {
            $creatorParentId = (int)($creatorCategory['parentID'] ?? 0);
            if ($creatorParentId === 0) {
                $creatorCategoryTree[$creatorCategoryId] = &$creatorCategory;
            } elseif (isset($creatorCategoriesById[$creatorParentId])) {
                $creatorCategoriesById[$creatorParentId]['children'][$creatorCategoryId] = &$creatorCategory;
            }
        }
        unset($creatorCategory);

        $creatorProductStmt = $db->query(
            'SELECT `id`,`name` AS `productName`,`categoryID`,`plugin_data`,`skin_data`,`cosmetic_data` FROM `products`'
        );
        $creatorProductsRaw = $creatorProductStmt ? ($creatorProductStmt->fetchAll(PDO::FETCH_ASSOC) ?: []) : [];
        $creatorProductsByCategory = [];
        foreach ($creatorProductsRaw as $creatorProduct) {
            $creatorProductsByCategory[(int)($creatorProduct['categoryID'] ?? 0)][] = $creatorProduct;
        }

        ob_start();
        renderTree($creatorCategoryTree, $creatorProductsByCategory);
        $creatorProductOptionsHtml .= (string)ob_get_clean();
    }
} catch (Throwable $creatorProductOptionsError) {
    while (ob_get_level() > $creatorProductOptionsBufferLevel) {
        ob_end_clean();
    }
}
ZONELY_MVC_CODE,
    ],
    'value_creator_ui_uid' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $creatorUiUid;
ZONELY_MVC_CODE,
    ],
    'value_creator_ui_uid_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $creatorUiUid;
ZONELY_MVC_CODE,
    ],
    'value_creator_ui_uid_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $creatorUiUid;
ZONELY_MVC_CODE,
    ],
    'value_creator_ui_uid_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $creatorUiUid;
ZONELY_MVC_CODE,
    ],
    'value_creator_ui_uid_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $creatorUiUid;
ZONELY_MVC_CODE,
    ],
    'value_creator_ui_uid_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $creatorUiUid;
ZONELY_MVC_CODE,
    ],
    'value_creator_ui_uid_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $creatorUiUid;
ZONELY_MVC_CODE,
    ],
    'value_creator_ui_uid_final' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $creatorUiUid;
ZONELY_MVC_CODE,
    ],
    'value_creator_ui_uid_detail' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $creatorUiUid;
ZONELY_MVC_CODE,
    ],
    'value_creator_ui_uid_summary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $creatorUiUid;
ZONELY_MVC_CODE,
    ],
    'value_creator_ui_uid_current' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $creatorUiUid;
ZONELY_MVC_CODE,
    ],
    'value_creator_ui_uid_next' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $creatorUiUid;
ZONELY_MVC_CODE,
    ],
    'value_creator_product_options_html' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $creatorProductOptionsHtml;
ZONELY_MVC_CODE,
    ],
    'value_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $csrf->input('creatorCenterAction');
ZONELY_MVC_CODE,
    ],
];
