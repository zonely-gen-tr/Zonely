<?php

$retryStmt = $db->prepare("SELECT credit, payment_base_amount FROM paymentlist WHERE id = ? AND userid = ? AND status = 0 LIMIT 1");
