<?php

$EM_CONF[$_EXTKEY] = [
    'title' => 'T3Starter News Sitepackage',
    'description' => 'Sitepackage overrides and customization guide for t3starter_news.',
    'category' => 'templates',
    'version' => '1.0.0',
    'state' => 'stable',
    'author' => 'T3STARTER Team',
    'author_email' => 'info@t3starter.de',
    'author_company' => 'T3STARTER',
    'constraints' => [
        'depends' => [
            'typo3' => '13.4.0-14.4.99',
            't3starter_news' => '1.0.0-1.99.99',
        ],
        'conflicts' => [],
        'suggests' => [],
    ],
];
