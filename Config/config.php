<?php

return [
    'name' => 'Tabdeal',
    'description' => 'Tabdeal plugin with admin settings form.',
    'version' => '1.0.0',
    'author' => 'Tabdeal',

    'routes' => [
        'main' => [
            'mautic_tabdeal_settings' => [
                'path' => '/tabdeal/settings',
                'controller' => MauticPlugin\MauticTabdealBundle\Controller\SettingsController::class,
            ],
        ],
    ],

    'menu' => [
        'admin' => [
            'mautic.tabdeal.settings' => [
                'route' => 'mautic_tabdeal_settings',
                'iconClass' => 'fa-cog',
                'access' => 'admin',
                'priority' => 80,
            ],
        ],
    ],
];
