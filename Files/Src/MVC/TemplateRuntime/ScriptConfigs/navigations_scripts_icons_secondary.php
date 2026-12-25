<?php
return function (array $__scope) {
    extract($__scope, EXTR_SKIP);
    $__config = array();
    $__config['json_themesarray_defaulttheme'] = mvc_script_normalize((json_encode(
                                    isset($themesArray['defaultTheme'])
                                      ? (($themesArray['defaultTheme'] == 2) ? 'dark' : 'light')
                                      : null,
                                    JSON_UNESCAPED_UNICODE
                                  )), true);
    return $__config;
};
