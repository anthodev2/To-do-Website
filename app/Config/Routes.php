<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */




$routes->setAutoRoute(false);
$routes->get('/', 'TaskController::index');
$routes->get('/creer', 'TaskController::create');
$routes->get('/modifier/(:num)', 'TaskController::edit/$1');
$routes->get('/supprimer/(:num)', 'TaskController::delete/$1');
$routes->get('/done/(:num)', 'TaskController::done/$1');
$routes->get('/reorder', 'TaskController::indexReorder');
$routes->get('/clear', 'TaskController::clear');
$routes->post('/reorder/save', 'TaskController::saveReorder');
$routes->post('/sauvegarder', 'TaskController::save');
$routes->post('/sauvegarder/(:num)', 'TaskController::save/$1');

service('auth')->routes($routes);