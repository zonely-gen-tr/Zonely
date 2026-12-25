<?php
namespace Zonely\MVC\Workspace\Services;
require_once __DIR__.'/../../I18n/Runtime.php';


use Zonely\MVC\Workspace\Core\Runtime;
use Zonely\MVC\Workspace\Security\PathGuard;
use Zonely\MVC\Workspace\Security\PrivateStorage;

final class ThemeProtectionService
{
    private $domain;

    public function __construct($domain = '')
    {
        $this->domain = $this->normalizeDomain($domain !== '' ? $domain : Runtime::domain());
    }

    public static function runtimePolicy($themeId, $domain = '')
    {
        return (new self($domain))->policy($themeId);
    }

    public function policy($themeId)
    {
        $themeId = PathGuard::sanitizeSlug((string)$themeId, '');
        $empty = array(
            'theme' => $themeId, 'domain' => $this->domain, 'public' => false, 'pricing' => 'free',
            'owner' => false, 'ownerDomain' => '', 'licensed' => false, 'authorized' => true,
            'encryptionEnabled' => false, 'methods' => array(), 'protectedDelivery' => false,
            'licenseId' => '', 'fingerprint' => '', 'scope' => 'creator', 'blocked' => false
        );
        if ($themeId === '') return $empty;

        $themes = $this->readStore('themes', array());
        $meta = isset($themes[$themeId]) && is_array($themes[$themeId]) ? $themes[$themeId] : array();
        if (!$meta) return $empty;

        $ownerDomain = $this->normalizeDomain((string)($meta['ownerDomain'] ?? ''));
        $isOwner = $ownerDomain !== '' && strcasecmp($ownerDomain, $this->domain) === 0;
        $public = !empty($meta['public']);
        $pricing = strtolower((string)($meta['pricing'] ?? 'free')) === 'paid' ? 'paid' : 'free';
        $methods = $this->normalizeMethods($meta['protectionMethods'] ?? array());
        if ($public && !$methods) $methods = array('minify', 'fingerprint');
        $encryptionEnabled = $public && !empty($meta['encryptionEnabled']);
        if (!$encryptionEnabled) {
            $methods = array_values(array_diff($methods, array('js_obfuscate','css_loader')));
        } elseif (!in_array('js_obfuscate', $methods, true) && !in_array('css_loader', $methods, true)) {
            $methods[] = 'js_obfuscate';
            $methods[] = 'css_loader';
        }

        $scopeRaw = strtolower(trim((string)($meta['protectionScope'] ?? '')));
        $scope = in_array($scopeRaw, array('theme','creator'), true)
            ? $scopeRaw
            : ($encryptionEnabled ? 'theme' : 'creator');

        $license = $this->licenseForDomain($themeId, $this->domain);
        $blocked = !$isOwner && $this->isBlocked($themeId, $ownerDomain, $this->domain, $this->requestIp());
        $licensed = !$blocked && $license ? $this->licenseIsValid($license) : false;
        $authorized = !$blocked && ($isOwner || !$public || $licensed);
        $protectedDelivery = !$blocked && !$isOwner && $public && $licensed;
        $licenseId = $licensed ? (string)($license['id'] ?? '') : '';
        $fingerprint = $protectedDelivery ? $this->fingerprint($themeId, $this->domain, $licenseId) : '';

        return array_merge($empty, array(
            'public' => $public,
            'pricing' => $pricing,
            'owner' => $isOwner,
            'ownerDomain' => $ownerDomain,
            'licensed' => $licensed,
            'authorized' => $authorized,
            'encryptionEnabled' => $encryptionEnabled,
            'methods' => $methods,
            'protectedDelivery' => $protectedDelivery,
            'licenseId' => $licenseId,
            'fingerprint' => $fingerprint,
            'scope' => $scope,
            'blocked' => $blocked,
        ));
    }

    public static function recordHostMismatch($themeId, $licensedDomain, $licenseId, $attemptedHost = '', $attemptedProtocol = '', $requestIp = '')
    {
        return (new self($licensedDomain))->recordHostMismatchInternal($themeId, $licenseId, $attemptedHost, $attemptedProtocol, $requestIp);
    }

    private function recordHostMismatchInternal($themeId, $licenseId, $attemptedHost, $attemptedProtocol, $requestIp)
    {
        $themeId = PathGuard::sanitizeSlug((string)$themeId, '');
        $licenseId = preg_replace('/[^A-Za-z0-9_-]/', '', (string)$licenseId);
        if ($themeId === '' || $licenseId === '' || $this->domain === '') return array('recorded'=>false);

        $themes = $this->readStore('themes', array());
        $meta = isset($themes[$themeId]) && is_array($themes[$themeId]) ? $themes[$themeId] : array();
        if (!$meta || empty($meta['public']) || empty($meta['encryptionEnabled'])) return array('recorded'=>false);
        $ownerDomain = $this->normalizeDomain((string)($meta['ownerDomain'] ?? ''));
        if ($ownerDomain === '' || strcasecmp($ownerDomain, $this->domain) === 0) return array('recorded'=>false);

        $license = null;
        foreach ($this->readStore('licenses', array()) as $row) {
            if (!is_array($row)) continue;
            if (!hash_equals((string)($row['id'] ?? ''), $licenseId)) continue;
            if (strcasecmp((string)($row['theme'] ?? ''), $themeId) !== 0) continue;
            if (strcasecmp($this->normalizeDomain((string)($row['domain'] ?? '')), $this->domain) !== 0) continue;
            $license = $row; break;
        }
        if (!$license) return array('recorded'=>false);

        $attemptedProtocol = strtolower(trim((string)$attemptedProtocol));
        $attemptedHostRaw = strtolower(trim((string)$attemptedHost));
        $attemptedHost = $this->normalizeDomain($attemptedHostRaw);
        if ($attemptedProtocol === 'file:' || $attemptedProtocol === 'file') $attemptedHost = 'local-file';
        if ($attemptedHost === '') {
            if (in_array($attemptedHostRaw, array('localhost','local-file','unknown','null'), true)) $attemptedHost = $attemptedHostRaw;
            else $attemptedHost = 'unknown';
        }
        if ($attemptedHost !== 'local-file' && $attemptedHost !== 'unknown' && strcasecmp($attemptedHost, $this->domain) === 0) {
            return array('recorded'=>false);
        }

        $ip = trim((string)$requestIp);
        if ($ip !== '' && !filter_var($ip, FILTER_VALIDATE_IP)) $ip = '';
        $now = date('c');
        $blockId = 'block_auto_' . substr(hash('sha256', $themeId . '|' . $licenseId . '|' . $this->domain . '|host-mismatch'), 0, 22);
        $reason = \mvc_i18n_label('ui_1c1b58f237e6195c') . ($attemptedHost === 'local-file' ? 'yerel dosyada' : $attemptedHost . \mvc_i18n_label('ui_a7d5bf73186c9ee4')) . \mvc_i18n_label('ui_f1d0f66ed0dec0e4');
        $record = null;
        $this->mutateStore('blocks', function ($store) use ($themeId, $blockId, $ownerDomain, $licenseId, $attemptedHost, $attemptedProtocol, $ip, $reason, $now, &$record) {
            if (!isset($store[$themeId]) || !is_array($store[$themeId])) $store[$themeId] = array();
            foreach ($store[$themeId] as $index => $row) {
                if (!is_array($row) || (string)($row['id'] ?? '') !== $blockId) continue;
                $row['reason'] = $reason;
                $row['attemptedHost'] = $attemptedHost;
                $row['attemptedProtocol'] = $attemptedProtocol;
                $row['detectedRequestIp'] = $ip;
                $row['updatedAt'] = $now;
                $row['lastDetectedAt'] = $now;
                $row['hits'] = max(1, (int)($row['hits'] ?? 1)) + 1;
                $row['automatic'] = true;
                $row['enforce'] = false;
                $store[$themeId][$index] = $row;
                $record = $row;
                return $store;
            }
            $record = array(
                'id' => $blockId,
                'theme' => $themeId,
                'ownerDomain' => $ownerDomain,
                'domain' => $this->domain,
                'ip' => '',
                'reason' => $reason,
                'automatic' => true,
                'enforce' => false,
                'event' => 'protected-host-mismatch',
                'licenseId' => $licenseId,
                'attemptedHost' => $attemptedHost,
                'attemptedProtocol' => $attemptedProtocol,
                'detectedRequestIp' => $ip,
                'hits' => 1,
                'createdAt' => $now,
                'updatedAt' => $now,
                'lastDetectedAt' => $now,
            );
            $store[$themeId][] = $record;
            return $store;
        }, array());

        $eventId = 'event_auto_' . substr(hash('sha256', $themeId . '|' . $licenseId . '|host-mismatch'), 0, 22);
        $this->mutateStore('integrity-events', function ($store) use ($themeId, $eventId, $attemptedHost, $ip, $reason, $now) {
            if (!isset($store[$themeId]) || !is_array($store[$themeId])) $store[$themeId] = array();
            foreach ($store[$themeId] as $index => $row) {
                if (!is_array($row) || (string)($row['id'] ?? '') !== $eventId) continue;
                $row['domain'] = $this->domain;
                $row['ip'] = $ip;
                $row['type'] = \mvc_i18n_label('ui_f5f4f394511c2996');
                $row['detail'] = $reason;
                $row['attemptedHost'] = $attemptedHost;
                $row['updatedAt'] = $now;
                $row['createdAt'] = (string)($row['createdAt'] ?? $now);
                $row['hits'] = max(1, (int)($row['hits'] ?? 1)) + 1;
                $store[$themeId][$index] = $row;
                return $store;
            }
            $store[$themeId][] = array(
                'id'=>$eventId, 'theme'=>$themeId, 'domain'=>$this->domain, 'ip'=>$ip,
                'type'=>\mvc_i18n_label('ui_f5f4f394511c2996'), 'detail'=>$reason, 'attemptedHost'=>$attemptedHost,
                'hits'=>1, 'createdAt'=>$now, 'updatedAt'=>$now
            );
            return $store;
        }, array());

        return array('recorded'=>true, 'block'=>$record);
    }

    public static function transformSource($source, $kind, array $policy, $relative = '', $label = '')
    {
        $source = (string)$source;
        $kind = strtolower((string)$kind) === 'css' ? 'css' : 'js';
        $methods = isset($policy['methods']) && is_array($policy['methods']) ? $policy['methods'] : array();
        if (in_array('minify', $methods, true)) $source = self::compactSource($source, $kind);
        if (in_array('fingerprint', $methods, true) && !empty($policy['fingerprint'])) {
            $fp = preg_replace('/[^a-f0-9]/i', '', (string)$policy['fingerprint']);
            if ($kind === 'css') $source .= "\n:root{--znx-" . substr($fp, 0, 10) . ":0}\n";
            else $source .= "\n;void \"" . substr($fp, 0, 24) . "\";\n";
        }
        return $source;
    }

    public static function shouldEncode($kind, array $policy)
    {
        if (empty($policy['protectedDelivery']) || empty($policy['encryptionEnabled'])) return false;
        $methods = isset($policy['methods']) && is_array($policy['methods']) ? $policy['methods'] : array();
        return strtolower((string)$kind) === 'css'
            ? in_array('css_loader', $methods, true)
            : in_array('js_obfuscate', $methods, true);
    }

    public static function encodedLoader($source, $kind, array $policy, $relative = '', $label = '', array $styleMeta = array())
    {
        $kind = strtolower((string)$kind) === 'css' ? 'css' : 'js';
        $domain = strtolower((string)($policy['domain'] ?? ''));
        $fingerprint = (string)($policy['fingerprint'] ?? '');
        $seed = hash('sha256', $fingerprint . '|' . $relative . '|' . $label . '|' . $kind, true);
        $cipher = self::xorBytes((string)$source, $seed);
        $data = base64_encode($cipher);
        $key = array_values(unpack('C*', $seed));
        $hostHash = self::fnv1a($domain);
        $keyJs = implode(',', array_map('intval', $key));
        $dataJs = json_encode($data, JSON_UNESCAPED_SLASHES);
        $idJs = json_encode((string)($styleMeta['id'] ?? ''), JSON_UNESCAPED_SLASHES);
        $pageStyle = !empty($styleMeta['pageStyle']) ? 'true' : 'false';
        $staticStyle = !array_key_exists('staticStyle', $styleMeta) || !empty($styleMeta['staticStyle']) ? 'true' : 'false';

        if ($kind === 'css') {
            $styleKey = (string)($styleMeta['id'] ?? '');
            if ($styleKey === '') {
                $styleKey = 'zonely-protected-' . substr(hash('sha256', $relative . '|' . $label . '|css'), 0, 18);
            }
            $styleKeyJs = json_encode($styleKey, JSON_UNESCAPED_SLASHES);
            $execute = "var q={$styleKeyJs},P=window.__ZonelyProtectedStyles;if(!P){P=window.__ZonelyProtectedStyles={items:{},remove:function(k){var e=this.items[k];if(!e)return;if(e.sheet&&('adoptedStyleSheets' in document)){try{var a=Array.from(document.adoptedStyleSheets||[]);document.adoptedStyleSheets=a.filter(function(x){return x!==e.sheet;});}catch(_e){}}if(e.link&&e.link.parentNode)e.link.parentNode.removeChild(e.link);if(e.url){try{URL.revokeObjectURL(e.url);}catch(_e){}}delete this.items[k];},removePage:function(){var self=this;Object.keys(this.items).forEach(function(k){var e=self.items[k];if(e&&e.page)self.remove(k);});},apply:function(k,css,page,stat){this.remove(k);var e={page:!!page,static:!!stat,sheet:null,link:null,url:''};var ok=false;if(('adoptedStyleSheets' in document)&&typeof CSSStyleSheet!=='undefined'&&CSSStyleSheet.prototype&&typeof CSSStyleSheet.prototype.replaceSync==='function'){try{var sh=new CSSStyleSheet();sh.replaceSync(css);var a=Array.from(document.adoptedStyleSheets||[]);document.adoptedStyleSheets=a.concat([sh]);e.sheet=sh;ok=true;}catch(_e){ok=false;}}if(!ok){var u=URL.createObjectURL(new Blob([css],{type:'text/css'})),l=document.createElement('link');l.rel='stylesheet';l.href=u;l.setAttribute('data-zonely-protected-style-link','1');if(page)l.setAttribute('data-zonely-page-style','1');if(stat)l.setAttribute('data-zonely-static-style','1');(document.head||document.documentElement).appendChild(l);e.link=l;e.url=u;}this.items[k]=e;}};}P.apply(q,t,{$pageStyle},{$staticStyle});";
        } else {
            $execute = "var s=document.createElement('script');s.setAttribute('data-zonely-protected-runtime','1');s.text=t;(document.head||document.documentElement).appendChild(s);if(s.parentNode)s.parentNode.removeChild(s);";
        }

        return "(function(){var E=" . (string)$hostHash . ",K=[{$keyJs}],D={$dataJs};function H(v){v=String(v||'').toLowerCase().replace(/^www\\./,'');var h=2166136261>>>0;for(var i=0;i<v.length;i++){h^=v.charCodeAt(i);h=Math.imul(h,16777619)>>>0;}return h>>>0;}if(H(location.hostname)!==E)return;var b=atob(D),a=new Uint8Array(b.length);for(var j=0;j<b.length;j++)a[j]=b.charCodeAt(j)^K[j%K.length];var t=new TextDecoder('utf-8').decode(a);{$execute}var c=document.currentScript;if(c)setTimeout(function(){if(c.parentNode)c.parentNode.removeChild(c);},0);})();";
    }

    public function exportManagedZip($themeId, ThemeService $themes)
    {
        $themeId = PathGuard::sanitizeSlug((string)$themeId, '');
        $policy = $this->policy($themeId);
        if ($themeId === '' || empty($policy['licensed'])) throw new \RuntimeException(\mvc_i18n_label('ui_5bab44f1b0086725'));
        if (!class_exists('ZipArchive')) throw new \RuntimeException('ZIP support is not available.');

        $root = $themes->managedSourceThemeRoot($themeId);
        if ($root === '' || !is_dir($root)) throw new \RuntimeException(\mvc_i18n_label('ui_b047be81425ef138'));
        $entries = $themes->managedExportEntries($themeId);
        if (!$entries) throw new \RuntimeException(\mvc_i18n_label('ui_3842d47c0e8e72e1'));
        $remoteAssets = !empty($policy['encryptionEnabled']) && !empty($policy['protectedDelivery']);

        $exportRoot = PrivateStorage::ensure('workspace/theme-exports/' . $this->domain);
        $zipPath = $exportRoot . '/' . $themeId . '-managed-' . bin2hex(random_bytes(6)) . '.zip';
        $zip = new \ZipArchive();
        if ($zip->open($zipPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== true) throw new \RuntimeException(\mvc_i18n_label('ui_5da5ad7b9158b93b'));

        try {
            $fileCount = 0;
            $totalBytes = 0;
            foreach ($entries as $entry) {
                if (!is_array($entry)) continue;
                $sourceRelative = ltrim(str_replace('\\', '/', (string)($entry['source'] ?? '')), '/');
                $archiveName = ltrim(str_replace('\\', '/', (string)($entry['name'] ?? '')), '/');
                if ($archiveName === '' || $sourceRelative === '' || strcasecmp($sourceRelative, 'theme.json') === 0) continue;
                if (preg_match('~^Runtime(?:/|$)~i', $sourceRelative) || preg_match('~^Runtime(?:/|$)~i', $archiveName)) continue;
                if (strcasecmp(basename($archiveName), 'managed-theme.json') === 0) continue;

                if ($remoteAssets && (
                    preg_match('~^(?:Styles|Scripts)(?:/|$)~i', $sourceRelative)
                    || preg_match('~^(?:Styles|Scripts)(?:/|$)~i', $archiveName)
                )) continue;

                $content = array_key_exists('content', $entry) ? (string)$entry['content'] : '';
                if (!array_key_exists('content', $entry) && !empty($entry['path']) && is_file($entry['path'])) {
                    $content = (string)@file_get_contents($entry['path']);
                }

                $kind = self::assetKind($sourceRelative);
                if ($kind !== '' && self::isProtectableAsset($sourceRelative, $kind)) {
                    if (preg_match('~^(?:Styles|Scripts)/theme\.php$~i', $sourceRelative)) {
                        $content = $this->sealUnifiedContainer($content, $kind, $root, $themes, $policy, $themeId);
                    } elseif ($this->shouldSealManagedAsset($root, $themes, $sourceRelative, $kind, $policy)) {
                        $content = $this->sealManagedPayload($content, $kind, $sourceRelative, $themeId, $policy);
                    }
                }

                $fileCount++;
                $totalBytes += strlen($content);
                if ($fileCount > 5000 || $totalBytes > 30 * 1024 * 1024) throw new \RuntimeException(\mvc_i18n_label('ui_053cdf2309837d7e'));
                if (!$zip->addFromString($themeId . '/' . $archiveName, $content)) throw new \RuntimeException(\mvc_i18n_label('ui_4111e6b220d7b6f7'));
            }

            $sourceManifest = $themes->sourceThemeManifest($themeId);
            $managed = array(
                'theme' => $themeId,
                'ownerDomain' => (string)($policy['ownerDomain'] ?? ''),
                'licensedDomain' => $this->domain,
                'licenseId' => (string)$policy['licenseId'],
                'fingerprint' => (string)$policy['fingerprint'],
                'protected' => !empty($policy['encryptionEnabled']),
                'methods' => array_values((array)$policy['methods']),
                'scope' => (string)($policy['scope'] ?? 'theme'),
                'remoteAssets' => $remoteAssets,
                'remoteAssetSource' => $remoteAssets ? 'creator-shared' : 'package',
                'protectedAssetRoots' => $remoteAssets ? array('Styles', 'Scripts') : array(),
                'issuedAt' => date('c'),
                'format' => 3,
            );
            $managed['signature'] = $this->signManagedData($managed);

            $manifest = array_merge(is_array($sourceManifest) ? $sourceManifest : array(), array(
                'id' => $themeId,
                'public' => false,
                'visibility' => 'private',
                'shared' => false,
                'source' => 'managed',
                'managedMarketplace' => true,
                'sourceVisible' => false,
                'managed' => $managed,
                'domain' => $this->domain,
                'ownerDomain' => (string)($policy['ownerDomain'] ?? ''),
                'exportedAt' => date('c'),
            ));
            $zip->addFromString($themeId . '/theme.json', json_encode($manifest, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
            $zip->close();
        } catch (\Throwable $e) {
            @$zip->close(); @unlink($zipPath); throw $e;
        }
        return array('path' => $zipPath, 'name' => $themeId . '-licensed-' . date('Ymd-His') . '.zip', 'lock' => null);
    }

    public function verifyManagedManifest(array $manifest, $requireActiveLicense = true)
    {
        if (empty($manifest['managedMarketplace']) || !isset($manifest['managed']) || !is_array($manifest['managed'])) return false;
        $managed = $manifest['managed'];
        $signature = strtolower(trim((string)($managed['signature'] ?? '')));
        if ($signature === '') return false;
        $expected = $this->signManagedData($managed);
        if (!hash_equals($expected, $signature)) return false;

        $theme = PathGuard::sanitizeSlug((string)($managed['theme'] ?? $manifest['id'] ?? ''), '');
        $licensedDomain = $this->normalizeDomain((string)($managed['licensedDomain'] ?? ''));
        $licenseId = trim((string)($managed['licenseId'] ?? ''));
        if ($theme === '' || $licensedDomain === '' || strcasecmp($licensedDomain, $this->domain) !== 0 || $licenseId === '') return false;

        if ($requireActiveLicense) {
            $policy = $this->policy($theme);
            if (empty($policy['licensed']) || empty($policy['authorized'])) return false;
            if (!hash_equals((string)$policy['licenseId'], $licenseId)) return false;
        }
        return true;
    }

    public function openManagedPayload($payload, $kind, $relative, array $manifest)
    {
        $payload = (string)$payload;
        if (strpos($payload, '@@ZONELY_MANAGED_PAYLOAD:') === false) return $payload;
        if (!$this->verifyManagedManifest($manifest, true)) throw new \RuntimeException(\mvc_i18n_label('ui_0a6fda01636d854c'));
        if (!preg_match('~/\*@@ZONELY_MANAGED_PAYLOAD:([A-Za-z0-9+/=_-]+)@@\*/~', trim($payload), $m)) {
            throw new \RuntimeException(\mvc_i18n_label('ui_ebd7ed86572ac089'));
        }
        $encodedBox = strtr((string)$m[1], '-_', '+/');
        $pad = strlen($encodedBox) % 4;
        if ($pad) $encodedBox .= str_repeat('=', 4 - $pad);
        $decoded = base64_decode($encodedBox, true);
        $box = $decoded !== false ? json_decode($decoded, true) : null;
        if (!is_array($box)) throw new \RuntimeException(\mvc_i18n_label('ui_32dcc8bf287bb00d'));

        $kind = strtolower((string)$kind) === 'css' ? 'css' : 'js';
        $relative = ltrim(str_replace('\\', '/', (string)$relative), '/');
        if (($box['kind'] ?? '') !== $kind || (string)($box['relative'] ?? '') !== $relative) throw new \RuntimeException(\mvc_i18n_label('ui_7db872226f60ad58'));

        $managed = $manifest['managed'];
        $key = $this->managedAssetKey((string)$managed['theme'], (string)$managed['licensedDomain'], (string)$managed['licenseId'], $kind, $relative);
        $iv = base64_decode((string)($box['iv'] ?? ''), true);
        $cipher = base64_decode((string)($box['data'] ?? ''), true);
        $mac = strtolower((string)($box['mac'] ?? ''));
        if ($iv === false || $cipher === false || $mac === '') throw new \RuntimeException(\mvc_i18n_label('ui_cd8514bd02db54a0'));
        $expectedMac = hash_hmac('sha256', $kind . '|' . $relative . '|' . base64_encode($iv) . '|' . base64_encode($cipher), $key);
        if (!hash_equals($expectedMac, $mac)) throw new \RuntimeException(\mvc_i18n_label('ui_8f6ba8d446698c78'));

        $alg = (string)($box['alg'] ?? '');
        if ($alg === 'aes-256-ctr') {
            if (!function_exists('openssl_decrypt')) throw new \RuntimeException(\mvc_i18n_label('ui_650e30e36e289061'));
            $plain = openssl_decrypt($cipher, 'aes-256-ctr', $key, OPENSSL_RAW_DATA, $iv);
            if ($plain === false) throw new \RuntimeException(\mvc_i18n_label('ui_ea906e4a421fcce0'));
            return (string)$plain;
        }
        if ($alg === 'xor-sha256') return self::xorBytes($cipher, hash('sha256', $key . $iv, true));
        throw new \RuntimeException(\mvc_i18n_label('ui_fcc219d5ce32265e'));
    }

    private function sealUnifiedContainer($source, $kind, $root, ThemeService $themes, array $policy, $themeId)
    {
        $source = (string)$source;
        $pattern = '~/\*@@ZONELY_ASSET:([^@]+)@@\*/\R?(.*?)/\*@@END_ZONELY_ASSET@@\*/~s';
        return preg_replace_callback($pattern, function ($m) use ($kind, $root, $themes, $policy, $themeId) {
            $relative = trim((string)$m[1]);
            $raw = rtrim((string)$m[2], "\r\n") . "\n";
            if (!$this->shouldSealManagedAsset($root, $themes, $relative, $kind, $policy)) return $m[0];
            $sealed = $this->sealManagedPayload($raw, $kind, $relative, $themeId, $policy);
            return '/*@@ZONELY_ASSET:' . $relative . "@@*/\n" . rtrim($sealed, "\r\n") . "\n/*@@END_ZONELY_ASSET@@*/";
        }, $source);
    }

    private function sealManagedPayload($source, $kind, $relative, $themeId, array $policy)
    {
        $kind = strtolower((string)$kind) === 'css' ? 'css' : 'js';
        $relative = ltrim(str_replace('\\', '/', (string)$relative), '/');
        $key = $this->managedAssetKey($themeId, $this->domain, (string)($policy['licenseId'] ?? ''), $kind, $relative);
        $iv = random_bytes(16);
        $cipher = false;
        $alg = 'xor-sha256';
        if (function_exists('openssl_encrypt')) {
            $cipher = openssl_encrypt((string)$source, 'aes-256-ctr', $key, OPENSSL_RAW_DATA, $iv);
            if ($cipher !== false) $alg = 'aes-256-ctr';
        }
        if ($cipher === false) $cipher = self::xorBytes((string)$source, hash('sha256', $key . $iv, true));
        $box = array(
            'v' => 2,
            'alg' => $alg,
            'kind' => $kind,
            'relative' => $relative,
            'iv' => base64_encode($iv),
            'data' => base64_encode($cipher),
        );
        $box['mac'] = hash_hmac('sha256', $kind . '|' . $relative . '|' . $box['iv'] . '|' . $box['data'], $key);
        $json = json_encode($box, JSON_UNESCAPED_SLASHES);
        return '/*@@ZONELY_MANAGED_PAYLOAD:' . rtrim(strtr(base64_encode($json), '+/', '-_'), '=') . '@@*/' . "\n";
    }

    private function shouldSealManagedAsset($root, ThemeService $themes, $relative, $kind, array $policy)
    {
        if (!self::shouldEncode($kind, $policy)) return false;
        if (!self::isProtectableAsset($relative, $kind)) return false;
        $scope = strtolower((string)($policy['scope'] ?? 'theme'));
        if ($scope === 'theme') return true;
        return $this->assetDiffersFromStarter($root, $themes, $relative, $kind);
    }

    private function assetDiffersFromStarter($root, ThemeService $themes, $relative, $kind)
    {
        $manifestPath = rtrim((string)$root, '/\\') . '/theme.json';
        $manifest = is_file($manifestPath) ? json_decode((string)@file_get_contents($manifestPath), true) : array();
        if (!is_array($manifest)) $manifest = array();
        $starter = PathGuard::sanitizeSlug((string)($manifest['starterTheme'] ?? $manifest['baseTheme'] ?? ''), '');
        if ($starter === '') return true;
        $starterRoot = $themes->sourceThemeRoot($starter);
        if ($starterRoot === '' || !is_dir($starterRoot)) return true;
        $current = self::assetPayloadAtRoot($root, $relative, $kind);
        $base = self::assetPayloadAtRoot($starterRoot, $relative, $kind);
        if ($current === null) return false;
        if ($base === null) return true;
        $a = trim(str_replace(array("\r\n","\r"), "\n", (string)$current));
        $b = trim(str_replace(array("\r\n","\r"), "\n", (string)$base));
        return !hash_equals(hash('sha256', $b), hash('sha256', $a));
    }

    private static function assetPayloadAtRoot($root, $relative, $kind)
    {
        $root = rtrim((string)$root, '/\\');
        $relative = ltrim(str_replace('\\', '/', (string)$relative), '/');
        $prefix = $kind === 'js' ? 'Scripts/' : 'Styles/';
        $exact = $root . '/' . $relative;
        if (is_file($exact)) {
            $data = @file_get_contents($exact);
            if ($data !== false) return (string)$data;
        }
        $container = $root . '/' . $prefix . 'theme.php';
        $blocks = self::unifiedBlocks(is_file($container) ? (string)@file_get_contents($container) : '');
        return array_key_exists($relative, $blocks) ? $blocks[$relative] : null;
    }

    private static function assetKind($relative)
    {
        $relative = ltrim(str_replace('\\', '/', (string)$relative), '/');
        if (stripos($relative, 'Styles/') === 0) return 'css';
        if (stripos($relative, 'Scripts/') === 0) return 'js';
        return '';
    }

    private static function isProtectableAsset($relative, $kind)
    {
        $relative = ltrim(str_replace('\\', '/', (string)$relative), '/');
        if ($kind === 'js' && strcasecmp($relative, 'Scripts/runtime-client.php') === 0) return false;
        return $relative !== '';
    }

    private function managedAssetKey($themeId, $domain, $licenseId, $kind, $relative)
    {
        return hash_hmac('sha256', 'managed-source|2|' . strtolower((string)$themeId) . '|' . strtolower((string)$domain) . '|' . (string)$licenseId . '|' . $kind . '|' . $relative, $this->secret(), true);
    }

    private function signManagedData(array $managed)
    {
        unset($managed['signature']);
        ksort($managed);
        $json = json_encode($managed, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        return hash_hmac('sha256', (string)$json, $this->secret());
    }

    private static function unifiedBlocks($source)
    {
        $out = array();
        if (!is_string($source) || $source === '') return $out;
        if (preg_match_all('~/\*@@ZONELY_ASSET:([^@]+)@@\*/\R?(.*?)/\*@@END_ZONELY_ASSET@@\*/~s', $source, $m, PREG_SET_ORDER)) {
            foreach ($m as $row) $out[trim((string)$row[1])] = rtrim((string)$row[2], "\r\n") . "\n";
        }
        return $out;
    }

    private static function compactSource($source, $kind)
    {
        $source = str_replace(array("\r\n", "\r"), "\n", (string)$source);
        $lines = explode("\n", $source);
        $out = array();
        $blank = false;
        foreach ($lines as $line) {
            $line = rtrim($line);
            if (trim($line) === '') { if (!$blank) $out[] = ''; $blank = true; continue; }
            $blank = false;
            $out[] = $line;
        }
        return trim(implode("\n", $out)) . "\n";
    }

    private static function xorBytes($source, $key)
    {
        $out = ''; $len = strlen($source); $klen = strlen($key);
        if ($klen < 1) return $source;
        for ($i = 0; $i < $len; $i++) $out .= chr(ord($source[$i]) ^ ord($key[$i % $klen]));
        return $out;
    }

    private static function fnv1a($value)
    {
        $h = 2166136261;
        $value = strtolower((string)$value);
        $len = strlen($value);
        for ($i = 0; $i < $len; $i++) {
            $h = ($h ^ ord($value[$i]));
            $h = ($h * 16777619) & 0xffffffff;
        }
        if ($h < 0) $h += 4294967296;
        return sprintf('%u', $h);
    }

    private function fingerprint($themeId, $domain, $licenseId)
    {
        return substr(hash_hmac('sha256', strtolower($themeId . '|' . $domain . '|' . $licenseId), $this->secret()), 0, 24);
    }

    private function secret()
    {
        $configured = function_exists('getenv') ? getenv('ZONELY_THEME_PROTECTION_SECRET') : false;
        if ($configured !== false && trim((string)$configured) !== '') return (string)$configured;
        $path = PrivateStorage::path('workspace/marketplace/protection.key');
        if (is_file($path)) {
            $value = trim((string)@file_get_contents($path));
            if ($value !== '') return $value;
        }
        $value = bin2hex(random_bytes(32));
        @file_put_contents($path, $value, LOCK_EX); @chmod($path, 0600);
        return $value;
    }

    private function normalizeMethods($value)
    {
        if (!is_array($value)) $value = preg_split('/\\s*,\\s*/', (string)$value, -1, PREG_SPLIT_NO_EMPTY);
        $allowed = array('minify','fingerprint','js_obfuscate','css_loader');
        $out = array();
        foreach ($value as $item) { $item = strtolower(trim((string)$item)); if (in_array($item, $allowed, true) && !in_array($item, $out, true)) $out[] = $item; }
        return $out;
    }

    private function licenseForDomain($themeId, $domain)
    {
        $rows = $this->readStore('licenses', array()); $best = null;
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
        $start = strtotime((string)($license['startAt'] ?? '')); if ($start && $start > time()) return false;
        if (!empty($license['unlimited'])) return true;
        $end = strtotime((string)($license['endAt'] ?? '')); return $end && $end >= time();
    }

    private function requestIp()
    {
        $candidates = array($_SERVER['HTTP_CF_CONNECTING_IP'] ?? '', $_SERVER['REMOTE_ADDR'] ?? '');
        foreach ($candidates as $ip) { $ip = trim((string)$ip); if ($ip !== '' && filter_var($ip, FILTER_VALIDATE_IP)) return $ip; }
        return '';
    }

    private function isBlocked($themeId, $ownerDomain, $domain, $ip)
    {
        $store = $this->readStore('blocks', array());
        $rows = isset($store[$themeId]) && is_array($store[$themeId]) ? $store[$themeId] : array();
        $ownerDomain = $this->normalizeDomain((string)$ownerDomain);
        foreach ($rows as $row) {
            if (!is_array($row)) continue;
            if (array_key_exists('enforce', $row) && empty($row['enforce'])) continue;
            $rowOwner = $this->normalizeDomain((string)($row['ownerDomain'] ?? ''));
            if ($rowOwner !== '' && $ownerDomain !== '' && strcasecmp($rowOwner, $ownerDomain) !== 0) continue;
            $rowDomain = $this->normalizeDomain((string)($row['domain'] ?? ''));
            $rowIp = trim((string)($row['ip'] ?? ''));
            if ($rowDomain !== '' && strcasecmp($rowDomain, (string)$domain) === 0) return true;
            if ($rowIp !== '' && $ip !== '' && hash_equals($rowIp, (string)$ip)) return true;
        }
        return false;
    }

    private function normalizeDomain($domain)
    {
        $domain = strtolower(trim((string)$domain)); $domain = preg_replace('~^https?://~i', '', $domain); $domain = preg_replace('~/.*$~', '', $domain); $domain = preg_replace('~:\\d+$~', '', $domain); $domain = preg_replace('~^www\\.~', '', $domain);
        return preg_match('/^[a-z0-9.-]+$/', $domain) ? $domain : '';
    }

    private function mutateStore($name, callable $callback, $default)
    {
        $dir = PrivateStorage::ensure('workspace/marketplace');
        $path = PrivateStorage::path('workspace/marketplace/' . preg_replace('/[^a-z0-9._-]+/i', '-', (string)$name) . '.json');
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

    private function readStore($name, $default)
    {
        $path = PrivateStorage::path('workspace/marketplace/' . preg_replace('/[^a-z0-9._-]+/i', '-', (string)$name) . '.json');
        if (!is_file($path)) return $default;
        $data = json_decode((string)@file_get_contents($path), true);
        return is_array($data) ? $data : $default;
    }
}
