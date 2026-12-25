<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once __DIR__ . '/ZonelySiteInstall.php';

function zonelyMigrationPrepareStorage(PDO $db, bool $history): void
{
    $db->exec('CREATE TABLE IF NOT EXISTS zonely_migration_ids (
        source CHAR(64) NOT NULL, target_table VARCHAR(80) NOT NULL,
        source_key VARCHAR(200) NOT NULL, target_id INT NOT NULL,
        PRIMARY KEY (source, target_table, source_key)
    ) ENGINE=InnoDB');
    if (!$history) return;
    $db->exec('CREATE TABLE IF NOT EXISTS zonely_migration_order_history (
        id INT PRIMARY KEY AUTO_INCREMENT, userid INT NOT NULL, order_id INT NULL,
        state VARCHAR(20) NOT NULL, currency CHAR(3) NOT NULL, disposition VARCHAR(32) NOT NULL,
        payload LONGTEXT NOT NULL, created_at DATETIME NOT NULL
    ) ENGINE=InnoDB');
    $db->exec('CREATE TABLE IF NOT EXISTS zonely_migration_entitlement_history (
        id INT PRIMARY KEY AUTO_INCREMENT, userid INT NOT NULL, source_product_id BIGINT NOT NULL,
        product_id INT NULL, license_id INT NULL, state VARCHAR(20) NOT NULL,
        disposition VARCHAR(24) NOT NULL, starts_at DATETIME NOT NULL, expires_at DATETIME NULL
    ) ENGINE=InnoDB');
}

function zonelyMigrationTimestamp(?string $value): ?string
{
    return $value === null ? null : (new DateTimeImmutable($value))->setTimezone(new DateTimeZone('UTC'))->format('Y-m-d H:i:s');
}

function zonelyMigrationLink(?string $value): ?string
{
    if ($value === null || preg_match('/[\x00-\x20\\\\]/', $value)) {
        return null;
    }
    return preg_match('~^(?:https?://[^/]+|/(?!/)|#)~i', $value) ? $value : null;
}

function zonelyLeaderOsSourcePath(string $url, string $origin): ?string
{
    if ($url === $origin) return '/';
    if (strpos($url, $origin . '/') === 0) $url = substr($url, strlen($origin));
    if (!preg_match('~^/(?:[a-zA-Z0-9_-]+/)*[a-zA-Z0-9_-]*$~D', $url)) return null;
    return rtrim($url, '/') ?: '/';
}

function zonelyLeaderOsLink(?string $url, string $origin, array $routes): ?string
{
    $url = zonelyMigrationLink($url);
    if ($url === null) return null;
    $base = substr($url, 0, strcspn($url, '?#'));
    $path = zonelyLeaderOsSourcePath($base, $origin);
    $target = $routes[$path] ?? null;
    return $target !== null && zonelyLeaderOsSourcePath($target, $origin) !== null
        ? $target . substr($url, strlen($base))
        : $url;
}

function zonelyLeaderOsPunishmentTime($value): ?int
{
    if (!is_string($value) || !preg_match('~^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:Z|[+-]\d{2}:\d{2})$~D', $value)) {
        return null;
    }
    try {
        $date = new DateTimeImmutable($value);
        $errors = DateTimeImmutable::getLastErrors();
        return empty($errors['warning_count']) && empty($errors['error_count']) ? (int)$date->format('Uv') : null;
    } catch (Exception $error) {
        return null;
    }
}

function zonelyLeaderOsCampaignReview(PDO $db, array $gamingNight, array $catalog, array $productIds): array
{
    $listed = array_column($gamingNight['event']['products'] ?? [], null, 'id');
    foreach ($gamingNight['products'] ?? [] as $product) {
        $id = $product['id'] ?? null;
        if (is_int($id) && $id > 0) {
            $listed[$id] = array_replace($listed[$id] ?? [], $product);
        }
    }
    $originalPrices = array_column($catalog, 'price', 'sourceId');
    $price = $db->prepare('SELECT price FROM products WHERE id = ?');
    $offers = [];
    $nativeItems = [];
    foreach ($listed as $id => $product) {
        $targetId = $productIds[$id] ?? null;
        $sourcePrice = $product['price'] ?? $originalPrices[$id] ?? null;
        $sale = $product['discountedPrice'] ?? null;
        $stock = $product['stock'] ?? null;
        $offer = [
            'sourceProductId' => $id, 'productId' => $targetId, 'sourcePrice' => $sourcePrice,
            'discountedPrice' => $sale, 'stock' => $stock, 'targetPrice' => null, 'discountRate' => null,
        ];
        if ($targetId === null) {
            $offers[] = $offer + ['status' => 'unmatched-product'];
            continue;
        }
        $price->execute([$targetId]);
        $offer['targetPrice'] = (float)$price->fetchColumn();
        if (!is_numeric($sourcePrice) || !is_numeric($sale) || (float)$sale <= 0
            || (float)$sale >= (float)$sourcePrice || !is_int($stock) || $stock < -1) {
            $offers[] = $offer + ['status' => 'incomplete-offer'];
            continue;
        }
        if ((float)$sourcePrice !== $offer['targetPrice']) {
            $offers[] = $offer + ['status' => 'different-target-price'];
            continue;
        }
        $rate = round(100 * (1 - (float)$sale / $offer['targetPrice']), 2);
        $offer['discountRate'] = $rate;
        if ($rate <= 0 || round($offer['targetPrice'] * (100 - $rate) / 100, 2) !== (float)$sale) {
            $offers[] = $offer + ['status' => 'different-discount-rounding'];
            continue;
        }
        $offers[] = $offer + ['status' => 'mapped'];
        $nativeItems[] = [
            'product_id' => $targetId, 'sort_order' => count($nativeItems), 'display_rate' => 100,
            'discount_rate' => $rate, 'stock' => $stock,
        ];
    }
    return ['offers' => $offers, 'normal' => $nativeItems];
}

function zonelyLeaderOsImportCampaign(PDO $db, array $gamingNight, array $review, int $editor, callable $save): string
{
    if (($gamingNight['event']['active'] ?? false) !== true || !$review['normal']) return 'archive-only';
    if (count($review['normal']) !== count($review['offers'])) return 'partial-offers';

    $schedule = $gamingNight['schedule'] ?? [];
    $day = $schedule['day'] ?? null;
    $clock = static function ($value): ?int {
        if (!is_string($value) && !is_int($value)) return null;
        $value = str_pad((string)$value, 4, '0', STR_PAD_LEFT);
        if (!preg_match('/^([01][0-9]|2[0-3])([0-5][0-9])$/D', $value, $parts)) return null;
        return (int)$parts[1] * 60 + (int)$parts[2];
    };
    $start = $clock($schedule['start'] ?? null);
    $end = $clock($schedule['end'] ?? null);
    if (!in_array($day, ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'], true)
        || !in_array($schedule['timezone'] ?? null, ['Europe/Istanbul', 'Turkey'], true)
        || $start === null || $end === null || $end < $start) return 'incompatible-schedule';

    $table = $db->query("SELECT ENGINE FROM information_schema.TABLES
        WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'campaings'")->fetchColumn();
    if ($table !== 'InnoDB') return 'unavailable-target';
    if ($db->query('SELECT id FROM campaings ORDER BY id LIMIT 1 FOR UPDATE')->fetchColumn() !== false) {
        return 'existing-campaign';
    }
    $format = static fn (int $minute): string => sprintf('%02d:%02d', intdiv($minute % 1440, 60), $minute % 60);
    $configuration = [
        'settings' => ['selection_mode' => 'normal', 'random_display_count' => 5],
        'normal' => $review['normal'], 'plugin_data' => [], 'skin_data' => [], 'cosmetic_data' => [],
    ];
    $save('campaings', 'gaming-night', [
        'userid' => $editor, 'week' => $day, 'start_date' => $format($start),
        'end_date' => $format($end + 1), 'dataJson' => json_encode($configuration, JSON_THROW_ON_ERROR),
    ]);
    return 'native-campaign';
}

function zonelyLeaderOsImportLiteBans(PDO $db, array $history, callable $save): void
{
    if (!$history) return;
    $addons = json_decode((string)$db->query('SELECT addons FROM settings WHERE id = 1')->fetchColumn(), true);
    if ((int)($addons['punishment_litebans'] ?? 0) !== 1 || (int)($addons['punishment_advancedban'] ?? 0) === 1) return;

    $tables = ['bans' => 'litebans_bans', 'mutes' => 'litebans_mutes', 'warnings' => 'litebans_warnings'];
    $schema = $db->prepare("SELECT c.COLUMN_NAME AS name, c.COLUMN_DEFAULT AS column_default,
            c.IS_NULLABLE AS nullable, c.EXTRA AS extra, c.DATA_TYPE AS type
        FROM information_schema.COLUMNS c JOIN information_schema.TABLES t
          ON t.TABLE_SCHEMA = c.TABLE_SCHEMA AND t.TABLE_NAME = c.TABLE_NAME
        WHERE c.TABLE_SCHEMA = DATABASE() AND c.TABLE_NAME = ? AND t.ENGINE = 'InnoDB'");
    $schema->execute(['zonely_perms_players']);
    $players = array_column($schema->fetchAll(PDO::FETCH_ASSOC), null, 'name');
    if (!isset($players['uuid'], $players['username'])) return;
    $lookup = $db->prepare('SELECT uuid, username FROM zonely_perms_players WHERE username = ? LIMIT 2');
    $values = [
        'uuid' => '', 'ip' => null, 'reason' => '', 'banned_by_uuid' => '', 'banned_by_name' => '',
        'time' => 0, 'until' => 0, 'template' => 255, 'server_scope' => '*', 'server_origin' => 'website',
        'silent' => 1, 'ipban' => 0, 'ipban_wildcard' => 0, 'active' => 0,
    ];
    $now = (int)floor(microtime(true) * 1000);
    foreach ($tables as $kind => $table) {
        if (empty($history[$kind])) continue;
        $columns = $values;
        if ($kind === 'warnings') $columns['warned'] = 1;
        $schema->execute([$table]);
        $target = array_column($schema->fetchAll(PDO::FETCH_ASSOC), null, 'name');
        if (array_diff_key($columns, $target) || ($target['ip']['nullable'] ?? '') !== 'YES'
            || !in_array($target['active']['type'] ?? '', ['bit', 'tinyint'], true)
            || ($target['id']['extra'] ?? '') !== 'auto_increment') continue;
        foreach (array_diff_key($target, $columns, ['id' => true]) as $unused) {
            if ($unused['nullable'] === 'NO' && $unused['column_default'] === null && $unused['extra'] === '') continue 2;
        }
        $bitColumns = array_filter($target, static fn ($column) => $column['type'] === 'bit');
        $check = $db->prepare("SELECT CAST(active AS UNSIGNED) FROM `{$table}` WHERE id = ?");
        $seen = [];
        foreach ($history[$kind] as $entry) {
            $key = $entry['id'] ?? null;
            $player = $entry['player'] ?? null;
            $issued = zonelyLeaderOsPunishmentTime($entry['issuedAt'] ?? null);
            $expires = zonelyLeaderOsPunishmentTime($entry['expiresAt'] ?? null);
            $removed = is_string($entry['removedBy'] ?? null) && trim($entry['removedBy']) !== '';
            $expired = $expires === null ? ($entry['expired'] ?? false) === true : $expires < $now;
            if (!is_int($key) || $key < 1 || isset($seen[$key]) || !is_string($player)
                || !preg_match('~^\.?[A-Za-z0-9_]{1,32}$~D', $player) || $issued === null || $issued <= 0 || $issued >= $now
                || (!$removed && !$expired)) continue;

            $lookup->execute([$player]);
            $matches = $lookup->fetchAll(PDO::FETCH_ASSOC);
            if (count($matches) !== 1 || strcasecmp($matches[0]['username'], $player) !== 0) continue;
            $hex = strtolower(str_replace('-', '', $matches[0]['uuid']));
            if (!preg_match('~^[0-9a-f]{32}$~D', $hex) || $hex === str_repeat('0', 32)) continue;

            $record = $columns;
            $record['uuid'] = vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split($hex, 4));
            $record['reason'] = '[LeaderOS geçmişi] ' . mb_substr(strip_tags((string)($entry['reason'] ?? '')), 0, 500);
            $record['banned_by_name'] = mb_substr(strip_tags((string)($entry['staff'] ?? '')), 0, 64);
            $record['time'] = $issued;
            $record['until'] = $expires !== null && $expires >= $issued && $expires < $now ? $expires : $issued;
            $id = $save($table, $key, $record, true, $bitColumns);
            $check->execute([$id]);
            if ((string)$check->fetchColumn() !== '0') {
                throw new RuntimeException('LiteBans geçmiş kaydının pasif durumu doğrulanamadı.');
            }
            $seen[$key] = true;
        }
    }
}

function zonelyMigrationHtml(string $html, array $media, array $files, ?callable $mapLink = null): string
{
    $paths = [];
    foreach ($media as $asset) {
        if (isset($files[$asset['file']])) {
            $paths[$asset['source']] = '/Files/Assets/img/buyuk-goc/' . basename($asset['file']);
            $paths[str_replace('&amp;', '&', $asset['source'])] = $paths[$asset['source']];
        }
    }
    $document = new DOMDocument();
    $document->loadHTML('<?xml encoding="UTF-8"><html><body>' . $html . '</body></html>', LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
    $body = $document->getElementsByTagName('body')->item(0);
    $allowed = array_fill_keys(explode(' ', 'a img p br strong b em i u h1 h2 h3 h4 h5 h6 ul ol li blockquote pre code hr div span table thead tbody tr td th'), true);
    $visit = static function (DOMNode $parent) use (&$visit, $allowed, $paths, $mapLink): void {
        foreach (iterator_to_array($parent->childNodes) as $node) {
            if ($node instanceof DOMText) {
                continue;
            }
            if (!$node instanceof DOMElement || !isset($allowed[$node->tagName])) {
                $parent->removeChild($node);
                continue;
            }
            $href = $node->tagName === 'a' ? zonelyMigrationLink($node->getAttribute('href')) : null;
            $src = $node->tagName === 'img' ? $paths[$node->getAttribute('src')] ?? null : null;
            $alt = $node->getAttribute('alt');
            foreach (iterator_to_array($node->attributes) as $attribute) {
                $node->removeAttributeNode($attribute);
            }
            if ($node->tagName === 'img') {
                if ($src === null) {
                    $parent->removeChild($node);
                    continue;
                }
                $node->setAttribute('src', $src);
                $node->setAttribute('alt', $alt);
            } elseif ($href !== null) {
                $node->setAttribute('href', $mapLink === null ? $href : $mapLink($href));
            }
            $visit($node);
        }
    };
    $visit($body);
    $output = '';
    foreach ($body->childNodes as $node) {
        $output .= $document->saveHTML($node);
    }
    return $output;
}

function zonelyCrafterContentRoutes(array $rows, array $ids, array $sitemap, string $origin): array
{
    $routes = ['/store' => '/shop', '/forum' => '/consultations', '/helpcenter' => '/help'];
    $references = [];
    $direct = [];
    $category = array_column($rows['productcategories'], 'slug', 'sourceId');
    $forum = array_column($rows['consultationssections'], 'slug', 'sourceId');
    foreach (['specialpages', 'broadcasts', 'consultations', 'helptopics', 'helpcenter', 'products', 'productcategories', 'consultationssections'] as $table) {
        foreach ($rows[$table] ?? [] as $row) {
            $source = $row['sourceId'];
            $target = $ids[$table][$source] ?? null;
            if ($target === null) continue;
            $slug = $row['slug'] ?? $row['tag'] ?? '';
            switch ($table) {
                case 'specialpages':
                    if (strpos((string)$source, 'legal:') === 0) continue 2;
                    $destination = "/pages/{$target}/{$slug}";
                    $aliases = ["/page/{$slug}"];
                    break;
                case 'broadcasts':
                    $destination = "/broadcast/{$target}/{$slug}";
                    $aliases = ["/post/{$slug}", "/posts/{$slug}"];
                    break;
                case 'consultations':
                    $section = $forum[$row['categorySourceId']] ?? null;
                    if ($section === null) continue 2;
                    $destination = "/consultations/{$section}/{$target}/{$slug}";
                    $aliases = ["/forum/topic/{$source}", "/forum/topic/{$source}/{$slug}"];
                    break;
                case 'consultationssections':
                    $destination = "/consultations/categories/{$slug}";
                    $aliases = ["/forum/category/{$source}"];
                    break;
                case 'helptopics':
                    $destination = "/help/category/{$slug}";
                    $aliases = ["/helpcenter/category/{$source}"];
                    break;
                case 'helpcenter':
                    $destination = "/help/issue/{$target}/{$slug}";
                    $aliases = ["/helpcenter/item/{$source}"];
                    break;
                case 'productcategories':
                    $destination = "/shop/{$slug}";
                    $aliases = ["/store/category/{$slug}"];
                    break;
                case 'products':
                    $group = $category[$row['categorySourceId']] ?? null;
                    if ($group === null) continue 2;
                    $destination = "/shop/{$group}/{$target}/crafter-urun-{$source}";
                    $aliases = ["/product/{$source}"];
                    break;
            }
            foreach ($aliases as $alias) $direct[$alias][$destination] = true;
            foreach (array_unique([$row['sourceSlug'] ?? $slug, (string)$source]) as $key) {
                if ($key !== '') $references[$table][$key][$destination] = true;
            }
        }
    }
    foreach ($direct as $alias => $matches) {
        if (count($matches) === 1) $routes[$alias] = key($matches);
    }
    $prefixes = [
        'page' => 'specialpages', 'pages' => 'specialpages',
        'post' => 'broadcasts', 'posts' => 'broadcasts', 'blog' => 'broadcasts', 'news' => 'broadcasts',
        'product' => 'products', 'products' => 'products',
        'category' => 'productcategories', 'categories' => 'productcategories',
    ];
    foreach ($sitemap as $url) {
        if (!is_string($url)) continue;
        $path = zonelyLeaderOsSourcePath($url, $origin);
        if ($path === null || isset($routes[$path])) continue;
        $parts = explode('/', trim($path, '/'));
        $namespace = $parts[0] === 'store' ? ($parts[1] ?? '') : $parts[0];
        $type = $prefixes[$namespace] ?? null;
        $matches = $references[$type][end($parts)] ?? [];
        if ($type !== null && count($parts) > 1 && count($matches) === 1) $routes[$path] = key($matches);
    }
    return $routes;
}

function zonelyMigrationWholeCredit($value): int
{
    if (!is_int($value) && !is_string($value)) {
        throw new RuntimeException('Bakiye tam sayı veya ondalık metin olarak verilmelidir.');
    }
    $text = (string)$value;
    if (!preg_match('/^(?:0|[1-9][0-9]*)(?:\.0{1,2})?$/D', $text) || (float)$text > 4294967295) {
        throw new RuntimeException('Bakiye Zonely tam sayı kredi alanına kayıpsız sığmıyor.');
    }
    return (int)$text;
}

function zonelyMigrationMoney($value): string
{
    if ((!is_string($value) && !is_int($value)) || !preg_match('/^(?:0|[1-9][0-9]{0,14})(?:\.[0-9]{1,8})?$/D', (string)$value)) {
        throw new RuntimeException('Sipariş tutarı geçersiz.');
    }
    return (string)$value;
}

function zonelyMigrationOrderInteger(string $amount): ?int
{
    if (!preg_match('/^\d+(?:\.0+)?$/D', $amount) || (float)$amount > 2147483647) {
        return null;
    }
    return (int)$amount;
}

function zonelyMigrationSourceId($value): int
{
    if (!is_int($value) || $value <= 0) {
        throw new RuntimeException('Özel veri kaydında geçersiz kaynak kimliği.');
    }
    return $value;
}

function zonelyMigrationWrite(PDO $db, array $manifest, string $directory, string $assetRoot, array $authors, int $editor, ?array $history, array $licenseProducts, array $roleGroups, array $tebexProducts = [], array $azuriomProducts = [], array $externalProducts = [], array $externalCustomers = [], ?array &$report = null): array
{
    if (($manifest['mode'] ?? '') !== 'local-staging' || !filter_var($manifest['source'] ?? '', FILTER_VALIDATE_URL)) {
        throw new RuntimeException('Headless manifesti geçersiz.');
    }
    $tebex = ($manifest['provider'] ?? '') === 'tebex';
    $azuriom = ($manifest['provider'] ?? '') === 'azuriom';
    $provider = $manifest['provider'] ?? 'leaderos';
    $namelessStore = $provider === 'namelessmc' && isset($manifest['azuriomReview']['storeWallets']);
    $external = in_array($provider, ['paynow', 'minestorecms', 'craftingstore', 'crafter', 'minexon', 'blysis'], true);
    $minexon = $provider === 'minexon';
    $payNowCustomers = $provider === 'paynow' ? ($manifest['externalHistory']['customers'] ?? []) : [];
    $payNowSubscriptions = $provider === 'paynow' ? ($manifest['externalHistory']['subscriptions'] ?? []) : [];
    $craftingStorePayments = $provider === 'craftingstore' ? ($manifest['externalHistory']['paymentFeed'] ?? null) : null;
    $crafter = $provider === 'crafter';
    $crafterRetry = $crafter && ($manifest['crafterRetry'] ?? false) === true;
    if ($tebex && (!is_int($manifest['tebexStoreId'] ?? null) || $manifest['tebexStoreId'] < 1)) {
        throw new InvalidArgumentException('Tebex mağaza kimliği geçersiz.');
    }
    $identity = $provider === 'leaderos' ? $manifest['source'] : $provider . ':' . $manifest['source'];
    if ($tebex) $identity = 'tebex:' . $manifest['tebexStoreId'];
    if ($provider === 'paynow') $identity = 'paynow:' . $manifest['externalHistory']['storeId'];
    $source = hash('sha256', $identity);
    $historyId = static function ($value) use ($crafter) {
        if ($crafter) {
            if (is_string($value) && preg_match('/^[A-Za-z0-9_-]{1,80}$/D', $value)) return $value;
            throw new RuntimeException('Crafter geçmişindeki kaynak kimliği geçersiz.');
        }
        return zonelyMigrationSourceId($value);
    };
    if ($history !== null && (($history['version'] ?? null) !== 1 || ($history['source'] ?? null) !== $manifest['source'])) {
        throw new RuntimeException('Özel veri paketinin sürümü veya kaynak alanı uyuşmuyor.');
    }
    foreach (['accounts', 'supportCategories', 'supportTickets', 'supportMessages'] as $key) {
        if ($history !== null && (!isset($history[$key]) || !is_array($history[$key]) || array_values($history[$key]) !== $history[$key])) {
            throw new RuntimeException('Özel veri paketinde liste eksik: ' . $key);
        }
    }
    foreach (['orders', 'entitlements', 'roleMemberships', 'creditHistory'] as $key) {
        if (isset($history[$key]) && (!is_array($history[$key]) || array_values($history[$key]) !== $history[$key])) {
            throw new RuntimeException('Özel veri paketinde geçersiz liste: ' . $key);
        }
    }
    $creditHistoryTable = $crafter ? 'zonely_crafter_credit_history'
        : ($azuriom ? 'zonely_azuriom_credit_history'
            : (in_array($provider, ['custom', 'minexon', 'blysis'], true) ? 'zonely_migration_credit_history' : 'zonely_leaderos_credit_history'));
    $creditHistory = $azuriom ? ($manifest['azuriomReview']['creditHistory'] ?? []) : ($tebex ? [] : ($history['creditHistory'] ?? []));
    if (!is_array($creditHistory) || array_values($creditHistory) !== $creditHistory) {
        throw new RuntimeException('Kredi geçmişi listesi geçersiz.');
    }
    $rows = $manifest['rows'];
    $leaderosArchive = $provider === 'leaderos' ? array_filter([
        'review' => $manifest['review'] ?? null,
        'siteAnnouncements' => $manifest['siteAnnouncements'] ?? null,
        'forumThreadFlags' => $manifest['forum']['threadFlags'] ?? null,
        'turnstile' => $manifest['turnstile'] ?? null,
        'publicAuthors' => $manifest['publicAuthors'] ?? null,
        'publicRoles' => $manifest['publicRoles'] ?? null,
    ], static fn ($value) => $value !== null) : [];
    if ($provider === 'leaderos') $leaderosArchive['editorFallbacks'] = [];
    $forumFlags = [];
    $banner = null;
    if ($provider === 'leaderos') {
        foreach ($manifest['forum']['threadFlags'] ?? [] as $flags) {
            $forumFlags[$flags['sourceId']] = [
                'is_pinned' => (int) !empty($flags['isPinned']),
                'is_locked' => (int) !empty($flags['isLocked']),
            ];
        }
        foreach ($manifest['siteAnnouncements'] ?? [] as $announcement) {
            $title = $announcement['title'] ?? '';
            if (is_string($title) && trim(strip_tags($title)) !== '') {
                $banner = $title;
                break;
            }
        }
    }
    $importForumFlags = $provider === 'leaderos' && isset($manifest['forum']['threadFlags']) && !empty($rows['consultations']);
    ZonelySiteInstall::ensureImportColumns($db);
    zonelyMigrationPrepareStorage($db, $history !== null);
    if ($importForumFlags) ZonelySiteInstall::ensureLeaderOsForumColumns($db);
    if ($banner !== null) ZonelySiteInstall::ensureAnnouncementColumns($db);
    if ($leaderosArchive) {
        $db->exec('CREATE TABLE IF NOT EXISTS zonely_leaderos_public_archive (
            source CHAR(64) NOT NULL PRIMARY KEY, payload LONGTEXT NOT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');
    }
    if ($external) {
        $db->exec('CREATE TABLE IF NOT EXISTS zonely_migration_external_orders (
            source CHAR(64) NOT NULL, source_order_id VARCHAR(80) NOT NULL, userid INT NULL,
            payload LONGTEXT NOT NULL, PRIMARY KEY (source, source_order_id)
        ) ENGINE=InnoDB');
        $db->exec('CREATE TABLE IF NOT EXISTS zonely_migration_external_catalog (
            source CHAR(64) NOT NULL, source_product_id VARCHAR(80) NOT NULL, target_product_id INT NOT NULL,
            payload LONGTEXT NOT NULL, PRIMARY KEY (source, source_product_id)
        ) ENGINE=InnoDB');
    }
    if ($payNowCustomers) {
        $db->exec('CREATE TABLE IF NOT EXISTS zonely_migration_external_customers (
            id INT NOT NULL AUTO_INCREMENT PRIMARY KEY, userid INT NULL, payload LONGTEXT NOT NULL,
            KEY (userid)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');
    }
    if ($payNowSubscriptions) {
        $db->exec('CREATE TABLE IF NOT EXISTS zonely_migration_external_subscriptions (
            source CHAR(64) NOT NULL, source_subscription_id VARCHAR(80) NOT NULL, userid INT NULL,
            payload LONGTEXT NOT NULL, PRIMARY KEY (source, source_subscription_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');
    }
    if ($craftingStorePayments !== null) {
        $db->exec('CREATE TABLE IF NOT EXISTS zonely_craftingstore_payment_feed (
            source CHAR(64) NOT NULL PRIMARY KEY, payload LONGTEXT NOT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');
    }
    if ($crafter) {
        $db->exec('CREATE TABLE IF NOT EXISTS zonely_crafter_catalog_review (
            source CHAR(64) NOT NULL, source_product_id VARCHAR(80) NOT NULL,
            payload LONGTEXT NOT NULL, PRIMARY KEY (source, source_product_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');
        $db->exec('CREATE TABLE IF NOT EXISTS zonely_crafter_public_archive (
            source CHAR(64) NOT NULL PRIMARY KEY, payload LONGTEXT NOT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');
    }
    if ($azuriom) {
        $db->exec('CREATE TABLE IF NOT EXISTS zonely_azuriom_review (
            source CHAR(64) NOT NULL PRIMARY KEY, payload LONGTEXT NOT NULL
        ) ENGINE=InnoDB');
    }
    if ($namelessStore) {
        $db->exec('CREATE TABLE IF NOT EXISTS zonely_nameless_store_history (
            source CHAR(64) NOT NULL PRIMARY KEY, payload LONGTEXT NOT NULL
        ) ENGINE=InnoDB');
    }
    if ($creditHistory || ($crafter && !empty($history['accounts']))) {
        $accountColumn = $crafter ? 'VARCHAR(80)' : 'BIGINT UNSIGNED';
        $eventLength = $crafter ? 96 : 80;
        $db->exec("CREATE TABLE IF NOT EXISTS `{$creditHistoryTable}` (
                source CHAR(64) NOT NULL, event_key VARCHAR({$eventLength}) NOT NULL,
                kind VARCHAR(24) NOT NULL, source_account_id {$accountColumn} NOT NULL,
                userid INT NULL, related_userid INT NULL, occurred_at DATETIME NULL, payload LONGTEXT NOT NULL,
                PRIMARY KEY (source, event_key), KEY (userid, occurred_at)
            ) ENGINE=InnoDB");
    }
    if (!empty($rows['vote_sites'])) ZonelySiteInstall::ensureVoteSites($db);
    $files = [];
    $assets = [];
    $writtenAssets = [];
    foreach ($manifest['mediaFiles'] as $file) {
        if (!preg_match('~^media/([a-f0-9]{64})\.(png|jpg|webp|gif|ico)$~D', $file, $parts)
            || !is_file($directory . '/' . $file) || !hash_equals($parts[1], hash_file('sha256', $directory . '/' . $file))) {
            throw new RuntimeException('Deneme görseli eksik veya doğrulanamadı.');
        }
        $files[$file] = true;
        if (!$crafterRetry) $assets['buyuk-goc/' . basename($file)] = $file;
    }
    $userExists = $db->prepare('SELECT 1 FROM userslist WHERE id = ?');
    $requireUser = static function (int $id) use ($userExists): int {
        $userExists->execute([$id]);
        if (!$userExists->fetchColumn()) {
            throw new RuntimeException('Deneme yazarı hedef kullanıcı tablosunda bulunamadı.');
        }
        return $id;
    };
    $requireUser($editor);
    $author = static function (array $row) use (&$authors, $editor, $requireUser): int {
        $sourceId = $row['authorSourceId'] ?? null;
        if ($sourceId === null) {
            return $editor;
        }
        if (!isset($authors[$sourceId])) {
            throw new RuntimeException('Kaynak yazar için hedef eşlemesi eksik: ' . (int)$sourceId);
        }
        return $requireUser((int)$authors[$sourceId]);
    };
    $find = $db->prepare('SELECT target_id FROM zonely_migration_ids WHERE source = ? AND target_table = ? AND source_key = ?');
    $remember = $db->prepare('INSERT INTO zonely_migration_ids (source, target_table, source_key, target_id) VALUES (?, ?, ?, ?)');
    $recordedAuthors = [];
    $publicAuthor = static function (string $table, array $row) use (
        $provider, &$authors, &$leaderosArchive, &$recordedAuthors, $editor, $author, $find, $source, $userExists
    ): int {
        $key = $row['authorSourceId'] ?? null;
        if ($provider !== 'leaderos' || $key === null || isset($authors[$key])) return $author($row);
        if (!is_int($key) || $key < 1) throw new RuntimeException('Kaynak içerik yazarı geçersiz.');

        if (!array_key_exists($key, $recordedAuthors)) {
            $find->execute([$source, 'userslist', (string)$key]);
            $target = $find->fetchColumn();
            $find->closeCursor();
            $userExists->execute([$target === false ? 0 : $target]);
            $recordedAuthors[$key] = $userExists->fetchColumn() ? (int)$target : null;
            $userExists->closeCursor();
        }
        if ($recordedAuthors[$key] !== null) return $recordedAuthors[$key];

        $leaderosArchive['editorFallbacks'][] = [
            'table' => $table, 'sourceId' => $row['sourceId'], 'authorSourceId' => $key,
        ];
        return $editor;
    };
    $ids = [];
    $counts = [];
    $reference = static function (string $table, $key) use (&$ids): ?int {
        if ($key === null || $key === 0) {
            return null;
        }
        if (!isset($ids[$table][$key])) {
            throw new RuntimeException("Eksik aktarım ilişkisi: {$table}.");
        }
        return $ids[$table][$key];
    };
    $save = static function (string $table, $key, array $values, bool $keepExisting = false, array $bitColumns = []) use ($db, $source, $find, $remember, &$ids, &$counts): int {
        if (!is_int($key) && !is_string($key) || $key === '' || isset($ids[$table][$key])) {
            throw new RuntimeException("Geçersiz veya tekrarlı kaynak kimliği: {$table}.");
        }
        $find->execute([$source, $table, (string)$key]);
        $id = $find->fetchColumn();
        $fields = array_keys($values);
        $parameters = array_values($values);
        if ($id === false) {
            $columns = implode(', ', array_map(static fn ($field) => "`{$field}`", $fields));
            $placeholders = implode(', ', array_map(static fn ($field) => isset($bitColumns[$field]) ? 'CAST(? AS UNSIGNED)' : '?', $fields));
            $db->prepare("INSERT INTO `{$table}` ({$columns}) VALUES ({$placeholders})")->execute($parameters);
            $id = (int)$db->lastInsertId();
            $remember->execute([$source, $table, (string)$key, $id]);
        } elseif (!$keepExisting) {
            $assignments = implode(', ', array_map(static fn ($field) => "`{$field}` = ?", $fields));
            $db->prepare("UPDATE `{$table}` SET {$assignments} WHERE id = ?")->execute([...$parameters, $id]);
        }
        $check = $db->prepare("SELECT 1 FROM `{$table}` WHERE id = ?");
        $check->execute([$id]);
        if (!$check->fetchColumn()) throw new RuntimeException("Hedef kayıt doğrulanamadı: {$table}.");
        $ids[$table][$key] = (int)$id;
        $counts[$table] = ($counts[$table] ?? 0) + 1;
        return (int)$id;
    };
    $mediaId = static function (?string $id, ?string $extension, string $subdirectory) use ($files, &$assets): ?string {
        if ($id === null || $id === '') {
            return null;
        }
        $file = "media/{$id}.{$extension}";
        if (!isset($files[$file])) {
            throw new RuntimeException('Görsel referansı manifestte bulunamadı.');
        }
        $targetId = substr($id, 0, 32);
        $targetFile = "{$subdirectory}/{$targetId}.{$extension}";
        if (isset($assets[$targetFile]) && $assets[$targetFile] !== $file) {
            throw new RuntimeException('Zonely görsel kimliği çakışıyor.');
        }
        $assets[$targetFile] = $file;
        return $targetId;
    };
    $image = static function (array $row, string $subdirectory, bool $required = false) use ($mediaId): array {
        return [
            'image_id' => $mediaId($row['image_id'] ?? null, $row['image_type'] ?? null, $subdirectory) ?? ($required ? '' : null),
            'image_type' => $row['image_type'] ?? 'jpg',
        ];
    };
    $body = static fn (array $row, string $field): string => zonelyMigrationHtml($row[$field] ?? '', $row['inlineMedia'] ?? [], $files);
    $tree = static function (array $items, string $key, string $parent, callable $write): void {
        $pending = $items;
        $ready = [];
        while ($pending) {
            $started = count($pending);
            foreach ($pending as $index => $row) {
                $parentKey = $row[$parent] ?? null;
                if ($parentKey !== null && $parentKey !== 0 && !isset($ready[$parentKey])) {
                    continue;
                }
                $write($row);
                $ready[$row[$key]] = true;
                unset($pending[$index]);
            }
            if (count($pending) === $started) {
                throw new RuntimeException('Alt bölümün üst bölümü eksik veya döngü var.');
            }
        }
    };

    $lock = $db->query("SELECT GET_LOCK(CONCAT(DATABASE(), ':headless'), 5)")->fetchColumn();
    if ((int)$lock !== 1) {
        throw new RuntimeException('Hedef veritabanında başka bir aktarım çalışıyor.');
    }
    $db->beginTransaction();
    try {
        if ($crafterRetry) {
            $originalCrafterRows = $rows;
            $pending = $db->prepare('SELECT source_product_id FROM zonely_crafter_catalog_review WHERE source = ? FOR UPDATE');
            $pending->execute([$source]);
            $pendingIds = array_fill_keys($pending->fetchAll(PDO::FETCH_COLUMN), true);
            $saved = $db->prepare("SELECT target_table, source_key, target_id FROM zonely_migration_ids WHERE source = ?");
            $saved->execute([$source]);
            $routeIds = [];
            foreach ($saved as $mapping) $routeIds[$mapping['target_table']][$mapping['source_key']] = (int)$mapping['target_id'];
            $ids['productcategories'] = $routeIds['productcategories'] ?? [];
            $eligible = array_diff_key(array_intersect_key($pendingIds, $externalProducts), $routeIds['products'] ?? []);
            $rows = array_fill_keys(array_keys($rows), []);
            $rows['products'] = array_values(array_filter($originalCrafterRows['products'],
                static fn (array $row): bool => isset($eligible[$row['sourceId']])));
        }
        if ($banner !== null) {
            $db->prepare("UPDATE settings SET announcement = '1', announcement_message = ?
                WHERE id = 1 AND COALESCE(announcement, '0') <> '1' AND COALESCE(TRIM(announcement_message), '') = ''")
                ->execute([$banner]);
        }
        if ($azuriom) {
            $db->prepare('INSERT INTO zonely_azuriom_review VALUES (?, ?) ON DUPLICATE KEY UPDATE payload = VALUES(payload)')
                ->execute([$source, json_encode(array_diff_key($manifest['azuriomReview'], ['creditHistory' => true]),
                    JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE)]);
        }
        if ($history !== null) {
            $collision = $db->prepare('SELECT id FROM userslist WHERE nick = ? OR subname = ? OR email = ? LIMIT 1');
            foreach ($history['accounts'] as $account) {
                $key = $historyId($account['id'] ?? null);
                $username = $account['username'] ?? null;
                $email = $account['email'] ?? null;
                if (!is_string($username) || trim($username) !== $username
                    || $username === '' || mb_strlen($username) > 255 || !is_string($email)
                    || strlen($email) > 255 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    throw new RuntimeException('Özel pakette geçersiz hesap kaydı var.');
                }
                if (isset($authors[$key])) {
                    throw new RuntimeException('Aynı kaynak hesap için hem yeni kayıt hem mevcut kullanıcı eşlemesi var.');
                }
                if ($crafter) {
                    $sourceCredit = $account['credit'] ?? null;
                    $credit = $sourceCredit !== null && preg_match('/^(?:0|[1-9][0-9]*)(?:\.0+)?$/D', (string)$sourceCredit)
                        && (float)$sourceCredit <= 4294967295 ? (int)$sourceCredit : 0;
                    $creditHistory[] = [
                        'key' => 'balance:' . $key, 'kind' => 'balance-snapshot', 'accountId' => $key,
                        'amount' => $sourceCredit, 'occurredAt' => null,
                    ];
                } else {
                    $credit = zonelyMigrationWholeCredit($account['credit'] ?? '');
                }
                $find->execute([$source, 'userslist', (string)$key]);
                $existing = $find->fetchColumn();
                if ($existing === false) {
                    $collision->execute([$username, $username, $email]);
                    if ($collision->fetchColumn() !== false) {
                        throw new RuntimeException('Kullanıcı adı veya e-posta hedefte zaten var. Mevcut hesap eşlemesi gerekli.');
                    }
                    $importedHash = in_array($provider, ['custom', 'minexon'], true) ? ($account['passwordHash'] ?? '') : '';
                    $password = is_string($importedHash) && preg_match('/^\$(?:2[aby]\$(?:0[4-9]|1[0-2])\$[A-Za-z0-9.\/]{53}|SHA\$[A-Za-z0-9]{1,64}\$[a-f0-9]{64})$/D', $importedHash)
                        ? $importedHash : password_hash(bin2hex(random_bytes(32)), PASSWORD_BCRYPT);
                } else {
                    $requireUser((int)$existing);
                    $password = '';
                }
                $authors[$key] = $save('userslist', $key, [
                    'nick' => $username, 'subname' => $username, 'email' => $email, 'credit' => $credit,
                    'password' => $password, 'created_at' => zonelyMigrationTimestamp($account['createdAt'] ?? null) ?? '1000-01-01 00:00:00',
                ], true);
            }
            if (!empty($history['roleMemberships'])) {
                $groupExists = $db->prepare('SELECT name FROM zonely_perms_groups WHERE name = ? FOR UPDATE');
                $playerForUser = $db->prepare('SELECT uuid FROM zonely_perms_players WHERE userid = ? LIMIT 2 FOR UPDATE');
                $sameGrant = $db->prepare("SELECT id FROM zonely_perms_user_permissions WHERE uuid = ? AND permission = ? AND server = 'global' AND world = 'global' FOR UPDATE");
                foreach ($history['roleMemberships'] as $membership) {
                    $key = zonelyMigrationSourceId($membership['id'] ?? null);
                    $sourceRole = zonelyMigrationSourceId($membership['roleId'] ?? null);
                    $userId = $author(['authorSourceId' => zonelyMigrationSourceId($membership['accountId'] ?? null)]);
                    $group = $roleGroups[$sourceRole] ?? '';
                    if (!is_string($group) || !preg_match('/^[A-Za-z0-9_-]{1,36}$/D', $group)) {
                        throw new RuntimeException('Kaynak rol için açık Zonely rol eşlemesi gerekli.');
                    }
                    $groupExists->execute([$group]);
                    $groups = $groupExists->fetchAll(PDO::FETCH_COLUMN);
                    if (count($groups) !== 1) throw new RuntimeException('Tekil bir Zonely rolü bulunamadı.');
                    $group = $groups[0];
                    $playerForUser->execute([$userId]);
                    $players = $playerForUser->fetchAll(PDO::FETCH_COLUMN);
                    if (count($players) !== 1) throw new RuntimeException('Rol aktarımı için tekil bir Zonely oyuncu bağı gerekli.');
                    $uuid = $players[0];
                    $permission = 'group.' . $group;
                    $expiry = zonelyMigrationTimestamp($membership['expiresAt'] ?? null);
                    $expiryUnix = $expiry === null ? 0 : strtotime($expiry . ' UTC');
                    if ($expiry !== null && ($expiryUnix === false || $expiryUnix < 1)) {
                        throw new RuntimeException('Rolün bitiş tarihi geçersiz.');
                    }
                    $find->execute([$source, 'zonely_perms_user_permissions', (string)$key]);
                    $existing = $find->fetchColumn();
                    $sameGrant->execute([$uuid, $permission]);
                    $grants = array_map('intval', $sameGrant->fetchAll(PDO::FETCH_COLUMN));
                    if ($existing === false ? $grants !== [] : $grants !== [(int)$existing]) {
                        throw new RuntimeException('Mevcut Zonely rol kaydı otomatik olarak üzerine yazılamaz.');
                    }
                    $save('zonely_perms_user_permissions', $key, [
                        'uuid' => $uuid, 'permission' => $permission, 'value' => 1,
                        'server' => 'global', 'world' => 'global', 'expiry' => $expiryUnix, 'contexts' => '{}',
                    ]);
                }
            }
            foreach ($history['supportCategories'] as $row) {
                $save('supportcategories', $row['id'], ['name' => $row['name'], 'userid' => $editor]);
            }
            foreach ($history['supportTickets'] as $row) {
                if (!isset($authors[$row['accountId']]) || !in_array($row['state'], ['open', 'closed'], true)) {
                    throw new RuntimeException('Destek talebinde yazar veya durum eşlemesi eksik.');
                }
                $save('supports', $row['id'], [
                    'userid' => $author(['authorSourceId' => $row['accountId']]),
                    'categoryID' => $reference('supportcategories', $row['categoryId']),
                    'title' => $row['title'], 'message' => $body($row, 'message'),
                    'statusID' => $row['state'] === 'closed' ? '4' : '1',
                    'created_at' => zonelyMigrationTimestamp($row['createdAt']),
                    'updated_at' => zonelyMigrationTimestamp($row['updatedAt'] ?? $row['createdAt']),
                ]);
            }
            foreach ($history['supportMessages'] as $row) {
                if (!isset($authors[$row['accountId']]) || !in_array($row['side'], ['customer', 'staff'], true)) {
                    throw new RuntimeException('Destek yanıtında yazar veya taraf eşlemesi eksik.');
                }
                $save('supportmsgs', $row['id'], [
                    'userid' => $author(['authorSourceId' => $row['accountId']]),
                    'support_id' => $reference('supports', $row['ticketId']),
                    'message' => $body($row, 'message'),
                    'location' => $row['side'] === 'staff' ? '1' : '2',
                    'created_at' => zonelyMigrationTimestamp($row['createdAt']),
                ]);
            }
        }
        $settings = $rows['settings'];
        if (!$crafterRetry) {
            $db->prepare('UPDATE settings SET team = ?, slogan = ?, `desc` = ?, logo = ?, logoType = ?, favicon = ?, faviconType = ? WHERE id = 1')->execute([
            mb_substr($settings['team'], 0, 255), mb_substr($settings['slogan'], 0, 32), mb_substr($settings['desc'], 0, 155),
            $mediaId($settings['logo'], $settings['logoType'], 'logo'), $settings['logoType'],
            $mediaId($settings['favicon'], $settings['faviconType'], 'favicon'), $settings['faviconType'],
            ]);
        }
        if ($provider === 'leaderos' || ($crafter && !$crafterRetry)) {
            if (is_string($settings['tags'] ?? null) && trim($settings['tags']) !== '') {
                $placeholder = $crafter ? '[{&quot;value&quot;:&quot;zonely e-ticaret&quot;},{&quot;value&quot;:&quot;zonely yazılım&quot;}]' : '';
                $db->prepare("UPDATE settings SET tags = ? WHERE id = 1 AND COALESCE(TRIM(tags), '') IN ('', '0', ?)")
                    ->execute([mb_substr(trim(strip_tags($settings['tags'])), 0, 4096), $placeholder]);
            }
            foreach (['facebook', 'twitter', 'instagram', 'youtube', 'discord', 'whatsapp'] as $field) {
                foreach ($settings['socialLinks'][$field] ?? [] as $url) {
                    if (!is_string($url) || strlen($url) > 255 || !preg_match('~^https://[^\x00-\x20\x7f"<>`\\\\]+$~iD', $url)
                        || strpos($url, "'") !== false || !filter_var($url, FILTER_VALIDATE_URL)) continue;
                    $parts = parse_url($url);
                    if (!isset($parts['host']) || isset($parts['user']) || isset($parts['pass'])) continue;
                    $db->prepare("UPDATE settings SET `{$field}` = ? WHERE id = 1 AND COALESCE(TRIM(`{$field}`), '') IN ('', '0')")
                        ->execute([$url]);
                    break;
                }
            }
        }
        foreach (['productcategories', 'consultationssections'] as $table) {
            $tree($rows[$table], 'sourceId', 'parentSourceId', static function ($row) use ($table, $save, $reference, $image, $editor, $crafter, $body) {
                $save($table, $row['sourceId'], [
                    'name' => $row['name'], 'slug' => $row['slug'],
                    'content' => $crafter && $table === 'consultationssections' ? $body($row, 'content') : ($row['content'] ?? ''),
                    'parentID' => $reference($table, $row['parentSourceId']) ?? 0, 'userid' => $editor,
                ] + ($table === 'productcategories'
                    ? $image($row, 'store/categories', true)
                    : $image($row, 'consultations/sections')));
            });
        }
        $rules = $azuriom || $namelessStore ? array_column($manifest['azuriomReview']['packageRules'], null, 'id') : [];
        $pendingNamelessProducts = [];
        if ($external) {
            $externalRules = array_column($manifest['externalHistory']['productRules'], null, 'sourceId');
            $catalogArchive = $db->prepare('INSERT INTO zonely_migration_external_catalog VALUES (?, ?, ?, ?)
                ON DUPLICATE KEY UPDATE target_product_id = VALUES(target_product_id), payload = VALUES(payload)');
            if ($provider === 'blysis') {
                foreach ($externalRules as $key => $record) {
                    $catalogArchive->execute([$source, zonelyMigrationSourceId($key), 0,
                        json_encode($record, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE)]);
                }
            }
        }
        $pendingCrafterProducts = 0;
        if ($crafter) {
            $reviewProduct = $db->prepare('INSERT INTO zonely_crafter_catalog_review VALUES (?, ?, ?)
                ON DUPLICATE KEY UPDATE payload = VALUES(payload)');
            $removeReviewProduct = $db->prepare('DELETE FROM zonely_crafter_catalog_review WHERE source = ? AND source_product_id = ?');
        }
        foreach ($rows['products'] as $row) {
            if ($namelessStore) {
                $rule = $rules[$row['sourceId']] ?? [];
                $requiresReview = !empty($rule['restricted']) || !empty($rule['commands']) || ($rule['paymentType'] ?? null) !== 1;
                if (!isset($externalProducts[$row['sourceId']]) && !$requiresReview && is_int($rule['targetCredits'] ?? null)) {
                    $externalProducts[$row['sourceId']] = ['credits' => $rule['targetCredits'], 'servers' => []];
                }
                if (!isset($externalProducts[$row['sourceId']]) || ($requiresReview
                    && ($externalProducts[$row['sourceId']]['confirmedUnsupportedRules'] ?? false) !== true)) {
                    $pendingNamelessProducts[] = $row;
                    continue;
                }
            }
            if ($crafter && !isset($externalProducts[$row['sourceId']])) {
                $reviewProduct->execute([$source, $row['sourceId'], json_encode([
                    'product' => $row, 'rules' => $externalRules[$row['sourceId']] ?? [],
                ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE)]);
                $pendingCrafterProducts++;
                continue;
            }
            $productImage = $image($row, 'store/products');
            $product = [
                'categoryID' => $reference('productcategories', $row['categorySourceId']), 'name' => $row['name'],
                'developerID' => $editor,
                'slug' => $provider . '-urun-' . $row['sourceId'],
                'details' => $body($row, 'details'), 'price' => $row['price'],
                'discountedPrice' => $row['discountedPrice'] ?? 0, 'duration' => $row['duration'], 'stock' => $row['stock'],
                'stock_type' => $row['stock'] < 0 ? 'unlimited' : 'limited',
                'grant_role_ids' => '[]',
            ] + $productImage;
            if ($azuriom && !isset($azuriomProducts[$row['sourceId']])) {
                $rule = $rules[$row['sourceId']] ?? [];
                $rawCommands = $rule['commands'] ?? null;
                if (($rule['sourceUsesSiteMoney'] ?? false) !== true || (float)(int)$row['price'] !== (float)$row['price']
                    || ($rawCommands !== null && $rawCommands !== '' && $rawCommands !== '[]' && $rawCommands !== [])
                    || !empty($rule['roleId']) || !in_array($rule['requiredRoles'] ?? null, [null, '', '[]', []], true)) {
                    throw new InvalidArgumentException('Azuriom ürünü için kredi, komut veya rol eşlemesi gerekli: ' . $row['sourceId']);
                }
            } elseif ($tebex || $azuriom || $external || $namelessStore) {
                $configuration = ($external || $namelessStore ? $externalProducts : ($azuriom ? $azuriomProducts : $tebexProducts))[$row['sourceId']] ?? [];
                if ($azuriom && (!empty($rules[$row['sourceId']]['roleId'])
                    || !in_array($rules[$row['sourceId']]['requiredRoles'] ?? null, [null, '', '[]', []], true))
                    && ($configuration['confirmedUnsupportedRules'] ?? false) !== true) {
                    throw new InvalidArgumentException('Azuriom ürününün rol koşulları açıkça onaylanmalı: ' . $row['sourceId']);
                }
                $price = $configuration['credits'] ?? null;
                if (!is_int($price) || $price < 1 || $price > 4294967295 || !is_array($configuration['servers'] ?? null)) {
                    throw new InvalidArgumentException('Ürün için Zonely kredi fiyatı ve teslimat eşlemesi gerekli: ' . $row['sourceId']);
                }
                $servers = [];
                $serverOwner = $crafter ? ($configuration['serverOwner'] ?? null) : null;
                $targets = $db->prepare($serverOwner === null
                    ? 'SELECT 1 FROM plugin_servers WHERE id = ?'
                    : 'SELECT 1 FROM plugin_servers WHERE id = ? AND userid = ? FOR UPDATE');
                foreach ($configuration['servers'] as $serverId => $commands) {
                    if (!is_int($serverId) || $serverId < 1 || !is_array($commands) || !$commands) {
                        throw new InvalidArgumentException('Ürün komut sunucusu eşlemesi geçersiz.');
                    }
                    $targets->execute($serverOwner === null ? [$serverId] : [$serverId, $serverOwner]);
                    if (!$targets->fetchColumn()) throw new InvalidArgumentException('Ürün komutu için hedef Zonely sunucusu bulunamadı.');
                    $delivery = [];
                    foreach ($commands as $command) {
                        if (!is_string($command) || trim($command) === '' || strlen($command) > 500
                            || preg_match('/[\x00-\x1f\x7f]/', $command)) {
                            throw new InvalidArgumentException('Ürün teslimat komutu geçersiz.');
                        }
                        $command = str_replace('{username}', '%player%', trim($command));
                        if (preg_match('/\{[^}]+\}/', $command)) {
                            throw new InvalidArgumentException('Ürün teslimat komutunda eşlenmemiş değişken var.');
                        }
                        $delivery[] = ['cmd' => $command];
                    }
                    $servers[] = ['server_id' => $serverId, 'order' => count($servers), 'commands' => $delivery];
                }
                $product['price'] = $price;
                $product['productType'] = 'minecraft';
                $product['plugin_data'] = json_encode([[
                    'order' => 0, 'name' => $product['name'], 'price' => $price, 'details' => $product['details'],
                    'stock_type' => $crafter ? $product['stock_type'] : 'unlimited', 'stock' => $crafter ? $product['stock'] : -1,
                    'sale_duration' => 0, 'discount_type' => 'none',
                    'image' => $product['image_id'] === null ? null : '/Files/Assets/img/store/products/' . $product['image_id'] . '.' . $product['image_type'],
                    'servers' => $servers,
                ]], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
            }
            $productId = $save('products', $row['sourceId'], $product);
            if ($crafter) {
                foreach ($row['gallery'] ?? [] as $galleryImage) {
                    $type = $galleryImage['image_type'];
                    $filename = $mediaId($galleryImage['image_id'], $type, 'slider') . '.' . $type;
                    $save('image', $row['sourceId'] . ':' . $galleryImage['image_id'], [
                        'productid' => $productId, 'imageName' => $filename, 'image_type' => $type,
                    ], true);
                }
                $removeReviewProduct->execute([$source, $row['sourceId']]);
            }
            if ($external) {
                $catalogArchive->execute([$source, $row['sourceId'], $productId,
                    json_encode($externalRules[$row['sourceId']] ?? [], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE)]);
            }
        }
        if ($namelessStore) {
            $review = $manifest['azuriomReview'];
            $review['pendingProducts'] = $pendingNamelessProducts;
            foreach ($review['storeWallets'] as &$wallet) {
                $wallet['userid'] = $authors[$wallet['accountId'] ?? 0] ?? null;
            }
            unset($wallet);
            foreach (['archivedPayments', 'storeCreditTransactions', 'storeOrders'] as $collection) {
                $review[$collection] ??= [];
                foreach ($review[$collection] as &$record) {
                    $record['userid'] = $authors[$record['accountId'] ?? 0] ?? null;
                }
                unset($record);
            }
            $payload = json_encode($review, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
            $db->prepare('INSERT INTO zonely_nameless_store_history VALUES (?, ?) ON DUPLICATE KEY UPDATE payload = VALUES(payload)')
                ->execute([$source, $payload]);
            $stored = $db->prepare('SELECT payload FROM zonely_nameless_store_history WHERE source = ?');
            $stored->execute([$source]);
            if ($stored->fetchColumn() !== $payload) throw new RuntimeException('Nameless Store geçmişi doğrulanamadı.');
            $counts['zonely_nameless_store_history'] = count($review['archivedPayments']) + count($review['storeCreditTransactions']) + count($review['storeOrders']);
        }
        if ($external && !$crafterRetry) {
            if ($craftingStorePayments !== null) {
                $payload = json_encode($craftingStorePayments, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
                $db->prepare('INSERT INTO zonely_craftingstore_payment_feed VALUES (?, ?) ON DUPLICATE KEY UPDATE payload = VALUES(payload)')
                    ->execute([$source, $payload]);
                $read = $db->prepare('SELECT payload FROM zonely_craftingstore_payment_feed WHERE source = ?');
                $read->execute([$source]);
                if ($read->fetchColumn() !== $payload) throw new RuntimeException('CraftingStore ödeme akışı doğrulanamadı.');
                $counts['zonely_craftingstore_payment_feed'] = count($craftingStorePayments);
            }
            $previousCustomer = $payNowCustomers
                ? $db->prepare('SELECT userid FROM zonely_migration_external_customers WHERE id = ?') : null;
            foreach ($payNowCustomers as $customer) {
                $customerId = $customer['id'];
                $targetUser = isset($externalCustomers[$customerId]) ? $requireUser((int)$externalCustomers[$customerId]) : null;
                if ($targetUser === null) {
                    $find->execute([$source, 'zonely_migration_external_customers', $customerId]);
                    $previousId = $find->fetchColumn();
                    if ($previousId !== false) {
                        $previousCustomer->execute([$previousId]);
                        $previousUser = $previousCustomer->fetchColumn();
                        if ($previousUser) $targetUser = $requireUser((int)$previousUser);
                    }
                }
                $save('zonely_migration_external_customers', $customerId, [
                    'userid' => $targetUser, 'payload' => json_encode($customer, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE),
                ]);
                if ($targetUser !== null) $externalCustomers[$customerId] = $targetUser;
            }
            $orderArchive = $db->prepare('INSERT INTO zonely_migration_external_orders VALUES (?, ?, ?, ?)
                ON DUPLICATE KEY UPDATE userid = COALESCE(VALUES(userid), userid), payload = VALUES(payload)');
            foreach ($manifest['externalHistory']['orders'] as $order) {
                $customer = $order['customerId'] ?? '';
                $mappedUser = $externalCustomers[$customer] ?? (($minexon || $crafter) ? ($authors[$customer] ?? null) : null);
                $userId = $mappedUser === null ? null : $requireUser((int)$mappedUser);
                foreach ($order['items'] as &$item) {
                    $item['zonelyProductId'] = isset($item['productId']) ? ($ids['products'][$item['productId']] ?? null) : null;
                }
                unset($item);
                $orderArchive->execute([$source, $order['id'], $userId, json_encode($order, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE)]);
                $counts['zonely_migration_external_orders'] = ($counts['zonely_migration_external_orders'] ?? 0) + 1;
            }
            if ($payNowSubscriptions) {
                $archiveSubscription = $db->prepare('INSERT INTO zonely_migration_external_subscriptions VALUES (?, ?, ?, ?)
                    ON DUPLICATE KEY UPDATE userid = COALESCE(VALUES(userid), userid), payload = VALUES(payload)');
                $readSubscription = $db->prepare('SELECT payload FROM zonely_migration_external_subscriptions WHERE source = ? AND source_subscription_id = ?');
                foreach ($payNowSubscriptions as $subscription) {
                    $customer = $subscription['customerId'];
                    $user = isset($externalCustomers[$customer]) ? $requireUser((int)$externalCustomers[$customer]) : null;
                    foreach ($subscription['items'] as &$item) {
                        $item['zonelyProductId'] = $ids['products'][$item['productId']] ?? null;
                    }
                    unset($item);
                    $payload = json_encode($subscription, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
                    $archiveSubscription->execute([$source, $subscription['id'], $user, $payload]);
                    $readSubscription->execute([$source, $subscription['id']]);
                    if ($readSubscription->fetchColumn() !== $payload) throw new RuntimeException('PayNow abonelik kaydı doğrulanamadı.');
                }
                $counts['zonely_migration_external_subscriptions'] = count($payNowSubscriptions);
            }
        }
        if (!empty($history['orders'])) {
            $defaultCurrency = $db->query('SELECT code FROM currencies WHERE is_default = 1 AND is_active = 1 ORDER BY id LIMIT 1')->fetchColumn();
            $replaceItems = $db->prepare('DELETE FROM orderproducts WHERE orderID = ?');
            $insertItem = $db->prepare('INSERT INTO orderproducts (orderID, productid, quantity) VALUES (?, ?, ?)');
            foreach ($history['orders'] as $order) {
                $key = $historyId($order['id'] ?? null);
                $accountId = $historyId($order['accountId'] ?? null);
                $userId = $author(['authorSourceId' => $accountId]);
                $state = $order['state'] ?? '';
                $currency = $order['currency'] ?? '';
                $created = zonelyMigrationTimestamp($order['createdAt'] ?? null);
                if (!in_array($state, ['completed', 'pending', 'failed', 'cancelled', 'refunded'], true)
                    || !is_string($currency) || !preg_match('/^[A-Z]{3}$/D', $currency) || $created === null
                    || !isset($order['items']) || !is_array($order['items']) || !$order['items']) {
                    throw new RuntimeException('Sipariş durumu, para birimi, tarihi veya kalemleri geçersiz.');
                }
                $amounts = [];
                foreach (['total', 'discount', 'subtotal'] as $field) {
                    $amounts[$field] = $crafter && $field !== 'total' && !isset($order[$field])
                        ? null : zonelyMigrationMoney($order[$field] ?? null);
                }
                $items = [];
                $quantities = [];
                $skippedProduct = false;
                foreach ($order['items'] as $line) {
                    $sourceProduct = $historyId($line['productId'] ?? null);
                    $quantity = zonelyMigrationSourceId($line['quantity'] ?? null);
                    $items[] = ['productId' => $sourceProduct, 'quantity' => $quantity, 'unitPrice' => zonelyMigrationMoney($line['unitPrice'] ?? null)];
                    if (is_string($line['name'] ?? null) && trim($line['name']) !== '') {
                        $items[count($items) - 1]['name'] = mb_substr(trim($line['name']), 0, 255);
                    }
                    $targetProduct = $ids['products'][$sourceProduct] ?? null;
                    if ($targetProduct === null) {
                        $skippedProduct = true;
                        continue;
                    }
                    $quantities[$targetProduct] = ($quantities[$targetProduct] ?? 0) + $quantity;
                    if ($quantities[$targetProduct] > 2147483647) {
                        throw new RuntimeException('Sipariş ürün adedi hedefe sığmıyor.');
                    }
                }
                $coupon = $order['coupon'] ?? null;
                if ($coupon !== null && (!is_string($coupon) || mb_strlen($coupon) > 255)) {
                    throw new RuntimeException('Sipariş kuponu geçersiz.');
                }
                $nativeAmounts = array_map(static fn ($amount) => $amount === null ? null : zonelyMigrationOrderInteger($amount), $amounts);
                $disposition = 'imported';
                if ($state !== 'completed') {
                    $disposition = 'historical-status';
                } elseif ($currency !== $defaultCurrency) {
                    $disposition = 'currency-mismatch';
                } elseif ($skippedProduct) {
                    $disposition = 'unmapped-product';
                } elseif (in_array(null, $nativeAmounts, true)) {
                    $disposition = 'amount-not-representable';
                }
                $native = $disposition === 'imported';
                $find->execute([$source, 'orders', (string)$key]);
                $previousOrderId = $find->fetchColumn();
                if (!$native && $previousOrderId !== false) {
                    throw new RuntimeException('Daha önce işlenmiş sipariş artık yerel sipariş modeline uymuyor.');
                }
                $orderId = null;
                if ($native) {
                    $orderId = $save('orders', $key, [
                        'userid' => $userId, 'coupon' => $coupon, 'created_at' => $created,
                    ] + $nativeAmounts);
                    $replaceItems->execute([$orderId]);
                    foreach ($quantities as $productId => $quantity) {
                        $insertItem->execute([$orderId, $productId, $quantity]);
                    }
                }
                $save('zonely_migration_order_history', $key, [
                    'userid' => $userId, 'order_id' => $orderId, 'state' => $state, 'currency' => $currency, 'disposition' => $disposition,
                    'payload' => json_encode($amounts + ['coupon' => $coupon, 'items' => $items], JSON_THROW_ON_ERROR),
                    'created_at' => $created,
                ]);
            }
        }
        if ($creditHistory) {
            $archive = $db->prepare("INSERT INTO `{$creditHistoryTable}`
                (source, event_key, kind, source_account_id, userid, related_userid, occurred_at, payload)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE kind=VALUES(kind),
                userid=VALUES(userid), related_userid=VALUES(related_userid), occurred_at=VALUES(occurred_at), payload=VALUES(payload)");
            $check = $db->prepare("SELECT 1 FROM `{$creditHistoryTable}` WHERE source = ? AND event_key = ?");
            $seen = [];
            $validKey = $crafter ? '/^(?:top-up|balance):[A-Za-z0-9_-]{1,80}$/D' : '/^[a-z-]+:[1-9][0-9]*$/D';
            foreach ($creditHistory as $event) {
                $key = $event['key'] ?? ($crafter ? 'top-up:' . $historyId($event['id'] ?? null) : '');
                $kind = $event['kind'] ?? ($crafter ? 'credit-top-up' : '');
                $balanceSnapshot = ($crafter || $minexon || $provider === 'blysis') && $kind === 'balance-snapshot';
                if (!is_array($event) || !is_string($key) || strlen($key) > ($crafter ? 96 : 80) || !preg_match($validKey, $key) || isset($seen[$key])
                    || (!$balanceSnapshot && !in_array($kind, ['payment', 'credit-spend', 'credit-top-up', 'transfer-out', 'transfer-in', 'manual-adjustment'], true))) {
                    throw new RuntimeException('Kredi hareketi geçersiz veya tekrarlı.');
                }
                if (!$azuriom) {
                    $event = array_intersect_key($event + ['key' => $key, 'kind' => $kind], array_flip(['key', 'kind', 'accountId', 'otherAccountId',
                        'orderSourceId', 'state', 'amount', 'currency', 'transactionId', 'gateway', 'occurredAt',
                        'previousBalance', 'newBalance', 'items']));
                    foreach (['amount', 'previousBalance', 'newBalance'] as $field) {
                        if (isset($event[$field]) && (!is_int($event[$field]) && !is_string($event[$field])
                            || !preg_match('/^-?[0-9]{1,15}(?:\.[0-9]{1,8})?$/D', (string)$event[$field]))) {
                            throw new RuntimeException('Kredi geçmişi tutarı geçersiz: ' . $field);
                        }
                    }
                    if ((!$balanceSnapshot && (!is_string($event['occurredAt'] ?? null) || !preg_match('/^\d{4}-\d{2}-\d{2}T.*(?:Z|[+-]\d{2}:\d{2})$/D', $event['occurredAt'])))
                        || (isset($event['currency']) && (!is_string($event['currency']) || !preg_match('/^[A-Z]{3}$/D', $event['currency'])))
                        || (isset($event['items']) && (!is_array($event['items']) || array_values($event['items']) !== $event['items']))) {
                        throw new RuntimeException('Kredi geçmişi tarihi, para birimi veya kalemi geçersiz.');
                    }
                    foreach (['state', 'transactionId', 'gateway'] as $field) {
                        if (isset($event[$field]) && (!is_string($event[$field]) || strlen($event[$field]) > 255)) {
                            throw new RuntimeException('Kredi geçmişi işlem alanı geçersiz: ' . $field);
                        }
                    }
                }
                $seen[$key] = true;
                $account = $historyId($event['accountId'] ?? null);
                $target = isset($authors[$account]) ? $requireUser((int)$authors[$account]) : null;
                $other = isset($event['otherAccountId']) ? zonelyMigrationSourceId($event['otherAccountId']) : null;
                $related = $other !== null && isset($authors[$other]) ? $requireUser((int)$authors[$other]) : null;
                $sourceOrder = $azuriom ? ($event['id'] ?? 0) : (isset($event['orderSourceId']) ? zonelyMigrationSourceId($event['orderSourceId']) : 0);
                $event['orderId'] = $ids['orders'][$sourceOrder] ?? null;
                foreach ($event['items'] ?? [] as $index => $item) {
                    if (!$azuriom) {
                        if (!is_array($item) || !in_array($item['kind'] ?? null, ['package', 'offer', 'other'], true)) {
                            throw new RuntimeException('Kredi geçmişi ürün kalemi geçersiz.');
                        }
                        if (isset($item['sourceId'])) zonelyMigrationSourceId($item['sourceId']);
                        if (isset($item['quantity'])) zonelyMigrationSourceId($item['quantity']);
                        if (isset($item['price'])) zonelyMigrationMoney($item['price']);
                        if (isset($item['name']) && (!is_string($item['name']) || strlen($item['name']) > 255)) {
                            throw new RuntimeException('Kredi geçmişi ürün adı geçersiz.');
                        }
                        $event['items'][$index] = array_intersect_key($item, array_flip(['kind', 'sourceId', 'name', 'quantity', 'price']));
                    }
                    $event['items'][$index]['zonelyProductId'] = ($item['kind'] ?? '') === 'package'
                        ? ($ids['products'][$item['sourceId'] ?? 0] ?? null) : null;
                }
                $archive->execute([$source, $key, $kind, $account, $target, $related,
                    zonelyMigrationTimestamp($event['occurredAt'] ?? null), json_encode($event, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE)]);
                $check->execute([$source, $key]);
                if (!$check->fetchColumn()) throw new RuntimeException('Kredi hareketi doğrulanamadı.');
            }
            $counts[$creditHistoryTable] = count($seen);
        }
        $entitlements = $history['entitlements'] ?? [];
        if ($entitlements) {
            if ($licenseProducts) {
                $hasProvider = $db->query("SELECT 1 FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE()
                    AND TABLE_NAME = 'products' AND COLUMN_NAME = 'provider_id'")->fetchColumn();
                $licenseProduct = $db->prepare('SELECT id FROM products WHERE id = ? AND productType = ? AND gametype IS NULL'
                    . ($hasProvider ? ' AND COALESCE(provider_id, 0) = 0' : ''));
            }
            $aidatEnabled = (int)$db->query('SELECT aidatStatus FROM settings WHERE id = 1')->fetchColumn() === 1;
            $utcNow = $db->query('SELECT UTC_TIMESTAMP()')->fetchColumn();
            $mappedLicense = $db->prepare('SELECT userid, productid, suspendStatus FROM licenses WHERE id = ?');
            $activePair = [];
        }
        foreach ($entitlements as $right) {
            $key = zonelyMigrationSourceId($right['id'] ?? null);
            $accountId = zonelyMigrationSourceId($right['accountId'] ?? null);
            $sourceProductId = zonelyMigrationSourceId($right['productId'] ?? null);
            $started = zonelyMigrationTimestamp($right['startsAt'] ?? null);
            $expires = zonelyMigrationTimestamp($right['expiresAt'] ?? null);
            $state = $right['state'] ?? '';
            if (!in_array($state, ['active', 'expired', 'revoked', 'pending', 'used', 'redeemed', 'consumed'], true) || $started === null
                || ($expires !== null && $expires < $started) || ($state === 'expired' && $expires === null)) {
                throw new RuntimeException('Satın alma hakkının durumu veya süresi geçersiz.');
            }
            $userId = $author(['authorSourceId' => $accountId]);
            $productId = $ids['products'][$sourceProductId] ?? null;
            $target = $licenseProducts[$sourceProductId] ?? null;
            if ($target !== null) {
                $target = zonelyMigrationSourceId($target);
                $licenseProduct->execute([$target, 'software']);
                if (!$licenseProduct->fetchColumn()) {
                    throw new RuntimeException('Lisans eşlemesi geçerli bir sağlayıcısız Zonely yazılım ürününü göstermiyor.');
                }
                $productId = $target;
            }
            $find->execute([$source, 'licenses', (string)$key]);
            $priorLicenseId = $find->fetchColumn();
            $grant = $target !== null && $state === 'active' && $expires === null && $started <= $utcNow && !$aidatEnabled;
            $licenseId = null;
            $disposition = 'history-only';
            if ($priorLicenseId !== false) {
                $mappedLicense->execute([$priorLicenseId]);
                $prior = $mappedLicense->fetch(PDO::FETCH_ASSOC);
                if (!$prior || (int)$prior['userid'] !== $userId || ($target !== null && (int)$prior['productid'] !== $target)) {
                    throw new RuntimeException('Aktarılan lisansın mevcut sahibi veya ürünü eşleşmiyor.');
                }
                $licenseId = (int)$priorLicenseId;
                $productId = (int)$prior['productid'];
            }
            if ($grant) {
                $disposition = $licenseId !== null && (int)$prior['suspendStatus'] !== 0 ? 'target-suspended' : 'native-license';
                $pair = $userId . ':' . $productId;
                if (isset($activePair[$pair])) {
                    throw new RuntimeException('Aynı hesap ve ürün için birden fazla aktif lisans hakkı var.');
                }
                $activePair[$pair] = true;
                if ($licenseId === null) {
                    $existingLicense = $db->prepare('SELECT 1 FROM licenses WHERE userid = ? AND productid = ? AND suspendStatus = 0 LIMIT 1');
                    $existingLicense->execute([$userId, $productId]);
                    if ($existingLicense->fetchColumn()) {
                        throw new RuntimeException('Hedef hesap için mevcut aktif lisans var. Lisanslar otomatik birleştirilemez.');
                    }
                    $productLicenseId = $save('productlicenses', $key, [
                        'userid' => $userId, 'productid' => $productId, 'status' => '0', 'created_at' => $started,
                    ]);
                    $licenseId = $save('licenses', $key, [
                        'userid' => $userId, 'productid' => $productId, 'productlicenses_id' => $productLicenseId,
                        'licenseIP' => null, 'domainAdress' => null, 'suspendStatus' => 0, 'created_at' => $started,
                    ]);
                }
            } elseif ($licenseId !== null) {
                $db->prepare('UPDATE licenses SET suspendStatus = 1 WHERE id = ?')->execute([$licenseId]);
                $disposition = 'target-suspended';
            }
            $save('zonely_migration_entitlement_history', $key, [
                'userid' => $userId, 'source_product_id' => $sourceProductId, 'product_id' => $productId, 'license_id' => $licenseId,
                'state' => $state, 'disposition' => $disposition, 'starts_at' => $started, 'expires_at' => $expires,
            ]);
        }
        foreach (['broadcastscategories', 'suggestionscategories'] as $table) {
            foreach ($rows[$table] as $row) {
                $save($table, $row['sourceId'], ['name' => $row['name'], 'slug' => $row['slug'], 'userid' => $editor]);
            }
        }
        foreach ($rows['helptopics'] ?? [] as $row) {
            $save('helptopics', $row['sourceId'], [
                'name' => $row['name'], 'slug' => $row['slug'], 'description' => strip_tags($row['description']),
                'color' => '#6c757d',
            ] + $image($row, 'help', true));
        }
        foreach ($rows['helpcenter'] ?? [] as $row) {
            $values = [
                'userid' => $editor, 'issue' => $reference('helptopics', $row['topicSourceId']),
                'title' => $row['title'], 'slug' => $row['slug'], 'content' => $body($row, 'content'),
                'views' => $row['views'], 'likes' => $row['likes'], 'dislikes' => $row['dislikes'],
            ];
            foreach (['created_at', 'updated_at'] as $column) {
                if (isset($row[$column])) {
                    $values[$column] = zonelyMigrationTimestamp($row[$column]);
                }
            }
            $save('helpcenter', $row['sourceId'], $values);
        }
        foreach ($rows['vote_sites'] ?? [] as $row) {
            $link = zonelyMigrationLink($row['url_template']);
            if ($link !== null) {
                $save('vote_sites', $row['sourceId'], ['name' => $row['name'], 'url_template' => $link, 'is_enabled' => 0], $crafter);
            }
        }
        foreach ($rows['games'] ?? [] as $row) {
            $values = [
                'userid' => $editor, 'name' => $row['name'], 'content' => $body($row, 'content'),
                'image' => $mediaId($row['image_id'], $row['image_type'], 'games'),
                'image_type' => $row['image_type'],
            ];
            if (isset($row['created_at'])) {
                $values['created_at'] = substr(zonelyMigrationTimestamp($row['created_at']), 0, 10);
            }
            $save('games', $row['sourceId'], $values);
        }
        $origin = rtrim($manifest['source'], '/');
        $routes = [];
        $categorySlugs = [];
        if ($provider === 'leaderos') {
            $routes = [
                '/' => '/', '/store' => '/shop', '/blog' => '/broadcasts', '/forum' => '/consultations',
                '/help' => '/help', '/suggestions' => '/suggestions', '/vote' => '/vote',
            ];
            foreach (['productcategories', 'consultationssections', 'suggestionscategories'] as $table) {
                $categorySlugs[$table] = array_column($rows[$table], 'slug', 'sourceId');
            }
            foreach ($categorySlugs['productcategories'] as $slug) {
                $routes['/store/' . $slug] = '/shop/' . $slug;
            }
            foreach ($categorySlugs['consultationssections'] as $id => $slug) {
                $routes["/forum/categories/{$id}/{$slug}"] = '/consultations/categories/' . $slug;
            }
            foreach ($categorySlugs['suggestionscategories'] as $slug) {
                $routes['/suggestions/categories/' . $slug] = '/suggestions/categories/' . $slug;
            }
            foreach ($rows['broadcastscategories'] as $row) {
                if (is_int($row['sourceId'])) $routes['/blog/categories/' . $row['slug']] = '/category/' . $row['slug'];
            }
            foreach ($rows['broadcaststags'] ?? [] as $row) {
                if (is_int($row['broadcastSourceId'])) $routes['/blog/tags/' . $row['slug']] = '/tag/' . $row['slug'];
            }
            foreach ($rows['products'] as $row) {
                $slug = $categorySlugs['productcategories'][$row['categorySourceId']] ?? null;
                if ($slug !== null) {
                    $id = $row['sourceId'];
                    $routes['/store/products/' . $id] = '/shop/' . $slug . '/' . $ids['products'][$id] . '/leaderos-urun-' . $id;
                }
            }
            foreach ($rows['helptopics'] ?? [] as $row) {
                $routes['/help/topics/' . $row['sourceId']] = '/help/category/' . $row['slug'];
            }
            foreach ($rows['helpcenter'] ?? [] as $row) {
                $id = $row['sourceId'];
                $slug = $row['slug'];
                $routes["/help/articles/{$id}/{$slug}"] = '/help/issue/' . $ids['helpcenter'][$id] . '/' . $slug;
            }
        }
        $announcementLinks = [];
        foreach (['specialpages', 'broadcasts', 'suggestions', 'consultations'] as $table) {
            foreach ($rows[$table] as $row) {
                $values = ['userid' => $publicAuthor($table, $row), 'content' => $body($row, 'content')];
                $created = zonelyMigrationTimestamp($row['created_at'] ?? null);
                if ($created !== null) {
                    $values['created_at'] = $created;
                }
                switch ($table) {
                    case 'specialpages':
                        $values += ['name' => $row['name'], 'tag' => $row['tag']];
                        $link = zonelyMigrationLink($row['downloadUrl'] ?? null);
                        if ($link !== null) {
                            $values['content'] .= '<p><a href="' . htmlspecialchars($link, ENT_QUOTES, 'UTF-8') . '">İndir</a></p>';
                        }
                        break;
                    case 'broadcasts':
                        $values += [
                            'title' => $row['title'], 'slug' => $row['slug'], 'views' => $row['views'],
                            'category' => $reference('broadcastscategories', $row['categorySourceId']),
                        ] + $image($row, 'broadcasts', true);
                        if ($provider === 'leaderos' && isset($row['announcementLink'])) {
                            $announcementLinks[$row['sourceId']] = [$row['announcementLink'], $values['content']];
                        }
                        break;
                    case 'suggestions':
                        $values += [
                            'name' => $row['name'], 'slug' => $row['slug'], 'views' => $row['views'],
                            'categoryid' => $reference('suggestionscategories', $row['categorySourceId']),
                            'likes' => $row['likes'], 'dislikes' => $row['dislikes'],
                        ];
                        break;
                    case 'consultations':
                        $values += [
                            'name' => $row['name'], 'slug' => $row['slug'], 'views' => $row['views'],
                            'categoryid' => $reference('consultationssections', $row['categorySourceId']),
                        ];
                        if ($importForumFlags) {
                            $values += $forumFlags[$row['sourceId']] ?? ['is_pinned' => 0, 'is_locked' => 0];
                        }
                        break;
                }
                if ($table !== 'specialpages' && isset($row['updated_at'])) {
                    $values['updated_at'] = zonelyMigrationTimestamp($row['updated_at']);
                }
                $targetId = $save($table, $row['sourceId'], $values);
                if ($provider !== 'leaderos') continue;
                $key = $row['sourceId'];
                switch ($table) {
                    case 'specialpages':
                        if (is_int($key)) {
                            $tag = $row['tag'];
                            $target = "/pages/{$targetId}/{$tag}";
                            $routes['/pages/' . $tag] = $target;
                            $routes['/' . $tag] = $routes['/' . $tag] ?? $target;
                        }
                        break;
                    case 'broadcasts':
                        $target = "/broadcast/{$targetId}/" . $row['slug'];
                        if (is_int($key)) $routes['/blog/posts/' . $row['slug']] = $target;
                        elseif (strpos($key, 'changelog:') === 0) {
                            $routes['/changelog/' . substr($key, strlen('changelog:'))] = $target;
                            $routes['/changelog'] = '/category/leaderos-surum-notlari';
                        }
                        break;
                    case 'suggestions':
                    case 'consultations':
                        $categories = $table === 'suggestions' ? 'suggestionscategories' : 'consultationssections';
                        $category = $categorySlugs[$categories][$row['categorySourceId']] ?? null;
                        if ($category !== null) {
                            $slug = $row['slug'];
                            $from = $table === 'suggestions' ? 'suggestions' : 'forum/threads';
                            $routes["/{$from}/{$key}/{$slug}"] = "/{$table}/{$category}/{$targetId}/{$slug}";
                        }
                        break;
                }
            }
        }
        foreach ($announcementLinks as $key => [$link, $content]) {
            $destination = zonelyLeaderOsLink($link, $origin, $routes);
            if ($destination === null) continue;
            if ($destination === $link && $link[0] === '/' && zonelyLeaderOsSourcePath($link, $origin) !== null) {
                $destination = $origin . $link;
            }
            $content .= '<p><a href="' . htmlspecialchars($destination, ENT_QUOTES, 'UTF-8') . '">Duyuru bağlantısı</a></p>';
            $db->prepare('UPDATE broadcasts SET content = ? WHERE id = ?')->execute([$content, $ids['broadcasts'][$key]]);
        }
        if ($leaderosArchive) {
            zonelyLeaderOsImportLiteBans($db, $leaderosArchive['review']['punishments']['history'] ?? [], $save);
            $gamingNight = $leaderosArchive['review']['gamingNight'] ?? null;
            if (is_array($gamingNight)) {
                $review = zonelyLeaderOsCampaignReview($db, $gamingNight, $rows['products'], $ids['products'] ?? []);
                $review['status'] = zonelyLeaderOsImportCampaign($db, $gamingNight, $review, $editor, $save);
                $leaderosArchive['gamingNightZonely'] = $review;
            }
        }
        foreach ($rows['broadcaststags'] ?? [] as $row) {
            $save('broadcaststags', $row['sourceId'], [
                'broadcastsID' => $reference('broadcasts', $row['broadcastSourceId']),
                'name' => $row['name'], 'slug' => $row['slug'],
            ]);
        }
        foreach ($rows['broadcastscomments'] ?? [] as $row) {
            $values = [
                'broadcastsID' => $reference('broadcasts', $row['broadcastSourceId']),
                'userid' => $publicAuthor('broadcastscomments', $row), 'message' => $body($row, 'message'), 'status' => '1',
            ];
            if (isset($row['created_at'])) {
                $values['created_at'] = zonelyMigrationTimestamp($row['created_at']);
            }
            $save('broadcastscomments', $row['sourceId'], $values);
        }
        foreach ([
            'consultationsmessages' => ['consultationsid', 'consultations', 'consultationSourceId', 'updated_at'],
            'suggessionsmessages' => ['suggestionsid', 'suggestions', 'suggestionSourceId', 'updates_at'],
        ] as $table => [$column, $topicTable, $sourceColumn, $updatedColumn]) {
            foreach ($rows[$table] as $row) {
                $save($table, $row['sourceId'], [
                    'userid' => $publicAuthor($table, $row), $column => $reference($topicTable, $row[$sourceColumn]),
                    'message' => $body($row, 'message'), 'created_at' => zonelyMigrationTimestamp($row['created_at']),
                    $updatedColumn => zonelyMigrationTimestamp($row[$updatedColumn]),
                ]);
            }
        }
        if ($leaderosArchive) {
            $payload = json_encode($leaderosArchive, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
            $db->prepare('INSERT INTO zonely_leaderos_public_archive VALUES (?, ?) ON DUPLICATE KEY UPDATE payload = VALUES(payload)')
                ->execute([$source, $payload]);
            $stored = $db->prepare('SELECT payload FROM zonely_leaderos_public_archive WHERE source = ?');
            $stored->execute([$source]);
            if ($stored->fetchColumn() !== $payload) {
                throw new RuntimeException('LeaderOS açık veri arşivi doğrulanamadı.');
            }
        }
        if ($crafter) {
            if ($crafterRetry) {
                $routeIds['products'] = ($ids['products'] ?? []) + ($routeIds['products'] ?? []);
            }
            $routes = zonelyCrafterContentRoutes($crafterRetry ? $originalCrafterRows : $rows,
                $crafterRetry ? $routeIds : $ids, $manifest['crafterReview']['sitemapPaths'] ?? [], $origin);
            $mapLink = static fn (string $href): string => zonelyLeaderOsLink($href, $origin, $routes) ?? $href;
            $bodyColumns = [
                'products' => 'details', 'specialpages' => 'content', 'broadcasts' => 'content',
                'consultationssections' => 'content', 'consultations' => 'content', 'consultationsmessages' => 'message',
                'helpcenter' => 'content',
            ];
            foreach ($bodyColumns as $table => $column) {
                $extra = $table === 'products' ? ", plugin_data = JSON_SET(plugin_data, '$[0].details', ?)" : '';
                $update = $db->prepare("UPDATE `{$table}` SET `{$column}` = ?{$extra} WHERE id = ?");
                foreach ($rows[$table] ?? [] as $row) {
                    $target = $ids[$table][$row['sourceId']] ?? null;
                    $raw = $row[$column] ?? '';
                    if ($target === null || stripos($raw, 'href') === false) continue;
                    $html = zonelyMigrationHtml($raw, $row['inlineMedia'] ?? [], $files, $mapLink);
                    $update->execute($extra === '' ? [$html, $target] : [$html, $html, $target]);
                }
            }
        }
        foreach ($rows['sliders'] ?? [] as $row) {
            $content = $body($row, 'content');
            $link = zonelyLeaderOsLink($row['url'], $origin, $routes);
            if ($link !== null) {
                $label = htmlspecialchars($row['linkLabel'] ?? 'Ayrıntılar', ENT_QUOTES, 'UTF-8');
                $content .= '<p><a href="' . htmlspecialchars($link, ENT_QUOTES, 'UTF-8') . '">' . $label . '</a></p>';
            }
            $save('sliders', $row['sourceId'], [
                'name' => htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8'), 'content' => $content,
                'row_order' => $row['row_order'], 'userid' => $editor,
                'image' => $mediaId($row['image_id'], $row['image_type'], 'home/sliders'),
                'image_type' => $row['image_type'],
            ]);
        }
        if ($crafter && !$crafterRetry && is_array($manifest['crafterReview'] ?? null)) {
            $payload = json_encode($manifest['crafterReview'], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
            $db->prepare('INSERT INTO zonely_crafter_public_archive VALUES (?, ?) ON DUPLICATE KEY UPDATE payload = VALUES(payload)')
                ->execute([$source, $payload]);
            $read = $db->prepare('SELECT payload FROM zonely_crafter_public_archive WHERE source = ?');
            $read->execute([$source]);
            if ($read->fetchColumn() !== $payload) throw new RuntimeException('Crafter açık veri arşivi doğrulanamadı.');
        }
        foreach (['menus', 'footermenus'] as $table) {
            $tree($rows[$table], 'sourcePath', 'parentSourcePath', static function ($row) use ($table, $save, $reference, $provider, $origin, $routes) {
                $link = $provider === 'leaderos' ? zonelyLeaderOsLink($row['link'], $origin, $routes) : zonelyMigrationLink($row['link']);
                $save($table, $row['sourcePath'], [
                    'title' => $row['title'], 'icon' => $row['icon'], 'link' => $link,
                    'target' => $row['target'], 'row_order' => $row['row_order'],
                    'parent_id' => $reference($table, $row['parentSourcePath']),
                ]);
            });
        }
        foreach ($assets as $target => $file) {
            $path = "{$assetRoot}/{$target}";
            $input = "{$directory}/{$file}";
            if (is_file($path)) {
                if (!hash_equals(hash_file('sha256', $input), hash_file('sha256', $path))) {
                    throw new RuntimeException('Önceki deneme görseli beklenen içerikle uyuşmuyor.');
                }
                continue;
            }
            if (!is_dir(dirname($path)) && !mkdir(dirname($path), 0700, true)) {
                throw new RuntimeException('Deneme görsel dizini oluşturulamadı.');
            }
            $writtenAssets[] = $path;
            if (!copy($input, $path) || !hash_equals(hash_file('sha256', $input), hash_file('sha256', $path))) {
                throw new RuntimeException('Deneme görseli kopyalanamadı.');
            }
        }
        if ($crafterRetry) {
            $pendingCount = $db->prepare('SELECT COUNT(*) FROM zonely_crafter_catalog_review WHERE source = ?');
            $pendingCount->execute([$source]);
            $pendingCrafterProducts = (int)$pendingCount->fetchColumn();
        }
        $db->commit();
        if ($report !== null) {
            $report['warnings'] = count($leaderosArchive['editorFallbacks'] ?? [])
                + count($leaderosArchive['review']['pendingRoleMemberships'] ?? []) + $pendingCrafterProducts + count($pendingNamelessProducts);
        }
        return $counts;
    } catch (Throwable $error) {
        if ($db->inTransaction()) {
            $db->rollBack();
        }
        foreach ($writtenAssets as $path) {
            if (is_file($path)) {
                unlink($path);
            }
        }
        throw $error;
    } finally {
        $db->query("SELECT RELEASE_LOCK(CONCAT(DATABASE(), ':headless'))");
    }
}
