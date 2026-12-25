<?php
return [
    'prepare_header_loader' => [
        'kind' => 'php',
        'code' => '$dbopreparemain = ((int)($getSettings["installStatus"] ?? 0) === 1) ? mvc_settings_asset_url(is_array($getSettings ?? null) ? $getSettings : [], \'logo\', \'logoType\', \'logo\') : "https://i.hizliresim.com/8914e8l.png"; ',
    ],
];
