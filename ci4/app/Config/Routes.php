<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

// Halaman Statis
$routes->get('/about', 'Page::about'); 
$routes->get('/contact', 'Page::contact'); 
$routes->get('/faqs', 'Page::faqs'); 
$routes->get('/tos', 'Page::tos');

// Halaman Artikel (Publik)
$routes->get('/artikel', 'Artikel::index');
$routes->get('/artikel/(:any)', 'Artikel::view/$1');

// == ROUTE USER & AUTENTIKASI MODUL 8 (DI LUAR GRUP ADMIN) ==
$routes->get('user/login', 'User::login');
$routes->post('user/login', 'User::login');
$routes->get('user/logout', 'User::logout');

$routes->get('user/register', 'User::register');
$routes->post('user/register', 'User::register');


// == GRUP ROUTE ADMIN (KHUSUS YANG HARUS LOGIN) ==
$routes->group('admin', ['filter' => 'auth'], function ($routes) {
    $routes->get('artikel', 'Artikel::admin_index');
    
    $routes->get('artikel/add', 'Artikel::add');
    $routes->post('artikel/add', 'Artikel::add');
    
    $routes->get('artikel/edit/(:any)', 'Artikel::edit/$1');
    $routes->post('artikel/edit/(:any)', 'Artikel::edit/$1');
    
    $routes->get('artikel/delete/(:any)', 'Artikel::delete/$1');
}); 

// == ROUTE RESTful API MODUL 10 ==
// Menghasilkan endpoint otomatis untuk GET, POST, PUT, dan DELETE /post
$routes->resource('post');