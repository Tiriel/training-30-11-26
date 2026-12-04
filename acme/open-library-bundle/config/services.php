<?php

use Acme\OpenLibraryBundle\OpenLibraryClient;
use Acme\OpenLibraryBundle\StripTagsProcessor;
use Symfony\Component\DependencyInjection\Loader\Configurator\App;
use Symfony\Component\HttpClient\HttpClient;
use Symfony\Contracts\HttpClient\HttpClientInterface;
use function Symfony\Component\DependencyInjection\Loader\Configurator\service;

return App::config(config: [
    'services' => [
        'acme_open_library.http_client' => [
            'class' => HttpClientInterface::class,
            'factory' => [service('http_client'), 'withOptions'],
        ],
        'acme_open_library.client' => [
            'class' => OpenLibraryClient::class,
            'arguments' => [service('acme_open_library.http_client')],
        ],
        OpenLibraryClient::class => [
            'alias' => service('acme_open_library.client'),
        ],
        'acme_open_library.processor.strip_tags' => [
            'class' => StripTagsProcessor::class,
            'tags' => [
                'acme_open_library.summary_processor'
            ]
        ]
    ]
]);
