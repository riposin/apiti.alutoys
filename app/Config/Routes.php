<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');

/*
 * --------------------------------------------------------------------
 * API
 * --------------------------------------------------------------------
 */
// $routes->resource();
$routes->get('register', 'API\User::register');
//$routes->get('register', 'User::register');
//$routes->add('register', 'API/User::register');
//$routes->add('login', 'API/User::login');
//$routes->post('reGenToken', 'API/Token::reGenToken');

// $routes->resource('API/Client'); // Equivalent to the following:
/*
$routes->get('client', 'Client::index', ['filter' => 'auth']);
$routes->post('client', 'Client::store', ['filter' => 'auth']);
$routes->get('client/(:num)', 'Client::show/$1', ['filter' => 'auth']);
$routes->put('client/(:num)', 'Client::update/$1', ['filter' => 'auth']);
$routes->delete('client/(:num)', 'Client::destroy/$1', ['filter' => 'auth']);
*/