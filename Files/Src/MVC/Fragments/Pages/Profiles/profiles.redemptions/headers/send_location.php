<?php

if (!isset($getAccount['id'])) {
    $next = $_SERVER['REQUEST_URI'] ?? '/';
    $next = preg_replace('#^https?://[^/]+#', '', $next);
    header('Location: /login?next=' . rawurlencode($next), true, 302);
    exit;
}
