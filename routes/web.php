<?php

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

$api = app('Dingo\Api\Routing\Router');

$api->version('v1', function ($api) {

    $api->group(['namespace' => 'App\Http\Controllers'], function () use ($api) {

        $api->group(['middleware' => ['cors']], function () use ($api) {

            // authcontroller
            $api->post('/auth/register', 'AuthController@register');
            $api->post('/auth/sign-in', 'AuthController@signIn');
            $api->post('/logout/{user_id}', 'AuthController@signOut');

            // resetpasswordcontroller
            $api->post('/auth/reset-password/send-reset-password-email', 'ResetPasswordController@sendResetPasswordEmail');
            $api->post('/auth/reset-password', 'ResetPasswordController@resetPassword');

            // loginsplashscreencontroller
            $api->get('/splash-screen/get-selected-image', 'LoginSplashScreenController@getSelectedImage');
            $api->get('/splash-screen/get-selected-image-register-page', 'LoginSplashScreenController@getSelectedImageRegisterPage');

            // emailactivationcontroller
            $api->get('/email-activation/check-token', 'EmailActivationController@checkToken');
            $api->post('/email-activation', 'EmailActivationController@activate');
            $api->post('/email-activation/code-validation', 'EmailActivationController@codeValidation');
            $api->post('/email-activation/password-validation', 'EmailActivationController@passwordValidation');
            $api->post('/email-activation/outlet-pin-validation', 'EmailActivationController@outletPinValidation');

            // selfservicecontroller - TODO
            $api->get('/no-auth/fetch-products', 'SelfServiceController@fetchProduct');
            $api->get('/no-auth/fetch-product-categories', 'ProductCategoryController@fetch');
            $api->get('/no-auth/get-outlet/', 'OutletController@index');
            $api->post('/no-auth/make-order/', 'SelfServiceController@makeOrder');
            $api->get('/no-auth/get-product-variant/{product_id}', 'SelfServiceController@getProductVarian');
        });

        $api->group(['middleware' => ['client', 'cors']], function () use ($api) {

            // absencecontroller - TODO
            $api->get('/user-absence/{id}', 'AbsenceController@users');
            $api->get('/absence/{id}', 'OutletController@index');
            $api->get('/get-staff/{id}', 'AbsenceController@get_absence');
            $api->post('/absence/presence/{userId}', 'AbsenceController@presence');
            $api->put('/absence/leave/{userId}', 'AbsenceController@leave');
            $api->post('/absence/{id}', 'AbsenceController@store');
            $api->put('/absence/{id}', 'AbsenceController@update');
            $api->post('/absence-mobile/{id}', 'AbsenceController@storeMobile');
            $api->put('/absence-mobile/{id}', 'AbsenceController@updateMobile');

            // resetoutletpincontroller
            $api->post('/auth/reset-outlet-pin/verification-code', 'ResetOutletPinController@sendVerificationCode');
            $api->post('/auth/reset-outlet-pin', 'ResetOutletPinController@resetOutletPin');

            // bankcontroller
            $api->get('/banks', 'BankController@index');
            $api->get('/banks/fetch', 'BankController@fetch');
            $api->get('/bank/{id}', 'BankController@get');
            $api->post('/bank', 'BankController@store');
            $api->put('/bank/{id}', 'BankController@update');
            $api->delete('/bank/{id}', 'BankController@delete');

            // xenditcontroller TODO
            $api->get('/xendit-payment-methods', 'XenditPaymentMethodController@index');
            $api->get('/xendit-payment-methods/fetch', 'XenditPaymentMethodController@fetch');
            $api->get('/xendit-payment-method/{id}', 'XenditPaymentMethodController@get');
            $api->post('/xendit-payment-method', 'XenditPaymentMethodController@store');
            $api->put('/xendit-payment-method/{id}', 'XenditPaymentMethodController@update');
            $api->delete('/xendit-payment-method/{id}', 'XenditPaymentMethodController@delete');

            // billingcontroller
            // $api->get('/billing/xendit/{xendit_id}', 'BillingController@getDetailBilling');
            // Get Unconfirmed Billing For vendor
            $api->get('/billing/get-vendor-billing/', 'BillingController@getVendorBilling');
            $api->get('/billing/get-vendor-billing-count/', 'BillingController@getVendorBillingCount');
            // Get Detail of Billing Vendor
            $api->get('/billing/get-vendor-billing-detail/{id}', 'BillingController@getDetailVendorBilling');
            // Vendor Confirm Billing
            $api->post('/billing/confirm-billing', 'BillingController@confirmBilling');
            // Check Outlet Subscription
            $api->get('/billing/check-outlet-subscription/{outlet_id}', 'BillingController@checkOutletSubscription');
            // Outlet Subscribe
            $api->post('/billing/subscribe/{outlet_id}', 'BillingController@subscribe');
            // Post Billing Image
            $api->post('/billing/post-billing-image/{id}', 'BillingController@postBillingImage');
            // Get Billing History For Outlet
            $api->get('/billing/get-outlet-billing/{outlet_id}', 'BillingController@getOutletBilling');
            // Get Detail of Billing History For Outlet
            $api->get('/billing/get-outlet-billing-detail/{id}', 'BillingController@getDetailOutletBilling');
            // Get Billing Info For Outlet
            $api->get('/billing/get-billing-info/{id}', 'BillingController@getBillingInfo');
            // Cancel Billing By Outlet
            $api->post('/billing/cancel-billing/{id}', 'BillingController@cancelBilling');
            // check subscribe payment status
            $api->get('/billing/check-subscribe-status/{outlet_id}', 'BillingController@checkSubscribeStatus');
            // chart billing
            $api->get('/billing/chart', 'BillingController@chartBilling');
            $api->get('/billing/chart-double', 'BillingController@doubleChartBilling');

            // cashflowcontroller
            $api->get('/cashflows', 'CashFlowController@index');
            $api->get('/cashflows/summary', 'CashFlowController@summary');
            $api->get('/cashflow/{id}', 'CashFlowController@get');
            $api->get('/cashflows/chart/categories/{outletId}', 'CashFlowController@getChartCategories');
            $api->get('/cashflows/chart/time-series/{outletId}', 'CashFlowController@getChartTimeSeries');
            $api->post('/cashflow', 'CashFlowController@store');
            $api->put('/cashflow/{id}', 'CashFlowController@update');
            $api->delete('/cashflow/{id}', 'CashFlowController@delete');


            /**
             * Cashier Route
             */

            // Get Product Table Mode
            $api->get('/cashier/get-product-table-mode', 'ProductController@getProductTableMode');
            // Use Coupon
            $api->post('/cashier/use-coupon', 'CashierController@useCoupon');
            // Use Referal Code
            $api->post('/cashier/use-referal-code', 'CashierController@useReferalCode');
            // Store / Save Order Data
            $api->post('/cashier', 'CashierController@store');
            // Update Previously Saved Order Data
            $api->put('/cashier/{orderId}', 'CashierController@update');
            // Checkout Order
            $api->post('/cashier/checkout', 'CashierController@checkout');
            // Checkout Previously Saved Order Data
            $api->put('/cashier/checkout/{orderId}', 'CashierController@checkoutSavedOrder');


            /**
             * Coupon Route
             */

            // Index Page
            $api->get('/coupons', 'CouponController@datatable');
            // Create Page
            $api->post('/coupon', 'CouponController@store');
            // Update Page
            $api->put('/coupon/{id}', 'CouponController@update');
            // Other
            $api->get('/coupons/fetch', 'CouponController@fetch');
            // Delete Data
            $api->delete('/coupon/{id}', 'CouponController@delete');
            // Detail Page
            $api->get('/coupon/{id}', 'CouponController@get');
            // Chart
            $api->get('/coupons/chart/{outletId}/total-order', 'CouponController@getChartCount');
            $api->get('/coupons/chart/{outletId}/total-price', 'CouponController@getChartPrice');


            /**
             * Commission Route
             */

            // Index Page
            $api->get('/commissions/datatable', 'CommissionController@datatable');
            // Other
            $api->get('/commissions/fetch', 'CommissionController@fetch');
            // Detail Page
            $api->get('/commission/{id}', 'CommissionController@getComplete');
            // Create Page
            $api->post('/commission', 'CommissionController@store');
            // Update Page
            $api->put('/commission/{id}', 'CommissionController@update');
            // Delete Data
            $api->delete('/commission/{id}', 'CommissionController@delete');


            /**
             * Company Route
             */
            $api->get('/company/get-outlet-list/{id}', 'CompanyController@getOutletList');
            $api->get('/company/get-referal-code/{id}', 'CompanyController@getReferalCode');
            $api->get('/company/get-referal-fee-history/{id}', 'CompanyController@getReferalFeeHistory');
            $api->get('/company/get-has-referal-discount/{id}/{outletId}', 'CompanyController@getHasReferalDiscount');
            $api->post('/company/store-outlet/', 'CompanyController@storeOutlet');
            $api->put('/company/update-outlet/{outlet_id}', 'CompanyController@updateOutlet');


            /**
             * Customer Type Route
             */

            // Index Page
            $api->get('/customer-types', 'CustomerTypeController@index');
            // Detail Page
            $api->get('/customer-type/{id}', 'CustomerTypeController@get');
            // Create Page
            $api->post('/customer-type', 'CustomerTypeController@store');
            // Update Page
            $api->put('/customer-type/{id}', 'CustomerTypeController@update');
            // Delete Data
            $api->delete('/customer-type/{id}', 'CustomerTypeController@delete');
            // Other
            $api->get('/customer-types/fetch', 'CustomerTypeController@fetch');


            /**
             * Customer Route
             */

            // Index Page
            $api->get('/customers', 'CustomerController@index');
            // Create Page
            $api->post('/customer', 'CustomerController@store');
            // Update Page
            $api->put('/customer/{id}', 'CustomerController@update');
            // Delete
            $api->delete('/customer/{id}', 'CustomerController@delete');
            // Other
            $api->get('/customers/fetch', 'CustomerController@fetch');
            // Detail Page
            $api->get('/customer/{id}', 'CustomerController@get');
            $api->get('/customer/order-history/{customer_id}', 'CustomerController@orderHistory');
            $api->get('/customer/order-detail-history/{order_id}', 'CustomerController@orderDetailHistory');
            // chart
            $api->get('/customers/chart/total-order/{outletId}', 'CustomerController@getChartTotalOrder');
            $api->get('/customers/chart/shopping-amount/{outletId}', 'CustomerController@getChartShoppingAmount');

            /**
             * Dashboard
             */

            // get Product summary chart
            $api->get('/product-dashboard', 'DashboardController@productGrouping');
            // get Product summary chart
            $api->get('/category-dashboard', 'DashboardController@categoryGrouping');
            // get amount trancaction and selling
            $api->get('/general-dashboard', 'DashboardController@generalGrouping');
            // get average
            $api->get('/average-dashboard', 'DashboardController@avgSelling');
            // selling per hour
            $api->get('/hour-selling-dashboard', 'DashboardController@sellingPerHour');
            // order per hour
            $api->get('/hour-order-dashboard', 'DashboardController@orderPerHour');
            // selling per day
            $api->get('/daily-selling-dashboard', 'DashboardController@sellingPerDay');
            // order per day
            $api->get('/daily-order-dashboard', 'DashboardController@orderPerDay');

            /**
             * Dashboard Central
             */

            // get Product summary chart
            $api->get('/central-product-dashboard', 'CentralDashboardController@productGrouping');
            // get Product summary chart
            $api->get('/central-category-dashboard', 'CentralDashboardController@categoryGrouping');
            // get amount trancaction and selling
            $api->get('/central-general-dashboard', 'CentralDashboardController@generalGrouping');
            // get average
            $api->get('/central-average-dashboard', 'CentralDashboardController@avgSelling');
            // selling per hour
            $api->get('/central-hour-selling-dashboard', 'CentralDashboardController@sellingPerHour');
            // order per hour
            $api->get('/central-hour-order-dashboard', 'CentralDashboardController@orderPerHour');
            // selling per day
            $api->get('/central-daily-selling-dashboard', 'CentralDashboardController@sellingPerDay');
            // order per day
            $api->get('/central-daily-order-dashboard', 'CentralDashboardController@orderPerDay');
            // selling per week
            $api->get('/central-weekly-selling-dashboard', 'CentralDashboardController@sellingWeek');
            // get outlets by company
            $api->get('/central-get-outlets-dashboard', 'CentralDashboardController@getOutlets');
            // get first outlet by company
            $api->get('/central-get-outlet-dashboard', 'CentralDashboardController@getOutletFirst');


            /**
             * Expense Route
             */

            // Expense Index Page
            $api->get('/expenses', 'ExpenseController@index');
            // expense history
            $api->get('/expenses/history/{id}', 'ExpenseController@history');
            // summary
            $api->get('/expense/summary/{id}', 'ExpenseController@summary');
            // Store Data
            $api->post('/expense', 'ExpenseController@store');
            // Update Data
            $api->put('/expense/{id}', 'ExpenseController@update');
            // Delete Data
            $api->delete('/expense/{id}', 'ExpenseController@delete');
            // Get All Data
            $api->get('/expenses/fetch', 'ExpenseController@fetch');
            // Get One Row Data
            $api->get('/expense/{id}', 'ExpenseController@get');
            // chart
            $api->get('/expenses/chart/categories/{outletId}', 'ExpenseController@getChartCategories');
            $api->get('/expenses/chart/time-series/{outletId}', 'ExpenseController@getChartTimeSeries');

            /**
             * Expense Category Route
             */

            // Expense Index Page
            $api->get('/expense-categories', 'ExpenseCategoryController@index');
            // Get All Data
            $api->get('/expense-categories/fetch', 'ExpenseCategoryController@fetch');
            $api->get('/expense-categories/fetch-by-outlet/{outletId}', 'ExpenseCategoryController@fetchByOutletId');
            // Get One Row Data
            $api->get('/expense-category/{id}', 'ExpenseCategoryController@getById');
            // Get General Data
            $api->get('/expense-categories/fetch-general-categories/{outletId}', 'ExpenseCategoryController@fetchGeneralCategories');
            // get category by id
            $api->get('/get-category', 'ExpenseCategoryController@get');
            // Store Data
            $api->post('/expense-category', 'ExpenseCategoryController@store');
            // Update Data
            $api->put('/expense-category/{id}', 'ExpenseCategoryController@update');
            // Delete Data
            $api->delete('/expense-category/{id}', 'ExpenseCategoryController@delete');


            /**
             * Inventory Route
             */

            // Index Page
            $api->get('/inventories', 'InventoryController@index');
            // Create Page
            $api->post('/inventory', 'InventoryController@store');
            // Delete Data
            $api->delete('/inventory/{id}', 'InventoryController@delete');
            // Update Page
            $api->put('/inventory/{id}', 'InventoryController@update');
            $api->get('/inventory/products/all', 'InventoryController@fetchProduct');
            $api->get('/inventory/products', 'InventoryController@fetchProductByOutlet');
            // Detail Page
            $api->get('/inventory/{id}', 'InventoryController@get');
            $api->get('/inventory/material-history/{product_material_id}', 'InventoryController@materialHistory');


            /**
             * Invoice Route
             */

            // index page datatable
            $api->get('/invoices', 'InvoiceController@index');
            // generate number
            $api->get('/invoice/generate-number', 'InvoiceController@generateNumber');
            // get print data
            $api->get('/invoice/get-detailed-data/{id}', 'InvoiceController@getDetailedData');
            // store
            $api->post('/invoice', 'InvoiceController@store');
            // void
            $api->put('/invoice/void/{id}', 'InvoiceController@void');
            // checkout
            $api->post('/invoice/checkout/{id}', 'InvoiceController@checkout');
            // get
            $api->get('/invoice/{id}', 'InvoiceController@get');
            // update
            $api->put('/invoice/{id}', 'InvoiceController@update');


            /**
             * Invoice Outlet Route
             */

            // Index Page
            $api->get('/invoice-outlets', 'InvoiceOutletController@index');
            // Get One Row Data
            $api->get('/invoice-outlet/{id}', 'InvoiceOutletController@get');
            // Send Invoice
            $api->post('/invoice-outlet/send-invoice/{id}', 'InvoiceOutletController@sendInvoice');


            /**
             * Marketing Partner
             */
            $api->get('/marketing-partners', 'MarketingPartnerController@index');
            $api->get('/marketing-partners/fetch', 'MarketingPartnerController@fetch');
            $api->get('/marketing-partner/{id}', 'MarketingPartnerController@get');
            $api->post('/marketing-partner', 'MarketingPartnerController@store');
            $api->put('/marketing-partner/{id}', 'MarketingPartnerController@update');
            $api->delete('/marketing-partner/{id}', 'MarketingPartnerController@delete');


            /**
             * Marketing Referal Code
             */
            $api->get('/referal-codes', 'ReferalCodeController@index');
            $api->get('/referal-codes/fetch', 'ReferalCodeController@fetch');
            $api->get('/referal-code/{id}', 'ReferalCodeController@get');
            $api->post('/referal-code', 'ReferalCodeController@store');
            $api->put('/referal-code/{id}', 'ReferalCodeController@update');
            $api->delete('/referal-code/{id}', 'ReferalCodeController@delete');


            /**
             * Marketing Fee History
             */
            $api->get('/marketing-fee-histories/{marketing_partner_id}', 'MarketingFeeHistoryController@index');
            $api->get('/marketing-fee-histories/line-graphic/{outletId}/{marketing_partner_id}', 'MarketingFeeHistoryController@lineGraphic');
            $api->post('/marketing-fee-history/claim-profit/{marketing_partner_id}', 'MarketingFeeHistoryController@claimProfit');


            /**
             * ManageOutlet Route
             */

            // Index Page
            $api->get('/manage-outlets', 'ManageOutletController@index');
            // Get By Id
            $api->get('/manage-outlet/{outlet_id}', 'ManageOutletController@getById');
            // Suspend Outlet
            $api->post('/manage-outlet/suspend/{outlet_id}', 'ManageOutletController@suspend');
            // Remind Outlet
            $api->post('/manage-outlet/remind/{outlet_id}', 'ManageOutletController@remind');
            // Register Chart
            $api->get('/manage-outlet/register/chart', 'ManageOutletController@chartRegister');
            // Give Bonus Package
            $api->post('/manage-outlet/give-bonus-package/{outlet_id}', 'ManageOutletController@giveBonusPackage');
            // Set Interaction Status
            $api->post('/manage-outlet/set-interaction-status/{outlet_id}', 'ManageOutletController@setInteractionStatus');

            /**
             * Manage Company Referal History Route
             */

            // Index Page
            $api->get('/company-referal-histories', 'CompanyReferalHistoryController@index');
            // $api->get('/company-referal-history/{id}', 'CompanyReferalHistoryController@get');
            $api->post('/company-referal-history/claim-fee/{company_id}', 'CompanyReferalHistoryController@claimProfit');

            $api->get('/manage-company-referal', 'ManageCompanyReferalController@index');
            $api->get('/manage-company-referal/{id}', 'ManageCompanyReferalController@get');
            $api->post('/manage-company-referal/claim-fee/{company_id}', 'ManageCompanyReferalController@claimProfit');

            /**
             * Membership Route
             */
            $api->get('/memberships', 'MembershipController@index');
            $api->get('/membership/{id}', 'MembershipController@get');
            $api->post('/membership', 'MembershipController@store');
            $api->post('/membership/claim-point/{id}', 'MembershipController@claimPoint');
            $api->delete('/membership/{id}', 'MembershipController@delete');


            /**
             * Membership Type Route
             */
            $api->get('/membership-types/fetch', 'MembershipTypeController@fetch');


            /**
             * Menu Route
             */

            // Get Aside Menu
            $api->get('/menu-master/{id}', 'MenuController@get_master');
            // Get Sidebar Menu
            $api->get('/menu-burger/{roleId}/{outletId}', 'MenuController@getSidebar');
            $api->get('/new-menu-burger/{roleId}/{outletId}', 'MenuController@getSidebar');
            $api->get('/menu-burger-by-menu-group-id/{roleId}/{outletId}/{menuGroupId}', 'MenuController@getByMenuGroupId');
            // Get Sidebar Menu
            $api->get('/menu-android/{roleId}/{outletId}', 'MenuController@getSidebar');
            // Get sidebar laporan/report
            $api->get('/menu-report/{id}', 'MenuController@get_report');
            // Get Vendor Menu
            $api->get('/menu-vendor/{roleId}/{outletId}', 'MenuController@get_vendor');

            // get Vendor Setting aside
            $api->get('/menu-vendor-settings', 'MenuController@get_vendorSetting');
            $api->get('/menus/get-product-menu', 'MenuController@getProductMenu');
            $api->get('/menus/get-inventory-menu', 'MenuController@getInventoryMenu');
            $api->get('/menus/get-membership-menu', 'MenuController@getMembershipMenu');
            $api->get('/menus/get-split-printer-menu', 'MenuController@getSplitPrinterMenu');
            $api->get('/menus/get-finance-menu', 'MenuController@getFinanceMenu');
            $api->get('/menus/get-self-service-menu', 'MenuController@getSelfServiceMenu');
            $api->get('/menus/get-report-menu', 'MenuController@getReportMenu');
            $api->get('/menus/get-outlet-menu', 'MenuController@getOutletMenu');
            $api->get('/menus/get-setting-menu', 'MenuController@getSettingMenu');
            $api->get('/menus/get-business-menu', 'MenuController@getBusinessMenu');
            $api->get('/menus/get-sales-menu', 'MenuController@getSalesMenu');
            $api->get('/menus/get-hint/{id}', 'MenuController@getHint');

            // Navbar Menu
            $api->get('/navbar-menus/{roleId}/{outletId}', 'NavbarMenuController@fetch');

            // Check User Access
            // $api->get('/menu/check-user-access', 'MenuController@checkUserAccess');
            $api->get('/get-absence', 'AbsenceReportController@getPresence');

            /**
             * Access Right Route
             */
            // Access Right Index Page
            $api->get('/access-rights', 'AccessRightController@index');
            // Access Right Get Menu By Menu X Role
            $api->get('/access-right/get-access-by-outlet/{roleId}/{outletId}', 'AccessRightController@getAccessByOutletId');
            // Access Right Get Default Role Access
            $api->get('/access-right/get-default-role-access', 'AccessRightController@getDefaultRoleAccess');
            // Access Right Store
            $api->post('/access-right', 'AccessRightController@store');
            // Access Right Delete
            $api->delete('/access-right/{menu_id}/{role_id}/{outlet_id}', 'AccessRightController@delete');

            /**
             * Message Route
             */

            // Get sidebar message
            $api->get('/menu-message/{id}', 'MessageController@getUserVendor');
            //get Message
            $api->get('/message', 'MessageController@index');
            // get all outlet
            $api->get('/outlets', 'MessageController@getOutlet');
            // Insert message
            $api->post('/message-insert', 'MessageController@store');
            // get username
            $api->get('/menu-user/{id}', 'MessageController@getusername');
            // get username
            $api->get('/is-read/{id}', 'MessageController@getIsRead');
            // get notif specific
            $api->get('/notif', 'MessageController@notifUser');
            // upadet Message
            $api->put('/message', 'MessageController@update');


            // vendor
            // get user outlet
            // $api->get('/user-outlet/{id}', 'MessageController@getUserOutlet');
            // find user where outlet id
            $api->get('/user-outlet', 'MessageVendorController@findUser');
            // get Outlet
            $api->get('/get-outlet', 'MessageVendorController@getOutlet');
            //get Message
            $api->get('/message-vendor', 'MessageVendorController@index');
            // Insert message
            $api->post('/message-insert-vendor', 'MessageVendorController@store');
            // get username
            $api->get('/menu-user-vendor/{id}', 'MessageVendorController@getusername');
            // get username
            $api->get('/is-read-vendor/{id}', 'MessageVendorController@getIsRead');
            // get notif specific
            $api->get('/notif-vendor', 'MessageVendorController@notifUser');
            // upadet Message
            $api->put('/message-vendor', 'MessageVendorController@update');
            // get latest message
            $api->get('/message-latest', 'MessageVendorController@getLatestMessage');


            /**
             * Order Route
             */

            // for general device (Android)
            $api->get('/order/fetch-saved-orders', 'OrderController@fetchSavedOrder');
            $api->get('/order/fetch-service-order', 'OrderController@fetchServiceOrder');
            $api->get('/order/fetch-delivery-order', 'OrderController@fetchDeliveryOrder');
            $api->get('/order/get-saved-order-print-data/{id}', 'OrderController@getSavedOrderPrintData');
            // Get Previously Saved Orders
            $api->get('/order/get-saved-orders', 'OrderController@getSavedOrder');
            // Get Previously Saved Orders Details
            $api->get('/order/get-saved-order-details/{orderId}', 'OrderController@getSavedOrderDetail');
            $api->get('/order/get-qr-code/{orderId}', 'OrderController@getQrCode');
            // Get Order Table Data
            $api->get('/order/get-table-data/{id}', 'OrderController@getOrderTableData');
            // Get Delivery Order
            $api->get('/order/get-delivery-order', 'OrderController@getDeliveryOrder');
            // Get Delivery Order Detail
            $api->get('/order/delivery-order/{id}', 'OrderController@getDeliveryOrderDetail');
            $api->get('/order/mark-delivery-done/{id}', 'OrderController@markDeliveryDone');
            // Get Service Order
            $api->get('/order/get-service-order', 'OrderController@getServiceOrder');
            // Void Order
            $api->put('/order/void-order/{id}', 'OrderController@void');
            // Split Order
            $api->post('/order/split-order/{id}', 'OrderController@splitOrder');
            // Divide Order
            $api->post('/order/divide-order/{id}', 'OrderController@divideOrder');
            // update Order Service
            $api->put('/order/update-order-service/{id}', 'OrderController@updateOrderService');
            // Get Detail Order Service
            $api->get('/order/get-order-service-detail/{orderId}', 'OrderController@getOrderService');
            // Get Detail Order Delivery
            $api->get('/order/get-order-delivery-detail/{orderId}', 'OrderController@getOrderDelivery');
            // Get Detail Order Reservation
            $api->get('/order/get-order-reservation-detail/{orderId}', 'OrderController@getOrderReservation');
            // Check New Order
            $api->get('/order/check-new-order', 'OrderController@checkNewOrder');
            // Look Order For Delivery Order
            $api->get('/order/look-up/outlet/{outletId}', 'OrderController@lookUp');
            // Get Detail Order Delivery
            $api->get('/order/get-order-detail/{orderId}', 'OrderController@getOrderDetail');
            // Get Detail Order for purchase-order-material
            $api->get('/order/order-detail/{orderId}', 'OrderController@getDetailOrder');
            // get order detail by it self id
            $api->get('/order/order-detail/by-id/{id}', 'OrderController@getOrderDetailById');


            /**
             * Sales Order / Order Transaction Route
             */

            // index page
            $api->get('/order-transactions', 'OrderTransactionController@index');
            // generate number
            $api->get('/order-transaction/generate-number', 'OrderTransactionController@generateNumber');
            // get
            $api->get('/order-transaction/{id}', 'OrderTransactionController@get');
            // store
            $api->post('/order-transaction', 'OrderTransactionController@store');
            // update
            $api->put('/order-transaction/{id}', 'OrderTransactionController@update');
            // void
            $api->delete('/order-transaction/{id}', 'OrderTransactionController@void');


            /**
             * Order Type Route
             */

            // Order Type Delivery Validation
            $api->post('/order-type/delivery-validation', 'OrderTypeController@deliveryValidation');
            // Order Type Service Validation
            $api->post('/order-type/service-validation', 'OrderTypeController@serviceValidation');
            // Order Type Reservation Validation
            $api->post('/order-type/reservation-validation', 'OrderTypeController@reservationValidation');
            // Get Order Types for General POS APP
            $api->get('/order-types/fetch-general', 'OrderTypeController@fetchGeneral');
            // Get Order Types for Kasair APP
            $api->get('/order-types/fetch-kasair', 'OrderTypeController@fetchKasair');


            /**
             * Order Reservation Route
             */

            // Get All Data for DataTable
            $api->get('/order-reservations', 'OrderReservationController@index');
            $api->get('/order-reservations/fetch', 'OrderReservationController@fetch');
            // Store Reservation Data
            $api->post('/order-reservation', 'OrderReservationController@store');
            // Change Reservation Status
            $api->put('/order-reservation/change-status', 'OrderReservationController@changeStatus');

            /**
             * Online Reseller Route
             */
            // datatable
            $api->get('/online-resellers', 'OnlineResellerController@datatable');
            // fetch
            $api->get('/online-resellers/fetch', 'OnlineResellerController@fetch');
            $api->get('/online-resellers/fetch-by-product/{productId}', 'OnlineResellerController@fetchByProduct');


            /**
             * Outlet Route
             */

            // Outlet Info
            $api->get('/info-outlet', 'OutletController@index');
            // Outlet Qr Code
            $api->get('/outlet/get-qr-code/{id}', 'OutletController@getQrCode');
            $api->put('/outlet/set-qr-code/{id}', 'OutletController@setQrCode');
            // Get Outlet Website Image
            $api->get('/outlet/get-website-image/{id}', 'OutletController@getWebsiteImage');
            $api->put('/outlet/set-website-marque/{id}', 'OutletController@setWebsiteMarque');
            // Get Outlet
            $api->get('/outlet/{id}', 'OutletController@get');
            // Update Outlet
            $api->put('/outlet/{id}', 'OutletController@update');
            // Outlet Printer
            $api->put('/outlet/set-printer/{id}', 'OutletController@setPrinter');
            $api->put('/outlet/set-cashier-printer/{id}', 'OutletController@setCashierPrinter');
            $api->put('/outlet/set-first-printer/{id}', 'OutletController@setFirstPrinter');
            $api->put('/outlet/set-second-printer/{id}', 'OutletController@setSecondPrinter');
            $api->get('/outlet/get-printer-preference/{id}', 'OutletController@getPrinterPreference');
            // Delete outlet
            $api->delete('/outlet/{id}', 'OutletController@delete');
            // Change Outlet Status (Open / Close)
            $api->post('/outlet/change-status/{id}', 'OutletController@changeStatus');
            // get data closing outlet
            $api->get('/outlet/get-closing/{outletId}/{closingId}', 'OutletController@getClosing');
            // Change Outlet Pin
            $api->put('/outlet/change-pin/{id}', 'OutletController@changePin');
            // Validate Outlet Pin
            $api->post('/outlet/validate-pin/{id}', 'OutletController@validatePin');
            $api->put('/outlet/tax-and-discount-setting/{id}', 'OutletController@taxAndDiscountSetting');
            $api->put('/outlet/change-website-image/{id}', 'OutletController@changeWebsiteImage');
            $api->put('/outlet/set-feature/{id}', 'OutletController@setFeature');
            $api->put('/outlet/delete-website-image/{id}', 'OutletController@deleteWebsiteImage');
            // Set Latitude & longitude
            $api->put('/outlet/set-location/{id}', 'OutletController@setLocation');

            /**
             * Closing report
             */

            //  index
            $api->get('/closing-report', 'ClosingReportController@index');


            /**
             * Payment Method Route
             */

            // Index Page
            $api->get('/payment-methods', 'PaymentMethodController@index');
            // Detail Page
            $api->get('/payment-method/{id}', 'PaymentMethodController@get');
            // Create Page
            $api->post('/payment-method', 'PaymentMethodController@store');
            // Update Page
            $api->put('/payment-method/{id}', 'PaymentMethodController@update');
            // Delete Data
            $api->delete('/payment-method/{id}', 'PaymentMethodController@delete');
            // Other
            $api->get('/payment-methods/fetch', 'PaymentMethodController@fetch');
            $api->get('/payment-methods/invoice-fetch', 'PaymentMethodController@fetchInvoice');
            $api->get('/payment-methods/quotation-fetch', 'PaymentMethodController@quotationFetch');
            $api->get('/payment-methods/fetch-e-wallet', 'PaymentMethodController@fetchEWallet');
            $api->get('/payment-methods/fetch-other-payment-methods', 'PaymentMethodController@fetchOtherPaymentMethod');
            $api->get('/payment-method/outlet/{outletId}', 'PaymentMethodController@getByOutlet');
            $api->get('/payment-method/fetch-by-outlet/{outletId}', 'PaymentMethodController@fetchByOutlet');


            // Payment Route
            $api->get('/payments', 'PaymentController@index');
            $api->get('/payment/tables', 'PaymentController@indexTable');
            $api->get('/payment/{id}', 'PaymentController@get');
            $api->get('/payment/summary/{id}', 'PaymentController@summary');
            $api->get('/payment/history/{id}', 'PaymentController@getHistory');
            $api->post('/payment', 'PaymentController@store');
            $api->put('/payment/{id}', 'PaymentController@update');
            $api->delete('/payment/{id}', 'PaymentController@delete');


            // Payment Type Route
            $api->get('/selling-types', 'SellingTypeController@index');
            $api->get('/selling-types/fetch', 'SellingTypeController@fetch');
            $api->get('/selling-type/{id}', 'SellingTypeController@get');
            $api->post('/selling-type', 'SellingTypeController@store');
            $api->put('/selling-type/{id}', 'SellingTypeController@update');
            $api->delete('/selling-type/{id}', 'SellingTypeController@delete');


            /**
             * Payroll Route
             */

            // Index Page
            $api->get('/payrolls', 'PayrollController@index');
            // Detail Page
            $api->get('/payroll/{id}', 'PayrollController@get');
            // Create Page
            $api->post('/payroll', 'PayrollController@store');
            // Update Page
            $api->put('/payroll/{id}', 'PayrollController@update');
            // Delete Data
            $api->delete('/payroll/{id}', 'PayrollController@delete');
            // Get All Payroll Based On Outlet Id
            $api->get('/payrolls/fetch', 'PayrollController@fetch');
            // Get User Who is not Paid Yet This Month
            $api->get('/payroll/get-user-to-paid/{outlet_id}', 'PayrollController@getUserToPaid');


            /**
             * Product Category Route
             */

            // Index Page
            $api->get('/product-categories', 'ProductCategoryController@index');
            // Detail Page
            $api->get('/product-category/{id}', 'ProductCategoryController@get');
            // Create Page
            $api->post('/product-category', 'ProductCategoryController@store');
            // Update Page
            $api->put('/product-category/{id}', 'ProductCategoryController@update');
            // Delete Data
            $api->delete('/product-category/{id}', 'ProductCategoryController@delete');
            // Other
            $api->get('/product-categories/fetch', 'ProductCategoryController@fetch');



            /**
             * Product Route
             */

            // Index Page
            $api->get('/products', 'ProductController@index');
            // look up product for selling return
            $api->get('/products/selling-return', 'ProductController@indexSellingReturn');
            // index look up
            $api->get('/product-look-up', 'ProductController@indexLookUp');
            // Create Page
            $api->post('/product', 'ProductController@store');
            // Copy Page
            $api->post('/product/copy', 'ProductController@copy');
            // import from csv
            $api->post('/product/import', 'ProductController@import');
            // Update Page
            $api->put('/product/activate-recipe', 'ProductController@activateRecipe');
            $api->put('/product/non-activate-recipe/{id}', 'ProductController@nonActivateRecipe');
            $api->put('/product/{id}', 'ProductController@update');
            // Delete Data
            $api->delete('/product/{id}', 'ProductController@delete');
            $api->get('/products/get-no-promo/{promo_id}', 'ProductController@getNoPromo');
            // Other
            $api->get('/products/get-best-sell', 'ProductController@bestSell');
            $api->get('/products/get-product-has-product-material', 'ProductController@getProductHasProductMaterial');
            $api->get('/products/get-no-product-material', 'ProductController@getNoProductMaterial');
            $api->get('/products/get-unbundled', 'ProductController@getUnbundledDataTable');
            $api->get('/products/all', 'ProductController@all');

            // graphic
            $api->get('/products/general-graphic', 'ProductController@generalGraphic');
            // graphic per line
            $api->get('/products/graphic-per-line/outlet/{outletId}/product/{productId}/month', 'ProductController@lineGraphicMonth');
            $api->get('/products/graphic-per-line/outlet/{outletId}/product/{productId}/year', 'ProductController@lineGraphicYear');
            // graphic general product and category products
            $api->get('/products/general-graphic/year', 'ProductController@generalGraphicYear');
            $api->get('/products/general-graphic/month', 'ProductController@generalGraphicMonth');
            $api->get('/products/general-graphic/category', 'ProductController@generalGraphicCategory');
            $api->get('/products/general-graphic/category/month', 'ProductController@generalGraphicCategoryMonth');

            $api->get('/products/fetch', 'ProductController@fetch');
            $api->get('/products/fetch-other-products', 'ProductController@fetchOtherProduct');
            $api->get('/other-products', 'ProductController@otherProductDataTable');
            // Detail Page
            $api->get('/product/{id}', 'ProductController@get');
            $api->get('/product/get-for-master/{id}', 'ProductController@getForMaster');
            $api->get('/product/order-history/{id}', 'ProductController@orderHistory');
            $api->get('/product/graphic-history/{id}', 'ProductController@graphicHistory');
            // Sementara
            $api->get('/product-varian/get-product-varian/{product_id}', 'ProductController@getProductVarian');
            $api->get('/product/get-product-x-product-variance/{productId}', 'ProductController@getProductXProductVariance');
            $api->get('/select-product-varian', 'ProductController@selectProductVarian');
            $api->post('/store-product-varian-relation', 'ProductController@storeProductVarian');
            $api->put('/change-product-varian-additinal-price', 'ProductController@changeProductVarianAdditionalPrice');
            $api->delete('/delete-product-varian-relation', 'ProductController@deleteProductVarian');

            /**
             * Product Status
             */

            // Kitchen Page
            $api->get('/product-statuses', 'ProductStatusController@index');
            $api->get('/product-statuses-datas', 'ProductStatusController@datas');
            $api->get('/product-statuses/{id}', 'ProductStatusController@get');
            $api->put('/product-statuses/{id}', 'ProductStatusController@update');

            // Kitchen Page
            $api->get('/product-statuses-bar', 'ProductStatusBarController@index');
            $api->get('/product-statuses-datas-bar', 'ProductStatusBarController@datas');
            $api->get('/product-statuses-bar/{id}', 'ProductStatusBarController@get');
            $api->put('/product-statuses-bar/{id}', 'ProductStatusBarController@update');

            /**
             * Product Rooms
             */

            // Index Page
            $api->get('/product-rooms-kitchen', 'ProductRoomController@kitchen');
            $api->get('/product-rooms-bar', 'ProductRoomController@bar');
            $api->get('/product-rooms-data-kitchen', 'ProductRoomController@dataKitchen');
            $api->get('/product-rooms-data-bar', 'ProductRoomController@dataBar');
            $api->get('/product-rooms/{id}', 'ProductRoomController@get');
            // $api->put('/product-rooms/{id}', 'ProductRoomController@update');
            $api->post('/product-rooms-edit-kitchen', 'ProductRoomController@updateKitchen');
            $api->post('/product-rooms-edit-bar', 'ProductRoomController@updateBar');


            /**
             * Product Material Route
             */

            // Index Page
            $api->get('/product-materials/get-product-recipe', 'ProductMaterialController@getRecipeDataTable');
            $api->get('/product-materials/get-product-material', 'ProductMaterialController@getMaterialDataTable');
            $api->get('/product-materials/get-material', 'ProductMaterialController@getMaterial');
            $api->get('/product-materials/get-receipe', 'ProductMaterialController@getReceipe');
            $api->get('/product-materials/get-code', 'ProductMaterialController@getCode');
            // Create Page
            $api->post('/product-material', 'ProductMaterialController@store');
            // Update Page
            $api->put('/product-material/{id}', 'ProductMaterialController@update');
            // Detail Page
            $api->get('/product-material/{id}', 'ProductMaterialController@get');
            $api->get('/get-product-of-product-material-datatable/{id}', 'ProductMaterialController@getProductOfProductMaterialDataTable');
            // Delete Page
            $api->delete('/product-material/{id}', 'ProductMaterialController@delete');
            // Material To Select in Product Detail Page
            $api->get('/select-product-material', 'ProductMaterialController@selectProductMaterial');
            // Material To Display in Product Detail Page
            $api->get('/product-material/get-product-material/{id}', 'ProductMaterialController@getProductMaterial');
            // Sum Start Price Product
            $api->get('/get-product-start-price/{product_id}', 'ProductMaterialController@getProductStartPrice');
            // Save Product Material Relation
            $api->post('/store-product-material-relation', 'ProductMaterialController@storeProductMaterial');
            // Delete Product Material Relation
            $api->delete('/delete-product-material-relation', 'ProductMaterialController@deleteProductMaterial');
            // Change Product Material Quantity for Product
            $api->put('/change-product-material-quantity', 'ProductMaterialController@changeProductMaterialQuantity');
            // Other
            $api->get('/product-materials/fetch', 'ProductMaterialController@fetch');

            /**
             * Transfer Stock Route
             */
            $api->post('/transfer-stock', 'TransferStockController@store');

            /**
             * Product Variance
             */
            // get data table
            $api->get('/product-variances', 'ProductVarianceController@index');
            // fetch
            $api->get('/product-variances/fetch', 'ProductVarianceController@fetch');
            // fetch by product
            $api->get('/product-variances/fetch-by-product/{productId}', 'ProductVarianceController@fetchByProduct');
            // get
            $api->get('/product-variance/{id}', 'ProductVarianceController@get');
            // store
            $api->post('/product-variance', 'ProductVarianceController@store');
            // update
            $api->put('/product-variance/{id}', 'ProductVarianceController@update');
            // delete
            $api->delete('/product-variance/{id}', 'ProductVarianceController@delete');

            /**
             * Profile Route
             */

            // Update Profile
            $api->put('/profile/update/{id}', 'ProfileController@update');
            // Change Password
            $api->put('/profile/change-password/{id}', 'ProfileController@changePassword');


            /**
             * Promo Route
             */

            // Index Page
            $api->get('/promos', 'PromoController@datatable');
            // Create Page
            $api->post('/promo', 'PromoController@store');
            // Add Product
            $api->post('/promo/add-product/{id}', 'PromoController@addProduct');
            // Update Page
            $api->put('/promo/{id}', 'PromoController@update');
            $api->put('/promo/remove-product/{id}', 'PromoController@removeProduct');
            // Delete Data
            $api->delete('/promo/{id}', 'PromoController@delete');
            // Other
            $api->get('/promos/fetch', 'PromoController@fetch');
            // Detail Page
            $api->get('/promo/get-products/{id}', 'PromoController@detail');
            $api->get('/promo/{id}', 'PromoController@get');
            // chart
            $api->get('/promos/chart/{outletId}/total-order', 'PromoController@getChartOrder');
            $api->get('/promos/chart/{outletId}/total-price', 'PromoController@getChartPrice');


            /**
             * Promo Type Route
             */

            // Index Page
            $api->get('/promo-types', 'PromoTypeController@index');
            // Detail Page
            $api->get('/promo-type/{id}', 'PromoTypeController@get');
            // Create Page
            $api->post('/promo-type', 'PromoTypeController@store');
            // Update Page
            $api->put('/promo-type/{id}', 'PromoTypeController@update');
            // Delete Data
            $api->delete('/promo-type/{id}', 'PromoTypeController@delete');
            // Other
            $api->get('/promo-types/fetch', 'PromoTypeController@fetch');


            // Purchase Order Route
            $api->get('/purchase-order-recipe', 'PoController@getRecipeDataTable');
            $api->get('/sum-purchase-order-recipe', 'PoController@getSumRecipe');
            $api->get('/purchase-order-material', 'PoController@getMaterialDataTable');
            $api->get('/sum-purchase-order-material', 'PoController@getSumMaterial');
            $api->get('/po/{id}', 'PoController@get');
            $api->get('/po/products/all', 'PoController@fetchProduct');
            $api->get('/po/get-by-po-number/{poNumber}', 'PoController@getByPoNumber');
            $api->get('/po/get-po-detail/{referenceId}', 'PoController@getByReferenceId');
            $api->post('/po', 'PoController@store');
            $api->post('/po-multiple', 'PoController@storeMultiple');
            $api->put('/po/{id}', 'PoController@update');
            $api->delete('/po/{id}', 'PoController@delete');

            /**
             * Xendit Api
             */
            $api->post('/xendit/invoice/create', 'XenditController@createInvoice');


            /**
             * Report Route
             */

            // Summary route
            $api->get('/gross', 'ReportVarianceController@grossSales');
            // summary for commission report
            $api->get('/gross/commission', 'ReportVarianceController@grossSalesCommission');
            // Summary route profit
            $api->get('/profit', 'ReportController@profitSales');

            // Selling Report
            // get all selling data
            $api->get('/selling', 'ReportVarianceController@sellingIndex');
            // get selling report chart by product
            $api->get('/selling-chart', 'ReportVarianceController@orderChart');
            // get product report chart by product
            $api->get('/product-chart', 'ReportController@productChart');
            // get all selling data by order
            $api->get('/selling-order', 'ReportController@sellingOrder');
            // Get Aggregates Value From Selling Category
            $api->get('/report/selling-get-aggregate-value', 'ReportController@getAggregateValue');
            // Get Aggregates Value From Selling Category for selling report
            $api->get('/report/selling-get-aggregate-value/commission', 'ReportController@getAggregateValueCommission');
            // selling by category
            $api->get('/selling-category', 'ReportController@sellingCategory');
            // selling by payment method
            $api->get('/selling-payment', 'ReportController@sellingPayment');
            // selling by product detail
            $api->get('/selling-product-detail', 'ReportController@sellingProductDetail');
            // selling pop up detail order
            $api->get('/selling-order-detail', 'ReportController@detailOrder');
            // selling pop up detail orderType
            $api->get('/selling-orderType-detail', 'ReportController@detailOrderType');
            // selling pop up detail Category
            $api->get('/selling-category-detail', 'ReportController@detailCategory');
            // selling pop up detail Payment
            $api->get('/selling-payment-detail', 'ReportController@detailPayment');
            // selling COGS report
            $api->get('/selling-cogs', 'ReportController@sellingCogs');
            // selling by category chart
            $api->get('/selling-category-chart', 'ReportController@CategoryChart');
            // selling by order_type
            $api->get('/selling-order-type', 'ReportController@sellingOrderType');
            // selling by order_type chart
            $api->get('/selling-order-type-chart', 'ReportController@OrderTypeChart');
            // selling payment chart
            $api->get('/selling-payment-chart', 'ReportController@paymentChart');

            // Selling Report variance

            // get all selling data
            $api->get('/selling-variance', 'ReportVarianceController@sellingIndex');

            // get all selling data for online resealer commision
            $api->get('/selling-variance/online-commision', 'ReportVarianceController@sellingIndexCommission');

            // get product report chart by product
            $api->get('/product-chart-variance', 'ReportVarianceController@productChart');
            $api->get('/product-chart-variance-today', 'ReportVarianceController@productChartToday');

            // // get all selling data by order
            // $api->get('/selling-order', 'ReportVarianceController@sellingOrder');

            // // Get Aggregates Value From Selling Category
            // $api->get('/report/selling-get-aggregate-value', 'ReportVarianceController@getAggregateValue');

            // // selling by category
            // $api->get('/selling-category', 'ReportVarianceController@sellingCategory');

            // // selling by payment method
            // $api->get('/selling-payment', 'ReportVarianceController@sellingPayment');

            // selling by product detail
            $api->get('/selling-product-detail-variance', 'ReportVarianceController@sellingProductDetail');

            // // selling pop up detail order
            // $api->get('/selling-order-detail', 'ReportVarianceController@detailOrder');

            // // selling pop up detail orderType
            // $api->get('/selling-orderType-detail', 'ReportVarianceController@detailOrderType');

            // // selling pop up detail Category
            // $api->get('/selling-category-detail', 'ReportVarianceController@detailCategory');

            // // selling pop up detail Payment
            // $api->get('/selling-payment-detail', 'ReportVarianceController@detailPayment');

            // // selling COGS report
            // $api->get('/selling-cogs', 'ReportVarianceController@sellingCogs');

            // // selling by category chart
            // $api->get('/selling-category-chart', 'ReportVarianceController@CategoryChart');

            // // selling by order_type
            // $api->get('/selling-order-type', 'ReportVarianceController@sellingOrderType');

            // // selling by order_type chart
            // $api->get('/selling-order-type-chart', 'ReportVarianceController@OrderTypeChart');

            // // selling payment chart
            // $api->get('/selling-payment-chart', 'ReportVarianceController@paymentChart');

            // Expense Report
            // get all expense data
            $api->get('/expense', 'ExpenseReportController@expenseIndex');
            // get expense category
            $api->get('/category', 'ExpenseReportController@category');
            // Get Expense Report Summary
            $api->get('/report/expense-get-summary', 'ExpenseReportController@getSummary');
            // Get Aggregates Value From Expense Category
            $api->get('/report/expense-get-aggregate-value', 'ExpenseReportController@getAggregateValue');
            // get expense Chart data
            $api->get('/expense-chart', 'ExpenseReportController@expenseChart');
            // get summary all category
            $api->get('/report/all-category-summary', 'ExpenseReportController@summaryAll');


            // productMaterial report
            $api->get('/product-material-report', 'ProductMaterialReportController@index');

            $api->get('/product-report', 'ProductMaterialReportController@product');

            // Profit and Defisit report
            $api->get('/profit-defisit-report', 'ProfitDefisitReportController@index');
            $api->get('/commision-summary', 'ProfitDefisitReportController@commision');

            // absence Report
            // get data absence by presence
            $api->get('/presence-absence-report', 'AbsenceReportController@index');
            // get detail absence report by user
            $api->get('/detail-absence-report', 'AbsenceReportController@get');
            // get attribute user for detail absence
            $api->get('/detail-attribute-user', 'AbsenceReportController@getAttributUser');

            // short selling data by product
            $api->get('/selling-product/{id}', 'ReportController@sellingByProduct');
            // short selling data by period date
            $api->get('/selling-period', 'ReportController@sellingByDate');
            // product selling dropdown
            $api->get('/product-get', 'ReportController@product');
            $api->get('/product-category-get/{id}', 'ReportController@productType');

            /**
             * Quotation
             */
            // all
            $api->get('/quotations', 'QuotationController@index');
            // quotation so
            $api->get('/quotation-so', 'QuotationController@indexSo');
            // get by id
            $api->get('/quotations/{id}', 'QuotationController@get');
            $api->get('/quotation/{id}', 'QuotationController@getDetailedQuotation');
            // store
            $api->post('/quotations', 'QuotationController@store');
            // new quotation store
            $api->post('/quotation', 'QuotationController@store');
            // update
            $api->put('/quotations/{id}', 'QuotationController@update');
            $api->put('/quotation/{id}', 'QuotationController@update');
            // Delete
            $api->delete('/quotations/{id}', 'QuotationController@delete');
            // generate code
            $api->get('/quotation-code', 'QuotationController@generateSaleOrderCode');


            /**
             * Quotaation Detail
             */
            // get by quotation id (datatable)
            $api->get('/quotation-details/{id}', 'QuotationDetailController@indexDetail');
            // get by quotation id
            $api->get('/quotation-details/by-id/{id}', 'QuotationDetailController@byQuotationId');
            // get by quotation id (not Datatable)
            $api->get('/quotation-detail/get-by-quotation-id/{quotationId}', 'QuotationDetailController@getByQuotationId');

            /**
             * Role Route
             */

            // Role Index Page
            $api->get('/roles', 'RoleController@index');
            // Get All Role Data
            $api->get('/roles/fetch', 'RoleController@fetch');


            /**
             * Sale Order Route
             */

            $api->get('/sale-orders', 'SaleOrderController@getRecipeDataTable');
            $api->get('/sum-sale-orders', 'SaleOrderController@getSumRecipe');
            $api->get('/sale-orders/get-material-datatable', 'SaleOrderController@getMaterialDataTable');
            $api->get('/sum-sale-orders/get-material-datatable', 'SaleOrderController@getSumMaterial');
            $api->get('/sale-order/{id}', 'SaleOrderController@get');
            $api->post('/sale-order', 'SaleOrderController@store');
            $api->put('/sale-order/{id}', 'SaleOrderController@update');
            $api->delete('/sale-order/{id}', 'SaleOrderController@delete');


            /**
             * SplashScreen Route
             */

            // Get All Data
            $api->get('/splash-screens', 'LoginSplashScreenController@fetch');
            // Store Data
            $api->post('/splash-screen', 'LoginSplashScreenController@store');
            // Delete Data
            $api->delete('/splash-screen/{id}', 'LoginSplashScreenController@delete');
            // Get Selected Image to Display
            $api->get('/splash-screen/set-selected-image/{id}', 'LoginSplashScreenController@setSelectedImage');


            /**
             * Struct Route
             */

            // Print Struct
            $api->post('/print-struct', 'StructController@printStruct');
            $api->get('/get-struct', 'StructController@oldGetStruct');
            $api->get('/struct/get-struct', 'StructController@getStruct');
            $api->put('/struct/set-logo/{outlet_id}', 'StructController@setLogo');
            $api->post('/change-struct', 'StructController@changeStruct');
            $api->post('/print-draft-struct', 'StructController@printDraftStruct');
            $api->post('/print-draft-product-bar', 'StructController@printDraftProductBar');
            $api->post('/print-draft-product-kitchen', 'StructController@printDraftProductKitchen');
            $api->post('/print-draft-product-status', 'StructController@printDraftProductStatus');


            /**
             * SubscriptionPackage Route
             */

            // Index Page
            $api->get('/subscription-packages', 'SubscriptionPackageController@index');
            // Fetch Data
            $api->get('/subscription-packages/fetch', 'SubscriptionPackageController@fetch');
            $api->get('/subscription-packages/fetch-free', 'SubscriptionPackageController@fetchFree');
            // Fetch Hardware
            $api->get('/subscription-packages/fetch-hardware', 'SubscriptionPackageController@fetchHardware');
            $api->get('/subscription-packages/fetch-hardware-free', 'SubscriptionPackageController@fetchHardwareFree');
            // Fetch More Option
            $api->get('/subscription-packages/fetch-more-option', 'SubscriptionPackageController@fetchMoreOption');
            // Store Data
            $api->post('/subscription-package', 'SubscriptionPackageController@store');
            // Update Data
            $api->put('/subscription-package/{id}', 'SubscriptionPackageController@update');
            // Get One Row Data
            $api->get('/subscription-package/{id}', 'SubscriptionPackageController@get');
            // Delete Data
            $api->delete('/subscription-package/{id}', 'SubscriptionPackageController@delete');


            /**
             * Supplier Route
             */
            $api->group(['prefix' => 'suppliers'], function () use ($api) {
                $api->get('datatable', 'SupplierController@dataTable');
                $api->get('get/{id}', 'SupplierController@get');
                $api->get('fetch', 'SupplierController@fetch');
                $api->post('store', 'SupplierController@store');
                $api->put('update/{id}', 'SupplierController@update');
            });
            $api->delete('/supplier/{id}', 'SupplierController@delete');


            /**
             * Table Route
             */

            // index-table
            $api->get('/table-data', 'TablesController@list');
            // index all data
            $api->get('/table', 'TablesController@index');
            $api->get('/table/get-card-mode', 'TablesController@getCardMode');
            $api->get('/table/download-qr-code/{id}', 'TablesController@downloadQrCode');
            // get
            $api->get('/table/{id}', 'TablesController@get');
            //store
            $api->post('/table', 'TablesController@store');
            // update
            $api->put('/table/{id}', 'TablesController@update');
            //delete
            $api->delete('/table/{id}', 'TablesController@delete');


            /**
             * Table-list
             */

            // index all data
            $api->get('/table-list', 'TableListController@index');
            // get
            $api->get('/table-list/{id}', 'TableListController@get');
            //store
            $api->post('/table-list', 'TableListController@store');
            // update
            $api->put('/table-list/{id}', 'TableListController@update');
            //delete
            $api->delete('/table-list/{id}', 'TableListController@delete');


            /**
             * Unit of Measurement Route
             */

            // Index Page
            $api->get('/uoms', 'UomController@index');
            // Get All Uom Data
            $api->get('/uoms/fetch/{outletId}', 'UomController@fetch');
            // Get One Row Data
            $api->get('/uom/{id}', 'UomController@get');
            // Store Data
            $api->post('/uom', 'UomController@store');
            // Update Data
            $api->put('/uom/{id}', 'UomController@update');
            // Delete Data
            $api->delete('/uom/{id}', 'UomController@delete');

            /**
             * Outlet X Uom Route
             */
            $api->get('/uoms/get-by-outlet-x-uom', 'UomController@getByOutletXUom');
            $api->get('/uoms/outlet-x-uom', 'UomController@fetchOutletXUom');
            $api->post('/uom/outlet-x-uom', 'UomController@storeOutletXUom');
            $api->delete('/uom/outlet-x-uom/{uom_id}/{outlet_id}', 'UomController@deleteOutletXUom');


            /**
             * User Route
             */

            // Index Page
            $api->get('/users', 'UserController@index');
            // Create Page
            $api->post('/user', 'UserController@store');
            // Update Page
            $api->put('/user/{id}', 'UserController@update');
            // Delete Page
            $api->delete('/user/{id}', 'UserController@delete');
            // Get User By Outlet ID
            $api->get('/users/fetch', 'UserController@fetch');
            // Get User By ID
            $api->get('/user-data/{id}', 'UserController@get');
            // get user employee datatable
            $api->get('/user/get-employee-datatable', 'UserController@getEmployeeDataTable');
            // get user employee for product commission
            $api->get('/user/get-commission-by-product/{productId}', 'UserController@getCommissionByProduct');
            $api->get('/user/fetch-commission-by-product/{productId}', 'UserController@fetchCommissionByProduct');
            // get user employee
            $api->get('/user/fetch-employee', 'UserController@fetchEmployee');
            // Get User With `Pengantar` Role
            $api->get('/user/get-delivery-agent', 'UserController@getDeliveryAgentDataTable');
            $api->get('/user/fetch-delivery-agent', 'UserController@fetchDeliveryAgent');
            // Get User Who is not Paid Yet This Month
            $api->get('/user/get-user-to-paid', 'UserController@getUserToPaid');
            // get user by employee id
            $api->get('/user/get-by-employee', 'UserController@getByEmployee');

            /**
             * Employee Commission
             */
            $api->get('/employee-commissions', 'EmployeeCommissionController@index');
            $api->get('/employee-commissions/show', 'EmployeeCommissionController@show');
            $api->get('/employee-commissions/users/{userId}', 'EmployeeCommissionController@getByEmployee');
            $api->get('/employee-commissions/users/{userId}/last-commission', 'EmployeeCommissionController@getLastCommission');
            $api->post('/employee-commissions/users/{userId}/claim-commission', 'EmployeeCommissionController@claimCommission');


            /**
             * Vehicle Type Route
             */

            // Index Page
            $api->get('/vehicle-types', 'VehicleTypeController@index');
            // Detail Page
            $api->get('/vehicle-type/{id}', 'VehicleTypeController@get');
            // Create Page
            $api->post('/vehicle-type', 'VehicleTypeController@store');
            // Update Page
            $api->put('/vehicle-type/{id}', 'VehicleTypeController@update');
            // Delete Data
            $api->delete('/vehicle-type/{id}', 'VehicleTypeController@delete');
            // Other
            $api->get('/vehicle-types/fetch', 'VehicleTypeController@fetch');


            /**
             * Vehicle Route
             */

            // Index Page
            $api->get('/vehicles', 'VehicleController@index');
            // Detail Page
            $api->get('/vehicle/{id}', 'VehicleController@get');
            // Get All Vehicle
            $api->get('/vehicles/fetch', 'VehicleController@fetch');
            // Create Page
            $api->post('/vehicle', 'VehicleController@store');
            // Update Page
            $api->put('/vehicle/{id}', 'VehicleController@update');
            // Delete Data
            $api->delete('/vehicle/{id}', 'VehicleController@delete');


            /**
             * Workstate Route
             */

            // Get Service Workstate Data
            $api->get('/workstates/fetch-service-workstate', 'WorkstateController@fetchServiceWorkstate');
            // Get Order Workstate Data
            $api->get('/workstates/fetch-order-workstate', 'WorkstateController@fetchOrderWorkstate');
            // Get Delivery Workstate Data`
            $api->get('/workstates/fetch-delivery-workstate', 'WorkstateController@fetchDeliveryWorkstate');
            // Get Reservation Workstate Data
            $api->get('/workstates/fetch-reservation-workstate', 'WorkstateController@fetchReservationWorkstate');

            /**
             * Interaction Route
             */

            // Index Page
            $api->get('/interactions', 'InteractionController@index');
            // Detail Page
            $api->get('/interaction/{id}', 'InteractionController@get');
            $api->get('/interactions/outlet/{outletId}', 'InteractionController@getByOutlet');
            // Create Page
            $api->post('/interaction', 'InteractionController@store');
            // Update Page
            $api->put('/interaction/{id}', 'InteractionController@update');
            // Delete Data
            $api->delete('/interaction/{id}', 'InteractionController@delete');
            // Other
            $api->get('/interactions/fetch', 'InteractionController@fetch');

            /**
             * Announcement Route
             */

            // Index Page
            $api->get('/announcements', 'AnnouncementController@index');
            // Detail Page
            $api->get('/announcement/{id}', 'AnnouncementController@get');
            // Create Page
            $api->post('/announcement', 'AnnouncementController@store');
            // Update Page
            $api->put('/announcement/{id}', 'AnnouncementController@update');
            // Delete Data
            $api->delete('/announcement/{id}', 'AnnouncementController@delete');
            // Other
            $api->get('/announcements/fetch', 'AnnouncementController@fetch');
            // Send Notification
            $api->post('/announcement/send-notification/{id}', 'AnnouncementController@sendNotification');

            /**
             * Stock Opname Route
             */

            // Index Page
            $api->get('/stock-opnames', 'StockOpnameController@index');
            // get summary
            $api->get('/stock-opname/summary', 'StockOpnameController@getSummary');
            // Detail Page
            $api->get('/stock-opname/{id}', 'StockOpnameController@get');
            // Create Page
            $api->post('/stock-opname', 'StockOpnameController@store');
            // Update Page
            $api->put('/stock-opname/{id}', 'StockOpnameController@update');
            // Delete Data
            $api->delete('/stock-opname/{id}', 'StockOpnameController@delete');
            // Other
            $api->get('/stock-opnames/fetch', 'StockOpnameController@fetch');
            
            /**
             * Stock Opname Route
             */

            // Index Page
            // $api->get('/stock-opname/products', 'StockOpnameController@indexProduct');
            // // get summary
            // $api->get('/stock-opname/summary', 'StockOpnameController@getSummary');
            // // Detail Page
            // $api->get('/stock-opname/{id}', 'StockOpnameController@get');
            // // Create Page
            // $api->post('/stock-opname', 'StockOpnameController@store');
            // // Update Page
            // $api->put('/stock-opname/{id}', 'StockOpnameController@update');
            // // Delete Data
            // $api->delete('/stock-opname/{id}', 'StockOpnameController@delete');
            // // Other
            // $api->get('/stock-opnames/fetch', 'StockOpnameController@fetch');

            /**
             * Detail Stock Opname Route
             */

            // Index Page
            $api->get('/detail-stock-opnames', 'DetailStockOpnameController@index');
            // Detail Page
            $api->get('/detail-stock-opname/{id}', 'DetailStockOpnameController@get');
            // get summary
            $api->get('/detail-stock-opname/summary/{id}', 'DetailStockOpnameController@getSummary');
            // Detail By Id
            $api->get('/detail-stock-opname/by-id/{id}', 'DetailStockOpnameController@getById');
            // get by stock opname id
            $api->get('/detail-stock-opname/by-stock-id/{id}', 'DetailStockOpnameController@getByStockId');
            // datatable
            $api->get('/detail-stock-opname/datatable/{id}', 'DetailStockOpnameController@getByIdDataTable');
            // Create Page
            $api->post('/detail-stock-opname', 'DetailStockOpnameController@store');
            // Update Page
            $api->put('/detail-stock-opname/{id}', 'DetailStockOpnameController@update');
            // Delete Data
            $api->delete('/detail-stock-opname/{id}', 'DetailStockOpnameController@delete');
            // Other
            $api->get('/detail-stock-opnames/fetch', 'DetailStockOpnameController@fetch');

            /**
             * Interaction Category Route
             */

            // Index Page
            // $api->get('/interactions', 'InteractionController@index');
            // Detail Page
            // $api->get('/interaction/{id}', 'InteractionController@get');
            // Create Page
            // $api->post('/interaction', 'InteractionController@store');
            // Update Page
            // $api->put('/interaction/{id}', 'InteractionController@update');
            // Delete Data
            // $api->delete('/interaction/{id}', 'InteractionController@delete');
            // Other
            $api->get('/interaction-category/fetch', 'InteractionCategoryController@fetch');

            /**
             * Delivery Order Route
             */

            // Index Page
            $api->get('/delivery-orders', 'DeliveryOrderController@index');
            // Detail Page
            $api->get('/delivery-order/{id}', 'DeliveryOrderController@get');
            $api->get('/delivery-orders/outlet/{outletId}', 'DeliveryOrderController@getByOutlet');
            // Create Page
            $api->post('/delivery-order', 'DeliveryOrderController@store');
            // Update Page
            $api->put('/delivery-order/{id}', 'DeliveryOrderController@update');
            // Delete Data
            $api->delete('/delivery-order/{id}', 'DeliveryOrderController@delete');
            // print counter
            $api->post('/delivery-orders/print/counter/{id}', 'DeliveryOrderController@printCounter');
            // generat DO number
            $api->get('/delivery-orders/generateDoNumber/{outletId}', 'DeliveryOrderController@generateDoNumber');
            // Other
            $api->get('/delivery-orders/fetch', 'DeliveryOrderController@fetch');
            $api->get('/delivery-orders/get-invoice/order/{orderId}', 'DeliveryOrderController@getInvoiceByOrder');


            /**
             * Selling Return
             */

            //  index
            $api->get('/selling-returns', 'SellingReturnController@index');
            // detail
            $api->get('/selling-return/{id}', 'SellingReturnController@get');
            // fetch
            $api->get('/selling-return', 'SellingReturnController@fetch');
            // insert
            $api->post('/selling-returns', 'SellingReturnController@store');
            // update stock
            $api->put('/selling-return/update-stock/{id}', 'SellingReturnController@turnBackStock');
            // update
            $api->put('/selling-return/{id}', 'SellingReturnController@update');
            // delete
            $api->delete('/selling-returns/{id}', 'SellingReturnController@delete');


            /**
             * Usage Route
             */

            // Index Page
            $api->get('/usages', 'UsageController@index');
            $api->post('/usage', 'UsageController@store');

            // feature preset
            $api->get('/feature-presets', 'FeaturePresetController@fetch');
            $api->get('/feature-preset/{id}', 'FeaturePresetController@getById');
        });

        /**
         * Xendit Api
         * matter not inside authorized endpoint
         */

        // plan A
        $api->post('/xendit/confirm-payment', 'XenditController@paymentConfirm');
        // plan B
        $api->post('/xendit/confirm-response', 'XenditController@paymentConfirmFromXendit');
        // get Invoice
        $api->get('/xendit/get/{id}', 'XenditController@getInvoice');
        // get Data billing from xendit
        $api->get('/billing/xendit/{xendit_id}', 'BillingController@getDataBilling');
        // get data billing on our server
        $api->get('/billing/xendit/by-id/{id}', 'BillingController@getDataBillingById');

        // API test route
        $api->get('/', 'Controller@welcome');
        $api->get('/test', 'TestController@index');
        $api->get('/seed-expense', 'TestController@seedExpenseCategory');
        $api->get('/seed-uom', 'TestController@seedOutletXUom');
        $api->get('/try', 'trysort@index');

        // get server time
        $api->get('/server-time', function () {
            return response()->json([
                "server_time" => date('Y-m-d H:i:s')
            ]);
        });

    });

});
