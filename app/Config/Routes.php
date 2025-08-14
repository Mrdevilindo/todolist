<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Auth::login');
$routes->get('/dashboard', 'Dashboard::index'); // route dashboard

// TodoList CRUD Routes
$routes->get('/todolist', 'TodoList::index');
$routes->get('/createtodolist', 'TodoList::create');
$routes->post('/todolist/store', 'TodoList::store');
$routes->get('/todolist/edit/(:num)', 'TodoList::edit/$1');
$routes->post('/todolist/update/(:num)', 'TodoList::update/$1');
$routes->get('/todolist/delete/(:num)', 'TodoList::delete/$1');
$routes->get('/todolist/toggle/(:num)', 'TodoList::toggleStatus/$1');

// List Routes
$routes->get('/list', 'ListController::index');
$routes->post('/list/store', 'ListController::store');
$routes->get('/list/delete/(:num)', 'ListController::delete/$1');
$routes->get('/list/toggle/(:num)', 'ListController::toggleStatus/$1');
$routes->get('/list/edit/(:num)', 'ListController::edit/$1');
$routes->post('/list/update/(:num)', 'ListController::update/$1');
$routes->get('/list/(:num)', 'ListController::show/$1');

// Profile Routes
$routes->get('/profile', 'Profile::index');
$routes->get('/profile/edit', 'Profile::edit');
$routes->post('/profile/update', 'Profile::update');
$routes->get('/profile/change-password', 'Profile::changePassword');
$routes->post('/profile/update-password', 'Profile::updatePassword');

// Auth Routes
$routes->get('/auth', 'Auth::index');
$routes->get('/auth/login', 'Auth::login');
$routes->post('/auth/authenticate', 'Auth::authenticate');
$routes->get('/auth/logout', 'Auth::logout');



