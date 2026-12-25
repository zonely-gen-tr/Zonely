<?php

$__mvcActive = !empty($__mvcItem['route']) && (string) $__mvcItem['route'] === (string) (function_exists('get') ? get('route') : ($_GET['route'] ?? ''));
