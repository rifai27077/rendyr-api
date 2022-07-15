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

// Sign In Route
$router->post('/auth/sign-in', 'AuthController@signIn');
$router->post('/auth/register', 'AuthController@register');

// Reset Password
$router->post('/auth/reset-password/verification-code', 'ResetPasswordController@sendVerificationCode');
$router->post('/auth/reset-password', 'ResetPasswordController@resetPassword');

// Logout Route
$router->post('/logout/{user_id}', 'AuthController@logout');

// SplashScreen Route
$router->get('/splash-screen/get-selected-image', 'LoginSplashScreenController@getSelectedImage');
$router->get('/splash-screen/get-selected-image-register-page', 'LoginSplashScreenController@getSelectedImageRegisterPage');


/**
 * EmailActivationCode Route
 */

// Check Token
$router->get('/email-activation/check-token', 'EmailActivationController@checkToken');

// Activate Account
$router->post('/email-activation', 'EmailActivationController@activate');
$router->post('/email-activation/code-validation', 'EmailActivationController@codeValidation');
$router->post('/email-activation/password-validation', 'EmailActivationController@passwordValidation');
$router->post('/email-activation/outlet-pin-validation', 'EmailActivationController@outletPinValidation');

// Self Service Route
$router->get('/no-auth/fetch-products', 'SelfServiceController@fetchProduct');
$router->get('/no-auth/fetch-product-categories', 'ProductCategoryController@fetch');
$router->get('/no-auth/get-outlet/', 'OutletController@index');
$router->post('/no-auth/make-order/', 'SelfServiceController@makeOrder');
$router->get('/no-auth/get-product-variant/{product_id}', 'SelfServiceController@getProductVarian');

// subscription package
$router->get('/subscription-packages/fetch', 'SubscriptionPackageController@fetch');

/**
 * Middleware
 */

$router->group(['middleware' => 'client'], function () use ($router) {

    // Absence Route
    $router->get('/user-absence/{id}', 'AbsenceController@users');
    $router->get('/absence/{id}', 'OutletController@index');
    $router->get('/get-staff/{id}', 'AbsenceController@get_absence');
    $router->post('/absence/presence/{userId}', 'AbsenceController@presence');
    $router->put('/absence/leave/{userId}', 'AbsenceController@leave');
    $router->post('/absence/{id}', 'AbsenceController@store');
    $router->put('/absence/{id}', 'AbsenceController@update');
    $router->post('/absence-mobile/{id}', 'AbsenceController@storeMobile');
    $router->put('/absence-mobile/{id}', 'AbsenceController@updateMobile');

    // Authorize Void Route
    $router->post('/auth/authorize-void/{outletId}', 'AuthController@authorizeVoid');

    // Reset Outlet Pin
    $router->post('/auth/reset-outlet-pin/verification-code', 'ResetOutletPinController@sendVerificationCode');
    $router->post('/auth/reset-outlet-pin', 'ResetOutletPinController@resetOutletPin');

    /**
     * Bank Route
     */

    // Index Page
    $router->get('/banks', 'BankController@index');
    // Get All Bank Data
    $router->get('/banks/fetch', 'BankController@fetch');
    // Get One Row Data
    $router->get('/bank/{id}', 'BankController@get');
    // Store Data
    $router->post('/bank', 'BankController@store');
    // Update Data
    $router->put('/bank/{id}', 'BankController@update');
    // Delete Data
    $router->delete('/bank/{id}', 'BankController@delete');

    /**
     * Xendit Payment Method Route
     */

    // Index Page
    $router->get('/xendit-payment-methods', 'XenditPaymentMethodController@index');
    // Get All Bank Data
    $router->get('/xendit-payment-methods/fetch', 'XenditPaymentMethodController@fetch');
    // Get One Row Data
    $router->get('/xendit-payment-method/{id}', 'XenditPaymentMethodController@get');
    // Store Data
    $router->post('/xendit-payment-method', 'XenditPaymentMethodController@store');
    // Update Data
    $router->put('/xendit-payment-method/{id}', 'XenditPaymentMethodController@update');
    // Delete Data
    $router->delete('/xendit-payment-method/{id}', 'XenditPaymentMethodController@delete');


    /**
     * Billing Route
     */

    //  get billing by xendit id
    // $router->get('/billing/xendit/{xendit_id}', 'BillingController@getDetailBilling');
    // Get Unconfirmed Billing For vendor
    $router->get('/billing/get-vendor-billing/', 'BillingController@getVendorBilling');
    $router->get('/billing/get-vendor-billing-count/', 'BillingController@getVendorBillingCount');
    // Get Detail of Billing Vendor
    $router->get('/billing/get-vendor-billing-detail/{id}', 'BillingController@getDetailVendorBilling');
    // Vendor Confirm Billing
    $router->post('/billing/confirm-billing', 'BillingController@confirmBilling');
    // Check Outlet Subscription
    $router->get('/billing/check-outlet-subscription/{outlet_id}', 'BillingController@checkOutletSubscription');
    // Outlet Subscribe
    $router->post('/billing/subscribe/{outlet_id}', 'BillingController@subscribe');
    // Post Billing Image
    $router->post('/billing/post-billing-image/{id}', 'BillingController@postBillingImage');
    // Get Billing History For Outlet
    $router->get('/billing/get-outlet-billing/{outlet_id}', 'BillingController@getOutletBilling');
    // Get Detail of Billing History For Outlet
    $router->get('/billing/get-outlet-billing-detail/{id}', 'BillingController@getDetailOutletBilling');
    // Get Billing Info For Outlet
    $router->get('/billing/get-billing-info/{id}', 'BillingController@getBillingInfo');
    // Cancel Billing By Outlet
    $router->post('/billing/cancel-billing/{id}', 'BillingController@cancelBilling');
    // check subscribe payment status
    $router->get('/billing/check-subscribe-status/{outlet_id}', 'BillingController@checkSubscribeStatus');
    // chart billing
    $router->get('/billing/chart', 'BillingController@chartBilling');
    $router->get('/billing/chart-double', 'BillingController@doubleChartBilling');


    /**
     * CashFlow Route
     */
    $router->get('/cashflows', 'CashFlowController@index');
    $router->get('/cashflows/summary', 'CashFlowController@summary');
    $router->get('/cashflow/{id}', 'CashFlowController@get');
    $router->post('/cashflow', 'CashFlowController@store');
    $router->put('/cashflow/{id}', 'CashFlowController@update');
    $router->delete('/cashflow/{id}', 'CashFlowController@delete');
    // chart
    $router->get('/cashflows/chart/categories/{outletId}', 'CashFlowController@getChartCategories');
    $router->get('/cashflows/chart/time-series/{outletId}', 'CashFlowController@getChartTimeSeries');


    /**
     * Cashier Route
     */

    // Get Product Table Mode
    $router->get('/cashier/get-product-table-mode', 'ProductController@getProductTableMode');
    // Use Coupon
    $router->post('/cashier/use-coupon', 'CashierController@useCoupon');
    // Use Referal Code
    $router->post('/cashier/use-referal-code', 'CashierController@useReferalCode');
    // Store / Save Order Data
    $router->post('/cashier', 'CashierController@store');
    // Update Previously Saved Order Data
    $router->put('/cashier/{orderId}', 'CashierController@update');
    // Checkout Order
    $router->post('/cashier/checkout', 'CashierController@checkout');
    // Checkout Previously Saved Order Data
    $router->put('/cashier/checkout/{orderId}', 'CashierController@checkoutSavedOrder');


    /**
     * Coupon Route
     */

    // Index Page
    $router->get('/coupons', 'CouponController@datatable');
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
    // Chart
    $router->get('/coupons/chart/{outletId}/total-order', 'CouponController@getChartCount');
    $router->get('/coupons/chart/{outletId}/total-price', 'CouponController@getChartPrice');


    /**
     * Commission Route
     */

    // Index Page
    $router->get('/commissions/datatable', 'CommissionController@datatable');
    // Other
    $router->get('/commissions/fetch', 'CommissionController@fetch');
    // Detail Page
    $router->get('/commission/{id}', 'CommissionController@getComplete');
    // Create Page
    $router->post('/commission', 'CommissionController@store');
    // Update Page
    $router->put('/commission/{id}', 'CommissionController@update');
    // Delete Data
    $router->delete('/commission/{id}', 'CommissionController@delete');


    /**
     * Company Route
     */
    $router->get('/company/get-outlet-list/{id}', 'CompanyController@getOutletList');
    $router->get('/company/get-referal-code/{id}', 'CompanyController@getReferalCode');
    $router->get('/company/get-referal-fee-history/{id}', 'CompanyController@getReferalFeeHistory');
    $router->get('/company/get-has-referal-discount/{id}/{outletId}', 'CompanyController@getHasReferalDiscount');
    $router->post('/company/store-outlet/', 'CompanyController@storeOutlet');
    $router->put('/company/update-outlet/{outlet_id}', 'CompanyController@updateOutlet');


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
    // chart
    $router->get('/customers/chart/total-order/{outletId}', 'CustomerController@getChartTotalOrder');
    $router->get('/customers/chart/shopping-amount/{outletId}', 'CustomerController@getChartShoppingAmount');

    /**
     * Dashboard
     */

    // get Product summary chart
    $router->get('/product-dashboard', 'DashboardController@productGrouping');
    // get Product summary chart
    $router->get('/category-dashboard', 'DashboardController@categoryGrouping');
    // get amount trancaction and selling
    $router->get('/general-dashboard', 'DashboardController@generalGrouping');
    // get average
    $router->get('/average-dashboard', 'DashboardController@avgSelling');
    // selling per hour
    $router->get('/hour-selling-dashboard', 'DashboardController@sellingPerHour');
    // order per hour
    $router->get('/hour-order-dashboard', 'DashboardController@orderPerHour');
    // selling per day
    $router->get('/daily-selling-dashboard', 'DashboardController@sellingPerDay');
    // order per day
    $router->get('/daily-order-dashboard', 'DashboardController@orderPerDay');

    /**
     * Dashboard Central
     */

    // get Product summary chart
    $router->get('/central-product-dashboard', 'CentralDashboardController@productGrouping');
    // get Product summary chart
    $router->get('/central-category-dashboard', 'CentralDashboardController@categoryGrouping');
    // get amount trancaction and selling
    $router->get('/central-general-dashboard', 'CentralDashboardController@generalGrouping');
    // get average
    $router->get('/central-average-dashboard', 'CentralDashboardController@avgSelling');
    // selling per hour
    $router->get('/central-hour-selling-dashboard', 'CentralDashboardController@sellingPerHour');
    // order per hour
    $router->get('/central-hour-order-dashboard', 'CentralDashboardController@orderPerHour');
    // selling per day
    $router->get('/central-daily-selling-dashboard', 'CentralDashboardController@sellingPerDay');
    // order per day
    $router->get('/central-daily-order-dashboard', 'CentralDashboardController@orderPerDay');
    // selling per week
    $router->get('/central-weekly-selling-dashboard', 'CentralDashboardController@sellingWeek');
    // get outlets by company
    $router->get('/central-get-outlets-dashboard', 'CentralDashboardController@getOutlets');
    // get first outlet by company
    $router->get('/central-get-outlet-dashboard', 'CentralDashboardController@getOutletFirst');


    /**
     * Expense Route
     */

    // Expense Index Page
    $router->get('/expenses', 'ExpenseController@index');
    // expense history
    $router->get('/expenses/history/{id}', 'ExpenseController@history');
    // summary
    $router->get('/expense/summary/{id}', 'ExpenseController@summary');
    // Store Data
    $router->post('/expense', 'ExpenseController@store');
    // Update Data
    $router->put('/expense/{id}', 'ExpenseController@update');
    // Delete Data
    $router->delete('/expense/{id}', 'ExpenseController@delete');
    // Get All Data
    $router->get('/expenses/fetch', 'ExpenseController@fetch');
    // Get One Row Data
    $router->get('/expense/{id}', 'ExpenseController@get');
    // chart
    $router->get('/expenses/chart/categories/{outletId}', 'ExpenseController@getChartCategories');
    $router->get('/expenses/chart/time-series/{outletId}', 'ExpenseController@getChartTimeSeries');

    /**
     * Expense Category Route
     */

    // Expense Index Page
    $router->get('/expense-categories', 'ExpenseCategoryController@index');
    // Get All Data
    $router->get('/expense-categories/fetch', 'ExpenseCategoryController@fetch');
    // Get One Row Data
    $router->get('/expense-category/{id}', 'ExpenseCategoryController@getById');
    // Get General Data
    $router->get('/expense-categories/fetch-general-categories', 'ExpenseCategoryController@fetchGeneralCategories');
    // get category by id
    $router->get('/get-category', 'ExpenseCategoryController@get');
    // Store Data
    $router->post('/expense-category', 'ExpenseCategoryController@store');
    // Update Data
    $router->put('/expense-category/{id}', 'ExpenseCategoryController@update');
    // Delete Data
    $router->delete('/expense-category/{id}', 'ExpenseCategoryController@delete');


    /**
     * Inventory Route
     */

    // Index Page
    $router->get('/inventories', 'InventoryController@index');
    // Create Page
    $router->post('/inventory', 'InventoryController@store');
    // Delete Data
    $router->delete('/inventory/{id}', 'InventoryController@delete');
    // Update Page
    $router->put('/inventory/{id}', 'InventoryController@update');
    $router->get('/inventory/products/all', 'InventoryController@fetchProduct');
    $router->get('/inventory/products', 'InventoryController@fetchProductByOutlet');
    // Detail Page
    $router->get('/inventory/{id}', 'InventoryController@get');
    $router->get('/inventory/material-history/{product_material_id}', 'InventoryController@materialHistory');


    /**
     * Invoice Route
     */

    // index page datatable
    $router->get('/invoices', 'InvoiceController@index');
    // generate number
    $router->get('/invoice/generate-number', 'InvoiceController@generateNumber');
    // get print data
    $router->get('/invoice/get-detailed-data/{id}', 'InvoiceController@getDetailedData');
    // store
    $router->post('/invoice', 'InvoiceController@store');
    // void
    $router->put('/invoice/void/{id}', 'InvoiceController@void');
    // checkout
    $router->post('/invoice/checkout/{id}', 'InvoiceController@checkout');
    // get
    $router->get('/invoice/{id}', 'InvoiceController@get');
    // update
    $router->put('/invoice/{id}', 'InvoiceController@update');


    /**
     * Invoice Outlet Route
     */

    // Index Page
    $router->get('/invoice-outlets', 'InvoiceOutletController@index');
    // Get One Row Data
    $router->get('/invoice-outlet/{id}', 'InvoiceOutletController@get');
    // Send Invoice
    $router->post('/invoice-outlet/send-invoice/{id}', 'InvoiceOutletController@sendInvoice');


    /**
     * Marketing Partner
     */
    $router->get('/marketing-partners', 'MarketingPartnerController@index');
    $router->get('/marketing-partners/fetch', 'MarketingPartnerController@fetch');
    $router->get('/marketing-partner/{id}', 'MarketingPartnerController@get');
    $router->post('/marketing-partner', 'MarketingPartnerController@store');
    $router->put('/marketing-partner/{id}', 'MarketingPartnerController@update');
    $router->delete('/marketing-partner/{id}', 'MarketingPartnerController@delete');


    /**
     * Marketing Referal Code
     */
    $router->get('/referal-codes', 'ReferalCodeController@index');
    $router->get('/referal-codes/fetch', 'ReferalCodeController@fetch');
    $router->get('/referal-code/{id}', 'ReferalCodeController@get');
    $router->post('/referal-code', 'ReferalCodeController@store');
    $router->put('/referal-code/{id}', 'ReferalCodeController@update');
    $router->delete('/referal-code/{id}', 'ReferalCodeController@delete');


    /**
     * Marketing Fee History
     */
    $router->get('/marketing-fee-histories/{marketing_partner_id}', 'MarketingFeeHistoryController@index');
    $router->get('/marketing-fee-histories/line-graphic/{outletId}/{marketing_partner_id}', 'MarketingFeeHistoryController@lineGraphic');
    $router->post('/marketing-fee-history/claim-profit/{marketing_partner_id}', 'MarketingFeeHistoryController@claimProfit');


    /**
     * ManageOutlet Route
     */

    // Index Page
    $router->get('/manage-outlets', 'ManageOutletController@index');
    // Get By Id
    $router->get('/manage-outlet/{outlet_id}', 'ManageOutletController@getById');
    // Suspend Outlet
    $router->post('/manage-outlet/suspend/{outlet_id}', 'ManageOutletController@suspend');
    // Remind Outlet
    $router->post('/manage-outlet/remind/{outlet_id}', 'ManageOutletController@remind');
    // Register Chart
    $router->get('/manage-outlet/register/chart', 'ManageOutletController@chartRegister');
    // Give Bonus Package
    $router->post('/manage-outlet/give-bonus-package/{outlet_id}', 'ManageOutletController@giveBonusPackage');
    // Set Interaction Status
    $router->post('/manage-outlet/set-interaction-status/{outlet_id}', 'ManageOutletController@setInteractionStatus');

    /**
     * Manage Company Referal History Route
     */

    // Index Page
    $router->get('/company-referal-histories', 'CompanyReferalHistoryController@index');
    // $router->get('/company-referal-history/{id}', 'CompanyReferalHistoryController@get');
    $router->post('/company-referal-history/claim-fee/{company_id}', 'CompanyReferalHistoryController@claimProfit');

    $router->get('/manage-company-referal', 'ManageCompanyReferalController@index');
    $router->get('/manage-company-referal/{id}', 'ManageCompanyReferalController@get');
    $router->post('/manage-company-referal/claim-fee/{company_id}', 'ManageCompanyReferalController@claimProfit');

    /**
     * Membership Route
     */
    $router->get('/memberships', 'MembershipController@index');
    $router->get('/membership/{id}', 'MembershipController@get');
    $router->post('/membership', 'MembershipController@store');
    $router->post('/membership/claim-point/{id}', 'MembershipController@claimPoint');
    $router->delete('/membership/{id}', 'MembershipController@delete');


    /**
     * Membership Type Route
     */
    $router->get('/membership-types/fetch', 'MembershipTypeController@fetch');


    /**
     * Menu Route
     */

    // Get Aside Menu
    $router->get('/menu-master/{id}', 'MenuController@get_master');
    // Get Sidebar Menu
    $router->get('/menu-burger/{roleId}/{outletId}', 'MenuController@getSidebar');
    $router->get('/new-menu-burger/{roleId}/{outletId}', 'MenuController@getSidebar');
    $router->get('/menu-burger-by-menu-group-id/{roleId}/{outletId}/{menuGroupId}', 'MenuController@getByMenuGroupId');
    // Get Sidebar Menu
    $router->get('/menu-android/{roleId}/{outletId}', 'MenuController@getSidebar');
    // Get sidebar laporan/report
    $router->get('/menu-report/{id}', 'MenuController@get_report');
    // Get Vendor Menu
    $router->get('/menu-vendor/{roleId}/{outletId}', 'MenuController@get_vendor');

    // get Vendor Setting aside
    $router->get('/menu-vendor-settings', 'MenuController@get_vendorSetting');
    $router->get('/menus/get-product-menu', 'MenuController@getProductMenu');
    $router->get('/menus/get-inventory-menu', 'MenuController@getInventoryMenu');
    $router->get('/menus/get-membership-menu', 'MenuController@getMembershipMenu');
    $router->get('/menus/get-split-printer-menu', 'MenuController@getSplitPrinterMenu');
    $router->get('/menus/get-finance-menu', 'MenuController@getFinanceMenu');
    $router->get('/menus/get-self-service-menu', 'MenuController@getSelfServiceMenu');
    $router->get('/menus/get-report-menu', 'MenuController@getReportMenu');
    $router->get('/menus/get-outlet-menu', 'MenuController@getOutletMenu');
    $router->get('/menus/get-setting-menu', 'MenuController@getSettingMenu');
    $router->get('/menus/get-business-menu', 'MenuController@getBusinessMenu');
    $router->get('/menus/get-sales-menu', 'MenuController@getSalesMenu');
    $router->get('/menus/get-hint/{id}', 'MenuController@getHint');

    // Navbar Menu
    $router->get('/navbar-menus/{roleId}/{outletId}', 'NavbarMenuController@fetch');

    // Check User Access
    // $router->get('/menu/check-user-access', 'MenuController@checkUserAccess');
    $router->get('/get-absence', 'AbsenceReportController@getPresence');

    /**
     * Access Right Route
     */
    // Access Right Index Page
    $router->get('/access-rights', 'AccessRightController@index');
    // Access Right Get Menu By Menu X Role
    $router->get('/access-right/get-access-by-outlet/{roleId}/{outletId}', 'AccessRightController@getAccessByOutletId');
    // Access Right Get Default Role Access
    $router->get('/access-right/get-default-role-access', 'AccessRightController@getDefaultRoleAccess');
    // Access Right Store
    $router->post('/access-right', 'AccessRightController@store');
    // Access Right Delete
    $router->delete('/access-right/{menu_id}/{role_id}/{outlet_id}', 'AccessRightController@delete');

    /**
     * Message Route
     */

    // Get sidebar message
    $router->get('/menu-message/{id}', 'MessageController@getUserVendor');
    //get Message
    $router->get('/message', 'MessageController@index');
    // get all outlet
    $router->get('/outlets', 'MessageController@getOutlet');
    // Insert message
    $router->post('/message-insert', 'MessageController@store');
    // get username
    $router->get('/menu-user/{id}', 'MessageController@getusername');
    // get username
    $router->get('/is-read/{id}', 'MessageController@getIsRead');
    // get notif specific
    $router->get('/notif', 'MessageController@notifUser');
    // upadet Message
    $router->put('/message', 'MessageController@update');


    // vendor
    // get user outlet
    // $router->get('/user-outlet/{id}', 'MessageController@getUserOutlet');
    // find user where outlet id
    $router->get('/user-outlet', 'MessageVendorController@findUser');
    // get Outlet
    $router->get('/get-outlet', 'MessageVendorController@getOutlet');
    //get Message
    $router->get('/message-vendor', 'MessageVendorController@index');
    // Insert message
    $router->post('/message-insert-vendor', 'MessageVendorController@store');
    // get username
    $router->get('/menu-user-vendor/{id}', 'MessageVendorController@getusername');
    // get username
    $router->get('/is-read-vendor/{id}', 'MessageVendorController@getIsRead');
    // get notif specific
    $router->get('/notif-vendor', 'MessageVendorController@notifUser');
    // upadet Message
    $router->put('/message-vendor', 'MessageVendorController@update');
    // get latest message
    $router->get('/message-latest', 'MessageVendorController@getLatestMessage');


    /**
     * Order Route
     */

    // for general device (Android)
    $router->get('/order/fetch-saved-orders', 'OrderController@fetchSavedOrder');
    $router->get('/order/fetch-service-order', 'OrderController@fetchServiceOrder');
    $router->get('/order/fetch-delivery-order', 'OrderController@fetchDeliveryOrder');
    $router->get('/order/get-saved-order-print-data/{id}', 'OrderController@getSavedOrderPrintData');
    // Get Previously Saved Orders
    $router->get('/order/get-saved-orders', 'OrderController@getSavedOrder');
    // Get Previously Saved Orders Details
    $router->get('/order/get-saved-order-details/{orderId}', 'OrderController@getSavedOrderDetail');
    $router->get('/order/get-qr-code/{orderId}', 'OrderController@getQrCode');
    // Get Order Table Data
    $router->get('/order/get-table-data/{id}', 'OrderController@getOrderTableData');
    // Get Delivery Order
    $router->get('/order/get-delivery-order', 'OrderController@getDeliveryOrder');
    // Get Delivery Order Detail
    $router->get('/order/delivery-order/{id}', 'OrderController@getDeliveryOrderDetail');
    $router->get('/order/mark-delivery-done/{id}', 'OrderController@markDeliveryDone');
    // Get Service Order
    $router->get('/order/get-service-order', 'OrderController@getServiceOrder');
    // Void Order
    $router->put('/order/void-order/{id}', 'OrderController@void');
    // Split Order
    $router->post('/order/split-order/{id}', 'OrderController@splitOrder');
    // Divide Order
    $router->post('/order/divide-order/{id}', 'OrderController@divideOrder');
    // update Order Service
    $router->put('/order/update-order-service/{id}', 'OrderController@updateOrderService');
    // Get Detail Order Service
    $router->get('/order/get-order-service-detail/{orderId}', 'OrderController@getOrderService');
    // Get Detail Order Delivery
    $router->get('/order/get-order-delivery-detail/{orderId}', 'OrderController@getOrderDelivery');
    // Get Detail Order Reservation
    $router->get('/order/get-order-reservation-detail/{orderId}', 'OrderController@getOrderReservation');
    // Check New Order
    $router->get('/order/check-new-order', 'OrderController@checkNewOrder');
    // Look Order For Delivery Order
    $router->get('/order/look-up/outlet/{outletId}', 'OrderController@lookUp');
    // Get Detail Order Delivery
    $router->get('/order/get-order-detail/{orderId}', 'OrderController@getOrderDetail');
    // Get Detail Order for purchase-order-material
    $router->get('/order/order-detail/{orderId}', 'OrderController@getDetailOrder');
    // get order detail by it self id
    $router->get('/order/order-detail/by-id/{id}', 'OrderController@getOrderDetailById');


    /**
     * Sales Order / Order Transaction Route
     */

    // index page
    $router->get('/order-transactions', 'OrderTransactionController@index');
    // generate number
    $router->get('/order-transaction/generate-number', 'OrderTransactionController@generateNumber');
    // get
    $router->get('/order-transaction/{id}', 'OrderTransactionController@get');
    // store
    $router->post('/order-transaction', 'OrderTransactionController@store');
    // update
    $router->put('/order-transaction/{id}', 'OrderTransactionController@update');
    // void
    $router->delete('/order-transaction/{id}', 'OrderTransactionController@void');


    /**
     * Order Type Route
     */

    // Order Type Delivery Validation
    $router->post('/order-type/delivery-validation', 'OrderTypeController@deliveryValidation');
    // Order Type Service Validation
    $router->post('/order-type/service-validation', 'OrderTypeController@serviceValidation');
    // Order Type Reservation Validation
    $router->post('/order-type/reservation-validation', 'OrderTypeController@reservationValidation');
    // Get Order Types for General POS APP
    $router->get('/order-types/fetch-general', 'OrderTypeController@fetchGeneral');
    // Get Order Types for Kasair APP
    $router->get('/order-types/fetch-kasair', 'OrderTypeController@fetchKasair');


    /**
     * Order Reservation Route
     */

    // Get All Data for DataTable
    $router->get('/order-reservations', 'OrderReservationController@index');
    $router->get('/order-reservations/fetch', 'OrderReservationController@fetch');
    // Store Reservation Data
    $router->post('/order-reservation', 'OrderReservationController@store');
    // Change Reservation Status
    $router->put('/order-reservation/change-status', 'OrderReservationController@changeStatus');

    /**
     * Online Reseller Route
     */
    // datatable
    $router->get('/online-resellers', 'OnlineResellerController@datatable');
    // fetch
    $router->get('/online-resellers/fetch', 'OnlineResellerController@fetch');
    $router->get('/online-resellers/fetch-by-product/{productId}', 'OnlineResellerController@fetchByProduct');


    /**
     * Outlet Route
     */

    // Outlet Info
    $router->get('/info-outlet', 'OutletController@index');
    // Outlet Qr Code
    $router->get('/outlet/get-qr-code/{id}', 'OutletController@getQrCode');
    $router->put('/outlet/set-qr-code/{id}', 'OutletController@setQrCode');
    // Get Outlet Website Image
    $router->get('/outlet/get-website-image/{id}', 'OutletController@getWebsiteImage');
    $router->put('/outlet/set-website-marque/{id}', 'OutletController@setWebsiteMarque');
    // Get Outlet
    $router->get('/outlet/{id}', 'OutletController@get');
    // Update Outlet
    $router->put('/outlet/{id}', 'OutletController@update');
    // Outlet Printer
    $router->put('/outlet/set-printer/{id}', 'OutletController@setPrinter');
    $router->put('/outlet/set-cashier-printer/{id}', 'OutletController@setCashierPrinter');
    $router->put('/outlet/set-first-printer/{id}', 'OutletController@setFirstPrinter');
    $router->put('/outlet/set-second-printer/{id}', 'OutletController@setSecondPrinter');
    $router->get('/outlet/get-printer-preference/{id}', 'OutletController@getPrinterPreference');
    // Delete outlet
    $router->delete('/outlet/{id}', 'OutletController@delete');
    // Change Outlet Status (Open / Close)
    $router->post('/outlet/change-status/{id}', 'OutletController@changeStatus');
    // get data closing outlet
    $router->get('/outlet/get-closing/{outletId}/{closingId}', 'OutletController@getClosing');
    // Change Outlet Pin
    $router->put('/outlet/change-pin/{id}', 'OutletController@changePin');
    // Validate Outlet Pin
    $router->post('/outlet/validate-pin/{id}', 'OutletController@validatePin');
    $router->put('/outlet/tax-and-discount-setting/{id}', 'OutletController@taxAndDiscountSetting');
    $router->put('/outlet/change-website-image/{id}', 'OutletController@changeWebsiteImage');
    $router->put('/outlet/set-feature/{id}', 'OutletController@setFeature');
    $router->put('/outlet/delete-website-image/{id}', 'OutletController@deleteWebsiteImage');
    // Set Latitude & longitude
    $router->put('/outlet/set-location/{id}', 'OutletController@setLocation');

    /**
     * Closing report
     */

    //  index
    $router->get('/closing-report', 'ClosingReportController@index');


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
    $router->get('/payment-methods/invoice-fetch', 'PaymentMethodController@fetchInvoice');
    $router->get('/payment-methods/quotation-fetch', 'PaymentMethodController@quotationFetch');
    $router->get('/payment-methods/fetch-e-wallet', 'PaymentMethodController@fetchEWallet');
    $router->get('/payment-methods/fetch-other-payment-methods', 'PaymentMethodController@fetchOtherPaymentMethod');
    $router->get('/payment-method/outlet/{outletId}', 'PaymentMethodController@getByOutlet');
    $router->get('/payment-method/fetch-by-outlet/{outletId}', 'PaymentMethodController@fetchByOutlet');


    // Payment Route
    $router->get('/payments', 'PaymentController@index');
    $router->get('/payment/tables', 'PaymentController@indexTable');
    $router->get('/payment/{id}', 'PaymentController@get');
    $router->get('/payment/summary/{id}', 'PaymentController@summary');
    $router->get('/payment/history/{id}', 'PaymentController@getHistory');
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


    /**
     * Payroll Route
     */

    // Index Page
    $router->get('/payrolls', 'PayrollController@index');
    // Detail Page
    $router->get('/payroll/{id}', 'PayrollController@get');
    // Create Page
    $router->post('/payroll', 'PayrollController@store');
    // Update Page
    $router->put('/payroll/{id}', 'PayrollController@update');
    // Delete Data
    $router->delete('/payroll/{id}', 'PayrollController@delete');
    // Get All Payroll Based On Outlet Id
    $router->get('/payrolls/fetch', 'PayrollController@fetch');
    // Get User Who is not Paid Yet This Month
    $router->get('/payroll/get-user-to-paid/{outlet_id}', 'PayrollController@getUserToPaid');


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
    // look up product for selling return
    $router->get('/products/selling-return', 'ProductController@indexSellingReturn');
    // index look up
    $router->get('/product-look-up', 'ProductController@indexLookUp');
    // Create Page
    $router->post('/product', 'ProductController@store');
    // Copy Page
    $router->post('/product/copy', 'ProductController@copy');
    // import from csv
    $router->post('/product/import', 'ProductController@import');
    // Update Page
    $router->put('/product/activate-recipe', 'ProductController@activateRecipe');
    $router->put('/product/non-activate-recipe/{id}', 'ProductController@nonActivateRecipe');
    $router->put('/product/{id}', 'ProductController@update');
    // Delete Data
    $router->delete('/product/{id}', 'ProductController@delete');
    $router->get('/products/get-no-promo/{promo_id}', 'ProductController@getNoPromo');
    // Other
    $router->get('/products/get-best-sell', 'ProductController@bestSell');
    $router->get('/products/get-product-has-product-material', 'ProductController@getProductHasProductMaterial');
    $router->get('/products/get-no-product-material', 'ProductController@getNoProductMaterial');
    $router->get('/products/get-unbundled', 'ProductController@getUnbundledDataTable');
    $router->get('/products/all', 'ProductController@all');

    // graphic
    $router->get('/products/general-graphic', 'ProductController@generalGraphic');
    // graphic per line
    $router->get('/products/graphic-per-line/outlet/{outletId}/product/{productId}/month', 'ProductController@lineGraphicMonth');
    $router->get('/products/graphic-per-line/outlet/{outletId}/product/{productId}/year', 'ProductController@lineGraphicYear');
    // graphic general product and category products
    $router->get('/products/general-graphic', 'ProductController@generalGraphicYear');
    $router->get('/products/general-graphic/month', 'ProductController@generalGraphicMonth');
    $router->get('/products/general-graphic/category', 'ProductController@generalGraphicCategory');
    $router->get('/products/general-graphic/category/month', 'ProductController@generalGraphicCategoryMonth');


    $router->get('/products/fetch', 'ProductController@fetch');
    $router->get('/products/fetch-other-products', 'ProductController@fetchOtherProduct');
    $router->get('/other-products', 'ProductController@otherProductDataTable');
    // Detail Page
    $router->get('/product/{id}', 'ProductController@get');
    $router->get('/product/get-for-master/{id}', 'ProductController@getForMaster');
    $router->get('/product/order-history/{id}', 'ProductController@orderHistory');
    $router->get('/product/graphic-history/{id}', 'ProductController@graphicHistory');
    // Sementara
    $router->get('/product-varian/get-product-varian/{product_id}', 'ProductController@getProductVarian');
    $router->get('/product/get-product-x-product-variance/{productId}', 'ProductController@getProductXProductVariance');
    $router->get('/select-product-varian', 'ProductController@selectProductVarian');
    $router->post('/store-product-varian-relation', 'ProductController@storeProductVarian');
    $router->put('/change-product-varian-additinal-price', 'ProductController@changeProductVarianAdditionalPrice');
    $router->delete('/delete-product-varian-relation', 'ProductController@deleteProductVarian');

    /**
     * Product Status
     */

    // Kitchen Page
    $router->get('/product-statuses', 'ProductStatusController@index');
    $router->get('/product-statuses-datas', 'ProductStatusController@datas');
    $router->get('/product-statuses/{id}', 'ProductStatusController@get');
    $router->put('/product-statuses/{id}', 'ProductStatusController@update');

    // Kitchen Page
    $router->get('/product-statuses-bar', 'ProductStatusBarController@index');
    $router->get('/product-statuses-datas-bar', 'ProductStatusBarController@datas');
    $router->get('/product-statuses-bar/{id}', 'ProductStatusBarController@get');
    $router->put('/product-statuses-bar/{id}', 'ProductStatusBarController@update');

    /**
     * Product Rooms
     */

    // Index Page
    $router->get('/product-rooms-kitchen', 'ProductRoomController@kitchen');
    $router->get('/product-rooms-bar', 'ProductRoomController@bar');
    $router->get('/product-rooms-data-kitchen', 'ProductRoomController@dataKitchen');
    $router->get('/product-rooms-data-bar', 'ProductRoomController@dataBar');
    $router->get('/product-rooms/{id}', 'ProductRoomController@get');
    // $router->put('/product-rooms/{id}', 'ProductRoomController@update');
    $router->post('/product-rooms-edit-kitchen', 'ProductRoomController@updateKitchen');
    $router->post('/product-rooms-edit-bar', 'ProductRoomController@updateBar');


    /**
     * Product Material Route
     */

    // Index Page
    $router->get('/product-materials/get-product-recipe', 'ProductMaterialController@getRecipeDataTable');
    $router->get('/product-materials/get-product-material', 'ProductMaterialController@getMaterialDataTable');
    $router->get('/product-materials/get-material', 'ProductMaterialController@getMaterial');
    $router->get('/product-materials/get-receipe', 'ProductMaterialController@getReceipe');
    $router->get('/product-materials/get-code', 'ProductMaterialController@getCode');
    // Create Page
    $router->post('/product-material', 'ProductMaterialController@store');
    // Update Page
    $router->put('/product-material/{id}', 'ProductMaterialController@update');
    // Detail Page
    $router->get('/product-material/{id}', 'ProductMaterialController@get');
    $router->get('/get-product-of-product-material-datatable/{id}', 'ProductMaterialController@getProductOfProductMaterialDataTable');
    // Delete Page
    $router->delete('/product-material/{id}', 'ProductMaterialController@delete');
    // Material To Select in Product Detail Page
    $router->get('/select-product-material', 'ProductMaterialController@selectProductMaterial');
    // Material To Display in Product Detail Page
    $router->get('/product-material/get-product-material/{id}', 'ProductMaterialController@getProductMaterial');
    // Sum Start Price Product
    $router->get('/get-product-start-price/{product_id}', 'ProductMaterialController@getProductStartPrice');
    // Save Product Material Relation
    $router->post('/store-product-material-relation', 'ProductMaterialController@storeProductMaterial');
    // Delete Product Material Relation
    $router->delete('/delete-product-material-relation', 'ProductMaterialController@deleteProductMaterial');
    // Change Product Material Quantity for Product
    $router->put('/change-product-material-quantity', 'ProductMaterialController@changeProductMaterialQuantity');
    // Other
    $router->get('/product-materials/fetch', 'ProductMaterialController@fetch');

    /**
     * Transfer Stock Route
     */
    $router->post('/transfer-stock', 'TransferStockController@store');

    /**
     * Product Variance
     */
    // get data table
    $router->get('/product-variances', 'ProductVarianceController@index');
    // fetch
    $router->get('/product-variances/fetch', 'ProductVarianceController@fetch');
    // fetch by product
    $router->get('/product-variances/fetch-by-product/{productId}', 'ProductVarianceController@fetchByProduct');
    // get
    $router->get('/product-variance/{id}', 'ProductVarianceController@get');
    // store
    $router->post('/product-variance', 'ProductVarianceController@store');
    // update
    $router->put('/product-variance/{id}', 'ProductVarianceController@update');
    // delete
    $router->delete('/product-variance/{id}', 'ProductVarianceController@delete');

    /**
     * Profile Route
     */

    // Update Profile
    $router->put('/profile/update/{id}', 'ProfileController@update');
    // Change Password
    $router->put('/profile/change-password/{id}', 'ProfileController@changePassword');


    /**
     * Promo Route
     */

    // Index Page
    $router->get('/promos', 'PromoController@datatable');
    // Create Page
    $router->post('/promo', 'PromoController@store');
    // Add Product
    $router->post('/promo/add-product/{id}', 'PromoController@addProduct');
    // Update Page
    $router->put('/promo/{id}', 'PromoController@update');
    $router->put('/promo/remove-product/{id}', 'PromoController@removeProduct');
    // Delete Data
    $router->delete('/promo/{id}', 'PromoController@delete');
    // Other
    $router->get('/promos/fetch', 'PromoController@fetch');
    // Detail Page
    $router->get('/promo/get-products/{id}', 'PromoController@detail');
    $router->get('/promo/{id}', 'PromoController@get');
    // chart
    $router->get('/promos/chart/{outletId}/total-order', 'PromoController@getChartOrder');
    $router->get('/promos/chart/{outletId}/total-price', 'PromoController@getChartPrice');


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


    // Purchase Order Route
    $router->get('/purchase-order-recipe', 'PoController@getRecipeDataTable');
    $router->get('/sum-purchase-order-recipe', 'PoController@getSumRecipe');
    $router->get('/purchase-order-material', 'PoController@getMaterialDataTable');
    $router->get('/sum-purchase-order-material', 'PoController@getSumMaterial');
    $router->get('/po/{id}', 'PoController@get');
    $router->get('/po/products/all', 'PoController@fetchProduct');
    $router->get('/po/get-by-po-number/{poNumber}', 'PoController@getByPoNumber');
    $router->get('/po/get-po-detail/{referenceId}', 'PoController@getByReferenceId');
    $router->post('/po', 'PoController@store');
    $router->post('/po-multiple', 'PoController@storeMultiple');
    $router->put('/po/{id}', 'PoController@update');
    $router->delete('/po/{id}', 'PoController@delete');

    /**
     * Xendit Api
     */
    $router->post('/xendit/invoice/create', 'XenditController@createInvoice');


    /**
     * Report Route
     */

    // Summary route
    $router->get('/gross', 'ReportVarianceController@grossSales');
    // summary for commission report
    $router->get('/gross/commission', 'ReportVarianceController@grossSalesCommission');
    // Summary route profit
    $router->get('/profit', 'ReportController@profitSales');

    // Selling Report
    // get all selling data
    $router->get('/selling', 'ReportVarianceController@sellingIndex');
    // get selling report chart by product
    $router->get('/selling-chart', 'ReportVarianceController@orderChart');
    // get product report chart by product
    $router->get('/product-chart', 'ReportController@productChart');
    // get all selling data by order
    $router->get('/selling-order', 'ReportController@sellingOrder');
    // Get Aggregates Value From Selling Category
    $router->get('/report/selling-get-aggregate-value', 'ReportController@getAggregateValue');
    // Get Aggregates Value From Selling Category for selling report
    $router->get('/report/selling-get-aggregate-value/commission', 'ReportController@getAggregateValueCommission');
    // selling by category
    $router->get('/selling-category', 'ReportController@sellingCategory');
    // selling by payment method
    $router->get('/selling-payment', 'ReportController@sellingPayment');
    // selling by product detail
    $router->get('/selling-product-detail', 'ReportController@sellingProductDetail');
    // selling pop up detail order
    $router->get('/selling-order-detail', 'ReportController@detailOrder');
    // selling pop up detail orderType
    $router->get('/selling-orderType-detail', 'ReportController@detailOrderType');
    // selling pop up detail Category
    $router->get('/selling-category-detail', 'ReportController@detailCategory');
    // selling pop up detail Payment
    $router->get('/selling-payment-detail', 'ReportController@detailPayment');
    // selling COGS report
    $router->get('/selling-cogs', 'ReportController@sellingCogs');
    // selling by category chart
    $router->get('/selling-category-chart', 'ReportController@CategoryChart');
    // selling by order_type
    $router->get('/selling-order-type', 'ReportController@sellingOrderType');
    // selling by order_type chart
    $router->get('/selling-order-type-chart', 'ReportController@OrderTypeChart');
    // selling payment chart
    $router->get('/selling-payment-chart', 'ReportController@paymentChart');

    // Selling Report variance

    // get all selling data
    $router->get('/selling-variance', 'ReportVarianceController@sellingIndex');

    // get all selling data for online resealer commision
    $router->get('/selling-variance/online-commision', 'ReportVarianceController@sellingIndexCommission');

    // get product report chart by product
    $router->get('/product-chart-variance', 'ReportVarianceController@productChart');
    $router->get('/product-chart-variance-today', 'ReportVarianceController@productChartToday');

    // // get all selling data by order
    // $router->get('/selling-order', 'ReportVarianceController@sellingOrder');

    // // Get Aggregates Value From Selling Category
    // $router->get('/report/selling-get-aggregate-value', 'ReportVarianceController@getAggregateValue');

    // // selling by category
    // $router->get('/selling-category', 'ReportVarianceController@sellingCategory');

    // // selling by payment method
    // $router->get('/selling-payment', 'ReportVarianceController@sellingPayment');

    // selling by product detail
    $router->get('/selling-product-detail-variance', 'ReportVarianceController@sellingProductDetail');

    // // selling pop up detail order
    // $router->get('/selling-order-detail', 'ReportVarianceController@detailOrder');

    // // selling pop up detail orderType
    // $router->get('/selling-orderType-detail', 'ReportVarianceController@detailOrderType');

    // // selling pop up detail Category
    // $router->get('/selling-category-detail', 'ReportVarianceController@detailCategory');

    // // selling pop up detail Payment
    // $router->get('/selling-payment-detail', 'ReportVarianceController@detailPayment');

    // // selling COGS report
    // $router->get('/selling-cogs', 'ReportVarianceController@sellingCogs');

    // // selling by category chart
    // $router->get('/selling-category-chart', 'ReportVarianceController@CategoryChart');

    // // selling by order_type
    // $router->get('/selling-order-type', 'ReportVarianceController@sellingOrderType');

    // // selling by order_type chart
    // $router->get('/selling-order-type-chart', 'ReportVarianceController@OrderTypeChart');

    // // selling payment chart
    // $router->get('/selling-payment-chart', 'ReportVarianceController@paymentChart');

    // Expense Report
    // get all expense data
    $router->get('/expense', 'ExpenseReportController@expenseIndex');
    // get expense category
    $router->get('/category', 'ExpenseReportController@category');
    // Get Expense Report Summary
    $router->get('/report/expense-get-summary', 'ExpenseReportController@getSummary');
    // Get Aggregates Value From Expense Category
    $router->get('/report/expense-get-aggregate-value', 'ExpenseReportController@getAggregateValue');
    // get expense Chart data
    $router->get('/expense-chart', 'ExpenseReportController@expenseChart');
    // get summary all category
    $router->get('/report/all-category-summary', 'ExpenseReportController@summaryAll');


    // productMaterial report
    $router->get('/product-material-report', 'ProductMaterialReportController@index');

    $router->get('/product-report', 'ProductMaterialReportController@product');

    // Profit and Defisit report
    $router->get('/profit-defisit-report', 'ProfitDefisitReportController@index');
    $router->get('/commision-summary', 'ProfitDefisitReportController@commision');

    // absence Report
    // get data absence by presence
    $router->get('/presence-absence-report', 'AbsenceReportController@index');
    // get detail absence report by user
    $router->get('/detail-absence-report', 'AbsenceReportController@get');
    // get attribute user for detail absence
    $router->get('/detail-attribute-user', 'AbsenceReportController@getAttributUser');

    // short selling data by product
    $router->get('/selling-product/{id}', 'ReportController@sellingByProduct');
    // short selling data by period date
    $router->get('/selling-period', 'ReportController@sellingByDate');
    // product selling dropdown
    $router->get('/product-get', 'ReportController@product');
    $router->get('/product-category-get/{id}', 'ReportController@productType');

    /**
     * Quotation
     */
    // all
    $router->get('/quotations', 'QuotationController@index');
    // quotation so
    $router->get('/quotation-so', 'QuotationController@indexSo');
    // get by id
    $router->get('/quotations/{id}', 'QuotationController@get');
    $router->get('/quotation/{id}', 'QuotationController@getDetailedQuotation');
    // store
    $router->post('/quotations', 'QuotationController@store');
    // new quotation store
    $router->post('/quotation', 'QuotationController@store');
    // update
    $router->put('/quotations/{id}', 'QuotationController@update');
    $router->put('/quotation/{id}', 'QuotationController@update');
    // Delete
    $router->delete('/quotations/{id}', 'QuotationController@delete');
    // generate code
    $router->get('/quotation-code', 'QuotationController@generateSaleOrderCode');


    /**
     * Quotaation Detail
     */
    // get by quotation id (datatable)
    $router->get('/quotation-details/{id}', 'QuotationDetailController@indexDetail');
    // get by quotation id
    $router->get('/quotation-details/by-id/{id}', 'QuotationDetailController@byQuotationId');
    // get by quotation id (not Datatable)
    $router->get('/quotation-detail/get-by-quotation-id/{quotationId}', 'QuotationDetailController@getByQuotationId');

    /**
     * Role Route
     */

    // Role Index Page
    $router->get('/roles', 'RoleController@index');
    // Get All Role Data
    $router->get('/roles/fetch', 'RoleController@fetch');


    /**
     * Sale Order Route
     */

    $router->get('/sale-orders', 'SaleOrderController@getRecipeDataTable');
    $router->get('/sum-sale-orders', 'SaleOrderController@getSumRecipe');
    $router->get('/sale-orders/get-material-datatable', 'SaleOrderController@getMaterialDataTable');
    $router->get('/sum-sale-orders/get-material-datatable', 'SaleOrderController@getSumMaterial');
    $router->get('/sale-order/{id}', 'SaleOrderController@get');
    $router->post('/sale-order', 'SaleOrderController@store');
    $router->put('/sale-order/{id}', 'SaleOrderController@update');
    $router->delete('/sale-order/{id}', 'SaleOrderController@delete');


    /**
     * SplashScreen Route
     */

    // Get All Data
    $router->get('/splash-screens', 'LoginSplashScreenController@fetch');
    // Store Data
    $router->post('/splash-screen', 'LoginSplashScreenController@store');
    // Delete Data
    $router->delete('/splash-screen/{id}', 'LoginSplashScreenController@delete');
    // Get Selected Image to Display
    $router->get('/splash-screen/set-selected-image/{id}', 'LoginSplashScreenController@setSelectedImage');


    /**
     * Struct Route
     */

    // Print Struct
    $router->post('/print-struct', 'StructController@printStruct');
    $router->get('/get-struct', 'StructController@oldGetStruct');
    $router->get('/struct/get-struct', 'StructController@getStruct');
    $router->put('/struct/set-logo/{outlet_id}', 'StructController@setLogo');
    $router->post('/change-struct', 'StructController@changeStruct');
    $router->post('/print-draft-struct', 'StructController@printDraftStruct');
    $router->post('/print-draft-product-bar', 'StructController@printDraftProductBar');
    $router->post('/print-draft-product-kitchen', 'StructController@printDraftProductKitchen');
    $router->post('/print-draft-product-status', 'StructController@printDraftProductStatus');


    /**
     * SubscriptionPackage Route
     */

    // Index Page
    $router->get('/subscription-packages', 'SubscriptionPackageController@index');
    // Fetch Data
    $router->get('/subscription-packages/fetch', 'SubscriptionPackageController@fetch');
    $router->get('/subscription-packages/fetch-free', 'SubscriptionPackageController@fetchFree');
    // Fetch Hardware
    $router->get('/subscription-packages/fetch-hardware', 'SubscriptionPackageController@fetchHardware');
    $router->get('/subscription-packages/fetch-hardware-free', 'SubscriptionPackageController@fetchHardwareFree');
    // Fetch More Option
    $router->get('/subscription-packages/fetch-more-option', 'SubscriptionPackageController@fetchMoreOption');
    // Store Data
    $router->post('/subscription-package', 'SubscriptionPackageController@store');
    // Update Data
    $router->put('/subscription-package/{id}', 'SubscriptionPackageController@update');
    // Get One Row Data
    $router->get('/subscription-package/{id}', 'SubscriptionPackageController@get');
    // Delete Data
    $router->delete('/subscription-package/{id}', 'SubscriptionPackageController@delete');


    /**
     * Supplier Route
     */
    $router->group(['prefix' => 'suppliers'], function () use ($router) {
        $router->get('datatable', 'SupplierController@dataTable');
        $router->get('get/{id}', 'SupplierController@get');
        $router->get('fetch', 'SupplierController@fetch');
        $router->post('store', 'SupplierController@store');
        $router->put('update/{id}', 'SupplierController@update');
    });
    $router->delete('/supplier/{id}', 'SupplierController@delete');


    /**
     * Table Route
     */

    // index-table
    $router->get('/table-data', 'TablesController@list');
    // index all data
    $router->get('/table', 'TablesController@index');
    $router->get('/table/get-card-mode', 'TablesController@getCardMode');
    $router->get('/table/download-qr-code/{id}', 'TablesController@downloadQrCode');
    // get
    $router->get('/table/{id}', 'TablesController@get');
    //store
    $router->post('/table', 'TablesController@store');
    // update
    $router->put('/table/{id}', 'TablesController@update');
    //delete
    $router->delete('/table/{id}', 'TablesController@delete');


    /**
     * Table-list
     */

    // index all data
    $router->get('/table-list', 'TableListController@index');
    // get
    $router->get('/table-list/{id}', 'TableListController@get');
    //store
    $router->post('/table-list', 'TableListController@store');
    // update
    $router->put('/table-list/{id}', 'TableListController@update');
    //delete
    $router->delete('/table-list/{id}', 'TableListController@delete');


    /**
     * Unit of Measurement Route
     */

    // Index Page
    $router->get('/uoms', 'UomController@index');
    // Get All Uom Data
    $router->get('/uoms/fetch', 'UomController@fetch');
    // Get One Row Data
    $router->get('/uom/{id}', 'UomController@get');
    // Store Data
    $router->post('/uom', 'UomController@store');
    // Update Data
    $router->put('/uom/{id}', 'UomController@update');
    // Delete Data
    $router->delete('/uom/{id}', 'UomController@delete');

    /**
     * Outlet X Uom Route
     */
    $router->get('/uoms/get-by-outlet-x-uom', 'UomController@getByOutletXUom');
    $router->get('/uoms/outlet-x-uom', 'UomController@fetchOutletXUom');
    $router->post('/uom/outlet-x-uom', 'UomController@storeOutletXUom');
    $router->delete('/uom/outlet-x-uom/{uom_id}/{outlet_id}', 'UomController@deleteOutletXUom');


    /**
     * User Route
     */

    // Index Page
    $router->get('/users', 'UserController@index');
    // Create Page
    $router->post('/user', 'UserController@store');
    // Update Page
    $router->put('/user/{id}', 'UserController@update');
    // Delete Page
    $router->delete('/user/{id}', 'UserController@delete');
    // Get User By Outlet ID
    $router->get('/users/fetch', 'UserController@fetch');
    // Get User By ID
    $router->get('/user-data/{id}', 'UserController@get');
    // get user employee datatable
    $router->get('/user/get-employee-datatable', 'UserController@getEmployeeDataTable');
    // get user employee for product commission
    $router->get('/user/get-commission-by-product/{productId}', 'UserController@getCommissionByProduct');
    $router->get('/user/fetch-commission-by-product/{productId}', 'UserController@fetchCommissionByProduct');
    // get user employee
    $router->get('/user/fetch-employee', 'UserController@fetchEmployee');
    // Get User With `Pengantar` Role
    $router->get('/user/get-delivery-agent', 'UserController@getDeliveryAgentDataTable');
    $router->get('/user/fetch-delivery-agent', 'UserController@fetchDeliveryAgent');
    // Get User Who is not Paid Yet This Month
    $router->get('/user/get-user-to-paid', 'UserController@getUserToPaid');
    // get user by employee id
    $router->get('/user/get-by-employee', 'UserController@getByEmployee');

    /**
     * Employee Commission
     */
    $router->get('/employee-commissions', 'EmployeeCommissionController@index');
    $router->get('/employee-commissions/show', 'EmployeeCommissionController@show');
    $router->get('/employee-commissions/users/{userId}', 'EmployeeCommissionController@getByEmployee');
    $router->get('/employee-commissions/users/{userId}/last-commission', 'EmployeeCommissionController@getLastCommission');
    $router->post('/employee-commissions/users/{userId}/claim-commission', 'EmployeeCommissionController@claimCommission');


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
    // Get All Vehicle
    $router->get('/vehicles/fetch', 'VehicleController@fetch');
    // Create Page
    $router->post('/vehicle', 'VehicleController@store');
    // Update Page
    $router->put('/vehicle/{id}', 'VehicleController@update');
    // Delete Data
    $router->delete('/vehicle/{id}', 'VehicleController@delete');


    /**
     * Workstate Route
     */

    // Get Service Workstate Data
    $router->get('/workstates/fetch-service-workstate', 'WorkstateController@fetchServiceWorkstate');
    // Get Order Workstate Data
    $router->get('/workstates/fetch-order-workstate', 'WorkstateController@fetchOrderWorkstate');
    // Get Delivery Workstate Data`
    $router->get('/workstates/fetch-delivery-workstate', 'WorkstateController@fetchDeliveryWorkstate');
    // Get Reservation Workstate Data
    $router->get('/workstates/fetch-reservation-workstate', 'WorkstateController@fetchReservationWorkstate');

    /**
     * Interaction Route
     */

    // Index Page
    $router->get('/interactions', 'InteractionController@index');
    // Detail Page
    $router->get('/interaction/{id}', 'InteractionController@get');
    $router->get('/interactions/outlet/{outletId}', 'InteractionController@getByOutlet');
    // Create Page
    $router->post('/interaction', 'InteractionController@store');
    // Update Page
    $router->put('/interaction/{id}', 'InteractionController@update');
    // Delete Data
    $router->delete('/interaction/{id}', 'InteractionController@delete');
    // Other
    $router->get('/interactions/fetch', 'InteractionController@fetch');

    /**
     * Announcement Route
     */

    // Index Page
    $router->get('/announcements', 'AnnouncementController@index');
    // Detail Page
    $router->get('/announcement/{id}', 'AnnouncementController@get');
    // Create Page
    $router->post('/announcement', 'AnnouncementController@store');
    // Update Page
    $router->put('/announcement/{id}', 'AnnouncementController@update');
    // Delete Data
    $router->delete('/announcement/{id}', 'AnnouncementController@delete');
    // Other
    $router->get('/announcements/fetch', 'AnnouncementController@fetch');
    // Send Notification
    $router->post('/announcement/send-notification/{id}', 'AnnouncementController@sendNotification');

    /**
     * Stock Opname Route
     */

    // Index Page
    $router->get('/stock-opnames', 'StockOpnameController@index');
    // get summary
    $router->get('/stock-opname/summary', 'StockOpnameController@getSummary');
    // Detail Page
    $router->get('/stock-opname/{id}', 'StockOpnameController@get');
    // Create Page
    $router->post('/stock-opname', 'StockOpnameController@store');
    // Update Page
    $router->put('/stock-opname/{id}', 'StockOpnameController@update');
    // Delete Data
    $router->delete('/stock-opname/{id}', 'StockOpnameController@delete');
    // Other
    $router->get('/stock-opnames/fetch', 'StockOpnameController@fetch');

    /**
     * Detail Stock Opname Route
     */

    // Index Page
    $router->get('/detail-stock-opnames', 'DetailStockOpnameController@index');
    // Detail Page
    $router->get('/detail-stock-opname/{id}', 'DetailStockOpnameController@get');
    // get summary
    $router->get('/detail-stock-opname/summary/{id}', 'DetailStockOpnameController@getSummary');
    // Detail By Id
    $router->get('/detail-stock-opname/by-id/{id}', 'DetailStockOpnameController@getById');
    // get by stock opname id
    $router->get('/detail-stock-opname/by-stock-id/{id}', 'DetailStockOpnameController@getByStockId');
    // datatable
    $router->get('/detail-stock-opname/datatable/{id}', 'DetailStockOpnameController@getByIdDataTable');
    // Create Page
    $router->post('/detail-stock-opname', 'DetailStockOpnameController@store');
    // Update Page
    $router->put('/detail-stock-opname/{id}', 'DetailStockOpnameController@update');
    // Delete Data
    $router->delete('/detail-stock-opname/{id}', 'DetailStockOpnameController@delete');
    // Other
    $router->get('/detail-stock-opnames/fetch', 'DetailStockOpnameController@fetch');

    /**
     * Interaction Category Route
     */

    // Index Page
    // $router->get('/interactions', 'InteractionController@index');
    // Detail Page
    // $router->get('/interaction/{id}', 'InteractionController@get');
    // Create Page
    // $router->post('/interaction', 'InteractionController@store');
    // Update Page
    // $router->put('/interaction/{id}', 'InteractionController@update');
    // Delete Data
    // $router->delete('/interaction/{id}', 'InteractionController@delete');
    // Other
    $router->get('/interaction-category/fetch', 'InteractionCategoryController@fetch');

    /**
     * Delivery Order Route
     */

    // Index Page
    $router->get('/delivery-orders', 'DeliveryOrderController@index');
    // Detail Page
    $router->get('/delivery-order/{id}', 'DeliveryOrderController@get');
    $router->get('/delivery-orders/outlet/{outletId}', 'DeliveryOrderController@getByOutlet');
    // Create Page
    $router->post('/delivery-order', 'DeliveryOrderController@store');
    // Update Page
    $router->put('/delivery-order/{id}', 'DeliveryOrderController@update');
    // Delete Data
    $router->delete('/delivery-order/{id}', 'DeliveryOrderController@delete');
    // print counter
    $router->post('/delivery-orders/print/counter/{id}', 'DeliveryOrderController@printCounter');
    // generat DO number
    $router->get('/delivery-orders/generateDoNumber/{outletId}', 'DeliveryOrderController@generateDoNumber');
    // Other
    $router->get('/delivery-orders/fetch', 'DeliveryOrderController@fetch');
    $router->get('/delivery-orders/get-invoice/order/{orderId}', 'DeliveryOrderController@getInvoiceByOrder');


    /**
     * Selling Return
     */

    //  index
    $router->get('/selling-returns', 'SellingReturnController@index');
    // detail
    $router->get('/selling-return/{id}', 'SellingReturnController@get');
    // fetch
    $router->get('/selling-return', 'SellingReturnController@fetch');
    // insert
    $router->post('/selling-returns', 'SellingReturnController@store');
    // update stock
    $router->put('/selling-return/update-stock/{id}', 'SellingReturnController@turnBackStock');
    // update
    $router->put('/selling-return/{id}', 'SellingReturnController@update');
    // delete
    $router->delete('/selling-returns/{id}', 'SellingReturnController@delete');


    /**
     * Usage Route
     */

    // Index Page
    $router->get('/usages', 'UsageController@index');
    $router->post('/usage', 'UsageController@store');

    // feature preset
    $router->get('/feature-presets', 'FeaturePresetController@fetch');
    $router->get('/feature-preset/{id}', 'FeaturePresetController@getById');
});

/**
 * Xendit Api
 * matter not inside authorized endpoint
 */

// plan A
$router->post('/xendit/confirm-payment', 'XenditController@paymentConfirm');
// plan B
$router->post('/xendit/confirm-response', 'XenditController@paymentConfirmFromXendit');
// get Invoice
$router->get('/xendit/get/{id}', 'XenditController@getInvoice');
// get Data billing from xendit
$router->get('/billing/xendit/{xendit_id}', 'BillingController@getDataBilling');
// get data billing on our server
$router->get('/billing/xendit/by-id/{id}', 'BillingController@getDataBillingById');

// API test route
$router->get('/', 'Controller@welcome');
$router->get('/test', 'TestController@index');
$router->get('/seed-expense', 'TestController@seedExpenseCategory');
$router->get('/seed-uom', 'TestController@seedOutletXUom');
$router->get('/try', 'trysort@index');

// get server time
$router->get('/server-time', function () {
    return response()->json([
        "server_time" => date('Y-m-d H:i:s')
    ]);
});
