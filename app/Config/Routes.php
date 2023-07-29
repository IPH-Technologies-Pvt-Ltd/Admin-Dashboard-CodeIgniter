<?php

namespace Config;

// Create a new instance of our RouteCollection class.
$routes = Services::routes();

/*
 * --------------------------------------------------------------------
 * Router Setup
 * --------------------------------------------------------------------
 */
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
// The Auto Routing (Legacy) is very dangerous. It is easy to create vulnerable apps
// where controller filters or CSRF protection are bypassed.
// If you don't want to define all routes, please use the Auto Routing (Improved).
// Set `$autoRoutesImproved` to true in `app/Config/Feature.php` and set the following to true.
// $routes->setAutoRoute(false);

/*
 * --------------------------------------------------------------------
 * Route Definitions
 * --------------------------------------------------------------------
 */

// We get a performance increase by specifying the default
// route since we don't have to scan directories.
$routes->get('/', 'Home::Home');
$routes->get('/admin', 'Home::index');
$routes->post('/auth', 'User::auth');
$routes->get('/admin/logout', 'User::logout');
$routes->get('/admin/dashboard', 'Home::dashboard', ['filter' => 'auth']);
$routes->get('/admin/setting', 'Home::setting', ['filter' => 'auth']);
$routes->get('/admin/my-account', 'Home::myAccount', ['filter' => 'auth']);
$routes->get('/admin/orders', 'Home::orders', ['filter' => 'auth']);
$routes->get('/admin/products', 'Home::products', ['filter' => 'auth']);
$routes->get('/admin/products-list', 'Home::productsList', ['filter' => 'auth']);
$routes->get('/admin/category', 'Home::category', ['filter' => 'auth']);
$routes->get('/admin/category-list', 'Home::categorylist', ['filter' => 'auth']);
$routes->post('/admin/add-category', 'Home::Addcategory', ['filter' => 'auth']);
$routes->post('/admin/delete-category', 'Home::Deletecategory', ['filter' => 'auth']);
$routes->post('/admin/edit-category', 'Home::Editcategory', ['filter' => 'auth']);
$routes->get('/admin/add-product', 'Home::AddProduct', ['filter' => 'auth']);
$routes->post('/admin/add-product', 'Home::AddProductAjax', ['filter' => 'auth']);
$routes->get('/admin/users', 'Home::users', ['filter' => 'auth']);
$routes->get('/admin/users-list', 'Home::usersList', ['filter' => 'auth']);
$routes->post('/admin/update-payment-key', 'Home::UpdatePaymentKey', ['filter' => 'auth']);
$routes->get('/admin/add-user', 'Home::AddUser', ['filter' => 'auth']);
$routes->post('/admin/add-users', 'Home::AddUsers', ['filter' => 'auth']);
/*
 * --------------------------------------------------------------------
 * Additional Routing
 * --------------------------------------------------------------------
 *
 * There will often be times that you need additional routing and you
 * need it to be able to override any defaults in this file. Environment
 * based routes is one such time. require() additional route files here
 * to make that happen.
 *
 * You will have access to the $routes object within that file without
 * needing to reload it.
 */
if (is_file(APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php')) {
    require APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php';
}