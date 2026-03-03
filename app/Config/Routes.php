<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Landing Page
$routes->get('/', 'Home::index');

// Auth Routes
$routes->get('/login', 'Auth::login');
$routes->post('/login', 'Auth::authenticate');
$routes->post('/logout', 'Auth::logout');

// Admin Routes (Protected)
$routes->group('admin', ['filter' => 'auth'], function ($routes) {
    $routes->get('/', 'Admin::index');
    $routes->get('manager', 'Admin::manager');
    $routes->post('create', 'Admin::store');
    $routes->post('settings', 'Admin::updateSettings');

    // Story CRUD
    $routes->post('story', 'Admin::storeStory');
    $routes->put('story/(:num)', 'Admin::updateStory/$1');
    $routes->delete('story/(:num)', 'Admin::deleteStory/$1');

    // Event CRUD
    $routes->post('event', 'Admin::storeEvent');
    $routes->delete('event/(:num)', 'Admin::deleteEvent/$1');

    // Gift CRUD
    $routes->post('gift', 'Admin::storeGift');
    $routes->delete('gift/(:num)', 'Admin::deleteGift/$1');

    // Guest CRUD
    $routes->post('guest', 'Admin::storeGuest');
    $routes->delete('guest/(:num)', 'Admin::deleteGuest/$1');

    // Gallery CRUD
    $routes->post('gallery', 'Admin::storeGallery');
    $routes->delete('gallery/(:num)', 'Admin::deleteGallery/$1');

    // Wedding Management
    $routes->post('wedding/(:num)/toggle-status', 'Admin::toggleStatus/$1');
    $routes->post('wedding/(:num)/update-duration', 'Admin::updateDuration/$1');
    $routes->post('wedding/(:num)/update-status', 'Admin::updateStatus/$1');
    $routes->delete('wedding/(:num)', 'Admin::destroy/$1');
});

// Secure Image Route
$routes->get('secure-image/(:any)', 'Admin::secureImage/$1');

// Demo Route
$routes->get('demo/(:segment)', 'Invitation::demo/$1');

// Public Invitation Routes (Must be at the bottom - catch-all)
$routes->get('(:segment)', 'Invitation::index/$1');
$routes->get('(:segment)/invite/(:segment)', 'Invitation::index/$1/$2');
$routes->post('(:segment)/rsvp', 'Invitation::rsvp/$1');
$routes->post('(:segment)/wish', 'Invitation::wish/$1');
