<?php
// Compatibility for older callers; page templates use style/script directives.
$rewardAssetAdmin = !empty($rewardGameAdminAssets);
echo mvc_theme_plain_style_tag($rewardAssetAdmin ? 'Styles/Pages/main.rewardgames.php' : 'Styles/Profiles/profiles.rewardgames.php', get_defined_vars());
echo mvc_theme_plain_script_tag($rewardAssetAdmin ? 'Scripts/Pages/main.rewardgames.php' : 'Scripts/Profiles/profiles.rewardgames.php', $rewardAssetAdmin ? 'rewardgames-admin' : 'rewardgames', '', get_defined_vars());
