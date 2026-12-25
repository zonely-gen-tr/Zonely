<?php
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
require_once __DIR__ . '/csrf.php';
header('Content-Type: application/json; charset=utf-8');
echo json_encode([
  'sid' => session_id(),
  'build' => defined('CSRF_PATCH_BUILD') ? CSRF_PATCH_BUILD : null
]);