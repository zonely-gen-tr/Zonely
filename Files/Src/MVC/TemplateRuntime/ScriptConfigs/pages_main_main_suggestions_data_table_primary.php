<?php
return function (array $__scope) {
    extract($__scope, EXTR_SKIP);
    $__config = array();
    $__config['suggestions_suggestionsmaincategorieslistcontroller_url'] = mvc_script_normalize((getControllers("Suggestions", "SuggestionsMainCategoriesListController")), false);
    $__config['request_categories'] = mvc_script_normalize((get("categories")), false);
    return $__config;
};
