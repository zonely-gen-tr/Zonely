<?php

if (!isset($getSettings) || !is_array($getSettings) || empty($getSettings)) {
    $__mvcFragmentVars = mvc_fragment('Pages/Main/main.credits/data/load_settings', get_defined_vars());
    if (is_array($__mvcFragmentVars)) {
        extract($__mvcFragmentVars, EXTR_OVERWRITE);
    }
    unset($__mvcFragmentVars);

    $getSettings = $settings->fetch();
}

$commission = isset($getSettings['commission']) ? floatval($getSettings['commission']) : 0;
$globalDiscountPercent = isset($getSettings['globaldiscounts']) ? floatval($getSettings['globaldiscounts']) : 0;
$globalDiscountExpiry = $getSettings['globaldiscountsexpiry_at'] ?? '1000-01-01 00:00:00';
$cashName = $getSettings['cashName'] ?? '';

$addons = json_decode($getSettings['addons'] ?? '{}', true);
$shopierEnabled = isset($addons['shopierStatus']) && (int) $addons['shopierStatus'] === 1;
$shopierShopUrl = trim((string) ($getSettings['shopierShopUrl'] ?? ''));
if ($shopierShopUrl === '') {
    $shopierShopUrl = trim((string) ($getSettings['shopierUserName'] ?? ''));
}
$shopierApiToken = trim((string) ($getSettings['shopierApiToken'] ?? ''));
if ($shopierApiToken === '') {
    $shopierApiToken = trim((string) ($getSettings['shopierPassword'] ?? ''));
}
$tebexEnabled = isset($addons['tebexStoreStatus']) && (int) $addons['tebexStoreStatus'] === 1;
$tebexPublic = trim($getSettings['tebexPublic'] ?? '');
$tebexSecret = trim($getSettings['tebexSecret'] ?? '');

if (!function_exists('tebexHeadlessGetJson')) {
    function tebexHeadlessGetJson($url, $publicToken = '', $secret = '')
    {
        $__mvcFragmentVars = mvc_fragment('Pages/Main/main.credits/prepare/ch_primary', get_defined_vars());
        if (is_array($__mvcFragmentVars)) {
            extract($__mvcFragmentVars, EXTR_OVERWRITE);
        }
        unset($__mvcFragmentVars);

        $__mvcFragmentVars = mvc_fragment('Pages/Main/main.credits/http/enable_payment_response', get_defined_vars());
        if (is_array($__mvcFragmentVars)) {
            extract($__mvcFragmentVars, EXTR_OVERWRITE);
        }
        unset($__mvcFragmentVars);

        $__mvcFragmentVars = mvc_fragment('Pages/Main/main.credits/http/set_request_timeout_10_seconds', get_defined_vars());
        if (is_array($__mvcFragmentVars)) {
            extract($__mvcFragmentVars, EXTR_OVERWRITE);
        }
        unset($__mvcFragmentVars);

        $headers = ['Accept: application/json'];
        if ($publicToken !== '' && $secret !== '') {
            $headers[] = 'Authorization: Basic ' . base64_encode($publicToken . ':' . $secret);
            $headers[] = 'Content-Type: application/json';
        }
        $__mvcFragmentVars = mvc_fragment('Pages/Main/main.credits/http/set_payment_headers', get_defined_vars());
        if (is_array($__mvcFragmentVars)) {
            extract($__mvcFragmentVars, EXTR_OVERWRITE);
        }
        unset($__mvcFragmentVars);

        $__mvcFragmentVars = mvc_fragment('Pages/Main/main.credits/prepare/body_secondary', get_defined_vars());
        if (is_array($__mvcFragmentVars)) {
            extract($__mvcFragmentVars, EXTR_OVERWRITE);
        }
        unset($__mvcFragmentVars);

        $__mvcFragmentVars = mvc_fragment('Pages/Main/main.credits/prepare/http_code_primary', get_defined_vars());
        if (is_array($__mvcFragmentVars)) {
            extract($__mvcFragmentVars, EXTR_OVERWRITE);
        }
        unset($__mvcFragmentVars);

        $__mvcFragmentVars = mvc_fragment('Pages/Main/main.credits/prepare/err_secondary', get_defined_vars());
        if (is_array($__mvcFragmentVars)) {
            extract($__mvcFragmentVars, EXTR_OVERWRITE);
        }
        unset($__mvcFragmentVars);

        $__mvcFragmentVars = mvc_fragment('Pages/Main/main.credits/http/close_payment_request', get_defined_vars());
        if (is_array($__mvcFragmentVars)) {
            extract($__mvcFragmentVars, EXTR_OVERWRITE);
        }
        unset($__mvcFragmentVars);

        if ($body === false || $httpCode >= 400) {
            return [null, $httpCode, $err ?: 'HTTP ' . $httpCode];
        }
        $data = json_decode($body, true);
        if (!is_array($data)) {
            return [null, $httpCode, 'Invalid JSON'];
        }
        return [$data, $httpCode, null];
    }
}

if (!function_exists('tebexExtractCreditAmount')) {
    function tebexExtractCreditAmount($name, $fallback)
    {
        if (preg_match('/(\d+)/', (string) $name, $m)) {
            $val = (int) $m[1];
            if ($val > 0) {
                return $val;
            }
        }
        return (int) round((float) $fallback);
    }
}

if (!function_exists('shopierStoreNormalizeText')) {
    function shopierStoreNormalizeText($text)
    {
        $text = html_entity_decode((string) $text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = preg_replace('/\s+/u', ' ', $text);
        return trim((string) $text);
    }
}

if (!function_exists('shopierStoreProductLog')) {
    function shopierStoreProductLog($message, $context = [])
    {
        $line = '[' . date('Y-m-d H:i:s') . '] ' . shopierStoreNormalizeText($message);
        if (is_array($context) && !empty($context)) {
            $json = json_encode($context, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
            if (is_string($json) && $json !== '') {
                $line .= ' ' . $json;
            }
        }
        $line .= PHP_EOL;
        @file_put_contents($__mvcViewDir . '/shopier_products.log', $line, FILE_APPEND);
    }
}

if (!function_exists('shopierStoreResolveUrl')) {
    function shopierStoreResolveUrl($url)
    {
        $url = trim((string) $url);
        if ($url === '') {
            return '';
        }

        if (strpos($url, '//') === 0) {
            return 'https:' . $url;
        }

        if (preg_match('#^https?://#i', $url)) {
            return $url;
        }

        if ($url[0] === '/') {
            return 'https://www.shopier.com' . $url;
        }

        return 'https://www.shopier.com/' . ltrim($url, '/');
    }
}

if (!function_exists('shopierStoreExtractStoreSlug')) {
    function shopierStoreExtractStoreSlug($value)
    {
        $value = trim((string) $value);
        if ($value === '') {
            return '';
        }

        if (preg_match('#^https?://#i', $value)) {
            $path = parse_url($value, PHP_URL_PATH);
            if (is_string($path) && $path !== '') {
                $parts = array_values(array_filter(explode('/', trim($path, '/'))));
                if (!empty($parts)) {
                    return trim((string) $parts[0]);
                }
            }
        }

        $value = trim($value, "/ \t\n\r\0\x0B");
        $value = preg_replace('#^(?:www\.)?shopier\.com/#i', '', $value);
        if (strpos($value, '/') !== false) {
            $parts = array_values(array_filter(explode('/', $value)));
            if (!empty($parts)) {
                return trim((string) $parts[0]);
            }
        }

        return $value;
    }
}

if (!function_exists('shopierStoreBuildStoreUrl')) {
    function shopierStoreBuildStoreUrl($value)
    {
        $value = trim((string) $value);
        if ($value === '') {
            return '';
        }

        if (preg_match('#^https?://#i', $value)) {
            return rtrim($value, '/');
        }

        $slug = shopierStoreExtractStoreSlug($value);
        if ($slug === '') {
            return '';
        }

        return 'https://www.shopier.com/' . rawurlencode($slug);
    }
}

if (!function_exists('shopierStoreExtractImageUrl')) {
    function shopierStoreExtractImageUrl($value)
    {
        $value = trim((string) $value);
        if ($value === '') {
            return '';
        }

        if (strpos($value, ',') !== false) {
            $parts = explode(',', $value);
            $value = trim((string) $parts[0]);
        }

        if (strpos($value, ' ') !== false) {
            $parts = preg_split('/\s+/', $value);
            $value = trim((string) ($parts[0] ?? ''));
        }

        return shopierStoreResolveUrl($value);
    }
}

if (!function_exists('shopierStoreParseMoney')) {
    function shopierStoreParseMoney($value)
    {
        $raw = shopierStoreNormalizeText($value);
        if ($raw === '') {
            return [0.0, 'TRY'];
        }

        $currency = 'TRY';
        if (stripos($raw, 'USD') !== false || strpos($raw, '$') !== false) {
            $currency = 'USD';
        } elseif (stripos($raw, 'EUR') !== false || strpos($raw, '€') !== false) {
            $currency = 'EUR';
        } elseif (stripos($raw, 'TRY') !== false || stripos($raw, 'TL') !== false || strpos($raw, '₺') !== false) {
            $currency = 'TRY';
        }

        if (preg_match('/-?\d[\d\.\,]*/u', $raw, $m)) {
            $number = str_replace('.', '', $m[0]);
            $number = str_replace(',', '.', $number);
            return [round((float) $number, 2), $currency];
        }

        return [0.0, $currency];
    }
}

if (!function_exists('shopierStoreHttpGet')) {
    function shopierStoreHttpGet($url, $bearerToken = '')
    {
        $__mvcFragmentVars = mvc_fragment('Pages/Main/main.credits/prepare/ch_secondary', get_defined_vars());
        if (is_array($__mvcFragmentVars)) {
            extract($__mvcFragmentVars, EXTR_OVERWRITE);
        }
        unset($__mvcFragmentVars);

        $__mvcFragmentVars = mvc_fragment('Pages/Main/main.credits/http/enable_payment_response_secondary', get_defined_vars());
        if (is_array($__mvcFragmentVars)) {
            extract($__mvcFragmentVars, EXTR_OVERWRITE);
        }
        unset($__mvcFragmentVars);

        $__mvcFragmentVars = mvc_fragment('Pages/Main/main.credits/http/set_request_timeout_15_seconds', get_defined_vars());
        if (is_array($__mvcFragmentVars)) {
            extract($__mvcFragmentVars, EXTR_OVERWRITE);
        }
        unset($__mvcFragmentVars);

        $__mvcFragmentVars = mvc_fragment('Pages/Main/main.credits/http/enable_redirect_following', get_defined_vars());
        if (is_array($__mvcFragmentVars)) {
            extract($__mvcFragmentVars, EXTR_OVERWRITE);
        }
        unset($__mvcFragmentVars);

        $__mvcFragmentVars = mvc_fragment('Pages/Main/main.credits/http/enable_response_decoding', get_defined_vars());
        if (is_array($__mvcFragmentVars)) {
            extract($__mvcFragmentVars, EXTR_OVERWRITE);
        }
        unset($__mvcFragmentVars);

        $__mvcFragmentVars = mvc_fragment('Pages/Main/main.credits/http/set_browser_user_agent', get_defined_vars());
        if (is_array($__mvcFragmentVars)) {
            extract($__mvcFragmentVars, EXTR_OVERWRITE);
        }
        unset($__mvcFragmentVars);

        $headers = [
            'Accept: text/html,application/json;q=0.9,*/*;q=0.8',
            'Accept-Language: tr-TR,tr;q=0.9,en-US;q=0.8,en;q=0.7',
            'Cache-Control: no-cache',
            'Pragma: no-cache'
        ];
        if ($bearerToken !== '') {
            $headers = [
                'Accept: application/json',
                'Authorization: Bearer ' . $bearerToken,
                'Content-Type: application/json'
            ];
        }
        $__mvcFragmentVars = mvc_fragment('Pages/Main/main.credits/http/set_payment_headers_secondary', get_defined_vars());
        if (is_array($__mvcFragmentVars)) {
            extract($__mvcFragmentVars, EXTR_OVERWRITE);
        }
        unset($__mvcFragmentVars);

        $__mvcFragmentVars = mvc_fragment('Pages/Main/main.credits/prepare/body_primary', get_defined_vars());
        if (is_array($__mvcFragmentVars)) {
            extract($__mvcFragmentVars, EXTR_OVERWRITE);
        }
        unset($__mvcFragmentVars);

        $__mvcFragmentVars = mvc_fragment('Pages/Main/main.credits/prepare/http_code_secondary', get_defined_vars());
        if (is_array($__mvcFragmentVars)) {
            extract($__mvcFragmentVars, EXTR_OVERWRITE);
        }
        unset($__mvcFragmentVars);

        $__mvcFragmentVars = mvc_fragment('Pages/Main/main.credits/prepare/err_primary', get_defined_vars());
        if (is_array($__mvcFragmentVars)) {
            extract($__mvcFragmentVars, EXTR_OVERWRITE);
        }
        unset($__mvcFragmentVars);

        $__mvcFragmentVars = mvc_fragment('Pages/Main/main.credits/http/close_payment_request_secondary', get_defined_vars());
        if (is_array($__mvcFragmentVars)) {
            extract($__mvcFragmentVars, EXTR_OVERWRITE);
        }
        unset($__mvcFragmentVars);

        if ($body === false || $httpCode >= 400) {
            return [null, $httpCode, $err ?: 'HTTP ' . $httpCode];
        }

        return [$body, $httpCode, null];
    }
}

if (!function_exists('shopierStoreMapApiProducts')) {
    function shopierStoreMapApiProducts($payload)
    {
        $rows = [];
        if (isset($payload['data']) && is_array($payload['data'])) {
            $rows = $payload['data'];
        } elseif (isset($payload['items']) && is_array($payload['items'])) {
            $rows = $payload['items'];
        } elseif (!empty($payload) && array_keys($payload) === range(0, count($payload) - 1)) {
            $rows = $payload;
        }

        $products = [];
        foreach ($rows as $row) {
            if (!is_array($row)) {
                continue;
            }

            $productId = trim((string) ($row['id'] ?? ''));
            $productUrl = trim((string) ($row['url'] ?? ''));
            $productName = shopierStoreNormalizeText($row['title'] ?? '');
            $media = $row['media'][0]['url'] ?? '';
            $stockStatus = strtolower(trim((string) ($row['stockStatus'] ?? 'inStock')));
            $priceRaw = $row['priceData']['discountedPrice'] ?? $row['priceData']['price'] ?? 0;
            $currency = strtoupper(trim((string) ($row['priceData']['currency'] ?? 'TRY')));
            $price = is_numeric($priceRaw) ? (float) $priceRaw : (float) str_replace(',', '.', (string) $priceRaw);

            if ($productId === '' || $productUrl === '' || $productName === '' || $stockStatus === 'outofstock') {
                continue;
            }

            $products[] = [
                'id' => $productId,
                'url' => $productUrl,
                'name' => $productName,
                'image' => trim((string) $media),
                'price' => round($price, 2),
                'currency' => ($currency !== '' ? $currency : 'TRY'),
            ];
        }

        return $products;
    }
}

if (!function_exists('shopierStoreMapPublicProducts')) {
    function shopierStoreMapPublicProducts($html)
    {
        $products = [];
        $seen = [];

        if (class_exists('DOMDocument') && class_exists('DOMXPath')) {
            $dom = new DOMDocument();
            libxml_use_internal_errors(true);
            $loaded = $dom->loadHTML('<?xml encoding="UTF-8">' . $html);
            libxml_clear_errors();

            if ($loaded) {
                $xpath = new DOMXPath($dom);
                $__mvcFragmentVars = mvc_fragment('Pages/Main/main.credits/prepare/nodes', get_defined_vars());
                if (is_array($__mvcFragmentVars)) {
                    extract($__mvcFragmentVars, EXTR_OVERWRITE);
                }
                unset($__mvcFragmentVars);

                foreach ($nodes as $node) {
                    $href = shopierStoreResolveUrl($node->getAttribute('href'));
                    if (!preg_match('~^(?:https?://(?:www\.)?shopier\.com)?/[^/]+/(\d+)(?:[/?#].*)?$~i', $href, $m)) {
                        continue;
                    }

                    $productId = trim((string) ($node->getAttribute('data-back-id') ?: $node->getAttribute('data-product-id') ?: $m[1]));
                    if ($productId === '' || isset($seen[$productId])) {
                        continue;
                    }

                    $title = shopierStoreNormalizeText($xpath->evaluate('string(.//h3[contains(@class,"shopier-store--store-product-card-title")])', $node));
                    $priceData = shopierStoreNormalizeText($xpath->evaluate('string(.//div[contains(@class,"shopier-store--store-product-card-price-current")]/@data-price)', $node));
                    if ($priceData === '') {
                        $value = shopierStoreNormalizeText($xpath->evaluate('string(.//span[contains(@class,"price-value")])', $node));
                        $cent = shopierStoreNormalizeText($xpath->evaluate('string(.//span[contains(@class,"price-cent")])', $node));
                        $currencyText = shopierStoreNormalizeText($xpath->evaluate('string(.//span[contains(@class,"price-currency")])', $node));
                        $priceData = trim($value . ($cent !== '' ? ',' . preg_replace('/[^0-9]/', '', $cent) : '') . ' ' . $currencyText);
                    }

                    [$price, $currency] = shopierStoreParseMoney($priceData);
                    $image = '';
                    $__mvcFragmentVars = mvc_fragment('Pages/Main/main.credits/prepare/img_node', get_defined_vars());
                    if (is_array($__mvcFragmentVars)) {
                        extract($__mvcFragmentVars, EXTR_OVERWRITE);
                    }
                    unset($__mvcFragmentVars);

                    if ($imgNode) {
                        $image = shopierStoreExtractImageUrl(
                            $imgNode->getAttribute('src') ?: $imgNode->getAttribute('data-src') ?: $imgNode->getAttribute('data-lazy-src') ?: $imgNode->getAttribute('srcset') ?: $imgNode->getAttribute('data-srcset')
                        );
                    }

                    if ($title === '') {
                        $title = shopierStoreNormalizeText($node->textContent);
                    }
                    if ($title === '') {
                        continue;
                    }

                    $seen[$productId] = true;
                    $products[] = [
                        'id' => $productId,
                        'url' => $href,
                        'name' => $title,
                        'image' => $image,
                        'price' => $price,
                        'currency' => $currency,
                    ];
                }
            }
        }

        if (!empty($products)) {
            return $products;
        }

        if (preg_match_all('~<a[^>]+href="((?:https?://(?:www\.)?shopier\.com)?/[^/]+/(\d+)(?:[/?#][^"]*)?)"[^>]*class="[^"]*shopier-store--store-product-card-link[^"]*"[^>]*>(.*?)</a>~is', $html, $matches, PREG_SET_ORDER)) {
            foreach ($matches as $match) {
                $href = shopierStoreResolveUrl($match[1]);
                $productId = trim((string) $match[2]);
                $block = $match[3] ?? '';
                if ($productId === '' || isset($seen[$productId])) {
                    continue;
                }

                $title = '';
                if (preg_match('#<h3[^>]*shopier-store--store-product-card-title[^>]*>(.*?)</h3>#is', $block, $titleMatch)) {
                    $title = shopierStoreNormalizeText(strip_tags($titleMatch[1]));
                }

                $image = '';
                if (preg_match('#<img[^>]+src="([^"]+)"#i', $block, $imgMatch)) {
                    $image = shopierStoreExtractImageUrl($imgMatch[1]);
                } elseif (preg_match('#<img[^>]+data-src="([^"]+)"#i', $block, $imgMatch)) {
                    $image = shopierStoreExtractImageUrl($imgMatch[1]);
                }

                $priceRaw = '';
                if (preg_match('#data-price="([^"]+)"#i', $block, $priceMatch)) {
                    $priceRaw = shopierStoreNormalizeText($priceMatch[1]);
                } else {
                    $priceRaw = shopierStoreNormalizeText(strip_tags($block));
                }
                [$price, $currency] = shopierStoreParseMoney($priceRaw);

                if ($title === '') {
                    continue;
                }

                $seen[$productId] = true;
                $products[] = [
                    'id' => $productId,
                    'url' => $href,
                    'name' => $title,
                    'image' => $image,
                    'price' => $price,
                    'currency' => $currency,
                ];
            }
        }

        return $products;
    }
}

if (!function_exists('shopierStoreFetchProducts')) {
    function shopierStoreFetchProducts($shopierShopUrl = '', $shopierApiToken = '')
    {
        $storeSlug = shopierStoreExtractStoreSlug($shopierShopUrl);
        $storeUrl = shopierStoreBuildStoreUrl($shopierShopUrl);
        $token = trim((string) $shopierApiToken);
        shopierStoreProductLog('fetch_start', [
            'store_slug' => ($storeSlug !== '' ? $storeSlug : '-'),
            'store_url' => ($storeUrl !== '' ? $storeUrl : '-'),
            'token_present' => ($token !== '' ? 1 : 0),
        ]);

        if ($token !== '') {
            [$apiBody, $apiCode, $apiErr] = shopierStoreHttpGet('https://api.shopier.com/v1/products', $token);
            shopierStoreProductLog('api_fetch_done', [
                'code' => $apiCode,
                'error' => $apiErr,
                'body_length' => (is_string($apiBody) ? strlen($apiBody) : 0),
            ]);

            if (is_string($apiBody) && $apiBody !== '') {
                $apiJson = json_decode($apiBody, true);
                if (is_array($apiJson)) {
                    $mappedApiProducts = shopierStoreMapApiProducts($apiJson);
                    shopierStoreProductLog('api_parse_done', [
                        'products' => count($mappedApiProducts),
                        'keys' => implode(',', array_slice(array_keys($apiJson), 0, 10)),
                    ]);
                    if (!empty($mappedApiProducts)) {
                        shopierStoreProductLog('fetch_success', [
                            'source' => 'api',
                            'products' => count($mappedApiProducts),
                            'first_product' => ($mappedApiProducts[0]['name'] ?? '-'),
                        ]);
                        return [$mappedApiProducts, 'api', null];
                    }
                } else {
                    shopierStoreProductLog('api_json_invalid', [
                        'preview' => substr(shopierStoreNormalizeText($apiBody), 0, 400),
                    ]);
                }
            } else {
                shopierStoreProductLog('api_fetch_failed', [
                    'code' => $apiCode,
                    'error' => $apiErr,
                ]);
            }
        }

        if ($storeUrl === '') {
            shopierStoreProductLog('fetch_failed', ['source' => 'none', 'error' => 'missing_store_url']);
            return [[], 'none', 'missing_store_url'];
        }

        [$html, $httpCode, $err] = shopierStoreHttpGet($storeUrl);
        shopierStoreProductLog('public_fetch_done', [
            'code' => $httpCode,
            'error' => $err,
            'html_length' => (is_string($html) ? strlen($html) : 0),
            'url' => $storeUrl,
        ]);

        if (!is_string($html) || $html === '') {
            shopierStoreProductLog('fetch_failed', [
                'source' => 'public',
                'error' => ($err ?: ('HTTP ' . $httpCode)),
            ]);
            return [[], 'public', $err ?: ('HTTP ' . $httpCode)];
        }

        if (
            stripos($html, '<title>Not Found | Shopier</title>') !== false ||
            stripos($html, '>Not Found | Shopier<') !== false
        ) {
            shopierStoreProductLog('fetch_failed', [
                'source' => 'public',
                'error' => 'store_not_found',
                'store_slug' => $storeSlug,
                'store_url' => $storeUrl,
            ]);
            return [[], 'public', 'store_not_found'];
        }

        $products = shopierStoreMapPublicProducts($html);
        shopierStoreProductLog('public_parse_done', [
            'products' => count($products),
            'has_card_class' => (strpos($html, 'shopier-store--store-product-card-link') !== false ? 1 : 0),
            'has_product_schema' => (strpos($html, '"@type":"Product"') !== false || strpos($html, '"@type": "Product"') !== false ? 1 : 0),
            'preview' => (empty($products) ? substr(shopierStoreNormalizeText($html), 0, 400) : ''),
        ]);

        if (empty($products)) {
            shopierStoreProductLog('fetch_failed', [
                'source' => 'public',
                'error' => 'store_parse_failed',
            ]);
            return [[], 'public', 'store_parse_failed'];
        }

        shopierStoreProductLog('fetch_success', [
            'source' => 'public',
            'products' => count($products),
            'first_product' => ($products[0]['name'] ?? '-'),
        ]);
        return [$products, 'public', null];
    }
}

$remoteProvider = 'local';
if ($shopierEnabled) {
    $remoteProvider = 'shopier';
} elseif ($tebexEnabled) {
    $remoteProvider = 'tebex';
}

$shopierProducts = [];
$shopierError = null;
$shopierSource = 'none';
if ($remoteProvider === 'shopier') {
    if ($shopierShopUrl === '' && $shopierApiToken === '') {
        $shopierError = 'missing_credentials';
        shopierStoreProductLog('provider_disabled', ['error' => $shopierError]);
    } else {
        [$shopierProducts, $shopierSource, $shopierError] = shopierStoreFetchProducts($shopierShopUrl, $shopierApiToken);
        shopierStoreProductLog('provider_result', [
            'source' => $shopierSource,
            'error' => $shopierError,
            'products' => count($shopierProducts),
        ]);
    }
}

$tebexPackages = [];
$tebexError = null;
if ($remoteProvider === 'tebex') {
    if ($tebexPublic === '' || $tebexSecret === '') {
        $tebexError = 'missing_api_keys';
    } else {
        $tebexUrl = 'https://headless.tebex.io/api/accounts/' . rawurlencode($tebexPublic) . '/packages';
        [$tebexResp, $tebexCode, $tebexErr] = tebexHeadlessGetJson($tebexUrl, $tebexPublic, $tebexSecret);
        if (!empty($tebexResp['data']) && is_array($tebexResp['data'])) {
            $tebexPackages = $tebexResp['data'];
        } else {
            $tebexError = 'fetch_failed';
        }
    }
}

$now = time();

$credits = [];
if ($remoteProvider === 'local') {
    $__mvcFragmentVars = mvc_fragment('Pages/Main/main.credits/data/load_credit', get_defined_vars());
    if (is_array($__mvcFragmentVars)) {
        extract($__mvcFragmentVars, EXTR_OVERWRITE);
    }
    unset($__mvcFragmentVars);

    $stmt->execute();
    $credits = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
