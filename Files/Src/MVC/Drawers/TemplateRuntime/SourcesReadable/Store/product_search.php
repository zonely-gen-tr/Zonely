<?php

return [
    'if_addons_ingame_1' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($addons["ingame"] == 1):
ZONELY_MVC_CODE,
    ],
    'end_if_product_search' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'prepare_sql' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$sql = "
SELECT
    P.id                AS urunID,
    P.id                AS idx,
    NULL                AS packetsID,
    NULL                AS urunler,
    P.name              AS namex,
    P.slug              AS slugx,
    P.image_id          AS image_idx,
    P.image_type        AS image_typex,
    P.row_order,
    P.productType,
    P.price,
    P.discountedPrice,
    P.discountexpiry_at,
    P.paidFreeStatus,
    P.stock,
    P.details,
    P.plugin_data,
    P.gametype,
    P.skin_data,
    P.cosmetic_data,
    PC.slug             AS categorySlug,
    'product'           AS source
FROM products P
INNER JOIN productcategories PC
    ON PC.id = P.categoryID
WHERE
    P.name LIKE ?
    OR JSON_SEARCH(P.plugin_data,   'one', ?, NULL, '$[*].name')   IS NOT NULL
    OR JSON_SEARCH(P.skin_data,     'one', ?, NULL, '$[*].name')   IS NOT NULL
    OR JSON_SEARCH(P.cosmetic_data, 'one', ?, NULL, '$[*].name')   IS NOT NULL

UNION ALL

SELECT
    PP.id               AS urunID,
    PP.id               AS idx,
    PP.id               AS packetsID,
    PP.products         AS urunler,
    PP.name             AS namex,
    NULL                AS slugx,
    NULL                AS image_idx,
    NULL                AS image_typex,
    PP.row_order,
    'software'          AS productType,
    PP.price,
    0                   AS discountedPrice,
    '1000-01-01 00:00:00' AS discountexpiry_at,
    0                   AS paidFreeStatus,
    -1                  AS stock,
    NULL                AS details,
    NULL                AS plugin_data,
    NULL                AS gametype,
    NULL                AS skin_data,
    NULL                AS cosmetic_data,
    PC.slug             AS categorySlug,
    'packet'            AS source
FROM productpackets PP
INNER JOIN productcategories PC
    ON PC.id = PP.category_id
WHERE
    PP.name LIKE ?

ORDER BY
    CASE WHEN row_order IS NULL THEN 1 ELSE 0 END,
    row_order ASC,
    urunID DESC
";

                $product = $db->prepare($sql);
                $product->execute([
                    $query,
                    $query,
                    $query,
                    $query,
                    $query,
                ]);
ZONELY_MVC_CODE,
    ],
    'if_product_row_count_0' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($product->rowCount() > 0) :
ZONELY_MVC_CODE,
    ],
    'loop_foreach_product_as_get_products' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
foreach ($product as $getProducts) :
ZONELY_MVC_CODE,
    ],
    'if_get_products_source_product' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($getProducts["source"] == "product") :
ZONELY_MVC_CODE,
    ],
    'if_get_products_product_type_minecraft' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($getProducts["productType"] == "minecraft"):
ZONELY_MVC_CODE,
    ],
    'if_get_products_gametype_1' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($getProducts["gametype"] == 1):
ZONELY_MVC_CODE,
    ],
    'prepare_plugin_data' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$pluginData = json_decode($getProducts["plugin_data"], true);
                                    $productCount = is_array($pluginData) ? count($pluginData) : 0;

                                    $totalPrice = 0;
                                    $totalDiscounted = 0;
                                    $totalStock = 0;
                                    $hasDiscount = false;
                                    $minExpiry = null;

                                    foreach ($pluginData as $pd) {
                                        $price = (float) $pd['price'];
                                        $order = (float) $pd['order'];
                                        $discountType = $pd['discount_type'] ?? 'none';
                                        $discounted = (float) ($pd['discounted_price'] ?? 0);
                                        $expiry = $pd['discount_expiry'] ?? null;
                                        $stockType = $pd['stock_type'] ?? 'unlimited';
                                        $stock = $stockType === 'limited' ? (int) $pd['stock'] : -1;

                                        $totalPrice += $price;

                                        if ($discountType !== 'none' && $discounted > 0) {
                                            $totalDiscounted += $discounted;
                                            $hasDiscount = true;

                                            if (!empty($expiry) && $expiry !== '1000-01-01 00:00:00') {
                                                $exp = strtotime($expiry);
                                                if ($minExpiry === null || $exp < $minExpiry) {
                                                    $minExpiry = $exp;
                                                }
                                            }
                                        }

                                        if ($stockType === 'limited') {
                                            $totalStock += $stock;
                                        }
                                    }
                                    $discountedPriceCheck = $hasDiscount;
                                    $globaldiscountsCheck = false;
                                    $discountedPriceCheck = $hasDiscount;

                                    $discountProducts = explode(',', $getSettings['globaldiscountsProducts']);
                                    $globaldiscountsCheck = (
                                        $getSettings['globaldiscounts'] != 0
                                        && (
                                            in_array($getProducts['idx'], $discountProducts)
                                            || $getSettings['globaldiscountsProducts'] === '0'
                                        )
                                        && (
                                            $getSettings['globaldiscountsexpiry_at'] > date("Y-m-d H:i:s")
                                            || $getSettings['globaldiscountsexpiry_at'] === '1000-01-01 00:00:00'
                                        )
                                    );

                                    $commission = floatval($getSettings['commission'] ?? 0);

                                    $displayOld = $totalPrice + $commission;

                                    if ($globaldiscountsCheck) {
                                        $displayNew = round($totalPrice * (100 - $getSettings['globaldiscounts']) / 100)
                                            + $commission;
                                    } elseif ($discountedPriceCheck) {
                                        $displayNew = $totalDiscounted + $commission;
                                    }
ZONELY_MVC_CODE,
    ],
    'if_product_count_2' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($productCount < 2):
ZONELY_MVC_CODE,
    ],
    'value_get_products' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getProducts["urunID"];
ZONELY_MVC_CODE,
    ],
    'value_order' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $order;
ZONELY_MVC_CODE,
    ],
    'end_if_product_search_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_product_count_1' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($productCount > 1):
ZONELY_MVC_CODE,
    ],
    'loop_foreach_array_slice_plugin_data_0_4_as_pd' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
foreach (array_slice($pluginData, 0, 4) as $pd):
ZONELY_MVC_CODE,
    ],
    'if_empty_pd_image' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (!empty($pd["image"])):
ZONELY_MVC_CODE,
    ],
    'value_pd' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo filteredContent($pd["image"]);
ZONELY_MVC_CODE,
    ],
    'end_if_product_search_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'end_loop_product_search' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'else_product_search' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
else:
ZONELY_MVC_CODE,
    ],
    'loop_foreach_array_slice_plugin_data_0_4_as_pd_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
foreach (array_slice($pluginData, 0, 4) as $pd):
ZONELY_MVC_CODE,
    ],
    'if_empty_pd_image_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (!empty($pd["image"])):
ZONELY_MVC_CODE,
    ],
    'value_pd_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo filteredContent($pd["image"]);
ZONELY_MVC_CODE,
    ],
    'end_if_product_search_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'end_loop_product_search_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'end_if_product_search_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_product_count_1_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($productCount > 1):
ZONELY_MVC_CODE,
    ],
    'value_get_products_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getProducts["categorySlug"];
ZONELY_MVC_CODE,
    ],
    'value_get_products_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getProducts["idx"];
ZONELY_MVC_CODE,
    ],
    'value_get_products_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getProducts["slugx"];
ZONELY_MVC_CODE,
    ],
    'else_product_search_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
else:
ZONELY_MVC_CODE,
    ],
    'end_if_product_search_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_get_products_paid_free_status_1' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($getProducts["paidFreeStatus"] != 1):
ZONELY_MVC_CODE,
    ],
    'if_stock_type_limited' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($stockType === 'limited'):
ZONELY_MVC_CODE,
    ],
    'if_total_stock_0' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($totalStock == 0):
ZONELY_MVC_CODE,
    ],
    'elseif_elseif_total_stock_0' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
elseif ($totalStock > 0):
ZONELY_MVC_CODE,
    ],
    'value_total_stock' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $totalStock;
ZONELY_MVC_CODE,
    ],
    'end_if_product_search_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'end_if_product_search_final' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_product_count_2_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($productCount < 2):
ZONELY_MVC_CODE,
    ],
    'if_isset_display_new' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (isset($displayNew)):
ZONELY_MVC_CODE,
    ],
    'run_product_search' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo formatPrice($displayOld)
ZONELY_MVC_CODE,
    ],
    'run_product_search_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo formatPrice($displayNew)
ZONELY_MVC_CODE,
    ],
    'else_product_search_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
else:
ZONELY_MVC_CODE,
    ],
    'run_product_search_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo formatPrice($displayOld)
ZONELY_MVC_CODE,
    ],
    'end_if_product_search_detail' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'end_if_product_search_summary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'end_if_product_search_current' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_product_count_2_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($productCount < 2):
ZONELY_MVC_CODE,
    ],
    'value_get_products_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getProducts["urunID"];
ZONELY_MVC_CODE,
    ],
    'value_pd_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $pd["order"];
ZONELY_MVC_CODE,
    ],
    'prepare_product_names' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$productNames = array_map(function ($pd) {
                                                                    return filteredContent($pd["name"]);
                                                                }, $pluginData);

                                                                echo implode(", ", $productNames);
ZONELY_MVC_CODE,
    ],
    'else_product_search_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
else:
ZONELY_MVC_CODE,
    ],
    'value_get_products_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getProducts["categorySlug"];
ZONELY_MVC_CODE,
    ],
    'value_get_products_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getProducts["idx"];
ZONELY_MVC_CODE,
    ],
    'value_get_products_final' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getProducts["slugx"];
ZONELY_MVC_CODE,
    ],
    'prepare_product_names_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$productNames = array_map(function ($pd) {
                                                                    return filteredContent($pd["name"]);
                                                                }, $pluginData);

                                                                echo implode(", ", $productNames);
ZONELY_MVC_CODE,
    ],
    'end_if_product_search_next' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'value_get_products_detail' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo emoji(limitText(strip_tags($getProducts["details"]), 60));
ZONELY_MVC_CODE,
    ],
    'prepare_selected_rains' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$selectedRains = $db->prepare("SELECT * FROM licenses WHERE productid = ?");
                                                    $selectedRains->execute(array($getProducts["idx"]));
ZONELY_MVC_CODE,
    ],
    'if_get_products_paid_free_status_1_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($getProducts["paidFreeStatus"] == 1):
ZONELY_MVC_CODE,
    ],
    'else_product_search_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
else:
ZONELY_MVC_CODE,
    ],
    'value_selected_rains' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $selectedRains->rowCount();
ZONELY_MVC_CODE,
    ],
    'end_if_product_search_previous' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'prepare_rating3' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$rating3 = $db->prepare("SELECT R.*, R.created_at as yazisTarihi, R.userid as kullaniciID, P.*, A.subname, A.lastname, A.discord_id, A.avatar, A.avatar_background_type, A.avatar_background, A.google_avatar FROM reviews R INNER JOIN userslist A ON A.id = R.userid INNER JOIN products P ON P.id = R.productid WHERE P.id = ? AND R.rating > 3 ORDER BY R.created_at DESC");
                                                    $rating3->execute(array($getProducts["idx"]));
                                                    $rating2 = $db->prepare("SELECT R.*, R.created_at as yazisTarihi, R.userid as kullaniciID, P.*, A.subname, A.lastname, A.discord_id, A.avatar, A.avatar_background_type, A.avatar_background, A.google_avatar FROM reviews R INNER JOIN userslist A ON A.id = R.userid INNER JOIN products P ON P.id = R.productid WHERE P.id = ? AND R.rating < 3 ORDER BY R.created_at DESC");
                                                    $rating2->execute(array($getProducts["idx"]));
                                                    $ratingJuni = floor($rating3->rowCount() * 100 / $rating2->rowCount());
ZONELY_MVC_CODE,
    ],
    'if_rating_juni_50' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($ratingJuni < 50) :
ZONELY_MVC_CODE,
    ],
    'elseif_elseif_rating_juni_50' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
elseif ($ratingJuni > 50) :
ZONELY_MVC_CODE,
    ],
    'else_product_search_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
else:
ZONELY_MVC_CODE,
    ],
    'additional_end_if_product_search' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'elseif_elseif_get_products_gametype_2' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
elseif ($getProducts["gametype"] == 2):
ZONELY_MVC_CODE,
    ],
    'prepare_skin_data' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$skinData = json_decode($getProducts["skin_data"], true);
                                    $productCount = is_array($skinData) ? count($skinData) : 0;

                                    $totalPrice = 0;
                                    $totalDiscounted = 0;
                                    $totalStock = 0;
                                    $hasDiscount = false;
                                    $minExpiry = null;

                                    foreach ($skinData as $pd) {
                                        $price = (float) $pd['price'];
                                        $discountType = $pd['discount_type'] ?? 'none';
                                        $discounted = (float) ($pd['discounted_price'] ?? 0);
                                        $expiry = $pd['discount_expiry'] ?? null;
                                        $stockType = $pd['stock_type'] ?? 'unlimited';
                                        $stock = $stockType === 'limited' ? (int) $pd['stock'] : -1;

                                        $totalPrice += $price;

                                        if ($discountType !== 'none' && $discounted > 0) {
                                            $totalDiscounted += $discounted;
                                            $hasDiscount = true;

                                            if (!empty($expiry) && $expiry !== '1000-01-01 00:00:00') {
                                                $exp = strtotime($expiry);
                                                if ($minExpiry === null || $exp < $minExpiry) {
                                                    $minExpiry = $exp;
                                                }
                                            }
                                        }

                                        if ($stockType === 'limited') {
                                            $totalStock += $stock;
                                        }
                                    }
                                    $discountedPriceCheck = $hasDiscount;
                                    $globaldiscountsCheck = false;
                                    $discountedPriceCheck = $hasDiscount;

                                    $discountProducts = explode(',', $getSettings['globaldiscountsProducts']);
                                    $globaldiscountsCheck = (
                                        $getSettings['globaldiscounts'] != 0
                                        && (
                                            in_array($getProducts['idx'], $discountProducts)
                                            || $getSettings['globaldiscountsProducts'] === '0'
                                        )
                                        && (
                                            $getSettings['globaldiscountsexpiry_at'] > date("Y-m-d H:i:s")
                                            || $getSettings['globaldiscountsexpiry_at'] === '1000-01-01 00:00:00'
                                        )
                                    );

                                    $commission = floatval($getSettings['commission'] ?? 0);

                                    $displayOld = $totalPrice + $commission;

                                    if ($globaldiscountsCheck) {
                                        $displayNew = round($totalPrice * (100 - $getSettings['globaldiscounts']) / 100)
                                            + $commission;
                                    } elseif ($discountedPriceCheck) {
                                        $displayNew = $totalDiscounted + $commission;
                                    }
ZONELY_MVC_CODE,
    ],
    'if_product_count_2_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($productCount < 2):
ZONELY_MVC_CODE,
    ],
    'value_get_products_summary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getProducts["urunID"];
ZONELY_MVC_CODE,
    ],
    'extended_additional_end_if_product_search' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_product_count_1_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($productCount > 1):
ZONELY_MVC_CODE,
    ],
    'loop_foreach_array_slice_skin_data_0_4_as_pd' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
foreach (array_slice($skinData, 0, 4) as $pd):
ZONELY_MVC_CODE,
    ],
    'if_empty_pd_image_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (!empty($pd["image"])):
ZONELY_MVC_CODE,
    ],
    'value_pd_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo filteredContent($pd["image"]);
ZONELY_MVC_CODE,
    ],
    'extended_extended_additional_end_if_product_search' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'end_loop_product_search_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'else_product_search_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
else:
ZONELY_MVC_CODE,
    ],
    'loop_foreach_array_slice_skin_data_0_4_as_pd_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
foreach (array_slice($skinData, 0, 4) as $pd):
ZONELY_MVC_CODE,
    ],
    'if_empty_pd_image_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (!empty($pd["image"])):
ZONELY_MVC_CODE,
    ],
    'value_pd_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo filteredContent($pd["image"]);
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_additional_end_if_product_search' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'end_loop_product_search_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_additional_end_if_product_search' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_product_count_1_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($productCount > 1):
ZONELY_MVC_CODE,
    ],
    'value_get_products_current' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getProducts["categorySlug"];
ZONELY_MVC_CODE,
    ],
    'value_get_products_next' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getProducts["idx"];
ZONELY_MVC_CODE,
    ],
    'value_get_products_previous' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getProducts["slugx"];
ZONELY_MVC_CODE,
    ],
    'else_product_search_final' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
else:
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_additional_end_if_product_search' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_get_products_paid_free_status_1_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($getProducts["paidFreeStatus"] != 1):
ZONELY_MVC_CODE,
    ],
    'if_stock_type_limited_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($stockType === 'limited'):
ZONELY_MVC_CODE,
    ],
    'if_total_stock_0_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($totalStock == 0):
ZONELY_MVC_CODE,
    ],
    'elseif_elseif_total_stock_0_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
elseif ($totalStock > 0):
ZONELY_MVC_CODE,
    ],
    'value_total_stock_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $totalStock;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_additional_end_if_product_search' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_additional_end_if_product_search' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_product_count_2_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($productCount < 2):
ZONELY_MVC_CODE,
    ],
    'if_isset_display_new_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (isset($displayNew)):
ZONELY_MVC_CODE,
    ],
    'run_product_search_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo formatPrice($displayOld)
ZONELY_MVC_CODE,
    ],
    'run_product_search_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo formatPrice($displayNew)
ZONELY_MVC_CODE,
    ],
    'else_product_search_detail' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
else:
ZONELY_MVC_CODE,
    ],
    'run_product_search_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo formatPrice($displayOld)
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_product_search' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_product_search' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_product_search' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_product_count_2_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($productCount < 2):
ZONELY_MVC_CODE,
    ],
    'additional_value_get_products' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getProducts["urunID"];
ZONELY_MVC_CODE,
    ],
    'prepare_product_names_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$productNames = array_map(function ($pd) {
                                                                    return filteredContent($pd["name"]);
                                                                }, $skinData);

                                                                echo implode(", ", $productNames);
ZONELY_MVC_CODE,
    ],
    'else_product_search_summary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
else:
ZONELY_MVC_CODE,
    ],
    'extended_additional_value_get_products' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getProducts["categorySlug"];
ZONELY_MVC_CODE,
    ],
    'extended_extended_additional_value_get_products' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getProducts["idx"];
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_additional_value_get_products' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getProducts["slugx"];
ZONELY_MVC_CODE,
    ],
    'prepare_product_names_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$productNames = array_map(function ($pd) {
                                                                    return filteredContent($pd["name"]);
                                                                }, $skinData);

                                                                echo implode(", ", $productNames);
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_product_search' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_additional_value_get_products' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo emoji(limitText(strip_tags($getProducts["details"]), 60));
ZONELY_MVC_CODE,
    ],
    'prepare_selected_rains_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$selectedRains = $db->prepare("SELECT * FROM licenses WHERE productid = ?");
                                                    $selectedRains->execute(array($getProducts["idx"]));
ZONELY_MVC_CODE,
    ],
    'if_get_products_paid_free_status_1_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($getProducts["paidFreeStatus"] == 1):
ZONELY_MVC_CODE,
    ],
    'else_product_search_current' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
else:
ZONELY_MVC_CODE,
    ],
    'value_selected_rains_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $selectedRains->rowCount();
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_product_search' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'prepare_rating3_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$rating3 = $db->prepare("SELECT R.*, R.created_at as yazisTarihi, R.userid as kullaniciID, P.*, A.subname, A.lastname, A.discord_id, A.avatar, A.avatar_background_type, A.avatar_background, A.google_avatar FROM reviews R INNER JOIN userslist A ON A.id = R.userid INNER JOIN products P ON P.id = R.productid WHERE P.id = ? AND R.rating > 3 ORDER BY R.created_at DESC");
                                                    $rating3->execute(array($getProducts["idx"]));
                                                    $rating2 = $db->prepare("SELECT R.*, R.created_at as yazisTarihi, R.userid as kullaniciID, P.*, A.subname, A.lastname, A.discord_id, A.avatar, A.avatar_background_type, A.avatar_background, A.google_avatar FROM reviews R INNER JOIN userslist A ON A.id = R.userid INNER JOIN products P ON P.id = R.productid WHERE P.id = ? AND R.rating < 3 ORDER BY R.created_at DESC");
                                                    $rating2->execute(array($getProducts["idx"]));
                                                    $ratingJuni = floor($rating3->rowCount() * 100 / $rating2->rowCount());
ZONELY_MVC_CODE,
    ],
    'if_rating_juni_50_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($ratingJuni < 50) :
ZONELY_MVC_CODE,
    ],
    'elseif_elseif_rating_juni_50_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
elseif ($ratingJuni > 50) :
ZONELY_MVC_CODE,
    ],
    'else_product_search_next' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
else:
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_product_search' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'elseif_elseif_get_products_gametype_3' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
elseif ($getProducts["gametype"] == 3):
ZONELY_MVC_CODE,
    ],
    'prepare_skin_data_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$skinData = json_decode($getProducts["skin_data"], true);
                                    $productCount = is_array($skinData) ? count($skinData) : 0;

                                    $totalPrice = 0;
                                    $totalDiscounted = 0;
                                    $totalStock = 0;
                                    $hasDiscount = false;
                                    $minExpiry = null;

                                    foreach ($skinData as $pd) {
                                        $price = (float) $pd['price'];
                                        $discountType = $pd['discount_type'] ?? 'none';
                                        $discounted = (float) ($pd['discounted_price'] ?? 0);
                                        $expiry = $pd['discount_expiry'] ?? null;
                                        $stockType = $pd['stock_type'] ?? 'unlimited';
                                        $stock = $stockType === 'limited' ? (int) $pd['stock'] : -1;

                                        $totalPrice += $price;

                                        if ($discountType !== 'none' && $discounted > 0) {
                                            $totalDiscounted += $discounted;
                                            $hasDiscount = true;

                                            if (!empty($expiry) && $expiry !== '1000-01-01 00:00:00') {
                                                $exp = strtotime($expiry);
                                                if ($minExpiry === null || $exp < $minExpiry) {
                                                    $minExpiry = $exp;
                                                }
                                            }
                                        }

                                        if ($stockType === 'limited') {
                                            $totalStock += $stock;
                                        }
                                    }
                                    $discountedPriceCheck = $hasDiscount;
                                    $globaldiscountsCheck = false;
                                    $discountedPriceCheck = $hasDiscount;

                                    $discountProducts = explode(',', $getSettings['globaldiscountsProducts']);
                                    $globaldiscountsCheck = (
                                        $getSettings['globaldiscounts'] != 0
                                        && (
                                            in_array($getProducts['idx'], $discountProducts)
                                            || $getSettings['globaldiscountsProducts'] === '0'
                                        )
                                        && (
                                            $getSettings['globaldiscountsexpiry_at'] > date("Y-m-d H:i:s")
                                            || $getSettings['globaldiscountsexpiry_at'] === '1000-01-01 00:00:00'
                                        )
                                    );

                                    $commission = floatval($getSettings['commission'] ?? 0);

                                    $displayOld = $totalPrice + $commission;

                                    if ($globaldiscountsCheck) {
                                        $displayNew = round($totalPrice * (100 - $getSettings['globaldiscounts']) / 100)
                                            + $commission;
                                    } elseif ($discountedPriceCheck) {
                                        $displayNew = $totalDiscounted + $commission;
                                    }
ZONELY_MVC_CODE,
    ],
    'if_product_count_2_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($productCount < 2):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_additional_value_get_products' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getProducts["urunID"];
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_product_search' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_additional_value_get_products' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getProducts["urunID"];
ZONELY_MVC_CODE,
    ],
    'controller_url_skin_full_skin' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Skin", "FullSkin") ."&productid=" . $getProducts["urunID"];
ZONELY_MVC_CODE,
    ],
    'if_product_count_1_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($productCount > 1):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_additional_value_get_products' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getProducts["categorySlug"];
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_products' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getProducts["idx"];
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_products' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getProducts["slugx"];
ZONELY_MVC_CODE,
    ],
    'else_product_search_previous' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
else:
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_product_search' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_get_products_paid_free_status_1_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($getProducts["paidFreeStatus"] != 1):
ZONELY_MVC_CODE,
    ],
    'if_stock_type_limited_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($stockType === 'limited'):
ZONELY_MVC_CODE,
    ],
    'if_total_stock_0_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($totalStock == 0):
ZONELY_MVC_CODE,
    ],
    'elseif_elseif_total_stock_0_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
elseif ($totalStock > 0):
ZONELY_MVC_CODE,
    ],
    'value_total_stock_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $totalStock;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_product_search' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_product_search' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_product_count_2_final' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($productCount < 2):
ZONELY_MVC_CODE,
    ],
    'if_isset_display_new_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (isset($displayNew)):
ZONELY_MVC_CODE,
    ],
    'run_product_search_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo formatPrice($displayOld)
ZONELY_MVC_CODE,
    ],
    'run_product_search_final' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo formatPrice($displayNew)
ZONELY_MVC_CODE,
    ],
    'additional_else_product_search' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
else:
ZONELY_MVC_CODE,
    ],
    'run_product_search_detail' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo formatPrice($displayOld)
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_product_search' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_product_search' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_product_search' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_product_count_2_detail' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($productCount < 2):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_products' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getProducts["urunID"];
ZONELY_MVC_CODE,
    ],
    'prepare_product_names_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$productNames = array_map(function ($pd) {
                                                                        return filteredContent($pd["name"]);
                                                                    }, $skinData);

                                                                    echo implode(", ", $productNames);
                                                                    echo $pd["mcname"];
ZONELY_MVC_CODE,
    ],
    'extended_additional_else_product_search' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
else:
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_products' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getProducts["categorySlug"];
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_products' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getProducts["idx"];
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_products' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getProducts["slugx"];
ZONELY_MVC_CODE,
    ],
    'prepare_product_names_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$productNames = array_map(function ($pd) {
                                                                        return filteredContent($pd["name"]);
                                                                    }, $skinData);

                                                                    echo implode(", ", $productNames);
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_product_search' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_products' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo emoji(limitText(strip_tags($getProducts["details"]), 60));
ZONELY_MVC_CODE,
    ],
    'prepare_selected_rains_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$selectedRains = $db->prepare("SELECT * FROM licenses WHERE productid = ?");
                                                        $selectedRains->execute(array($getProducts["idx"]));
ZONELY_MVC_CODE,
    ],
    'if_get_products_paid_free_status_1_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($getProducts["paidFreeStatus"] == 1):
ZONELY_MVC_CODE,
    ],
    'extended_extended_additional_else_product_search' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
else:
ZONELY_MVC_CODE,
    ],
    'value_selected_rains_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $selectedRains->rowCount();
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_product_search' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'prepare_rating3_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$rating3 = $db->prepare("SELECT R.*, R.created_at as yazisTarihi, R.userid as kullaniciID, P.*, A.subname, A.lastname, A.discord_id, A.avatar, A.avatar_background_type, A.avatar_background, A.google_avatar FROM reviews R INNER JOIN userslist A ON A.id = R.userid INNER JOIN products P ON P.id = R.productid WHERE P.id = ? AND R.rating > 3 ORDER BY R.created_at DESC");
                                                        $rating3->execute(array($getProducts["idx"]));
                                                        $rating2 = $db->prepare("SELECT R.*, R.created_at as yazisTarihi, R.userid as kullaniciID, P.*, A.subname, A.lastname, A.discord_id, A.avatar, A.avatar_background_type, A.avatar_background, A.google_avatar FROM reviews R INNER JOIN userslist A ON A.id = R.userid INNER JOIN products P ON P.id = R.productid WHERE P.id = ? AND R.rating < 3 ORDER BY R.created_at DESC");
                                                        $rating2->execute(array($getProducts["idx"]));
                                                        $ratingJuni = floor($rating3->rowCount() * 100 / $rating2->rowCount());
ZONELY_MVC_CODE,
    ],
    'if_rating_juni_50_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($ratingJuni < 50) :
ZONELY_MVC_CODE,
    ],
    'elseif_elseif_rating_juni_50_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
elseif ($ratingJuni > 50) :
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_additional_else_product_search' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
else:
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_product_search' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'elseif_elseif_get_products_gametype_4' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
elseif ($getProducts["gametype"] == 4):
ZONELY_MVC_CODE,
    ],
    'prepare_cosmetic_data' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$cosmeticData = json_decode($getProducts["cosmetic_data"], true);
                                    $productCount = is_array($cosmeticData) ? count($cosmeticData) : 0;

                                    $totalPrice = 0;
                                    $totalDiscounted = 0;
                                    $totalStock = 0;
                                    $hasDiscount = false;
                                    $minExpiry = null;

                                    foreach ($cosmeticData as $pd) {
                                        $price = (float) $pd['price'];
                                        $discountType = $pd['discount_type'] ?? 'none';
                                        $discounted = (float) ($pd['discounted_price'] ?? 0);
                                        $expiry = $pd['discount_expiry'] ?? null;
                                        $stockType = $pd['stock_type'] ?? 'unlimited';
                                        $stock = $stockType === 'limited' ? (int) $pd['stock'] : -1;

                                        $totalPrice += $price;

                                        if ($discountType !== 'none' && $discounted > 0) {
                                            $totalDiscounted += $discounted;
                                            $hasDiscount = true;

                                            if (!empty($expiry) && $expiry !== '1000-01-01 00:00:00') {
                                                $exp = strtotime($expiry);
                                                if ($minExpiry === null || $exp < $minExpiry) {
                                                    $minExpiry = $exp;
                                                }
                                            }
                                        }

                                        if ($stockType === 'limited') {
                                            $totalStock += $stock;
                                        }
                                    }
                                    $discountedPriceCheck = $hasDiscount;
                                    $globaldiscountsCheck = false;
                                    $discountedPriceCheck = $hasDiscount;

                                    $discountProducts = explode(',', $getSettings['globaldiscountsProducts']);
                                    $globaldiscountsCheck = (
                                        $getSettings['globaldiscounts'] != 0
                                        && (
                                            in_array($getProducts['idx'], $discountProducts)
                                            || $getSettings['globaldiscountsProducts'] === '0'
                                        )
                                        && (
                                            $getSettings['globaldiscountsexpiry_at'] > date("Y-m-d H:i:s")
                                            || $getSettings['globaldiscountsexpiry_at'] === '1000-01-01 00:00:00'
                                        )
                                    );

                                    $commission = floatval($getSettings['commission'] ?? 0);

                                    $displayOld = $totalPrice + $commission;

                                    if ($globaldiscountsCheck) {
                                        $displayNew = round($totalPrice * (100 - $getSettings['globaldiscounts']) / 100)
                                            + $commission;
                                    } elseif ($discountedPriceCheck) {
                                        $displayNew = $totalDiscounted + $commission;
                                    }
ZONELY_MVC_CODE,
    ],
    'if_product_count_2_summary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($productCount < 2):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_products' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getProducts["urunID"];
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_product_search' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_products' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getProducts["urunID"];
ZONELY_MVC_CODE,
    ],
    'value_cosmetic_data' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $cosmeticData[0]["cosmetic_id"];
ZONELY_MVC_CODE,
    ],
    'value_cosmetic_data_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $cosmeticData[0]["cosmetic_type"];
ZONELY_MVC_CODE,
    ],
    'if_product_count_1_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($productCount > 1):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_products' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getProducts["categorySlug"];
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_products' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getProducts["idx"];
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_products' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getProducts["slugx"];
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_additional_else_product_search' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
else:
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_product_search' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_get_products_paid_free_status_1_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($getProducts["paidFreeStatus"] != 1):
ZONELY_MVC_CODE,
    ],
    'if_stock_type_limited_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($stockType === 'limited'):
ZONELY_MVC_CODE,
    ],
    'if_total_stock_0_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($totalStock == 0):
ZONELY_MVC_CODE,
    ],
    'elseif_elseif_total_stock_0_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
elseif ($totalStock > 0):
ZONELY_MVC_CODE,
    ],
    'value_total_stock_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $totalStock;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_product_search' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_product_search' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_product_count_2_current' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($productCount < 2):
ZONELY_MVC_CODE,
    ],
    'if_isset_display_new_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (isset($displayNew)):
ZONELY_MVC_CODE,
    ],
    'run_product_search_summary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo formatPrice($displayOld)
ZONELY_MVC_CODE,
    ],
    'run_product_search_current' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo formatPrice($displayNew)
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_additional_else_product_search' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
else:
ZONELY_MVC_CODE,
    ],
    'run_product_search_next' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo formatPrice($displayOld)
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_product_search' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_product_search' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_product_search' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_product_count_2_next' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($productCount < 2):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_products' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getProducts["urunID"];
ZONELY_MVC_CODE,
    ],
    'prepare_product_names_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$productNames = array_filter(array_map(function ($pd) {
                                                                        return !empty($pd["name"]) ? filteredContent($pd["name"]) : null;
                                                                    }, $cosmeticData));

                                                                    if (!empty($productNames)) {
                                                                        echo implode(", ", $productNames);
                                                                    } else {
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_products' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getProducts["urunID"];
ZONELY_MVC_CODE,
    ],
    'value_cosmetic_data_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $cosmeticData[0]["cosmetic_id"];
ZONELY_MVC_CODE,
    ],
    'value_cosmetic_data_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $cosmeticData[0]["cosmetic_type"];
ZONELY_MVC_CODE,
    ],
    'run_product_search_previous' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
}
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_additional_else_product_search' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
else:
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_products' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getProducts["categorySlug"];
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_products' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getProducts["idx"];
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_products' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getProducts["slugx"];
ZONELY_MVC_CODE,
    ],
    'prepare_product_names_final' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$productNames = array_map(function ($pd) {
                                                                        return filteredContent($pd["name"]);
                                                                    }, $cosmeticData);

                                                                    echo implode(", ", $productNames);
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_product_search' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_products' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo emoji(limitText(strip_tags($getProducts["details"]), 60));
ZONELY_MVC_CODE,
    ],
    'prepare_selected_rains_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$selectedRains = $db->prepare("SELECT * FROM licenses WHERE productid = ?");
                                                        $selectedRains->execute(array($getProducts["idx"]));
ZONELY_MVC_CODE,
    ],
    'if_get_products_paid_free_status_1_final' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($getProducts["paidFreeStatus"] == 1):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_additional_else_product_search' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
else:
ZONELY_MVC_CODE,
    ],
    'value_selected_rains_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $selectedRains->rowCount();
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_product_search' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'prepare_rating3_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$rating3 = $db->prepare("SELECT R.*, R.created_at as yazisTarihi, R.userid as kullaniciID, P.*, A.subname, A.lastname, A.discord_id, A.avatar, A.avatar_background_type, A.avatar_background, A.google_avatar FROM reviews R INNER JOIN userslist A ON A.id = R.userid INNER JOIN products P ON P.id = R.productid WHERE P.id = ? AND R.rating > 3 ORDER BY R.created_at DESC");
                                                        $rating3->execute(array($getProducts["idx"]));
                                                        $rating2 = $db->prepare("SELECT R.*, R.created_at as yazisTarihi, R.userid as kullaniciID, P.*, A.subname, A.lastname, A.discord_id, A.avatar, A.avatar_background_type, A.avatar_background, A.google_avatar FROM reviews R INNER JOIN userslist A ON A.id = R.userid INNER JOIN products P ON P.id = R.productid WHERE P.id = ? AND R.rating < 3 ORDER BY R.created_at DESC");
                                                        $rating2->execute(array($getProducts["idx"]));
                                                        $ratingJuni = floor($rating3->rowCount() * 100 / $rating2->rowCount());
ZONELY_MVC_CODE,
    ],
    'if_rating_juni_50_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($ratingJuni < 50) :
ZONELY_MVC_CODE,
    ],
    'elseif_elseif_rating_juni_50_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
elseif ($ratingJuni > 50) :
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_additional_else_product_search' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
else:
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_product_search' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_product_search' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'elseif_elseif_get_products_product_type_software' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
elseif ($getProducts["productType"] == "software"):
ZONELY_MVC_CODE,
    ],
    'prepare_discounted_price_check' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$discountedPriceCheck = ($getProducts["discountedPrice"] != 0 && ($getProducts["discountexpiry_at"] > date("Y-m-d H:i:s") || $getProducts["discountexpiry_at"] == '1000-01-01 00:00:00'));
ZONELY_MVC_CODE,
    ],
    'prepare_globaldiscounts_check' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$globaldiscountsCheck = ($getSettings["globaldiscounts"] != 0 && (in_array($getProducts["idx"], $discountProducts) || $getSettings["globaldiscountsProducts"] == '0') && ($getSettings["globaldiscountsexpiry_at"] > date("Y-m-d H:i:s") || $getSettings["globaldiscountsexpiry_at"] == '1000-01-01 00:00:00'));
ZONELY_MVC_CODE,
    ],
    'if_get_products_paid_free_status_1_detail' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($getProducts["paidFreeStatus"] != 1):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_products' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getProducts["urunID"];
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_product_search' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_products' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getProducts["image_idx"] . '.' . $getProducts["image_typex"];
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_products' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getProducts["categorySlug"];
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_products' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getProducts["idx"];
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_products' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getProducts["slugx"];
ZONELY_MVC_CODE,
    ],
    'if_get_products_paid_free_status_1_summary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($getProducts["paidFreeStatus"] != 1):
ZONELY_MVC_CODE,
    ],
    'if_get_products_stock_1' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($getProducts["stock"] != -1) :
ZONELY_MVC_CODE,
    ],
    'if_get_products_stock_0' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($getProducts["stock"] == 0) :
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_else_product_search' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
else :
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_products' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getProducts["stock"];
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_product_search' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_product_search' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'prepare_base_price' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$basePrice         = floatval($getProducts["price"] ?? 0);

    $commissionPercent = max(0, floatval($getSettings["commission"] ?? 0));

    $commissionAmount  = round($basePrice * $commissionPercent / 100, 2);
    $displayOriginal   = round($basePrice + $commissionAmount, 2);

    if ($globaldiscountsCheck) {
        $discountBase = round($basePrice * (100 - $getSettings["globaldiscounts"]) / 100, 2);
    } elseif ($discountedPriceCheck) {
        $discountBase = floatval($getProducts["discountedPrice"]);
    } else {
        $discountBase = null;
    }

    if ($discountBase !== null) {
        $commissionAmountDisc  = round($discountBase * $commissionPercent / 100, 2);
        $displayDiscounted     = round($discountBase + $commissionAmountDisc, 2);
    }
ZONELY_MVC_CODE,
    ],
    'if_display_discounted_null' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($displayDiscounted !== null):
ZONELY_MVC_CODE,
    ],
    'value_display_original' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo formatPrice($displayOriginal);
ZONELY_MVC_CODE,
    ],
    'value_display_discounted' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo formatPrice($displayDiscounted);
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_else_product_search' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
else:
ZONELY_MVC_CODE,
    ],
    'value_display_original_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo formatPrice($displayOriginal);
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_product_search' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_product_search' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'prepare_last_version' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$lastVersion = $db->prepare("SELECT * FROM updates WHERE productid = ? ORDER BY id DESC LIMIT 1");
                                                    $lastVersion->execute(array($getProducts["idx"]));
                                                    $listLastVersion = $lastVersion->fetch();
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_products' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getProducts["categorySlug"];
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_products' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getProducts["idx"];
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_products' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getProducts["slugx"];
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_products' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getProducts["namex"];
ZONELY_MVC_CODE,
    ],
    'value_list_last_version' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $listLastVersion["version"];
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_products' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo emoji(limitText(strip_tags($getProducts["details"]), 60));
ZONELY_MVC_CODE,
    ],
    'prepare_selected_rains_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$selectedRains = $db->prepare("SELECT * FROM licenses WHERE productid = ?");
                                                $selectedRains->execute(array($getProducts["idx"]));
ZONELY_MVC_CODE,
    ],
    'if_get_products_paid_free_status_1_current' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($getProducts["paidFreeStatus"] == 1):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_else_product_search' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
else:
ZONELY_MVC_CODE,
    ],
    'value_selected_rains_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $selectedRains->rowCount();
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_product_search' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'prepare_rating3_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$rating3 = $db->prepare("SELECT R.*, R.created_at as yazisTarihi, R.userid as kullaniciID, P.*, A.subname, A.lastname, A.discord_id, A.avatar, A.avatar_background_type, A.avatar_background, A.google_avatar FROM reviews R INNER JOIN userslist A ON A.id = R.userid INNER JOIN products P ON P.id = R.productid WHERE P.id = ? AND R.rating > 3 ORDER BY R.created_at DESC");
                                                $rating3->execute(array($getProducts["idx"]));
                                                $rating2 = $db->prepare("SELECT R.*, R.created_at as yazisTarihi, R.userid as kullaniciID, P.*, A.subname, A.lastname, A.discord_id, A.avatar, A.avatar_background_type, A.avatar_background, A.google_avatar FROM reviews R INNER JOIN userslist A ON A.id = R.userid INNER JOIN products P ON P.id = R.productid WHERE P.id = ? AND R.rating < 3 ORDER BY R.created_at DESC");
                                                $rating2->execute(array($getProducts["idx"]));
                                                $ratingJuni = floor($rating3->rowCount() * 100 / $rating2->rowCount());
ZONELY_MVC_CODE,
    ],
    'if_rating_juni_50_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($ratingJuni < 50) :
ZONELY_MVC_CODE,
    ],
    'elseif_elseif_rating_juni_50_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
elseif ($ratingJuni > 50) :
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_else_product_search' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
else:
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_product_search' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_product_search' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'elseif_elseif_get_products_source_packet' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
elseif ($getProducts["source"] == "packet") :
ZONELY_MVC_CODE,
    ],
    'prepare_is_packet' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$isPacket = $getProducts['source'] === 'packet';

                            if ($isPacket && $getProducts['productStatus'] == 1 && $getProducts['expiry_at'] !== null && $getProducts['expiry_at'] < date('Y-m-d H:i:s')) {
                                continue;
                            }

                            $globaldiscountsCheck = (
                                $getSettings["globaldiscounts"] != 0 &&
                                ($getSettings["globaldiscountsProducts"] === '0' || in_array($getProducts["urunID"], $discountProducts)) &&
                                ($getSettings["globaldiscountsexpiry_at"] > date("Y-m-d H:i:s") || $getSettings["globaldiscountsexpiry_at"] == '1000-01-01 00:00:00')
                            );

                            $basePrice = $getProducts["price"] ?? 0;
                            $newPrice = $basePrice;
                            $hasDiscount = false;

                            if (!$isPacket && $getProducts["discountedPrice"] != 0 && ($getProducts["discountexpiry_at"] > date("Y-m-d H:i:s") || $getProducts["discountexpiry_at"] == '1000-01-01 00:00:00')) {
                                $newPrice = $getProducts["discountedPrice"];
                                $hasDiscount = true;
                            } elseif ($globaldiscountsCheck) {
                                $newPrice = round($basePrice * (100 - $getSettings["globaldiscounts"]) / 100);
                                $hasDiscount = true;
                            }

                            $commissionPercent = max(0, floatval($getSettings["commission"] ?? 0));

$commissionOld = round($basePrice * $commissionPercent / 100, 2);
$oldPrice      = round($basePrice + $commissionOld, 2);

$commissionNew = round($newPrice * $commissionPercent / 100, 2);
$finalPrice    = round($newPrice + $commissionNew, 2);

                            $data = json_decode($getProducts["urunler"], true);

                            $collectedImages = [];

                            foreach (['normal', 'plugin_data', 'skin_data', 'cosmetic_data'] as $type) {
                                if (!empty($data[$type])) {
                                    foreach ($data[$type] as $item) {
                                        $stmt = $db->prepare("SELECT P.id AS urunID, P.name AS namex, P.slug AS slugx, P.image_id AS image_idx, P.image_type AS image_typex, P.row_order, P.productType, P.price, P.discountedPrice, P.discountexpiry_at, P.paidFreeStatus, P.stock, P.details, P.plugin_data, P.gametype, P.skin_data, P.cosmetic_data, PC.slug AS categorySlug, 'product' AS source FROM products P INNER JOIN productcategories PC ON PC.id = P.categoryID WHERE P.id = :catid ORDER BY CASE WHEN P.row_order IS NULL THEN 1 ELSE 0 END, P.row_order ASC, P.id DESC");
                                        $stmt->execute([':catid' => $item['product_id']]);

                                        if ($stmt->rowCount() > 0) {
                                            foreach ($stmt as $prod) {
                                                if ($prod['source'] === 'product') {
                                                    if ($prod['productType'] === 'minecraft') {
                                                        switch ($prod['gametype']) {
                                                            case 1:
                                                                $pluginData = json_decode($prod['plugin_data'] ?? '[]', true);
                                                                foreach ($pluginData as $entry) {
                                                                    if (isset($entry['order']) && (int)$entry['order'] === (int)$item['order']) {
                                                                        if (!empty($entry['image'])) {
                                                                            $collectedImages[] = '<img data-src="' . filteredContent($entry['image']) . '" alt="" class="lozad mw-100 w-150px py-10">';
                                                                        }
                                                                        break;
                                                                    }
                                                                }
                                                                break;

                                                            case 2:
                                                                $skinData = json_decode($prod['skin_data'] ?? '[]', true);
                                                                foreach ($skinData as $pd) {
                                                                    if (!empty($pd['image'])) {
                                                                        $collectedImages[] = '<img data-src="' . filteredContent($pd['image']) . '" alt="" class="lozad mw-100 w-150px py-10">';
                                                                    }
                                                                }
                                                                break;

                                                            case 3:
                                                                $collectedImages[] = '<div id="skin_container_' . $prod['urunID'] . '" class="skin-container col-12 d-flex justify-content-center" data-skin-url="' . getControllers("Skin", "FullSkin") . '&productid=' . $prod['urunID'] . '" style="display:inline-block;"></div>';
                    break;

                    case 4:
                    $cosmeticData = json_decode($prod['cosmetic_data'] ?? '[]', true);
                    if (!empty($cosmeticData[0]['cosmetic_id'])) {
                    $collectedImages[] =
                    '<div id="cosmetic_container_' . $prod['urunID'] . '" ' .
                        'data-id="' . $cosmeticData[0]['cosmetic_id'] . '" ' .
                        'data-type="' . $cosmeticData[0]['cosmetic_type'] . '" ' .
                        'class="cosmetic-container" style="position: relative; display:inline-block; zoom:60%; height:400px;">' .
                        '<img class="lead-img" src="/Files/Assets/img/lead.png" alt="Lead" style="position:absolute; display:none; width:32px; height:78px;" />' .
                        '</div>';
                    }
                    break;
                    }
                    } elseif ($prod['productType'] === 'software') {
                    $collectedImages[] = '<img data-src="/Files/Assets/img/store/products/'
                        . $prod['image_idx'] . '.' . $prod['image_typex']
                        . '" alt="" class="lozad mw-100 w-150px py-10">';
                    }
                    }
                    }
                    }
                    }
                    }
                    }

                    $productCount = count($collectedImages);
                    
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_products' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getProducts["packetsID"];
ZONELY_MVC_CODE,
    ],
    'if_product_count_1_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($productCount > 1):
ZONELY_MVC_CODE,
    ],
    'loop_foreach_array_slice_collected_images_0_4_as_img_html' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
foreach (array_slice($collectedImages, 0, 4) as $imgHtml):
ZONELY_MVC_CODE,
    ],
    'value_img_html' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $imgHtml;
ZONELY_MVC_CODE,
    ],
    'end_loop_product_search_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'elseif_elseif_product_count_1' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
elseif ($productCount === 1):
ZONELY_MVC_CODE,
    ],
    'value_collected_images' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $collectedImages[0];
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_product_search' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_has_discount' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($hasDiscount):
ZONELY_MVC_CODE,
    ],
    'value_old_price' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo formatPrice($oldPrice);
ZONELY_MVC_CODE,
    ],
    'value_final_price' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo formatPrice($finalPrice);
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_else_product_search' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
else:
ZONELY_MVC_CODE,
    ],
    'value_final_price_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo formatPrice($finalPrice);
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_product_search' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_products' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getProducts["categorySlug"];
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_products' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getProducts["urunID"];
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_products' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getProducts["namex"];
ZONELY_MVC_CODE,
    ],
    'prepare_selected_rains_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$selectedRains = $db->prepare("SELECT * FROM licenses WHERE productid = ?");
                                            $selectedRains->execute(array($getProducts["idx"]));
ZONELY_MVC_CODE,
    ],
    'if_get_products_paid_free_status_1_next' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($getProducts["paidFreeStatus"] == 1):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_else_product_search' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
else:
ZONELY_MVC_CODE,
    ],
    'value_selected_rains_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $selectedRains->rowCount();
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_product_search' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'prepare_rating3_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$rating3 = $db->prepare("SELECT R.*, R.created_at as yazisTarihi, R.userid as kullaniciID, P.*, A.subname, A.lastname, A.discord_id, A.avatar, A.avatar_background_type, A.avatar_background, A.google_avatar FROM reviews R INNER JOIN userslist A ON A.id = R.userid INNER JOIN products P ON P.id = R.productid WHERE P.id = ? AND R.rating > 3 ORDER BY R.created_at DESC");
                                            $rating3->execute(array($getProducts["idx"]));
                                            $rating2 = $db->prepare("SELECT R.*, R.created_at as yazisTarihi, R.userid as kullaniciID, P.*, A.subname, A.lastname, A.discord_id, A.avatar, A.avatar_background_type, A.avatar_background, A.google_avatar FROM reviews R INNER JOIN userslist A ON A.id = R.userid INNER JOIN products P ON P.id = R.productid WHERE P.id = ? AND R.rating < 3 ORDER BY R.created_at DESC");
                                            $rating2->execute(array($getProducts["idx"]));
                                            $ratingJuni = floor($rating3->rowCount() * 100 / $rating2->rowCount());
ZONELY_MVC_CODE,
    ],
    'if_rating_juni_50_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($ratingJuni < 50) :
ZONELY_MVC_CODE,
    ],
    'elseif_elseif_rating_juni_50_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
elseif ($ratingJuni > 50) :
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_else_product_search' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
else:
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_product_search' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_product_search' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'end_loop_product_search_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_else_product_search' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
else :
ZONELY_MVC_CODE,
    ],
    'prepare_veriables_not_found' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$veriablesNotFound = '<div class="alert alert-dismissible bg-light-info d-flex flex-column flex-sm-row p-5 mb-10"> <div class="d-flex flex-column text-light pe-0 pe-sm-10"> <h5 class="mb-1 text-white">' . _('Veri bulunamadı!') . '</h5> <span>' . _('Sistemimizde kayda değer bir veri bulunamadı!') . '</span> </div> </div>';
                        echo $veriablesNotFound;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_product_search' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
];
