<?php


ini_set('display_errors', '0');
ini_set('display_startup_errors', '0');
ini_set('log_errors', '1');
error_reporting(
    E_ERROR | E_PARSE | E_CORE_ERROR | E_COMPILE_ERROR | E_USER_ERROR | E_RECOVERABLE_ERROR
);

if (PHP_VERSION_ID >= 80000 && !defined('LEGACY_COMPAT_BOOTSTRAPPED')) {
    require_once __DIR__ . '/LegacyCompat/php-legacy-compat-strict.php';
}
