<?php

return [
    'prepare_mvcfragmentvars' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.games/data/load_games\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'if_games_rowcount' => [
        'kind' => 'php',
        'code' => 'if ($games->rowCount() > 0) : ',
    ],
    'loop_games_as_getgames' => [
        'kind' => 'php',
        'code' => 'foreach ($games as $getGames) : ',
    ],
    'value_getgames_id_data_id' => [
        'kind' => 'echo',
        'code' => ' (int)$getGames[\'id\']; ',
    ],
    'value_getgames_image_source' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($getGames["image"] ?? \'\', ENT_QUOTES, \'UTF-8\'); ',
    ],
    'value_getgames_image_type_source' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($getGames["image_type"] ?? \'\', ENT_QUOTES, \'UTF-8\'); ',
    ],
    'value_getgames_name_alt_text' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($getGames["name"] ?? \'\', ENT_QUOTES, \'UTF-8\'); ',
    ],
    'value_getgames_name' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($getGames["name"] ?? \'\', ENT_QUOTES, \'UTF-8\'); ',
    ],
    'end_games_as_getgames' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'else_games_rowcount' => [
        'kind' => 'php',
        'code' => 'else : ',
    ],
    'end_games_rowcount' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
];
