<?php
declare(strict_types=1);

use Cake\Routing\Route\DashedRoute;
use Cake\Routing\RouteBuilder;
use App\Middleware\TokenAuthMiddleware;

$routes->scope('/api', ['prefix' => 'Api'], function (RouteBuilder $builder) {
    $builder->setExtensions(['json']);

    //  Public routes (no token middleware)
    $builder->connect('/login', [
        'controller' => 'Auth',
        'action'     => 'login',
        '_namespace' => 'App\Controller\Api',
    ]);
    $builder->connect('/register', [
        'controller' => 'Auth',
        'action'     => 'register',
        '_namespace' => 'App\Controller\Api',
    ]);
});

//  Protected routes (with token middleware)
$routes->scope('/api', ['prefix' => 'Api'], function (RouteBuilder $builder) {
    $builder->setExtensions(['json']);

    $builder->registerMiddleware('tokenAuth', new TokenAuthMiddleware());
    $builder->applyMiddleware('tokenAuth');

    $builder->connect('/profile', [
        'controller' => 'Auth',
        'action'     => 'profile',
        '_namespace' => 'App\Controller\Api',
    ]);
    $builder->connect('/logout', [
        'controller' => 'Auth',
        'action'     => 'logout',
        '_namespace' => 'App\Controller\Api',
    ]);

    // Rider routes
    $builder->connect('/riders', [
        'controller' => 'Rider',
        'action' => 'index',
        '_namespace' => 'App\Controller\Api',
    ]);
    $builder->connect('/riders/view/:id', [
        'controller' => 'Rider',
        'action' => 'view',
        '_namespace' => 'App\Controller\Api',
    ])->setPass(['id']);

    $builder->connect('/riders/add', [
        'controller' => 'Rider',
        'action' => 'add',
        '_namespace' => 'App\Controller\Api',
    ]);
    $builder->connect('/riders/edit/:id', [
        'controller' => 'Rider',
        'action' => 'edit',
        '_namespace' => 'App\Controller\Api',
    ])->setPass(['id'])->setPatterns(['id' => '\d+']);

    $builder->connect('/riders/delete/:id', [
        'controller' => 'Rider',
        'action' => 'delete',
        '_namespace' => 'App\Controller\Api',
    ])->setPass(['id']);

    
     // Team routes
    $builder->connect('/teams', [
        'controller' => 'Team',
        'action' => 'index',
        '_namespace' => 'App\Controller\Api',
    ]);
    $builder->connect('/teams/view/:id', [
        'controller' => 'Team',
        'action' => 'view',
        '_namespace' => 'App\Controller\Api',
    ])->setPass(['id']);

    $builder->connect('/teams/add', [
        'controller' => 'Team',
        'action' => 'add',
        '_namespace' => 'App\Controller\Api',
    ]);
    $builder->connect('/teams/edit/:id', [
        'controller' => 'Team',
        'action' => 'edit',
        '_namespace' => 'App\Controller\Api',
    ])->setPass(['id']);

    $builder->connect('/teams/delete/:id', [
        'controller' => 'Team',
        'action' => 'delete',
        '_namespace' => 'App\Controller\Api',
    ])->setPass(['id']);
    $builder->fallbacks(DashedRoute::class);
});
