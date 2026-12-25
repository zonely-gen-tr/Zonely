<?php

declare(strict_types=1);

function mvc_public_has_site_shell(string $route): bool
{
    $route = strtolower(trim($route));
    return strpos($route, 'entries.') !== 0 &&
        !in_array($route, ['main.page.error', 'main.maintenance', 'main.web-join'], true);
}

function mvc_public_maintenance_wordmark(): string
{
    return '';
}
