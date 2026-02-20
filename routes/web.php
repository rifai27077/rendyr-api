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

use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

$router->get('/', function () {
    return 'Kasair API';
});

Route::get('/captcha', function () {
    return view('captcha.captcha');
});

// Route::get('/phpinfo', function () {
//     phpinfo();
// });


$api = app('Dingo\Api\Routing\Router');

$api->version('v1', function ($api) {

    $api->group(['namespace' => 'App\Http\Controllers'], function () use ($api) {

        $api->group(['middleware' => ['cors']], function () use ($api) {

            // authcontroller
            $api->post('/auth/register', 'AuthController@register');
            $api->post('/auth/new-register', 'AuthController@newRegister');
            $api->post('/auth/register-captcha', 'AuthController@registerCaptcha');
            $api->post('/auth/sign-in', 'AuthController@signIn');
            // $api->post('/logout/{user_id}', 'AuthController@signOut')->middleware('auth:api');

            // resetpasswordcontroller
            $api->post('/reset-password/send-reset-password-email', 'ResetPasswordController@sendResetPasswordEmail');
            $api->post('/reset-password', 'ResetPasswordController@resetPassword');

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
            $api->get('/no-auth/fetch-favourite-products', 'SelfServiceController@fetchFavouriteProduct');
            $api->get('/no-auth/fetch-categories-with-products', 'SelfServiceController@fetchCategoryWithProduct');
            $api->get('/no-auth/fetch-products', 'SelfServiceController@fetchProduct');
            $api->get('/no-auth/fetch-product-categories', 'SelfServiceController@fetchProductCategory');
            $api->get('/no-auth/get-outlet/{id}', 'OutletController@getDetailedData');
            $api->post('/no-auth/make-order', 'SelfServiceController@makeOrder');
            $api->get('/no-auth/get-product-variant/{product_id}', 'SelfServiceController@getProductVarian');
        });

        $api->group(['middleware' => ['auth', 'cors']], function () use ($api) {

            $api->post('/logout/{user_id}', 'AuthController@signOut');

            // absencecontroller - TODO
            $api->get('/user-absence/{id}', 'AbsenceController@users');
            $api->get('/absence/get-today-summary/{userId}', 'AbsenceController@getTodaySummary');
            $api->get('/absence/{id}', 'OutletController@index');
            $api->get('/get-staff/{id}', 'AbsenceController@get_absence');
            $api->post('/absence/presence/{userId}', 'AbsenceController@presence');
            $api->put('/absence/leave/{userId}', 'AbsenceController@leave');
            $api->post('/absence/{userId}', 'AbsenceController@store');
            $api->post('/absence-mobile/{id}', 'AbsenceController@storeMobile');
            $api->put('/absence-mobile/{id}', 'AbsenceController@updateMobile');

            // resetoutletpincontroller
            $api->post('/reset-outlet-pin/verification-code', 'ResetOutletPinController@sendResetOutletPinEmail');
            // $api->post('/reset-outlet-pin', 'ResetOutletPinController@resetOutletPin');

            // bankcontroller
            $api->get('/banks', 'BankController@index');
            $api->get('/banks/fetch', 'BankController@fetch');
            $api->get('/bank/{id}', 'BankController@get');
            $api->post('/bank', 'BankController@store');
            $api->put('/bank/{id}', 'BankController@update');
            $api->delete('/bank/{id}', 'BankController@delete');

            // xenditpaymentmethodcontroller - TODO
            $api->get('/xendit-payment-methods', 'XenditPaymentMethodController@index');
            $api->get('/xendit-payment-methods/fetch', 'XenditPaymentMethodController@fetch');
            $api->get('/xendit-payment-method/{id}', 'XenditPaymentMethodController@get');
            $api->post('/xendit-payment-method', 'XenditPaymentMethodController@store');
            $api->put('/xendit-payment-method/{id}', 'XenditPaymentMethodController@update');
            $api->delete('/xendit-payment-method/{id}', 'XenditPaymentMethodController@delete');

            // billingcontroller - TODO
            // $api->get('/billing/xendit/{xendit_id}', 'BillingController@getDetailBilling');
            // Get Unconfirmed Billing For vendor            
            $api->get('/billing/get-recent-bill', 'BillingController@getRecentBill');
            $api->get('/billing/count-pending-billing', 'BillingController@getPendingBillingCountByOutletId');
            $api->get('/billing/fetch', 'BillingController@fetch');
            $api->get('/billing/get-by-id/{id}', 'BillingController@getById');
            $api->get('/billing/get-vendor-billing/', 'BillingController@getVendorBilling');
            $api->get('/billing/get-vendor-billing-count/', 'BillingController@getVendorBillingCount');
            $api->post('/billing/vendor-send-message/{outlet_id}', 'BillingController@vendorSendMessage');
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
            // send wa invoice
            $api->get('/billing/send-wa-after-invoice-paid/{outlet_id}/{subscription_package_id}/{billing_id}', 'BillingController@sendWaAfterInvoicePaid');

            // cashflowcontroller
            $api->get('/cashflows', 'CashFlowController@index');
            $api->get('/cashflows/summary', 'CashFlowController@summary');
            $api->get('/cashflow/{id}', 'CashFlowController@get');
            $api->get('/cashflows/chart/categories/{outletId}', 'CashFlowController@getChartCategories');
            $api->get('/cashflows/chart/time-series/{outletId}', 'CashFlowController@getChartTimeSeries');
            $api->post('/cashflow', 'CashFlowController@store');
            $api->put('/cashflow/{id}', 'CashFlowController@update');
            $api->delete('/cashflow/{id}', 'CashFlowController@delete');

            // cashiercontroller - TODO
            $api->post('/cashier/use-coupon', 'CashierController@useCoupon');
            $api->post('/cashier/use-referal-code', 'CashierController@useReferalCode');
            $api->post('/cashier', 'CashierController@store');
            $api->put('/cashier/{orderId}', 'CashierController@update');
            $api->post('/cashier/checkout', 'CashierController@checkout');
            $api->put('/cashier/checkout/{orderId}', 'CashierController@checkoutSavedOrder');

            // couponcontroller
            $api->get('/coupons', 'CouponController@datatable');
            $api->post('/coupon', 'CouponController@store');
            $api->put('/coupon/{id}', 'CouponController@update');
            $api->get('/coupons/fetch', 'CouponController@fetch');
            $api->delete('/coupon/{id}', 'CouponController@delete');
            $api->get('/coupon/{id}', 'CouponController@get');
            $api->get('/coupons/chart/{outletId}/total-order', 'CouponController@getChartCount');
            $api->get('/coupons/chart/{outletId}/total-price', 'CouponController@getChartPrice');

            // commissioncontroller
            $api->get('/commissions/datatable', 'CommissionController@datatable');
            $api->get('/commissions/fetch', 'CommissionController@fetch');
            $api->get('/commission/{id}', 'CommissionController@getComplete');
            $api->post('/commission', 'CommissionController@store');
            $api->put('/commission/{id}', 'CommissionController@update');
            $api->delete('/commission/{id}', 'CommissionController@delete');

            // companycontroller
            $api->get('/company/get-outlet-list/{id}', 'CompanyController@getOutletList');
            $api->post('/company/validate-referal-code', 'CompanyController@validateReferalCode');
            $api->get('/company/get-referal-code/{id}', 'CompanyController@getReferalCode');
            $api->get('/company/get-referal-fee-history/{id}', 'CompanyController@getReferalFeeHistory');
            $api->get('/company/get-has-referal-discount/{id}/{outletId}', 'CompanyController@getHasReferalDiscount');
            $api->post('/company/complete-register', 'CompanyController@completeRegister');
            $api->post('/company/store-outlet/', 'CompanyController@storeOutlet');
            $api->put('/company/update-outlet/{outlet_id}', 'CompanyController@updateOutlet');

            // customertypecontroller
            $api->get('/customer-types', 'CustomerTypeController@index');
            $api->get('/customer-type/{id}', 'CustomerTypeController@get');
            $api->post('/customer-type', 'CustomerTypeController@store');
            $api->put('/customer-type/{id}', 'CustomerTypeController@update');
            $api->delete('/customer-type/{id}', 'CustomerTypeController@delete');
            $api->get('/customer-types/fetch', 'CustomerTypeController@fetch');

            // customercontroller - TODO
            $api->get('/customers', 'CustomerController@index');
            $api->get('/customers-testing', 'CustomerController@testing');
            $api->post('/customer', 'CustomerController@store');
            $api->put('/customer/{id}', 'CustomerController@update');
            $api->delete('/customer/{id}', 'CustomerController@delete');
            $api->get('/customers/fetch', 'CustomerController@fetch');
            $api->get('/customer/{id}', 'CustomerController@get');
            $api->get('/customer/order-history/{customer_id}', 'CustomerController@orderHistory');
            $api->get('/customer/order-detail-history/{order_id}', 'CustomerController@orderDetailHistory');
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

            // expensecontroller
            $api->get('/expenses', 'ExpenseController@index');
            $api->get('/expenses/history/{id}', 'ExpenseController@history');
            $api->get('/expense/summary/{id}', 'ExpenseController@summary');
            $api->post('/expense', 'ExpenseController@store');
            $api->put('/expense/{id}', 'ExpenseController@update');
            $api->delete('/expense/{id}', 'ExpenseController@delete');
            $api->get('/expenses/fetch', 'ExpenseController@fetch');
            $api->get('/expense/{id}', 'ExpenseController@get');
            $api->get('/expenses/chart/categories/{outletId}', 'ExpenseController@getChartCategories');
            $api->get('/expenses/chart/time-series/{outletId}', 'ExpenseController@getChartTimeSeries');

            // expensecategorycontroller
            $api->get('/expense-categories', 'ExpenseCategoryController@index');
            $api->get('/expense-categories/fetch', 'ExpenseCategoryController@fetch');
            $api->get('/expense-categories/fetch-by-outlet/{outletId}', 'ExpenseCategoryController@fetchByOutletId');
            $api->get('/expense-category/{id}', 'ExpenseCategoryController@getById');
            $api->get('/expense-categories/fetch-general-categories/{outletId}', 'ExpenseCategoryController@fetchGeneralCategories');
            $api->get('/get-category', 'ExpenseCategoryController@get');
            $api->post('/expense-category', 'ExpenseCategoryController@store');
            $api->put('/expense-category/{id}', 'ExpenseCategoryController@update');
            $api->delete('/expense-category/{id}', 'ExpenseCategoryController@delete');

            // inventorycontroller
            $api->get('/inventories', 'InventoryController@index');
            $api->get('/inventory/products', 'InventoryController@fetchProductByOutlet');
            $api->get('/inventory/{id}', 'InventoryController@get');
            $api->get('/inventory/material-history/{productMaterialId}', 'InventoryController@materialHistory');

            // invoicecontroller
            $api->get('/invoices', 'InvoiceController@index');
            $api->get('/invoice/generate-number', 'InvoiceController@generateNumber');
            $api->get('/invoice/get-detailed-data/{id}', 'InvoiceController@getDetailedData');
            $api->post('/invoice', 'InvoiceController@store');
            $api->put('/invoice/void/{id}', 'InvoiceController@void');
            $api->post('/invoice/checkout/{id}', 'InvoiceController@checkout');
            $api->get('/invoice/{id}', 'InvoiceController@get');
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

            // marketingpartnercontroller
            $api->get('/marketing-partners', 'MarketingPartnerController@index');
            $api->get('/marketing-partners/fetch', 'MarketingPartnerController@fetch');
            $api->get('/marketing-partner/{id}', 'MarketingPartnerController@get');
            $api->post('/marketing-partner', 'MarketingPartnerController@store');
            $api->put('/marketing-partner/{id}', 'MarketingPartnerController@update');
            $api->delete('/marketing-partner/{id}', 'MarketingPartnerController@delete');

            // referalcodecontroller
            $api->get('/referal-codes', 'ReferalCodeController@index');
            $api->get('/referal-codes/fetch', 'ReferalCodeController@fetch');
            $api->get('/referal-code/{id}', 'ReferalCodeController@get');
            $api->post('/referal-code', 'ReferalCodeController@store');
            $api->put('/referal-code/{id}', 'ReferalCodeController@update');
            $api->delete('/referal-code/{id}', 'ReferalCodeController@delete');

            // marketingfeehistorycontroller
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
            // Subscriber Chart
            $api->get('/manage-outlet/subscriber/chart', 'ManageOutletController@chartSubscriber');
            // Give Bonus Package
            $api->post('/manage-outlet/give-bonus-package/{outlet_id}', 'ManageOutletController@giveBonusPackage');
            // Set Interaction Status
            $api->post('/manage-outlet/set-interaction-status/{outlet_id}', 'ManageOutletController@setInteractionStatus');
            // Set Message
            $api->post('/manage-outlet/send-message/{outlet_id}', 'ManageOutletController@sendMessage');

            /**
             * Reset Data Outlet Route
             */
            // 
            $api->get('/reset', 'ResetController@index');
            $api->post('/reset/{outlet_id}', 'ResetController@reset');
            $api->post('/rollback/{outlet_id}/{reset_id}', 'ResetController@rollback');
            $api->post('/reset/product/{outlet_id}', 'ResetController@resetOnlyProduct');

            /**
             * Manage Company Referal History Route
             */

            $api->get('/company-referal-histories', 'CompanyReferalHistoryController@index');
            $api->get('/company-referal-histories/fetch-by-company-id/{companyId}', 'CompanyReferalHistoryController@fetchByCompanyId');
            // $api->get('/company-referal-history/{id}', 'CompanyReferalHistoryController@get');
            $api->post('/company-referal-history/claim-fee/{company_id}', 'CompanyReferalHistoryController@claimProfit');

            $api->get('/manage-company-referal', 'ManageCompanyReferalController@index');
            $api->get('/manage-company-referal/{id}', 'ManageCompanyReferalController@get');
            $api->post('/manage-company-referal/claim-fee/{company_id}', 'ManageCompanyReferalController@claimProfit');

            // membershipcontroller
            $api->get('/memberships', 'MembershipController@index');
            $api->get('/memberships/fetch', 'MembershipController@fetch');
            $api->get('/memberships/pagination', 'MembershipController@getPagination');
            $api->get('/membership/{id}', 'MembershipController@get');
            $api->post('/membership', 'MembershipController@store');
            $api->post('/membership/claim-point/{id}', 'MembershipController@claimPoint');
            $api->delete('/membership/{id}', 'MembershipController@delete');

            // membershiptypecontroller
            $api->get('/membership-types', 'MembershipTypeController@datatable');
            $api->get('/membership-types/fetch', 'MembershipTypeController@fetch');
            $api->get('/membership-type/{id}', 'MembershipTypeController@get');
            $api->get('/membership-type/total-member/{outlet_id}/{membership_type_id}', 'MembershipTypeController@getTotalMember');
            $api->post('/membership-type', 'MembershipTypeController@store');
            $api->put('/membership-type/{id}', 'MembershipTypeController@update');
            $api->delete('/membership-type/{id}', 'MembershipTypeController@delete');

            // modecontroller
            $api->get('/modes/fetch', 'ModeController@fetch');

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
            $api->get('/order/get-by-id/{id}', 'OrderController@getById');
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
            $api->get('/order/get-detailed/{id}', 'OrderController@getDetailedData');
            $api->get('/order/sum-amount-by-customer-id/{customerId}', 'OrderController@sumAmountByCustomerId');

            // orderdetailcontroller
            $api->get('order-details/get-datatable-by-product/{productId}', 'OrderDetailController@getDataTableByProductId');
            $api->get('order-details/fetch-by-product/{productId}', 'OrderDetailController@fetchByProductId');
            $api->get('order-details/get-graphic-by-product/{productId}', 'OrderDetailController@getGraphicByProductId');
            $api->get('/order-details/general-graphic/year', 'OrderDetailController@generalGraphicYear');
            $api->get('/order-details/general-graphic/month', 'OrderDetailController@generalGraphicMonth');
            $api->get('/order-details/general-graphic/category', 'OrderDetailController@generalGraphicCategory');
            $api->get('/order-details/general-graphic/category/month', 'OrderDetailController@generalGraphicCategoryMonth');
            $api->get('/order-details/general-graphic-by-product-month/{productId}', 'OrderDetailController@graphicByProductIdMonth');
            $api->get('/order-details/general-graphic-by-product-year/{productId}', 'OrderDetailController@graphicByProductIdYear');
            $api->get('/order-details/android-graphic', 'OrderDetailController@getAndroidGraphicNew');
            $api->get('/order-details/android-graphic/{productId}', 'OrderDetailController@getAndroidGraphicByProduct');
            $api->get('/order-details/android-quantity-graphic/{productId}', 'OrderDetailController@getAndroidQuantityGraphicByProduct');

            // ordertransactioncontroller
            $api->get('/order-transactions', 'OrderTransactionController@index');
            $api->get('/order-transactions/export/{startDate}/{endDate}', 'OrderTransactionController@export');
            $api->get('/order-transaction/generate-number', 'OrderTransactionController@generateNumber');
            $api->get('/order-transaction/{id}', 'OrderTransactionController@get');
            $api->post('/order-transaction', 'OrderTransactionController@store');
            $api->put('/order-transaction/{id}', 'OrderTransactionController@update');
            $api->delete('/order-transaction/{id}', 'OrderTransactionController@void');

            // ordertypecontroller - TODO
            $api->post('/order-type/delivery-validation', 'OrderTypeController@deliveryValidation');
            $api->post('/order-type/service-validation', 'OrderTypeController@serviceValidation');
            $api->post('/order-type/reservation-validation', 'OrderTypeController@reservationValidation');
            $api->post('/order-type/pickup-validation', 'OrderTypeController@pickupValidation');
            $api->get('/order-types/fetch-general', 'OrderTypeController@fetchGeneral');
            $api->get('/order-types/fetch-kasair', 'OrderTypeController@fetchKasair');

            // orderreservationcontroller - TODO
            $api->get('/order-reservations', 'OrderReservationController@index');
            $api->get('/order-reservations/fetch', 'OrderReservationController@fetch');
            $api->post('/order-reservation', 'OrderReservationController@store');
            $api->put('/order-reservation/change-status', 'OrderReservationController@changeStatus');

            // onlineresellercontroller
            $api->get('/online-resellers', 'OnlineResellerController@datatable');
            $api->get('/online-resellers/fetch', 'OnlineResellerController@fetch');
            $api->get('/online-resellers/fetch-by-product/{productId}', 'OnlineResellerController@fetchByProduct');

            // outletcontroller - TODO
            $api->get('/info-outlet', 'OutletController@index');
            $api->get('/outlets/fetch-by-company-id/{companyId}', 'OutletController@fetchByCompanyId');
            $api->get('/outlet/get-detailed/{id}', 'OutletController@getDetailedData');
            $api->get('/outlet/get-printers-name/{id}', 'OutletController@getPrintersName');
            $api->get('/outlet/get-qr-code/{id}', 'OutletController@getQrCode');
            $api->put('/outlet/set-qr-code/{id}', 'OutletController@setQrCode');
            $api->get('/outlet/get-website-image/{id}', 'OutletController@getWebsiteImage');
            $api->put('/outlet/set-website-marque/{id}', 'OutletController@setWebsiteMarque');
            $api->get('/outlet/get-image/{id}', 'OutletController@getImage');
            $api->get('/outlet/get-base64-image/{id}', 'OutletController@getBase64Image');
            $api->get('/outlet/{id}', 'OutletController@get');
            $api->put('/outlet/{id}', 'OutletController@update');
            $api->put('/outlet/set-printer/{id}', 'OutletController@setPrinter');
            $api->put('/outlet/set-cashier-printer/{id}', 'OutletController@setCashierPrinter');
            $api->put('/outlet/set-first-printer/{id}', 'OutletController@setFirstPrinter');
            $api->put('/outlet/set-second-printer/{id}', 'OutletController@setSecondPrinter');
            $api->put('/outlet/set-cashier-product-order/{id}', 'OutletController@setProductCashierProductOrder');
            $api->get('/outlet/get-printer-preference/{id}', 'OutletController@getPrinterPreference');
            $api->delete('/outlet/{id}', 'OutletController@delete');
            $api->post('/outlet/change-status/{id}', 'OutletController@changeStatus');
            $api->post('/outlet/resend-closing-report/{id}', 'OutletController@resendClosingReport');
            $api->get('/outlet/get-closing/{outletId}/{closingId}', 'OutletController@getClosing');
            $api->get('/outlet/get-closing-detail/{outletId}/{closingId}', 'OutletController@getClosingDetail');
            $api->get('/outlet/get-closing-preview/{outletId}', 'OutletController@getClosingPreview');
            $api->put('/outlet/change-pin/{id}', 'OutletController@changePin');
            $api->post('/outlet/validate-pin/{id}', 'OutletController@validatePin');
            $api->put('/outlet/tax-and-discount-setting/{id}', 'OutletController@taxAndDiscountSetting');
            $api->put('/outlet/change-website-image/{id}', 'OutletController@changeWebsiteImage');
            $api->put('/outlet/set-feature/{id}', 'OutletController@setFeature');
            $api->put('/outlet/delete-website-image/{id}', 'OutletController@deleteWebsiteImage');
            $api->put('/outlet/set-location/{id}', 'OutletController@setLocation');
            $api->put('/outlet/set-mode/{id}', 'OutletController@setMode');

            // closingreportcontroller
            $api->get('/closing-report', 'ClosingReportController@index');

            // paymentmethodcontroller
            $api->get('/payment-methods', 'PaymentMethodController@index');
            $api->get('/payment-method/{id}', 'PaymentMethodController@get');
            $api->post('/payment-method', 'PaymentMethodController@store');
            $api->put('/payment-method/{id}', 'PaymentMethodController@update');
            $api->delete('/payment-method/{id}', 'PaymentMethodController@delete');
            $api->get('/payment-methods/fetch', 'PaymentMethodController@fetch');
            $api->get('/payment-methods/quotation-fetch', 'PaymentMethodController@quotationFetch');
            $api->get('/payment-methods/fetch-e-wallet', 'PaymentMethodController@fetchEWallet');
            $api->get('/payment-methods/fetch-other-payment-methods', 'PaymentMethodController@fetchOtherPaymentMethod');
            $api->get('/payment-method/outlet/{outletId}', 'PaymentMethodController@getByOutlet');
            $api->get('/payment-method/fetch-by-outlet/{outletId}', 'PaymentMethodController@fetchByOutlet');

            // paymentcontroller
            $api->get('/payments', 'PaymentController@index');
            $api->get('/payment/{id}', 'PaymentController@get');
            $api->get('/payment/summary/{id}', 'PaymentController@summary');
            $api->get('/payment/history/{id}', 'PaymentController@getHistory');
            $api->post('/payment', 'PaymentController@store');
            $api->put('/payment/{id}', 'PaymentController@update');
            $api->delete('/payment/{id}', 'PaymentController@delete');

            // sellingtypecontroller
            $api->get('/selling-types', 'SellingTypeController@index');
            $api->get('/selling-types/fetch', 'SellingTypeController@fetch');
            $api->get('/selling-type/{id}', 'SellingTypeController@get');
            $api->post('/selling-type', 'SellingTypeController@store');
            $api->put('/selling-type/{id}', 'SellingTypeController@update');
            $api->delete('/selling-type/{id}', 'SellingTypeController@delete');

            // payrollcontroller
            $api->get('/payrolls', 'PayrollController@index');
            $api->get('/payrolls/fetch', 'PayrollController@fetch');
            $api->get('/payroll/{id}', 'PayrollController@get');
            $api->post('/payroll', 'PayrollController@store');
            $api->put('/payroll/{id}', 'PayrollController@update');

            // productcategorycontroller
            $api->get('/product-categories', 'ProductCategoryController@index');
            $api->get('/product-categories/fetch', 'ProductCategoryController@fetch');
            $api->get('/product-categories/fetch-paging', 'ProductCategoryController@fetchPaging');
            $api->get('/product-categories/fetch-name', 'ProductCategoryController@fetchName');
            $api->get('/product-category/{id}', 'ProductCategoryController@get');
            $api->post('/product-category', 'ProductCategoryController@store');
            $api->put('/product-category/{id}', 'ProductCategoryController@update');
            $api->delete('/product-category/{id}', 'ProductCategoryController@delete');

            // productcontroller
            $api->get('/products', 'ProductController@index');
            $api->get('/products/get-all', 'ProductController@getAll');
            $api->get('/products/get-all/for-update-all', 'ProductController@getAllForUpdateAll');
            $api->get('/products/export', 'ProductController@export');
            $api->get('/products/fetch', 'ProductController@fetch');
            $api->get('/products/get-by-ids/{ids}', 'ProductController@getByIds');
            $api->get('/products/fetch-name', 'ProductController@fetchName');
            $api->post('/products/fetch-master', 'ProductController@fetchMaster');
            $api->post('/products/fetch-non-bundle', 'ProductController@fetchNonBundle');
            $api->get('/products/get-datatable-non-bundle', 'ProductController@getDataTableNonBundle');
            $api->get('/products/get-datatable-by-product-material/{productMaterialId}', 'ProductController@getDataTableByProductMaterialId');
            $api->post('/product', 'ProductController@store');
            $api->post('/product/copy', 'ProductController@copy');
            $api->post('/product/import', 'ProductController@newImport');
            $api->post('/product/import/update', 'ProductController@importUpdate');
            $api->put('/product/activate-recipe', 'ProductController@activateRecipe');
            $api->put('/product/non-activate-recipe/{id}', 'ProductController@nonActivateRecipe');
            $api->put('/product/set-automatic-stock', 'ProductController@setAutomaticStock');
            $api->put('/product/{id}', 'ProductController@update');
            $api->delete('/product/{id}', 'ProductController@delete');
            $api->get('/products/get-best-sell', 'ProductController@bestSell');
            $api->get('/products/get-has-product-material', 'ProductController@getHasProductMaterial');
            $api->get('/products/get-has-no-product-material', 'ProductController@getHasNoProductMaterial');
            $api->get('/product/get-by-barcode/{barcode}', 'ProductController@getByBarcode');
            $api->get('/product/{id}', 'ProductController@get');
            $api->get('/product/get-detailed/{id}', 'ProductController@getDetailedData');
            $api->get('/product/get-detailed-new/{id}', 'ProductController@getDetailedDataNew');
            // DO NOT DELETE - FOR ANDROID USAGE (TO BE REMOVED LATER) - TODO
            $api->get('/product/get-product-x-product-variance/{productId}', 'ProductController@getProductXProductVariance');

            // variant categories
            $api->get('/variant-categories', 'VariantCategoryController@getDatatable');
            $api->get('/variant-categories/fetch', 'VariantCategoryController@getDatatable');
            $api->get('/variant-categories/fetch-android', 'VariantCategoryController@getDatatable');
            $api->get('/variant-categories/{id}', 'VariantCategoryController@get');
            $api->post('/variant-categories', 'VariantCategoryController@store');
            $api->put('/variant-categories/{id}', 'VariantCategoryController@update');
            $api->delete('/variant-categories/{id}', 'VariantCategoryController@delete');

            // productvariancecontroller
            $api->get('/product-variances', 'ProductVarianceController@index');
            $api->get('/product-variances/fetch', 'ProductVarianceController@fetch');
            $api->get('/product-variances/fetch-android', 'ProductVarianceController@fetchAndroid');
            $api->get('/product-variances/fetch-by-product/{productId}', 'ProductVarianceController@fetchByProduct');
            $api->get('/product-variances/fetch-by-product-android/{productId}', 'ProductVarianceController@fetchByProductAndroid');
            $api->get('/product-variance/{id}', 'ProductVarianceController@get');
            $api->post('/product-variance', 'ProductVarianceController@store');
            $api->put('/product-variance/{id}', 'ProductVarianceController@update');
            $api->delete('/product-variance/{id}', 'ProductVarianceController@delete');

            // productxproductvariancecontroller - TODO
            $api->get('/product-x-product-variance/get-by-product/{productId}', 'ProductXProductVarianceController@getByProductid');
            $api->get('/product-x-product-variance/fetch-by-product/{productId}', 'ProductXProductVarianceController@fetchByProductid');
            $api->get('/product-x-product-variance/get-datatable-by-product/{productId}', 'ProductXProductVarianceController@getDatatableByProductId');
            $api->get('/product-x-product-variance/get-variance-group-by-category/{productId}', 'ProductXProductVarianceController@getByProductGroupedByCategory');
            $api->post('/product-x-product-variance', 'ProductXProductVarianceController@store');
            $api->put('/product-x-product-variance/update-additional-price', 'ProductXProductVarianceController@updateAdditionalPrice');
            $api->delete('/product-x-product-variance', 'ProductXProductVarianceController@delete');

            // productstatuscontroller
            $api->get('/product-statuses', 'ProductStatusController@index');
            $api->get('/product-statuses/fetch', 'ProductStatusController@fetch');
            $api->get('/product-statuses/{orderDetailId}', 'ProductStatusController@get');
            $api->put('/product-statuses/{orderDetailId}', 'ProductStatusController@updateProductStatus');

            // productroomcontroller
            $api->get('/product-rooms', 'ProductRoomController@datatable');
            $api->post('/product-rooms/move-from-kitchen-to-bar', 'ProductRoomController@moveToBar');
            $api->post('/product-rooms/move-from-bar-to-kitchen', 'ProductRoomController@moveToKitchen');

            // productmaterialcontroller
            $api->get('/product-materials/get-product-recipe', 'ProductMaterialController@getRecipeDataTable');
            $api->get('/product-materials/get-material-capital/{outletId}', 'ProductMaterialController@getMaterialCapital');
            $api->get('/product-materials/get-product-material', 'ProductMaterialController@getMaterialDataTable');
            $api->get('/product-materials/get-recipe-capital/{outletId}', 'ProductMaterialController@getRecipeCapital');
            $api->get('/product-materials/get-datatable-unused-by-product/{productId}', 'ProductMaterialController@getDataTableUnusedByProductId');
            $api->get('/product-materials/get-datatable-by-product/{productId}', 'ProductMaterialController@getDataTableByProductId');
            $api->get('/product-materials/get-code', 'ProductMaterialController@getCode');
            $api->get('/product-materials/fetch', 'ProductMaterialController@fetch');
            $api->get('/product-materials/fetch-name', 'ProductMaterialController@fetchName');
            $api->get('/product-materials/fetch-product', 'ProductMaterialController@fetchProduct');
            $api->get('/product-material/get-primary-attr/{id}', 'ProductMaterialController@getPrimaryAttr');
            $api->get('/product-material/{id}', 'ProductMaterialController@get');
            $api->post('/product-material', 'ProductMaterialController@store');
            $api->put('/product-material/{id}', 'ProductMaterialController@update');
            $api->delete('/product-material/{id}', 'ProductMaterialController@delete');

            // productxproductmaterialcontroller
            $api->get('/product-x-product-material/get-product-start-price/{productId}', 'ProductXProductMaterialController@getProductStartPrice');
            $api->post('/product-x-product-material', 'ProductXProductMaterialController@store');
            $api->put('/product-x-product-material/change-usage-quantity/{productMaterialId}/{productId}', 'ProductXProductMaterialController@changeUsageQuantity');
            $api->delete('/product-x-product-material/{productMaterialId}/{productId}', 'ProductXProductMaterialController@delete');

            // product-material unit
            $api->get('/product-material-units', 'ProductMaterialUnitController@getMaterialUnitDataTable');
            $api->get('/product-material-unit/fetch', 'ProductMaterialUnitController@fetch');
            $api->get('/product-material-unit/{id}', 'ProductMaterialUnitController@get');
            $api->post('/product-material-unit', 'ProductMaterialUnitController@store');
            $api->put('/product-material-unit/{id}', 'ProductMaterialUnitController@update');
            $api->delete('/product-material-unit/{id}', 'ProductMaterialUnitController@delete');

            // transferstockcontroller
            $api->post('/transfer-stock', 'TransferStockController@store');

            // profilecontroller - TODO
            $api->put('/profile/update/{id}', 'ProfileController@update');
            $api->put('/profile/change-password/{id}', 'ProfileController@changePassword');

            // promocontroller
            $api->get('/promos', 'PromoController@datatable');
            $api->post('/promo', 'PromoController@store');
            $api->post('/promo/add-product/{id}', 'PromoController@addProduct');
            $api->put('/promo/{id}', 'PromoController@update');
            $api->put('/promo/remove-product/{id}', 'PromoController@removeProduct');
            $api->delete('/promo/{id}', 'PromoController@delete');
            $api->get('/promos/fetch', 'PromoController@fetch');
            $api->get('/promo/get-products/{id}', 'PromoController@detail');
            $api->get('/promo/{id}', 'PromoController@get');
            $api->get('/promos/chart/{outletId}/total-order', 'PromoController@getChartOrder');
            $api->get('/promos/chart/{outletId}/total-price', 'PromoController@getChartPrice');

            // promotypecontroller - TODO
            $api->get('/promo-types', 'PromoTypeController@index');
            $api->get('/promo-type/{id}', 'PromoTypeController@get');
            $api->post('/promo-type', 'PromoTypeController@store');
            $api->put('/promo-type/{id}', 'PromoTypeController@update');
            $api->delete('/promo-type/{id}', 'PromoTypeController@delete');
            $api->get('/promo-types/fetch', 'PromoTypeController@fetch');

            // pocontroller - TODO
            $api->get('/purchase-order-recipe', 'PoController@getRecipeDataTable');
            $api->get('/sum-purchase-order-recipe', 'PoController@getSumRecipe');
            $api->get('/purchase-order-material', 'PoController@getMaterialDataTable');
            $api->get('/sum-purchase-order-material', 'PoController@getSumMaterial');
            $api->get('/po/{id}', 'PoController@get');
            $api->get('/po/get-by-po-number/{poNumber}', 'PoController@getByPoNumber');
            $api->get('/po/get-po-detail/{referenceId}', 'PoController@getByReferenceId');
            $api->post('/po', 'PoController@store');
            $api->post('/po-recipe', 'PoController@makeStock');
            $api->post('/po-multiple', 'PoController@storeMultiple');
            $api->delete('/po/{id}', 'PoController@delete');

            /**
             * Xendit Api
             */
            $api->post('/xendit/invoice/create', 'XenditController@createInvoice');
            $api->put('/xendit/invoice/update/{billingId}', 'XenditController@updateInvoice');

            // region
            $api->get('/regions/cities', 'RegionController@getCity');
            $api->get('/regions/provinces', 'RegionController@getProvince');

            /**
             * Report Route
             */

            // Summary route
            $api->get('/gross', 'ReportVarianceController@grossSales');
            // summary for commission report
            $api->get('/gross/commission', 'ReportVarianceController@grossSalesCommission');
            // Summary route profit
            $api->get('/profit', 'ReportController@profitSales');
            // Stock Loss
            // $api->get('/stock-loss', 'ReportController@stockLoss');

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
            Route::get('/selling-variance-excel', [ReportController::class, 'sellingExport']);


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
            $api->get('/report/expense', 'ExpenseReportController@expenseIndex');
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

            // quotationcontroller - TODO
            $api->get('/quotations', 'QuotationController@index');
            $api->get('/quotation-so', 'QuotationController@indexSo');
            $api->get('/quotations/{id}', 'QuotationController@get');
            $api->get('/quotation/{id}', 'QuotationController@getDetailedQuotation');
            $api->post('/quotations', 'QuotationController@store');
            $api->post('/quotation', 'QuotationController@store');
            $api->put('/quotations/{id}', 'QuotationController@update');
            $api->put('/quotation/{id}', 'QuotationController@update');
            $api->delete('/quotations/{id}', 'QuotationController@delete');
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
            $api->post('/sale-order-recipe', 'SaleOrderController@makeStockOut');
            $api->put('/sale-order/{id}', 'SaleOrderController@update');
            $api->delete('/sale-order/{id}', 'SaleOrderController@delete');

            // loginsplashscreencontroller
            $api->get('/splash-screens', 'LoginSplashScreenController@fetch');
            $api->post('/splash-screen', 'LoginSplashScreenController@store');
            $api->delete('/splash-screen/{id}', 'LoginSplashScreenController@delete');
            $api->get('/splash-screen/set-selected-image/{id}', 'LoginSplashScreenController@setSelectedImage');


            /**
             * Struct Route
             */

            // Print Struct
            $api->get('/prepare-struct', 'StructController@prepareStruct');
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

            // new package
            // for pra registration package
            $api->get('/subscription-packages/fetch-new', 'SubscriptionPackageController@fetchSubsData');
            // for contionuing subscribe
            $api->get('/subscription-packages/fetch-regular', 'SubscriptionPackageController@fetchRegular');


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
            $api->get('/table/fetch', 'TablesController@fetch');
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
            $api->get('/uoms', 'UomController@index');
            $api->get('/uoms/fetch/{outletId}', 'UomController@fetch');
            $api->get('/uoms/fetch-android/{outletId}', 'UomController@fetchAndroid');
            $api->get('/uom/{id}', 'UomController@get');
            $api->post('/uom', 'UomController@store');
            $api->put('/uom/{id}', 'UomController@update');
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

            // usercontroller - TODO
            $api->get('/users/valid-datatable', 'UserController@datatable');
            $api->get('/users', 'UserController@index');
            $api->get('/users/all-role', 'UserController@allRole');
            $api->get('/users/get-for-payroll-datatable', 'UserController@getForPayrollDatatable');
            $api->post('/user', 'UserController@store');
            $api->put('/user/set-fcm-token/{id}', 'UserController@setFcmToken');
            $api->put('/user/{id}', 'UserController@update');
            $api->delete('/user/{id}', 'UserController@delete');
            $api->get('/users/fetch', 'UserController@fetch');
            $api->get('/user-data/get-name/{id}', 'UserController@getName');
            $api->get('/user-data/{id}', 'UserController@get');
            $api->get('/user/get-employee-datatable', 'UserController@getEmployeeDataTable');
            $api->get('/user/get-commission-by-product/{productId}', 'UserController@getCommissionByProduct');
            $api->get('/user/fetch-commission-by-product/{productId}', 'UserController@fetchCommissionByProduct');
            $api->get('/user/fetch-by-commission-product/{productId}', 'UserController@fetchByCommissionProduct');
            $api->get('/user/fetch-employee', 'UserController@fetchEmployee');
            $api->get('/user/get-cashier', 'UserController@getCashierDataTable');
            $api->get('/user/get-delivery-agent', 'UserController@getDeliveryAgentDataTable');
            $api->get('/user/fetch-delivery-agent', 'UserController@fetchDeliveryAgent');
            $api->get('/user/get-user-to-paid', 'UserController@getUserToPaid');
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

            // workstatecontroller - TODO
            $api->get('/workstates/fetch-service-workstate', 'WorkstateController@fetchServiceWorkstate');
            $api->get('/workstates/fetch-order-workstate', 'WorkstateController@fetchOrderWorkstate');
            $api->get('/workstates/fetch-delivery-workstate', 'WorkstateController@fetchDeliveryWorkstate');
            $api->get('/workstates/fetch-reservation-workstate', 'WorkstateController@fetchReservationWorkstate');
            $api->get('/workstates/fetch-pickup-workstate', 'WorkstateController@fetchPickupWorkstate');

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

            // stockjournalcontroller
            $api->put('stock-journal/{id}', 'StockJournalController@update');
            $api->put('stock-journal/{id}/price', 'StockJournalController@updatePrice');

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

            // pickupordercontroller
            $api->get('pickup-orders', 'PickupOrderController@datatable');
            $api->get('pickup-orders/fetch', 'PickupOrderController@fetch');
            $api->get('pickup-order/{id}', 'PickupOrderController@get');
            $api->post('pickup-order', 'PickupOrderController@store');
            $api->put('pickup-order/{id}', 'PickupOrderController@update');
            $api->delete('pickup-order/{id}', 'PickupOrderController@delete');

            // pickupitemtypecontroller
            $api->get('pickup-item-types/fetch', 'PickupItemTypeController@fetch');
            $api->get('pickup-item-types/fetch-name', 'PickupItemTypeController@fetchName');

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

            // sellingreturncontroller
            $api->get('/selling-returns', 'SellingReturnController@index');
            $api->get('/selling-returns/fetch', 'SellingReturnController@fetch');
            $api->get('/selling-return/{id}', 'SellingReturnController@get');
            $api->post('/selling-return', 'SellingReturnController@store');
            $api->put('/selling-return/update-stock/{id}', 'SellingReturnController@turnBackStock');
            $api->put('/selling-return/{id}', 'SellingReturnController@update');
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
        // create invoice on special event
        $api->get('/billing/special-event', 'BillingController@createInvoiceOnSpecialEvent');

        // API test route
        $api->get('/', 'Controller@welcome');
        // $api->post('/test', 'TestController@index');
        // $api->post('/test/create-pin-outlet', 'TestController@createPinOutlet');
        // $api->post('/test/generate-password', 'TestController@generatePassword');
        $api->get('/try', 'trysort@index');

        // get server time
        $api->get('/server-time', function () {
            return response()->json([
                "server_time" => date('Y-m-d H:i:s')
            ]);
        });

        // test send wa
        $api->get('/test/send-wa', 'TestController@testSend');
        // $api->get('/test/send-wa-after-register/{outlet_id}', 'TestController@testSendWaAfterRegister');
        // $api->get('/test/send-wa-after-create-invoice/{outlet_id}/{subscription_package_id}/{billing_id}', 'TestController@testSendWaAfterCreateInvoice');
        // $api->get('/test/send-wa-after-invoice-paid/{outlet_id}/{subscription_package_id}/{billing_id}', 'TestController@testSendWaAfterInvoicePaid');

        $api->post('/reset-outlet-pin', 'ResetOutletPinController@resetOutletPin');

        // get base64 encoded kasair logo
        $api->get('/base64-kasair-logo', function () {
            return response()->json([
                'image' => base64_encode(file_get_contents(env('KASAIR_LOGO')))
            ]);
        });
    });
});
