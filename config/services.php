<?php

namespace Symfony\Component\DependencyInjection\Loader\Configurator;

return App::config(config: [
    'services' => [
        '_defaults' => [
            'autowire' => true,
            'autoconfigure' => true,
        ],
        'App\\' => [
            'resource' => '../src/',
        ],
        'App\Loan\LoanDurationPolicyInterface'=> [
            'factory' => ['@App\Loan\LoanDurationPolicyFactory', 'create'],
            'arguments' => ['%env(LOAN_POLICY)%'],
        ],
        'app.recommender'=> [
            'abstract'=> true,
            'arguments'=> [
                '@App\Repository\BookRepository',
                '%app.recommendations.per_source%',
            ],
        ],
        'App\Recommendation\SameGenreRecommender' => [
            'parent'=>  'app.recommender',
        ],
        'App\Recommendation\SameAuthorRecommender' => [
            'parent'=>  'app.recommender',
        ],
        'App\Recommendation\PopularRecommender' => [
            'parent'=>  'app.recommender',
        ],
    ]
]);
