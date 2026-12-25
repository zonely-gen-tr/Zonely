<?php

declare(strict_types=1);

if (!defined('ZONELY_LOTTERY_REVIEW')) {
    http_response_code(404);
    exit;
}

function zonelyLotterySharedDb(): ?PDO
{
    return null;
}
