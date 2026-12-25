<?php
require_once __DIR__.'/../../../../I18n/Runtime.php';


return [
    'if_shopier_notice' => ['kind' => 'php', 'code' => 'if ((int)((json_decode($getSettings[\'addons\'] ?? \'{}\', true) ?: [])[\'shopierStatus\'] ?? 0) === 1): '],
    'end_shopier_notice' => ['kind' => 'php', 'code' => 'endif; '],

    'prepare_sourcecpay_activecpay_sourcecpay' => [
        'kind' => 'php',
        'code' => 'function formatPrice2($price, $sourceCode = \'TRY\')
{
    global $db;

    $activeCode = strtoupper(trim((string)($_COOKIE[\'active_currency\'] ?? \'TRY\')));
    if ($activeCode === \'\') {
        $activeCode = \'TRY\';
    }

    $sourceCode = strtoupper(trim((string)$sourceCode));
    if ($sourceCode === \'\') {
        $sourceCode = \'TRY\';
    }

    static $currencyCache = [];

    $getCurrency = function ($code, $activeOnly = false) use ($db, &$currencyCache) {
        $key = strtoupper((string)$code) . \'|\' . ($activeOnly ? \'1\' : \'0\');
        if (array_key_exists($key, $currencyCache)) {
            return $currencyCache[$key];
        }

        if ($activeOnly) {
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.credits/data/load_currencie_secondary\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);

        } else {
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.credits/data/load_currencie_sourcecpay_activecpay_sourcecpay\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);

        }
        $stmt->execute([strtoupper((string)$code)]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (is_array($row)) {
            $row = mvc_currency_normalize_row($row, $code);
        }

        $currencyCache[$key] = $row ?: null;
        return $currencyCache[$key];
    };

    $activeCurrency = $getCurrency($activeCode, true);
    if (!$activeCurrency) {
        $activeCurrency = [\'code\' => \'TRY\', \'rate\' => 1, \'symbol\' => \'&#8378;\'];
        $activeCode = \'TRY\';
    }

    $activeRate = (float)($activeCurrency[\'rate\'] ?? 1);
    if ($activeRate <= 0) {
        $activeRate = 1;
    }

    $convertedPrice = (float)$price;

    if ($sourceCode !== $activeCode) {
        if ($sourceCode === \'TRY\') {
            $convertedPrice = (float)$price * $activeRate;
        } else {
            $sourceCurrency = $getCurrency($sourceCode, false);
            $sourceRate = (float)($sourceCurrency[\'rate\'] ?? 0);

            if ($sourceRate > 0) {
                $priceInTry = (float)$price / $sourceRate;
                $convertedPrice = $priceInTry * $activeRate;
            } else {

                $convertedPrice = (float)$price;
            }
        }
    }

    $formatted = number_format($convertedPrice, 2, \',\', \'.\');

    if (($activeCurrency[\'code\'] ?? \'TRY\') === \'TRY\') {
        return $formatted . \' &#8378;\';
    }

    $symbol = mvc_currency_symbol(
        $activeCurrency[\'code\'] ?? $activeCode,
        $activeCurrency[\'symbol\'] ?? \'\'
    );
    return $symbol . \' \' . $formatted;
}
',
    ],
    'prepare_mvcfragmentvars' => [
        'kind' => 'php',
        'code' => '$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.credits/helpers/define_tebex_headless_get_json\', get_defined_vars(), mvc_tpl_current_legacy_dir(), mvc_tpl_current_legacy_file());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'if_remoteprovider_equal_shopier' => [
        'kind' => 'php',
        'code' => 'if ($remoteProvider === \'shopier\'): ',
    ],
    'if_shopiererror' => [
        'kind' => 'php',
        'code' => 'if ($shopierError): ',
    ],
    'if_shopiererror_equal_store_not_found' => [
        'kind' => 'php',
        'code' => 'if ($shopierError === \'store_not_found\'): ',
    ],
    'else_shopiererror_equal_store_not_found' => [
        'kind' => 'php',
        'code' => 'else: ',
    ],
    'end_shopiererror_equal_store_not_found' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'elseif_empty_shopierproducts' => [
        'kind' => 'php',
        'code' => 'elseif (empty($shopierProducts)): ',
    ],
    'else_shopiererror' => [
        'kind' => 'php',
        'code' => 'else: ',
    ],
    'loop_shopierproducts_as_product' => [
        'kind' => 'php',
        'code' => 'foreach ($shopierProducts as $product): ',
    ],
    'prepare_productid_productname_productimage_producturl_productprice' => [
        'kind' => 'php',
        'code' => '                    $productId = trim((string)($product[\'id\'] ?? \'\'));
                    if ($productId === \'\') {
                        continue;
                    }

                    $productName = $product[\'name\'] ?? \\mvc_i18n_label(\'ui_4595cb6f44e439c6\');
                    $productImage = $product[\'image\'] ?? \'\';
                    $productUrl = trim((string)($product[\'url\'] ?? \'\'));
                    $productPrice = floatval($product[\'price\'] ?? 0);
                    $productCurrency = strtoupper(trim((string)($product[\'currency\'] ?? \'TRY\')));
                    if ($productCurrency === \'\') {
                        $productCurrency = \'TRY\';
                    }
                    if ($productUrl === \'\') {
                        continue;
                    }
                    $creditAmount = tebexExtractCreditAmount($productName, $productPrice);
                    ',
    ],
    'value_productname' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($productName) ',
    ],
    'value_creditamount' => [
        'kind' => 'echo',
        'code' => ' $creditAmount ',
    ],
    'value_cashname' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($cashName) ',
    ],
    'if_not_empty_productimage' => [
        'kind' => 'php',
        'code' => 'if (!empty($productImage)): ',
    ],
    'value_productimage_source' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($productImage) ',
    ],
    'value_productname_alt_text' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($productName) ',
    ],
    'else_not_empty_productimage' => [
        'kind' => 'php',
        'code' => 'else: ',
    ],
    'end_not_empty_productimage' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_producturl_data_product_url' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($productUrl) ',
    ],
    'value_productid_data_product_id' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($productId) ',
    ],
    'value_productprice_productcurrency' => [
        'kind' => 'echo',
        'code' => ' formatPrice2($productPrice, $productCurrency) ',
    ],
    'end_shopierproducts_as_product' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'end_shopiererror' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'elseif_remoteprovider_equal_tebex' => [
        'kind' => 'php',
        'code' => 'elseif ($remoteProvider === \'tebex\'): ',
    ],
    'if_tebexerror' => [
        'kind' => 'php',
        'code' => 'if ($tebexError): ',
    ],
    'elseif_empty_tebexpackages' => [
        'kind' => 'php',
        'code' => 'elseif (empty($tebexPackages)): ',
    ],
    'else_tebexerror' => [
        'kind' => 'php',
        'code' => 'else: ',
    ],
    'loop_tebexpackages_as_package' => [
        'kind' => 'php',
        'code' => 'foreach ($tebexPackages as $package): ',
    ],
    'prepare_packageid_packagename_packageimage_packageprice_packagecurrency' => [
        'kind' => 'php',
        'code' => '                    $packageId = (int)($package[\'id\'] ?? 0);
                    if ($packageId <= 0) {
                        continue;
                    }
                    $packageName = $package[\'name\'] ?? \\mvc_i18n_label(\'ui_4595cb6f44e439c6\');
                    $packageImage = $package[\'image\'] ?? \'\';
                    $packagePrice = floatval($package[\'total_price\'] ?? $package[\'base_price\'] ?? 0);
                    $packageCurrency = strtoupper(trim((string)(
                        $package[\'currency\'] ??
                        $package[\'currency_code\'] ??
                        $package[\'price_currency\'] ??
                        $package[\'account_currency\'] ??
                        \'USD\'
                    )));
                    if ($packageCurrency === \'\') {
                        $packageCurrency = \'USD\';
                    }
                    $creditAmount = tebexExtractCreditAmount($packageName, $packagePrice);
                    ',
    ],
    'value_packagename' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($packageName) ',
    ],
    'value_creditamount_primary' => [
        'kind' => 'echo',
        'code' => ' $creditAmount ',
    ],
    'value_cashname_primary' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($cashName) ',
    ],
    'if_not_empty_packageimage' => [
        'kind' => 'php',
        'code' => 'if (!empty($packageImage)): ',
    ],
    'value_packageimage_source' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($packageImage) ',
    ],
    'value_packagename_alt_text' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($packageName) ',
    ],
    'else_not_empty_packageimage' => [
        'kind' => 'php',
        'code' => 'else: ',
    ],
    'end_not_empty_packageimage' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_packageid_data_package_id' => [
        'kind' => 'echo',
        'code' => ' $packageId ',
    ],
    'value_packageprice_packagecurrency' => [
        'kind' => 'echo',
        'code' => ' formatPrice2($packagePrice, $packageCurrency) ',
    ],
    'end_tebexpackages_as_package' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'end_tebexerror' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'else_remoteprovider_equal_shopier' => [
        'kind' => 'php',
        'code' => 'else: ',
    ],
    'loop_credits_as_credit' => [
        'kind' => 'php',
        'code' => 'foreach ($credits as $credit): ',
    ],
    'prepare_id_data_creditamountlocal_bonus_image_name' => [
        'kind' => 'php',
        'code' => '                $id = $credit[\'id\'];
                $data = json_decode($credit[\'data\'], true)[0];

                $creditAmountLocal = (int)$data[\'number\'];
                $bonus = (int)($data[\'bonus\'] ?? 0);
                $image = $data[\'image\'];
                $name = $data[\'name\'];

                $price = floatval($data[\'price\'] ?? 0);
                $discountedPrice = floatval($data[\'discounted_price\'] ?? 0);
                $discountType = $data[\'discount_type\'] ?? \'none\';
                $discountExpiry = $data[\'discount_expiry\'] ?? \'\';
                $stockType = $data[\'stock_type\'] ?? \'unlimited\';
                $stock = $data[\'stock\'] ?? \'\';

                $priceWithComm = $price + $commission;
                $discountedPriceWithComm = $discountedPrice + $commission;

                $globalDiscountActive = $globalDiscountPercent > 0 &&
                    ($globalDiscountExpiry === \'1000-01-01 00:00:00\' || strtotime($globalDiscountExpiry) > $now);

                $hasProductDiscount = false;
                if (!$globalDiscountActive) {
                    if ($discountType === \'unlimited\' && $discountedPrice > 0) {
                        $hasProductDiscount = true;
                    } elseif ($discountType === \'limited\' && strtotime($discountExpiry) > $now) {
                        $hasProductDiscount = true;
                    }
                }

                if ($globalDiscountActive) {
                    $finalPrice = round($priceWithComm * (100 - $globalDiscountPercent) / 100, 2);
                } elseif ($hasProductDiscount) {
                    $finalPrice = $discountedPriceWithComm;
                } else {
                    $finalPrice = $priceWithComm;
                }
                ',
    ],
    'value_name' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($name) ',
    ],
    'value_creditamountlocal' => [
        'kind' => 'echo',
        'code' => ' $creditAmountLocal ',
    ],
    'value_cashname_tertiary' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($cashName); ',
    ],
    'if_bonus' => [
        'kind' => 'php',
        'code' => 'if ($bonus > 0): ',
    ],
    'value_bonus' => [
        'kind' => 'echo',
        'code' => ' $bonus ',
    ],
    'value_cashname_alternate' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($cashName) ',
    ],
    'end_bonus' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_image_source' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($image) ',
    ],
    'value_name_alt_text' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($name) ',
    ],
    'if_stocktype_equal_limited_stock_not_equal' => [
        'kind' => 'php',
        'code' => 'if ($stockType === \'limited\' && $stock !== \'\'): ',
    ],
    'value_stock' => [
        'kind' => 'echo',
        'code' => ' $stock ',
    ],
    'end_stocktype_equal_limited_stock_not_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_id_data_id' => [
        'kind' => 'echo',
        'code' => ' $id ',
    ],
    'value_finalprice_data_credit' => [
        'kind' => 'echo',
        'code' => ' $finalPrice ',
    ],
    'if_globaldiscountactive_hasproductdiscount' => [
        'kind' => 'php',
        'code' => 'if ($globalDiscountActive || $hasProductDiscount): ',
    ],
    'value_pricewithcomm' => [
        'kind' => 'echo',
        'code' => ' formatPrice($priceWithComm) ',
    ],
    'value_finalprice' => [
        'kind' => 'echo',
        'code' => ' formatPrice($finalPrice) ',
    ],
    'else_globaldiscountactive_hasproductdiscount' => [
        'kind' => 'php',
        'code' => 'else: ',
    ],
    'value_finalprice_primary' => [
        'kind' => 'echo',
        'code' => ' formatPrice($finalPrice) ',
    ],
    'end_globaldiscountactive_hasproductdiscount' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'end_credits_as_credit' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'end_remoteprovider_equal_shopier' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
];
