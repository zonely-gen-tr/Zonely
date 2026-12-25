<?php

$product = $db->prepare($sql);
$params = array_merge($paramsProduct, $paramsPacket);
$product->execute($params);
