<?php

$directPurchasePostActive = (
    (string) ($_POST['direct'] ?? '') === '1' ||
    (string) ($_POST['directPurchase'] ?? '') === '1'
);
