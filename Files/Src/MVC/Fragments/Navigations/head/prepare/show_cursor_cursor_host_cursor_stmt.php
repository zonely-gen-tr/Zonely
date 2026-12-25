<?php

$showCursor = false;

if (isset($db) && $db instanceof PDO) {
    try {
        $cursorHost = trim((string) ($_SERVER['HTTP_HOST'] ?? ($_SERVER['SERVER_NAME'] ?? 'localhost')));

        if (strpos($cursorHost, ',') !== false) {
            $cursorHost = trim(explode(',', $cursorHost)[0]);
        }

        $cursorHost = strtolower(preg_replace('/:\d+$/', '', $cursorHost));

        $cursorStmt = $db->prepare(
            "SELECT COUNT(*)
             FROM `site_cursor_assets`
             WHERE `domain_host` = ?
               AND `is_active` = 1
               AND `image_url` LIKE '/Files/Assets/img/cursors/%'"
        );

        $cursorStmt->execute([$cursorHost]);
        $showCursor = (int) $cursorStmt->fetchColumn() > 0;
    } catch (Throwable $e) {
        $showCursor = false;
    }
}
