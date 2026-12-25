<?php
require_once __DIR__.'/../../../../I18n/Runtime.php';

return ['render_community_seasons'=>['kind'=>'php','code'=>'require_once __ROOT__.\'/Files/Src/MVC/Services/CommunityPresentation.php\'; if (\\Zonely\\MVC\\Services\\CommunityPresentation::ingame()) { require __ROOT__.\'/Files/Src/MVC/Views/Community/seasons.php\'; } else { echo (\'<div class="alert alert-info">\'.htmlspecialchars(\\mvc_i18n_label(\'ui_20a35a6dad6c6ebe\'), ENT_QUOTES | ENT_SUBSTITUTE, \'UTF-8\').\'</div>\'); }']];
