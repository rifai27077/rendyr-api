<?php

/** @var \Laravel\Lumen\Routing\Router $router */

/*
|--------------------------------------------------------------------------
| Application Routes
|--------------------------------------------------------------------------
|
| Here is where you can register all of the routes for an application.
| It is a breeze. Simply tell Lumen the URIs it should respond to
| and give it the Closure to call when that URI is requested.
|
*/

/**
 * Vehicle Type Route
 */

// Index Page
$router->get('/vehicle-types', 'VehicleTypeController@index');
// Detail Page
$router->get('/vehicle-type/{id}', 'VehicleTypeController@get');
// Create Page
$router->post('/vehicle-type', 'VehicleTypeController@store');
// Update Page
$router->put('/vehicle-type/{id}', 'VehicleTypeController@update');
// Delete Data
$router->delete('/vehicle-type/{id}', 'VehicleTypeController@delete');
// Other
$router->get('/vehicle-types/fetch', 'VehicleTypeController@fetch');


/**
 * Vehicle Route
 */

// Index Page
$router->get('/vehicles', 'VehicleController@index');
// Detail Page
$router->get('/vehicle/{id}', 'VehicleController@get');
// Create Page
$router->post('/vehicle', 'VehicleController@store');
// Update Page
$router->put('/vehicle/{id}', 'VehicleController@update');
// Delete Data
$router->delete('/vehicle/{id}', 'VehicleController@delete');


/**
 * Customer Type Route
 */

 // Index Page
$router->get('/customer-types', 'CustomerTypeController@index');
// Detail Page
$router->get('/customer-type/{id}', 'CustomerTypeController@get');
// Create Page
$router->post('/customer-type', 'CustomerTypeController@store');
// Update Page
$router->put('/customer-type/{id}', 'CustomerTypeController@update');
// Delete Data
$router->delete('/customer-type/{id}', 'CustomerTypeController@delete');
// Other
$router->get('/customer-types/fetch', 'CustomerTypeController@fetch');


/**
 * Customer Route
 */

// Index Page
$router->get('/customers', 'CustomerController@index');
// Create Page
$router->post('/customer', 'CustomerController@store');
// Update Page
$router->put('/customer/{id}', 'CustomerController@update');
// Delete
$router->delete('/customer/{id}', 'CustomerController@delete');
// Other
$router->get('/customers/fetch', 'CustomerController@fetch');
// Detail Page
$router->get('/customer/{id}', 'CustomerController@get');
$router->get('/customer/order-history/{customer_id}', 'CustomerController@orderHistory');
$router->get('/customer/order-detail-history/{order_id}', 'CustomerController@orderDetailHistory');


/**
 * Coupon Route
 */

// Index Page
$router->get('/coupons', 'CouponController@index');
// Create Page
$router->post('/coupon', 'CouponController@store');
// Update Page
$router->put('/coupon/{id}', 'CouponController@update');
// Other
$router->get('/coupons/fetch', 'CouponController@fetch');
// Delete Data
$router->delete('/coupon/{id}', 'CouponController@delete');
// Detail Page
$router->get('/coupon/{id}', 'CouponController@get');


// PaymentMethod Route
$router->get('/payment-methods', 'PaymentMethodController@index');
$router->get('/payment-method/{id}', 'PaymentMethodController@get');
$router->post('/payment-method', 'PaymentMethodController@store');
$router->put('/payment-method/{id}', 'PaymentMethodController@update');
$router->delete('/payment-method/{id}', 'PaymentMethodController@delete');


// ProductCategory Route
$router->get('/product-categories', 'ProductCategoryController@index');
$router->get('/product-categories/fetch', 'ProductCategoryController@fetch');
$router->get('/product-category/{id}', 'ProductCategoryController@get');
$router->post('/product-category', 'ProductCategoryController@store');
$router->put('/product-category/{id}', 'ProductCategoryController@update');
$router->delete('/product-category/{id}', 'ProductCategoryController@delete');


/**
 * Product Route
 */

// Index Page
$router->get('/products', 'ProductController@index');
// Create Page
$router->post('/product', 'ProductController@store');
// Update Page
$router->put('/product/{id}', 'ProductController@update');
// Delete Data
$router->delete('/product/{id}', 'ProductController@delete');
// Other
$router->get('/products/fetch', 'ProductController@fetch');
$router->get('/products/fetch-other-products', 'ProductController@fetchOtherProduct');
// Detail Page
$router->get('/product/{id}', 'ProductController@get');
$router->get('/product/order-history/{id}', 'ProductController@orderHistory');


/**
 * Promo Route
 */

 // Index Page
$router->get('/promos','PromoController@index');
// Create Page
$router->post('/promo','PromoController@store');
// Update Page
$router->put('/promo/{id}','PromoController@update');
// Delete Data
$router->delete('/promo/{id}','PromoController@delete');
// Other
$router->get('/promos/fetch', 'PromoController@fetch');
// Detail Page
$router->get('/promo/detail/{id}', 'PromoController@detail');
$router->get('/promo/{id}','PromoController@get');


// Promo Type Route
$router->get('/promo-types','PromoTypeController@index');
$router->get('/promo-types/fetch', 'PromoTypeController@fetch');
$router->get('/promo-type/{id}','PromoTypeController@get');
$router->post('/promo-type','PromoTypeController@store');
$router->put('/promo-type/{id}','PromoTypeController@update');
$router->delete('/promo-type/{id}','PromoTypeController@delete');


/**
 * Inventory Route
 */

//  Index Page
$router->get('/inventories','InventoryController@index');
// Create Page
$router->post('/inventory','InventoryController@store');
// Update Page
$router->put('/inventory/{id}','InventoryController@update');
// Delete
$router->delete('/inventory/{id}','InventoryController@delete');
// Detail Page
$router->get('/inventory/{id}','InventoryController@get');
$router->get('/inventory/product-history/{product_id}','InventoryController@productHistory');


// Payment Route
$router->get('/payments','PaymentController@index');
$router->get('/payment/{id}','PaymentController@get');
$router->post('/payment','PaymentController@store');
$router->put('/payment/{id}','PaymentController@update');
$router->delete('/payment/{id}','PaymentController@delete');


// Payment Type Route
$router->get('/selling-types','SellingTypeController@index');
$router->get('/selling-types/fetch','SellingTypeController@fetch');
$router->get('/selling-type/{id}','SellingTypeController@get');
$router->post('/selling-type','SellingTypeController@store');
$router->put('/selling-type/{id}','SellingTypeController@update');
$router->delete('/selling-type/{id}','SellingTypeController@delete');


// PO Route
$router->get('/po','PoController@index');
$router->get('/po/{id}','PoController@get');
$router->post('/po','PoController@store');
$router->put('/po/{id}','PoController@update');
$router->delete('/po/{id}','PoController@delete');


// Cashflow route
$router->get('/cashflows','CashFlowController@index');
$router->get('/cashflow/{id}','CashFlowController@get');
$router->post('/cashflow','CashFlowController@store');
$router->put('/cashflow/{id}','CashFlowController@update');
$router->delete('/cashflow/{id}','CashFlowController@delete');


/**
 * Other Transaction Route
 */

$router->post('/other-transaction', 'OtherTransactionController@store');


/**
 * Menu Route
 */

$router->get('/menu-master','MenuController@get_master');
$router->get('/menu-burger','MenuController@get_sidebar');


/**
 * Outlet Route
 */

$router->get('/info-outlet/{id}','OutletController@index');
$router->get('/outlet/{id}','OutletController@get');
$router->post('/outlet','OutletController@store');
$router->put('/outlet/{id}','OutletController@update');
$router->delete('/outlet/{id}','OutletController@delete');


/**
 * Cashier Route
 */

$router->get('/cashier/search', 'CashierController@search');
$router->post('/cashier', 'CashierController@store');


// Test Route
$router->get('/test', 'TestController@index');

$router->get('/', 'Controller@welcome');