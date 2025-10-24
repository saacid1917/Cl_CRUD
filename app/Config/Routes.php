<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Default route (root URL)
$routes->get('/', 'EmailController::index'); // Or replace with the method you want in the LanguageController

// Define routes for language switching
$routes->get('set-language/(:segment)', 'LanguageController::setLanguage/$1');
$routes->post('set-language', 'LanguageController::setLanguage');

// Routes for email sending
//$routes->get('send', 'EmailController::index');
$routes ->get('faiza', 'EmailController::saacid');
$routes->post('send-email', 'EmailController::sendEmail');
$routes ->get('saacid', 'Home::index');

$routes->get('/register', 'AuthController::register');
$routes->post('/register', 'AuthController::saveRegister');

$routes->get('/login', 'AuthController::login');
$routes->post('/login', 'AuthController::checkLogin');
$routes->get('/logout', 'AuthController::logout');

$routes->get('/users', 'UserController::index', ['filter' => 'auth']);

$routes->get('/', 'UserController::login');
$routes->get('register', 'UserController::register');
$routes->post('register/save', 'UserController::save');

$routes->get('login', 'UserController::login');
$routes->post('login/check', 'UserController::check');

$routes->get('dashboard', 'UserController::dashboard');
$routes->get('logout', 'UserController::logout');

// Chat route to display chat between two users
$routes->get('chat/(:num)', 'ChatController::chat/$1');

// Send message route (AJAX)
$routes->post('chat/send', 'ChatController::send');

// Load messages route (AJAX)
$routes->get('chat/loadMessages', 'ChatController::loadMessages');

