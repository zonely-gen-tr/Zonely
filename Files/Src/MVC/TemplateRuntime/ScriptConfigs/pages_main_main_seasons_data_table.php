<?php
return function (array $__scope) {
    extract($__scope, EXTR_SKIP);
    $__config = array();
    $__config['seasons_seasonsfetchusercontroller_url'] = mvc_script_normalize((getControllers('Seasons', 'SeasonsFetchUserController')), false);
    $__config['seasons_seasonsserverrewards_url'] = mvc_script_normalize((getControllers('Seasons', 'SeasonsServerRewards')), false);
    $__config['seasons_seasonslistusercontroller_url'] = mvc_script_normalize((getControllers('Seasons', 'SeasonsListUserController')), false);
    $__config['seasons_seasonslabelsusercontroller_url'] = mvc_script_normalize((getControllers('Seasons', 'SeasonsLabelsUserController')), false);
    return $__config;
};
