<?php

return [
    'prepare_mvcfragmentvars' => [
        'kind' => 'php',
        'code' => '$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.status/data/load_statu\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);

if ($stmt->rowCount() < 1) {
  echo alertError(_("Durum bulunamadı."));
} else {
',
    ],
    'server_logic' => [
        'kind' => 'php',
        'code' => '} ',
    ],
];
