<?php
use App\Http\Controllers\Api\v1\AuthController;
use App\Http\Controllers\Api\v1\SocialController;
use App\Http\Controllers\Api\v1\ProductController;

Route::group(['prefix' => 'v1/auth', 'middleware' => ['ApiLocalization']], function () {
    Route::get('country-list', [AuthController::class, 'countries']);

    // Route::group(['middleware' => ['dbCheck', 'AppAuth']], function () {
    Route::group(['middleware' => ['AppAuth']], function () {
        Route::get('logout', [AuthController::class, 'logout']);
        Route::post('sendToken', [AuthController::class, 'sendToken']);
        Route::post('verifyAccount', [AuthController::class, 'verifyToken']);
        Route::get('deleteUser', [AuthController::class, 'deleteUser']);
    });

    // Route::group(['middleware' => ['dbCheck']], function () {
        Route::post('login', [AuthController::class, 'login']);
        Route::post('loginViaUsername', [AuthController::class, 'loginViaUsername']);
        Route::post('verify/phoneLoginOtp', [AuthController::class, 'verifyPhoneLoginOtp']);
        Route::post('register', [AuthController::class, 'signup']);
        Route::post('resetPassword', [AuthController::class, 'resetPassword']);
        Route::post('forgotPassword', [AuthController::class, 'forgotPassword']);
        Route::post('vendor-login', [AuthController::class, 'vendorlogin']);
    // });
});


Route::group(['prefix' => 'v1', 'middleware' => ['ApiLocalization']], function () {

    Route::group(['middleware' => ['dbCheck']], function() {

        Route::post('social/info', 'App\Http\Controllers\Api\v1\SocialController@getKeys');
        Route::post('social/login/{driver}', 'App\Http\Controllers\Api\v1\SocialController@login');
        Route::post('get_product_price_from_dispatcher',   'App\Http\Controllers\Api\v1\ProductController@getFreeLincerFromDispatcher');
    });
    // Route::group(['middleware' => ['dbCheck', 'AppAuth']], function() {
    Route::group(['middleware' => ['AppAuth']], function() {

        /**Chat resourses */
        //Route::resource('chat', 'Client\ChatController');
        Route::get('chat/all/{room_id?}', 'App\Http\Controllers\Api\v1\ChatController@index');
        Route::get('chat/user/{room_id?}', 'App\Http\Controllers\Api\v1\ChatController@VendorUserChat');
        Route::post('chat/startChat',      'App\Http\Controllers\Api\v1\ChatController@startChat');
        Route::get('chat/vendor/{room_id?}', 'App\Http\Controllers\Api\v1\ChatController@UservendorChat');
        Route::post('chat/joinChatRoom', 'App\Http\Controllers\Api\v1\ChatController@JoinRoom');
        Route::post('chat/sendMessage', 'App\Http\Controllers\Api\v1\ChatController@sendMessage');

        Route::post('chat/fetchOrderDetail', 'App\Http\Controllers\Api\v1\ChatController@fetchOrderDetail');
        Route::post('chat/userVendorChatRoom', 'App\Http\Controllers\Api\v1\ChatController@userVendorChatRoom');
        Route::post('chat/vendorUserChatRoom', 'App\Http\Controllers\Api\v1\ChatController@vendorUserChatRoom');
        Route::post('chat/userAgentChatRoom', 'App\Http\Controllers\Api\v1\ChatController@userAgentChatRoom');
        Route::post('chat/sendNotificationToUser', 'App\Http\Controllers\Api\v1\ChatController@sendNotificationToUser');
        Route::get('chat/s3-sign', 'App\Http\Controllers\Api\v1\ChatController@signAws');

       // Route::post('category-product-sync-dispatcher', 'App\Http\Controllers\Api\v1\DispatcherController@categoryProductSyncDispatcher')->middleware('ConnectDbFromDispatcher');
        Route::post('get-order-panel-detail', 'App\Http\Controllers\Api\v1\BaseController@getPanelDetail')->middleware('ConnectDbFromDispatcher');


        Route::get('profile', 'App\Http\Controllers\Api\v1\ProfileController@profile');
        Route::get('getProfile', 'App\Http\Controllers\Api\v1\ProfileController@getProfile');
        Route::post('get/agents', 'App\Http\Controllers\Api\v1\PickupDeliveryController@getAgents');
        Route::get('account', 'App\Http\Controllers\Api\v1\ProfileController@account');
        Route::get('orders', 'App\Http\Controllers\Api\v1\OrderController@getOrdersList');
        Route::get('RejectedOrderProduct', 'App\Http\Controllers\Api\v1\OrderController@getRejectedOrdersList');
        Route::post('orders/tip-after-order', 'App\Http\Controllers\Api\v1\OrderController@tipAfterOrder');
        Route::get('wishlists', 'App\Http\Controllers\Api\v1\ProfileController@wishlists');
        Route::get('newsLetter', 'App\Http\Controllers\Api\v1\ProfileController@newsLetter');
        Route::get('mystore', 'App\Http\Controllers\Api\v1\StoreController@getMyStoreDetails');
        Route::get('my_pending_orders', 'App\Http\Controllers\Api\v1\StoreController@my_pending_orders');
        Route::post('place/order', 'App\Http\Controllers\Api\v1\OrderController@postPlaceOrder');
        Route::post('update/image', 'App\Http\Controllers\Api\v1\ProfileController@updateAvatar');
        Route::post('user/getAddress', 'App\Http\Controllers\Api\v1\ProfileController@getAddress');
        Route::post('order-detail', 'App\Http\Controllers\Api\v1\OrderController@postOrderDetail');
        Route::post('order-update', 'App\Http\Controllers\Api\v1\OrderController@orderUpdate');

        Route::post('order-ride-bid-details', 'App\Http\Controllers\Api\v1\PickupDeliveryController@getBidsRelatedToOrderRide');
        Route::post('accept-ride-bid', 'App\Http\Controllers\Api\v1\PickupDeliveryController@acceptBidsRelatedToOrderRide');
        Route::post('decline-ride-bid', 'App\Http\Controllers\Api\v1\PickupDeliveryController@declineBidsRelatedToOrderRide');

        Route::post('create-payment-intent', 'App\Http\Controllers\Api\v1\PaymentResourceController@createPaymentIntent');
        Route::post('confirm-payment-intent', 'App\Http\Controllers\Api\v1\PaymentResourceController@confirmPaymentIntent');

        Route::post('update/profile', 'App\Http\Controllers\Api\v1\ProfileController@updateProfile');
        Route::get('myWallet', 'App\Http\Controllers\Api\v1\WalletController@getFindMyWalletDetails');
        Route::post('myWallet/credit', 'App\Http\Controllers\Api\v1\WalletController@creditMyWallet');
        Route::post('wallet/transfer/user/verify', 'App\Http\Controllers\Api\v1\WalletController@walletTransferUserVerify');
	    Route::post('wallet/transfer/confirm', 'App\Http\Controllers\Api\v1\WalletController@walletTransferConfirm');
        Route::post('store/revenue', 'App\Http\Controllers\Api\v1\StoreController@getMyStoreRevenueDetails');
        Route::post('changePassword', 'App\Http\Controllers\Api\v1\ProfileController@changePassword');
        Route::get('addressBook/{id?}', 'App\Http\Controllers\Api\v1\AddressController@getAddressList');
        Route::get('revenue-details', 'App\Http\Controllers\Api\v1\RevenueController@getRevenueDetails');
        Route::post('user/address/{id?}', 'App\Http\Controllers\Api\v1\AddressController@postSaveAddress');
        Route::get('delete/address/{id}', 'App\Http\Controllers\Api\v1\AddressController@postDeleteAddress');
        Route::get('wishlist/update/{pid?}', 'App\Http\Controllers\Api\v1\ProfileController@updateWishlist');
        Route::post('send/referralcode', 'App\Http\Controllers\Api\v1\ProfileController@postSendReffralCode');
        Route::get('mystore/product/list', 'App\Http\Controllers\Api\v1\StoreController@getMyStoreProductList');
        Route::get('primary/address/{id}', 'App\Http\Controllers\Api\v1\AddressController@postUpdatePrimaryAddress');
        Route::post('update/order/status', 'App\Http\Controllers\Api\v1\OrderController@postVendorOrderStatusUpdate');
        Route::get('payment/options/{page}', 'App\Http\Controllers\Api\v1\PaymentOptionController@getPaymentOptions');
        Route::get('mystore/vendors', 'App\Http\Controllers\Api\v1\StoreController@getMyStoreVendors');
        Route::get('mystore/vendor/dashboard/{id}', 'App\Http\Controllers\Api\v1\StoreController@getMyStoreVendorDashboard');
        Route::get('mystore/vendor/orders/{id}', 'App\Http\Controllers\Api\v1\StoreController@getMyStoreVendorOrders');
        Route::get('mystore/vendor/bagOrders/{qrcode?}', 'App\Http\Controllers\Api\v1\StoreController@getMyStoreVendorBagOrders');
        Route::get('mystore/vendor/clearBagOrders/{qrcode?}/{order_number?}', 'App\Http\Controllers\Api\v1\StoreController@clearBagOrders');
	    Route::post('mystore/vendor/rescheduleOrder', 'App\Http\Controllers\Api\v1\StoreController@rescheduleOrder');
        Route::post('mystore/vendor/category', 'App\Http\Controllers\Api\v1\StoreController@VendorCategory');
        Route::post('mystore/product/add', 'App\Http\Controllers\Api\v1\StoreController@addProduct');
        Route::post('mystore/product/detail', 'App\Http\Controllers\Api\v1\StoreController@productDetail');
        Route::post('mystore/product/createvariant','App\Http\Controllers\Api\v1\StoreController@makeVariantRows');
        Route::post('mystore/product/update', 'App\Http\Controllers\Api\v1\StoreController@updateProduct');
        Route::post('mystore/product/delete', 'App\Http\Controllers\Api\v1\StoreController@deleteProduct');
        Route::post('mystore/product/deletevariant', 'App\Http\Controllers\Api\v1\StoreController@deleteProductVariant');
        Route::post('mystore/product/addProductImage', 'App\Http\Controllers\Api\v1\StoreController@productImages');
        # Attribute related api
        Route::post('mystore/product/addProductAttribute', 'App\Http\Controllers\Api\v1\StoreController@addProductAttribute');
        Route::get('mystore/product/getProductAttribute', 'App\Http\Controllers\Api\v1\StoreController@getProductAttribute');
        Route::get('mystore/product/availableListOfAttribute', 'App\Http\Controllers\Api\v1\StoreController@availableListOfAttribute');
        Route::post('mystore/product/addProductWithAttribute', 'App\Http\Controllers\Api\v1\StoreController@addProductWithAttribute');

        Route::post('mystore/product/getProductImages', 'App\Http\Controllers\Api\v1\StoreController@getProductImages');
        Route::post('mystore/product/deleteimage', 'App\Http\Controllers\Api\v1\StoreController@deleteProductImage');
        Route::post('mystore/vendor/product/list', 'App\Http\Controllers\Api\v1\StoreController@getVendorProductList');
        Route::get('mystore/vendor/product-category/list/{id}', 'App\Http\Controllers\Api\v1\StoreController@getVendorProductCategoryList');
        Route::get('mystore/vendor/products-with-category/list/{id}', 'App\Http\Controllers\Api\v1\StoreController@getVendorProductsWithCategoryList');
        Route::post('mystore/product/status-update', 'App\Http\Controllers\Api\v1\StoreController@updateProductStatus');

        Route::post('vendor-dasboard-data', 'App\Http\Controllers\Api\v1\RevenueController@getDashboardDetails');
        Route::post('get-vendor-profile', 'App\Http\Controllers\Api\v1\VendorController@getVendorDetails');

        Route::post('update-vendor-profile', 'App\Http\Controllers\Api\v1\VendorController@updateVendorDetails');
        Route::post('get-vendor-transactions', 'App\Http\Controllers\Api\v1\VendorController@getVendorTransactions');
        //Route::post('get-vendor-transactions', 'App\Http\Controllers\Api\v1\VendorController@getOrdersList');

        Route::match(['get','post'],'payment/{gateway}', 'App\Http\Controllers\Api\v1\PaymentOptionController@postPayment');
      //  Route::match(['get','post'],'payment/plugnpay','App\Http\Controllers\Api\v1\PlugnpayGatewayController@beforePayment');
        
        //azulpay
        Route::match(['get','post'],'payment/azulpay','App\Http\Controllers\Api\v1\AzulPaymentController@beforePayment');
        
        //Route::get('payment/{gateway}', 'App\Http\Controllers\Api\v1\PaymentOptionController@postPayment');
        Route::post('payment/razorpay/pay/{amount}/{order}', 'App\Http\Controllers\Api\v1\RazorpayGatewayController@razorpayCompletePurchase')->name('payment.razorpayCompletePurchase');
        Route::post('payment/complete/paytab','App\Http\Controllers\Api\v1\PaytabController@completePayment');
        Route::post('payment/failed/paytab','App\Http\Controllers\Api\v1\PaytabController@failedPayment');

        Route::post('payment/sdk_complete/{gateway?}','App\Http\Controllers\Api\v1\PaymentOptionController@sdkResponsePayment');
        Route::post('payment/sdk_failed/{gateway?}','App\Http\Controllers\Api\v1\PaymentOptionController@sdkFailedPayment');

        //azulpay
        Route::match(['get','post'],'payment/azulpay','App\Http\Controllers\Api\v1\AzulPaymentController@beforePayment');
        Route::get('user/get-user-cards','App\Http\Controllers\Api\v1\ProfileController@getUserCards');
        Route::get('user/setDefaultCard','App\Http\Controllers\Api\v1\ProfileController@setDefaultCard');
        Route::get('user/deleteCard','App\Http\Controllers\Api\v1\ProfileController@deleteCard');
        
        Route::post('payment/place/order', 'App\Http\Controllers\Api\v1\PaymentOptionController@postPlaceOrder');
        Route::get('user/loyalty/info', 'App\Http\Controllers\Api\v1\LoyaltyController@index');
        Route::post('add/vendorTable/cart','App\Http\Controllers\Api\v1\CartController@addVendorTableToCart');
        Route::post('cart/schedule/update','App\Http\Controllers\Api\v1\CartController@updateSchedule');
        Route::post('repeatOrder', 'App\Http\Controllers\Api\v1\CartController@repeatOrder');
        Route::get('order/orderDetails_for_notification/{order_id}', 'App\Http\Controllers\Api\v1\OrderController@orderDetails_for_notification');
        Route::post('cart/checkSlotOrders', 'App\Http\Controllers\Api\v1\CartController@checkSlotOrders'); //Added by Surendra
        Route::post('user/editorder', 'App\Http\Controllers\Api\v1\OrderController@editOrderByUser');
	    Route::post('user/discardeditorder', 'App\Http\Controllers\Api\v1\OrderController@discardEditOrderByUser');
        Route::post('order/vendorReached', 'App\Http\Controllers\Api\v1\OrderController@sendVendorReachedLocation');

        // Rating & review
        Route::group(['prefix' => 'rating'], function () {
            Route::post('update-product-rating', 'App\Http\Controllers\Api\v1\RatingController@updateProductRating');
            Route::get('get-product-rating', 'App\Http\Controllers\Api\v1\RatingController@getProductRating');
            Route::post('update-driver-rating', 'App\Http\Controllers\Api\v1\RatingController@updateDriverRating');
            Route::get('get-driver-rating', 'App\Http\Controllers\Api\v1\RatingController@getDriverRating');
            // Route::post('driver-agent-rating', 'App\Http\Controllers\Api\v1\RatingController@driverAgentRating');
            Route::post('get-multi-driver-rating', 'App\Http\Controllers\Api\v1\RatingController@getAgentRatingQues');
        });
        Route::post('upload-file', 'App\Http\Controllers\Api\v1\RatingController@uploadFile');
         // Return order
        Route::group(['prefix' => 'return-order'], function () {
            Route::get('get-order-data-in-model', 'App\Http\Controllers\Api\v1\ReturnOrderController@getOrderDatainModel');
            Route::get('get-return-products', 'App\Http\Controllers\Api\v1\ReturnOrderController@getReturnProducts');
            Route::post('update-product-return', 'App\Http\Controllers\Api\v1\ReturnOrderController@updateProductReturn');
            Route::post('vendor-order-for-cancel', 'App\Http\Controllers\Api\v1\ReturnOrderController@vendorOrderForCancel');
        });

        // Return order
        Route::group(['prefix' => 'replace-order'], function () {
            Route::get('get-replace-order-data-in-model', 'App\Http\Controllers\Api\v1\ReturnOrderController@getReplaceOrderDataInModel');
            Route::get('get-replace-products', 'App\Http\Controllers\Api\v1\ReturnOrderController@getReplaceProducts');
            Route::post('update-product-replace', 'App\Http\Controllers\Api\v1\ReturnOrderController@updateProductReplace');
        });

        // Cancel order
        Route::group(['prefix' => 'cancel-order'], function () {
            Route::get('get-cancel-order-reason', 'App\Http\Controllers\Api\v1\CancelOrderController@getCancelOrderReason');
        });

        // pickup & delivery
        Route::group(['prefix' => 'pickup-delivery'], function () {
            Route::post('get-list-of-vehicles-old/{id}', 'App\Http\Controllers\Api\v1\PickupDeliveryController@getListOfVehicles');
            Route::post('get-list-of-vehicles/{vid}/{cid?}', 'App\Http\Controllers\Api\v1\PickupDeliveryController@productsByVendorInPickupDelivery');
            Route::post('create-order', 'App\Http\Controllers\Api\v1\PickupDeliveryController@createOrder');
            Route::post('create-order-notifications', 'App\Http\Controllers\Api\v1\PickupDeliveryController@createOrderNotification');
            Route::post('cart/updateQuantity', 'App\Http\Controllers\Api\v1\CartController@updateQuantity');
            Route::post('promo-code/list', 'App\Http\Controllers\Api\v1\PickupDeliveryController@postPromoCodeList');
            Route::post('promo-code/verify', 'App\Http\Controllers\Api\v1\PickupDeliveryController@postVerifyPromoCode');
            Route::post('promo-code/remove', 'App\Http\Controllers\Api\v1\PickupDeliveryController@postRemovePromoCode');
            Route::post('order-tracking-details', 'App\Http\Controllers\Api\v1\PickupDeliveryController@getOrderTrackingDetails');
            Route::match(['get','post'],'add-rider','App\Http\Controllers\Api\v1\PickupDeliveryController@getAllRiders');

            Route::post('edit-order', 'App\Http\Controllers\Api\v1\PickupDeliveryController@updatePickupDeliveryOrderByCustomer');
        });

        // user subscription
        Route::group(['prefix' => 'subscription'], function () {
            Route::get('plans/user', 'App\Http\Controllers\Api\v1\SubscriptionPlansUserController@getSubscriptionPlans');
            Route::post('plan/save/user/{slug?}', 'App\Http\Controllers\Api\v1\SubscriptionPlansUserController@saveSubscriptionPlan');
            Route::get('plan/edit/user/{slug}', 'App\Http\Controllers\Api\v1\SubscriptionPlansUserController@editSubscriptionPlan');
            Route::get('plan/delete/user/{slug}', 'App\Http\Controllers\Api\v1\SubscriptionPlansUserController@deleteSubscriptionPlan');
            Route::post('plan/updateStatus/user/{slug}', 'App\Http\Controllers\Api\v1\SubscriptionPlansUserController@updateSubscriptionPlanStatus');
        });
        Route::group(['prefix' => 'user/subscription'], function () {
            Route::get('plans', 'App\Http\Controllers\Api\v1\UserSubscriptionController@getSubscriptionPlans');
            Route::get('selectPlan/{slug}', 'App\Http\Controllers\Api\v1\UserSubscriptionController@selectSubscriptionPlan');
            Route::post('purchase/{slug}', 'App\Http\Controllers\Api\v1\UserSubscriptionController@purchaseSubscriptionPlan');
	        Route::post('cancel/{slug}', 'App\Http\Controllers\Api\v1\UserSubscriptionController@cancelSubscriptionPlan');
            Route::get('checkActivePlan/{slug}', 'App\Http\Controllers\Api\v1\UserSubscriptionController@checkActiveSubscriptionPlan');
        });

        // vendor subscription
        Route::group(['prefix' => 'vendor/subscription'], function () {
            Route::get('plans/{id}', 'App\Http\Controllers\Api\v1\VendorSubscriptionController@getSubscriptionPlans');
            Route::get('select/{slug}', 'App\Http\Controllers\Api\v1\VendorSubscriptionController@selectSubscriptionPlan');
            Route::post('purchase/{id}/{slug}', 'App\Http\Controllers\Api\v1\VendorSubscriptionController@purchaseSubscriptionPlan');
            Route::post('cancel/{id}/{slug}', 'App\Http\Controllers\Api\v1\VendorSubscriptionController@cancelSubscriptionPlan');
            Route::get('checkActive/{id}/{slug}', 'App\Http\Controllers\Api\v1\VendorSubscriptionController@checkActiveSubscriptionPlan');
            Route::any('filterData', 'App\Http\Controllers\Api\v1\VendorSubscriptionController@getSubscriptionsFilterData');
            Route::post('status/update/{slug}', 'App\Http\Controllers\Api\v1\VendorSubscriptionController@updateSubscriptionStatus');
        });
        Route::group(['prefix' => 'subscription'], function () {
            Route::get('plans/vendor', 'App\Http\Controllers\Api\v1\SubscriptionPlansVendorController@getSubscriptionPlans');
            Route::post('plan/save/vendor/{slug?}', 'App\Http\Controllers\Api\v1\SubscriptionPlansVendorController@saveSubscriptionPlan');
            Route::get('plan/edit/vendor/{slug}', 'App\Http\Controllers\Api\v1\SubscriptionPlansVendorController@editSubscriptionPlan');
            Route::get('plan/delete/vendor/{slug}', 'App\Http\Controllers\Api\v1\SubscriptionPlansVendorController@deleteSubscriptionPlan');
            Route::post('plan/updateStatus/vendor/{slug}', 'App\Http\Controllers\Api\v1\SubscriptionPlansVendorController@updateSubscriptionPlanStatus');
            Route::post('plan/updateOnRequest/vendor/{slug}', 'App\Http\Controllers\Api\v1\SubscriptionPlansVendorController@updateSubscriptionPlanOnRequest');
        });

        // Edit Order
        Route::group(['prefix' => 'edit-order'], function () {
            Route::post('approve/reject', 'App\Http\Controllers\Api\v1\OrderController@submitEditedOrder');
        });

        Route::post('/create-contact', 'App\Http\Controllers\Hubspot\HubspotApiController@create');

        //Bidding Controller
        Route::post('upload/bid/prescriptions',    'App\Http\Controllers\Api\v1\BiddingController@uploadBiddingPrescription');
        Route::get('get/vendor/bid/prescriptions/{vid?}', 'App\Http\Controllers\Api\v1\BiddingController@getVendorPrescription');
        Route::get('get/user/bid/prescriptions',   'App\Http\Controllers\Api\v1\BiddingController@getUserPrescription');
        Route::post('delete/bid/prescriptions',     'App\Http\Controllers\Api\v1\BiddingController@deleteProductPrescription');
        Route::get('get/vendor/product/search/{vid}/{key}',   'App\Http\Controllers\Api\v1\BiddingController@search');
        Route::get('get/user/bid/listing/{bid_id}',   'App\Http\Controllers\Api\v1\BiddingController@getbidList');
        Route::post('bid/add_bid_product_to_cart',   'App\Http\Controllers\Api\v1\BiddingController@addBidProductToCart');
        Route::post('bid/reject',   'App\Http\Controllers\Api\v1\BiddingController@bidReject');
        Route::post('bid/accept',   'App\Http\Controllers\Api\v1\BiddingController@bidAccept');
        Route::post('bid/placeBid',   'App\Http\Controllers\Api\v1\BiddingController@placeBid');


        // gift Card Order
        Route::group(['prefix' => 'giftCard'], function () {
            Route::get('list', 'App\Http\Controllers\Api\v1\GiftcardController@getGiftCard');
            Route::post('apply', 'App\Http\Controllers\Api\v1\GiftcardController@postVerifyGiftCardCode');
            Route::post('remove', 'App\Http\Controllers\Api\v1\GiftcardController@RemoveGiftCardCode');
        });
        Route::group(['prefix' => 'influencer'], function () {
            Route::get('refer-earn', 'App\Http\Controllers\Api\v1\InfluencerController@index');
            Route::get('get-influencer-form/{id}', 'App\Http\Controllers\Api\v1\InfluencerController@getInfluencerForm');
            Route::post('save-influencer-form', 'App\Http\Controllers\Api\v1\InfluencerController@save');
        });
     
        
        //-------routes for bid and ride------------------------------------
        Route::post('create/user/bid_ride_request', 'App\Http\Controllers\Api\v1\PickupDeliveryController@createBidRideRequest');
        Route::post('order-ride-bid-details', 'App\Http\Controllers\Api\v1\PickupDeliveryController@getBidsRelatedToOrderRide');
        Route::post('accept-ride-bid-request', 'App\Http\Controllers\Api\v1\PickupDeliveryController@acceptBidsRelatedToBidRideOrderRide');
        Route::post('decline-ride-bid', 'App\Http\Controllers\Api\v1\PickupDeliveryController@declineBidsRelatedToOrderRide');

        Route::group(['prefix' => 'mtn'], function () {
            Route::post('create-token', 'App\Http\Controllers\Api\v1\MtnMomoController@createToken')->name('mtn.createtoken');
            Route::get('response/{id?}', 'App\Http\Controllers\Api\v1\MtnMomoController@getResponse')->name('mtn.response');
        });
    });  
});
