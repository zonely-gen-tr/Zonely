<?php

$selectTableForuserslist = $db->prepare("SELECT * FROM userslist WHERE id = ? ORDER BY id DESC LIMIT 1");
$selectTableForuserslist->execute(array($_GET["id"]));
$getSeelectTableForuserslist = $selectTableForuserslist->fetch();
if (isset($getSeelectTableForuserslist["header_background"])) {
    $headerDisplay = ('/Files/Assets/img/profile-header/' . $getSeelectTableForuserslist["header_background"] . '.' . $getSeelectTableForuserslist["header_background_type"]);
} else {
    $headerDisplay = "https://fisoloji.com/wp-content/uploads/2022/09/minecraft-wallpaper-1.jpg";
}
