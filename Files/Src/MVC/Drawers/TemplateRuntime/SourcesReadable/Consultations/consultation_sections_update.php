<?php

return [
    'prepare_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
$csrf = new CSRF('csrf-sessions', 'csrf-token');
getMergedPermissionsSelected($getAccount["id"], "consultations");
ZONELY_DRAWER_CODE,
    ],
    'if_get_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
if (get("id")) :
ZONELY_DRAWER_CODE,
    ],
    'prepare_product_category' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
$productCategory = $db->prepare("SELECT * FROM consultationssections WHERE id = ?");
    $productCategory->execute(array(get("id")));
    $getProductCategory = $productCategory->fetch();
ZONELY_DRAWER_CODE,
    ],
    'value_product_category_name' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars($getProductCategory["name"], ENT_QUOTES, 'UTF-8');
ZONELY_DRAWER_CODE,
    ],
    'prepare_product_categories' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
$productCategories = $db->query("SELECT * FROM consultationssections")->fetchAll(PDO::FETCH_ASSOC);

                                    $categoryMap = [];
                                    foreach ($productCategories as $cat) {
                                        $categoryMap[$cat['id']] = $cat['name'];
                                    }

                                    $selectedCategoryId = isset($getProductCategory['parentID']) ? (int)$getProductCategory['parentID'] : 0;
                                    $excludedIds = [(int)$getProductCategory['id'] => true];
                                    do {
                                        $changed = false;
                                        foreach ($productCategories as $category) {
                                            if (isset($excludedIds[(int)($category['parentID'] ?? 0)]) && !isset($excludedIds[(int)$category['id']])) {
                                                $excludedIds[(int)$category['id']] = true;
                                                $changed = true;
                                            }
                                        }
                                    } while ($changed);
                                    $productCategories = array_filter($productCategories, static function($category) use ($excludedIds) {
                                        return !isset($excludedIds[(int)$category['id']]);
                                    });
ZONELY_DRAWER_CODE,
    ],
    'loop_product_categories_as_cat' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
foreach ($productCategories as $cat):
ZONELY_DRAWER_CODE,
    ],
    'prepare_full_name' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
$fullName = '';
                                            if ($cat['parentID'] && isset($categoryMap[$cat['parentID']])) {
                                                $fullName = $categoryMap[$cat['parentID']] . ' > ';
                                            }
                                            $fullName .= $cat['name'];

                                            $selected = (int)$cat['id'] === $selectedCategoryId ? 'selected' : '';
ZONELY_DRAWER_CODE,
    ],
    'value_cat_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $cat['id'];
ZONELY_DRAWER_CODE,
    ],
    'value_selected' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $selected;
ZONELY_DRAWER_CODE,
    ],
    'value_full_name' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars($fullName, ENT_QUOTES, 'UTF-8');
ZONELY_DRAWER_CODE,
    ],
    'end_loop_consultation_sections_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
endforeach;
ZONELY_DRAWER_CODE,
    ],
    'value_product_category_content' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars($getProductCategory["content"], ENT_QUOTES);
ZONELY_DRAWER_CODE,
    ],
    'value_product_category_image_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $getProductCategory["image_id"];
ZONELY_DRAWER_CODE,
    ],
    'value_product_category_image_type' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $getProductCategory["image_type"];
ZONELY_DRAWER_CODE,
    ],
    'value_product_category_image_id_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $getProductCategory["image_id"];
ZONELY_DRAWER_CODE,
    ],
    'value_product_category_image_type_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $getProductCategory["image_type"];
ZONELY_DRAWER_CODE,
    ],
    'value_request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo get('id');
ZONELY_DRAWER_CODE,
    ],
    'value_sections_update_url' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars(getControllers('Consultations', 'SectionsUpdateController'), ENT_QUOTES, 'UTF-8');
ZONELY_DRAWER_CODE,
    ],
    'csrf_update_consultations_sections_input' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $csrf->input('updateConsultationsSections');
ZONELY_DRAWER_CODE,
    ],
    'end_consultation_sections_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
endif;
ZONELY_DRAWER_CODE,
    ],
];
