<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'clients\Auth::index');

$routes->post('/login', 'clients\Auth::login');
$routes->get('/logout', 'clients\Auth::logout');

$routes->get('/dashboard', 'clients\Dashboard::index');

$routes->get('/depot', 'clients\Depot::index');
$routes->post('/depot', 'clients\Depot::store');

$routes->get('/retrait', 'clients\Retrait::index');
$routes->post('/retrait', 'clients\Retrait::store');

$routes->get('/transfert', 'clients\Transfert::index');
$routes->post('/transfert', 'clients\Transfert::store');

$routes->get('/historique', 'clients\Historique::index');