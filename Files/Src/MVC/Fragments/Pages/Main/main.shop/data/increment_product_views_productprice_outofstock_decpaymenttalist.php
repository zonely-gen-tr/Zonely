<?php

$db->prepare('UPDATE products SET views = views + 1 WHERE id = ?')->execute([$productId]);
