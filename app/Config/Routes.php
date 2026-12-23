<?php
/** @var \CodeIgniter\Router\RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('login', 'Home::loginPage');
$routes->get('logout', 'Home::logoutPage');
$routes->get('api/state', 'Home::state');
$routes->post('api/login', 'Home::login');
$routes->post('api/logout', 'Home::logout');
$routes->post('api/wish', 'Home::wish');
$routes->post('api/delete', 'Home::delete');
$routes->post('api/settings', 'Home::settings');
$routes->post('api/reset', 'Home::reset');
