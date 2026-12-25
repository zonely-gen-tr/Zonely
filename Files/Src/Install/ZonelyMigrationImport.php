<?php
declare(strict_types=1);

require_once __DIR__ . '/ZonelySiteInstall.php';

final class ZonelyMigrationImport
{
    public static function setupPackage(string $game): string
    {
        $package = ZonelySiteInstall::package(1, $game);
        if (($package === 'install-other.sql' && $game !== 'other') || !is_file(__DIR__ . '/' . $package)) {
            throw new RuntimeException('The selected Zonely game installation package is unavailable.');
        }
        return $package;
    }

    public static function setupFields(array $bootstrap, array $owner, string $password, string $game): array
    {
        self::setupPackage($game);
        $config = $bootstrap['config'] ?? [];
        $title = trim((string)($config['name'] ?? ''));
        $login = trim((string)($owner['username'] ?? ''));
        $email = $owner['email'] ?? '';
        if ($title === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)
            || !preg_match('/^[A-Za-z0-9_]{3,32}$/D', $login) || strlen($password) < 16
            || trim((string)($owner['firstName'] ?? '')) === '' || trim((string)($owner['lastName'] ?? '')) === '') {
            throw new RuntimeException('The source site or destination owner is missing required setup information.');
        }
        $locale = str_replace('-', '_', (string)($bootstrap['locale'] ?? ''));
        $locale = ['tr' => 'tr_TR', 'en' => 'en_US'][$locale] ?? $locale;
        if ($locale !== '' && !preg_match('/^[a-z]{2}_[A-Z]{2}$/D', $locale)) {
            throw new RuntimeException('The source language requires a setup mapping.');
        }
        return [
            'comnpanyname' => $title, 'method' => $game === 'other' ? '2' : '1',
            'game' => $game === 'other' ? '' : $game, 'lang_setup' => $locale,
            'ipadress' => trim((string)($config['game']['serverIP'] ?? '')),
            'address1' => trim((string)($owner['address'] ?? '')), 'maintenance' => '1',
            'nick' => $login, 'subname' => trim((string)$owner['firstName']), 'lastname' => trim((string)$owner['lastName']),
            'email' => $email, 'channelemail' => $email, 'channelphone' => (string)($owner['phone'] ?? ''),
            'password' => $password, 'cpassword' => $password,
        ];
    }

    public static function afterInstall(PDO $target, array $job, array $manifest, Closure $write): array
    {
        if (PHP_SAPI !== 'cli') throw new RuntimeException('Migration is only available to the installation worker.');
        $source = $manifest['source'] ?? null;
        $domain = $job['domain'] ?? null;
        if (!is_string($domain) || !is_string($source) || parse_url($source, PHP_URL_HOST) !== $domain
            || ($job['phase'] ?? '') !== 'import' || !isset($job['receipts']['install'], $job['receipts']['snapshot'])
            || !is_int($job['license'] ?? null) || $job['license'] < 1 || !is_string($job['game'] ?? null)) {
            throw new RuntimeException('Source, target license, or installation checkpoint is invalid.');
        }
        self::setupPackage($job['game']);
        $settings = $target->query('SELECT installStatus FROM settings WHERE id = 1')->fetchColumn();
        if ((int)$settings !== 1) throw new RuntimeException('The normal Zonely installation is not complete.');
        $result = $write($target, $manifest, $job);
        if (!is_array($result) || ($result['dataVerified'] ?? false) !== true || ($result['mediaVerified'] ?? false) !== true
            || !is_string($result['receipt'] ?? null) || $result['receipt'] === '') {
            throw new RuntimeException('Database and media readback are required.');
        }
        return ['status' => 'complete', 'verified' => true, 'mediaVerified' => true, 'receipt' => $result['receipt'],
            'warnings' => max(0, (int)($result['warnings'] ?? 0))];
    }

    public static function applyBundle(
        PDO $target,
        array $job,
        string $manifestPath,
        string $siteRoot,
        int $ownerId,
        array $authors,
        ?array $history = null,
        array $licenseProducts = [],
        array $roleGroups = [],
        array $tebexProducts = [],
        array $azuriomProducts = [],
        array $externalProducts = [],
        array $externalCustomers = [],
    ): array {
        $expectedDatabase = $job['receipts']['provision'] ?? null;
        if (!is_string($expectedDatabase) || $expectedDatabase === ''
            || $target->query('SELECT DATABASE()')->fetchColumn() !== $expectedDatabase) {
            throw new RuntimeException('Hedef veritabanı lisansın kurulum alındısıyla eşleşmiyor.');
        }
        $data = is_file($manifestPath) ? file_get_contents($manifestPath) : false;
        if ($data === false || !hash_equals(hash('sha256', $data), (string)($job['receipts']['snapshot'] ?? ''))) {
            throw new RuntimeException('Kaynak paketinin alındısı doğrulanamadı.');
        }
        $assets = realpath($siteRoot . '/Files/Assets/img');
        if ($assets === false || !is_dir($assets)) throw new RuntimeException('Zonely medya dizini bulunamadı.');
        $manifest = json_decode($data, true, 128, JSON_THROW_ON_ERROR);
        if (($manifest['provider'] ?? 'leaderos') !== ($job['provider'] ?? 'leaderos')) {
            throw new RuntimeException('Kaynak sağlayıcı işle eşleşmiyor.');
        }
        $retry = ($job['provider'] ?? '') === 'crafter' && isset($job['crafterRetryPrices']);
        $schedule = $retry ? $job['crafterRetryPrices'] : ($manifest['crafterPrices'] ?? null);
        if (($job['provider'] ?? '') === 'crafter' && $schedule !== null) {
            if (($schedule['source'] ?? null) !== $manifest['source'] || !is_array($schedule['creditPrices'] ?? null)) {
                throw new RuntimeException('Crafter fiyatları bu kaynak paketiyle eşleşmiyor.');
            }
            if ($retry) {
                if (empty($job['receipts']['verify'])) throw new RuntimeException('Crafter kurulumu henüz doğrulanmadı.');
                $manifest['crafterRetry'] = true;
                $externalProducts = [];
            }
            $servers = $schedule['serverMap'] ?? [];
            if (!is_array($servers)) throw new RuntimeException('Crafter sunucu eşlemesi geçersiz.');
            $lookup = $servers ? $target->prepare('SELECT 1 FROM plugin_servers WHERE id = ? AND userid = ?') : null;
            foreach ($manifest['externalHistory']['productRules'] ?? [] as $index => $rule) {
                $id = $rule['sourceId'];
                $price = $schedule['creditPrices'][$id] ?? null;
                if (isset($externalProducts[$id]) || !is_int($price) || $price < 1 || $price > 4294967295) continue;
                $delivery = self::crafterDelivery($rule, $servers, $lookup, $ownerId);
                if ($delivery === null) {
                    $manifest['externalHistory']['productRules'][$index]['mappingStatus'] = 'delivery-review';
                    continue;
                }
                $externalProducts[$id] = ['credits' => $price, 'servers' => $delivery, 'serverOwner' => $ownerId];
            }
        }
        if (($job['provider'] ?? 'leaderos') === 'leaderos' && isset($manifest['privateHistory'])) {
            if ($history !== null || !is_array($manifest['privateHistory'])) {
                throw new RuntimeException('LeaderOS için birden fazla özel geçmiş paketi kullanılamaz.');
            }
            $history = $manifest['privateHistory'];
            $pendingRoles = [];
            $history['roleMemberships'] = array_values(array_filter(
                $history['roleMemberships'] ?? [], static function (array $membership) use ($authors, $roleGroups, &$pendingRoles): bool {
                    if (isset($authors[$membership['accountId'] ?? 0], $roleGroups[$membership['roleId'] ?? 0])) return true;
                    $pendingRoles[] = $membership;
                    return false;
                }
            ));
            $manifest['review']['pendingRoleMemberships'] = $pendingRoles;
        }
        if (!$retry && ($job['provider'] ?? '') === 'crafter' && isset($manifest['crafterPrivateHistory'])) {
            if ($history !== null || !is_array($manifest['crafterPrivateHistory'])) {
                throw new RuntimeException('Crafter özel geçmiş paketi geçersiz.');
            }
            $history = $manifest['crafterPrivateHistory'] + [
                'supportCategories' => [], 'supportTickets' => [], 'supportMessages' => [],
            ];
        }
        if (in_array($manifest['provider'] ?? '', ['azuriom', 'namelessmc', 'custom', 'minexon', 'blysis'], true)) {
            if (!is_array($manifest['privateHistory'] ?? null) || !is_array($manifest['azuriomReview'] ?? null)) {
                throw new RuntimeException('Azuriom özel veri paketi eksik.');
            }
            $history = $manifest['privateHistory'];
            $history['accounts'] = array_values(array_filter($history['accounts'], static fn (array $row): bool => !isset($authors[$row['id']])));
            $history['roleMemberships'] = array_values(array_filter(
                $manifest['azuriomReview']['roleMemberships'] ?? [],
                static fn (array $row): bool => isset($roleGroups[$row['roleId']]) && isset($authors[$row['accountId']]),
            ));
        }
        $result = self::afterInstall($target, $job, $manifest, static function (PDO $db, array $manifest) use (
            $manifestPath, $assets, $ownerId, $authors, $history, $licenseProducts, $roleGroups, $job, $tebexProducts, $azuriomProducts,
            $externalProducts, $externalCustomers,
        ): array {
            require_once __DIR__ . '/ZonelyMigrationWriter.php';
            $report = [];
            $counts = zonelyMigrationWrite($db, $manifest, dirname($manifestPath), $assets, $authors,
                $ownerId, $history, $licenseProducts, $roleGroups, $tebexProducts, $azuriomProducts, $externalProducts, $externalCustomers, $report);
            return [
                'dataVerified' => true,
                'mediaVerified' => true,
                'receipt' => hash('sha256', json_encode([$job['receipts']['snapshot'], $job['receipts']['install'], $counts], JSON_THROW_ON_ERROR)),
                'warnings' => $report['warnings'],
            ];
        });
        if ($retry) $result['retryVerified'] = true;
        return $result;
    }

    private static function crafterDelivery(array $rule, array $servers, ?PDOStatement $lookup, int $owner): ?array
    {
        if (!empty($rule['subscription']) || !empty($rule['roleId']) || !empty($rule['hasDownload'])
            || !in_array($rule['type'] ?? null, [null, 'in_game'], true)) {
            return null;
        }
        if (($rule['requiresDelivery'] ?? true) === false) return [];
        if ($lookup === null) return null;
        $deliveries = $rule['deliveries'] ?? [];
        if (!is_array($deliveries)) return null;
        if (!empty($rule['commands'])) {
            $legacyServer = $rule['sourceServerId'] ?? null;
            $serversListed = $rule['sourceServerIds'] ?? [];
            if ($deliveries || !is_string($legacyServer) || $legacyServer === ''
                || !is_array($serversListed)
                || array_filter($serversListed, static fn ($id): bool => $id !== $legacyServer)) return null;
            $deliveries = [['serverId' => $legacyServer, 'commands' => $rule['commands']]];
        }
        $result = [];
        foreach ($deliveries as $entry) {
            $source = $entry['serverId'] ?? null;
            $commands = $entry['commands'] ?? null;
            $target = is_string($source) ? ($servers[$source] ?? null) : null;
            if (!is_int($target) || $target < 1 || !is_array($commands) || !$commands) return null;
            $lookup->execute([$target, $owner]);
            if (!$lookup->fetchColumn()) return null;
            foreach ($commands as $command) {
                if (!is_string($command) || trim($command) === '' || strlen($command) > 500
                    || preg_match('/[\x00-\x1f\x7f{}]/', str_replace('{username}', '%player%', $command))) return null;
                $result[$target][] = $command;
            }
        }
        return $result ?: null;
    }
}

if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) {
    http_response_code(404);
    exit(1);
}
