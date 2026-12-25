<?php

require_once (__ROOT__ . '/Files/Middlewares/csrf/csrf.php');
$csrf = new CSRF('csrf-sessions', 'csrf-token');

$minigameController = '';
if (function_exists('getControllers')) {
    try {
        $minigameController = (string) getControllers(
            'Minigames',
            'MinigamesController'
        );
    } catch (Throwable $controllerError) {
        $minigameController = '';
    }
}

if ($minigameController === '') {
    $minigameController =
        '/Files/Controllers/ControllersAll.php'
        . '?main=Minigames&container=MinigamesController';
}

$minigameController = html_entity_decode(
    $minigameController,
    ENT_QUOTES | ENT_HTML5,
    'UTF-8'
);
