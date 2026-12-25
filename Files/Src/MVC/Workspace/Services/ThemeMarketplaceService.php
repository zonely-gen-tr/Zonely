<?php
namespace Zonely\MVC\Workspace\Services;
require_once __DIR__.'/../../I18n/Runtime.php';


use Zonely\MVC\Workspace\Core\Runtime;
use Zonely\MVC\Workspace\Security\PathGuard;
use Zonely\MVC\Workspace\Security\PrivateStorage;
use Zonely\MVC\Workspace\Security\ZipGuard;

final class ThemeMarketplaceService
{
    private $domain;
    private $account;

    public function __construct()
    {
        $this->domain = Runtime::domain();
        $this->account = Runtime::account();
    }

    public function enrichThemeList(array $payload)
    {
        $themes = isset($payload['themes']) && is_array($payload['themes']) ? $payload['themes'] : array();
        $market = $this->readStore('themes', array());
        $licenses = $this->readStore('licenses', array());
        $releases = $this->readStore('releases', array());

        $visibleThemes = array();
        foreach ($themes as &$theme) {
            if (!is_array($theme)) continue;
            $id = PathGuard::sanitizeSlug((string)($theme['id'] ?? ''), '');
            if ($id === '') continue;
            $meta = isset($market[$id]) && is_array($market[$id]) ? $market[$id] : array();
            $marketOwner = $this->normalizeDomain((string)($meta['ownerDomain'] ?? ''));
            $themeOwner = $this->normalizeDomain((string)($theme['ownerDomain'] ?? ''));
            $owner = $marketOwner !== '' ? $marketOwner : $themeOwner;
            if (!empty($meta) && $marketOwner !== '') {
                $isOwner = strcasecmp($marketOwner, $this->domain) === 0;
            } else {
                $isOwner = !empty($theme['canManage'])
                    && empty($theme['platformTheme'])
                    && ($themeOwner === '' || strcasecmp($themeOwner, $this->domain) === 0);
            }
            if (!empty($meta) && !$isOwner && empty($theme['platformTheme'])) {
                $theme['canManage'] = false;
                $theme['protected'] = true;
            }
            $license = $this->licenseForDomain($id, $this->domain, $licenses);
            $validLicense = $license ? $this->licenseIsValid($license) : false;
            $public = array_key_exists('public', $meta) ? (bool)$meta['public'] : !empty($theme['isPublic']);
            $pricing = strtolower((string)($meta['pricing'] ?? 'free')) === 'paid' ? 'paid' : 'free';
            $price = max(0.0, (float)($meta['price'] ?? 0));
            $discount = isset($meta['discountPrice']) && $meta['discountPrice'] !== '' ? max(0.0, (float)$meta['discountPrice']) : null;
            if ($discount !== null && ($price <= 0 || $discount >= $price)) $discount = null;
            $effectivePrice = $pricing === 'paid' ? ($discount !== null ? $discount : $price) : 0.0;
            $theme['marketplace'] = array(
                'managed' => !$theme['platformTheme'] && ($public || $isOwner || !empty($meta)),
                'owner' => $isOwner,
                'ownerDomain' => $owner,
                'public' => $public,
                'pricing' => $pricing,
                'price' => $price,
                'discountPrice' => $discount,
                'effectivePrice' => $effectivePrice,
                'currency' => (string)($meta['currency'] ?? 'TL'),
                'supportEnabled' => !empty($meta['supportEnabled']),
                'supportUrl' => (string)($meta['supportUrl'] ?? ''),
                'transferable' => !empty($meta['transferable']),
                'licenseDays' => max(0, (int)($meta['licenseDays'] ?? 365)),
                'categories' => isset($meta['categories']) && is_array($meta['categories']) ? array_values($meta['categories']) : array((string)($theme['category'] ?? 'digital')),
                'license' => $license ? $this->publicLicense($license) : null,
                'licensed' => $validLicense,
                'canUse' => !empty($theme['platformTheme']) || $isOwner || $validLicense,
                'releaseCount' => isset($releases[$id]) && is_array($releases[$id]) ? count($releases[$id]) : 0,
                'latestRelease' => $this->latestRelease(isset($releases[$id]) && is_array($releases[$id]) ? $releases[$id] : array()),
                'encryptionEnabled' => $public && !empty($meta['encryptionEnabled']),
                'protectionMethods' => isset($meta['protectionMethods']) && is_array($meta['protectionMethods']) ? array_values($meta['protectionMethods']) : array('minify','fingerprint'),
                'protectionScope' => in_array(strtolower((string)($meta['protectionScope'] ?? '')), array('theme','creator'), true)
                    ? strtolower((string)$meta['protectionScope'])
                    : (($public && !empty($meta['encryptionEnabled'])) ? 'theme' : 'creator'),
                'protectedDelivery' => $validLicense && $public && !empty($meta['encryptionEnabled']),
            );
            $theme['canDownload'] = !empty($theme['platformTheme'])
                || $isOwner
                || $validLicense
                || ($public && $pricing === 'free');

            $hasMarketRecord = !empty($meta);
            if (!$theme['platformTheme'] && $hasMarketRecord && !$public && !$isOwner && !$validLicense) {
                continue;
            }
            $visibleThemes[] = $theme;
        }
        unset($theme);
        $payload['themes'] = $visibleThemes;
        $payload['marketplace'] = array('domain' => $this->domain, 'account' => $this->identity());
        return $payload;
    }

    public function removePrivateTheme($themeId, ThemeService $themes)
    {
        $theme = $this->themeFromList($themeId, $themes);
        if (!$theme || empty($theme['domainScoped']) || empty($theme['canManage'])
            || !empty($theme['isPublic']) || !empty($theme['active'])
            || !empty($this->themeMarket($theme['id'])['public'])
            || !$this->isThemeOwner($theme['id'], $theme)) {
            throw new \RuntimeException(\mvc_i18n_label('ui_a6c3e8627f4a54fc'));
        }
        return $themes->delete($theme['id'], true);
    }

    public function canUseTheme($themeId, ThemeService $themes)
    {
        $theme = $this->themeFromList($themeId, $themes);
        if (!$theme) return false;
        if (!empty($theme['platformTheme']) || $this->isThemeOwner($themeId, $theme)) return true;
        $license = $this->licenseForDomain($themeId, $this->domain);
        if ($license && $this->licenseIsValid($license)) return true;
        $market = $this->themeMarket($themeId);
        return !empty($market['public']) && $license ? $this->licenseIsValid($license) : false;
    }

    public function themeDetail($themeId, ThemeService $themes)
    {
        $theme = $this->themeFromList($themeId, $themes);
        if (!$theme) throw new \RuntimeException(\mvc_i18n_label('ui_dc8c0592f1f36fe8'));
        $payload = $this->enrichThemeList(array('themes' => array($theme)));
        if (empty($payload['themes'][0]) || !is_array($payload['themes'][0])) {
            throw new \RuntimeException(\mvc_i18n_label('ui_dc8c0592f1f36fe8'));
        }
        return $payload['themes'][0];
    }

    public function updateTheme($themeId, array $input, array $files, ThemeService $themes)
    {
        $theme = $this->themeFromList($themeId, $themes);
        if (!$theme || !empty($theme['platformTheme']) || !$this->isThemeOwner($themeId, $theme)) {
            throw new \RuntimeException(\mvc_i18n_label('ui_f70eab2288d0ebdb'));
        }

        $categories = $this->stringList($input['categories'] ?? array(), array('game','digital','smm','admincp','other'));
        if (!$categories) $categories = array('digital');
        $pricing = strtolower(trim((string)($input['pricing'] ?? 'free'))) === 'paid' ? 'paid' : 'free';
        $price = max(0.0, round((float)($input['price'] ?? 0), 2));
        $discount = trim((string)($input['discount_price'] ?? ''));
        $discount = $discount === '' ? null : max(0.0, round((float)$discount, 2));
        if ($pricing === 'free') { $price = 0.0; $discount = null; }
        if ($pricing === 'paid' && $price <= 0) throw new \RuntimeException(\mvc_i18n_label('ui_627f44de1b401a4c'));
        if ($discount !== null && $discount >= $price) throw new \RuntimeException(\mvc_i18n_label('ui_8a0d7a053fb9b9b7'));

        $supportsLight = !empty($input['supports_light']);
        $supportsDark = !empty($input['supports_dark']);
        if (!$supportsLight && !$supportsDark) throw new \RuntimeException(\mvc_i18n_label('ui_573439b66bfcb09d'));

        $public = !empty($input['public']);
        $protectionMethods = $this->stringList($input['protection_methods'] ?? array(), array('minify','fingerprint','js_obfuscate','css_loader'));
        if ($public && !$protectionMethods) $protectionMethods = array('minify','fingerprint');
        $encryptionEnabled = $public && !empty($input['encryption_enabled']);
        $protectionScope = strtolower(trim((string)($input['protection_scope'] ?? '')));
        if (!in_array($protectionScope, array('theme','creator'), true)) $protectionScope = $encryptionEnabled ? 'theme' : 'creator';
        if (!$encryptionEnabled) {
            $protectionMethods = array_values(array_diff($protectionMethods, array('js_obfuscate','css_loader')));
        } elseif (!in_array('js_obfuscate', $protectionMethods, true) && !in_array('css_loader', $protectionMethods, true)) {
            $protectionMethods[] = 'js_obfuscate';
            $protectionMethods[] = 'css_loader';
        }
        $supportEnabled = !empty($input['support_enabled']);
        $supportUrl = trim((string)($input['support_url'] ?? ''));
        if ($supportEnabled && $supportUrl === '') throw new \RuntimeException('Destek adresi gereklidir.');
        if ($supportUrl !== '' && !preg_match('~^https?://~i', $supportUrl)) $supportUrl = 'https://' . $supportUrl;

        $existingRecord = $this->themeMarket($themeId);
        $existingOwner = $this->normalizeDomain((string)($existingRecord['ownerDomain'] ?? ''));
        if ($existingOwner !== '' && strcasecmp($existingOwner, $this->domain) !== 0) {
            throw new \RuntimeException(\mvc_i18n_label('ui_2745b76158c85532'));
        }
        $wasPublic = !empty($existingRecord['public']);
        $themeChanges = array(
            'name' => trim((string)($input['name'] ?? $theme['name'])),
            'author' => trim((string)($input['author'] ?? $theme['author'])),
            'description' => trim((string)($input['description'] ?? $theme['description'])),
            'version' => trim((string)($input['version'] ?? $theme['version'])),
            'public' => $public,
            '_preserve_shared' => (!$public && $wasPublic),
            'category' => $categories[0],
            'categories' => $categories,
            'supports_light' => $supportsLight,
            'supports_dark' => $supportsDark,
        );
        $updatedTheme = $themes->updateCreatorTheme($themeId, $themeChanges, $files);

        $now = date('c');
        $record = $existingRecord;
        $record = array_merge($record, array(
            'theme' => $themeId,
            'ownerDomain' => $this->domain,
            'name' => $themeChanges['name'],
            'author' => $themeChanges['author'],
            'description' => $themeChanges['description'],
            'version' => $themeChanges['version'] !== '' ? $themeChanges['version'] : '1.0.0',
            'public' => $public,
            'categories' => $categories,
            'supports' => array('light' => $supportsLight, 'dark' => $supportsDark),
            'pricing' => $pricing,
            'price' => $price,
            'discountPrice' => $discount,
            'currency' => 'TL',
            'supportEnabled' => $supportEnabled,
            'supportUrl' => $supportEnabled ? $supportUrl : '',
            'transferable' => $pricing === 'paid' && !empty($input['transferable']),
            'licenseDays' => $pricing === 'paid' ? max(0, min(3650, (int)($input['license_days'] ?? 365))) : 0,
            'encryptionEnabled' => $encryptionEnabled,
            'protectionMethods' => $protectionMethods,
            'protectionScope' => $protectionScope,
            'updatedAt' => $now,
            'createdAt' => (string)($record['createdAt'] ?? $now),
        ));
        $this->mutateStore('themes', function ($store) use ($themeId, $record) {
            $store[$themeId] = $record;
            return $store;
        }, array());

        return array('theme' => $this->themeDetail($themeId, $themes), 'updatedTheme' => $updatedTheme);
    }

    public function unpublish($themeId, array $input, ThemeService $themes)
    {
        if (strtoupper(trim((string)($input['confirm'] ?? ''))) !== 'ONAYLA') {
            throw new \RuntimeException(\mvc_i18n_label('ui_d3f38120966c3881'));
        }

        $theme = $this->themeFromList($themeId, $themes);
        if (!$theme || !empty($theme['platformTheme']) || !$this->isThemeOwner($themeId, $theme)) {
            throw new \RuntimeException(\mvc_i18n_label('ui_4b73535981aed6f0'));
        }

        $record = $this->themeMarket($themeId);
        if (empty($record['public'])) {
            return array('theme' => $this->themeDetail($themeId, $themes), 'public' => false);
        }

        $themes->updateCreatorTheme($themeId, array(
            'public' => false,
            '_preserve_shared' => true,
        ));

        $record['public'] = false;
        $record['updatedAt'] = date('c');
        $this->mutateStore('themes', function ($store) use ($themeId, $record) {
            $store[$themeId] = $record;
            return $store;
        }, array());

        return array(
            'theme' => $this->themeDetail($themeId, $themes),
            'public' => false,
            'message' => \mvc_i18n_label('ui_94c5282afc66b124'),
        );
    }

    public function acquire($themeId, ThemeService $themes)
    {
        $theme = $this->themeDetail($themeId, $themes);
        $market = isset($theme['marketplace']) ? (array)$theme['marketplace'] : array();
        if (!empty($market['owner']) || !empty($theme['platformTheme'])) return array('status' => 'owned', 'theme' => $theme);
        if (empty($market['public'])) throw new \RuntimeException(\mvc_i18n_label('ui_0b3732ba1d1ba4c2'));
        if (($market['pricing'] ?? 'free') === 'paid') {
            return array(
                'status' => 'payment_required',
                'paymentRequired' => true,
                'price' => (float)($market['effectivePrice'] ?? 0),
                'currency' => (string)($market['currency'] ?? 'TL'),
                'message' => \mvc_i18n_label('ui_120063e4439bb5f2'),
            );
        }
        $license = $this->createLicenseRecord($themeId, $theme, $this->domain, array(
            'type' => 'free',
            'note' => \mvc_i18n_label('ui_ad7eb37d7fe2e87f'),
            'days' => (int)($market['licenseDays'] ?? 365),
            'unlimited' => ((int)($market['licenseDays'] ?? 365) === 0),
        ));
        return array('status' => 'licensed', 'license' => $this->publicLicense($license));
    }

    public function requestPurchase($themeId, ThemeService $themes)
    {
        $theme = $this->themeDetail($themeId, $themes);
        $market = (array)($theme['marketplace'] ?? array());
        if (($market['pricing'] ?? 'free') !== 'paid') return $this->acquire($themeId, $themes);
        if (empty($market['public'])) throw new \RuntimeException(\mvc_i18n_label('ui_4f7f0eacbc1bbfa3'));
        $existing = $this->licenseForDomain($themeId, $this->domain);
        if ($existing && $this->licenseIsValid($existing)) return array('status' => 'licensed', 'license' => $this->publicLicense($existing));

        $requests = $this->mutateStore('purchase-requests', function ($rows) use ($themeId, $market) {
            $id = 'purchase_' . bin2hex(random_bytes(8));
            $rows[$id] = array(
                'id' => $id,
                'theme' => $themeId,
                'buyerDomain' => $this->domain,
                'buyer' => $this->identity(),
                'price' => (float)($market['effectivePrice'] ?? 0),
                'currency' => (string)($market['currency'] ?? 'TL'),
                'status' => 'pending_payment',
                'createdAt' => date('c'),
            );
            return $rows;
        }, array());
        $last = end($requests);
        return array('status' => 'payment_required', 'paymentRequired' => true, 'request' => $last, 'message' => \mvc_i18n_label('ui_e5915d2448db9630'));
    }

    public function sales($themeId, ThemeService $themes)
    {
        $this->assertOwner($themeId, $themes);
        $licenses = $this->readStore('licenses', array());
        $rows = array();
        foreach ($licenses as $license) {
            if (!is_array($license) || strcasecmp((string)($license['theme'] ?? ''), $themeId) !== 0) continue;
            $rows[] = $this->publicLicense($license, true);
        }
        usort($rows, function ($a, $b) { return strcmp((string)($b['createdAt'] ?? ''), (string)($a['createdAt'] ?? '')); });
        return array('sales' => $rows);
    }

    public function grantLicense($themeId, array $input, ThemeService $themes)
    {
        $theme = $this->themeDetail($themeId, $themes);
        if (empty($theme['marketplace']['owner'])) throw new \RuntimeException(\mvc_i18n_label('ui_a6c3e8627f4a54fc'));
        $domain = $this->normalizeDomain((string)($input['domain'] ?? ''));
        if ($domain === '') throw new \RuntimeException(\mvc_i18n_label('ui_f62f8c5bdf613c24'));
        $unlimited = !empty($input['unlimited']);
        $endAt = $unlimited ? null : $this->normalizeDate((string)($input['end_at'] ?? ''));
        if (!$unlimited && !$endAt) throw new \RuntimeException(\mvc_i18n_label('ui_fa0f7d9079963912'));
        $license = $this->createLicenseRecord($themeId, $theme, $domain, array(
            'type' => 'manual',
            'note' => trim((string)($input['note'] ?? '')),
            'unlimited' => $unlimited,
            'endAt' => $endAt,
            'startAt' => $this->normalizeDate((string)($input['start_at'] ?? '')) ?: date('c'),
        ));
        return array('license' => $this->publicLicense($license, true));
    }

    public function updateLicense($themeId, array $input, ThemeService $themes)
    {
        $this->assertOwner($themeId, $themes);
        $id = trim((string)($input['license_id'] ?? ''));
        if ($id === '') throw new \RuntimeException(\mvc_i18n_label('ui_308374794ba45194'));
        $updated = null;
        $this->mutateStore('licenses', function ($rows) use ($id, $themeId, $input, &$updated) {
            if (empty($rows[$id]) || !is_array($rows[$id]) || strcasecmp((string)($rows[$id]['theme'] ?? ''), $themeId) !== 0) throw new \RuntimeException(\mvc_i18n_label('ui_7cdb78ad81444522'));
            $row = $rows[$id];
            if (array_key_exists('domain', $input)) {
                $domain = $this->normalizeDomain((string)$input['domain']);
                if ($domain === '') throw new \RuntimeException(\mvc_i18n_label('ui_f62f8c5bdf613c24'));
                $row['domain'] = $domain;
            }
            $unlimited = !empty($input['unlimited']);
            $row['unlimited'] = $unlimited;
            $row['endAt'] = $unlimited ? null : ($this->normalizeDate((string)($input['end_at'] ?? '')) ?: $row['endAt']);
            $row['note'] = trim((string)($input['note'] ?? $row['note'] ?? ''));
            $row['status'] = in_array((string)($input['status'] ?? $row['status'] ?? 'active'), array('active','suspended','revoked','blocked'), true) ? (string)($input['status'] ?? $row['status']) : 'active';
            $row['updatedAt'] = date('c');
            $rows[$id] = $row;
            $updated = $row;
            return $rows;
        }, array());
        return array('license' => $this->publicLicense($updated, true));
    }

    public function deleteLicense($themeId, $licenseId, ThemeService $themes)
    {
        $this->assertOwner($themeId, $themes);
        $id = trim((string)$licenseId);
        $this->mutateStore('licenses', function ($rows) use ($id, $themeId) {
            if (!empty($rows[$id]) && strcasecmp((string)($rows[$id]['theme'] ?? ''), $themeId) === 0) unset($rows[$id]);
            return $rows;
        }, array());
        return array('deleted' => $id);
    }

    public function deleteLicenses($themeId, $licenseIds, ThemeService $themes)
    {
        $this->assertOwner($themeId, $themes);
        $ids = $this->idList($licenseIds, 'lic_');
        $deleted = array();
        $this->mutateStore('licenses', function ($rows) use ($ids, $themeId, &$deleted) {
            foreach ($ids as $id) {
                if (!empty($rows[$id]) && is_array($rows[$id]) && strcasecmp((string)($rows[$id]['theme'] ?? ''), $themeId) === 0) {
                    unset($rows[$id]); $deleted[] = $id;
                }
            }
            return $rows;
        }, array());
        return array('deleted' => $deleted, 'count' => count($deleted));
    }

    public function renew($themeId, ThemeService $themes)
    {
        $theme = $this->themeDetail($themeId, $themes);
        $license = $this->licenseForDomain($themeId, $this->domain);
        if (!$license) throw new \RuntimeException(\mvc_i18n_label('ui_15cc6552fb3032e7'));
        if (!empty($license['unlimited'])) throw new \RuntimeException(\mvc_i18n_label('ui_e939919a49cd0d18'));
        $market = (array)($theme['marketplace'] ?? array());
        $days = max(1, (int)($market['licenseDays'] ?? 365));
        if (($market['pricing'] ?? 'free') === 'free') {
            $updated = null;
            $this->mutateStore('licenses', function ($rows) use ($license, $days, &$updated) {
                $row = $rows[$license['id']];
                $base = strtotime((string)($row['endAt'] ?? ''));
                if (!$base || $base < time()) $base = time();
                $row['endAt'] = date('c', strtotime('+' . $days . ' days', $base));
                $row['renewalRequestedAt'] = null;
                $row['updatedAt'] = date('c');
                $rows[$license['id']] = $row;
                $updated = $row;
                return $rows;
            }, array());
            return array('status' => 'renewed', 'license' => $this->publicLicense($updated));
        }
        $this->mutateStore('licenses', function ($rows) use ($license) {
            $rows[$license['id']]['renewalRequestedAt'] = date('c');
            $rows[$license['id']]['updatedAt'] = date('c');
            return $rows;
        }, array());
        return array(
            'status' => 'renewal_payment_required',
            'paymentRequired' => true,
            'price' => (float)($market['effectivePrice'] ?? 0),
            'currency' => (string)($market['currency'] ?? 'TL'),
            'message' => \mvc_i18n_label('ui_2f79f795f662b743'),
        );
    }

    public function transfer($themeId, $newDomain, ThemeService $themes)
    {
        $theme = $this->themeDetail($themeId, $themes);
        $market = (array)($theme['marketplace'] ?? array());
        if (empty($market['transferable'])) throw new \RuntimeException(\mvc_i18n_label('ui_50feb39edbc7d509'));
        $license = $this->licenseForDomain($themeId, $this->domain);
        if (!$license || !$this->licenseIsValid($license)) throw new \RuntimeException(\mvc_i18n_label('ui_06d26a8b242d660d'));
        $target = $this->normalizeDomain($newDomain);
        if ($target === '' || strcasecmp($target, $this->domain) === 0) throw new \RuntimeException(\mvc_i18n_label('ui_fa4f3f9fd9741c11'));
        $updated = null;
        $this->mutateStore('licenses', function ($rows) use ($license, $target, &$updated) {
            $row = $rows[$license['id']];
            $history = isset($row['transfers']) && is_array($row['transfers']) ? $row['transfers'] : array();
            $history[] = array('from' => $row['domain'], 'to' => $target, 'at' => date('c'));
            $row['transfers'] = $history;
            $row['domain'] = $target;
            $row['updatedAt'] = date('c');
            $rows[$license['id']] = $row;
            $updated = $row;
            return $rows;
        }, array());
        return array('license' => $this->publicLicense($updated));
    }

    public function releases($themeId, ThemeService $themes)
    {
        $theme = $this->themeDetail($themeId, $themes);
        $market = (array)($theme['marketplace'] ?? array());
        $allowed = !empty($market['owner']) || !empty($market['licensed']) || (($market['pricing'] ?? '') === 'free' && !empty($market['public']));
        if (!$allowed) throw new \RuntimeException(\mvc_i18n_label('ui_e9aa9bf110449896'));
        $store = $this->readStore('releases', array());
        $rows = isset($store[$themeId]) && is_array($store[$themeId]) ? $store[$themeId] : array();
        usort($rows, function ($a, $b) { return strcmp((string)($b['createdAt'] ?? ''), (string)($a['createdAt'] ?? '')); });
        foreach ($rows as &$row) unset($row['packagePath']);
        unset($row);
        return array('releases' => $rows);
    }

    public function publishRelease($themeId, array $input, array $files, ThemeService $themes)
    {
        $this->assertOwner($themeId, $themes);
        $version = trim((string)($input['version'] ?? ''));
        $title = trim((string)($input['title'] ?? ''));
        $description = trim((string)($input['description'] ?? ''));
        if ($version === '' || $title === '') throw new \RuntimeException(\mvc_i18n_label('ui_5a63eee3e25325ed'));
        $useCurrent = !empty($input['use_current']);
        $packagePath = '';
        $manifest = array();

        if ($useCurrent) {
            $themes->syncPublishedTheme($themeId);
        } else {
            $upload = isset($files['release_zip']) && is_array($files['release_zip']) ? $files['release_zip'] : array();
            if ((int)($upload['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK || empty($upload['tmp_name']) || !is_uploaded_file((string)$upload['tmp_name'])) {
                throw new \RuntimeException(\mvc_i18n_label('ui_f0744cc77a028419'));
            }
            if (strtolower((string)pathinfo((string)($upload['name'] ?? ''), PATHINFO_EXTENSION)) !== 'zip') throw new \RuntimeException(\mvc_i18n_label('ui_2b5e9168995b0ac0'));
            if ((int)($upload['size'] ?? 0) > 30 * 1024 * 1024) throw new \RuntimeException(\mvc_i18n_label('ui_e775fe3c4728e277'));
            $releaseGuard = new ZipGuard();
            $releaseGuard->inspect((string)$upload['tmp_name'], array('php', 'tpl', 'css', 'js', 'json', 'xml', 'yml', 'yaml', 'png', 'jpg', 'jpeg', 'webp', 'gif', 'avif', 'svg', 'ico', 'woff', 'woff2', 'ttf', 'otf', 'eot', 'txt', 'md'), true);
            $dir = PrivateStorage::ensure('workspace/marketplace/releases/' . $themeId . '/' . preg_replace('/[^A-Za-z0-9._-]+/', '-', $version));
            $packagePath = $dir . '/package-' . bin2hex(random_bytes(4)) . '.zip';
            if (!@copy((string)$upload['tmp_name'], $packagePath)) throw new \RuntimeException(\mvc_i18n_label('ui_80197506b15f6773'));
            $manifestRaw = trim((string)($input['manifest_json'] ?? ''));
            if ($manifestRaw !== '') {
                $manifest = json_decode($manifestRaw, true);
                if (!is_array($manifest)) { @unlink($packagePath); throw new \RuntimeException(\mvc_i18n_label('ui_048bd53f15bc8a13')); }
            }
        }

        $release = array(
            'id' => 'release_' . bin2hex(random_bytes(8)),
            'theme' => $themeId,
            'version' => $version,
            'title' => $title,
            'description' => $description,
            'sourceMode' => $useCurrent ? 'current' : 'zip',
            'packagePath' => $packagePath,
            'manifest' => $manifest,
            'createdAt' => date('c'),
            'ownerDomain' => $this->domain,
        );
        $this->mutateStore('releases', function ($store) use ($themeId, $release) {
            if (!isset($store[$themeId]) || !is_array($store[$themeId])) $store[$themeId] = array();
            $store[$themeId][] = $release;
            return $store;
        }, array());
        $public = $release; unset($public['packagePath']);
        return array('release' => $public);
    }

    public function deleteReleases($themeId, $releaseIds, ThemeService $themes)
    {
        $this->assertOwner($themeId, $themes);
        $ids = $this->idList($releaseIds, 'release_');
        $deleted = array();
        $this->mutateStore('releases', function ($store) use ($themeId, $ids, &$deleted) {
            $rows = isset($store[$themeId]) && is_array($store[$themeId]) ? $store[$themeId] : array();
            $kept = array();
            foreach ($rows as $row) {
                $id = is_array($row) ? (string)($row['id'] ?? '') : '';
                if ($id !== '' && in_array($id, $ids, true)) {
                    if (!empty($row['packagePath']) && is_file((string)$row['packagePath'])) @unlink((string)$row['packagePath']);
                    $deleted[] = $id; continue;
                }
                $kept[] = $row;
            }
            $store[$themeId] = $kept;
            return $store;
        }, array());
        return array('deleted' => $deleted, 'count' => count($deleted));
    }

    public function copyrightReport($themeId, array $input, ThemeService $themes)
    {
        $theme = $this->themeDetail($themeId, $themes);
        $market = (array)($theme['marketplace'] ?? array());
        if (!empty($theme['platformTheme']) || empty($market['public']) || ($market['pricing'] ?? 'free') !== 'free') {
            throw new \RuntimeException(\mvc_i18n_label('ui_a592db472ed5a6c6'));
        }
        if (!empty($market['owner'])) throw new \RuntimeException(\mvc_i18n_label('ui_364fc402e4daf470'));

        $reason = strtolower(trim((string)($input['reason'] ?? 'copyright')));
        if (!in_array($reason, array('copyright','unauthorized_share','copied_theme','other'), true)) $reason = 'other';
        $detail = trim((string)($input['detail'] ?? ''));
        if ($detail === '') throw new \RuntimeException(\mvc_i18n_label('ui_37d9cd9eddddbd65'));
        if (function_exists('mb_substr')) $detail = mb_substr($detail, 0, 1500, 'UTF-8');
        else $detail = substr($detail, 0, 1500);

        $reporter = $this->identity();
        $now = date('c');
        $existing = $this->readStore('copyright-reports', array());
        foreach ($existing as $row) {
            if (!is_array($row)) continue;
            if (strcasecmp((string)($row['theme'] ?? ''), (string)$themeId) !== 0) continue;
            if (strcasecmp((string)($row['reporter']['domain'] ?? ''), $this->domain) !== 0) continue;
            $created = strtotime((string)($row['createdAt'] ?? ''));
            if (($row['status'] ?? 'open') === 'open' && $created && $created > time() - 86400) {
                throw new \RuntimeException(\mvc_i18n_label('ui_4819a191f15b20ea'));
            }
        }

        $report = array(
            'id' => 'copy_' . bin2hex(random_bytes(9)),
            'theme' => $themeId,
            'themeName' => (string)($theme['name'] ?? $themeId),
            'ownerDomain' => (string)($theme['ownerDomain'] ?? $market['ownerDomain'] ?? ''),
            'reporter' => $reporter,
            'reason' => $reason,
            'detail' => $detail,
            'status' => 'open',
            'createdAt' => $now,
            'updatedAt' => $now,
        );
        $this->mutateStore('copyright-reports', function ($rows) use ($report) { $rows[$report['id']] = $report; return $rows; }, array());
        return array('reported' => true, 'reportId' => $report['id']);
    }

    public function integrityEvents($themeId, ThemeService $themes)
    {
        $this->assertOwner($themeId, $themes);
        $store = $this->readStore('integrity-events', array());
        $rows = isset($store[$themeId]) && is_array($store[$themeId]) ? $store[$themeId] : array();
        foreach ($rows as $index => &$row) {
            if (!is_array($row)) $row = array();
            if (empty($row['id'])) $row['id'] = $this->integrityEventId($row, $index);
        }
        unset($row);
        usort($rows, function ($a, $b) { return strcmp((string)($b['createdAt'] ?? ''), (string)($a['createdAt'] ?? '')); });
        return array('events' => $rows, 'blocks' => $this->blocksForTheme($themeId));
    }

    public function deleteIntegrityEvents($themeId, $eventIds, ThemeService $themes)
    {
        $this->assertOwner($themeId, $themes);
        $ids = $this->idList($eventIds, 'event_');
        $deleted = array();
        $this->mutateStore('integrity-events', function ($store) use ($themeId, $ids, &$deleted) {
            $rows = isset($store[$themeId]) && is_array($store[$themeId]) ? $store[$themeId] : array();
            $kept = array();
            foreach ($rows as $index => $row) {
                if (!is_array($row)) $row = array();
                $id = (string)($row['id'] ?? $this->integrityEventId($row, $index));
                if (in_array($id, $ids, true)) { $deleted[] = $id; continue; }
                $kept[] = $row;
            }
            $store[$themeId] = $kept;
            return $store;
        }, array());
        return array('deleted' => $deleted, 'count' => count($deleted));
    }

    public function blockTarget($themeId, array $input, ThemeService $themes)
    {
        $this->assertOwner($themeId, $themes);
        $domain = $this->normalizeDomain((string)($input['domain'] ?? ''));
        $ip = trim((string)($input['ip'] ?? ''));
        if ($ip !== '' && !filter_var($ip, FILTER_VALIDATE_IP)) throw new \RuntimeException(\mvc_i18n_label('ui_a81af36821382b7f'));
        if ($domain === '' && $ip === '') throw new \RuntimeException(\mvc_i18n_label('ui_c18fe3c86f9199b8'));

        $reason = trim((string)($input['reason'] ?? ''));
        $block = null;
        $ownerDomain = $this->domain;
        $this->mutateStore('blocks', function ($store) use ($themeId, $domain, $ip, $reason, $ownerDomain, &$block) {
            if (!isset($store[$themeId]) || !is_array($store[$themeId])) $store[$themeId] = array();
            foreach ($store[$themeId] as $index => $row) {
                if (!is_array($row)) continue;
                $sameDomain = $domain !== '' && strcasecmp($this->normalizeDomain((string)($row['domain'] ?? '')), $domain) === 0;
                $sameIp = $ip !== '' && trim((string)($row['ip'] ?? '')) === $ip;
                if (!$sameDomain && !$sameIp) continue;
                $row['domain'] = $domain !== '' ? $domain : (string)($row['domain'] ?? '');
                $row['ip'] = $ip !== '' ? $ip : (string)($row['ip'] ?? '');
                $row['reason'] = $reason !== '' ? $reason : (string)($row['reason'] ?? '');
                $row['ownerDomain'] = $ownerDomain;
                $row['enforce'] = true;
                $row['manual'] = true;
                $row['updatedAt'] = date('c');
                if (empty($row['id'])) $row['id'] = 'block_' . bin2hex(random_bytes(7));
                if (empty($row['createdAt'])) $row['createdAt'] = $row['updatedAt'];
                $store[$themeId][$index] = $row;
                $block = $row;
                return $store;
            }
            $block = array(
                'id' => 'block_' . bin2hex(random_bytes(7)),
                'theme' => $themeId,
                'ownerDomain' => $ownerDomain,
                'domain' => $domain,
                'ip' => $ip,
                'reason' => $reason,
                'enforce' => true,
                'manual' => true,
                'createdAt' => date('c'),
                'updatedAt' => date('c'),
            );
            $store[$themeId][] = $block;
            return $store;
        }, array());
        if ($domain !== '') {
            $this->mutateStore('licenses', function ($rows) use ($themeId, $domain, $block) {
                foreach ($rows as $id => $row) {
                    if (!is_array($row)) continue;
                    if (strcasecmp((string)($row['theme'] ?? ''), $themeId) !== 0 || strcasecmp((string)($row['domain'] ?? ''), $domain) !== 0) continue;
                    if (($row['status'] ?? 'active') === 'active') {
                        $row['status'] = 'blocked';
                        $row['blockedByThemeBlockId'] = $block['id'];
                        $row['updatedAt'] = date('c');
                        $rows[$id] = $row;
                    }
                }
                return $rows;
            }, array());
        }
        return array('block' => $block);
    }

    public function unblockTargets($themeId, $blockIds, ThemeService $themes)
    {
        $this->assertOwner($themeId, $themes);
        $ids = $this->idList($blockIds, 'block_');
        $removed = array();
        $this->mutateStore('blocks', function ($store) use ($themeId, $ids, &$removed) {
            $rows = isset($store[$themeId]) && is_array($store[$themeId]) ? $store[$themeId] : array();
            $kept = array();
            foreach ($rows as $row) {
                $id = is_array($row) ? (string)($row['id'] ?? '') : '';
                if ($id !== '' && in_array($id, $ids, true)) { $removed[] = $id; continue; }
                $kept[] = $row;
            }
            $store[$themeId] = $kept;
            return $store;
        }, array());
        if ($removed) {
            $this->mutateStore('licenses', function ($rows) use ($removed) {
                foreach ($rows as $id => $row) {
                    if (!is_array($row)) continue;
                    if (($row['status'] ?? '') !== 'blocked') continue;
                    if (!in_array((string)($row['blockedByThemeBlockId'] ?? ''), $removed, true)) continue;
                    $row['status'] = 'active'; unset($row['blockedByThemeBlockId']); $row['updatedAt'] = date('c'); $rows[$id] = $row;
                }
                return $rows;
            }, array());
        }
        return array('removed' => $removed, 'count' => count($removed));
    }

    public function canDownload($themeId, ThemeService $themes)
    {
        $theme = $this->themeFromList($themeId, $themes);
        if (!$theme) return false;
        if (!empty($theme['platformTheme']) || $this->isThemeOwner($themeId, $theme)) return true;
        $market = $this->themeMarket($themeId);
        if (!empty($market['public']) && strtolower((string)($market['pricing'] ?? 'free')) === 'free') return true;
        $license = $this->licenseForDomain($themeId, $this->domain);
        return $license ? $this->licenseIsValid($license) : false;
    }

    public function downloadTheme($themeId, ThemeService $themes)
    {
        $theme = $this->themeFromList($themeId, $themes);
        if (!$theme) throw new \RuntimeException(\mvc_i18n_label('ui_dc8c0592f1f36fe8'));
        if (!empty($theme['platformTheme']) || $this->isThemeOwner($themeId, $theme)) {
            return $themes->exportZip($themeId);
        }

        $market = $this->themeMarket($themeId);
        $license = $this->licenseForDomain($themeId, $this->domain);
        if ((!$license || !$this->licenseIsValid($license))
            && !empty($market['public'])
            && strtolower((string)($market['pricing'] ?? 'free')) === 'free') {
            $detail = $this->themeDetail($themeId, $themes);
            $license = $this->createLicenseRecord($themeId, $detail, $this->domain, array(
                'type' => 'free',
                'note' => \mvc_i18n_label('ui_de2996ac29849ee2'),
                'days' => (int)($detail['marketplace']['licenseDays'] ?? 0),
                'unlimited' => ((int)($detail['marketplace']['licenseDays'] ?? 0) === 0),
            ));
        }
        if (!$license || !$this->licenseIsValid($license)) throw new \RuntimeException(\mvc_i18n_label('ui_5bab44f1b0086725'));
        return (new ThemeProtectionService($this->domain))->exportManagedZip($themeId, $themes);
    }

    public function removePreview($themeId, $mode, $expected, ThemeService $themes)
    {
        try { $this->assertOwner($themeId, $themes); }
        catch (\RuntimeException $error) { throw new \RuntimeException($error->getMessage(), 403); }
        return $themes->removeCreatorPreview($themeId, $mode, $expected);
    }

    private function assertOwner($themeId, ThemeService $themes)
    {
        $theme = $this->themeFromList($themeId, $themes);
        if (!$theme || !empty($theme['platformTheme']) || !$this->isThemeOwner($themeId, $theme)) {
            throw new \RuntimeException('Tema sahibi yetkisi gereklidir.');
        }
        return $theme;
    }

    private function isThemeOwner($themeId, array $theme = array())
    {
        $record = $this->themeMarket($themeId);
        $recordOwner = $this->normalizeDomain((string)($record['ownerDomain'] ?? ''));
        if (!empty($record) && $recordOwner !== '') {
            return strcasecmp($recordOwner, $this->domain) === 0;
        }
        $themeOwner = $this->normalizeDomain((string)($theme['ownerDomain'] ?? ''));
        return !empty($theme['canManage'])
            && empty($theme['platformTheme'])
            && ($themeOwner === '' || strcasecmp($themeOwner, $this->domain) === 0);
    }

    private function themeFromList($themeId, ThemeService $themes)
    {
        $themeId = PathGuard::sanitizeSlug((string)$themeId, '');
        if ($themeId === '') return null;
        $payload = $themes->listThemes();
        foreach ((array)($payload['themes'] ?? array()) as $theme) {
            if (is_array($theme) && strcasecmp((string)($theme['id'] ?? ''), $themeId) === 0) return $theme;
        }
        return null;
    }

    private function themeMarket($themeId)
    {
        $store = $this->readStore('themes', array());
        return isset($store[$themeId]) && is_array($store[$themeId]) ? $store[$themeId] : array();
    }

    private function createLicenseRecord($themeId, array $theme, $domain, array $options)
    {
        $domain = $this->normalizeDomain($domain);
        if ($domain === '') throw new \RuntimeException(\mvc_i18n_label('ui_3036c3de758ffb19'));
        $market = (array)($theme['marketplace'] ?? array());
        $existing = $this->licenseForDomain($themeId, $domain);
        if ($existing && $this->licenseIsValid($existing)) return $existing;
        $startAt = (string)($options['startAt'] ?? date('c'));
        $unlimited = !empty($options['unlimited']);
        $days = max(0, (int)($options['days'] ?? $market['licenseDays'] ?? 365));
        $endAt = $unlimited ? null : ((string)($options['endAt'] ?? '') !== '' ? (string)$options['endAt'] : date('c', strtotime('+' . max(1, $days) . ' days', strtotime($startAt))));
        $license = array(
            'id' => 'lic_' . bin2hex(random_bytes(10)),
            'theme' => $themeId,
            'ownerDomain' => (string)($theme['ownerDomain'] ?? $market['ownerDomain'] ?? ''),
            'domain' => $domain,
            'buyer' => $domain === $this->domain ? $this->identity() : array('domain' => $domain),
            'startAt' => $startAt,
            'endAt' => $endAt,
            'unlimited' => $unlimited,
            'status' => 'active',
            'type' => (string)($options['type'] ?? 'manual'),
            'note' => (string)($options['note'] ?? ''),
            'price' => (float)($market['effectivePrice'] ?? 0),
            'currency' => (string)($market['currency'] ?? 'TL'),
            'version' => (string)($theme['version'] ?? '1.0.0'),
            'transfers' => array(),
            'createdAt' => date('c'),
            'updatedAt' => date('c'),
        );
        $this->mutateStore('licenses', function ($rows) use ($license) { $rows[$license['id']] = $license; return $rows; }, array());
        return $license;
    }

    private function licenseForDomain($themeId, $domain, array $rows = null)
    {
        if ($rows === null) $rows = $this->readStore('licenses', array());
        $best = null;
        foreach ($rows as $row) {
            if (!is_array($row)) continue;
            if (strcasecmp((string)($row['theme'] ?? ''), (string)$themeId) !== 0) continue;
            if (strcasecmp((string)($row['domain'] ?? ''), (string)$domain) !== 0) continue;
            if ($best === null || strcmp((string)($row['updatedAt'] ?? ''), (string)($best['updatedAt'] ?? '')) > 0) $best = $row;
        }
        return $best;
    }

    private function licenseIsValid(array $license)
    {
        if (($license['status'] ?? 'active') !== 'active') return false;
        $start = strtotime((string)($license['startAt'] ?? ''));
        if ($start && $start > time()) return false;
        if (!empty($license['unlimited'])) return true;
        $end = strtotime((string)($license['endAt'] ?? ''));
        return $end && $end >= time();
    }

    private function publicLicense(array $license, $ownerView = false)
    {
        $row = array(
            'id' => (string)($license['id'] ?? ''),
            'theme' => (string)($license['theme'] ?? ''),
            'domain' => (string)($license['domain'] ?? ''),
            'startAt' => $license['startAt'] ?? null,
            'endAt' => $license['endAt'] ?? null,
            'unlimited' => !empty($license['unlimited']),
            'status' => (string)($license['status'] ?? 'active'),
            'type' => (string)($license['type'] ?? ''),
            'version' => (string)($license['version'] ?? ''),
            'transferable' => isset($license['transferable']) ? (bool)$license['transferable'] : null,
            'transfers' => isset($license['transfers']) && is_array($license['transfers']) ? $license['transfers'] : array(),
            'renewalRequestedAt' => $license['renewalRequestedAt'] ?? null,
            'createdAt' => $license['createdAt'] ?? null,
            'updatedAt' => $license['updatedAt'] ?? null,
            'valid' => $this->licenseIsValid($license),
        );
        if ($ownerView) {
            $row['buyer'] = isset($license['buyer']) && is_array($license['buyer']) ? $license['buyer'] : array();
            $row['note'] = (string)($license['note'] ?? '');
            $row['price'] = (float)($license['price'] ?? 0);
            $row['currency'] = (string)($license['currency'] ?? 'TL');
        }
        return $row;
    }

    private function latestRelease(array $rows)
    {
        if (!$rows) return null;
        usort($rows, function ($a, $b) { return strcmp((string)($b['createdAt'] ?? ''), (string)($a['createdAt'] ?? '')); });
        $row = $rows[0];
        unset($row['packagePath']);
        return $row;
    }

    private function blocksForTheme($themeId)
    {
        $store = $this->readStore('blocks', array());
        $rows = isset($store[$themeId]) && is_array($store[$themeId]) ? array_values($store[$themeId]) : array();
        usort($rows, function ($a, $b) {
            return strcmp((string)($b['updatedAt'] ?? $b['createdAt'] ?? ''), (string)($a['updatedAt'] ?? $a['createdAt'] ?? ''));
        });
        return $rows;
    }

    private function idList($value, $prefix = '')
    {
        if (is_string($value)) {
            $decoded = json_decode($value, true);
            $value = is_array($decoded) ? $decoded : preg_split('/\s*,\s*/', $value, -1, PREG_SPLIT_NO_EMPTY);
        }
        if (!is_array($value)) $value = array();
        $out = array();
        foreach ($value as $id) {
            $id = trim((string)$id);
            if ($id === '' || ($prefix !== '' && strpos($id, $prefix) !== 0)) continue;
            if (preg_match('/^[A-Za-z0-9_-]{4,100}$/', $id) && !in_array($id, $out, true)) $out[] = $id;
        }
        return array_slice($out, 0, 500);
    }

    private function integrityEventId(array $row, $index)
    {
        return 'event_' . substr(hash('sha256', json_encode($row, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '|' . (int)$index), 0, 20);
    }

    private function identity()
    {
        return array(
            'id' => isset($this->account['id']) ? (int)$this->account['id'] : 0,
            'username' => (string)($this->account['username'] ?? $this->account['name'] ?? $this->account['realname'] ?? ''),
            'email' => (string)($this->account['email'] ?? ''),
            'domain' => $this->domain,
        );
    }

    private function normalizeDomain($domain)
    {
        $domain = strtolower(trim((string)$domain));
        $domain = preg_replace('~^https?://~i', '', $domain);
        $domain = preg_replace('~/.*$~', '', $domain);
        $domain = preg_replace('~:\d+$~', '', $domain);
        $domain = preg_replace('~^www\.~', '', $domain);
        return preg_match('/^[a-z0-9.-]+$/', $domain) ? $domain : '';
    }

    private function normalizeDate($value)
    {
        $value = trim((string)$value);
        if ($value === '') return null;
        $ts = strtotime($value);
        return $ts ? date('c', $ts) : null;
    }

    private function stringList($value, array $allowed)
    {
        if (!is_array($value)) $value = preg_split('/\s*,\s*/', (string)$value, -1, PREG_SPLIT_NO_EMPTY);
        $out = array();
        foreach ($value as $item) {
            $item = strtolower(trim((string)$item));
            if (in_array($item, $allowed, true) && !in_array($item, $out, true)) $out[] = $item;
        }
        return $out;
    }

    private function storePath($name)
    {
        return PrivateStorage::path('workspace/marketplace/' . preg_replace('/[^a-z0-9._-]+/i', '-', (string)$name) . '.json');
    }

    private function readStore($name, $default)
    {
        $path = $this->storePath($name);
        if (!is_file($path)) return $default;
        $data = json_decode((string)@file_get_contents($path), true);
        return is_array($data) ? $data : $default;
    }

    private function mutateStore($name, callable $callback, $default)
    {
        $dir = PrivateStorage::ensure('workspace/marketplace');
        $path = $this->storePath($name);
        $lockPath = $dir . '/.' . basename($path) . '.lock';
        $lock = @fopen($lockPath, 'c+');
        if (!is_resource($lock) || !@flock($lock, LOCK_EX)) {
            if (is_resource($lock)) @fclose($lock);
            throw new \RuntimeException(\mvc_i18n_label('ui_61b5858bd8d4ffba'));
        }
        try {
            $current = $this->readStore($name, $default);
            $next = call_user_func($callback, $current);
            if (!is_array($next)) $next = $current;
            $json = json_encode($next, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            if ($json === false) throw new \RuntimeException(\mvc_i18n_label('ui_952ae66e888f9e51'));
            $tmp = $path . '.tmp-' . getmypid() . '-' . bin2hex(random_bytes(3));
            if (@file_put_contents($tmp, $json, LOCK_EX) === false) throw new \RuntimeException(\mvc_i18n_label('ui_805e3b2433a13ade'));
            @chmod($tmp, 0660);
            if (!@rename($tmp, $path)) { @unlink($tmp); throw new \RuntimeException(\mvc_i18n_label('ui_c14901dfaa578402')); }
            return $next;
        } finally {
            @flock($lock, LOCK_UN);
            @fclose($lock);
        }
    }
}
