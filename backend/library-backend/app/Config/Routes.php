<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Api::loginInfo');


// Tambahkan group API
$routes->group('api', function($routes) {
    // Login routes
    $routes->get('login', 'Api::loginInfo');  // GET untuk testing di browser
    $routes->post('login', 'Api::login');     // POST untuk actual login
    $routes->post('auth/login', 'Api::login');
    
    // OPTIONS routes untuk CORS preflight
    $routes->options('login', function (): mixed {
        $response = service(name: 'response');
        return $response
            ->setHeader('Access-Control-Allow-Origin', '*')
            ->setHeader('Access-Control-Allow-Methods', 'GET, POST, OPTIONS, PUT, DELETE')
            ->setHeader('Access-Control-Allow-Headers', 'Content-Type, Accept, X-Requested-With, Authorization')
            ->setStatusCode(200);
    });
    
    $routes->resource('books', ['controller' => 'Api']);
    
    $routes->options('books', function (): mixed {
        $response = service(name: 'response');
        return $response
            ->setHeader('Access-Control-Allow-Origin', '*')
            ->setHeader('Access-Control-Allow-Methods', 'GET, POST, OPTIONS, PUT, DELETE')
            ->setHeader('Access-Control-Allow-Headers', 'Content-Type, Accept, X-Requested-With, Authorization')
            ->setStatusCode(200);
    });
    
    $routes->options('books/(:num)', function (): mixed {
        $response = service(name: 'response');
        return $response
            ->setHeader('Access-Control-Allow-Origin', '*')
            ->setHeader('Access-Control-Allow-Methods', 'GET, POST, OPTIONS, PUT, DELETE')
            ->setHeader('Access-Control-Allow-Headers', 'Content-Type, Accept, X-Requested-With, Authorization')
            ->setStatusCode(200);
    });
});
