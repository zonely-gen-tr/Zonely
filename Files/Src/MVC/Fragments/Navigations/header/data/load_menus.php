<?php

$menus = $db->query("SELECT * FROM menus ORDER BY CASE WHEN row_order IS NULL THEN 1 ELSE 0 END, row_order ASC, id DESC")->fetchAll(PDO::FETCH_ASSOC);

$menus = array_map('zonely_community_menu_row', $menus);

require_once __ROOT__ . '/Files/Src/MVC/Services/DiscordMirrorStore.php';
$discordMirrorStore = \Zonely\MVC\Services\DiscordMirrorStore::runtime();
$discordMirrorMenuExists = array_filter($menus, static fn($menu) => rtrim((string) ($menu['link'] ?? ''), '/') === '/discord');
if (!$discordMirrorMenuExists && !empty($discordMirrorStore->read('config')['enabled'])) {
    $menus[] = ['id' => 'discord-mirror', 'parent_id' => null, 'link' => '/discord', 'title' => 'Discord',
        'icon' => 'message-circle', 'target' => '_self', 'menu_type' => 'link'];
}
