<?php

$galleryStmt = $db->prepare('SELECT imageName FROM image WHERE productid = ? ORDER BY id ASC');
