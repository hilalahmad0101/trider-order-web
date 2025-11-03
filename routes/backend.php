<?php
use App\Http\Controllers\Client\ProductInquiryController;
use App\Http\Controllers\Front\SearchController;
use App\Http\Controllers\Client\CMS\PageController;
use App\Http\Controllers\Client\CMS\EmailController;
use App\Http\Controllers\Client\CMS\NotificationController;
use App\Http\Controllers\Client\CMS\SmsController;
use App\Http\Controllers\Client\CMS\ReasonController;
use App\Http\Controllers\Client\SocialMediaController;
use App\Http\Controllers\Client\VendorPayoutController;
use App\Http\Controllers\Client\VendorBidController;
use App\Http\Controllers\Client\DownloadFileController;
use App\Http\Controllers\Client\ProductImportController;
use App\Http\Controllers\Client\Accounting\TaxController;
use App\Http\Controllers\Client\Accounting\OrderController;
use App\Http\Controllers\Client\Accounting\VendorController;
use App\Http\Controllers\Client\Accounting\LoyaltyController;
use App\Http\Controllers\Client\CategoryKycDocumentController;
use App\Http\Controllers\Client\Accounting\PromoCodeController;
use App\Http\Controllers\Client\UserRegistrationDocumentController;
use App\Http\Controllers\Client\VendorRegistrationDocumentController;
use App\Http\Controllers\Client\SubscriptionPlansUserController;
use App\Http\Controllers\Client\TagController;
use App\Http\Controllers\Client\ClientSlotController;
use App\Http\Controllers\Client\DriverRegistrationDocumentController;
use App\Http\Controllers\Client\ProductFaqController;
use App\Http\Controllers\Client\EstimationController;
use App\Http\Controllers\Client\RazorpayGatwayController;
use App\Http\Controllers\Client\StaticDropoffController;

use App\Http\Controllers\Client\GiftCard\GiftcardController;


Route::get('email-test', function () {
    $details['email'] = 'testmail@yopmail.com';
    dispatch(new App\Jobs\SendVerifyEmailJob($details))->delay(now()->addSeconds(2))->onQueue('course_interactions');
    dd('done');
});

Route::get('admin/login', 'App\Http\Controllers\Auth\LoginController@getClientLogin')->name('admin.login')->middleware('domain');
Route::get('file-download/{filename}', [DownloadFileController::class, 'index'])->name('file.download.index');
Route::post('admin/login/client', 'App\Http\Controllers\Auth\LoginController@clientLogin')->name('client.login');
Route::get('admin/wrong/url', 'App\Http\Controllers\Auth\LoginController@wrongurl')->name('wrong.client');

// ADMIN LANGUAGE SWITCH
Route::group(['middleware' => 'adminLanguageSwitch'], function () {
    Route::group(['middleware' => ['ClientAuth', 'database','permission'], 'prefix' => '/client'], function () {

        Route::post('get-pickup-categories', 'App\Http\Controllers\Front\PickupDeliveryController@getPickupCategories')->name('get-pickup-categories');
        Route::post('get-category-wise-vendors', 'App\Http\Controllers\Front\PickupDeliveryController@getCategoryWiseVendors')->name('get-category-wise-vendors');

        Route::post('/webhook/set','AhoyController@setWebhook')->name('setWebhook');
        Route::any('/logout', 'App\Http\Controllers\Auth\LoginController@logout')->name('client.logout');
        Route::get('profile', 'App\Http\Controllers\Client\UserController@profile')->name('client.profile');
        
        Route::get('notifications/list', 'App\Http\Controllers\Client\DashBoardController@notificationList')->name('noti.list');
        Route::get('role/add', 'App\Http\Controllers\Client\RolePermissionController@indexRole')->name('roles');
        Route::post('role/save', 'App\Http\Controllers\Client\RolePermissionController@saveRole')->name('save.roles');
        Route::POST('role/getRole', 'App\Http\Controllers\Client\RolePermissionController@getRole')->name('get.role');
        
        Route::POST('role/getRolePermission', 'App\Http\Controllers\Client\RolePermissionController@getRolePermission')->name('get.role.permission');
        Route::post('role/savePermissions', 'App\Http\Controllers\Client\RolePermissionController@saveRolePermissions')->name('save.role.permissions');

        Route::get('permission/add', 'App\Http\Controllers\Client\RolePermissionController@indexPermission')->name('permissions');
        Route::post('permission/save', 'App\Http\Controllers\Client\RolePermissionController@savePermission')->name('save.permission');
        Route::post('permission/assign', 'App\Http\Controllers\Client\RolePermissionController@assignPermission')->name('assign.permissions');
        
        Route::POST('role/getRolePermission', 'App\Http\Controllers\Client\RolePermissionController@getRolePermission')->name('get.role.permission');
        Route::post('role/savePermissions', 'App\Http\Controllers\Client\RolePermissionController@saveRolePermissions')->name('save.role.permissions');
        
        Route::get('dashboard', 'App\Http\Controllers\Client\DashBoardController@index')->name('client.dashboard');
        Route::get('dashboard_old', 'App\Http\Controllers\Client\DashBoardController@dashboard_old')->name('client.dashboard_old');
        Route::get('dashboard/filter', 'App\Http\Controllers\Client\DashBoardController@postFilterData')->name('client.dashboard.filter');
        Route::get('dashboard_new/filter', 'App\Http\Controllers\Client\DashBoardController@postFilterDataNew')->name('client.dashboard.filter_new');
        Route::get('salesInfo/monthly', 'App\Http\Controllers\Client\DashBoardController@monthlySalesInfo')->name('client.monthlySalesInfo');
        Route::get('salesInfo/yearly', 'App\Http\Controllers\Client\DashBoardController@yearlySalesInfo')->name('client.yearlySalesInfo');
        Route::get('salesInfo/weekly', 'App\Http\Controllers\Client\DashBoardController@weeklySalesInfo')->name('client.weeklySalesInfo');
        Route::get('categoryInfo', 'App\Http\Controllers\Client\DashBoardController@categoryInfo')->name('client.categoryInfo');
        Route::get('cms/pages', [PageController::class, 'index'])->name('cms.pages');
        Route::get('cms/page/{id}', [PageController::class, 'show'])->name('cms.page.show');
        Route::post('cms/page/update', [PageController::class, 'update'])->name('cms.page.update');
        Route::post('cms/page/create', [PageController::class, 'store'])->name('cms.page.create');
        Route::post('cms/page/delete', [PageController::class, 'destroy'])->name('cms.page.delete');
        Route::post('cms/page/ordering',[PageController::class, 'saveOrderOfPage'])->name('cms.page.saveOrderOfPage');
        Route::get('cms/emails', [EmailController::class, 'index'])->name('cms.emails');
        Route::get('cms/emails/{id}', [EmailController::class, 'show'])->name('cms.emails.show');
        Route::post('cms/emails/update', [EmailController::class, 'update'])->name('cms.emails.update');
        Route::get('cms/notifications', [NotificationController::class, 'index'])->name('cms.notifications');
        Route::get('cms/notifications/{id}', [NotificationController::class, 'show'])->name('cms.notifications.show');
        Route::post('cms/notifications/update', [NotificationController::class, 'update'])->name('cms.notifications.update');
        Route::get('cms/sms', [SmsController::class, 'index'])->name('cms.sms');
        Route::get('cms/sms/{id}', [SmsController::class, 'show'])->name('cms.sms.show');
        Route::post('cms/sms/update', [SmsController::class, 'update'])->name('cms.sms.update');

        // Route::get('cms/reasons', [ReasonController::class, 'index'])->name('cms.reasons');
        Route::resource('reason', 'App\Http\Controllers\Client\CMS\ReasonController');

        Route::get('account/orders', [OrderController::class, 'index'])->name('account.orders');
        Route::get('account/promo-code', [PromoCodeController::class, 'index'])->name('account.promo.code');
        Route::post('woocommerce/save', [ProductImportController::class, 'postWoocommerceDetail'])->name('woocommerce.save');
        Route::post('product/import', [ProductImportController::class, 'getProductImportViaWoocommerce'])->name('product.import.woocommerce');
        Route::get('account/promo-code/filter', [PromoCodeController::class, 'filter'])->name('account.promo-code.filter');
        Route::get('account/promo-code/export', [PromoCodeController::class, 'export'])->name('account.promo-code.export');
        Route::get('social/media', [SocialMediaController::class, 'index'])->name('social.media.index');
        Route::post('social/media/create', [SocialMediaController::class, 'create'])->name('social.media.create');
        Route::post('social/media/update', [SocialMediaController::class, 'update'])->name('social.media.update');
        Route::get('social/media/edit', [SocialMediaController::class, 'edit'])->name('social.media.edit');
        Route::post('social/media/delete', [SocialMediaController::class, 'delete'])->name('social.media.delete');
        Route::get('account/loyalty', [LoyaltyController::class, 'index'])->name('account.loyalty');
        Route::get('account/tax', [TaxController::class, 'index'])->name('account.tax');
        Route::get('account/vendor', [VendorController::class, 'index'])->name('account.vendor');
        // Route::get('account/vendor/payout', [VendorPayoutController::class, 'index'])->name('account.vendor.payout');
        // Route::get('account/vendor/payout/filter', [VendorPayoutController::class, 'filter'])->name('account.vendor.payout.filter');
        Route::get('account/vendor/payout/get/create-account-details', [VendorPayoutController::class, 'createAccountDetails'])->name('account.vendor.payout.createAccountDetails');
        Route::post('vendor/payout/create-razorpay-details', [RazorpayGatwayController::class, 'razorpay_create_contact'])->name('vendor.razorpay_connect');
        Route::post('vendor/payout/create-razorpay-add-funds', [RazorpayGatwayController::class, 'razorpay_add_funds_accounts'])->name('vendor.add.fund.account');



        Route::get('account/vendor/payout/requests', [VendorPayoutController::class, 'vendorPayoutRequests'])->name('account.vendor.payout.requests');
        Route::get('vendor/bid/requests/{id?}', [VendorBidController::class, 'bidRequests'])->name('vendor.bid.request');
        Route::get('vendor/bid/product-search/{id?}', [VendorBidController::class, 'search'])->name('searchProduct'); //vendor product search
        

        Route::POST('vendor/bid/store', [VendorBidController::class, 'storeBidRequests'])->name('vendor.bid.store');
        Route::get('account/vendor/payout/requests/filter', [VendorPayoutController::class, 'vendorPayoutRequestsFilter'])->name('account.vendor.payout.requests.filter');

        Route::get('backend/order/refund', [OrderController::class, 'backendOrderRefund'])->name('backend.order.refund');
        Route::get('backend/order/refund/filter', [OrderController::class, 'backendOrderRefundFilter'])->name('backend.order.refund.filter');

        Route::post('account/vendor/payout/request/complete', [VendorPayoutController::class, 'vendorPayoutRequestComplete'])->name('account.vendor.payout.request.complete');
        Route::get('account/tax/filter', [TaxController::class, 'filter'])->name('account.tax.filter');
        Route::get('account/tax/export', [TaxController::class, 'export'])->name('account.tax.export');
        Route::get('account/vendor/filter', [VendorController::class, 'filter'])->name('account.vendor.filter');
        Route::get('account/vendor/getVendorCalculations', [VendorController::class, 'getOrderVendorCalculations'])->name('account.vendor.calculations');
        Route::get('account/vendor/export', [VendorController::class, 'export'])->name('account.vendor.export');
        Route::get('account/order/filter', [OrderController::class, 'filter'])->name('account.order.filter');
        Route::get('account/order/getOrderCalculations', [OrderController::class, 'getOrderVendorCalculations'])->name('account.order.calculations');
        Route::get('account/loyalty/filter', [LoyaltyController::class, 'filter'])->name('account.loyalty.filter');
        Route::get('account/loyalty/export', [LoyaltyController::class, 'export'])->name('account.loyalty.export');
        Route::get('account/order/export', [OrderController::class, 'export'])->name('account.order.export');
        Route::get('configure', 'App\Http\Controllers\Client\ClientPreferenceController@index')->name('configure.index');
        Route::post('nomenclature/add', 'App\Http\Controllers\Client\NomenclatureController@store')->name('nomenclature.store');
        Route::post('cleanSoftDeleted', 'App\Http\Controllers\Client\ManageContentController@deleteAllSoftDeleted')->name('config.cleanSoftDeleted');
        Route::post('importDemoContent', 'App\Http\Controllers\Client\ManageContentController@importDemoContent')->name('config.importDemoContent');
        Route::post('hardDeleteEverything', 'App\Http\Controllers\Client\ManageContentController@hardDeleteEverything')->name('config.hardDeleteEverything');
        Route::get('customize', 'App\Http\Controllers\Client\ClientPreferenceController@getCustomizePage')->name('configure.customize');
        Route::post('configUpdate/{code}', 'App\Http\Controllers\Client\ClientPreferenceController@update')->name('configure.update');
        Route::post('configUpdate', 'App\Http\Controllers\Client\ClientPreferenceController@updateTaxInclusivePrice')->name('configure.taxinclusive');
        Route::post('additionalUpdate', 'App\Http\Controllers\Client\ClientPreferenceController@additionalupdate')->name('additional.update');
        Route::post('updateIsPriceEnable', 'App\Http\Controllers\Client\ClientPreferenceController@updateIsPriceEnable')->name('customize.updateIsPriceEnable');
        Route::post('configUpdateAdditional/{code}', 'App\Http\Controllers\Client\ClientPreferenceController@updateAdditional')->name('configure.updateAdditional');

        Route::post('custom/mod/verification', 'App\Http\Controllers\Client\ClientPreferenceController@customModVerification')->name('custom.mod.verification');

        Route::post('referandearnUpdate/{code}', 'App\Http\Controllers\Client\ClientPreferenceController@referandearnUpdate')->name('referandearn.update');
        Route::post('updateDomain/{code}', 'App\Http\Controllers\Client\ClientPreferenceController@postUpdateDomain')->name('client.updateDomain');
        Route::resource('banner', 'App\Http\Controllers\Client\BannerController');
        Route::post('banner/saveOrder', 'App\Http\Controllers\Client\BannerController@saveOrder');
        Route::post('banner/changeValidity', 'App\Http\Controllers\Client\BannerController@validity');
        Route::post('vendor/saveLocation/{id}', 'App\Http\Controllers\Client\VendorController@updateLocation')->name('vendor.config.pickuplocation');
        Route::post('vendor/ahoyLocation/{id}', 'App\Http\Controllers\Client\VendorController@updateAhoyLocation')->name('vendor.config.ahoy.pickuplocation');
        Route::post('banner/toggle', 'App\Http\Controllers\Client\BannerController@toggleAllBanner')->name('banner.toggle');
        Route::resource('mobilebanner', 'App\Http\Controllers\Client\MobileBannerController');
        Route::post('mobilebanner/saveOrder', 'App\Http\Controllers\Client\MobileBannerController@saveOrder');
        Route::post('mobilebanner/changeValidity', 'App\Http\Controllers\Client\MobileBannerController@validity');
        Route::post('mobilebanner/toggle', 'App\Http\Controllers\Client\MobileBannerController@toggleAllBanner')->name('mobilebanner.toggle');
        Route::get('web-styling', 'App\Http\Controllers\Client\WebStylingController@index')->name('webStyling.index');
        Route::post('web-styling/updateWebStyles', 'App\Http\Controllers\Client\WebStylingController@updateWebStyles')->name('styling.updateWebStyles');
        Route::post('web-styling/updateOrderIcon', 'App\Http\Controllers\Client\WebStylingController@updateOrderStatusIcons')->name('styling.updateOrderStatusIcons');
        Route::post('web-styling/updatePaymentMethods', 'App\Http\Controllers\Client\WebStylingController@updatePaymentMethods')->name('styling.updatePaymentMethods');
        Route::post('web-styling/updatePaymentIcons', 'App\Http\Controllers\Client\WebStylingController@updatePaymentIcons')->name('styling.updatePaymentIcons');
        Route::post('web-styling/updateWebStylesNew', 'App\Http\Controllers\Client\WebStylingController@updateWebStylesNew')->name('styling.updateWebStylesNew');
        Route::get('web-styling/get-html-data-in-modal', 'App\Http\Controllers\Client\WebStylingController@getHtmlDatainModal')->name('get-html-data-in-modal');
        Route::get('web-styling/get-image-data-in-modal', 'App\Http\Controllers\Client\WebStylingController@getImageDatainModal')->name('get-image-data-in-modal');
        Route::get('web-styling/get-product-data-in-modal', 'App\Http\Controllers\Client\WebStylingController@getProductDatainModal')->name('get-products-data-in-modal');
        Route::post('web-styling/update-image-data-in-modal', 'App\Http\Controllers\Client\WebStylingController@updateImageDatainModal')->name('update-image-data-in-modal');
        Route::put('web-styling/update-products-data-in-modal', 'App\Http\Controllers\Client\WebStylingController@updateProductsDatainModal')->name('update-products-data-in-modal');
        Route::post('web-styling/updateDarkMode', 'App\Http\Controllers\Client\WebStylingController@updateDarkMode')->name('styling.updateDarkMode');
        Route::post('homepagelabel/saveOrder', 'App\Http\Controllers\Client\WebStylingController@saveOrder');
        Route::post('pickuplabel/saveOrder', 'App\Http\Controllers\Client\WebStylingController@saveOrderPickup');
        Route::post('web-styling/pickup-add-section', 'App\Http\Controllers\Client\WebStylingController@addNewPickupSection')->name('pickup.add.section');
        Route::post('web-styling/edit-Dynamic-Html-Section', 'App\Http\Controllers\Client\WebStylingController@editDynamicHtmlSection')->name('edit.Dynamic.Html.Section');
        Route::post('web-styling/pickup-append-section', 'App\Http\Controllers\Client\WebStylingController@appendPickupSection')->name('pickup.append.section');
        Route::get('web-styling/pickup-delete-section/{id}', 'App\Http\Controllers\Client\WebStylingController@deletePickupSection')->name('pickup.delete.section');
        Route::post('web-styling/updateHomePageStyle', 'App\Http\Controllers\Client\WebStylingController@updateHomePageStyle')->name('web.styling.updateHomePageStyle');
        Route::post('web-styling/update-contact-up', 'App\Http\Controllers\Client\WebStylingController@updateContactUs')->name('web.styling.update_contact_up');
        Route::post('web-styling/update-single-category-products', 'App\Http\Controllers\Client\WebStylingController@updateSingleCategoryProducts')->name('web.styling.update_single_category_products');
        Route::get('app-styling', 'App\Http\Controllers\Client\AppStylingController@index')->name('appStyling.index');
        Route::post('app-styling/updateFont', 'App\Http\Controllers\Client\AppStylingController@updateFont')->name('styling.updateFont');
        Route::post('app-styling/updateColor', 'App\Http\Controllers\Client\AppStylingController@updateColor')->name('styling.updateColor');
        Route::post('app-styling/updateTabBar', 'App\Http\Controllers\Client\AppStylingController@updateTabBar')->name('styling.updateTabBar');
        Route::post('app-styling/updateAppStylesNew', 'App\Http\Controllers\Client\AppStylingController@updateAppStylesNew')->name('styling.updateAppStylesNew');
        Route::post('app-styling/pickup-append-section', 'App\Http\Controllers\Client\AppStylingController@appendPickupSection')->name('app.pickup.append.section');
        Route::post('app-styling/updateHomePage', 'App\Http\Controllers\Client\AppStylingController@updateHomePage')->name('styling.updateHomePage');
        Route::post('app-styling/updateSignupTagLine', 'App\Http\Controllers\Client\AppStylingController@updateSignupTagLine')->name('styling.updateSignupTagLine');
        Route::post('app-styling/addTutorials', 'App\Http\Controllers\Client\AppStylingController@addTutorials')->name('styling.addTutorials');
        Route::post('app_styling/saveOrderTutorials', 'App\Http\Controllers\Client\AppStylingController@saveOrderTutorials')->name('styling.saveOrderTutorials');
        Route::delete('app-styling/deleteTutorials/{id}', 'App\Http\Controllers\Client\AppStylingController@deleteTutorials')->name('styling.deleteTutorials');
        Route::resource('category', 'App\Http\Controllers\Client\CategoryController');
        Route::post('categoryOrder', 'App\Http\Controllers\Client\CategoryController@updateOrder')->name('category.order');
        Route::post('category/translation', 'App\Http\Controllers\Client\CategoryController@getCategoryTranslation');
        Route::get('category/delete/{id}', 'App\Http\Controllers\Client\CategoryController@destroy');
        Route::resource('variant', 'App\Http\Controllers\Client\VariantController');
        Route::post('variant/order', 'App\Http\Controllers\Client\VariantController@updateOrders')->name('variant.order');
        Route::post('variant/delete-option', 'App\Http\Controllers\Client\VariantController@deleteVariantOption')->name('variant.delete.option');        
        Route::get('variant/cate/{cid}', 'App\Http\Controllers\Client\VariantController@variantbyCategory');
        Route::resource('brand', 'App\Http\Controllers\Client\BrandController');
        Route::post('brand/order', 'App\Http\Controllers\Client\BrandController@updateOrders')->name('brand.order');
        Route::resource('cms', 'App\Http\Controllers\Client\CmsController');
        Route::resource('vendorregistrationdocument', 'App\Http\Controllers\Client\VendorRegistrationDocumentController');
        Route::get('vendor/registration/document/edit', [VendorRegistrationDocumentController::class, 'show'])->name('vendor.registration.document.edit');
        Route::post('vendorregistrationdocument/create', [VendorRegistrationDocumentController::class, 'store'])->name('vendor.registration.document.create');
        Route::post('vendorregistrationdocument/update', [VendorRegistrationDocumentController::class, 'update'])->name('vendor.registration.document.update');
        Route::post('vendor/registration/document/delete', [VendorRegistrationDocumentController::class, 'destroy'])->name('vendor.registration.document.delete');
        // Attribute routes
        Route::resource('attribute', 'App\Http\Controllers\Client\AttributeController');
        Route::post('delete-attribute', 'App\Http\Controllers\Client\AttributeController@deleteAttribute')->name('deleteAttribute');
        Route::any('updateAttributeOption', 'App\Http\Controllers\Client\AttributeController@updateAttributeOption')->name('updateAttributeOption');

        // user registreation document
        Route::resource('userregistrationdocument', 'App\Http\Controllers\Client\UserRegistrationDocumentController');
        Route::get('user/registration/document/edit', [UserRegistrationDocumentController::class, 'show'])->name('user.registration.document.edit');
        Route::post('userregistrationdocument/create', [UserRegistrationDocumentController::class, 'store'])->name('user.registration.document.create');
        Route::post('userregistrationdocument/update', [UserRegistrationDocumentController::class, 'update'])->name('user.registration.document.update');
        Route::post('user/registration/document/delete', [UserRegistrationDocumentController::class, 'destroy'])->name('user.registration.document.delete');

        // Category Kyc document
        Route::resource('categorykycdocument', 'App\Http\Controllers\Client\CategoryKycDocumentController');
        Route::get('categorykyc/document/edit', [CategoryKycDocumentController::class, 'show'])->name('categorykyc.document.edit');
        Route::post('categorykycdocument/create', [CategoryKycDocumentController::class, 'store'])->name('categorykyc.document.create');
        Route::post('categorykycdocument/update', [CategoryKycDocumentController::class, 'update'])->name('categorykyc.document.update');
        Route::post('categorykyc/document/delete', [CategoryKycDocumentController::class, 'destroy'])->name('categorykyc.document.delete');
        Route::get('categorykyc/list', [CategoryKycDocumentController::class, 'getCategory'])->name('categorykyc.getCategory');

        Route::resource('tag', 'App\Http\Controllers\Client\TagController');

        Route::get('tag/edit', [TagController::class, 'show'])->name('tag.edit');
        Route::post('tag/create', [TagController::class, 'store'])->name('tag.create');
        Route::post('tag/update', [TagController::class, 'update'])->name('tag.update');
        Route::post('tag/delete', [TagController::class, 'destroy'])->name('tag.delete');

        Route::get('estimations/barcode/{vendor?}', [EstimationController::class, 'barcode'])->name('estimations.barcode');
        Route::resource('estimations', 'App\Http\Controllers\Client\EstimationController');
        Route::resource('estimationsAddon', 'App\Http\Controllers\Client\EstimationAddonController');

        Route::get('estimations/edit', [EstimationController::class, 'show'])->name('estimations.edit');
        Route::post('estimations/create', [EstimationController::class, 'store'])->name('estimations.create');
        Route::post('estimations/update', [EstimationController::class, 'update'])->name('estimations.update');
        Route::post('estimations/delete', [EstimationController::class, 'destroy'])->name('estimations.delete');

        Route::post('estimations/update-estimation-matching-logic', [EstimationController::class, 'updateEstimationMatchingLogic'])->name('estimations.updateEstimationMatchingLogic');

        Route::resource('slot', 'App\Http\Controllers\Client\ClientSlotController');

        Route::get('slot/edit', [ClientSlotController::class, 'show'])->name('slot.edit');
        Route::post('slot/create', [ClientSlotController::class, 'store'])->name('slot.create');
        Route::post('slot/update', [ClientSlotController::class, 'update'])->name('slot.update');
        Route::post('slot/delete', [ClientSlotController::class, 'destroy'])->name('slot.delete');


        Route::resource('productfaq', 'App\Http\Controllers\Client\ProductFaqController');
        Route::get('product/faq/edit', [ProductFaqController::class, 'show'])->name('product.faq.edit');
        Route::post('productfaq/create', [ProductFaqController::class, 'store'])->name('product.faq.create');
        Route::post('productfaq/update', [ProductFaqController::class, 'update'])->name('product.faq.update');
        Route::post('product/faq/delete', [ProductFaqController::class, 'destroy'])->name('product.faq.delete');



        Route::resource('driverregistrationdocument', 'App\Http\Controllers\Client\DriverRegistrationDocumentController');
        Route::get('driver/registration/document/edit', [DriverRegistrationDocumentController::class, 'show'])->name('driver.registration.document.edit');
        Route::post('driverregistrationdocument/create', [DriverRegistrationDocumentController::class, 'store'])->name('driver.registration.document.create');
        Route::post('driverregistrationdocument/update', [DriverRegistrationDocumentController::class, 'update'])->name('driver.registration.document.update');
        Route::post('driver/registration/document/delete', [DriverRegistrationDocumentController::class, 'destroy'])->name('driver.registration.document.delete');
        Route::resource('tax', 'App\Http\Controllers\Client\TaxCategoryController');
        Route::resource('taxRate', 'App\Http\Controllers\Client\TaxRateController');
        Route::resource('addon', 'App\Http\Controllers\Client\AddonSetController');
        Route::post('addonoption/delete', 'App\Http\Controllers\Client\AddonSetController@deleteAddonOption')->name('addonoption_delete');
        Route::resource('payment', 'App\Http\Controllers\Client\PaymentController');
        Route::resource('accounting', 'App\Http\Controllers\Client\AccountController');
        Route::get('vendor/filterdata', 'App\Http\Controllers\Client\VendorController@getFilterData')->name('vendor.filterdata');
        Route::POST('vendor/assignManager', 'App\Http\Controllers\Client\VendorController@assignManager')->name('assign.manager');
        Route::POST('vendor/importglobalproducts', 'App\Http\Controllers\Client\VendorController@importGlobalProducts')->name('import.global.product');
        Route::post('vendor/status/update', 'App\Http\Controllers\Client\VendorController@postUpdateStatus')->name('vendor.status');
        Route::get('user/filterdata', 'App\Http\Controllers\Client\UserController@getFilterData')->name('user.filterdata');
        Route::resource('vendor', 'App\Http\Controllers\Client\VendorController');
        Route::get('vendor/categories/{id}', 'App\Http\Controllers\Client\VendorController@vendorCategory')->name('vendor.categories');
        Route::get('getInvetoryToken', 'App\Http\Controllers\Client\VendorController@getInvetoryToken')->name('getInvetoryToken');
        Route::post('vendor/search/customer', 'App\Http\Controllers\Client\VendorController@searchUserForPermission')->name('searchUserForPermission');
        Route::post('vendor/permissionsForUserViaVendor', 'App\Http\Controllers\Client\VendorController@permissionsForUserViaVendor')->name('permissionsForUserViaVendor');
        Route::DELETE('vendor/vendor-permission-del/{id}', 'App\Http\Controllers\Client\VendorController@userVendorPermissionDestroy')->name('user.vendor.permission.destroy');
        Route::get('vendor/catalogs/{id}', 'App\Http\Controllers\Client\VendorController@vendorCatalog')->name('vendor.catalogs');
        Route::get('vendor/dashboard/{id}', 'App\Http\Controllers\Client\VendorController@vendorDashboard')->name('vendor.dashboard');
        Route::get('vendor/product/export/{id}', 'App\Http\Controllers\Client\VendorController@vendorProductExport')->name('vendor.product.export');
        Route::get('vendor/product/list/{id}', 'App\Http\Controllers\Client\VendorController@VendorProductFilter')->name('vendor.product');
        Route::get('seller/product/list/{id}', 'App\Http\Controllers\Client\SellerController@SellerProductFilter')->name('seller.product');
        Route::get('global/product/list', 'App\Http\Controllers\Client\VendorController@VendorGlobalProductFilter')->name('vendor.global.product');
        Route::get('vendor/inventory-import/{id}', 'App\Http\Controllers\Client\VendorController@getInventoryImport')->name('get.inventory.import');
        Route::post('vendor/get-inventory-store-products', 'App\Http\Controllers\Client\VendorController@getInventoryStoreProducts')->name('get.inventory.store.products');
        Route::post('vendor/post-inventory-store-products', 'App\Http\Controllers\Client\VendorController@postInventoryStoreProducts')->name('post.inventory.store.products');
        Route::post('vendor/get-inventory-category-products', 'App\Http\Controllers\Client\VendorController@getInventoryCategoryListProducts')->name('get.inventory.category.products');
        Route::get('vendor/payout/{id}', 'App\Http\Controllers\Client\VendorController@vendorPayout')->name('vendor.payout');
        Route::get('vendor/payout/filter/{id}', 'App\Http\Controllers\Client\VendorController@payoutFilter')->name('vendor.payout.filter');
        Route::post('vendor/payout/create/{id}', 'App\Http\Controllers\Client\VendorController@vendorPayoutCreate')->name('vendor.payout.create');
        Route::post('vendor/saveConfig/{id}', 'App\Http\Controllers\Client\VendorController@updateConfig')->name('vendor.config.update');
        Route::post('vendor/info/{id}', 'App\Http\Controllers\Client\VendorController@updateVendorInfo')->name('vendor.config.additioninfo');
        Route::post('vendor/saveConfig/profile/{id}', 'App\Http\Controllers\Client\VendorController@updateVendorConfigProfile')->name('vendor.config.update.profile');
        Route::post('vendor/social/media/urls', 'App\Http\Controllers\Client\VendorController@updateVendorSocialMediaUrls')->name('vendor.social.media.urls');
        Route::post('vendor/social/media/delete', 'App\Http\Controllers\Client\VendorController@deleteVendorSocialMediaUrl')->name('vendor.social.media.delete');
        Route::post('vendor/saveLocation/{id}', 'App\Http\Controllers\Client\VendorController@updateLocation')->name('vendor.config.pickuplocation');
        Route::post('vendor/activeCategory/{id}', 'App\Http\Controllers\Client\VendorController@activeCategory')->name('vendor.category.update');
        Route::post('vendor/addCategory/{id}', 'App\Http\Controllers\Client\TableBookingController@storeCategory')->name('vendor.addCategory');
        Route::get('vendor/vendor_specific_categories/{id}', 'App\Http\Controllers\Client\VendorController@vendor_specific_categories')->name('vendor.specific_categories');
        Route::post('vendor/saveCronStatusForServiceArea/{id}', 'App\Http\Controllers\Client\VendorController@updateCronStatusForServiceArea')->name('vendor.serviceArea.cron.update');
        Route::post('vendor/updateCategory/{id}', 'App\Http\Controllers\Client\TableBookingController@updateCategory')->name('vendor.updateCategory');
        Route::get('vendor/table/category/edit', 'App\Http\Controllers\Client\TableBookingController@editCategory')->name('vendor_table_category_edit');
        Route::get('vendor/table/number/edit', 'App\Http\Controllers\Client\TableBookingController@editTable')->name('vendor_table_edit');
        Route::post('vendor/category/delete/{id}', 'App\Http\Controllers\Client\TableBookingController@destroyCategory')->name('vendor.category.delete');
        Route::post('vendor/addTable/{id}', 'App\Http\Controllers\Client\TableBookingController@storeTable')->name('vendor.addTable');
        Route::post('vendor/updateTable/{id}', 'App\Http\Controllers\Client\TableBookingController@updateTable')->name('vendor.updateTable');
        Route::post('vendor/table/delete/{id}', 'App\Http\Controllers\Client\TableBookingController@destroyTable')->name('vendor.table.delete');
        Route::post('vendor/parentStatus/{id}', 'App\Http\Controllers\Client\VendorController@checkParentStatus')->name('category.parent.status');
        Route::get('calender/data/{id}', 'App\Http\Controllers\Client\VendorSlotController@returnJson')->name('vendor.calender.data');

        Route::get('seller/filterdata', 'App\Http\Controllers\Client\SellerController@getFilterData')->name('seller.filterdata');
        Route::resource('seller', 'App\Http\Controllers\Client\SellerController');
        Route::get('seller/catalogs/{id}', 'App\Http\Controllers\Client\SellerController@sellerCatalog')->name('seller.catalogs');

        Route::resource('pincode', 'App\Http\Controllers\Client\PincodeController');
        
        Route::get('pincodeData', 'App\Http\Controllers\Client\PincodeController@pincodeData')->name('pincode.pincodeData');

        Route::resource('delivery-slot', 'App\Http\Controllers\Client\DeliverySlotController');

        Route::get('calender/pickup/data/{id}', 'App\Http\Controllers\Client\Laundry\PickupSlotController@returnJson')->name('vendor.calender.pickup'); // Added by Ovi
        Route::post('calender/pickup/slot/{id}', 'App\Http\Controllers\Client\Laundry\PickupSlotController@store')->name('vendor.pickup.saveSlot'); // Added by Ovi
        Route::post('calender/pickup/updateSlot/{id}', 'App\Http\Controllers\Client\Laundry\PickupSlotController@update')->name('vendor.pickup.updateSlot'); // Added by Ovi
        Route::post('calender/pickup/deleteSlot/{id}', 'App\Http\Controllers\Client\Laundry\PickupSlotController@destroy')->name('vendor.pickup.deleteSlot'); // Added by Ovi

        Route::get('calender/dropoff/data/{id}', 'App\Http\Controllers\Client\Laundry\DropoffSlotController@returnJson')->name('vendor.calender.dropoff'); // Added by Ovi
        Route::post('calender/dropoff/slot/{id}', 'App\Http\Controllers\Client\Laundry\DropoffSlotController@store')->name('vendor.dropoff.saveSlot'); // Added by Ovi
        Route::post('calender/dropoff/updateSlot/{id}', 'App\Http\Controllers\Client\Laundry\DropoffSlotController@update')->name('vendor.dropoff.updateSlot'); // Added by Ovi
        Route::post('calender/dropoff/deleteSlot/{id}', 'App\Http\Controllers\Client\Laundry\DropoffSlotController@destroy')->name('vendor.dropoff.deleteSlot'); // Added by Ovi


        Route::post('vendor/slot/{id}', 'App\Http\Controllers\Client\VendorSlotController@store')->name('vendor.saveSlot');
        Route::post('vendor/updateSlot/{id}', 'App\Http\Controllers\Client\VendorSlotController@update')->name('vendor.updateSlot');
        Route::post('vendor/deleteSlot/{id}', 'App\Http\Controllers\Client\VendorSlotController@destroy')->name('vendor.deleteSlot');
        Route::post('vendor/importCSV', 'App\Http\Controllers\Client\VendorController@importCsv')->name('vendor.import');
        Route::get('vendor/export/CSV', 'App\Http\Controllers\Client\VendorController@export')->name('vendor.export');
        Route::post('vendor/serviceArea/{vid}', 'App\Http\Controllers\Client\ServiceAreaController@store')->name('vendor.serviceArea');
        Route::post('vendor/editArea/{vid}', 'App\Http\Controllers\Client\ServiceAreaController@edit')->name('vendor.serviceArea.edit');
        Route::post('vendor/updateArea/{id}', 'App\Http\Controllers\Client\ServiceAreaController@update');
        Route::post('vendor/updateAreaStatusForSlot/{id}', 'App\Http\Controllers\Client\ServiceAreaController@updateActiveStatusForSlot');
        Route::post('vendor/deleteArea/{vid}', 'App\Http\Controllers\Client\ServiceAreaController@destroy')->name('vendor.serviceArea.delete');
        Route::post('draw-circle-with-radius/{vid}', 'App\Http\Controllers\Client\ServiceAreaController@drawCircleWithRadius')->name('draw.circle.with.radius');
        Route::resource('order', 'App\Http\Controllers\Client\OrderController');
        Route::post('orders/filter', 'App\Http\Controllers\Client\OrderController@postOrderFilter')->name('orders.filter');
        Route::get('orders/product_faq/{product_id}', 'App\Http\Controllers\Client\OrderController@viewProductForm')->name('orders.product_faq');
        Route::get('order/return/{status}', 'App\Http\Controllers\Client\OrderController@returnOrders')->name('backend.order.returns');
        Route::post('order/return-filter', 'App\Http\Controllers\Client\OrderController@returnOrderFilter')->name('backend.order.returns.filter');
        Route::get('rescheduled-orders', 'App\Http\Controllers\Client\OrderController@rescheduledOrders')->name('rescheduled.orders'); //Added By Ovi
        Route::get('order/return-modal/get-return-product-modal', 'App\Http\Controllers\Client\OrderController@getReturnProductModal')->name('get-return-product-modal');
        Route::post('order/update-product-return-client', 'App\Http\Controllers\Client\OrderController@updateProductReturn')->name('update.order.return.client');
        Route::get('order/{order_id}/{vendor_id}', 'App\Http\Controllers\Client\OrderController@getOrderDetail')->name('order.show.detail');
        Route::get('order-edit/{order_id}/{vendor_id}', 'App\Http\Controllers\Client\OrderController@getOrderDetailEdit')->name('order.edit.detail');
        Route::post('order/update/product/price', 'App\Http\Controllers\Client\OrderController@updateOrderProductPriceByVendor')->name('update.product.price');
        Route::post('order/updateStatus', 'App\Http\Controllers\Client\OrderController@changeStatus')->name('order.changeStatus');
        Route::post('order/updateVendorProductStatus', 'App\Http\Controllers\Client\OrderController@changeVendorProductStatus')->name('order.changeVendorProductStatus');
        Route::post('order/create-dispatch-request', 'App\Http\Controllers\Client\OrderController@createDispatchRequest')->name('create.dispatch.request'); # create dispatch request
        Route::resource('customer', 'App\Http\Controllers\Client\UserController');
        Route::get('customer/account/{user}/{action}', 'App\Http\Controllers\Client\UserController@deleteCustomer')->name('customer.account.action');
        Route::get('customer/edit/{id}', 'App\Http\Controllers\Client\UserController@newEdit')->name('customer.new.edit');
        Route::post('customer/import', 'App\Http\Controllers\Client\UserController@importCsv')->name('customer.import');
        Route::post('customer/custom/search', 'App\Http\Controllers\Client\UserController@customSearch')->name('customer.customSearch');
        Route::post('customer/pay-receive', 'App\Http\Controllers\Client\UserController@payReceive')->name('customer.pay.receive');
        Route::post('order/updateReport', 'App\Http\Controllers\Client\OrderController@uploadReport')->name('order.upload.report');
        Route::get('orderReport/delete/{id}', 'App\Http\Controllers\Client\OrderController@deleteReport')->name('order.report.delete');
        Route::post('order/delay_time', 'App\Http\Controllers\Client\OrderController@addExtraPrepTimeToOrder')->name('order.delay_time');


        // Admin Service Area Routes
        Route::post('admin/serviceArea', 'App\Http\Controllers\Client\AdminServiceAreaController@store')->name('admin.serviceArea');
        Route::get('admin/serviceArea', 'App\Http\Controllers\Client\AdminServiceAreaController@index')->name('admin.serviceArea.index');
        Route::post('admin/deleteArea', 'App\Http\Controllers\Client\AdminServiceAreaController@destroy')->name('admin.serviceArea.delete');
        Route::post('admin/editArea', 'App\Http\Controllers\Client\AdminServiceAreaController@edit')->name('admin.serviceArea.edit');
        Route::post('admin/updateArea/{id}', 'App\Http\Controllers\Client\AdminServiceAreaController@update');

        Route::get('rental-return-modal/get-rental-return-product-modal', 'App\Http\Controllers\Client\OrderController@getRentalReturnProductModal')->name('get-rental-return-product-modal');
        Route::post('order/update-product-rental-return-client', 'App\Http\Controllers\Client\OrderController@updateProductRentalReturn')->name('update.order.rental.return.client');

        Route::put('newUpdate/edit/{id}', 'App\Http\Controllers\Client\UserController@newUpdate')->name('customer.new.update');
        Route::put('profile/{id}', 'App\Http\Controllers\Client\UserController@updateProfile')->name('client.profile.update');
        Route::post('password/update', 'App\Http\Controllers\Client\UserController@changePassword')->name('cl.password.update');
        Route::post('customer/change/status', 'App\Http\Controllers\Client\UserController@changeStatus')->name('customer.changeStatus');
        Route::get('customer/wallet/transactions', 'App\Http\Controllers\Client\UserController@filterWalletTransactions')->name('customer.filterWalletTransactions');
        Route::get('customer/export/export', 'App\Http\Controllers\Client\UserController@export')->name('customer.export');
        Route::resource('product', 'App\Http\Controllers\Client\ProductController');
        Route::post('product/updateActions', 'App\Http\Controllers\Client\ProductController@updateActions')->name('product.update.action');   # update all product actions
        Route::post('product/importCSVQrCode', 'App\Http\Controllers\Client\ProductController@importCsvQrcode')->name('qrcode.import');
        Route::post('product/importCSV', 'App\Http\Controllers\Client\ProductController@importCsv')->name('product.import');
        Route::post('product/validate', 'App\Http\Controllers\Client\ProductController@validateData')->name('product.validate');
        Route::post('product/sku/validate', 'App\Http\Controllers\Client\ProductController@validateSku')->name('product.sku.validate');
        Route::get('product/add/{vendor_id}', 'App\Http\Controllers\Client\ProductController@create')->name('product.add');
        Route::post('product/getImages', 'App\Http\Controllers\Client\ProductController@getImages')->name('productImage.get');
        Route::post('product/deleteVariant', 'App\Http\Controllers\Client\ProductController@deleteVariant')->name('product.deleteVariant');
        Route::post('product/images', 'App\Http\Controllers\Client\ProductController@images')->name('product.images');
        Route::post('product/translation', 'App\Http\Controllers\Client\ProductController@translation')->name('product.translation');
        Route::post('product/variantRows', 'App\Http\Controllers\Client\ProductController@makeVariantRows')->name('product.makeRows');
        Route::post('product/getVariant', 'App\Http\Controllers\Client\ProductController@getProductVariant')->name('product.getVariant');
        Route::post('product/updateRolePrice', 'App\Http\Controllers\Client\ProductController@updateRolePrice')->name('product.updateRolePrice');
        Route::post('product/getRolePrice', 'App\Http\Controllers\Client\ProductController@getRolePrice')->name('product.getRolePrice');
        Route::post('product/variantImage/update', 'App\Http\Controllers\Client\ProductController@updateVariantImage')->name('product.variant.update');
        Route::get('product/image/delete/{pid}/{id}', 'App\Http\Controllers\Client\ProductController@deleteImage')->name('product.deleteImg');
        Route::resource('loyalty', 'App\Http\Controllers\Client\LoyaltyController');
        Route::post('loyalty/changeStatus', 'App\Http\Controllers\Client\LoyaltyController@changeStatus')->name('loyalty.changeStatus');
        Route::post('loyalty/getRedeemPoints', 'App\Http\Controllers\Client\LoyaltyController@getRedeemPoints')->name('loyalty.getRedeemPoints');
        Route::post('loyalty/setRedeemPoints', 'App\Http\Controllers\Client\LoyaltyController@setRedeemPoints')->name('loyalty.setRedeemPoints');
        Route::post('loyalty/setLoyaltyCheck', 'App\Http\Controllers\Client\LoyaltyController@setLoyaltyCheck')->name('loyalty.setLoyaltyCheck');
        Route::resource('celebrity', 'App\Http\Controllers\Client\CelebrityController');
        Route::post('celebrity/changeStatus', 'App\Http\Controllers\Client\CelebrityController@changeStatus')->name('celebrity.changeStatus');
        Route::post('celebrity/getBrands', 'App\Http\Controllers\Client\CelebrityController@getBrandList')->name('celebrity.getBrands');
        Route::resource('wallet', 'App\Http\Controllers\Client\WalletController');
        Route::resource('promocode', 'App\Http\Controllers\Client\PromocodeController');
        Route::resource('payoption', 'App\Http\Controllers\Client\PaymentOptionController');
        Route::resource('shipoption', 'App\Http\Controllers\Client\ShippingOptionController');
        Route::resource('deliveryoption', 'App\Http\Controllers\Client\DeliveryOptionController');
        Route::resource('verifyoption','Client\VerificationController');
        Route::post('delivery/dunzo', 'App\Http\Controllers\Client\DeliveryOptionController@dunzo')->name('delivery.dunzo');
        Route::post('delivery/ahoy', 'App\Http\Controllers\Client\DeliveryOptionController@ahoy')->name('delivery.ahoy');
        Route::post('delivery/last_mile_delivery','Client\DeliveryOptionController@last_mile_delivery')->name('delivery.last_mile_delivery');
        Route::resource('tools','Client\ToolsController');
        Route::post('tools/copy-catalog','Client\ToolsController@storeData')->name('tools.storeData');
        Route::get('database-logs','Client\ToolsController@databaseAuditingLogs')->name('databaseAuditingLogs'); // Added By Ovi
        Route::get('database-log/{table_name}','Client\ToolsController@singleDatabaseAuditingLogs')->name('singleDatabaseAuditingLogs'); // Added By Ovi
        Route::post('tools/tax','Client\ToolsController@taxCopy')->name('tools.taxCopy');
        Route::post('tool/uploadImage','Client\ToolsController@uploadImage')->name('tools.uploadImage');
        Route::post('updateAll', 'App\Http\Controllers\Client\PaymentOptionController@updateAll')->name('payoption.updateAll');
        Route::post('shippment/updateAll', 'App\Http\Controllers\Client\ShippingOptionController@updateAll')->name('shipoption.updateAll');
        Route::post('shippo/updateAll', 'App\Http\Controllers\Client\ShippoController@updateAll')->name('shippo.updateAll');
        Route::post('kwikapi/updateAll', 'App\Http\Controllers\Client\DeliveryOptionController@updateKwikapi')->name('kwikapi.updateAll');
        Route::post('payoutUpdateAll', 'App\Http\Controllers\Client\PaymentOptionController@payoutUpdateAll')->name('payoutOption.payoutUpdateAll');
        Route::resource('inquiry', ProductInquiryController::class);
	//Route::resource('inquiry', 'App\Http\Controllers\Client\ProductInquiryController');
        Route::get('inquiry/filter', [ProductInquiryController::class, 'show'])->name('inquiry.filter');

        Route::get('subscription/plans/user', 'App\Http\Controllers\Client\SubscriptionPlansUserController@getSubscriptionPlans')->name('subscription.plans.user');
        Route::post('subscription/plan/save/user/{slug?}', 'App\Http\Controllers\Client\SubscriptionPlansUserController@saveSubscriptionPlan')->name('subscription.plan.save.user');
        Route::get('subscription/plan/edit/user/{slug}', 'App\Http\Controllers\Client\SubscriptionPlansUserController@editSubscriptionPlan')->name('subscription.plan.edit.user');
        Route::get('subscription/plan/delete/user/{slug}', 'App\Http\Controllers\Client\SubscriptionPlansUserController@deleteSubscriptionPlan')->name('subscription.plan.delete.user');
        Route::post('subscription/plan/updateStatus/user/{slug}', 'App\Http\Controllers\Client\SubscriptionPlansUserController@updateSubscriptionPlanStatus')->name('subscription.plan.updateStatus.user');
        Route::post('show/subscription/plan/customer', 'App\Http\Controllers\Client\SubscriptionPlansUserController@showSubscriptionPlanCustomer')->name('show.subscription.plan.customer');
        Route::get('subscription/plans/vendor', 'App\Http\Controllers\Client\SubscriptionPlansVendorController@getSubscriptionPlans')->name('subscription.plans.vendor');
        Route::post('subscription/plan/save/vendor/{slug?}', 'App\Http\Controllers\Client\SubscriptionPlansVendorController@saveSubscriptionPlan')->name('subscription.plan.save.vendor');
        Route::get('subscription/plan/edit/vendor/{slug}', 'App\Http\Controllers\Client\SubscriptionPlansVendorController@editSubscriptionPlan')->name('subscription.plan.edit.vendor');
        Route::get('subscription/plan/delete/vendor/{slug}', 'App\Http\Controllers\Client\SubscriptionPlansVendorController@deleteSubscriptionPlan')->name('subscription.plan.delete.vendor');
        Route::post('subscription/plan/updateStatus/vendor/{slug}', 'App\Http\Controllers\Client\SubscriptionPlansVendorController@updateSubscriptionPlanStatus')->name('subscription.plan.updateStatus.vendor');
        Route::post('subscription/plan/updateOnRequest/vendor/{slug}', 'App\Http\Controllers\Client\SubscriptionPlansVendorController@updateSubscriptionPlanOnRequest')->name('subscription.plan.updateOnRequest.vendor');

        Route::get('vendor/subscription/plans/{id}', 'App\Http\Controllers\Client\VendorController@getSubscriptionPlans')->name('vendor.subscription.plans');
        Route::get('vendor/subscription/select/{slug}', 'App\Http\Controllers\Client\VendorSubscriptionController@selectSubscriptionPlan')->name('vendor.subscription.plan.select');
        Route::post('vendor/subscription/purchase/{id}/{slug}', 'App\Http\Controllers\Client\VendorSubscriptionController@purchaseSubscriptionPlan')->name('vendor.subscription.plan.purchase');
        Route::post('vendor/subscription/cancel/{id}/{slug}', 'App\Http\Controllers\Client\VendorSubscriptionController@cancelSubscriptionPlan')->name('vendor.subscription.plan.cancel');
        Route::get('vendor/subscription/checkActive/{id}/{slug}', 'App\Http\Controllers\Client\VendorSubscriptionController@checkActiveSubscription')->name('vendor.subscription.plan.checkActive');
        Route::any('vendor/subscriptions/filterData', 'App\Http\Controllers\Client\VendorSubscriptionController@getSubscriptionsFilterData')->name('vendor.subscriptions.filterData');
        Route::post('vendor/subscription/status/update/{slug}', 'App\Http\Controllers\Client\VendorSubscriptionController@updateSubscriptionStatus')->name('vendor.subscription.status.update');

        Route::post('vendor/update_all', 'App\Http\Controllers\Client\VendorController@updateActions')->name('vendor.updateall');

        Route::post('subscription/payment/stripe', 'App\Http\Controllers\Client\StripeGatewayController@subscriptionPaymentViaStripe')->name('subscription.payment.stripe');
        Route::post('subscription/payment/flutterwave', 'App\Http\Controllers\Client\FlutterwaveController@createHash')->name('vendor.subscription.payment');

        // Vendor Payout via gateway
        Route::get('verify/oauth/token/stripe', 'App\Http\Controllers\Client\StripeGatewayController@verifyOAuthToken')->name('verify.oauth.token.stripe');
        // Route::get('create/custom/connected-account/stripe/{vendor_id}', 'App\Http\Controllers\Client\StripeGatewayController@createCustomConnectedAccount')->name('create.custom.connected-account.stripe');
        Route::post('vendor/payout/stripe', 'App\Http\Controllers\Client\StripeGatewayController@vendorPayoutViaStripe')->name('vendor.payout.stripe');
        Route::post('vendor/payout/account/create/pagarme', 'App\Http\Controllers\Client\PagarmeController@createVendorPayoutAccount')->name('vendor.payout.account.create.pagarme');

        Route::get('/admin/signup', 'App\Http\Controllers\Client\AdminSignUpController@index')->name('admin.signup');
        Route::post('save_fcm_token', 'App\Http\Controllers\Client\UserController@save_fcm')->name('client.save_fcm');

        // pickup & delivery
        Route::group(['prefix' => 'vendor/dispatcher'], function () {
            Route::post('updateCreateVendorInDispatch', 'App\Http\Controllers\Client\VendorController@updateCreateVendorInDispatch')->name('update.Create.Vendor.In.Dispatch');
            Route::post('updateCreateVendorInDispatchOnDemand', 'App\Http\Controllers\Client\VendorController@updateCreateVendorInDispatchOnDemand')->name('update.Create.Vendor.In.Dispatch.OnDemand');
            Route::post('updateCreateVendorInDispatchLaundry', 'App\Http\Controllers\Client\VendorController@updateCreateVendorInDispatchLaundry')->name('update.Create.Vendor.In.Dispatch.Laundry');
            Route::post('updateCreateVendorInDispatchAppointment', 'App\Http\Controllers\Client\VendorController@updateCreateVendorInDispatchAppointment')->name('update.Create.Vendor.In.Dispatch.Appointment');
        });


        Route::get('reports/productperformance', 'App\Http\Controllers\Client\ReportController@productPerformance')->name('report.productperformance');
        Route::post('reports/searchproduct', 'App\Http\Controllers\Client\ReportController@getOrdersListAjax')->name('report.searchproduct');
        Route::post('reports/productreport', 'App\Http\Controllers\Client\ReportController@getProductReportAjax')->name('report.loadproductreport');

        Route::resource('campaign', 'App\Http\Controllers\Client\CampaignController');
        Route::get('campaign-push-option', 'App\Http\Controllers\Client\CampaignController@GetPushOptions')->name('campaign.pushoptions');
        //Route::get('test-notification', 'App\Http\Controllers\Client\CampaignController@testnotification');
        // Route::post('celebrity/changeStatus', 'App\Http\Controllers\Client\CelebrityController@changeStatus')->name('celebrity.changeStatus');
        // Route::post('celebrity/getBrands', 'App\Http\Controllers\Client\CelebrityController@getBrandList')->name('celebrity.getBrands');

        Route::get('notification', 'App\Http\Controllers\Client\UserController@customNotification')->name('customer.notification');
        Route::post('sendnotification', 'App\Http\Controllers\Client\UserController@sendNotification')->name('send.notification');
        Route::get('/review/delect/{id}', 'App\Http\Controllers\Client\ReviewController@destroy')->name('review.delete');
        Route::resource('review', 'App\Http\Controllers\Client\ReviewController');
        Route::get('/get-vendor-rating/{id}', 'App\Http\Controllers\Client\ReviewController@getVendorRating')->name('get-vendor-rating-details');
        Route::post('/update-vendor-review', 'App\Http\Controllers\Client\ReviewController@update_vendor_rating')->name('update-vendor-review');
        // Cancel order requests routes
        Route::get('cancel-order/requests', 'App\Http\Controllers\Client\OrderCancelRequestsController@index')->name('cancel-order.requests');
        Route::get('cancel-order/requests/filter', 'App\Http\Controllers\Client\OrderCancelRequestsController@filter')->name('cancel-order.requests.filter');
        Route::post('cancel-order/request/status/update', 'App\Http\Controllers\Client\OrderCancelRequestsController@updateStatus')->name('cancel-order.request.status.update');


        Route::get('return/dispatcher_requests', 'App\Http\Controllers\Client\RentalProductDispatchReturnController@index')->name('return.dispatcher.form');

        /**Chat resourses */
        //Route::resource('chat', 'App\Http\Controllers\Client\ChatController');
        //Route::get('chat/user/{room_id?}', 'App\Http\Controllers\Client\ChatController@index')->name("chat.index");
        Route::get('chat/vendorUser/{room_id?}', 'App\Http\Controllers\Client\ChatController@VendorUserChat')->name("chat.VendorUserChat");
        Route::post('chat/startChat', 'App\Http\Controllers\Client\ChatController@startChat')->name('chat.startChat');
        Route::get('chat/vendor/{room_id?}', 'App\Http\Controllers\Client\ChatController@UserVendorChat')->name("chat.UserVendorChat");
        Route::post('chat/joinChatRoom', 'App\Http\Controllers\Client\ChatController@JoinRoom')->name('chat.joinChatRoom');
        Route::post('chat/sendMessage', 'App\Http\Controllers\Client\ChatController@sendMessage')->name('chat.sendMessage');
        Route::get('chat/agentUser/{room_id?}', 'App\Http\Controllers\Client\ChatController@userAgentChatRoom')->name("chat.userAgentChatRoom");

        Route::post('chat/fetchOrderDetail', 'App\Http\Controllers\Client\ChatController@fetchOrderDetail')->name('chat.fetchOrderDetail');
        //static dropoff edit
        Route::get('static-dropoff/index', 'App\Http\Controllers\Client\StaticDropoffController@index')->name('static-dropoff.index');
        Route::post('static-dropoff/save', 'App\Http\Controllers\Client\StaticDropoffController@store')->name('static-dropoff.create');
        Route::get('static-dropoff/edit', 'App\Http\Controllers\Client\StaticDropoffController@edit')->name('static-dropoff.edit');
        Route::delete('static-dropoff/destroy/{id}', 'App\Http\Controllers\Client\StaticDropoffController@delete')->name('static-dropoff.destroy');



        Route::post('facilty/store', 'App\Http\Controllers\Client\FaciltyController@store')->name('facilty.store');
        Route::post('facilty/update', 'App\Http\Controllers\Client\FaciltyController@update')->name('facilty.update');
        Route::get('facilty/edit', 'App\Http\Controllers\Client\FaciltyController@show')->name('facilty.edit');
        Route::post('facilty/delete', 'App\Http\Controllers\Client\FaciltyController@destroy')->name('facilty.delete');

        // Service Area for Banners Routes
        Route::post('banner/serviceArea', 'App\Http\Controllers\Client\ServiceAreaForBannerController@store')->name('banner.serviceArea');
        Route::post('banner/editArea/{id}', 'App\Http\Controllers\Client\ServiceAreaForBannerController@edit')->name('banner.serviceArea.edit');
        Route::post('banner/updateArea/{id}', 'App\Http\Controllers\Client\ServiceAreaForBannerController@update');
        Route::post('banner/deleteArea/{id}', 'App\Http\Controllers\Client\ServiceAreaForBannerController@destroy')->name('banner.serviceArea.delete');
        Route::post('banner/draw-circle-with-radius', 'App\Http\Controllers\Client\ServiceAreaForBannerController@drawCircleWithRadius')->name('banner.draw.circle.with.radius');

        // vendor section route
        Route::post('vsection/store', 'App\Http\Controllers\Client\VendorSectionController@store')->name('vsection.store');
        Route::post('vsection/deleteSection/{sid}', 'App\Http\Controllers\Client\VendorSectionController@destroy')->name('vsection.delete');
        Route::get('vsection/show/{sid}', 'App\Http\Controllers\Client\VendorSectionController@show')->name('vsection.edit');
        Route::post('vsection/update', 'App\Http\Controllers\Client\VendorSectionController@update')->name('vsection.update');


        // booking route
        Route::post('booking/addBlockSlot', 'App\Http\Controllers\Client\Booking\ProductBookingController@addBlockSlot')->name('product-booking.addBlockSlot');   # update all product actions
        Route::get('booking/deleteSlot/{id}', 'App\Http\Controllers\Client\Booking\ProductBookingController@deleteSlot')->name('product-booking.deleteSlot');   # update all product actions
        Route::post('booking/updateBlockSlot', 'App\Http\Controllers\Client\Booking\ProductBookingController@updateBlockSlot')->name('product-booking.updateBlockSlot');   # update all product actions


        // rental product
        Route::post('rentalVariantRow', 'App\Http\Controllers\Client\RentalProductController@getRow')->name('rental-product.variant_row');   # update all product actions
        Route::post('updateProductVariantSet', 'App\Http\Controllers\Client\RentalProductController@updateProductVariantSet')->name('rental-product.updateProductVariantSet');   # update all product actions
        Route::get('getScheduleTableData', 'App\Http\Controllers\Client\RentalProductController@getScheduleTableData')->name('rental-product.getScheduleTableData');   # update all product actions
        Route::get('getScheduleTableBlockedData', 'App\Http\Controllers\Client\RentalProductController@getScheduleTableBlockedData')->name('rental-product.getScheduleTableBlockedData');   # update all product actions

        // vendor cities for home page by harbans :)
        Route::get('vendor_city/index', 'App\Http\Controllers\Client\VendorCitiesController@index')->name("vendor_city.index");
        Route::post('vendor_city/store', 'App\Http\Controllers\Client\VendorCitiesController@store')->name('vendor_city.store');
        Route::get('vendor_city/show/{id?}', 'App\Http\Controllers\Client\VendorCitiesController@show')->name("vendor_city.show");
        Route::post('vendor_city/update', 'App\Http\Controllers\Client\VendorCitiesController@update')->name("vendor_city.update");
        Route::get('vendor_city/destroy/{id}', 'App\Http\Controllers\Client\VendorCitiesController@destroy')->name('vendor_city.destroy');

        // vendor multi banner for t6 :)
        Route::post('vendor_banner/store', 'App\Http\Controllers\Client\VendorMultiBannerController@store')->name("vendor_banner.store");
        Route::get('vendor_banner/destroy/{id}', 'App\Http\Controllers\Client\VendorMultiBannerController@destroy')->name("vendor_banner.destroy");

        /** Refer and earn  */
        Route::resource('tier', 'App\Http\Controllers\Client\TierController');

        Route::prefix('influencer-user')->group(function () {
            Route::name('influencer-user.')->group(function () {
                Route::resource('influencer-user', 'App\Http\Controllers\Client\InfluencerUserController');
                Route::get('getUploadedData', 'App\Http\Controllers\Client\InfluencerUserController@getUploadedData')->name('getUploadedData');
                Route::get('getkycData', 'App\Http\Controllers\Client\InfluencerUserController@getkycData')->name('getkycData');
                Route::post('approveReject', 'App\Http\Controllers\Client\InfluencerUserController@approveReject')->name('approveReject');
               
            });
        });
        Route::prefix('influencer-refer-earn')->group(function () {
            
            
            Route::name('influencer-refer-earn.')->group(function () {
                Route::get('index', 'App\Http\Controllers\Client\InfluencerReferAndEarnController@index')->name('index');
                Route::get('create', 'App\Http\Controllers\Client\InfluencerReferAndEarnController@create')->name('create');
                Route::get('edit/{id}', 'App\Http\Controllers\Client\InfluencerReferAndEarnController@edit')->name('edit');
                Route::post('store', 'App\Http\Controllers\Client\InfluencerReferAndEarnController@store')->name('store');
                Route::post('update', 'App\Http\Controllers\Client\InfluencerReferAndEarnController@update')->name('update');
                Route::get('list', 'App\Http\Controllers\Client\InfluencerReferAndEarnController@userList')->name('list');
                Route::post('update-user-commision', 'App\Http\Controllers\Client\InfluencerReferAndEarnController@updateUserCommision')->name('update-user-commision');
                Route::get('editInfluencerUser', 'App\Http\Controllers\Client\InfluencerReferAndEarnController@editInfluencerUser')->name('editInfluencerUser');
            });
            Route::prefix('attribute')->group(function () {
                Route::name('attribute-influencer-refer-earn.')->group(function () {
                    Route::get('create', 'App\Http\Controllers\Client\InfluencerAttributeController@create')->name('create');
                    Route::get('edit/{id}', 'App\Http\Controllers\Client\InfluencerAttributeController@edit')->name('edit');
                    Route::post('store', 'App\Http\Controllers\Client\InfluencerAttributeController@store')->name('store');
                    Route::put('update/{id}', 'App\Http\Controllers\Client\InfluencerAttributeController@update')->name('update');
                    Route::delete('delete/{id}', 'App\Http\Controllers\Client\InfluencerAttributeController@delete')->name('delete');
                });
            });
        });

        /**  Hubspot Create a contact.
         *
         */
        Route::post('/hubspot/create-contact', 'App\Http\Controllers\Hubspot\HubspotApiController@create');
        /** end */
        // long term Serive by harbans :)
        Route::post('long_term_service/store',             'Client\LongTermServiceController@store')->name("long_term_service.store");
        Route::get('long_term_service/index/{vendor_id}',  'Client\LongTermServiceController@index')->name("long_term_service.index");
        Route::get('long_term_service/edit/{id}',          'Client\LongTermServiceController@edit')->name('long_term_service.edit');
        Route::get('long_term_service/delete/{id}',        'Client\LongTermServiceController@destroy')->name("long_term_service.destroy");


        /***
         *  Mtn momo payment gateway configation
         */

        Route::post('mtn-mom-api-key', 'App\Http\Controllers\Client\PaymentOptionController@MtnmomoApiKey')->name('payoption.mtn_momo_api_key');

        Route::post('long_term_service/updateBooking',     'Client\LongTermServiceController@updateBooking')->name("long_term_service.updateBooking");

        /**
         * Gift Card.
         */
        Route::get('gitcart',         'Client\GiftCard\GiftcardController@index')->name("giftCart.index");
        Route::post('gitcart/store',   'Client\GiftCard\GiftcardController@store')->name("giftCart.store");
        Route::get('gitcart/show/{id}',   'Client\GiftCard\GiftcardController@edit')->name("giftCart.show");
        Route::post('gitcart/update/{id}',   'Client\GiftCard\GiftcardController@update')->name("giftCart.update");
        Route::get('gitcart/delete/{id}',   'Client\GiftCard\GiftcardController@destroy')->name("giftCart.destroy");

        Route::get('account/redeemedcard', [GiftcardController::class, 'redeemedCard'])->name('account.redeemedcard');
        Route::get('giftcard/list/filter', [GiftcardController::class, 'filter'])->name('gift.card.list.filter');

        Route::get('account/usersubscriptions', [SubscriptionPlansUserController::class, 'userSubscriptionReport'])->name('account.userSubscription');
        Route::get('usersubscriptions/list/filter', [SubscriptionPlansUserController::class, 'subscriptionfilter'])->name('subscription.list.filter');

    });
});


Route::get('/search11', [SearchController::class, 'search']);

Route::group(['middleware' => 'auth:client', 'prefix' => '/admin'], function () {
    Route::get('/', 'App\Http\Controllers\Client\DashBoardController@index')->name('home');
    Route::get('{first}/{second}/{third}', 'App\Http\Controllers\Client\RoutingController@thirdLevel')->name('third');
    Route::get('{first}/{second}', 'App\Http\Controllers\Client\RoutingController@secondLevel')->name('second');
    Route::get('{any}', 'App\Http\Controllers\Client\RoutingController@root')->name('any');
});
