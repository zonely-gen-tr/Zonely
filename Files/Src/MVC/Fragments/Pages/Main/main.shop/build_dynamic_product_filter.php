<?php

$filterCategories = isset($_COOKIE['filter_kategoriler'])
    ? array_filter(explode(',', $_COOKIE['filter_kategoriler']))
    : [];
$filterPriceType = $_COOKIE['filter_prices'] ?? '';
$minPrice = is_numeric($_COOKIE['filter_min_price'] ?? null)
    ? $_COOKIE['filter_min_price']
    : null;
$maxPrice = is_numeric($_COOKIE['filter_max_price'] ?? null)
    ? $_COOKIE['filter_max_price']
    : null;

$commissionRate = floatval($getSettings["commission"] ?? 0);
$commissionMultiplier = 1 + ($commissionRate / 100);

$priceExprProduct = <<<SQL
(
  CAST(
    COALESCE(
      JSON_UNQUOTE(JSON_EXTRACT(P.plugin_data,   '$[0].price')),
      JSON_UNQUOTE(JSON_EXTRACT(P.skin_data,     '$[0].price')),
      JSON_UNQUOTE(JSON_EXTRACT(P.cosmetic_data, '$[0].price')),
      P.price
    ) AS DECIMAL(10,2)
  ) * {$commissionMultiplier}
)
SQL;

$priceExprPacket = "(CAST(PP.price AS DECIMAL(10,2)) * {$commissionMultiplier})";

$whereProduct = [];
$wherePacket = [];
$paramsProduct = [];
$paramsPacket = [];

if (!empty($filterCategories)) {
    $placeholders = implode(',', array_fill(0, count($filterCategories), '?'));
    $whereProduct[] = "P.categoryID IN ($placeholders)";
    $wherePacket[] = "PP.category_id IN ($placeholders)";
    $paramsProduct = array_merge($paramsProduct, $filterCategories);
    $paramsPacket = array_merge($paramsPacket, $filterCategories);
}

switch ($filterPriceType) {
    case 'ucretsiz':
        $whereProduct[] = "({$priceExprProduct} = 0)";
        $wherePacket[] = "({$priceExprPacket} = 0)";
        break;

    case 'indirimli':
        $whereProduct[] = "(
                {$priceExprProduct} > 0
                AND {$priceExprProduct} < (P.price * {$commissionMultiplier})
            )";
        $wherePacket[] = "({$priceExprPacket} > 0)";
        break;

    case '0-99':
        $whereProduct[] = "({$priceExprProduct} BETWEEN 0 AND 99)";
        $wherePacket[] = "({$priceExprPacket} BETWEEN 0 AND 99)";
        break;

    case '100-999':
        $whereProduct[] = "({$priceExprProduct} BETWEEN 100 AND 999)";
        $wherePacket[] = "({$priceExprPacket} BETWEEN 100 AND 999)";
        break;

    case '1000+':
        $whereProduct[] = "({$priceExprProduct} >= 1000)";
        $wherePacket[] = "({$priceExprPacket} >= 1000)";
        break;
}

if ($minPrice !== null && $maxPrice !== null) {
    $whereProduct[] = "({$priceExprProduct} BETWEEN ? AND ?)";
    $wherePacket[] = "({$priceExprPacket} BETWEEN ? AND ?)";
    $paramsProduct[] = $minPrice;
    $paramsProduct[] = $maxPrice;
    $paramsPacket[] = $minPrice;
    $paramsPacket[] = $maxPrice;
}

$whereSQLProduct = $whereProduct ? implode(' AND ', $whereProduct) : '1=1';
$whereSQLPacket = $wherePacket ? implode(' AND ', $wherePacket) : '1=1';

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
WHERE $whereSQLProduct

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
WHERE $whereSQLPacket

ORDER BY
    CASE WHEN row_order IS NULL THEN 1 ELSE 0 END,
    row_order ASC,
    urunID DESC
";

$__mvcFragmentVars = mvc_fragment('Pages/Main/main.shop/execute_dynamic_product_filter', get_defined_vars());
if (is_array($__mvcFragmentVars)) {
    extract($__mvcFragmentVars, EXTR_OVERWRITE);
}
unset($__mvcFragmentVars);
