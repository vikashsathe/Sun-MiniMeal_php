<?php



use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */



$routes->get('/', 'PageController::home');

$routes->group('/', function ($routes) {
    $routes->get('login', 'LoginController::login');
    $routes->post('login', 'LoginController::do_login');
    $routes->get('logout', 'LoginController::logout');
});

$routes->group('register', function ($routes) {
    $routes->get('/', 'RegisterController::register');
    $routes->post('/', 'RegisterController::do_register');
});

$routes->group('', ['filter' => 'auth'], function ($routes) {

    $routes->get('unsere_store', 'PageController::unsere_store');
    $routes->get('unsere_mission', 'PageController::unsere_mission');
    $routes->get('forschung', 'PageController::forschung');
    $routes->get('magazin', 'PageController::magazin');
    $routes->get('naturlich_alles_drin', 'PageController::naturlich_alles_drin');
    $routes->get('qualitat', 'PageController::qualitat');
    $routes->post('user/update', 'UserController::update_user');
    $routes->get('/user', 'UserController::user_profile');
    $routes->get('user/update', 'UserController::edit_user_form');
    $routes->post('user/update', 'UserController::update_user');

    $routes->get('cart', 'PageController::cart');
    $routes->post('cart/add', 'CartController::add');
    $routes->post('address/save', 'Address::save');
    $routes->post('/remove-from-cart', 'CartController::removeItem');
$routes->post('/update-cart', 'CartController::updateCart');
$routes->get('/cart-count', 'CartController::cartCount');
$routes->post('address/save', 'Address::save');
});


$routes->get('product_list', 'ProductController::productList');
$routes->get('product', 'PageController::product');




// $routes->get('/cart', 'CartController::index');




$routes->get('/checkout', 'PageController::checkout');




