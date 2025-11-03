<?php
use App\Http\Controllers\Api\v1\AuthController;
use App\Http\Controllers\Api\v1\SocialController;
use App\Http\Controllers\Api\v1\ProductController;

Route::group(['prefix' => 'v1', 'middleware' => ['ApiLocalization']], function () {

    Route::post('dispatcher/check-order-keys', 'App\Http\Controllers\Api\v1\BaseController@checkOrderPanelKeys')->middleware('ConnectDbFromDispatcher');

    Route::any('category-product-sync-dispatcher', 'App\Http\Controllers\Api\v1\DispatcherController@categoryProductSyncDispatcher')->middleware('ConnectDbFromDispatcher');

    Route::post('check-order-keys', 'App\Http\Controllers\Api\v1\BaseController@checkOrderPanelKeys')->middleware('ConnectDbFromInventory');

    Route::post('vendor-sync-inventory', 'App\Http\Controllers\Api\v1\VendorController@vendorSyncInventory')->middleware('ConnectDbFromInventory');

    Route::group(['middleware' => ['ConnectDbFromInventory']], function () { //inventory
        Route::group(['prefix' => 'inventory'], function () {
            Route::post('getUnAssignedOrderCategory', 'App\Http\Controllers\Api\v1\InventoryController@getUnAssignedOrderCategory');
            Route::post('getOrderVendorById', 'App\Http\Controllers\Api\v1\InventoryController@getOrderVendorById');
            Route::post('getOrderVendors', 'App\Http\Controllers\Api\v1\InventoryController@getOrderVendors');
            Route::post('getOrderCategories', 'App\Http\Controllers\Api\v1\InventoryController@getOrderCategories');
            Route::post('getOrderVendorCategories', 'App\Http\Controllers\Api\v1\InventoryController@getOrderVendorCategories');
            Route::post('syncVendorCategoryProducts', 'App\Http\Controllers\Api\v1\InventoryController@syncVendorCategoryProducts');
            Route::post('updateRoyoProductQuantity', 'App\Http\Controllers\Api\v1\InventoryController@updateRoyoProductQuantity');
            Route::post('getOrderProductBySku', 'App\Http\Controllers\Api\v1\InventoryController@getOrderProductBySku');
            Route::post('deleteOrderProductBySku', 'App\Http\Controllers\Api\v1\InventoryController@deleteOrderProductBySku');
            Route::post('needSyncWithOrder', 'App\Http\Controllers\Api\v1\InventoryController@needSyncWithOrder');
            Route::post('getOrderCategoryById', 'App\Http\Controllers\Api\v1\InventoryController@getOrderCategoryById');
            Route::post('getSyncStoreOrderProductIds', 'App\Http\Controllers\Api\v1\InventoryController@getSyncStoreOrderProductIds');
        });
    });

    



    Route::group(['middleware' => ['dbCheck', 'checkAuth']], function () { //apilogger

        Route::get('static-dropoff-locations', 'App\Http\Controllers\Api\v1\AddressController@staticDropoffLocations');

        Route::group(['prefix' => 'estimation'], function () {

            Route::get('get-product-estimation-with-addons', 'App\Http\Controllers\Api\v1\ProductEstimationController@getProductEstimationWithAddons');

            Route::post('add-estimated-products-in-cart', 'App\Http\Controllers\Api\v1\ProductEstimationController@addEstimatedProductInCart');

            Route::post('remove-products-from-estimated-cart', 'App\Http\Controllers\Api\v1\ProductEstimationController@removeProductFromEstimatedCart');
            Route::post('remove-addons-from-estimated-cart', 'App\Http\Controllers\Api\v1\ProductEstimationController@removeAddonsFromEstimatedCart');

            Route::post('get-estimation', 'App\Http\Controllers\Api\v1\ProductEstimationController@getEstimation');
            Route::post('assign-order-qrcode', 'App\Http\Controllers\Api\v1\ProductEstimationController@assingQrcode');

            Route::post('transfer-estimated-cart-products-to-real-cart', 'App\Http\Controllers\Api\v1\ProductEstimationController@transferEstimatedCartProductsToRealCart');
        });


        Route::post('sendTestMail', 'App\Http\Controllers\Api\v1\BaseController@sendTestMail');

        Route::get('user/registration/document', 'App\Http\Controllers\Api\v1\HomeController@UserRegistrationDocument');

        Route::post('cart/add', 'App\Http\Controllers\Api\v1\CartController@add');
        Route::post('checkProductAvailibility', 'App\Http\Controllers\Api\v1\RentalProductController@checkProductAvailibility');
        Route::get('cart/list', 'App\Http\Controllers\Api\v1\CartController@index');
        Route::post('upload/prescriptions', 'App\Http\Controllers\Api\v1\CartController@uploadPrescriptions');
        Route::post('delete/prescriptions', 'App\Http\Controllers\Api\v1\CartController@deleteProductPrescription');
        Route::post('mfc/stk/push', 'App\Http\Controllers\Api\v1\CartController@stkPushRequest');
        Route::post('vendor/slots', 'App\Http\Controllers\Api\v1\CartController@checkScheduleSlots');
        Route::get('vendor/dropoffslots', 'App\Http\Controllers\Api\v1\CartController@checkScheduleDropoffSlots'); // Added By Ovi  // To Get Drop Off Slots
        Route::post('homepage', 'App\Http\Controllers\Api\v1\HomeController@homepage');
        Route::post('get/subcategory/vendor', 'App\Http\Controllers\Api\v1\HomeController@getSubcategoryVendor');
        Route::get('get/edited-orders', 'App\Http\Controllers\Api\v1\HomeController@getEditedOrders');
        Route::get('product/{id}', 'App\Http\Controllers\Api\v1\ProductController@productById');
        Route::post('getShippingProductDeliverySlots', 'App\Http\Controllers\Api\v1\ProductController@getShippingProductDeliverySlots');
        Route::post('getProductDeliverySlotsInterval', 'App\Http\Controllers\Api\v1\ProductController@getProductDeliverySlotsInterval');
        Route::POST('checkProductAvailibility', 'App\Http\Controllers\Api\v1\ProductController@checkProductAvailibility');
        Route::get('getAllProductTags', 'App\Http\Controllers\Api\v1\ProductController@getAllProductTags');
        Route::post('get-products', 'App\Http\Controllers\Api\v1\ProductController@productList');
        Route::get('products_faq/{id}', 'App\Http\Controllers\Api\v1\ProductController@getProductFaq');
        Route::get('cms/page/list', 'App\Http\Controllers\Api\v1\CMSPageController@getPageList');
        Route::get('brand/{id?}', 'App\Http\Controllers\Api\v1\BrandController@productsByBrand');
        Route::get('category/{id?}', 'App\Http\Controllers\Api\v1\CategoryController@categoryData');
        // get Category kyc document
        Route::post('category_kyc_document', 'App\Http\Controllers\Api\v1\CategoryController@getcategoryKycDocument');
        Route::post('submit_category_kyc', 'App\Http\Controllers\Api\v1\CartController@updateCartCategoryKyc');

        Route::post('search/{type}/{id?}', 'App\Http\Controllers\Api\v1\HomeController@globalSearch');
        Route::post('cms/page/detail', 'App\Http\Controllers\Api\v1\CMSPageController@getPageDetail');
        Route::post('brand/filters/{id?}', 'App\Http\Controllers\Api\v1\BrandController@brandFilters');
        Route::get('celebrity/{all?}', 'App\Http\Controllers\Api\v1\CelebrityController@celebrityList');
        Route::post('category/filters/{id?}', 'App\Http\Controllers\Api\v1\CategoryController@categoryFilters');
        Route::get('celebrityProducts/{id?}', 'App\Http\Controllers\Api\v1\CelebrityController@celebrityProducts');
        Route::post('celebrity/filters/{id?}', 'App\Http\Controllers\Api\v1\CelebrityController@celebrityFilters');
        Route::get('vendor/all', 'App\Http\Controllers\Api\v1\VendorController@viewAll');
        Route::get('vendor/{id?}', 'App\Http\Controllers\Api\v1\VendorController@productsByVendor');
        Route::get('vendor-optimize/{id?}', 'App\Http\Controllers\Api\v1\VendorController@productsByVendorOptimize');
        Route::get('vendor-optimize-filters/{id?}', 'App\Http\Controllers\Api\v1\VendorController@productsByVendorOptimizeFilterList');
        Route::post('vendor/filters/{id?}', 'App\Http\Controllers\Api\v1\VendorController@vendorFilters');
        Route::post('vendor/category/list', 'App\Http\Controllers\Api\v1\VendorController@postVendorCategoryList');
        Route::post('vendor/vendorProductsFilter', 'App\Http\Controllers\Api\v1\VendorController@vendorProductsFilter');
        Route::post('vendor/vendorProductsFilterOptimize', 'App\Http\Controllers\Api\v1\VendorController@vendorProductsFilterOptimize');
        // Route::post('vendor/category/list', 'App\Http\Controllers\Api\v1\VendorController@postVendorCategoryList');
        Route::get('vendor/{slug1}/{slug2}', 'App\Http\Controllers\Api\v1\VendorController@vendorCategoryProducts');
        // Route::get('vendor/category/productsFilter/{slug1}/{slug2}', 'App\Http\Controllers\Api\v1\VendorController@vendorCategoryProductsFilter');
        Route::post('vendor/register', 'App\Http\Controllers\Api\v1\VendorController@postVendorRegister');
        Route::post('driver/register', 'App\Http\Controllers\Api\v1\AuthController@driverSignup');
        Route::post('checkIsolateSingleVendor', 'App\Http\Controllers\Api\v1\CartController@checkIsolateSingleVendor');
        Route::post('productByVariant/{id}', 'App\Http\Controllers\Api\v1\ProductController@getVariantData')->name('productVariant');
        Route::post('contact-us', 'App\Http\Controllers\Api\v1\HomeController@contactUs');

        Route::post('upload-image-pickup', 'App\Http\Controllers\Api\v1\PickupDeliveryController@uploadImagePickup');  ////// upload image while pickup delivery

        //Bidding Controller
        Route::post('upload/bid/prescriptions',    'App\Http\Controllers\Api\v1\BiddingController@uploadBiddingPrescription');
        Route::get('get/vendor/bid/prescriptions', 'App\Http\Controllers\Api\v1\BiddingController@getVendorPrescription');
        Route::get('get/user/bid/prescriptions',   'App\Http\Controllers\Api\v1\BiddingController@getUserPrescription');
        Route::post('delete/bid/prescriptions',     'App\Http\Controllers\Api\v1\BiddingController@deleteProductPrescription');
        Route::post('get/vendor/product/search',   'App\Http\Controllers\Api\v1\BiddingController@search');


        Route::post('cart/product/lastAdded', 'App\Http\Controllers\Api\v1\CartController@getLastAddedProductVariant');
        Route::post('cart/product/variant/different-addons', 'App\Http\Controllers\Api\v1\CartController@getProductVariantWithDifferentAddons');

        Route::post('promo-code-open/list', 'App\Http\Controllers\Api\v1\PickupDeliveryController@postPromoCodeListOpen');
        Route::post('order/after/payment', 'App\Http\Controllers\@after_app_payment');
        //Passbase Store
        Route::post('passbase/store', 'App\Http\Controllers\Api\v1\PassbaseController@storeAuthkey');

        Route::post('order-tracking', 'App\Http\Controllers\Api\v1\OrderController@OrderTracking');

        Route::post('upload-cart-file', 'App\Http\Controllers\Api\v1\CartController@uploadOrderFile'); 
        Route::get('remove-cart-file', 'App\Http\Controllers\Api\v1\CartController@RemoveOrderFile'); 
        // get slot from dispatcher
        Route::post('getslotsFormDispatcher', 'App\Http\Controllers\Api\v1\AppointmentController@getSlotFromDispatchDemand');
        // get GerenalSlot slot from dispatcher
        Route::get('getDispatcherGerenalSlot', 'App\Http\Controllers\Api\v1\DispatcherController@getDispatcherGerenalSlot');
    });

    Route::group(['middleware' => ['dbCheck', 'systemAuth']], function () { //apilogger
        Route::get('cart/empty', 'App\Http\Controllers\Api\v1\CartController@emptyCart');
        Route::get('coupons/{id?}', 'App\Http\Controllers\Api\v1\CouponController@list');
        Route::post('cart/remove', 'App\Http\Controllers\Api\v1\CartController@removeItem');
        Route::get('cart/totalItems', 'App\Http\Controllers\Api\v1\CartController@getItemCount');
        Route::post('cart/updateQuantity', 'App\Http\Controllers\Api\v1\CartController@updateQuantity');
        Route::post('promo-code/list', 'App\Http\Controllers\Api\v1\PromoCodeController@postPromoCodeList');
        Route::post('promo-code/verify', 'App\Http\Controllers\Api\v1\PromoCodeController@postVerifyPromoCode');
        Route::post('promo-code/remove', 'App\Http\Controllers\Api\v1\PromoCodeController@postRemovePromoCode');
        Route::post('promo-code/validate_promo_code', 'App\Http\Controllers\Api\v1\PromoCodeController@validate_promo_code');
        Route::post('promo-code/vendor_promo_code', 'App\Http\Controllers\Api\v1\PromoCodeController@vendorPromoCodeList');
        Route::post('cart/product-schedule/update', 'App\Http\Controllers\Api\v1\CartController@updateProductSchedule');
        Route::post('cart/productfaq/update', 'App\Http\Controllers\Api\v1\CartController@updateCartProductFaq');
        Route::post('dropoff-location', 'App\Http\Controllers\Api\v1\StaticDropoffController@getStaticLocation');

        Route::post('cart/updateCartCheckedStatus', 'App\Http\Controllers\Api\v1\CartController@updateCartCheckedStatus');
    });
    Route::group(['middleware' => ['dbCheck']], function () {
        Route::post('header', 'App\Http\Controllers\Api\v1\HomeController@headerContent');
    });
});
