<?php

$catRows = $db->query("SELECT id, name, color FROM broadcastscategories")->fetchAll(PDO::FETCH_ASSOC);
$catMap = [];
foreach ($catRows as $r) {
    $catMap[(int) $r['id']] = ['name' => $r['name'], 'color' => $r['color']];
}

if (empty($GLOBALS['__BCAST_CAT_CSS__'])) {
    $GLOBALS['__BCAST_CAT_CSS__'] = 1;
    echo '<style>
.ribbon.ribbon-top{position:relative}
.cat-ribbon-left{
  position:absolute; top:.5rem; left:.5rem; z-index:5;
  padding:.35rem .6rem; border-radius:.64rem;
  font-weight:600; font-size: 2rem; line-height:1; color:#fff;
  box-shadow:0 2px 8px rgba(0,0,0,.25);
  backdrop-filter:saturate(120%) blur(2px);
}
</style>';
}
