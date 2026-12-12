<?php

use codemix\localeurls\UrlManager;
use pheme\settings\components\Settings;
use pheme\settings\Module as SettingsModule;

return [
    'components' => [
        'settings' => [
            'class' => Settings::class,
        ],
        'urlManager' => [
            'class' => UrlManager::class,
        ],
    ],
    'modules' => [
        'settings' => [
            'class' => SettingsModule::class,
        ],
    ],
];
