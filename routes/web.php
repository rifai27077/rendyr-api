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
 * Authentication Route
 */

$router->post('/auth/sign-in', 'AuthController@signIn');

// Auth Middleware
// $router->group(['middleware' => 'client'], function () use ($router) {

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


  /**
   * Payment Method Route
   */

  // Index Page
  $router->get('/payment-methods', 'PaymentMethodController@index');
  // Detail Page
  $router->get('/payment-method/{id}', 'PaymentMethodController@get');
  // Create Page
  $router->post('/payment-method', 'PaymentMethodController@store');
  // Update Page
  $router->put('/payment-method/{id}', 'PaymentMethodController@update');
  // Delete Data
  $router->delete('/payment-method/{id}', 'PaymentMethodController@delete');
  // Other
  $router->get('/payment-methods/fetch', 'PaymentMethodController@fetch');
  $router->get('/payment-methods/fetch-e-wallet', 'PaymentMethodController@fetchEWallet');


  /**
   * Product Category Route
   */

  // Index Page
  $router->get('/product-categories', 'ProductCategoryController@index');
  // Detail Page
  $router->get('/product-category/{id}', 'ProductCategoryController@get');
  // Create Page
  $router->post('/product-category', 'ProductCategoryController@store');
  // Update Page
  $router->put('/product-category/{id}', 'ProductCategoryController@update');
  // Delete Data
  $router->delete('/product-category/{id}', 'ProductCategoryController@delete');
  // Other
  $router->get('/product-categories/fetch', 'ProductCategoryController@fetch');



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
  $router->get('/products/all', 'ProductController@all');
  $router->get('/products/fetch', 'ProductController@fetch');
  $router->get('/products/fetch-other-products', 'ProductController@fetchOtherProduct');
  // Detail Page
  $router->get('/product/{id}', 'ProductController@get');
  $router->get('/product/order-history/{id}', 'ProductController@orderHistory');


  /**
   * Product Material Route
   */

  // Index Page
  $router->get('/product-materials', 'ProductMaterialController@index');
  // Create Page
  $router->post('/product-material', 'ProductMaterialController@store');
  // Update Page
  $router->put('/product-material/{id}', 'ProductMaterialController@update');
  // Detail Page
  $router->get('/product-material/{id}', 'ProductMaterialController@get');
  // Delete Page
  $router->delete('/product-material/{id}', 'ProductMaterialController@delete');
  // Material To Select in Product Detail Page
  $router->get('/select-product-material', 'ProductMaterialController@selectProductMaterial');
  // Material To Display in Product Detail Page
  $router->get('/get-product-material/{id}', 'ProductMaterialController@getProductMaterial');
  // Save Product Material Relation
  $router->post('/store-product-material-relation', 'ProductMaterialController@storeProductMaterial');
  // Delete Product Material Relation
  $router->delete('/delete-product-material-relation', 'ProductMaterialController@deleteProductMaterial');
  // Change Product Material Quantity for Product
  $router->put('/change-product-material-quantity', 'ProductMaterialController@changeProductMaterialQuantity');
  // Set Default Product Material
  $router->put('/set-default-product-material', 'ProductMaterialController@setDefaultProductMaterial');
  // Other
  $router->get('/product-materials/fetch', 'ProductMaterialController@fetch');


  /**
   * Promo Route
   */

  // Index Page
  $router->get('/promos', 'PromoController@index');
  // Create Page
  $router->post('/promo', 'PromoController@store');
  // Update Page
  $router->put('/promo/{id}', 'PromoController@update');
  // Delete Data
  $router->delete('/promo/{id}', 'PromoController@delete');
  // Other
  $router->get('/promos/fetch', 'PromoController@fetch');
  // Detail Page
  $router->get('/promo/detail/{id}', 'PromoController@detail');
  $router->get('/promo/{id}', 'PromoController@get');


  /**
   * Promo Type Route
   */

  // Index Page
  $router->get('/promo-types', 'PromoTypeController@index');
  // Detail Page
  $router->get('/promo-type/{id}', 'PromoTypeController@get');
  // Create Page
  $router->post('/promo-type', 'PromoTypeController@store');
  // Update Page
  $router->put('/promo-type/{id}', 'PromoTypeController@update');
  // Delete Data
  $router->delete('/promo-type/{id}', 'PromoTypeController@delete');
  // Other
  $router->get('/promo-types/fetch', 'PromoTypeController@fetch');


  /**
   * Inventory Route
   */

  //  Index Page
  $router->get('/inventories', 'InventoryController@index');
  // Create Page
  $router->post('/inventory', 'InventoryController@store');
  // Delete Data
  $router->delete('/inventory/{id}', 'InventoryController@delete');
  // Update Page
  $router->put('/inventory/{id}', 'InventoryController@update');
  $router->get('/inventory/products/all', 'InventoryController@fetchProduct');
  // Detail Page
  $router->get('/inventory/{id}', 'InventoryController@get');
  $router->get('/inventory/product-history/{product_id}', 'InventoryController@productHistory');


  // Payment Route
  $router->get('/payments', 'PaymentController@index');
  $router->get('/payment/{id}', 'PaymentController@get');
  $router->post('/payment', 'PaymentController@store');
  $router->put('/payment/{id}', 'PaymentController@update');
  $router->delete('/payment/{id}', 'PaymentController@delete');


  // Payment Type Route
  $router->get('/selling-types', 'SellingTypeController@index');
  $router->get('/selling-types/fetch', 'SellingTypeController@fetch');
  $router->get('/selling-type/{id}', 'SellingTypeController@get');
  $router->post('/selling-type', 'SellingTypeController@store');
  $router->put('/selling-type/{id}', 'SellingTypeController@update');
  $router->delete('/selling-type/{id}', 'SellingTypeController@delete');


  // PO Route
  $router->get('/po', 'PoController@index');
  $router->get('/po/{id}', 'PoController@get');
  $router->get('/po/products/all', 'PoController@fetchProduct');
  $router->post('/po', 'PoController@store');
  $router->put('/po/{id}', 'PoController@update');
  $router->delete('/po/{id}', 'PoController@delete');


  // Cashflow Route
  $router->get('/cashflows', 'CashFlowController@index');
  $router->get('/cashflow/{id}', 'CashFlowController@get');
  $router->post('/cashflow', 'CashFlowController@store');
  $router->put('/cashflow/{id}', 'CashFlowController@update');
  $router->delete('/cashflow/{id}', 'CashFlowController@delete');


  // Uom Route 
  $router->get('/uoms/fetch', 'ProductMaterialController@getUom');


  /**
   * Other Transaction Route
   */

  // Store Data
  $router->post('/other-transaction', 'OtherTransactionController@store');


  /**
   * Menu Route
   */

  // Get Aside Menu
  $router->get('/menu-master', 'MenuController@get_master');
  // Get Sidebar Menu
  $router->get('/menu-burger', 'MenuController@get_sidebar');
  // Get sidebar laporan/report
  $router->get('/menu-report', 'MenuController@get_report');
  // Get sidebar Table management
  $router->get('/menu-table', 'MenuController@get_table');
  

  /**
   * Message Route
   */

  // Get sidebar message
  $router->get('/menu-message/{id}', 'MessageController@getUserVendor');
  // get user name for nav message
  $router->get('/menu-user/{id}', 'MessageController@getUsername');
  //get Message
  $router->get('/message', 'MessageController@index');
  // get all outlet
  $router->get('/outlets', 'MessageController@getOutlet');
  // Insert message
  $router->post('/message-insert', 'MessageController@store');

  // vendor
  // get user outlet
  $router->get('/user-outlet/{id}', 'MessageController@getUserOutlet');


  /**
   * Outlet Route
   */

  $router->get('/info-outlet/{id}', 'OutletController@index');
  $router->get('/outlet/{id}', 'OutletController@get');
  $router->post('/outlet', 'OutletController@store');
  $router->put('/outlet/{id}', 'OutletController@update');
  $router->delete('/outlet/{id}', 'OutletController@delete');


  // Absence Route
  $router->get('/absence/{id}', 'OutletController@index');
  $router->get('/get-staff/{id}', 'AbsenceController@get_absence');
  $router->post('/absence', 'AbsenceController@store'); //outlet id send by url
  $router->put('/absence/{id}', 'AbsenceController@update');
  $router->delete('/outlet/{id}', 'OutletController@delete');
  $router->post('/absence-mobile/{id}', 'AbsenceController@storeMobile'); //outlet id send by url
  $router->put('/absence-mobile/{id}', 'AbsenceController@updateMobile');


  // User Route
  $router->get('/users/{id}', 'UserController@fetch');
  $router->get('/user-data/{id}', 'UserController@get');


  /**
   * Cashier Route
   */

  // Get Previously Saved Orders
  $router->get('/cashier/get-saved-orders', 'CashierController@getSavedOrder');
  // Get Previously Saved Orders Details
  $router->get('/cashier/get-saved-order-details/{order_id}', 'CashierController@getSavedOrderDetail');
  // Get User With `Petugas Antar` Role
  $router->get('/cashier/get-courir', 'CashierController@getCourir');
  // Get Bank
  $router->get('/cashier/get-bank', 'CashierController@getBank');
  // Search Products By Name
  $router->get('/cashier/search', 'CashierController@search');
  // Use Coupon
  $router->post('/cashier/use-coupon', 'CashierController@useCoupon');
  // Filter Products By Category
  $router->get('/cashier/filter', 'CashierController@filterCategory');
  // Store Order Data
  $router->post('/cashier', 'CashierController@store');
  // Checkout Order
  $router->post('/cashier/checkout', 'CashierController@checkout');
  // Update Previously Saved Order Data
  $router->put('/cashier/{orderId}', 'CashierController@update');
  // Checkout Previously Saved Order Data
  $router->put('/cashier/checkout/{orderId}', 'CashierController@checkoutSavedOrder');


  /**
   * Report Route 
   */

  //Selling Route
  //get all selling data
  $router->get('/selling/{id}', 'ReportController@sellingIndex');
  // short selling data by product
  $router->get('/selling-product/{id}', 'ReportController@sellingByProduct');
  // short selling data by period date
  $router->get('/selling-period', 'ReportController@sellingByDate');
  // product selling dropdown
  $router->get('/product-get', 'ReportController@product');
  $router->get('/product-category-get/{id}', 'ReportController@productType');


  /**
   * Tables Management Route
   */

  //Index
  $router->get('/table','TablesController@index');
  // table list
  $router->get('/table-data/{id}','TablesController@list');
  // get
  $router->get('/table/{id}','TablesController@get');
  // store
  $router->post('/table','TablesController@store');
  // update
  $router->put('/table/{id}','TablesController@update');
  // delete
  $router->delete('/table/{id}','TablesController@delete');

   /**
   * Tables List Route
   */

  //Index
  $router->get('/table-list','TableListController@index');
  // get
  $router->get('/table-list/{id}','TableListController@get');
  // store
  $router->post('/table-list','TableListController@store');
  // update
  $router->put('/table-list/{id}','TableListController@update');
  // delete
  $router->delete('/table-list/{id}','TableListController@delete');


  // Test Route
  $router->get('/test', 'TestController@index');
  


// });
