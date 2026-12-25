<?php

$listeners = $db->prepare("SELECT U.*, U.id as guncellemeID, A.subname, A.lastname, A.discord_id, A.avatar_background, A.avatar_background_type, A.avatar, A.google_avatar FROM updates U INNER JOIN userslist A ON A.id = U.userid WHERE U.productid = ? ORDER BY U.id DESC");
$listeners->execute(array($getProducts["urunID"]));
$veriablesNotFound = ('<div class="alert alert-dismissible bg-light-info d-flex flex-column flex-sm-row p-5 mb-10"> <div class="d-flex flex-column text-light pe-0 pe-sm-10"> <h5 class="mb-1 text-white">' . _('Veri bulunamadı!') . '</h5> <span>' . _('Sistemimizde kayda değer bir veri bulunamadı!') . '</span> </div> </div>');
