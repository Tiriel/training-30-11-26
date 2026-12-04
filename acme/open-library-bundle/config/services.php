<?php

use Acme\OpenLibraryBundle\OpenLibraryClient;
use Symfony\Component\DependencyInjection\Loader\Configurator\App;
use function Symfony\Component\DependencyInjection\Loader\Configurator\service;

return App::config(config: [
    'services' => [
        '_defaults' => [
            'autowire' => true,
            'autoconfigure' => true,
        ],
        'acme_open_library.client' => [
            'class' => OpenLibraryClient::class,
            'arguments' => [service('open_library.client')],
        ],
        OpenLibraryClient::class => [
            'alias' => service('acme_open_library.client'),
        ]
    ]
]);
