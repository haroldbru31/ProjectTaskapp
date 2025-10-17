<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
// Protect all "tasks" routes behind login
$routes->get('/', 'Home::index');
$routes->get('home', 'Home::index');

$routes->group('tasks', ['filter' => 'auth'], function($routes) {
    $routes->get('/', 'Tasks::index');
    $routes->get('index', 'Tasks::index');
    $routes->get('show/(:num)', 'Tasks::show/$1');
    $routes->get('new', 'Tasks::new');
    $routes->post('create', 'Tasks::create');
    $routes->get('edit/(:num)', 'Tasks::edit/$1');
    $routes->post('update/(:num)', 'Tasks::update/$1');
    $routes->get('delete/(:num)', 'Tasks::delete/$1');
    $routes->post('delete/(:num)', 'Tasks::delete/$1');
});

$routes->group('', ['filter' => 'guest'], function($routes) {
    $routes->get('signup/new', 'Signup::new');
    $routes->post('signup/create', 'Signup::create');
    $routes->get('signup/success', 'Signup::success');
    $routes->get('login/new', 'Login::new');
    $routes->post('login/create', 'Login::create');
});

$routes->get('logout', 'Login::logout', ['filter' => 'auth']);
