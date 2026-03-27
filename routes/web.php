<?php

declare(strict_types=1);

use Core\Router;

/** @var Router $router */

// Home
$router->get('/', 'HomeController@index');

// Auth routes
$router->get('/login', 'AuthController@showLoginForm');
$router->post('/login', 'AuthController@login');
$router->get('/register', 'AuthController@showRegisterForm');
$router->post('/register', 'AuthController@register');
$router->post('/logout', 'AuthController@logout', ['auth']);

// Dashboard (protected)
$router->get('/dashboard', 'DashboardController@index', ['auth']);
