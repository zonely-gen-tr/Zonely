<?php

return [
    'if_get_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (get("id")) :
ZONELY_MVC_CODE,
    ],
    'prepare_packet' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$packet = $db->prepare("SELECT PP.*, PC.*, PP.id as urunID, PP.products as urunler, PP.name as urunIsim, PC.slug as categorySlug FROM productpackets PP INNER JOIN productcategories PC ON PC.id = PP.category_id WHERE PP.id = ?");
    $packet->execute([get("id")]);
    $getProducts = $packet->fetch();

    if ($getProducts["productsStatus"] == 1 && strtotime($getProducts["expiry_at"]) < time()) {
        echo '<div class="alert alert-danger">' . _('Bu ürün paketi süresi dolduğu için görüntülenemiyor.') . '</div>';
        return;
    }

    $globaldiscountsCheck = (
        $getSettings["globaldiscounts"] != 0 &&
        ($getSettings["globaldiscountsProducts"] === '0' || in_array($getProducts["urunID"], $discountProducts)) &&
        ($getSettings["globaldiscountsexpiry_at"] > date("Y-m-d H:i:s") || $getSettings["globaldiscountsexpiry_at"] == '1000-01-01 00:00:00')
    );

    $basePrice = floatval($getProducts["price"] ?? 0);

    $globalPercent = floatval($getSettings["globaldiscounts"] ?? 0);
    $newPrice = $globaldiscountsCheck
        ? round($basePrice * (100 - $globalPercent) / 100, 2)
        : $basePrice;

    $commissionPercent = max(0, floatval($getSettings["commission"] ?? 0));

    $commissionAmount = round($newPrice * $commissionPercent / 100, 2);

    $productPrice = round($newPrice + $commissionAmount, 2);

    $data = json_decode($getProducts["urunler"], true);

    $names = [];

    foreach (['normal', 'plugin_data', 'skin_data', 'cosmetic_data'] as $type) {
        if (!empty($data[$type])) {
            foreach ($data[$type] as $item) {
                $stmt = $db->prepare(
                    "SELECT
                    P.id AS urunID,
                    P.name AS namex,
                    P.slug AS slugx,
                    P.image_id AS image_idx,
                    P.image_type AS image_typex,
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
                    PC.slug AS categorySlug,
                    'product' AS source
                FROM products P
                INNER JOIN productcategories PC ON PC.id = P.categoryID
                WHERE P.id = :catid
                ORDER BY
                    CASE WHEN P.row_order IS NULL THEN 1 ELSE 0 END,
                    P.row_order ASC,
                    P.id DESC"
                );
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
                                                if (!empty($entry['name'])) {
                                                    $names[] = $entry['name'];
                                                }
                                                break;
                                            }
                                        }
                                        break;

                                    case 2:
                                        $skinData = json_decode($prod['skin_data'] ?? '[]', true);
                                        foreach ($skinData as $pd) {
                                            if (!empty($pd['name'])) {
                                                $names[] = $pd['name'];
                                            }
                                        }
                                        break;

                                    case 3:
                                        $skinData = json_decode($prod['skin_data'] ?? '[]', true);
                                        foreach ($skinData as $pd) {
                                            if (!empty($pd['mcname'])) {
                                                $names[] = $pd['name'];
                                            } else {
                                                $names[] = $pd['mcname'] . ' Skini';
                                            }
                                        }

                                    case 4:
                                        $cosmeticData = json_decode($prod['cosmetic_data'] ?? '[]', true);
                                        if (!empty($cosmeticData[0]['cosmetic_id'])) {
                                            if (!empty($cosmeticData[0]['name'])) {
                                                $names[] =
                                                    '<span id="cosmetic_container_one"
                                                                                                    data-id="' . $cosmeticData[0]["cosmetic_id"] . '"
                                                                                                    data-type="' .  $cosmeticData[0]["cosmetic_type"] . '"
                                                                                                    class="cosmetic-container">
                                                                                                <span class="cosmetic_text"></span></span>';
                                            } else {
                                                $names[] = $cosmeticData[0]['name'];
                                            }
                                        }
                                        break;
                                }
                            } elseif ($prod['productType'] === 'software') {
                                $names[] = $prod["namex"];
                            }
                        }
                    }
                }
            }
        }
    }
ZONELY_MVC_CODE,
    ],
    'value_get_products' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getProducts["urunIsim"]);
ZONELY_MVC_CODE,
    ],
    'value_product_price' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo formatPrice($productPrice);
ZONELY_MVC_CODE,
    ],
    'loop_foreach_names_as_name' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
foreach ($names as $name):
ZONELY_MVC_CODE,
    ],
    'value_name' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $name;
ZONELY_MVC_CODE,
    ],
    'end_loop_packets_view' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'if_empty_commission_amount_commission_amount_0' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (!empty($commissionAmount) && $commissionAmount > 0):
ZONELY_MVC_CODE,
    ],
    'value_commission_percent' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $commissionPercent;
ZONELY_MVC_CODE,
    ],
    'value_commission_amount' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo formatPrice($commissionAmount);
ZONELY_MVC_CODE,
    ],
    'value_get_settings' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getSettings["cashName"];
ZONELY_MVC_CODE,
    ],
    'end_if_packets_view' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'value_product_price_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $productPrice;
ZONELY_MVC_CODE,
    ],
    'value_product_price_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo formatPrice($productPrice);
ZONELY_MVC_CODE,
    ],
    'value_get_settings_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getSettings["cashName"];
ZONELY_MVC_CODE,
    ],
    'value_get_products_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getProducts["urunID"];
ZONELY_MVC_CODE,
    ],
    'end_if_packets_view_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
];
