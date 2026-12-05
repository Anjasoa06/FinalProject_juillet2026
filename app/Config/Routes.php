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

// ==========================
// ROUTES OPERATEUR
// ==========================

$routes->get('operateur', 'operateur\Auth::index');
$routes->post('operateur/login', 'operateur\Auth::login');
$routes->get('operateur/logout', 'operateur\Auth::logout');

$routes->get('operateur/dashboard', 'operateur\Dashboard::index');

// Préfixes
$routes->get('operateur/prefixes', 'operateur\Prefixe::index');
$routes->post('operateur/prefixes/store', 'operateur\Prefixe::store');
$routes->get('operateur/prefixes/delete/(:num)', 'operateur\Prefixe::delete/$1');

// Types d'opérations
$routes->get('operateur/types', 'operateur\TypeOperation::index');
$routes->post('operateur/types/store', 'operateur\TypeOperation::store');
$routes->post('operateur/types/update/(:num)', 'operateur\TypeOperation::update/$1');
$routes->get('operateur/types/delete/(:num)', 'operateur\TypeOperation::delete/$1');

// Barèmes
$routes->get('operateur/baremes', 'operateur\Bareme::index');
$routes->post('operateur/baremes/store', 'operateur\Bareme::store');
$routes->post('operateur/baremes/update/(:num)', 'operateur\Bareme::update/$1');
$routes->get('operateur/baremes/delete/(:num)', 'operateur\Bareme::delete/$1');

// Gains
$routes->get('operateur/gains', 'operateur\Gain::index');

// Règlements / montants à envoyer
$routes->get('operateur/reglements', 'operateur\Reglement::index');

// Clients (côté opérateur)
$routes->get('operateur/clients', 'operateur\Client::index');
$routes->get('operateur/clients/(:num)', 'operateur\Client::show/$1');
$routes->get('operateur/clients/toggle/(:num)', 'operateur\Client::toggle/$1');

// Gestion des opérateurs
$routes->get('operateur/operateurs', 'operateur\Operateur::index');
$routes->post('operateur/operateurs/store', 'operateur\Operateur::store');
$routes->get('operateur/operateurs/delete/(:num)', 'operateur\Operateur::delete/$1');
$routes->get('operateur/operateurs/toggle/(:num)', 'operateur\Operateur::toggle/$1');

// Gestion des commissions
$routes->get('operateur/commissions', 'operateur\Commission::index');
$routes->post('operateur/commissions/store', 'operateur\Commission::store');
$routes->get('operateur/commissions/delete/(:num)', 'operateur\Commission::delete/$1');
$routes->get('operateur/commissions/toggle/(:num)', 'operateur\Commission::toggle/$1');
$routes->get('config-test', 'ConfigTest::index');
