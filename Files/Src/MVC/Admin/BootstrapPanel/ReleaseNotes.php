<?php
declare(strict_types=1);

namespace Zonely\MVC\Admin\BootstrapPanel;

final class ReleaseNotes
{
    private const SHIPPED = [
        '3.0.5' => [
            'The setup page stays closed on installed sites, including sites upgraded from older installers.' =>
                'Eski kurulum ekranından yükseltilen siteler dahil, kurulum tamamlandıktan sonra kurulum sayfası kapalı kalır.',
            'New installations redirect to setup automatically and explain how to resume an unfinished session.' =>
                'Yeni kurulumlarda site kurulum ekranına yönlendirir ve yarım kalan oturuma nasıl devam edileceğini açıklar.',
            'The database form remains readable on dark backgrounds even if the panel stylesheet fails to load.' =>
                'Panel stil dosyası yüklenemese bile veritabanı formu koyu zeminde okunabilir kalır.',
        ],
        '3.0.4' => [
            'Improved loading times for the website and admin panel.' =>
                'Site ve yönetim panelindeki sayfaların açılışı hızlandırıldı.',
            'Updated the encryption infrastructure.' =>
                'Şifreleme altyapısı yenilendi.',
            'Fixed image uploads and issues with community topics and minigame rewards.' =>
                'Görsel yükleme, topluluk konuları ve mini oyun ödülleriyle ilgili sorunlar giderildi.',
            'Large updates can resume after a connection interruption.' =>
                'Bağlantı kesilirse büyük güncellemeler son doğrulanan parçadan devam edebiliyor.',
            'Improved language selection and database checks for new installations.' =>
                'Yeni kurulumlarda dil seçimi ve veritabanı kontrolleri iyileştirildi.',
        ],
        '3.0.3-r1' => [
            'The panel now downloads large updates in verified parts.' =>
                'Panel artık büyük güncellemeleri parçalar halinde indirip doğruluyor.',
            'Once this update finishes, open Upgrades again to install 3.0.4.' =>
                'Bu güncelleme tamamlandıktan sonra Yükseltmeler sayfasını tekrar açıp 3.0.4 sürümünü kurabilirsiniz.',
        ],
        '3.0.3' => [
            'Themes now use the same asset loading and translation logic on every domain.' =>
                'Tema dosyaları ve çeviriler tüm alan adlarında aynı şekilde yüklenir.',
            'Removed the sharing shortcut from the Themes page. Theme downloads and updates remain available.' =>
                'Temalar sayfasından paylaşım düğmesi kaldırıldı. Tema indirme ve güncelleme seçenekleri korunuyor.',
            'The full download now includes a third-party license index and omits unused libraries, examples and cached assets.' =>
                'Tam pakete üçüncü taraf lisans listesi eklendi. Kullanılmayan kütüphaneler, örnekler ve eski tema dosyaları paketten çıkarıldı.',
        ],
        '3.0.2' => [
            'Read release notes for available and installed versions directly in the Upgrades page.' =>
                'Yeni ve kurulu sürümlerin değişikliklerini Yükseltmeler sayfasında okuyabilirsiniz.',
            'See the published version number in update prompts, including future releases.' =>
                'Yükseltme onayında mevcut sürüm ve yeni sürüm, yayınlanan sürüm numaralarıyla gösterilir.',
            'Keep browsing saved release notes when GitHub is unavailable. Updates still require administrator approval.' =>
                'GitHub’a ulaşılamadığında kayıtlı notlar gösterilir. Kurulum için yönetici onayı gerekir.',
        ],
        '3.0.1' => [
            'Fixed failed settings saves and guest cart errors on servers using strict SQL mode.' =>
                'Katı SQL modunda ayarların kaydedilmesini ve misafirlerin sepete ürün eklemesini engelleyen hatalar düzeltildi.',
            'Fixed dashboard navigation and back/forward transitions. Panel assets now load in parallel.' =>
                'Panelde ileri ve geri geçişler düzeltildi. Sayfa dosyaları artık paralel yükleniyor.',
            'Improved language selection and translations on hosts with limited system locales.' =>
                'Dil desteği sınırlı sunucularda dil seçimi ve çeviriler iyileştirildi.',
            'GitHub themes can be listed without creating shared folders. Theme installation now checks the destination when needed.' =>
                'GitHub temaları ortak klasör oluşturmadan listelenebiliyor. Hedef klasör kurulum sırasında kontrol ediliyor.',
            'Removed extra account and cookie controls from the privacy policy page.' =>
                'Gizlilik politikası sayfasındaki ek hesap ve çerez kontrolleri kaldırıldı.',
            'Upgrades now display release names instead of internal build numbers.' =>
                'Yükseltmeler sayfasında sürüm adları gösteriliyor.',
        ],
        '3.0.0-r1' => [
            'Updated the dashboard upgrade prompt.' => 'Paneldeki yükseltme bildirimi güncellendi.',
        ],
        '3.0.0' => [
            'Customize your site with themes.' => 'Sitenizi temalarla özelleştirebilirsiniz.',
            'Connect your game server and deliver in-game purchases automatically.' =>
                'Oyun sunucunuzu bağlayıp satın alınan ürünleri otomatik teslim edebilirsiniz.',
            'Manage orders and support requests from one dashboard.' =>
                'Siparişleri ve destek taleplerini aynı panelden yönetebilirsiniz.',
        ],
    ];

    public static function catalog(array $published = []): array
    {
        $turkish = str_starts_with(\mvc_i18n_language_tag(), 'tr');
        $result = [];
        foreach ($published + self::SHIPPED as $version => $items) {
            $translations = self::SHIPPED[$version] ?? [];
            if (!isset($published[$version])) $items = array_keys($translations);
            $result[$version] = array_map(
                static fn(string $line): string => $turkish ? ($translations[$line] ?? $line) : $line,
                $items
            );
        }
        return $result;
    }

    public static function respond(): void
    {
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: private, no-store');
        header('X-Content-Type-Options: nosniff');
        if (session_status() === PHP_SESSION_ACTIVE) session_write_close();
        $published = [];
        $hint = null;
        try {
            \p2_load_PremiumLocal();
            $dir = \PremiumLocal::dir();
            $file = $dir . '/update-offer.json';
            $offer = is_readable($file) ? (json_decode((string) file_get_contents($file), true)['offer'] ?? []) : [];
            if (isset($offer['digest'], $offer['notes']) &&
                preg_match('/^Zonely (\d+\.\d+\.\d+(?:-r\d+)?)(?:\s|$)/', $offer['notes'], $match)) {
                $hint = ['digest' => $offer['digest'], 'version' => $match[1]];
            }
            $published = self::cached($dir);
        } catch (\Throwable $e) {
            $published = [];
        }
        echo json_encode(['notes' => self::catalog($published), 'target' => $hint], JSON_INVALID_UTF8_SUBSTITUTE);
    }

    private static function cached(string $dir): array
    {
        $path = $dir . '/github-release-notes.json';
        $read = static fn() => is_readable($path) ? json_decode((string) file_get_contents($path), true) : [];
        $cache = $read();
        if (($cache['expires'] ?? 0) > time()) return $cache['items'];
        $lock = @fopen($dir . '/github-release-notes.lock', 'c+');
        if (!$lock || !flock($lock, LOCK_EX | LOCK_NB)) return $cache['items'] ?? [];
        try {
            $cache = $read();
            if (($cache['expires'] ?? 0) > time()) return $cache['items'];
            try {
                $fresh = self::fetch();
            } catch (\Throwable $e) {
                $fresh = [];
            }
            $items = $fresh ?: ($cache['items'] ?? []);
            \p2_load_PremiumCenter();
            \PremiumCenter::write($path, json_encode([
                'expires' => time() + ($fresh ? 3600 : 300), 'items' => $items,
            ], JSON_THROW_ON_ERROR));
            return $items;
        } finally {
            fclose($lock);
        }
    }

    private static function fetch(): array
    {
        if (!function_exists('curl_exec')) return [];
        $curl = curl_init('https://api.github.com/repos/zonely-gen-tr/Zonely/releases?per_page=50');
        if (!$curl) return [];
        if (PHP_OS_FAMILY === 'Windows' && defined('CURLSSLOPT_NATIVE_CA') && !ini_get('curl.cainfo')) {
            curl_setopt($curl, CURLOPT_SSL_OPTIONS, CURLSSLOPT_NATIVE_CA);
        }
        $body = '';
        curl_setopt_array($curl, [
            CURLOPT_USERAGENT => 'Zonely-Release-Notes',
            CURLOPT_HTTPHEADER => ['Accept: application/vnd.github+json'],
            CURLOPT_PROTOCOLS => CURLPROTO_HTTPS,
            CURLOPT_CONNECTTIMEOUT => 2, CURLOPT_TIMEOUT => 4,
            CURLOPT_WRITEFUNCTION => static function ($handle, string $chunk) use (&$body): int {
                if (strlen($body) + strlen($chunk) > 2097152) return 0;
                $body .= $chunk;
                return strlen($chunk);
            },
        ]);
        if (!curl_exec($curl) || curl_getinfo($curl, CURLINFO_RESPONSE_CODE) !== 200) return [];
        $items = [];
        foreach (json_decode($body, true, 20) ?: [] as $release) {
            if (!empty($release['draft']) || !empty($release['prerelease']) ||
                !preg_match('/^v(\d+\.\d+\.\d+)$/D', $release['tag_name'] ?? '', $match)) continue;
            $text = str_replace("\r", '', trim((string) ($release['body'] ?? '')));
            if ($text === '' || strlen($text) > 16384) continue;
            $lines = preg_match_all('/^[-*+] +(.+)$/m', $text, $bullets)
                ? $bullets[1] : preg_split('/\n+/', $text);
            $items[$match[1]] = array_slice(array_map('trim', $lines), 0, 50);
        }
        return $items;
    }
}
