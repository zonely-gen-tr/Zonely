<?php
define('ZONELY_INSTALL_ENTRY',true);
// Older installers stored the connection before setup finished. A new browser
// must prove ownership of that exact empty database before it may take over.
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' &&
    in_array($_POST['action'] ?? null, ['activate', 'test'], true)) {
    $__p2Unit = '@boot';
    require dirname(__DIR__).'/Controllers/ControllersAll.php';
    p2_load_PremiumLocal();
    (static function (): void {
        $reply = static function (int $status, array $data): never {
            header('Cache-Control: private, no-store');
            header('Content-Type: application/json; charset=utf-8');
            http_response_code($status);
            echo json_encode(['ok'=>$status === 200] + $data, JSON_THROW_ON_ERROR);
            exit;
        };
        try {
            if (!PremiumLocal::secureTransport()) $reply(403, ['state'=>'transport']);
            PremiumLocal::session();
            if (!is_string($_POST['_p2'] ?? null) || !PremiumLocal::post()) {
                $reply(403, ['state'=>'refresh']);
            }
            // A new installation continues through the original activation and test handlers.
            if (!isset(PremiumLocal::config()['db'])) return;
            $lock = PremiumLocal::lock();
            clearstatcache(true, PremiumLocal::dir().'/local.json');
            $state = PremiumLocal::config();
            if (!isset($state['db'])) $reply(409, ['state'=>'refresh']);
            if (empty($state['setup_hash'])) $reply(409, ['state'=>'complete']);
            if (!is_string($state['setup_hash'])) $reply(409, ['state'=>'invalid']);
            $license = PremiumLocal::license();
            if (($license['plan'] ?? '') !== 'start' ||
                !str_starts_with((string)($license['id'] ?? ''), 'start-')) {
                $reply(403, ['state'=>'license']);
            }
            $binding = hash('sha256', json_encode([
                $state['setup_hash'], $license['domainAdress'], $license['id']
            ], JSON_THROW_ON_ERROR));
            if ($_POST['action'] === 'activate') {
                // License validation alone never authorizes the install controller.
                $_SESSION['zonely_resume_check'] = ['binding'=>$binding, 'until'=>time()+1800];
                $reply(200, ['active'=>true, 'csrf'=>$_SESSION['p2_form']]);
            }
            $check = $_SESSION['zonely_resume_check'] ?? [];
            if (($check['until'] ?? 0) < time() || ($check['binding'] ?? null) !== $binding) {
                $reply(409, ['state'=>'recheck', 'reconnect'=>true]);
            }
            // Keep a site-wide limit under the same install lock, independent of cookies.
            $limit = PremiumLocal::dir().'/setup-retry.json';
            $attempt = is_file($limit) ? json_decode(file_get_contents($limit), true, 4, JSON_THROW_ON_ERROR) : [];
            if (($attempt['until'] ?? 0) <= time()) $attempt = ['until'=>time()+60, 'failed'=>0];
            if ($attempt['failed'] >= 6) {
                header('Retry-After: '.max(1, $attempt['until']-time()));
                $reply(429, ['state'=>'slow']);
            }
            $stored = PremiumLocal::database($state['db']);
            $match = false;
            try {
                $input = PremiumLocal::database($_POST);
                $fingerprint = static fn(array $db): string => hash('sha256', serialize($db), true);
                $match = hash_equals($fingerprint($stored), $fingerprint($input));
            } catch (InvalidArgumentException $invalid) {}
            if (!$match) {
                ++$attempt['failed'];
                PremiumCenter::write($limit, json_encode($attempt, JSON_THROW_ON_ERROR));
                $reply(422, ['state'=>'credentials']);
            }
            $conn = PremiumLocal::connect($stored);
            try {
                PremiumLocal::requireEmpty($conn);
            } catch (DomainException $notEmpty) {
                $reply(409, ['state'=>'nonempty']);
            }
            if (!PremiumLocal::setupSession()) {
                if (!session_regenerate_id(true)) throw new RuntimeException('session');
                $token = bin2hex(random_bytes(32));
                $state['setup_hash'] = hash('sha256', $token);
                PremiumLocal::write($state);
                $_SESSION['p2_setup'] = $token;
                $_SESSION['p2_form'] = bin2hex(random_bytes(32));
                $_SESSION['zonely_resume_check']['binding'] = hash('sha256', json_encode([
                    $state['setup_hash'], $license['domainAdress'], $license['id']
                ], JSON_THROW_ON_ERROR));
            }
            $reply(200, ['csrf'=>$_SESSION['p2_form']]);
        } catch (Throwable $e) {
            error_log('[Zonely setup] '.get_class($e).' at line '.$e->getLine());
            $reply(503, ['state'=>$_POST['action']==='activate'?'license':'retry']);
        }
    })();
}
{ $__p2Unit = "Files/Local/database.php"; require dirname(__DIR__)."/Controllers/ControllersAll.php"; }
// The database bootstrap closes setup as soon as installation is committed.
if (($p2Pending ?? false) !== true) {
    if (in_array($_SERVER['REQUEST_METHOD'] ?? 'GET', ['GET', 'HEAD'], true)) {
        header('Location: /', true, 302);
    } else {
        http_response_code(403);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['ok' => false, 'message' => 'Kurulum kapalı.']);
    }
    exit;
}

require_once __DIR__.'/MVC/I18n/Runtime.php';
require_once __DIR__.'/MVC/I18n/InstallSeedLocale.php';

define("__ROOT__", $_SERVER["DOCUMENT_ROOT"]);
$p2Continue=false;
unset($_SESSION['p2_continue']);
header('Referrer-Policy: same-origin');
if(!function_exists('_')){function _(string $text):string{return $text;}}
// Select the installer language independently of the host's system locales.
$setupLocales = ZonelySiteLocale::locales();
$requestedSetupLocale = $_GET['setup_lang'] ?? null;
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'GET'
    && is_string($requestedSetupLocale) && isset($setupLocales[$requestedSetupLocale])
    && ZonelySiteLocale::available($requestedSetupLocale)) {
    $_SESSION['p2_setup_locale'] = $requestedSetupLocale;
}
$setupLocale = $_SESSION['p2_setup_locale'] ?? $_SESSION['countryFlags'] ?? 'tr_TR';
if (!is_string($setupLocale) || !isset($setupLocales[$setupLocale]) || !ZonelySiteLocale::available($setupLocale)) {
    $setupLocale = 'tr_TR';
}
$_SESSION['countryFlags'] = $setupLocale;
header('Content-Language: '.str_replace('_', '-', $setupLocale));
$setupWords = function_exists('mvc_translate')
    ? ZonelyInstallSeedLocale::catalog($setupLocale, true)
    : ZonelyInstallSeedLocale::catalog($setupLocale);
$setupAliases = ['Site bilgileri' => 'Site Bilgileri', 'Sektör seçimi' => 'Sektör Seçimi', 'İlk yetkili hesabı' => 'İlk Yetkili Hesabı', 'İletişim bilgileri' => 'İletişim Bilgileri', 'Kullanıcı adı' => 'Kullanıcı Adı'];
$setupExtraKeys = ['Site kurulumu', 'Veritabanı parolası', 'Veritabanını kontrol et', 'Bildirimi Kapat', 'Kurulumu başlat', 'İşlem sürüyor…', 'Kontrol ediliyor…', 'Yönetim paneli açılıyor…', 'Oyun seçin.', 'Hesabınızla giriş yapın.', 'İşlem tamamlanamadı. Tekrar deneyin.', 'Veritabanına bağlanıldı.', 'Bağlantı bilgilerini kontrol edin.', 'Kurulum sürüyor…', 'Veritabanı adı'];
$setupExtra = [
    'tr_TR' => ['Site kurulumu', 'Veritabanı parolası', 'Veritabanını kontrol et', 'Bildirimi kapat', 'Kurulumu başlat', 'İşlem sürüyor…', 'Kontrol ediliyor…', 'Yönetim paneli açılıyor…', 'Oyun seçin.', 'Hesabınızla giriş yapın.', 'İşlem tamamlanamadı. Tekrar deneyin.', 'Veritabanına bağlanıldı.', 'Bağlantı bilgilerini kontrol edin.', 'Kurulum sürüyor…', 'Veritabanı adı'],
    'en_US' => ['Site setup', 'Database password', 'Test database connection', 'Dismiss notification', 'Start installation', 'Processing…', 'Checking…', 'Opening the admin panel…', 'Select a game.', 'Sign in to your account.', 'Could not complete the operation. Try again.', 'Connected to the database.', 'Check your connection details.', 'Installing…', 'Database name'],
    'ja_JP' => ['サイトのセットアップ', 'データベースのパスワード', 'データベース接続を確認', '通知を閉じる', 'インストールを開始', '処理中…', '確認中…', '管理画面を開いています…', 'ゲームを選択してください。', 'アカウントにログインしてください。', '処理を完了できませんでした。もう一度お試しください。', 'データベースに接続しました。', '接続情報を確認してください。', 'インストール中…', 'データベース名'],
    'cs_CZ' => ['Nastavení webu', 'Heslo k databázi', 'Ověřit připojení k databázi', 'Zavřít oznámení', 'Spustit instalaci', 'Zpracování…', 'Kontrola…', 'Otevírám administraci…', 'Vyberte hru.', 'Přihlaste se ke svému účtu.', 'Operaci se nepodařilo dokončit. Zkuste to znovu.', 'Připojeno k databázi.', 'Zkontrolujte údaje pro připojení.', 'Instalace probíhá…', 'Název databáze'],
    'de_DE' => ['Website einrichten', 'Datenbankpasswort', 'Datenbankverbindung prüfen', 'Benachrichtigung schließen', 'Installation starten', 'Wird verarbeitet…', 'Wird geprüft…', 'Verwaltung wird geöffnet…', 'Wähle ein Spiel aus.', 'Melde dich mit deinem Konto an.', 'Vorgang fehlgeschlagen. Versuche es erneut.', 'Verbindung zur Datenbank hergestellt.', 'Prüfe die Verbindungsdaten.', 'Installation läuft…', 'Datenbankname'],
    'es_ES' => ['Configuración del sitio', 'Contraseña de la base de datos', 'Probar conexión', 'Cerrar aviso', 'Iniciar instalación', 'Procesando…', 'Comprobando…', 'Abriendo el panel de administración…', 'Selecciona un juego.', 'Inicia sesión con tu cuenta.', 'No se pudo completar la operación. Inténtalo de nuevo.', 'Conexión establecida con la base de datos.', 'Revisa los datos de conexión.', 'Instalando…', 'Nombre de la base de datos'],
    'fr_FR' => ['Configuration du site', 'Mot de passe de la base de données', 'Tester la connexion', 'Fermer la notification', 'Lancer l’installation', 'Traitement en cours…', 'Vérification en cours…', 'Ouverture du panneau d’administration…', 'Sélectionnez un jeu.', 'Connectez-vous à votre compte.', 'Échec de l’opération. Réessayez.', 'Connexion à la base de données établie.', 'Vérifiez les paramètres de connexion.', 'Installation en cours…', 'Nom de la base de données'],
    'hi_IN' => ['साइट सेटअप', 'डेटाबेस पासवर्ड', 'डेटाबेस कनेक्शन जाँचें', 'सूचना बंद करें', 'इंस्टॉलेशन शुरू करें', 'प्रक्रिया जारी है…', 'जाँच जारी है…', 'एडमिन पैनल खुल रहा है…', 'कोई गेम चुनें।', 'अपने खाते में साइन इन करें।', 'प्रक्रिया पूरी नहीं हुई। फिर से कोशिश करें।', 'डेटाबेस से कनेक्ट हो गया।', 'कनेक्शन की जानकारी जाँचें।', 'इंस्टॉलेशन जारी है…', 'डेटाबेस का नाम'],
    'hu_HU' => ['Webhely beállítása', 'Adatbázis jelszava', 'Kapcsolat ellenőrzése', 'Értesítés bezárása', 'Telepítés indítása', 'Feldolgozás…', 'Ellenőrzés…', 'Az adminisztrációs felület megnyitása…', 'Válassz játékot.', 'Jelentkezz be a fiókodba.', 'A művelet sikertelen. Próbáld újra.', 'Sikeres csatlakozás az adatbázishoz.', 'Ellenőrizd a kapcsolat adatait.', 'Telepítés folyamatban…', 'Adatbázis neve'],
    'it_IT' => ['Configurazione del sito', 'Password del database', 'Verifica connessione al database', 'Chiudi notifica', 'Avvia installazione', 'Elaborazione…', 'Verifica…', 'Apertura del pannello di amministrazione…', 'Seleziona un gioco.', 'Accedi al tuo account.', 'Impossibile completare l’operazione. Riprova.', 'Connessione al database riuscita.', 'Controlla i dati di connessione.', 'Installazione in corso…', 'Nome del database'],
    'nb_NO' => ['Nettstedsoppsett', 'Databasepassord', 'Test databasetilkoblingen', 'Lukk varselet', 'Start installasjonen', 'Behandler…', 'Kontrollerer…', 'Åpner administrasjonspanelet…', 'Velg et spill.', 'Logg inn på kontoen din.', 'Kunne ikke fullføre handlingen. Prøv igjen.', 'Koblet til databasen.', 'Kontroller tilkoblingsopplysningene.', 'Installerer…', 'Databasenavn'],
    'nl_NL' => ['Website instellen', 'Databasewachtwoord', 'Databaseverbinding testen', 'Melding sluiten', 'Installatie starten', 'Bezig met verwerken…', 'Bezig met controleren…', 'Beheerpaneel openen…', 'Kies een spel.', 'Log in met je account.', 'De bewerking is niet voltooid. Probeer het opnieuw.', 'Verbonden met de database.', 'Controleer de verbindingsgegevens.', 'Installatie bezig…', 'Databasenaam'],
    'pl_PL' => ['Konfiguracja witryny', 'Hasło bazy danych', 'Sprawdź połączenie z bazą', 'Zamknij powiadomienie', 'Rozpocznij instalację', 'Przetwarzanie…', 'Sprawdzanie…', 'Otwieranie panelu administracyjnego…', 'Wybierz grę.', 'Zaloguj się na swoje konto.', 'Nie udało się ukończyć operacji. Spróbuj ponownie.', 'Połączono z bazą danych.', 'Sprawdź dane połączenia.', 'Trwa instalacja…', 'Nazwa bazy danych'],
    'pt_BR' => ['Configuração do site', 'Senha do banco de dados', 'Testar conexão', 'Fechar notificação', 'Iniciar instalação', 'Processando…', 'Verificando…', 'Abrindo o painel de administração…', 'Selecione um jogo.', 'Entre na sua conta.', 'Não foi possível concluir a operação. Tente novamente.', 'Conexão com o banco de dados estabelecida.', 'Verifique os dados de conexão.', 'Instalando…', 'Nome do banco de dados'],
    'ro_RO' => ['Configurarea site-ului', 'Parola bazei de date', 'Verifică legătura cu baza de date', 'Închide notificarea', 'Începe instalarea', 'Se procesează…', 'Se verifică…', 'Se deschide panoul de administrare…', 'Alege un joc.', 'Autentifică-te în cont.', 'Operațiunea a eșuat. Încearcă din nou.', 'Conexiune stabilită cu baza de date.', 'Verifică datele de conectare.', 'Instalare în curs…', 'Numele bazei de date'],
    'ru_RU' => ['Настройка сайта', 'Пароль базы данных', 'Проверить подключение', 'Закрыть уведомление', 'Начать установку', 'Обработка…', 'Проверка…', 'Открываем панель управления…', 'Выберите игру.', 'Войдите в свой аккаунт.', 'Не удалось завершить операцию. Попробуйте ещё раз.', 'Подключение к базе данных установлено.', 'Проверьте параметры подключения.', 'Идёт установка…', 'Имя базы данных'],
    'sv_SE' => ['Webbplatsinställningar', 'Databaslösenord', 'Testa databasanslutningen', 'Stäng aviseringen', 'Starta installationen', 'Bearbetar…', 'Kontrollerar…', 'Öppnar administrationspanelen…', 'Välj ett spel.', 'Logga in på ditt konto.', 'Åtgärden kunde inte slutföras. Försök igen.', 'Ansluten till databasen.', 'Kontrollera anslutningsuppgifterna.', 'Installerar…', 'Databasnamn'],
    'vi_VN' => ['Thiết lập trang web', 'Mật khẩu cơ sở dữ liệu', 'Kiểm tra kết nối', 'Đóng thông báo', 'Bắt đầu cài đặt', 'Đang xử lý…', 'Đang kiểm tra…', 'Đang mở bảng quản trị…', 'Chọn trò chơi.', 'Đăng nhập vào tài khoản của bạn.', 'Không thể hoàn tất thao tác. Hãy thử lại.', 'Đã kết nối với cơ sở dữ liệu.', 'Kiểm tra thông tin kết nối.', 'Đang cài đặt…', 'Tên cơ sở dữ liệu'],
    'zh_CN' => ['站点设置', '数据库密码', '测试数据库连接', '关闭通知', '开始安装', '正在处理…', '正在检查…', '正在打开管理面板…', '请选择游戏。', '请登录您的帐户。', '操作未完成，请重试。', '已连接到数据库。', '请检查连接信息。', '正在安装…', '数据库名称'],
];
$setupCopy = array_combine($setupExtraKeys, $setupExtra[$setupLocale] ?? $setupExtra['tr_TR']);
$setupText = static function(string $label) use ($setupLocale, $setupWords, $setupAliases, $setupCopy): string {
    if ($setupLocale === 'tr_TR') return $label;
    return $setupCopy[$label] ?? $setupWords[$setupAliases[$label] ?? $label] ?? $label;
};
$setupHtml = static fn(string $label): string => htmlspecialchars($setupText($label), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="<?=htmlspecialchars(substr($_SESSION['countryFlags']??'tr',0,2),ENT_QUOTES,'UTF-8')?>" data-sq-mode="dark" data-bs-theme="dark">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= $setupHtml('Site kurulumu') ?></title>
<link href="/Files/Assets/admin-panel/bootstrap-panel.css?v=51" rel="stylesheet">
<link href="/Files/Assets/plugins/global/plugins.bundle.css" rel="stylesheet" type="text/css" />
<link href="/Files/Assets/css/style.bundle.css" rel="stylesheet" type="text/css" />
<style>
  .content {
    padding: 0 !important;
  }

  #zonely_info,
  #mainheader2,
  #mainheader,
  #zonely_header,
  #productInfo,
  .dmca,
  #footer,
  #pre-menu,
  #support-btn,
  #supportsAddForm,
  #themeForm,
  #breadcrumbsLoad,
  .engage-toolbar {
    display: none !important;
  }

  html,
  body {
    height: 100%;
    margin: 0;
    padding: 0;
  }
</style>
<style>
  .card-game-button {
    width: 140px;
    height: 260px;
    border: 2px solid transparent;
    position: relative;
  }

  .card-game-bg {
    width: 100%;
    height: 100%;
    background-size: 140%;
    background-position: center bottom;
    background-repeat: no-repeat;
    display: flex;
    justify-content: center;
    align-items: center;
    position: relative;
    transition: background-position .8s ease, box-shadow .3s ease, border .3s ease, transform .15s ease;
    border-radius: .65rem;
    overflow: hidden;
  }

  .card-game-overlay {
    position: absolute;
    inset: 0;
    background: rgba(0, 0, 0, .35);
    transition: background .3s ease;
    z-index: 1;
  }

  .card-game-button:hover .card-game-overlay {
    background: rgba(0, 0, 0, .5);
  }

  .game-title {
    z-index: 2;
    color: #fff;
    font-weight: 700;
    text-shadow: 0 0 8px rgba(0, 0, 0, .7);
    text-transform: uppercase;
    font-size: 1.4rem;
    text-align: center;
    padding: 0 .5rem;
    pointer-events: none;
  }

  .btn-check:checked+.card-game-bg {
    background-position: center top;
    border: 2px solid #000;
    transform: translateY(-2px);
    box-shadow: 0 10px 24px rgba(0, 0, 0, .25);
  }

  @media(max-width:576px) {
    .card-game-button {
      width: 90px;
      height: 140px;
    }

    .game-title {
      font-size: .9rem;
    }
  }
</style>

<style id="sq-install-clean-ui">
  @font-face {
    font-family: "Polysans neutral";
    src: url("/Files/Assets/fonts/645d6259d1b022739d680961_PolySans-Neutral.woff2") format("woff2");
    font-weight: 400;
    font-style: normal;
    font-display: swap;
  }

  @font-face {
    font-family: "Polysans median";
    src: url("/Files/Assets/fonts/645d62593dc7c811ebfa8313_PolySans-Median.woff2") format("woff2");
    font-weight: 600;
    font-style: normal;
    font-display: swap;
  }

  <?php [, $sqAccent, $sqPage, $sqBar, $sqSurface, $sqInput] =
      (require __DIR__.'/MVC/Admin/BootstrapPanel/Views/appearance-presets.php')['graphite']; ?>
  html[data-bs-theme="dark"] {
    --za-text: #f5f5f5;
    --za-muted: #a3a3a3;
    --za-border: #2c2c30;
    --za-positive: #75c799;
    --za-accent: <?= $sqAccent ?>;
    --za-bg: <?= $sqPage ?>;
    --za-top: <?= $sqBar ?>;
    --za-surface: <?= $sqSurface ?>;
    --za-soft: <?= $sqInput ?>;
    --za-well: color-mix(in srgb, <?= $sqInput ?> 88%, white);
    --za-row: color-mix(in srgb, <?= $sqInput ?> 94%, white);
  }
  :root {
    --sq-primary: var(--za-accent);
    --sq-primary-hover: color-mix(in srgb, var(--sq-primary) 84%, var(--za-bg));
    --bs-active-info: var(--sq-primary-hover);
    --sq-primary-contrast: var(--za-bg);
    --sq-bg-body: var(--za-bg);
    --sq-bg-soft: var(--za-surface);
    --sq-input-bg: var(--za-well);
    --sq-hover-bg: var(--za-row);
    --sq-border: var(--za-border);
    --sq-text-main: var(--za-text);
    --sq-text-muted: var(--za-muted);
    --sq-text-soft: var(--za-muted);
    --sq-font: "Polysans neutral", "Inter", Arial, sans-serif;
    --bs-primary: var(--sq-primary);
    --bs-primary-active: var(--sq-primary-hover);
    --bs-primary-inverse: var(--sq-primary-contrast);
    --bs-info: var(--sq-primary);
    --bs-light-info: color-mix(in srgb, var(--sq-primary) 12%, transparent);
    --bs-light-primary: color-mix(in srgb, var(--sq-primary) 12%, transparent);
    --bs-primary-light: color-mix(in srgb, var(--sq-primary) 12%, transparent);
    --bs-black: var(--sq-text-main);
    --variant-bg: var(--sq-bg-soft);
    --variant-body-bg: var(--sq-bg-body);
    --variant-header-search-input: var(--sq-input-bg);
  }

  html[data-sq-mode="dark"] {
    color-scheme: dark;
  }

  html[data-sq-mode="light"] {
    color-scheme: light;
  }

  html,
  body {
    min-height: 100%;
    background: var(--sq-bg-body) !important;
    color: var(--sq-text-main) !important;
    font-family: var(--sq-font) !important;
    overflow-x: hidden;
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
  }

  body.dark-theme,
  .content {
    background: var(--sq-bg-body) !important;
  }

  body,
  button,
  input,
  select,
  textarea,
  .form-control,
  .btn,
  .stepper-title,
  .stepper-desc,
  .form-label,
  h1,
  h2,
  h3,
  h4,
  h5,
  h6 {
    font-family: var(--sq-font) !important;
    text-shadow: none !important;
    -webkit-text-stroke: 0 !important;
    letter-spacing: -0.015em;
  }

  .sq-install-page {
    width: 100%;
    min-height: 100vh;
    margin: 0 !important;
    padding: 0 !important;
    background: var(--sq-bg-body) !important;
    color: var(--sq-text-main);
  }

  .sq-install-shell {
    width: 100% !important;
    max-width: none !important;
    margin: 0 !important;
    padding: 0 !important;
    display: block !important;
  }

  .sq-install-main {
    width: 100%;
    min-height: 100vh;
  }

  .sq-install-head {
    width: 100%;
    min-height: 132px;
    padding: 28px 42px 26px;
    border-bottom: 1px solid var(--sq-border);
    display: flex;
    align-items: center;
  }

  .sq-install-head .d-flex,
  .sq-install-head .flex-column-fluid,
  .sq-install-head > div,
  .sq-install-head > div > div {
    width: 100%;
  }

  .sq-install-head h3 {
    margin: 0 0 10px !important;
    color: var(--sq-text-main) !important;
    font-family: "Polysans median", var(--sq-font) !important;
    font-size: clamp(34px, 4vw, 50px) !important;
    line-height: 1.05 !important;
    font-weight: 600 !important;
  }

  .sq-install-head .text-muted {
    margin: 0 !important;
    color: var(--sq-text-muted) !important;
    font-size: 15px !important;
    line-height: 1.5 !important;
    font-weight: 400 !important;
  }

  .sq-install-head a {
    color: var(--sq-primary) !important;
    font-weight: 600 !important;
    text-decoration: none !important;
  }

  #zonely_stepper {
    width: 100% !important;
    min-height: calc(100vh - 132px);
    display: block !important;
    margin: 0 !important;
    padding: 0 !important;
    border: 0 !important;
  }

  #zonely_stepper > .d-flex.justify-content-center.justify-content-xl-start.flex-row-auto,
  #zonely_stepper .stepper-nav {
    display: none !important;
  }

  #zonely_stepper > .d-flex.flex-row-fluid {
    width: 100% !important;
    min-height: calc(100vh - 132px);
    display: flex !important;
    justify-content: center !important;
    align-items: flex-start !important;
    padding: 58px 24px 42px !important;
  }

  #zonely_stepper_form {
    width: min(100%, 980px) !important;
    max-width: 980px !important;
    padding: 0 !important;
    margin: 0 auto !important;
  }

  #zonely_stepper_form [data-zonely-stepper-element="content"] {
    width: 100%;
  }

  #zonely_stepper_form [data-zonely-stepper-element="content"] > .w-100 {
    width: 100% !important;
  }

  #zonely_stepper_form [data-zonely-stepper-element="content"] > .w-100 > .pb-10.pb-lg-15 > h3 {
    display: none !important;
  }

  #zonely_stepper_form .pb-10.pb-lg-15 {
    margin-bottom: 28px !important;
    padding-bottom: 28px !important;
    border-bottom: 1px solid var(--sq-border);
  }

  #zonely_stepper_form .pb-10.pb-lg-15 .text-muted {
    color: var(--sq-text-muted) !important;
    font-size: 18px !important;
    line-height: 1.55 !important;
    font-weight: 400 !important;
  }

  #zonely_stepper_form .pb-10.pb-lg-15 a {
    color: var(--sq-primary) !important;
    font-weight: 600 !important;
    text-decoration: none !important;
  }

  .text-dark,
  .text-gray-900,
  .text-gray-800 {
    color: var(--sq-text-main) !important;
  }

  .text-muted,
  .text-gray-600 {
    color: var(--sq-text-muted) !important;
  }

  .fw-bolder,
  .fw-bold,
  .fw-semibold {
    font-weight: 500 !important;
  }

  label,
  .form-label {
    color: var(--sq-text-main) !important;
    font-size: 13px !important;
    line-height: 1.4 !important;
    font-weight: 500 !important;
    margin-bottom: 8px !important;
  }

  .form-control,
  .form-select,
  .form-control.form-control-solid {
    min-height: 48px !important;
    border: 1px solid var(--sq-border) !important;
    border-radius: 12px !important;
    background: var(--sq-input-bg) !important;
    color: var(--sq-text-main) !important;
    box-shadow: none !important;
    font-size: 14px !important;
    font-weight: 400 !important;
  }

  .form-control:focus,
  .form-select:focus,
  .form-control.form-control-solid:focus {
    border-color: color-mix(in srgb, var(--sq-primary) 55%, var(--sq-border)) !important;
    box-shadow: 0 0 0 4px color-mix(in srgb, var(--sq-primary) 8%, transparent) !important;
    background: var(--sq-input-bg) !important;
    color: var(--sq-text-main) !important;
  }

  .form-control::placeholder {
    color: var(--sq-text-soft) !important;
  }

  .sq-lang-select-wrap {
    width: min(100%, 440px);
  }

  #lang_setup_select {
    appearance: auto !important;
    color-scheme: dark;
    padding-left: 16px !important;
  }

  .btn,
  .btn.btn-light-info,
  .btn.btn-outline-secondary,
  .btn.btn-active-dark {
    border-radius: 12px !important;
    font-weight: 500 !important;
    text-shadow: none !important;
  }

  .btn.btn-light-info,
  [data-zonely-stepper-action="submit"],
  [data-zonely-stepper-action="next"] {
    border-color: transparent !important;
    background: var(--sq-primary) !important;
    color: var(--sq-primary-contrast) !important;
  }

  [data-zonely-stepper-action="previous"] {
    background: var(--sq-bg-soft) !important;
    color: var(--sq-text-main) !important;
    border: 1px solid var(--sq-border) !important;
  }

  .btn.btn-outline-secondary {
    border: 1px solid var(--sq-border) !important;
    background: var(--sq-bg-soft) !important;
    color: var(--sq-text-muted) !important;
  }

  .btn-check:checked + .btn,
  .btn.btn-outline-secondary.active,
  .btn.btn-outline-secondary:hover {
    border-color: var(--sq-primary) !important;
    background: color-mix(in srgb, var(--sq-primary) 10%, transparent) !important;
    color: var(--sq-text-main) !important;
  }

  .card,
  #authPreview {
    background: var(--sq-bg-soft) !important;
    border: 1px solid var(--sq-border) !important;
    border-radius: 16px !important;
    box-shadow: none !important;
    color: var(--sq-text-main) !important;
  }

  .card-game-button {
    border-radius: 16px !important;
  }

  .card-game-bg {
    border-radius: 16px !important;
    border: 1px solid var(--sq-border) !important;
  }

  .btn-check:checked + .card-game-bg {
    border-color: var(--sq-primary) !important;
    box-shadow: 0 0 0 1px color-mix(in srgb, var(--sq-primary) 15%, transparent), 0 12px 34px rgba(0, 0, 0, .28) !important;
  }

  #game-selector .d-flex.flex-wrap {
    gap: 14px !important;
  }

  .justify-content-lg-start.justify-content-center.align-items-center.fs-5.fw-bolder {
    display: none !important;
  }

  @media (max-width: 768px) {
    .sq-install-head {
      padding: 24px 22px;
      min-height: 118px;
    }

    #zonely_stepper > .d-flex.flex-row-fluid {
      min-height: calc(100vh - 118px);
      padding: 32px 18px 32px !important;
    }

    .sq-install-head h3 {
      font-size: 32px !important;
    }
  }

  .sq-install-title-row {
    display: inline-flex !important;
    align-items: center !important;
    gap: 12px !important;
  }

  .sq-install-title-icon {
    width: 42px;
    height: 42px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 12px;
    color: var(--sq-primary);
    background: color-mix(in srgb, var(--sq-primary) 8%, transparent);
    border: 1px solid color-mix(in srgb, var(--sq-primary) 18%, transparent);
    flex: 0 0 auto;
  }

  .sq-install-title-icon svg {
    width: 19px;
    height: 19px;
    stroke-width: 2.2;
    vertical-align: middle;
  }

  #lang_setup_select {
    display: block !important;
    width: 100% !important;
    max-width: 440px !important;
    opacity: 1 !important;
    visibility: visible !important;
    background-color: var(--sq-input-bg) !important;
    color: var(--sq-text-main) !important;
    border: 1px solid var(--sq-border) !important;
  }

  #lang_setup_select option {
    background: var(--sq-bg-soft) !important;
    color: var(--sq-text-main) !important;
  }

  .sq-install-head a:hover,
  #zonely_stepper_form .pb-10.pb-lg-15 a:hover {
    color: var(--sq-primary) !important;
    opacity: .78 !important;
  }

  [data-zonely-stepper-action="next"]:hover,
  [data-zonely-stepper-action="submit"]:hover,
  .btn.btn-light-info:hover {
    background: var(--sq-primary-hover) !important;
    color: var(--sq-primary-contrast) !important;
    border-color: transparent !important;
  }

  [data-zonely-stepper-action="previous"]:hover,
  [data-zonely-stepper-action="previous"]:focus,
  [data-zonely-stepper-action="previous"]:active,
  [data-zonely-stepper-action="previous"].active {
    background: var(--sq-primary) !important;
    color: var(--sq-primary-contrast) !important;
    border-color: transparent !important;
    opacity: 1 !important;
  }

  [data-zonely-stepper-action="next"],
  [data-zonely-stepper-action="submit"],
  [data-zonely-stepper-action="previous"] {
    min-height: 56px !important;
    padding: 0 30px !important;
    font-size: 16px !important;
    line-height: 1 !important;
    outline: none !important;
    box-shadow: none !important;
  }

  [data-zonely-stepper-action="next"]:hover,
  [data-zonely-stepper-action="next"]:focus,
  [data-zonely-stepper-action="next"]:active,
  [data-zonely-stepper-action="submit"]:hover,
  [data-zonely-stepper-action="submit"]:focus,
  [data-zonely-stepper-action="submit"]:active,
  .btn.btn-light-info:hover,
  .btn.btn-light-info:focus,
  .btn.btn-light-info:active {
    background: var(--sq-primary-hover) !important;
    color: var(--sq-primary-contrast) !important;
    border-color: transparent !important;
    opacity: 1 !important;
    box-shadow: 0 0 0 4px color-mix(in srgb, var(--sq-primary) 10%, transparent) !important;
  }

  #zonely_stepper > .d-flex.flex-row-fluid {
    padding: 72px 30px 56px !important;
  }

  #zonely_stepper_form {
    width: min(100%, 1120px) !important;
    max-width: 1120px !important;
  }

  #zonely_stepper_form .pb-10.pb-lg-15 {
    display: none !important;
    margin: 0 !important;
    padding: 0 !important;
    border: 0 !important;
  }

  #zonely_stepper_form [data-zonely-stepper-element="content"] > .w-100 {
    max-width: 1120px !important;
    margin: 0 auto !important;
  }

  #zonely_stepper_form .fv-row,
  #zonely_stepper_form .mb-10,
  #zonely_stepper_form .mb-6,
  #zonely_stepper_form .mb-5 {
    margin-bottom: 26px !important;
  }

  label,
  .form-label {
    font-size: 16px !important;
    font-weight: 500 !important;
    margin-bottom: 12px !important;
  }

  .form-control,
  .form-select,
  .form-control.form-control-solid {
    min-height: 58px !important;
    padding: 0 18px !important;
    font-size: 17px !important;
    border-radius: 14px !important;
  }

  .sq-install-head {
    min-height: 170px !important;
    padding: 42px 56px 36px !important;
  }

  .sq-install-head h3 {
    font-size: clamp(44px, 5vw, 70px) !important;
    line-height: .98 !important;
    margin-bottom: 14px !important;
    letter-spacing: -.04em !important;
  }

  .sq-install-head .text-muted {
    font-size: 19px !important;
    line-height: 1.55 !important;
    max-width: 860px !important;
  }

  .sq-install-title-row {
    gap: 0 !important;
  }

  .sq-install-title-icon {
    display: none !important;
  }

  .d-flex.justify-content-between.pt-10 {
    padding-top: 44px !important;
    align-items: center !important;
  }

  .sq-complete-icon {
    width: 96px;
    height: 96px;
    border-radius: 28px;
    display: none;
    align-items: center;
    justify-content: center;
    margin: 0 auto 34px;
    background: color-mix(in srgb, var(--sq-primary) 10%, transparent);
    border: 1px solid color-mix(in srgb, var(--sq-primary) 22%, transparent);
    color: var(--sq-primary);
  }

  .current[data-zonely-stepper-element="content"] .sq-complete-icon {
    display: flex;
  }

  .sq-complete-icon svg {
    width: 44px;
    height: 44px;
    stroke-width: 1.9;
  }

  #lang_setup_select {
    max-width: 560px !important;
    min-height: 60px !important;
  }

  .sq-lang-select-wrap {
    width: min(100%, 560px) !important;
  }

  @media (max-width: 768px) {
    .sq-install-head {
      min-height: 138px !important;
      padding: 30px 22px 26px !important;
    }

    .sq-install-head h3 {
      font-size: 40px !important;
    }

    .sq-install-head .text-muted {
      font-size: 16px !important;
    }

    #zonely_stepper > .d-flex.flex-row-fluid {
      padding: 38px 18px 36px !important;
    }

    .d-flex.justify-content-between.pt-10 {
      gap: 14px !important;
      flex-direction: column !important;
      align-items: stretch !important;
    }

    .d-flex.justify-content-between.pt-10 > div,
    .d-flex.justify-content-between.pt-10 button {
      width: 100% !important;
      margin-right: 0 !important;
    }
  }


  .sq-welcome-screen {
    position: fixed;
    inset: 0;
    z-index: 999999;
    display: grid;
    place-items: center;
    background: var(--sq-bg-body);
    pointer-events: none;
    animation: sqWelcomeScreenOut 1.2s var(--af-ease, cubic-bezier(.22,1,.36,1)) forwards;
  }

  .sq-welcome-copy {
    color: var(--sq-text-main);
    font-family: "Polysans median", var(--sq-font) !important;
    font-size: clamp(42px, 7vw, 96px);
    line-height: .92;
    font-weight: 600;
    letter-spacing: -.065em;
    transform-origin: center;
    animation: sqWelcomeZoom 1.2s var(--af-ease, cubic-bezier(.22,1,.36,1)) forwards;
    will-change: transform, opacity, filter;
  }

  @keyframes sqWelcomeZoom {
    0% {
      opacity: 0;
      transform: scale(.72) translateY(20px);
      filter: blur(8px);
    }
    24% {
      opacity: 1;
      transform: scale(1) translateY(0);
      filter: blur(0);
    }
    68% {
      opacity: 1;
      transform: scale(1.075) translateY(0);
      filter: blur(0);
    }
    100% {
      opacity: 0;
      transform: scale(1.22) translateY(-8px);
      filter: blur(10px);
    }
  }

  @keyframes sqWelcomeScreenOut {
    0%, 70% {
      opacity: 1;
      visibility: visible;
    }
    100% {
      opacity: 0;
      visibility: hidden;
    }
  }

  body.sq-welcome-lock {
    overflow: hidden !important;
  }

  .sq-install-main {
    opacity: 0;
    transform: translateY(14px);
    animation: sqMainAfterWelcome .58s var(--af-ease, cubic-bezier(.22,1,.36,1)) .9s forwards;
  }

  @keyframes sqMainAfterWelcome {
    to {
      opacity: 1;
      transform: none;
    }
  }

  #zonely_stepper_form [data-zonely-stepper-element="content"].current {
    animation: sqStepSlideIn .42s var(--af-ease, cubic-bezier(.22,1,.36,1)) both;
  }

  @keyframes sqStepSlideIn {
    from {
      opacity: 0;
      transform: translateX(34px) scale(.985);
    }
    to {
      opacity: 1;
      transform: translateX(0) scale(1);
    }
  }

  #zonely_stepper > .d-flex.flex-row-fluid {
    justify-content: flex-start !important;
    align-items: flex-start !important;
    padding: 72px 340px 72px clamp(42px, 8vw, 138px) !important;
  }

  #zonely_stepper_form {
    width: min(100%, 1040px) !important;
    max-width: 1040px !important;
    margin: 0 !important;
  }

  #zonely_stepper_form [data-zonely-stepper-element="content"] > .w-100 {
    max-width: 1040px !important;
    margin: 0 !important;
  }

  [data-zonely-stepper-action="next"],
  [data-zonely-stepper-action="submit"],
  [data-zonely-stepper-action="previous"],
  [data-zonely-stepper-action="next"]:visited,
  [data-zonely-stepper-action="submit"]:visited,
  [data-zonely-stepper-action="previous"]:visited {
    background: var(--sq-primary) !important;
    color: var(--sq-primary-contrast) !important;
    border-color: transparent !important;
    opacity: 1 !important;
    transition: transform .18s ease, background .18s ease, box-shadow .18s ease !important;
  }

  [data-zonely-stepper-action="next"]:hover,
  [data-zonely-stepper-action="next"]:focus,
  [data-zonely-stepper-action="next"]:active,
  [data-zonely-stepper-action="submit"]:hover,
  [data-zonely-stepper-action="submit"]:focus,
  [data-zonely-stepper-action="submit"]:active,
  [data-zonely-stepper-action="previous"]:hover,
  [data-zonely-stepper-action="previous"]:focus,
  [data-zonely-stepper-action="previous"]:active {
    background: var(--sq-primary-hover) !important;
    color: var(--sq-primary-contrast) !important;
    border-color: transparent !important;
    opacity: 1 !important;
    transform: translateY(-1px);
    box-shadow: 0 16px 38px color-mix(in srgb, var(--sq-primary) 14%, transparent) !important;
  }

  .sq-install-head {
    position: relative !important;
    top: auto !important;
    z-index: 2 !important;
    background: var(--sq-bg-body) !important;
    justify-content: space-between !important;
    gap: 24px !important;
  }

  .sq-install-head > .d-flex.flex-column-fluid {
    width: auto !important;
    flex: 1 1 auto !important;
    min-width: 0 !important;
  }

  .sq-install-head h3 {
    max-width: 1100px;
  }

  #sqInstallDynamicTitle {
    display: block;
  }

  @media (max-width: 992px) {
    #zonely_stepper > .d-flex.flex-row-fluid {
      padding: 42px 18px 150px !important;
    }

    .d-flex.justify-content-between.pt-10 {
      top: auto !important;
      left: 0 !important;
      right: 0 !important;
      bottom: 0 !important;
      width: 100% !important;
      height: auto !important;
      min-height: 92px !important;
      border-left: 0 !important;
      border-top: 1px solid var(--sq-border) !important;
      padding: 16px 18px !important;
      background: rgba(10, 10, 10, .94) !important;
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
    }

    .d-flex.justify-content-between.pt-10 > .mr-2,
    .d-flex.justify-content-between.pt-10 > div:last-child {
      position: static !important;
      display: inline-flex !important;
      width: auto !important;
    }

    .d-flex.justify-content-between.pt-10 {
      display: flex !important;
      justify-content: space-between !important;
      align-items: center !important;
      gap: 12px !important;
    }

    .d-flex.justify-content-between.pt-10 button {
      min-width: 0 !important;
      width: auto !important;
    }
  }

  @media (max-width: 576px) {
    .sq-welcome-copy {
      font-size: 42px;
      text-align: center;
      padding: 0 20px;
    }

    .d-flex.justify-content-between.pt-10 button {
      padding: 0 18px !important;
      font-size: 14px !important;
    }
  }


  /* Fixed action dock: no full-height broken rail, no sticky header overlap. */
  .d-flex.justify-content-between.pt-10 {
    position: fixed !important;
    right: 34px !important;
    bottom: 34px !important;
    top: auto !important;
    left: auto !important;
    width: auto !important;
    height: auto !important;
    min-height: auto !important;
    padding: 0 0 0 22px !important;
    margin: 0 !important;
    border-left: 1px solid var(--sq-border) !important;
    border-top: 0 !important;
    background: transparent !important;
    display: flex !important;
    align-items: center !important;
    justify-content: flex-end !important;
    gap: 14px !important;
    z-index: 95 !important;
  }

  .d-flex.justify-content-between.pt-10::before {
    display: none !important;
    content: none !important;
  }

  .d-flex.justify-content-between.pt-10 > .mr-2,
  .d-flex.justify-content-between.pt-10 > div:last-child {
    position: static !important;
    inset: auto !important;
    margin: 0 !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: flex-end !important;
    gap: 12px !important;
    width: auto !important;
  }

  .d-flex.justify-content-between.pt-10 button {
    min-width: 170px !important;
    margin: 0 !important;
  }

  #zonely_stepper > .d-flex.flex-row-fluid {
    padding-right: 42px !important;
  }

  @media (max-width: 992px) {
    .sq-install-head {
      align-items: flex-start !important;
    }

    .d-flex.justify-content-between.pt-10 {
      left: 0 !important;
      right: 0 !important;
      bottom: 0 !important;
      width: 100% !important;
      padding: 14px 18px !important;
      border-left: 0 !important;
      border-top: 1px solid var(--sq-border) !important;
      background: rgba(10, 10, 10, .94) !important;
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      justify-content: space-between !important;
    }

    html[data-sq-mode="light"] .d-flex.justify-content-between.pt-10 {
      background: rgba(247, 247, 242, .94) !important;
    }

    #zonely_stepper > .d-flex.flex-row-fluid {
      padding-right: 18px !important;
      padding-bottom: 150px !important;
    }
  }


  /* Final layout polish */
  :root {
    --sq-page-x: clamp(28px, 4.2vw, 76px);
    --sq-content-max: 1320px;
  }

  .sq-install-head {
    min-height: 178px !important;
    padding: 44px var(--sq-page-x) 38px !important;
    align-items: center !important;
  }

  .sq-install-head h3 {
    font-size: clamp(58px, 5.4vw, 86px) !important;
    line-height: .92 !important;
    letter-spacing: -.055em !important;
    margin-bottom: 18px !important;
  }

  .sq-install-head .text-muted {
    font-size: clamp(19px, 1.35vw, 24px) !important;
    line-height: 1.5 !important;
    max-width: 980px !important;
  }

  #zonely_stepper > .d-flex.flex-row-fluid {
    justify-content: flex-start !important;
    align-items: flex-start !important;
    padding: 82px 260px 170px var(--sq-page-x) !important;
  }

  #zonely_stepper_form,
  #zonely_stepper_form [data-zonely-stepper-element="content"] > .w-100 {
    width: min(100%, var(--sq-content-max)) !important;
    max-width: var(--sq-content-max) !important;
    margin-left: 0 !important;
    margin-right: auto !important;
  }

  .sq-lang-select-wrap,
  #lang_setup_select {
    width: min(100%, 720px) !important;
    max-width: 720px !important;
  }

  label,
  .form-label,
  .fs-6.form-label {
    font-size: 18px !important;
    line-height: 1.4 !important;
    margin-bottom: 14px !important;
  }

  .form-control,
  .form-select,
  .form-control.form-control-solid,
  .form-control.form-control-lg.form-control-solid {
    min-height: 68px !important;
    padding: 0 22px !important;
    font-size: 19px !important;
    border-radius: 16px !important;
  }

  .form-check.form-switch .form-check-input,
  .form-switch .form-check-input {
    width: 64px !important;
    height: 36px !important;
  }

  .btn-group .btn,
  .btn.btn-outline-secondary {
    min-height: 58px !important;
    font-size: 17px !important;
    padding: 0 20px !important;
  }

  .card-game-button {
    width: 160px !important;
    height: 288px !important;
  }

  .game-title {
    font-size: 1.55rem !important;
  }

  .d-flex.justify-content-between.pt-10 {
    position: fixed !important;
    right: max(20px, env(safe-area-inset-right)) !important;
    bottom: max(20px, env(safe-area-inset-bottom)) !important;
    top: auto !important;
    left: auto !important;
    width: auto !important;
    height: auto !important;
    min-height: 0 !important;
    padding: 0 !important;
    margin: 0 !important;
    border: 0 !important;
    background: transparent !important;
    backdrop-filter: none !important;
    -webkit-backdrop-filter: none !important;
    display: flex !important;
    align-items: center !important;
    justify-content: flex-end !important;
    gap: 12px !important;
    z-index: 3000 !important;
    pointer-events: auto !important;
  }

  .d-flex.justify-content-between.pt-10 > .mr-2,
  .d-flex.justify-content-between.pt-10 > div:last-child {
    position: static !important;
    inset: auto !important;
    width: auto !important;
    margin: 0 !important;
    padding: 0 !important;
    border: 0 !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: flex-end !important;
    gap: 12px !important;
  }

  .d-flex.justify-content-between.pt-10 button {
    min-width: clamp(132px, 10vw, 184px) !important;
    min-height: 60px !important;
    padding: 0 clamp(18px, 2vw, 30px) !important;
    margin: 0 !important;
    font-size: clamp(15px, 1.1vw, 18px) !important;
    border-radius: 16px !important;
    box-shadow: 0 18px 48px rgba(0, 0, 0, .22) !important;
  }

  @media (max-width: 992px) {
    :root {
      --sq-page-x: clamp(20px, 5vw, 36px);
    }

    .sq-install-head {
      min-height: 150px !important;
      padding: 32px var(--sq-page-x) 28px !important;
      gap: 14px !important;
    }

    .sq-install-head h3 {
      font-size: clamp(46px, 10vw, 68px) !important;
    }

    #zonely_stepper > .d-flex.flex-row-fluid {
      padding: 50px var(--sq-page-x) 132px var(--sq-page-x) !important;
    }

    .d-flex.justify-content-between.pt-10 {
      left: auto !important;
      right: 14px !important;
      bottom: 14px !important;
      width: auto !important;
      min-height: 0 !important;
      padding: 0 !important;
      border: 0 !important;
      background: transparent !important;
      justify-content: flex-end !important;
      gap: 10px !important;
    }

    .d-flex.justify-content-between.pt-10 button {
      min-width: 124px !important;
      min-height: 54px !important;
      padding: 0 16px !important;
      font-size: 14px !important;
    }
  }

  @media (max-width: 560px) {
    .sq-install-head {
      align-items: flex-start !important;
    }

    .d-flex.justify-content-between.pt-10 {
      right: 10px !important;
      bottom: 10px !important;
      gap: 8px !important;
    }

    .d-flex.justify-content-between.pt-10 button {
      min-width: 108px !important;
      min-height: 50px !important;
      padding: 0 12px !important;
      font-size: 13px !important;
      border-radius: 14px !important;
    }
  }

</style>


<style id="sq-final-sticky-font-fix">
  :root {
    --sq-page-x: clamp(34px, 4.4vw, 82px);
    --sq-content-max: 1280px;
    --sq-font: "Polysans neutral", "Inter", Arial, sans-serif;
    --sq-heading-font: "Polysans median", "Polysans neutral", "Inter", Arial, sans-serif;
  }

  html,
  body,
  .sq-install-page,
  #zonely_stepper_form,
  #zonely_stepper_form *,
  .sq-install-head,
  .sq-install-head *,
  .swal2-popup,
  .swal2-popup * {
    font-family: var(--sq-font) !important;
    text-shadow: none !important;
    -webkit-text-stroke: 0 !important;
  }

  .sq-install-head {
    min-height: 190px !important;
    padding: 46px var(--sq-page-x) 40px !important;
    border-bottom: 1px solid rgba(255,255,255,.08) !important;
  }

  .sq-install-head h3,
  #sqInstallDynamicTitle {
    font-family: var(--sq-heading-font) !important;
    color: var(--sq-text-main) !important;
    font-size: clamp(58px, 5.2vw, 88px) !important;
    line-height: .92 !important;
    font-weight: 600 !important;
    letter-spacing: -.055em !important;
    opacity: 1 !important;
  }

  #zonely_stepper > .d-flex.flex-row-fluid {
    justify-content: flex-start !important;
    align-items: flex-start !important;
    padding: 74px var(--sq-page-x) 150px var(--sq-page-x) !important;
  }

  #zonely_stepper_form,
  #zonely_stepper_form [data-zonely-stepper-element="content"] > .w-100 {
    width: min(100%, var(--sq-content-max)) !important;
    max-width: var(--sq-content-max) !important;
    margin: 0 !important;
  }

  #zonely_stepper_form .fv-row,
  #zonely_stepper_form .mb-10,
  #zonely_stepper_form .mb-6,
  #zonely_stepper_form .mb-5 {
    margin-bottom: 34px !important;
  }

  label,
  .form-label,
  .fs-6.form-label,
  #zonely_stepper_form label,
  #zonely_stepper_form .form-label,
  #zonely_stepper_form .fs-6,
  #zonely_stepper_form .fw-bold,
  #zonely_stepper_form .fw-bolder,
  #zonely_stepper_form .fw-semibold {
    color: var(--sq-text-main) !important;
    font-family: var(--sq-font) !important;
    font-size: 18px !important;
    font-weight: 500 !important;
    line-height: 1.35 !important;
    letter-spacing: -.012em !important;
  }

  #zonely_stepper_form .text-muted,
  #zonely_stepper_form .text-gray-600,
  #zonely_stepper_form .small {
    color: var(--sq-text-muted) !important;
    font-size: 16px !important;
    font-weight: 400 !important;
  }

  .form-control,
  .form-select,
  .form-control.form-control-solid,
  .form-control.form-control-lg.form-control-solid,
  #lang_setup_select {
    width: min(100%, 1040px) !important;
    min-height: 72px !important;
    padding: 0 24px !important;
    border-radius: 18px !important;
    border: 1px solid var(--sq-border) !important;
    background: var(--sq-input-bg) !important;
    color: var(--sq-text-main) !important;
    font-family: var(--sq-font) !important;
    font-size: 20px !important;
    font-weight: 400 !important;
    letter-spacing: -.01em !important;
    box-shadow: none !important;
  }

  .form-control::placeholder {
    color: var(--sq-text-soft) !important;
    opacity: 1 !important;
  }

  .form-control:focus,
  .form-select:focus,
  #lang_setup_select:focus {
    border-color: color-mix(in srgb, var(--sq-primary) 56%, transparent) !important;
    box-shadow: 0 0 0 4px color-mix(in srgb, var(--sq-primary) 8%, transparent) !important;
  }

  .sq-lang-select-wrap,
  #lang_setup_select {
    width: min(100%, 720px) !important;
    max-width: 720px !important;
  }

  .form-check.form-switch .form-check-input,
  .form-switch .form-check-input {
    width: 72px !important;
    height: 40px !important;
    cursor: pointer !important;
  }

  .btn-group .btn,
  .btn.btn-outline-secondary {
    min-height: 64px !important;
    font-size: 18px !important;
    font-weight: 500 !important;
    border-radius: 16px !important;
  }

  .card-game-button {
    width: 170px !important;
    height: 304px !important;
  }

  .game-title {
    font-family: var(--sq-heading-font) !important;
    font-size: 1.58rem !important;
    font-weight: 600 !important;
  }

  body > .sq-action-dock,
  .sq-action-dock {
    position: fixed !important;
    right: max(30px, env(safe-area-inset-right)) !important;
    bottom: max(30px, env(safe-area-inset-bottom)) !important;
    top: auto !important;
    left: auto !important;
    width: auto !important;
    height: auto !important;
    min-height: 0 !important;
    padding: 0 !important;
    margin: 0 !important;
    border: 0 !important;
    background: transparent !important;
    backdrop-filter: none !important;
    -webkit-backdrop-filter: none !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: flex-end !important;
    gap: 14px !important;
    z-index: 2147482000 !important;
    pointer-events: auto !important;
  }

  body > .sq-action-dock > .mr-2,
  body > .sq-action-dock > div:last-child,
  .sq-action-dock > .mr-2,
  .sq-action-dock > div:last-child {
    position: static !important;
    inset: auto !important;
    width: auto !important;
    margin: 0 !important;
    padding: 0 !important;
    border: 0 !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: flex-end !important;
    gap: 14px !important;
  }

  body > .sq-action-dock button,
  .sq-action-dock button {
    min-width: 174px !important;
    min-height: 64px !important;
    padding: 0 30px !important;
    margin: 0 !important;
    border: 0 !important;
    border-radius: 18px !important;
    background: var(--sq-primary) !important;
    color: var(--sq-primary-contrast) !important;
    font-family: var(--sq-font) !important;
    font-size: 18px !important;
    font-weight: 500 !important;
    letter-spacing: -.012em !important;
    box-shadow: 0 18px 44px rgba(0,0,0,.28) !important;
    opacity: 1 !important;
  }

  body > .sq-action-dock button:hover,
  body > .sq-action-dock button:focus,
  body > .sq-action-dock button:active,
  .sq-action-dock button:hover,
  .sq-action-dock button:focus,
  .sq-action-dock button:active {
    background: var(--sq-primary-hover) !important;
    color: var(--sq-primary-contrast) !important;
    border: 0 !important;
    opacity: 1 !important;
    transform: translateY(-1px) !important;
    outline: none !important;
  }

  body > .sq-action-dock [data-zonely-stepper-action="submit"] {
    display: none;
  }

  body > .sq-action-dock.is-final-step [data-zonely-stepper-action="submit"] {
    display: inline-flex;
  }

  body > .sq-action-dock.is-final-step [data-zonely-stepper-action="next"] {
    display: none !important;
  }

  .sq-install-final-status {
    margin-top: 22px;
    padding: 16px 18px;
    border-radius: 16px;
    border: 1px solid var(--sq-border);
    background: color-mix(in srgb, var(--sq-primary) 8%, transparent);
    color: var(--sq-text-main);
    font-size: 16px;
    line-height: 1.45;
  }

  .sq-install-final-status.is-error {
    background: rgba(239, 68, 68, .10);
    border-color: rgba(239, 68, 68, .35);
  }

  .sq-install-final-status.is-success {
    background: rgba(34, 197, 94, .10);
    border-color: rgba(34, 197, 94, .35);
  }

  .sq-install-progress {
    margin-top: 22px;
    display: none;
  }

  .sq-install-progress.is-active {
    display: block;
    position: fixed;
    right: max(30px, env(safe-area-inset-right));
    bottom: calc(max(30px, env(safe-area-inset-bottom)) + 86px);
    width: min(560px, calc(100vw - 60px));
    margin: 0;
    padding: 18px 20px;
    border: 1px solid var(--sq-border);
    border-radius: 18px;
    background: var(--sq-bg-soft);
    box-shadow: 0 22px 70px rgba(0,0,0,.38);
    z-index: 2147482100;
  }

  .sq-install-progress-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    margin-bottom: 10px;
    color: var(--sq-text-muted);
    font-size: 14px;
    line-height: 1.35;
  }

  .sq-install-progress-track {
    width: 100%;
    height: 12px;
    overflow: hidden;
    border-radius: 999px;
    border: 1px solid var(--sq-border);
    background: var(--sq-bg-soft);
  }

  .sq-install-progress-bar {
    width: 0%;
    height: 100%;
    border-radius: inherit;
    background: var(--sq-primary);
    transition: width .28s ease;
  }

  .swal2-popup {
    background: var(--sq-bg-soft) !important;
    color: var(--sq-text-main) !important;
    border: 1px solid var(--sq-border) !important;
    border-radius: 22px !important;
    box-shadow: 0 24px 80px rgba(0,0,0,.45) !important;
  }

  .swal2-html-container,
  .swal2-title {
    color: var(--sq-text-main) !important;
    font-family: var(--sq-font) !important;
    font-size: 17px !important;
    font-weight: 400 !important;
  }

  .swal2-confirm {
    background: var(--sq-primary) !important;
    color: var(--sq-primary-contrast) !important;
    border: 0 !important;
    border-radius: 14px !important;
    min-height: 48px !important;
    padding: 0 22px !important;
    font-family: var(--sq-font) !important;
    font-weight: 500 !important;
  }

  .sq-db-selector {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 16px;
    margin-bottom: 26px;
  }

  .sq-db-option {
    position: relative;
    display: block;
    margin: 0;
    cursor: pointer;
  }

  .sq-db-option input {
    position: absolute;
    opacity: 0;
    pointer-events: none;
  }

  .sq-db-option-body {
    min-height: 148px;
    padding: 22px;
    display: flex;
    gap: 16px;
    align-items: flex-start;
    border: 1px solid var(--sq-border);
    border-radius: 16px;
    background: var(--sq-bg-soft);
    color: var(--sq-text-main);
    transition: border-color .18s ease, background .18s ease, box-shadow .18s ease, transform .18s ease;
  }

  .sq-db-option:hover .sq-db-option-body,
  .sq-db-option input:checked + .sq-db-option-body {
    border-color: var(--sq-primary);
    background: color-mix(in srgb, var(--sq-primary) 8%, transparent);
    box-shadow: 0 0 0 1px color-mix(in srgb, var(--sq-primary) 12%, transparent);
  }

  .sq-db-option input:checked + .sq-db-option-body {
    transform: translateY(-1px);
  }

  .sq-db-option-icon {
    width: 44px;
    height: 44px;
    flex: 0 0 44px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 14px;
    background: color-mix(in srgb, var(--sq-primary) 10%, transparent);
    color: var(--sq-primary);
    font-size: 18px;
  }

  .sq-db-option-title {
    display: block;
    margin-bottom: 7px;
    font-size: 18px;
    line-height: 1.25;
    font-weight: 600;
    color: var(--sq-text-main);
  }

  .sq-db-option-desc {
    display: block;
    font-size: 14px;
    line-height: 1.5;
    color: var(--sq-text-muted);
  }

  .sq-db-fields {
    padding-top: 8px;
  }

  .sq-db-fields.d-none {
    display: none !important;
  }

  .sq-db-test-panel {
    margin-top: 24px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    flex-wrap: wrap;
  }

  .sq-db-test-help {
    margin: 0;
    color: var(--sq-text-muted);
    font-size: 14px;
    line-height: 1.45;
    min-width: 0;
  }

  .sq-db-test-result {
    margin-top: 14px;
    white-space: pre-wrap;
    overflow-wrap: anywhere;
    line-height: 1.45;
  }

  .sq-db-file-box {
    margin-top: 30px;
    padding: 20px;
    border: 1px solid var(--sq-border);
    border-radius: 16px;
    background: var(--sq-bg-soft);
  }

  .sq-db-file-head {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 16px;
    margin-bottom: 16px;
  }

  .sq-db-file-title {
    margin: 0 0 6px;
    color: var(--sq-text-main);
    font-size: 17px;
    font-weight: 600;
  }

  .sq-db-file-text {
    margin: 0;
    color: var(--sq-text-muted);
    font-size: 14px;
    line-height: 1.45;
  }

  .sq-db-code {
    min-height: 118px !important;
    padding: 16px !important;
    font-family: Consolas, "Courier New", monospace !important;
    font-size: 13px !important;
    line-height: 1.45 !important;
    resize: vertical;
  }

  .sq-db-modal .modal-content {
    background: var(--sq-bg-soft);
    color: var(--sq-text-main);
    border: 1px solid var(--sq-border);
    border-radius: 18px;
  }

  .sq-db-modal .modal-header,
  .sq-db-modal .modal-footer {
    border-color: var(--sq-border);
  }

  .sq-db-modal .btn-close {
    filter: invert(1);
    opacity: .75;
  }

  .sq-xampp-list {
    margin: 0;
    padding-left: 20px;
    color: var(--sq-text-muted);
    font-size: 15px;
    line-height: 1.65;
  }

  .sq-xampp-list strong,
  .sq-db-modal code {
    color: var(--sq-text-main);
  }

  .sq-db-warning {
    margin-top: 18px;
    padding: 14px 16px;
    border-radius: 14px;
    border: 1px solid rgba(245, 158, 11, .38);
    background: rgba(245, 158, 11, .09);
    color: var(--sq-text-main);
    font-size: 14px;
    line-height: 1.5;
  }

  @media (max-width: 992px) {
    :root { --sq-page-x: clamp(20px, 5vw, 38px); }
    .sq-install-head {
      min-height: 160px !important;
      padding: 34px var(--sq-page-x) 30px !important;
    }
    #zonely_stepper > .d-flex.flex-row-fluid {
      padding: 48px var(--sq-page-x) 140px var(--sq-page-x) !important;
    }
    body > .sq-action-dock,
    .sq-action-dock {
      right: 14px !important;
      bottom: 14px !important;
      gap: 10px !important;
    }
    body > .sq-action-dock button,
    .sq-action-dock button {
      min-width: 128px !important;
      min-height: 56px !important;
      padding: 0 16px !important;
      font-size: 14px !important;
      border-radius: 15px !important;
    }
    .sq-install-progress.is-active {
      right: 14px;
      bottom: 84px;
      width: calc(100vw - 28px);
      padding: 15px 16px;
      border-radius: 16px;
    }

    .sq-db-selector {
      grid-template-columns: 1fr;
    }

    .sq-db-file-head {
      display: block;
    }

    .sq-db-file-head .btn {
      width: 100%;
      margin-top: 14px;
    }
  }

  /* Marketing selector alignment fix */
  .sq-method-selector {
    width: 100% !important;
    display: grid !important;
    grid-template-columns: repeat(6, minmax(0, 1fr)) !important;
    gap: 12px !important;
    margin-bottom: 24px !important;
  }

  .sq-method-selector > label.btn {
    width: 100% !important;
    max-width: none !important;
    min-width: 0 !important;
    min-height: 60px !important;
    height: 60px !important;
    margin: 0 !important;
    padding: 0 18px !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    text-align: center !important;
    white-space: nowrap !important;
    line-height: 1.15 !important;
  }

  .sq-method-selector > label.btn .btn-check {
    position: absolute !important;
    pointer-events: none !important;
  }

  @media (max-width: 1200px) {
    .sq-method-selector {
      grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
    }
  }

  @media (max-width: 768px) {
    .sq-method-selector {
      grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
    }
  }

  @media (max-width: 480px) {
    .sq-method-selector {
      grid-template-columns: 1fr !important;
    }
  }

  .sq-complete-icon {
    font-size: 44px !important;
    line-height: 1 !important;
    font-weight: 600 !important;
  }


  #zonely_stepper_form .form-switch .form-check-input {background-color:var(--za-well);border-color:var(--za-border)}
  #zonely_stepper_form .form-switch .form-check-input:checked {background-color:var(--za-accent);border-color:var(--za-accent)}
  #zonely_stepper_form .form-switch .form-check-input:focus {box-shadow:0 0 0 4px color-mix(in srgb,var(--za-accent) 18%,transparent)}
  .sq-db-box {width:100%;max-width:720px;margin:0;text-align:left}
  #wizardAlert[data-tone="success"] {
    background:color-mix(in srgb, var(--za-positive) 19%, var(--za-surface));
    color:color-mix(in srgb, var(--za-positive) 52%, var(--za-text));
  }
  #wizardAlert[data-tone="error"] {
    background:color-mix(in srgb, #db5369 14%, var(--za-surface));
    color:color-mix(in srgb, #db5369 55%, var(--za-text));
  }
  #wizardAlert {font:500 15px/1.5 var(--sq-font);overflow-wrap:anywhere}
  #wizardAlert button {padding:8px 12px;color:inherit;font:inherit}
  #zonely_stepper_form .sq-setup-test {
    display:inline-flex;align-items:center;justify-content:center;min-height:48px;
    padding:12px 18px;border:0;border-radius:12px;font:500 15px/1.5 var(--sq-font);
    background:color-mix(in srgb,var(--sq-primary) 28%,var(--za-surface));
    color:var(--sq-text-main);cursor:pointer;transition:background .18s;
  }
  #zonely_stepper_form .sq-setup-test:hover {background:color-mix(in srgb,var(--sq-primary) 38%,var(--za-surface))}
  #zonely_stepper_form .sq-setup-test:disabled {opacity:.65;cursor:wait}
  body > .sq-action-dock button[data-zonely-stepper-action="previous"] {
    background:var(--za-well)!important;color:var(--za-text)!important;
  }
  body > .sq-action-dock button[data-zonely-stepper-action="previous"]:hover {background:var(--za-row)!important}
  body > .sq-action-dock button:disabled {
    background:var(--za-soft)!important;color:var(--za-muted)!important;box-shadow:none!important;
    opacity:1!important;cursor:not-allowed;pointer-events:none;
  }
  body > .sq-action-dock button:focus-visible, #zonely_stepper_form .sq-setup-test:focus-visible {
    outline:2px solid var(--za-text)!important;outline-offset:3px;
  }

  .sq-db-grid { display:grid; grid-template-columns:minmax(0,1fr) minmax(100px, .48fr); gap:16px; font-size:15px; font-weight:500; line-height:1.5 }
  .sq-db-grid label {display:grid;gap:6px;min-width:0}
  #zonely_stepper_form .sq-db-grid input {min-width:0;max-width:100%!important;width:100%!important}
  body:has(> .sq-action-dock) .sq-install-main {padding-bottom:0!important}
  body > .sq-action-dock {left:0!important;right:0!important;bottom:0!important;box-sizing:border-box!important;width:100%!important;justify-content:flex-end!important;padding:12px clamp(12px,3.6vw,56px) max(12px,env(safe-area-inset-bottom))!important;background:var(--za-top)!important;border-top:1px solid var(--sq-border)!important;border-radius:0!important}
  html:has(.sq-install-page) {scroll-padding-bottom:112px}
  .sq-install-page #zonely_stepper_form {padding-bottom:105px!important}
  @media(max-width:530px){
    body > .sq-action-dock {gap:8px!important}
    body > .sq-action-dock button {font-size:14px!important;padding-inline:12px!important;min-width:0!important}
  }

  .sq-db-grid .sq-wide {grid-column:1/-1}
  body #zonely_stepper_form [data-zonely-stepper-element="content"][hidden],body .sq-action-dock button[hidden] {display:none!important}
  @media(max-width:520px){.sq-db-grid {grid-template-columns:1fr}}
        #zonely_stepper_form [data-zonely-stepper-element="content"] > .w-100 > .pb-10.pb-lg-15{display:none!important}
        #zonely_stepper_form [hidden]{display:none!important}
        #zonely_stepper_form [data-zonely-stepper-element="content"].current{display:block!important}
        fieldset.sq-db-grid{margin:0;min-width:0;padding:0;border:0}
        .sq-db-tools {display:flex;flex-wrap:wrap;align-items:center;gap:12px 18px;margin-top:20px;font-size:14px;font-weight:500;line-height:1.5}
        #zonely_stepper_form .card-game-button:has(input:checked){outline:2px solid var(--sq-primary);outline-offset:2px}
        @media(max-width:520px){.sq-db-grid{gap:12px}.sq-db-tools .sq-setup-test{width:100%}}
  <?php if($p2Continue || !empty($p2Bound)||!empty($p2Error)||isset($err)||isset($ok)): ?>.sq-install-main{animation:none!important;opacity:1!important;transform:none!important}.sq-welcome-screen{display:none!important}<?php endif ?>
</style>
</head>
<body class="dark-theme">
<div class="sq-install-page">
  <div class="sq-welcome-screen" id="sqWelcomeScreen" aria-hidden="true">
    <div class="sq-welcome-copy"><?php echo $setupHtml('Kuruluma Hoşgeldiniz!'); ?></div>
  </div>
  <div class="sq-install-shell">

    <div class="sq-install-main">
      <div class="sq-install-head">

        <div class="d-flex flex-column-fluid">
          <div class="">
            <h3 class="fw-bolder text-dark display-6 sq-install-title-row">
              <span id="sqInstallDynamicTitle"><?php echo $setupHtml('Diller'); ?></span>
            </h3>
          </div>
        </div>
      </div>
      <div class="stepper stepper-1  d-flex flex-column flex-xl-row flex-row-fluid display-6" id="zonely_stepper" data-zonely-stepper="true">
        <div class="d-flex flex-row-fluid justify-content-start align-items-start">
          <form class="pt-10 w-100 w-md-400px w-xl-600px fv-plugins-bootstrap5 fv-plugins-framework" novalidate="novalidate" id="zonely_stepper_form" method="post" autocomplete="off">
            <div class="current" data-zonely-stepper-element="content">
              <div class="w-100">
                <div class="pb-10 pb-lg-15">
                  <h3 class="fw-bold text-gray-900 display-6"><?= $setupHtml("Diller"); ?></h3>
                </div>
                <?php
                if (session_status() === PHP_SESSION_NONE) session_start();

                if (!function_exists('setupLangFlagEmoji')) {
                  function setupLangFlagEmoji(string $locale): string
                  {
                    $locale = str_replace('-', '_', trim($locale));
                    $parts = explode('_', $locale);
                    $code = strtoupper($parts[1] ?? $parts[0] ?? '');
                    if (!preg_match('/^[A-Z]{2}$/', $code)) return '';
                    $out = '';
                    for ($i = 0; $i < 2; $i++) {
                      $out .= '&#' . (127397 + ord($code[$i])) . ';';
                    }
                    return $out;
                  }
                }

                if (!function_exists('setupLangLabel')) {
                  function setupLangLabel(string $locale): string
                  {
                    $labels = [
                      'cs_CZ' => 'Čeština',
                      'de_DE' => 'Deutsch',
                      'en_US' => 'English',
                      'es_ES' => 'Español',
                      'fr_FR' => \mvc_i18n_label('ui_cca3d3a0927d3a3e'),
                      'hi_IN' => 'हिन्दी',
                      'hu_HU' => 'Magyar',
                      'it_IT' => 'Italiano',
                      'ja_JP' => '日本語',
                      'nb_NO' => 'Norsk',
                      'nl_NL' => 'Nederlands',
                      'pl_PL' => 'Polski',
                      'pt_BR' => 'Português (Brasil)',
                      'ro_RO' => 'Română',
                      'ru_RU' => 'Русский',
                      'sv_SE' => 'Svenska',
                      'tr_TR' => \mvc_i18n_label('ui_b194e1b72463f3d5'),
                      'vi_VN' => 'Tiếng Việt',
                      'zh_CN' => '中文 (简体)'
                    ];
                    return $labels[$locale] ?? str_replace('_', '-', $locale);
                  }
                }

                $langs = [
                  ['name' => 'cs_CZ', 'is_active' => 1, 'is_default' => 0],
                  ['name' => 'de_DE', 'is_active' => 1, 'is_default' => 0],
                  ['name' => 'en_US', 'is_active' => 1, 'is_default' => 0],
                  ['name' => 'es_ES', 'is_active' => 1, 'is_default' => 0],
                  ['name' => 'fr_FR', 'is_active' => 1, 'is_default' => 0],
                  ['name' => 'hi_IN', 'is_active' => 1, 'is_default' => 0],
                  ['name' => 'hu_HU', 'is_active' => 1, 'is_default' => 0],
                  ['name' => 'it_IT', 'is_active' => 1, 'is_default' => 0],
                  ['name' => 'ja_JP', 'is_active' => 1, 'is_default' => 0],
                  ['name' => 'nb_NO', 'is_active' => 1, 'is_default' => 0],
                  ['name' => 'nl_NL', 'is_active' => 1, 'is_default' => 0],
                  ['name' => 'pl_PL', 'is_active' => 1, 'is_default' => 0],
                  ['name' => 'pt_BR', 'is_active' => 1, 'is_default' => 0],
                  ['name' => 'ro_RO', 'is_active' => 1, 'is_default' => 0],
                  ['name' => 'ru_RU', 'is_active' => 1, 'is_default' => 0],
                  ['name' => 'sv_SE', 'is_active' => 1, 'is_default' => 0],
                  ['name' => 'tr_TR', 'is_active' => 1, 'is_default' => 1],
                  ['name' => 'vi_VN', 'is_active' => 1, 'is_default' => 0],
                  ['name' => 'zh_CN', 'is_active' => 1, 'is_default' => 0],
                ];

                try {
                  if (isset($db) && $db instanceof PDO) {
                    $dbLangs = $db->query("SELECT name, COALESCE(is_active,1) AS is_active, COALESCE(is_default,0) AS is_default FROM languages ORDER BY CASE WHEN row_order IS NULL THEN 1 ELSE 0 END, row_order ASC, id DESC")->fetchAll(PDO::FETCH_ASSOC);
                    if (!empty($dbLangs)) $langs = $dbLangs;
                  }
                } catch (Throwable $e) {}

                if (empty($_SESSION['countryFlags'])) {
                  $defaultName = null;
                  foreach ($langs as $l) {
                    if (!empty($l['is_default'])) {
                      $defaultName = $l['name'];
                      break;
                    }
                  }
                  $_SESSION['countryFlags'] = $defaultName ?: ($langs[0]['name'] ?? 'tr_TR');
                }
                ?>
                <div class="sq-lang-select-wrap">
                  <select class="form-select form-control form-control-lg form-control-solid" id="lang_setup_select" name="lang_setup">
                    <?php foreach ($langs as $lang):
                      $nameslang = (string)($lang['name'] ?? '');
                      if ($nameslang === '') continue;
                      $isActive = (int)($lang['is_active'] ?? 1) === 1;
                      $selected = ($nameslang === $_SESSION['countryFlags']) ? 'selected' : '';
                      $disabled = $isActive ? '' : 'disabled';
                    ?>
                      <option value="<?= htmlspecialchars($nameslang, ENT_QUOTES); ?>" <?= $selected; ?> <?= $disabled; ?>><?= setupLangFlagEmoji($nameslang); ?> <?= htmlspecialchars(setupLangLabel($nameslang), ENT_QUOTES, 'UTF-8'); ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
<?php $esc=static fn($value)=>htmlspecialchars((string)$value,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8'); ?>
              </div>
            </div>
                <input type="hidden" name="_p2" value="<?=$esc($_SESSION['p2_form'])?>">
            <div class="" data-zonely-stepper-element="content" hidden>
              <div class="w-100">
                <div class="pb-10 pb-lg-15">
                  <h3 class="fw-bold text-gray-900 display-6"><?= $setupHtml("Site Bilgileri"); ?></h3>
                </div>
                <div class="fv-row mb-10 fv-plugins-icon-container">
                  <label class="fs-6 form-label fw-bold text-gray-900"><?= $setupHtml("Ekip Adı"); ?></label>
                  <input type="text" class="form-control form-control-lg form-control-solid " name="comnpanyname" placeholder="<?= $setupHtml("Ekibinizin adını girin."); ?>" value="">
                  <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback"></div>
                </div>
                <div class="fv-row mb-10 fv-plugins-icon-container">
                  <label class="fs-6 form-label fw-bold text-gray-900"><?= $setupHtml("Ofis Adresi"); ?></label>
                  <input type="text" class="form-control form-control-lg form-control-solid " name="address1">
                  <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback"></div>
                </div>
                <div class="d-flex mb-10 align-items-center justify-content-between">
                  <div>
                    <span class="fs-6 fw-bold text-gray-800"><?= $setupHtml("Bakım Modu"); ?>:</span>
                  </div>
                  <div class="fv-row fv-plugins-icon-container">
                    <label class="form-check form-switch form-check-custom form-check-solid">
                      <input class="form-check-input" type="checkbox" id="checkttl3" name="maintenance" value="1" checked />
                    </label>
                  </div>
                </div>
              </div>
            </div>


            <div class="" data-zonely-stepper-element="content" hidden>
              <div class="w-100">

                <div class="pb-10 pb-lg-15">
                  <h3 class="fw-bold text-gray-900 display-6"><?= $setupHtml("Sektör Seçimi"); ?></h3>
                </div>

                <label class="fs-6 form-label fw-bold text-gray-900"><?= $setupHtml("Pazarlama Sistemleri"); ?></label>
                <div class="sq-method-selector mb-6" data-zonely-buttons="true" data-zonely-buttons-target="[data-zonely-button]">
                  <label class="btn btn-outline-secondary text-muted text-hover-white text-active-white btn-outline btn-active-dark active" data-zonely-button="true">
                    <input class="btn-check" type="radio" name="method" value="1" checked />
                    <?= $setupHtml("Oyun İçi"); ?>
                  </label>
                  <label class="btn btn-outline-secondary text-muted text-hover-white text-active-white btn-outline btn-active-dark" data-zonely-button="true">
                    <input class="btn-check" type="radio" name="method" value="2" />
                    <?= $setupHtml("Dijital"); ?>
                  </label>
                  <label class="btn btn-outline-secondary text-muted text-hover-white text-active-white btn-outline btn-active-dark" data-zonely-button="true">
                    <input class="btn-check" type="radio" name="method" value="6" />
                    <?= $setupHtml("SMM Panel"); ?>
                  </label>
                </div>

                <div id="game-selector" class="mb-6">
                  <label class="fs-6 form-label fw-bold text-gray-900"><?= $setupHtml("Oyun"); ?> <?= $setupHtml("Seçiniz"); ?></label>
                  <div class="d-flex flex-wrap gap-4 mb-6" data-zonely-buttons="true" data-zonely-buttons-target="[data-zonely-button]">

                    <label class="btn p-0 position-relative overflow-hidden rounded card-game-button" data-zonely-button="true">
                      <input type="radio" class="btn-check" name="game" value="minecraft" />
                      <div class="card-game-bg card-shadow" style="background-image:url('/Files/Assets/img/admin/themes/minecraft.png')">

                        <div class="card-game-overlay"></div><span class="game-title"><?= $setupHtml("Minecraft"); ?></span>
                      </div>
                    </label>

                    <label class="btn p-0 position-relative overflow-hidden rounded card-game-button" data-zonely-button="true">
                      <input type="radio" class="btn-check" name="game" value="fivem" />
                      <div class="card-game-bg card-shadow" style="background-image:url('/Files/Assets/img/admin/themes/fivem.png?v=20261128')">
                        <div class="card-game-overlay"></div><span class="game-title"><?= $setupHtml("FiveM"); ?></span>
                      </div>
                    </label>

                    <label class="btn p-0 position-relative overflow-hidden rounded card-game-button" data-zonely-button="true">
                      <input type="radio" class="btn-check" name="game" value="gtavi" />
                      <div class="card-game-bg card-shadow" style="background-image:url('/Files/Assets/img/admin/themes/gta-vi.png')">
                        <div class="card-game-overlay"></div>
                        <span class="game-title">GTA VI</span>
                      </div>
                    </label>

                    <label class="btn p-0 position-relative overflow-hidden rounded card-game-button" data-zonely-button="true">
                      <input type="radio" class="btn-check" name="game" value="csgo" />
                      <div class="card-game-bg card-shadow" style="background-image:url('/Files/Assets/img/admin/themes/csgo.png')">
                        <div class="card-game-overlay"></div><span class="game-title"><?= $setupHtml("CS:GO"); ?></span>
                      </div>
                    </label>

                    <label class="btn p-0 position-relative overflow-hidden rounded card-game-button" data-zonely-button="true">
                      <input type="radio" class="btn-check" name="game" value="rust" />
                      <div class="card-game-bg card-shadow" style="background-image:url('/Files/Assets/img/admin/themes/rust.png')">
                        <div class="card-game-overlay"></div><span class="game-title"><?= $setupHtml("Rust"); ?></span>
                      </div>
                    </label>
                    <label class="btn p-0 position-relative overflow-hidden rounded card-game-button" data-zonely-button="true">
                      <input type="radio" class="btn-check" name="game" value="hytale" />
                      <div class="card-game-bg card-shadow" style="background-image:url('/Files/Assets/img/admin/themes/hytale.png')">

                        <div class="card-game-overlay"></div><span class="game-title"><?= $setupHtml("Hytale"); ?></span>
                      </div>
                    </label>


                    <label class="btn p-0 position-relative overflow-hidden rounded card-game-button" data-zonely-button="true">
                      <input type="radio" class="btn-check" name="game" value="arksurvival" />
                      <div class="card-game-bg card-shadow" style="background-image:url('/Files/Assets/img/admin/themes/arksurvival.png')">
                        <div class="card-game-overlay"></div><span class="game-title"><?= $setupHtml("ARK: Survival"); ?></span>
                      </div>
                    </label>

                    <label class="btn p-0 position-relative overflow-hidden rounded card-game-button" data-zonely-button="true">
                      <input type="radio" class="btn-check" name="game" value="roblox" />
                      <div class="card-game-bg card-shadow" style="background-image:url('/Files/Assets/img/admin/themes/roblox.png')">
                        <div class="card-game-overlay"></div><span class="game-title"><?= $setupHtml("Roblox"); ?></span>
                      </div>
                    </label>

                    <label class="btn p-0 position-relative overflow-hidden rounded card-game-button" data-zonely-button="true">
                      <input type="radio" class="btn-check" name="game" value="garrysmod" />
                      <div class="card-game-bg card-shadow" style="background-image:url('/Files/Assets/img/admin/themes/garrysmod.png')">
                        <div class="card-game-overlay"></div><span class="game-title"><?= $setupHtml("Garry’s Mod"); ?></span>
                      </div>
                    </label>
                    <label class="btn p-0 position-relative overflow-hidden rounded card-game-button" data-zonely-button="true">
                      <input type="radio" class="btn-check" name="game" value="unturned" />
                      <div class="card-game-bg card-shadow" style="background-image:url('/Files/Assets/img/admin/themes/unturned.png')">
                        <div class="card-game-overlay"></div><span class="game-title"><?= $setupHtml("Unturned"); ?></span>
                      </div>
                    </label>

                  </div>
                </div>

              </div>
            </div>

            <div class="" data-zonely-stepper-element="content" hidden>
              <div class="w-100">

                <div class="pb-10 pb-lg-15">
                  <h3 class="fw-bold text-gray-900 display-6"><?= $setupHtml("İlk Yetkili Hesabı"); ?></h3>
                </div>
                <div id="authPreview" class="card d-none mb-4" style="max-width:560px;">
                  <div class="card-body d-flex align-items-center gap-3">
                    <img id="authAvatar" src="" alt="avatar"
                      style="width:56px;height:56px;border-radius:50%;object-fit:cover;display:none">
                    <div class="flex-grow-1">
                      <div class="fw-bold fs-4 mb-1" id="authDisplay">—</div>
                      <div class="text-muted small" id="authMeta">—</div>
                    </div>
                    <span class="badge bg-light-info badge-lg" id="authBadge">—</span>
                  </div>
                </div>
                <div id="authStatus" class="mb-4"></div>

                <div class="mb-6 d-none" id="auth-connect-wrap">
                  <div class="row g-5 mb-4 d-none" id="rbxCredsRow">
                    <div class="col-md-6">
                      <label class="form-label fs-6 fw-bold">Roblox OAuth 2.0 Client ID</label>
                      <input type="text" class="form-control form-control-lg" id="rbx_client_id" placeholder="ROBLOX_CLIENT_ID">
                    </div>
                    <div class="col-md-6">
                      <label class="form-label fs-6 fw-bold">Roblox OAuth 2.0 Client Secret</label>
                      <input type="password" class="form-control form-control-lg" id="rbx_client_secret" placeholder="ROBLOX_CLIENT_SECRET">
                    </div>
                  </div>

                  <div class="d-flex flex-wrap gap-3" id="authButtons">
                    <button type="button" class="btn btn-secondary d-none" id="btnFiveMConnect"><?= $setupHtml("CFX Giriş Yap"); ?></button>
                    <button type="button" class="btn btn-danger d-none" id="btnRobloxConnect" disabled><?= $setupHtml("Roblox ile giriş yap"); ?></button>
                    <button type="button" class="btn btn-dark d-none" id="btnSteamConnect"><?= $setupHtml("Steam ile giriş yap"); ?></button>
                  </div>
                  <input type="hidden" name="auth_provider" id="auth_provider" value="">
                  <input type="hidden" name="auth_avatar" id="auth_avatar" value="">

                  <input type="hidden" name="steam_id" id="steam_id" value="">
                  <input type="hidden" name="steam_username" id="steam_username" value="">
                  <input type="hidden" name="steam_avatar" id="steam_avatar" value="">

                  <input type="hidden" name="roblox_id" id="roblox_id" value="">
                  <input type="hidden" name="roblox_username" id="roblox_username" value="">
                  <input type="hidden" name="roblox_display" id="roblox_display" value="">
                  <input type="hidden" name="roblox_avatar" id="roblox_avatar" value="">

                  <input type="hidden" name="cfx_user_id" id="cfx_user_id" value="">
                  <input type="hidden" name="cfx_username" id="cfx_username" value="">
                  <input type="hidden" name="cfx_avatar" id="cfx_avatar" value="">
                </div>

                <div class="step3-fields oyunici d-none" id="boxNick" style="display:none;">
                  <div class="fv-row">
                    <label class="form-label fs-6 fw-bolder text-dark pt-5"><?php echo $setupHtml('Kullanıcı Adı'); ?></label>
                    <input class="form-control form-control-lg form-control-solid" type="text" name="nick" minlength="3" autocomplete="off" />
                  </div>
                </div>

                <div class="step3-fields diger d-none" id="boxNameSurname">
                  <div class="fv-row">
                    <label class="form-label fs-6 fw-bolder text-dark pt-5"><?php echo $setupHtml('Adın'); ?></label>
                    <input class="form-control form-control-lg form-control-solid" type="text" name="subname" minlength="3" autocomplete="off" />
                  </div>
                  <div class="fv-row mb-5">
                    <label class="form-label fs-6 fw-bolder text-dark pt-5"><?php echo $setupHtml('Soy Adın'); ?></label>
                    <input class="form-control form-control-lg form-control-solid" type="text" name="lastname" autocomplete="off" />
                  </div>
                </div>

                <div id="boxEmailPass">
                  <div class="fv-row mb-5">
                    <label class="form-label fs-6 fw-bolder text-dark pt-5"><?= $setupHtml("E-mail"); ?></label>
                    <input class="form-control form-control-lg form-control-solid" type="email" name="email" data-owner-email autocomplete="email" maxlength="254" />
                  </div>

                  <div id="zonely_password_meter_example" class="fv-row mb-10" data-zonely-password-meter="true">
                    <label class="form-label fs-6 fw-bolder text-dark pt-5"><?php echo $setupHtml('Şifren'); ?></label>
                    <div class="position-relative mb-3">
                      <input class="form-control form-control-lg form-control-solid" type="password" name="password" minlength="4" autocomplete="off">
                      <span class="btn btn-sm btn-icon position-absolute translate-middle top-50 end-0 me-n2" data-zonely-password-meter-control="visibility">
                        <div></div>
                        <div class="d-none"></div>
                      </span>
                    </div>
                  </div>

                  <div id="zonely_password_meter_example" class="fv-row mb-10" data-zonely-password-meter="true">
                    <label class="form-label fs-6 fw-bolder text-dark pt-5"><?php echo $setupHtml('Şifren (Tekrar)'); ?></label>
                    <div class="position-relative mb-3">
                      <input class="form-control form-control-lg form-control-solid" type="password" name="cpassword" autocomplete="off">
                      <span class="btn btn-sm btn-icon position-absolute translate-middle top-50 end-0 me-n2" data-zonely-password-meter-control="visibility">
                        <div></div>
                        <div class="d-none"></div>
                      </span>
                    </div>
                  </div>
                </div>

              </div>
            </div>



            <div class="" data-zonely-stepper-element="content" hidden>
              <div class="w-100">
                <div class="pb-10 pb-lg-15">
                  <h3 class="fw-bold text-gray-900 display-6"><?= $setupHtml("İletişim Bilgileri"); ?></h3>
                </div>
                <div class="row">
                  <div class="step4-fields oyunici d-none">
                    <div class="fv-row mb-6">
                      <label class="form-label fs-6 fw-bolder text-dark pt-5"><?php echo $setupHtml('Sunucu Giriş IP Adresi'); ?></label>
                      <input class="form-control form-control-lg form-control-solid" type="text" placeholder="<?= $setupHtml("Sunucunuza giriş yapılan ip adresini girin."); ?>" name="ipadress" autocomplete="off" />
                    </div>
                  </div>
                  <div class="col-xl-6">
                    <div class="mb-10">
                      <label class="fs-6 form-label fw-bold text-gray-900"><?= $setupHtml("Mail Adresi"); ?></label>
                      <input type="email" class="form-control form-control-lg form-control-solid " name="channelemail">
                    </div>
                  </div>
                  <div class="col-xl-6">
                    <div class="mb-10">
                      <label class="fs-6 form-label fw-bold text-gray-900"><?= $setupHtml("Telefon Numarası"); ?></label>
                      <input class="form-control form-control-lg form-control-solid " name="channelphone">
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <section data-zonely-stepper-element="content" id="dbStep" hidden>
                <div class="sq-db-box">
                    <?php if (!empty($known['setup_hash'])): ?>
                    <p class="mb-3" role="note"><?= $setupLocale === 'tr_TR'
                        ? 'Yarım kalan kuruluma devam etmek için daha önce kullandığınız veritabanı bilgilerini girin.'
                        : 'To resume setup, enter the database details you used previously.' ?></p>
                    <?php endif ?>
                    <fieldset class="sq-db-grid" id="dbFields">
                        <?php foreach(['host'=>['Sunucu','localhost'],'port'=>['Port','3306'],'dbname'=>['Veritabanı adı',''],'username'=>['Kullanıcı adı','']] as $field=>[$label,$value]): ?>
                            <label class="<?=in_array($field,['username','dbname'])?'sq-wide':''?>"><?=$setupHtml($label)?>
                                <input class="form-control form-control-solid" data-db="<?=$field?>" required <?=$field==='port'?'type="number" min="1" max="65535"':''?> value="<?=$esc($value)?>" autocomplete="off">
                            </label>
                        <?php endforeach ?>
                        <label class="sq-wide"><?= $setupHtml('Veritabanı parolası') ?><input class="form-control form-control-solid" data-db="password" type="password" autocomplete="new-password" required></label>
                    </fieldset>
                    <div class="sq-db-tools">
                        <button class="sq-setup-test" id="sqTestDatabase" type="button">
                           <?= $setupHtml('Veritabanını kontrol et') ?>
                        </button>
                    </div>
                </div>
            </section>
            </form>
        </div></div></div></div></div>
        <div id="wizardAlert" class="za-panel-notice" data-panel-notice data-tone="<?=isset($err)?'error':'success'?>" <?=isset($err)||isset($ok)?'':'hidden'?>>
            <p class="mb-0" role="status" data-panel-notice-text><?=$esc($err??$ok??'')?></p>
            <button type="button" class="btn" data-panel-notice-close aria-label="<?= $setupHtml('Bildirimi Kapat') ?>">×</button>
        </div>
        <div class="sq-action-dock">
            <div><button type="button" class="btn btn-lg btn-light-info" data-zonely-stepper-action="previous" hidden><?= $setupHtml('Önceki Adım') ?></button></div>
            <div><button type="button" class="btn btn-lg btn-light-info" data-zonely-stepper-action="next"><?= $setupHtml('Diğer Adım') ?></button></div>
        </div>
<script nonce="<?=$esc($p2Nonce)?>">
  (function() {
    const wrap = document.getElementById('auth-connect-wrap');
    const rbxRow = document.getElementById('rbxCredsRow');
    const btnCfx = document.getElementById('btnFiveMConnect');
    const btnRbx = document.getElementById('btnRobloxConnect');
    const btnSteam = document.getElementById('btnSteamConnect');

    const card = document.getElementById('authPreview');
    const pvImg = document.getElementById('authAvatar');
    const pvName = document.getElementById('authDisplay');
    const pvMeta = document.getElementById('authMeta');
    const pvBadg = document.getElementById('authBadge');

    const boxNick = document.getElementById('boxNick');
    const boxNameSurname = document.getElementById('boxNameSurname');
    const boxEmailPass = document.getElementById('boxEmailPass');

    const rbxIdEl = document.getElementById('rbx_client_id');
    const rbxSeEl = document.getElementById('rbx_client_secret');

    const ORIGIN = window.location.origin;
    const val = (n) => {
      const el = document.querySelector('input[name="' + n + '"]:checked');
      return el ? el.value : null;
    };
    const hide = (el) => {
      if (!el) return;
      el.classList.add('d-none');
      el.style.display = 'none';
    };
    const show = (el) => {
      if (!el) return;
      el.classList.remove('d-none');
      el.style.display = '';
    };
    const setHidden = (id, v) => {
      const el = document.getElementById(id);
      if (el) el.value = v || '';
    };
    const fillIfEmpty = (sel, value) => {
      if (!value) return;
      const el = document.querySelector(sel);
      if (el && (!el.value || el.value.trim() === '')) el.value = value;
    };

    function cleanId(s) {
      if (!s) return '';
      s = String(s);
      const i = s.indexOf(':');
      return i > 0 ? s.slice(i + 1) : s;
    }

    function pick() {
      for (let i = 0; i < arguments.length; i++) {
        const v = arguments[i];
        if (v !== undefined && v !== null && String(v).trim() !== '') return String(v);
      }
      return '';
    }

    function splitName(full) {
      const s = (full || '').trim().split(/\s+/);
      return (s.length <= 1) ? {
        first: s[0] || '',
        last: ''
      } : {
        first: s[0],
        last: s.slice(1).join(' ')
      };
    }

    function showCard(title, meta, badge, avatarUrl) {
      pvName.textContent = title || '—';
      pvMeta.textContent = meta || '—';
      pvBadg.textContent = badge || '—';
      if (avatarUrl) {
        pvImg.src = avatarUrl;
        pvImg.style.display = '';
      } else {
        pvImg.style.display = 'none';
      }
      show(card);
    }

    function gateRoblox() {
      const ok = !!(rbxIdEl && rbxSeEl && rbxIdEl.value.trim() && rbxSeEl.value.trim());
      if (btnRbx) btnRbx.disabled = !ok;
    }

    function resetUI() {
      [wrap, rbxRow, btnCfx, btnRbx, btnSteam, boxNick, boxNameSurname, boxEmailPass, card].forEach(hide);
    }

    function updateUI() {
      resetUI();

      const method = val('method');
      if (method !== '1') {
        show(boxNameSurname);
        show(boxEmailPass);
        return;
      }

      const game = val('game');
      if (!game) return;

      if (game === 'minecraft' || game === 'hytale' || game === 'gtavi') {
        show(boxNick);
        show(boxEmailPass);
        return;
      }

      show(wrap);

      if (game === 'fivem') {
        show(btnCfx);
      } else if (game === 'roblox') {
        show(rbxRow);
        show(btnRbx);
        gateRoblox();
      } else {
        show(btnSteam);
      }
    }


    function openPopup(url, name) {
      const w = 520,
        h = 680,
        y = window.top.outerHeight / 2 + window.top.screenY - (h / 2),
        x = window.top.outerWidth / 2 + window.top.screenX - (w / 2);
      return window.open(url, name, `width=${w},height=${h},left=${x},top=${y}`);
    }

    btnSteam?.addEventListener('click', () => {
      openPopup('/Files/Api/login.php?provider=steam&action=login&origin=' + encodeURIComponent(ORIGIN), 'steamLogin');
    });
    btnCfx?.addEventListener('click', () => {
      openPopup('/Files/Api/login.php?provider=cfx&action=login&origin=' + encodeURIComponent(ORIGIN), 'cfxLogin');
    });

    let rbxBusy = false;
    async function setupRobloxAndOpen() {
      if (rbxBusy) return;
      const cid = rbxIdEl?.value.trim() || '',
        sec = rbxSeEl?.value.trim() || '';
      if (!cid || !sec) return;
      rbxBusy = true;
      try {
        const fd = new FormData();
        fd.append('client_id', cid);
        fd.append('client_secret', sec);
        fd.append('origin', ORIGIN);
        const res = await fetch('/Files/Api/login.php?action=rbx_setup', {
          method: 'POST',
          body: fd,
          credentials: 'include'
        });
        const js = await res.json();
        if (!js || !js.ok || !js.token) throw new Error('rbx_setup_failed');
        openPopup('/Files/Api/login.php?provider=roblox&action=login&origin=' + encodeURIComponent(ORIGIN) + '&token=' + encodeURIComponent(js.token), 'rbxLogin');
      } catch (e) {
        console.warn('Roblox setup failed:', e);
        rbxBusy = false;
      }
    }
    btnRbx?.addEventListener('click', setupRobloxAndOpen);

    function handleAuthPayload(d) {
      if (!d || !d.provider) return;
      const p = String(d.provider).toLowerCase();
      if (['steam', 'cfx', 'roblox'].indexOf(p) === -1) return;
      if (d.type && d.type !== 'success') {
        console.warn('login not success:', d);
        return;
      }

      if (p === 'steam') {
        const id = pick(d.steam_id, d.steamid, d.id);
        const uname = pick(d.username, d.personaname, d.name);
        const avatar = pick(d.avatar, d.avatarfull, d.avatarmedium);
        setHidden('auth_provider', 'steam');
        setHidden('steam_id', id);
        setHidden('steam_username', uname);
        setHidden('steam_avatar', avatar);
        setHidden('auth_avatar', avatar);
        const nickEl = document.querySelector('input[name="nick"]');
        if (nickEl && !nickEl.value) nickEl.value = uname || id || '';
        if (id || uname) showCard(uname || id, 'Steam ID: ' + (id || '-'), 'STEAM', avatar);
        return;
      }

      if (p === 'cfx') {
        let idRaw = pick(d.user_id, d.id, d.identifier, d.accountId, d.account_id, d.guid);
        const id = cleanId(idRaw);
        const uname = pick(d.username, d.name, d.displayName, d.nickname, d.nick);
        const avatar = pick(d.avatar, d.avatarUrl, d.avatarURL, d.picture, d.photo, d.image);
        setHidden('auth_provider', 'cfx');
        setHidden('cfx_user_id', id);
        setHidden('cfx_username', uname);
        setHidden('cfx_avatar', avatar);
        setHidden('auth_avatar', avatar);
        const nm = (uname ? splitName(uname) : {
          first: '',
          last: ''
        });
        fillIfEmpty('input[name="subname"]', nm.first);
        fillIfEmpty('input[name="lastname"]', nm.last);
        fillIfEmpty('input[name="nick"]', uname || id || '');
        if (id || uname) showCard(uname || id, 'CFX ID: ' + (id || '-'), 'FIVEM', avatar);
        return;
      }

      if (p === 'roblox') {
        const id = pick(d.roblox_id, d.id);
        const uname = pick(d.username, d.name);
        const display = pick(d.display, d.display_name, d.displayName, uname);
        const email = pick(d.email);
        const avatar = pick(d.avatar, d.thumbnail, d.picture);
        setHidden('auth_provider', 'roblox');
        setHidden('roblox_id', id);
        setHidden('roblox_username', uname);
        setHidden('roblox_display', display);
        setHidden('roblox_avatar', avatar);
        setHidden('auth_avatar', avatar);
        const nm = splitName(display || uname);
        fillIfEmpty('input[name="subname"]', nm.first);
        fillIfEmpty('input[name="lastname"]', nm.last);
        fillIfEmpty('input[name="nick"]', display || uname || id || '');
        fillIfEmpty('input[name="email"]', email);
        if (id || uname || display) showCard(display || uname || id || '', 'Roblox ID: ' + (id || '-'), 'ROBLOX', avatar);
        rbxBusy = false;
        return;
      }
    }

    window.addEventListener('message', (ev) => {
        if(ev.origin!==ORIGIN)return;
      let d = ev.data;
      try {
        if (typeof d === 'string') d = JSON.parse(d);
      } catch (_) {}
      handleAuthPayload(d);
    }, false);
    try {
      const bc = new BroadcastChannel('auth-bridge');
      bc.onmessage = (ev) => {
        handleAuthPayload(ev.data);
      };
    } catch (_) {}
    window.addEventListener('storage', (ev) => {
      if (ev.key !== 'auth-bridge' || !ev.newValue) return;
      try {
        handleAuthPayload(JSON.parse(ev.newValue));
      } catch (_) {}
    });

    document.querySelectorAll('input[name="game"]').forEach(r => r.addEventListener('change', updateUI));
    document.querySelectorAll('input[name="method"]').forEach(r => r.addEventListener('change', () => {
      if (rbxIdEl) rbxIdEl.value = '';
      if (rbxSeEl) rbxSeEl.value = '';
      rbxBusy = false;
      gateRoblox();
      updateUI();
    }));
    rbxIdEl?.addEventListener('input', gateRoblox);
    rbxSeEl?.addEventListener('input', gateRoblox);

    document.addEventListener('DOMContentLoaded', updateUI);
  })();
</script>
<script nonce="<?=$esc($p2Nonce)?>">
(() => {
    const form=document.getElementById('zonely_stepper_form');
    const panes=[...form.querySelectorAll('[data-zonely-stepper-element="content"]')];
    const back=document.querySelector('[data-zonely-stepper-action="previous"]');
    const next=document.querySelector('[data-zonely-stepper-action="next"]');
    const heading=document.getElementById('sqInstallDynamicTitle');
    const activationErrors={
        "tr_TR": "Lisans doğrulanamadı. Alan adını ve HTTPS bağlantısını kontrol edin.",
        "en_US": "License verification failed. Check your domain and HTTPS connection.",
        "de_DE": "Lizenzprüfung fehlgeschlagen. Domain und HTTPS prüfen.",
        "fr_FR": "Échec de la vérification. Vérifiez le domaine et HTTPS.",
        "es_ES": "No se pudo verificar la licencia. Revisa el dominio y HTTPS.",
        "pt_BR": "Falha ao verificar a licença. Confira o domínio e o HTTPS.",
        "it_IT": "Verifica della licenza non riuscita. Controlla il dominio e HTTPS.",
        "nl_NL": "Controleer de domeinnaam en HTTPS-verbinding.",
        "cs_CZ": "Ověření licence selhalo. Zkontrolujte doménu a HTTPS.",
        "pl_PL": "Nie udało się zweryfikować licencji. Sprawdź domenę i HTTPS.",
        "ja_JP": "認証に失敗しました。ドメインと HTTPS を確認してください。",
        "zh_CN": "验证失败，请检查域名和 HTTPS 连接。",
        "ru_RU": "Лицензия не подтверждена. Проверьте домен и HTTPS.",
        "vi_VN": "Không thể xác minh giấy phép. Kiểm tra tên miền và HTTPS.",
        "hi_IN": "लाइसेंस सत्यापित नहीं हुआ। डोमेन और HTTPS जाँचें।",
        "hu_HU": "Sikertelen ellenőrzés. Ellenőrizze a domaint és a HTTPS-kapcsolatot.",
        "nb_NO": "Kontroller domenet og HTTPS-tilkoblingen.",
        "ro_RO": "Verificarea a eșuat. Verificați domeniul și conexiunea HTTPS.",
        "sv_SE": "Verifieringen misslyckades. Kontrollera domänen och HTTPS."
};
    const alert=document.getElementById('wizardAlert');
    const testButton=document.getElementById('sqTestDatabase');
    const fields=document.getElementById('dbFields');
    const inputs=[...fields.querySelectorAll('[data-db]')];
    const testLabel=testButton.textContent.trim();
    const csrf=form.elements.namedItem('_p2');
    const lang=form.elements.namedItem('lang_setup');
    const read=name=>form.elements.namedItem(name)?.value||'';
    const text=<?=json_encode(array_map($setupText,[
        'Diller','','Site bilgileri','Sektör seçimi','İlk yetkili hesabı','İletişim bilgileri','Veritabanı',
        'Önceki Adım','Diğer Adım','','','Kurulumu başlat','İşlem sürüyor…','',
        'Kontrol ediliyor…','Kurulum tamamlandı.','Yönetim paneli açılıyor…','Oyun seçin.','Hesabınızla giriş yapın.',
        'Şifreler eşleşmiyor.','İşlem tamamlanamadı. Tekrar deneyin.','',
        'Veritabanına bağlanıldı.','Bağlantı bilgilerini kontrol edin.','Kurulum sürüyor…',
        
    ]),JSON_HEX_TAG|JSON_HEX_AMP|JSON_UNESCAPED_UNICODE)?>;
    const labels=text.slice(0,7);
    labels.splice(1,1);
    const final=panes.length-1;
    const pendingDatabase=<?=json_encode(!empty($known['setup_hash']))?>;
    let step=0,linked=!pendingDatabase && <?=json_encode($p2Bound)?>;
    const loadedLocale=<?=json_encode($setupLocale, JSON_HEX_TAG|JSON_HEX_AMP)?>;
    lang.value=loadedLocale;
    lang.addEventListener('change',()=>{
        if (busy || step!==0 || lang.value===loadedLocale) return;
        const target=new URL(window.location.href);
        target.searchParams.set('setup_lang',lang.value);
        target.hash='';
        window.location.replace(target.href);
    });
    const passwordLabels=<?=json_encode([$setupText('Şifreyi göster'),$setupText('Şifreyi gizle')],JSON_HEX_TAG|JSON_HEX_AMP|JSON_UNESCAPED_UNICODE)?>;

    let busy=false,checked=false,completed=false;

    let noticeTimer;
    function notify(message='',tone='error'){
        clearTimeout(noticeTimer);
        alert.hidden=!message;
        alert.dataset.tone=tone;
        alert.querySelector('[data-panel-notice-text]').textContent=message;
        if(message&&tone!=='error')noticeTimer=setTimeout(()=>{alert.hidden=true},3500);
    }
    alert.querySelector('[data-panel-notice-close]').onclick=()=>notify();
    function controls(){
        back.hidden=step===0||completed;
        back.disabled=busy;
        next.disabled=busy||completed||(step===final&&!checked);
        next.textContent=completed?text[16]:step===final?(busy&&checked?text[24]:text[11]):text[8];
        if(step===0 && busy)next.textContent=text[14];
        testButton.disabled=busy||completed;
        fields.disabled=busy;
    }
    function show(index){
        step=index;
        panes.forEach((el,i)=>{el.hidden=i!==index;el.classList.toggle('current',i===index)});
        heading.textContent=labels[index];
        notify('');
        controls();
        document.body.scrollTop=0;
        document.documentElement.scrollTop=0;
        window.scrollTo({top:0,behavior:'instant'});
    }
    const setupMessages=loadedLocale==='tr_TR'?{
        credentials:'Önceki kurulumda kullandığınız veritabanı bilgilerini kontrol edin.',
        nonempty:'Bu veritabanında tablolar var. Kurulum durduruldu. Mevcut veriler korunuyor.',
        slow:'Çok fazla deneme yapıldı. Bir dakika sonra tekrar deneyin.',
        recheck:'Doğrulama süresi doldu. Diğer Adım ile yeniden doğrulayın.',
        refresh:'Oturum yenilendi. Sayfayı yenileyip tekrar deneyin.',
        retry:'Bağlantıyı kontrol edip tekrar deneyin.'
    }:{
        credentials:'Check the database details used for the previous setup.',
        nonempty:'This database already contains tables. Setup stopped without changing your data.',
        slow:'Too many attempts. Try again in a minute.',
        recheck:'Verification expired. Click Next Step to verify again.',
        refresh:'Your session changed. Refresh the page and try again.',
        retry:'Check your connection and try again.'
    };
    async function send(url,body){
        let response;
        try{
            response=await fetch(url,{method:'POST',credentials:'same-origin',cache:'no-store',redirect:'error',headers:{'Accept':'application/json'},body});
        }catch{throw new Error(text[20])}
        let data;
        try{data=await response.json()}catch{throw new Error(text[20])}
        if(!response.ok||(!data.ok&&!data.success)){
            if(data.state==='complete'){
                window.location.replace('/');
                throw new Error(text[20]);
            }
            const hint=setupMessages[data.state];
            const error=new Error(hint||data.message||text[20]);
            error.setupHint=hint;
            error.status=response.status;
            if(data.reconnect){
                linked=false;checked=false;
                show(0);notify(error.message);
            }
            throw error;
        }
        return data;
    }
    function request(action,extra={}){
        const data=new FormData();
        data.set('_p2',csrf.value);data.set('lang_setup',lang.value);data.set('action',action);
        for(const [key,value] of Object.entries(extra))data.set(key,value);
        return send('/zonely/setup',data);
    }
    function validate(){
        const n=step===0?0:step+1;
        const method=read('method'),game=read('game');
        const local=['minecraft','hytale','gtavi'].includes(game);
        const required=[];
        if(n===2)required.push('comnpanyname');
        if(n===3&&method==='1'&&!game){notify(text[17]);return false}
        if(n===4){
            if(method!=='1')required.push('subname','lastname','email','password','cpassword');
            else if(local)required.push('nick','email','password','cpassword');
            else{
                const key=game==='fivem'?'cfx_user_id':game==='roblox'?'roblox_id':'steam_id';
                if(!read(key)){notify(text[18]);return false}
            }
        }
        if(n===5&&method==='1'&&local&&game!=='gtavi')required.push('ipadress');
        for(const field of panes[step].querySelectorAll('input[name]')){
            field.required=required.includes(field.name);
            if(field.required&&field.type!=='password')field.value=field.value.trim();
            if(field.name==='cpassword')field.setCustomValidity(field.required&&field.value!==read('password')?text[19]:'');
            if(field.type!=='hidden' && field.getClientRects().length && !field.reportValidity())return false;
        }
        return true;
    }
    function dbData(){
        return Object.fromEntries(inputs.map(el=>[el.dataset.db,el.value]));
    }
    function invalidate(){
        checked=false;notify();controls();
    }
    fields.addEventListener('input',invalidate);
    fields.addEventListener('change',invalidate);
    testButton.onclick=async()=>{
        if(busy||completed)return;
        if(inputs.some(el=>!el.reportValidity()))return;
        checked=false;notify();testButton.textContent=text[14];busy=true;controls();
        try{
            const tested=await request('test',dbData());
            if(tested.csrf)csrf.value=tested.csrf;
            checked=true;notify(text[22],'success');
        }catch(error){notify(error.message||text[23])}
        finally{testButton.textContent=testLabel;busy=false;controls()}
    };
    async function install(){
        if(!checked||busy)return;
        busy=true;controls();notify();
        try{
            const data=new FormData(form);
            if(!pendingDatabase){
                for(const [field,value] of Object.entries(dbData())){
                    data.set('_p2_database['+field+']',value);
                }
            }
            const ownerMail = form.querySelector('[data-owner-email]');
            if (ownerMail && (ownerMail.required || ownerMail.getClientRects().length)) {
                data.set('email', ownerMail.value.trim());
            } else {
                data.delete('email');
            }
            data.set('_p2',csrf.value);
            if(read('method')!=='1'){
                data.delete('game');
                data.delete('ipadress');
            }
            await send('/Files/Controllers/ControllersAll.php?main=Setup&container=InstallController',data);
            completed=true;
            form.querySelectorAll('input[type=password]').forEach(el=>el.value='');
            fields.hidden=true;testButton.hidden=true;
            notify(text[15],'success');
            setTimeout(()=>window.location.replace('/admin'),1200);
        }catch(error){
            checked=false;
            notify(error.message||text[20]);
        }finally{busy=false;controls()}
    }
    function syncGame(){
        const isGame=read('method')==='1',game=read('game');
        document.getElementById('game-selector').classList.toggle('d-none',!isGame);
        form.querySelector('.step4-fields').classList.toggle('d-none',!isGame||game==='gtavi');
        form.querySelectorAll('input[name=method],input[name=game]').forEach(el=>el.closest('label').classList.toggle('active',el.checked));
    }
    form.addEventListener('change',event=>{
        if(!['method','game'].includes(event.target.name))return;
        form.querySelectorAll('#auth-connect-wrap input[type=hidden]').forEach(el=>el.value='');
        syncGame();
    });
    form.querySelectorAll('[data-zonely-password-meter-control]').forEach(toggle=>{
        toggle.setAttribute('role','button');toggle.tabIndex=0;
        const input=toggle.previousElementSibling;
        toggle.innerHTML='<svg viewBox="0 0 24 24" fill="none" width="20" height="20" stroke="currentColor" stroke-width="1.6"><path d="M2 12q10-16 20 0-10 16-20 0Z"/><circle cx="12" cy="12" r="3"/></svg>';
        toggle.setAttribute('aria-label',passwordLabels[0]);
        toggle.onclick=()=>{input.type=input.type==='password'?'text':'password';toggle.setAttribute('aria-label',input.type==='password'?passwordLabels[0]:passwordLabels[1])};
        toggle.onkeydown=e=>{if(['Enter',' '].includes(e.key)){e.preventDefault();toggle.click()}};
    });
    form.addEventListener('submit',e=>e.preventDefault());

    back.onclick=()=>{if(!busy&&!completed&&step>0)show(step-1)};
    next.onclick=async()=>{
        if(busy||completed)return;
        notify();
        if(step===final){install();return}
        if(!validate())return;
        if(step===0 && !linked){
            busy=true;controls();
            try{
                const activated=await request('activate');
                if(!activated.active||!activated.csrf)throw new Error();
                csrf.value=activated.csrf;
                linked=true;
            }catch(error){
                notify(error.setupHint||activationErrors[lang.value]||activationErrors.en_US);
                return;
            }finally{busy=false;controls()}
        }
        show(step+1);
    };
    syncGame();
    const initialMessage=alert.querySelector('[data-panel-notice-text]').textContent;
    const initialTone=alert.dataset.tone;
    show(0);
    if(initialMessage)notify(initialMessage,initialTone);
    setTimeout(()=>document.getElementById('sqWelcomeScreen')?.remove(),1280);
})();
</script>
</body></html>
