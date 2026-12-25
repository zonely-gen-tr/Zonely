<?php
if (!function_exists("p2_load_ZonelyRequestTiming")) { $__p2Unit = "@boot"; require dirname(__DIR__)."/Controllers/ControllersAll.php"; } \p2_load_ZonelyRequestTiming();
ZonelyRequestTiming::boot('premium2');
if (session_status() === PHP_SESSION_NONE && !headers_sent() && (!class_exists('ZonelyApiAccess', false) || ZonelyApiAccess::credential() === null)) {
  ini_set('session.cookie_secure', '1');
  ini_set('session.cookie_httponly', '1');
  ini_set('session.cookie_samesite', 'Lax');
  session_set_cookie_params([
    'secure'   => true,
    'httponly' => true,
    'samesite' => 'Lax',
  ]);
  $zonelyTimingSessionStart = ZonelyRequestTiming::begin('session_start');
  try { session_start(); }
  finally { ZonelyRequestTiming::end('session_start', $zonelyTimingSessionStart); }
}

$ENABLE_SAFE_HEADERS = getenv('ENABLE_SAFE_HEADERS') === '1';
$SANITIZE_POST       = getenv('SANITIZE_POST') === '1';

if ($ENABLE_SAFE_HEADERS && !headers_sent()) {
  header('Referrer-Policy: strict-origin-when-cross-origin');
  header('X-Content-Type-Options: nosniff');
  if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
    header('Strict-Transport-Security: max-age=31536000; includeSubDomains; preload');
  }
}

if (!function_exists('strip_most_dangerous_html')) {
  function strip_most_dangerous_html(string $html): string {
    $html = preg_replace('#<script\b[^>]*>.*?</script>#is', '', $html);
    $html = preg_replace('#<script\b[^>]*/?\s*>#is', '', $html);
    $html = preg_replace('#\s(href|src)\s*=\s*(["\']?)\s*javascript:[^"\'\s>]+\\2#i', ' $1="#"', $html);
    return $html;
  }
}

if ($SANITIZE_POST && !empty($_POST)) {
  $fields = array_map('trim', explode(',', getenv('SANITIZE_FIELDS') ?: 'message,comment,body,content'));
  foreach ($fields as $f) {
    if (isset($_POST[$f])) {
      if (is_array($_POST[$f])) {
        array_walk_recursive($_POST[$f], function (&$v) { if (is_string($v)) { $v = strip_most_dangerous_html($v); } });
      } elseif (is_string($_POST[$f])) {
        $_POST[$f] = strip_most_dangerous_html($_POST[$f]);
      }
    }
  }
}
