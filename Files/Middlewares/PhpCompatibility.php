<?php


ini_set('display_errors', '0');
ini_set('display_startup_errors', '0');
ini_set('log_errors', '1');
ini_set('zend.exception_ignore_args', '1');
error_reporting(defined('ZONELY_DIAGNOSTIC_LOG') && ZONELY_DIAGNOSTIC_LOG ? E_ALL : 
    E_ERROR | E_PARSE | E_CORE_ERROR | E_COMPILE_ERROR | E_USER_ERROR | E_RECOVERABLE_ERROR
);

if (PHP_VERSION_ID >= 80000 && !defined('LEGACY_COMPAT_BOOTSTRAPPED')) {
    require_once __DIR__ . '/LegacyCompat/php-legacy-compat-strict.php';
}
