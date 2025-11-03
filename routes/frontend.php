<?php
use App\Http\Controllers\Front\ProductInquiryController;
use App\Http\Controllers\BidController;
use App\Http\Controllers\Front\CartController;
use App\Http\Controllers\MargController;



Route::post('ajaxGetScheduleDateDetails', 'App\Http\Controllers\Front\CartController@ajaxGetScheduleDateDetails')->name('ajaxGetScheduleDateDetails');
Route::get('confirmation', 'App\Http\Controllers\Front\UserhomeController@confirmation')->name('confirmation');
Route::get('logs', 'App\Http\Controllers\Rap2hpoutre\LaravelLogViewer\LogViewerController@index');
Route::get('/sitemap.xml', 'App\Http\Controllers\HomeController@createSitmap')->name('sitemap.xml');
Route::get('auth/xero', 'App\Http\Controllers\Front\XeroController@index')->name('xero_auth');
Route::any('auth/callback/xero', 'App\Http\Controllers\Front\XeroController@xero_callback')->name('callback_xero');
Route::any('payment/paytab/callback', 'App\Http\Controllers\Front\PaytabController@callback')->name('payment.paytab.callback');
Route::match(['get', 'post'], 'payment/paytab/return', 'App\Http\Controllers\Front\PaytabController@returnBack')->name('payment.paytab.return');
Route::match(['get','post'],'payment/payByDataTrans','Front\DataTransController@payByDataTrans')->name('payment.payByDataTrans');
Route::get('/sync-marg', [MargController::class, 'syncmarg'])->name('sync.marg');
Route::get('/order-marg', [MargController::class, 'makeInsertOrderMargApi']);
Route::get('/debug-sentry', function () {
	echo \Hash::make('dispatcher@765');
	//throw new Exception('My first Sentry error!');
});

Route::group(['middleware' => ['domain']], function () {
	//easypay test
	Route::get('testpayment', 'App\Http\Controllers\Front\EasypaisaControllertest@testpayment')->name('testpayment');
	Route::get('response', 'App\Http\Controllers\Front\EasypaisaControllertest@response')->name('response_payment');
	Route::get('responseConf', 'App\Http\Controllers\Front\EasypaisaControllertest@responseConformation')->name('responseConformation');
	Route::any('webhook/quick-api', 'App\Http\Controllers\Front\QuickApiController@webhooks')->name('quick-api');
	Route::any('webhook/lalamove', 'App\Http\Controllers\Front\LalaMovesController@webhooks')->name('webhook');
	Route::any('webhook/ship-rocket', 'App\Http\Controllers\ShiprocketController@shiprocketWebhook')->name('webshiprocket');
	Route::any('webhook/dunzo', 'App\Http\Controllers\DunzoController@dunzoWebhook')->name('dunzoWebhook');
	Route::any('webhook/ahoy', 'App\Http\Controllers\AhoyController@ahoyWebhook')->name('ahoyWebhook');
	Route::get('webhook/user_rating', 'App\Http\Controllers\Front\UserRatingController@userRatingWebhook')->name('user_rating_webhook');

	// order dispatcher order web hooks
	Route::get('dispatch-order-status-update/{id?}', 'App\Http\Controllers\Front\DispatcherController@dispatchOrderStatusUpdate')->name('dispatch-order-update'); // Order Status update Dispatch
	Route::get('dispatch-pickup-delivery/{id?}', 'App\Http\Controllers\Front\DispatcherController@dispatchPickupDeliveryUpdate')->name('dispatch-pickup-delivery'); // pickup delivery update from dispatch
	Route::get('dispatch-order-status-update-details/{id?}', 'App\Http\Controllers\Front\DispatcherController@dispatchOrderDetails')->name('dispatch-order-update-details'); // Order Status update Dispatch details
	Route::get('dispatch-order-product-update-details/{id?}', 'App\Http\Controllers\Front\DispatcherController@dispatchOrderProductDetails')->name('dispatch-order-product-update-details'); // Order Status update Dispatch details
	Route::get('dispatch-order-cancel-request/{id?}', 'App\Http\Controllers\Front\DispatcherController@dispatchOrderCancelRequest')->name('dispatch-order-cancel-request'); // Order Status update Dispatch details
	Route::post('dispatch/customer/distance/notification/{id?}', 'App\Http\Controllers\Front\DispatcherController@dispatchCustomerDetails')->name('dispatch-customer-details'); // send distance & co2 emission push notification from dispatch to customer

	Route::get('dispatch-order-product-status-update/{id?}', 'App\Http\Controllers\Front\DispatcherController@dispatchOrderSingleProductStatusUpdate')->name('dispatch-order-product-status-update'); // Order Status update Dispatch
	Route::get('dispatch-order-service-status-update/{id?}', 'App\Http\Controllers\Front\DispatcherController@dispatchOrderServiceProductStatusUpdate')->name('dispatch-order-service-status-update'); // Order Status update Dispatch
	Route::post('dispatch/driver/bids/update/{id?}', 'App\Http\Controllers\Front\DispatcherController@dispatchDriverBidUpdate')->name('dispatch-driver-bids'); // instant booking and Bid and Ride pickup delivery update from dispatch
	Route::post('dispatch/driver/bids/status/{id?}', 'App\Http\Controllers\Front\DispatcherController@dispatchDriverBidStatus')->name('dispatch-driver-bids-status'); // instant booking and Bid and Ride Bid Status pickup delivery update from dispatch

	//------routes for receive bids in bid and ride from agent (dispatcher)
	Route::post('dispatch/driver/bids/update/{id?}', 'App\Http\Controllers\Front\DispatcherController@dispatchDriverBidUpdate')->name('dispatch-driver-bids'); // instant booking / Bid and Ride pickup delivery update from dispatch
	Route::post('dispatch/driver/bids/status/{id?}', 'App\Http\Controllers\Front\DispatcherController@dispatchDriverBidStatus')->name('dispatch-driver-bids-status'); // instant booking / Bid and Ride Bid Status pickup delivery update from dispatch

	Route::match(['get', 'post'], 'square/inventory/event/update', 'App\Http\Controllers\Front\SquareInventoryController@squareInventoryEventUpdate')->name('square-inventory-event-update'); // webhook to receive inventory updates from square inventory update events

	Route::get('testsms', 'App\Http\Controllers\Front\FrontController@testsms');

	Route::get('demo', 'App\Http\Controllers\Front\CustomerAuthController@getTestHtmlPage');
	Route::get('cabbooking', 'App\Http\Controllers\Front\CustomerAuthController@getTestHtmlPage');
	Route::get('demo/cabBooking', 'App\Http\Controllers\Front\CustomerAuthController@getDemoCabBookingPage');
	Route::get('fcm', 'App\Http\Controllers\Front\CustomerAuthController@fcm');
	Route::get('send-notification', 'App\Http\Controllers\Front\CustomerAuthController@sendNotification');
    Route::get('vendor-notification', 'App\Http\Controllers\Front\DispatcherController@test');
	Route::get('test/email1', 'App\Http\Controllers\Front\FrontController@sendmailtest');

	// Start edit order routes
	Route::post('edit-order/search/vendor/products', 'App\Http\Controllers\Front\TempCartController@vendorProductsSearchResults');
	Route::match(['get', 'post'],'edit-order/search/Agent/products', 'App\Http\Controllers\Front\TempCartController@AgentProductsSearchResults');
	Route::match(['get', 'post'],'edit-order/vendor/products/getProductsInCart', 'App\Http\Controllers\Front\TempCartController@getProductsInCart');
	Route::post('edit-order/temp-cart/product/add', 'App\Http\Controllers\Front\TempCartController@postAddToTempCart');
	Route::post('edit-order/temp-cart/product/updateQuantity', 'App\Http\Controllers\Front\TempCartController@updateQuantity');
	Route::post('edit-order/temp-cart/product/detailWithAddons', 'App\Http\Controllers\Front\TempCartController@getCartProductDetailWithAddons');
	Route::post('edit-order/temp-cart/product/updateAddons', 'App\Http\Controllers\Front\TempCartController@updateProductAddonsAndQuantity');
	Route::post('edit-order/temp-cart/product/remove', 'App\Http\Controllers\Front\TempCartController@removeItem');
	Route::post('edit-order/temp-cart/remove', 'App\Http\Controllers\Front\TempCartController@emptyCartData');
	Route::post('edit-order/temp-cart/submit', 'App\Http\Controllers\Front\TempCartController@submitCart');
	Route::post('edit-order/vendor/product/{id}', 'App\Http\Controllers\Front\TempCartController@getProductById');
	// End edit order routes

	// Initial route for all type of gateways
	Route::post('post/payment/{gateway}', 'App\Http\Controllers\Front\PaymentController@postPayment')->name('payment.gateway.postPayment');
	Route::post('send/payment/otp/{gateway}', 'App\Http\Controllers\Front\PaymentController@sendPaymentOtp')->name('send.payment.otp');
	Route::post('verify/payment/otp/{gateway}', 'App\Http\Controllers\Front\PaymentController@verifyPaymentOtp')->name('verify.payment.otp');
	Route::post('verify/payment/otp/app/{gateway}', 'App\Http\Controllers\Front\PaymentController@verifyPaymentOtpApp')->name('verify.payment.otp.app');
	Route::post('verify/payment/otp/submit/{gateway}', 'App\Http\Controllers\Front\PaymentController@verifyPaymentOtpSubmit')->name('verify.payment.otp.submit');

	Route::get('payment/gateway/returnResponse', 'App\Http\Controllers\Front\PaymentController@getGatewayReturnResponse')->name('payment.gateway.return.response');

	//lalMoves Test Route
	Route::match(['get', 'post'], 'order/lalamoves/quotation', 'App\Http\Controllers\Front\LalaMovesController@quotation')->name('order.lalamoves.quotation');

	Route::match(['get', 'post'], 'order/lalamoves/place-order', 'App\Http\Controllers\Front\LalaMovesController@placeOrder')->name('order.lalamoves.place_order');



	////check Shiprocket
	Route::get('carrier/test/shiprocket', 'App\Http\Controllers\ShiprocketController@checkShiprocket')->name('carrier.test.shiprocket');


	// Stripe
	Route::post('/check_stripe_security', 'App\Http\Controllers\Front\StripeGatewayController@checkStripeSecurity')->name('check_stripe_security');
	Route::post('payment/stripe', 'App\Http\Controllers\Front\StripeGatewayController@postPaymentViaStripe')->name('payment.stripe');
	Route::post('user/subscription/payment/stripe', 'App\Http\Controllers\Front\StripeGatewayController@subscriptionPaymentViaStripe')->name('user.subscription.payment.stripe');
	Route::get('/check_stripe_return_data', 'App\Http\Controllers\Front\StripeGatewayController@checkStripeReturnDataFrom3DAuth')->name('check_stripe_return_data');
	Route::get('/success-page', 'App\Http\Controllers\Front\DataTransController@successPage')->name('order.dataTransuccessPage');
	Route::get('/cancel-page', 'App\Http\Controllers\Front\DataTransController@cancelPage')->name('order.dataTransCancel');
	Route::post('/payment/payment_init', 'App\Http\Controllers\Front\StripeGatewayController@paymentInit')->name('payment_init');
	Route::post('payment/webhook/stripe', 'App\Http\Controllers\Front\StripeGatewayController@stripeWebhook')->name('payment.webhook.stripe')->middleware('stripeWebhookVerify');

	// Stripe FPX
	Route::post('payment/create/stripe_fpx', 'App\Http\Controllers\Front\StripeGatewayController@createStripeFPXPaymentIntent')->name('payment.create.stripe_fpx');
	Route::get('payment/retrieve/stripe_fpx', 'App\Http\Controllers\Front\StripeGatewayController@retrieveStripeFPXPaymentIntent')->name('payment.retrieve.stripe_fpx');
	Route::post('payment/webhook/stripe_fpx', 'App\Http\Controllers\Front\StripeGatewayController@stripeFPXWebhook')->name('payment.webhook.stripe_fpx');
	Route::get('payment/webview/stripe_fpx', 'App\Http\Controllers\Front\StripeGatewayController@paymentWebViewStripeFPX')->name('payment.webview.stripe_fpx');
	Route::get('payment/webview/response/stripe_fpx', 'App\Http\Controllers\Front\StripeGatewayController@webViewResponseStripeFPX')->name('payment.webview.response.stripe_fpx');


	// Stripe OXXO
	Route::post('payment/create/stripe_oxxo', 'App\Http\Controllers\Front\StripeGatewayController@createStripeOXXOPaymentIntent')->name('payment.create.stripe_oxxo');
	Route::get('payment/stripe_oxxo/clear', 'App\Http\Controllers\Front\StripeGatewayController@cartStripeOXXOClear')->name('payment.stripe_oxxo_clear');
	Route::post('payment/webhook/stripe_oxxo', 'App\Http\Controllers\Front\StripeGatewayController@stripeOXXOWebhook')->name('payment.webhook.stripe_oxxo');
	Route::get('payment/webview/stripe_oxxo', 'App\Http\Controllers\Front\StripeGatewayController@paymentWebViewStripeOXXO')->name('payment.webview.stripe_oxxo');
	Route::get('payment/webview/response/stripe_oxxo', 'App\Http\Controllers\Front\StripeGatewayController@webViewResponseStripeOXXO')->name('payment.webview.response.stripe_oxxo');


	// Stripe OXXO
	Route::post('payment/create/stripe_ideal', 'App\Http\Controllers\Front\StripeGatewayController@createStripeIdealPaymentIntent')->name('payment.create.stripe_ideal');
	Route::get('payment/retrieve/stripe_ideal', 'App\Http\Controllers\Front\StripeGatewayController@retrieveStripeIdealPaymentIntent')->name('payment.retrieve.stripe_ideal');
	Route::post('payment/webhook/stripe_ideal', 'App\Http\Controllers\Front\StripeGatewayController@stripeIdealWebhook')->name('payment.webhook.stripe_ideal');
	Route::get('payment/webview/stripe_ideal', 'App\Http\Controllers\Front\StripeGatewayController@paymentWebViewStripeIdeal')->name('payment.webview.stripe_ideal');
	Route::get('payment/webview/response/stripe_ideal', 'App\Http\Controllers\Front\StripeGatewayController@webViewResponseStripeIdeal')->name('payment.webview.response.stripe_ideal');


	// Paypal
	Route::post('payment/paypal', 'App\Http\Controllers\Front\PaypalGatewayController@paypalPurchase')->name('payment.paypalPurchase');
	Route::get('payment/paypal/CompletePurchase', 'App\Http\Controllers\Front\PaypalGatewayController@paypalCompletePurchase')->name('payment.paypalCompletePurchase');
	# for App side paypal payment
	Route::get('payment/paypal/completeCheckout/{token?}/{action?}/{address?}', 'App\Http\Controllers\Front\PaymentController@paypalCompleteCheckout')->name('payment.paypalCompleteCheckout');
	Route::get('payment/checkoutSuccess/{id}', 'App\Http\Controllers\Front\PaymentController@getCheckoutSuccess')->name('payment.getCheckoutSuccess');

	// Paystack
	Route::post('payment/paystack', 'App\Http\Controllers\Front\PaystackGatewayController@paystackPurchase')->name('payment.paystackPurchase');
	Route::get('payment/paystack/completePurchase', 'App\Http\Controllers\Front\PaystackGatewayController@paystackCompletePurchase')->name('payment.paystackCompletePurchase');
	Route::get('payment/paystack/completePurchase/app', 'App\Http\Controllers\Front\PaystackGatewayController@paystackCompletePurchaseApp')->name('payment.paystackCompletePurchaseApp');
	Route::get('payment/paystack/cancelPurchase/app', 'App\Http\Controllers\Front\PaystackGatewayController@paystackCancelPurchaseApp')->name('payment.paystackCancelPurchaseApp');

	// Payfast
	Route::post('payment/payfast', 'App\Http\Controllers\Front\PayfastGatewayController@payfastPurchase')->name('payment.payfastPurchase');
	Route::post('payment/payfast/notify', 'App\Http\Controllers\Front\PayfastGatewayController@payfastNotify')->name('payment.payfastNotify');
	Route::post('payment/payfast/notify/app', 'App\Http\Controllers\Front\PayfastGatewayController@payfastNotifyApp')->name('payment.payfastNotifyApp');
	Route::post('payment/payfast/completePurchase', 'App\Http\Controllers\Front\PayfastGatewayController@payfastCompletePurchase')->name('payment.payfastCompletePurchase');

	// Mobbex
	Route::post('payment/mobbex', 'App\Http\Controllers\Front\MobbexGatewayController@mobbexPurchase')->name('payment.mobbexPurchase');
	Route::post('payment/mobbex/notify', 'App\Http\Controllers\Front\MobbexGatewayController@mobbexNotify')->name('payment.mobbexNotify');


	//Skip Cash

	Route::post('payment/skipcash', 'App\Http\Controllers\Front\SkipCashController@showSkipCashPage')->name('payment.skipcash');
	Route::get('success/skipcash', 'App\Http\Controllers\Front\SkipCashController@successPage')->name('payment.skipcash.success');
	Route::post('/skipcash/webhook', 'App\Http\Controllers\Front\SkipCashController@handleWebhook');

	Route::post('pesapal-payment', 'App\Http\Controllers\Front\PesapalPaymentController@payByPesapal')->name('pesapal.payment');
	Route::get('success/pesapal', 'App\Http\Controllers\Front\PesapalPaymentController@successPage')->name('payment.pesapal.success');

	// Route::post('payment/skipcashpay', 'App\Http\Controllers\Front\SkipCashController@checkPayment')->name('payment.skipcash.pay');

	Route::post('powertrans-payment', 'App\Http\Controllers\Front\PowerTransPaymentController@payByPowerTrans')->name('powertrans.payment');
	Route::get('success/powertrans', 'App\Http\Controllers\Front\PowerTransPaymentController@successPage')->name('payment.powertrans.success');

	//GCash
	Route::post('payment/gcash', 'App\Http\Controllers\Front\GCashController@beforePayment')->name('payment.gcash.beforePayment');
	Route::get('payment/gcash/view', 'App\Http\Controllers\Front\GCashController@webView')->name('payment.gcash.webView');

    //plugnpay
    Route::match(['get','post'],'payment/plugnpay','Front\PlugnpayController@beforePayment')->name('payment.plugnpay.beforePayment');

    //azulpay
    Route::match(['get','post'],'payment/nmi','Front\NmiPaymentController@beforePayment')->name('nmi.pay');

    // obo-pay
    Route::post('before-payment/obo','Front\OboPaymentController@beforePayment')->name('obo.pay');
    Route::get('after-payment/obo','Front\OboPaymentController@afterPayment')->name('after.obo.payment');

	Route::post('checkVendorPincode','Front\PincodeController@checkVendorPincode')->name('pincode.checkVendorPincode');
	Route::get('getShippingMethod','Front\PincodeController@getShippingMethod')->name('pincode.getShippingMethod');

	//Simplify
	Route::match(['get', 'post'], 'payment/simplify/page', 'App\Http\Controllers\Front\SimplifyController@beforePayment')->name('payment.simplify.beforePayment');
	Route::post('payment/simplify', 'App\Http\Controllers\Front\SimplifyController@createPayment')->name('payment.simplify.createPayment');

	//azulpay
	Route::match(['get','post'],'payment/azulpay','Front\AzulPaymentController@beforePayment')->name('payment.azulpay.beforePayment');
	Route::match(['get','post'],'payment/get-cards','Front\AzulPaymentController@getUserCards')->name('payment.azulpay.getCards');
	Route::get('payment/get-user-cards','Front\AzulPaymentController@getCardList')->name('payment.user.cards');
	Route::get('payment/setDefaultCard/{id}','Front\AzulPaymentController@setDefaultCard')->name('setDefaultCard');
	Route::get('payment/deleteCard/{id}','Front\AzulPaymentController@deleteCard')->name('delete.azul.card');

	//Square
	Route::match(['get', 'post'], 'payment/square/page', 'App\Http\Controllers\Front\SquareController@beforePayment')->name('payment.square.beforePayment');
	Route::post('payment/square', 'App\Http\Controllers\Front\SquareController@createPayment')->name('payment.square.createPayment');

	//Braintree
	Route::match(['get', 'post'], 'payment/braintree/page', 'App\Http\Controllers\Front\BraintreeController@beforePayment')->name('payment.braintree.beforePayment');
	Route::post('payment/braintree', 'App\Http\Controllers\Front\BraintreeController@createPayment')->name('payment.braintree.createPayment');

	//Ozow
	Route::match(['get', 'post'], 'payment/ozow/page', 'App\Http\Controllers\Front\OzowController@beforePayment')->name('payment.ozow.beforePayment');
	Route::post('payment/ozow', 'App\Http\Controllers\Front\OzowController@createPayment')->name('payment.ozow.createPayment');

	//Pagarme
	Route::match(['get', 'post'], 'payment/pagarme/page', 'App\Http\Controllers\Front\PagarmeController@beforePayment')->name('payment.pagarme.beforePayment');
	Route::post('payment/pagarme', 'App\Http\Controllers\Front\PagarmeController@createPayment')->name('payment.pagarme.createPayment');
	Route::post('payment/pagarme/card', 'App\Http\Controllers\Front\PagarmeController@createPaymentCard')->name('payment.pagarme.createPaymentCard');

	//Authorize.Net
	Route::match(['get', 'post'], 'payment/authorize_net/page', 'App\Http\Controllers\Front\AuthorizeGatewayController@beforePayment')->name('payment.authorize.beforePayment');
	Route::post('payment/authorize', 'App\Http\Controllers\Front\AuthorizeGatewayController@createPayment')->name('payment.authorize.createPayment');

	//Paytab
	Route::match(['get', 'post'], 'payment/paytab/page', 'App\Http\Controllers\Front\PaytabController@beforePayment')->name('payment.paytab.beforePayment');
	Route::post('payment/paytab', 'App\Http\Controllers\Front\PaytabController@createPayment')->name('payment.paytab.createPayment');

	//UPay
	Route::match(['get', 'post'], 'payment/upay/page', 'App\Http\Controllers\Front\UPayController@beforePayment')->name('payment.upay.beforePayment');
	Route::match(['get', 'post'], 'payment/upay', 'App\Http\Controllers\Front\ConektaController@afterPayment')->name('payment.upay.afterPayment');
	//Conekta
	Route::match(['get', 'post'], 'payment/conekta/page', 'App\Http\Controllers\Front\ConektaController@beforePayment')->name('payment.conekta.beforePayment');
	Route::match(['get', 'post'], 'payment/conekta/{status}/{payment_from}/{come_from}/{amount}/{order_number?}', 'App\Http\Controllers\Front\ConektaController@afterPayment')->name('payment.conekta.afterPayment');
	//Telr
	Route::match(['get', 'post'], 'payment/telr/page', 'App\Http\Controllers\Front\TelrController@beforePayment')->name('payment.telr.beforePayment');
	Route::match(['get', 'post'], 'payment/telr/{status}/{payment_from}/{come_from}/{amount}/{order_number?}', 'App\Http\Controllers\Front\TelrController@afterPayment')->name('payment.telr.afterPayment');

	//Coinbase
	Route::match(['get', 'post'], 'payment/coinbase/page', 'App\Http\Controllers\Front\CoinbaseController@beforePayment')->name('payment.coinbase.beforePayment');
	Route::post('payment/coinbase', 'App\Http\Controllers\Front\CoinbaseController@createPayment')->name('payment.coinbase.createPayment');

	// toyyibpay
	Route::match(['get', 'post'], 'payment/toyyib', 'App\Http\Controllers\Front\ToyyibPayController@index')->name('payment.toyyibpay.index');
	//Route::post('payment/webhook/toyyib', 'App\Http\Controllers\Front\ToyyibPayController@webhook')->name('payment.webhook.toyyibpay');

	Route::post('payment/toyyib/callback', 'App\Http\Controllers\Front\ToyyibPayController@callback')->name('payment.toyyibpay.callback');

	Route::get('payment/toyyib/callback-success/{payment_form}', 'App\Http\Controllers\Front\ToyyibPayController@callbackSuccess')->name('payment.toyyibpay.callbackSuccess');

	// Checkout
	Route::post('payment/checkout', 'App\Http\Controllers\Front\CheckoutGatewayController@checkoutPurchase')->name('payment.checkoutPurchase');
	Route::post('payment/checkout/notify', 'App\Http\Controllers\Front\CheckoutGatewayController@checkoutNotify')->name('payment.checkoutNotify');

	//Passbase
	Route::get('passbase/page', 'App\Http\Controllers\Front\PassbaseController@index')->name('passbase.page');
	Route::get('passbase/store', 'App\Http\Controllers\Front\PassbaseController@storeAuthkey')->name('passbase.store');
	Route::any('passbase/webhook', 'App\Http\Controllers\Front\PassbaseController@webhook')->name('passbase.webhook');



	//Route::get('payment/yoco-webview', 'App\Http\Controllers\Api\v1\YocoGatewayController@yocoWebView')->name('payment.yoco-webview');
	Route::post('payment/yoco', 'App\Http\Controllers\Front\YocoGatewayController@yocoPurchase')->name('payment.yocoPurchase');

	//VivaWallet routes
	Route::match(['get', 'post'], 'payment/vivawallet/pay', 'App\Http\Controllers\Front\VivawalletController@createPayLink')->name('vivawallet.pay');


	Route::match(['get', 'post'], 'viva/result', 'App\Http\Controllers\Front\VivawalletController@successPage')->name('viva.success');
	Route::any('viva/webhook/success', 'App\Http\Controllers\Front\VivawalletController@verifyWebhookUrl')->name('viva.webhook');

	//ccavenue-pay
	Route::get('ccavenue/pay', 'App\Http\Controllers\Front\CcavenueController@payForm')->name('ccavenue.pay');
	Route::any('ccavenue/success', 'App\Http\Controllers\Front\CcavenueController@successForm')->name('ccavenue.success');
	Route::any('payment/ccavenue/api', 'App\Http\Controllers\Front\CcavenueController@payFormWebView')->name('ccavenue.webview');

	// EasypaisaController routes
	Route::get('easypaisa/pay', 'App\Http\Controllers\Front\EasypaisaController@create_token')->name('easypaisa.create.token');
	Route::any('easypaisa/success', 'App\Http\Controllers\Front\EasypaisaController@get_token_view_payment')->name('easypaisa.gettoken');

	//Mvodafone
	Route::post('payment/mvPay', 'App\Http\Controllers\Front\MvodafoneController@createPayLink')->name('mvodafone.pay');
	Route::get('payment/mvsuccess', 'App\Http\Controllers\Front\MvodafoneController@successPage')->name('mvodafone.success');

	//Flutterwave routes
	Route::post('payment/flutterwave', 'App\Http\Controllers\Front\FlutterWaveController@createHash')->name('flutterwave.createHash');
	Route::match(['get', 'post'], 'payment/flutter/success', 'App\Http\Controllers\Front\FlutterWaveController@successPage')->name('flutterwave.success');

	//Easypaisa routes
	Route::post('payment/easypaisa', 'App\Http\Controllers\Front\EasypaisaController@createHash')->name('easypaisa.createHash');
	Route::get('payment/easypaisa', 'App\Http\Controllers\Front\EasypaisaController@successPage')->name('easypaisa.success');

	//Windcave routes
	Route::post('payment/windcave', 'App\Http\Controllers\Front\WindcaveController@createHash')->name('windcave.createHash');
	Route::get('payment/windcave/success', 'App\Http\Controllers\Front\WindcaveController@successPage')->name('windcave.success');
	Route::get('payment/windcave/fail', 'App\Http\Controllers\Front\WindcaveController@failPage')->name('windcave.fail');

	//DPO routes
	Route::post('payment/dpo', 'App\Http\Controllers\Front\DpoController@createTocken')->name('dpo.createTocken');
	Route::get('payment/dpo/redirect', 'App\Http\Controllers\Front\DpoController@successPage')->name('dpo.redirect');
	Route::get('payment/dpo/success', 'App\Http\Controllers\Front\DpoController@successPage')->name('dpo.success');
	Route::get('payment/dpo/fail', 'App\Http\Controllers\Front\DpoController@failPage')->name('dpo.fail');

	//Paytech routes
	Route::post('payment/paytech', 'App\Http\Controllers\Front\PaytechController@createHash')->name('paytech.createHash');
	Route::get('payment/paytech/success', 'App\Http\Controllers\Front\PaytechController@successPage')->name('paytech.success');
	Route::get('payment/paytech/fail', 'App\Http\Controllers\Front\PaytechController@failPage')->name('paytech.fail');

	Route::post('payment/dpo/wallet', 'App\Http\Controllers\Front\DpoController@createTocken')->name('dpo.createTocken');
	Route::post('payment/dpo/subscription', 'App\Http\Controllers\Front\DpoController@createTocken')->name('dpo.subscription');

	//payPhone routes
	Route::post('payment/payphone', 'App\Http\Controllers\Front\PayphoneController@createHash')->name('payphone.createHash');
	Route::get('payment/payphone/success', 'App\Http\Controllers\Front\PayphoneController@successPage')->name('payphone.success');
	Route::any('payment/payphone/api/{url?}/{token?}', 'App\Http\Controllers\Front\PayphoneController@webViewPay')->name('payphone.webview');
	Route::any('payment/payphone/refundWalletAmount', 'App\Http\Controllers\Front\PayphoneController@refundWalletAmount')->name('payphone.refund');

	//KongaPay routes
	Route::post('payment/kongapay', 'App\Http\Controllers\Front\KongapayController@createHash')->name('kongapay.createHash');
	Route::any('payment/kongapay/api', 'App\Http\Controllers\Front\KongapayController@webViewPay')->name('kongapay.webview');
	Route::match(['get', 'post'], 'payment/kongapay/result/{from?}', 'App\Http\Controllers\Front\KongapayController@completeOrderCart')->name('kongapay.successCart');
	Route::match(['get', 'post'], 'payment/kongapay/walletResult', 'App\Http\Controllers\Front\KongapayController@completeOrderWallet')->name('kongapay.successWallet');
	Route::match(['get', 'post'], 'payment/kongapay/tipResult', 'App\Http\Controllers\Front\KongapayController@completeOrderTip')->name('kongapay.successTip');
	Route::match(['get', 'post'], 'payment/kongapay/subsResult', 'App\Http\Controllers\Front\KongapayController@completeOrderSubs')->name('kongapay.successSubs');


	Route::post('payment/yoco/app', 'App\Http\Controllers\Front\YocoGatewayController@yocoPurchaseApp')->name('payment.yocoPurchaseApp');
	Route::get('/payment/yoco-webview', function () {
		return View::make('frontend.yoco_webview');
	});

	//Khalti payment gateway
	Route::post('payment/khalti/verification', 'App\Http\Controllers\Front\KhaltiGatewayController@khaltiVerification')->name('payment.khaltiVerification');
	Route::post('payment/khalti/transactionstatus', 'App\Http\Controllers\Front\KhaltiGatewayController@khaltiCompletePurchase')->name('payment.khaltiCompletePurchase');
	Route::post('payment/khalti/completePurchase/app', 'App\Http\Controllers\Front\KhaltiGatewayController@khaltiCompletePurchaseApp')->name('payment.khaltiCompletePurchaseApp');
	Route::get('payment/webview/khalti', 'App\Http\Controllers\Front\KhaltiGatewayController@webView')->name('payment.khalti.webView');

	Route::post('payment/paylink', 'App\Http\Controllers\Front\PaylinkGatewayController@paylinkPurchase')->name('payment.paylinkPurchase');
	Route::get('payment/paylink/return', 'App\Http\Controllers\Front\PaylinkGatewayController@paylinkReturn')->name('payment.paylinkReturn');
	Route::get('payment/paylink/return/app', 'App\Http\Controllers\Front\PaylinkGatewayController@paylinkReturnApp')->name('payment.paylinkReturnApp');
	// Route::post('payment/paylink/notify', 'App\Http\Controllers\Front\PaylinkGatewayController@paylinkNotify')->name('payment.paylinkNotify');

	Route::post('payment/razorpay', 'App\Http\Controllers\Front\RazorpayGatewayController@razorpayPurchase')->name('payment.razorpayPurchase');

	Route::post('payment/razorpay/pay', 'App\Http\Controllers\Front\RazorpayGatewayController@razorpayCompletePurchase')->name('payment.razorpayCompletePurchase');
	Route::get('payment/razorpay/notify', 'App\Http\Controllers\Front\RazorpayGatewayController@razorpayNotify')->name('payment.razorpayNotify');
	Route::get('payment/razorpay/payout/notify', 'App\Http\Controllers\Front\RazorpayGatewayController@razorpayPayoutNotify')->name('payment.razorpay.payout.notify');


	//Cashfree
	Route::get('payment/cashfree/return', 'App\Http\Controllers\Front\CashfreeGatewayController@cashfreeReturn')->name('payment.cashfree.return');
	Route::get('payment/cashfree/return/app', 'App\Http\Controllers\Front\CashfreeGatewayController@cashfreeReturnApp')->name('payment.cashfree.return.app');
	Route::post('payment/cashfree/notify', 'App\Http\Controllers\Front\CashfreeGatewayController@cashfreeNotify')->name('payment.cashfree.notify');

	// EasebuzzController payment test
	Route::get('/easebuzz-gateway', 'App\Http\Controllers\Front\EasebuzzController@easebuzz_gateway')->name('easebuzz-gateway');
	Route::post('payment/easebuzz/request', 'App\Http\Controllers\Front\EasebuzzController@order')->name('easebuzz.order');
	Route::match(['get', 'post'], 'easebuzz_respont', 'App\Http\Controllers\Front\EasebuzzController@easebuzz_respont')->name('easebuzz_respont');
	Route::any('payment/easebuzz/notify', 'App\Http\Controllers\Front\EasebuzzController@easybuzzNotify')->name('payment.easebuzz.easybuzzNotify');
	Route::any('payment/easebuzz/api', 'App\Http\Controllers\Front\EasebuzzController@easebuzz_respontAPP')->name('easebuzz.webview');

	// UseRedePaymentController payment test
	Route::match(['get', 'post'], 'payment/userede/page', 'App\Http\Controllers\Front\UseRedePaymentController@beforePayment')->name('payment.userede.beforePayment');
	Route::match(['get', 'post'], '/payment/userede/respons', 'App\Http\Controllers\Front\UseRedePaymentController@responsUs')->name('payment.userede.responsUs');
	Route::post('/payment/userede/payment_init', 'App\Http\Controllers\Front\UseRedePaymentController@paymentInit')->name('payment.userede.createPayment');
	Route::post('/payment/userede/payment_init_app', 'App\Http\Controllers\Front\UseRedePaymentController@paymentInitApp')->name('payment.userede.createPaymentApp');

	// OpenpayPaymentController payment test
	Route::match(['get', 'post'], 'payment/opnepay/page', 'App\Http\Controllers\Front\OpenpayPaymentController@beforePayment')->name('payment.opnepay.beforePayment');
	Route::post('/payment/opnepay/payment_init', 'App\Http\Controllers\Front\OpenpayPaymentController@paymentInit')->name('payment.opnepay.createPayment');
	Route::post('/payment/opnepay/payment_init_app', 'App\Http\Controllers\Front\OpenpayPaymentController@paymentInitApp')->name('payment.opnepay.createPaymentApp');
	Route::match(['get', 'post'], 'payment/webhook/opnepay', 'App\Http\Controllers\Front\OpenpayPaymentController@opnepayWebhook')->name('payment.webhook.opnepay');
	// test VNPAY payment gateway
	Route::get('/vnpay-gateway', 'App\Http\Controllers\Front\VnpayController@VnPay_gateway')->name('vnpay-gateway');
	Route::post('payment/vnpay/request', 'App\Http\Controllers\Front\VnpayController@order')->name('vnpay.order');
	Route::match(['get', 'post'], 'vnpay_respont', 'App\Http\Controllers\Front\VnpayController@vnpay_respont')->name('vnpay_respont');
	Route::any('payment/vnpay/notify', 'App\Http\Controllers\Front\VnpayController@VnpayNotify')->name('payment.vnpay.VnpayNotify');
	Route::any('payment/vnpay/api', 'App\Http\Controllers\Front\VnpayController@vnpay_respontAPP')->name('vnpay_respont_app');

	Route::post('payment/user/placeorder', 'App\Http\Controllers\Front\OrderController@postPaymentPlaceOrder')->name('user.postPaymentPlaceOrder');
	Route::post('payment/user/wallet/credit', 'App\Http\Controllers\Front\WalletController@postPaymentCreditWallet')->name('user.postPaymentCreditWallet');
    // Mtn Momo payment gateway

	Route::any('payment/webhook/mtn', 'App\Http\Controllers\Front\MtnMomoController@mtnCallback')->name('payment.webhook.mtn');
	
	Route::group(['prefix' => 'mtn'], function () {
		Route::post('payment', 'App\Http\Controllers\Front\MtnMomoController@createToken')->name('mtn.momo.createToken');
		Route::get('response/{id?}', 'App\Http\Controllers\Front\MtnMomoController@getResponse')->name('payment.response.mtn');
	});

	// Mtn Momo payment gateway

	// Route::get('payment/dpo/redirect', 'App\Http\Controllers\Front\DpoController@successPage')->name('dpo.redirect');
	// Route::get('payment/dpo/success', 'App\Http\Controllers\Front\DpoController@successPage')->name('dpo.success');
	// Route::get('payment/dpo/fail', 'App\Http\Controllers\Front\DpoController@failPage')->name('dpo.fail');

	Route::get('user/login', [
		'as' => 'customer.login',
		'uses' => '\App\Http\Controllers\Front\CustomerAuthController@loginForm'
	]);
	Route::get('user/register', [
		'as' => 'customer.register',
		'uses' => '\App\Http\Controllers\Front\CustomerAuthController@registerForm'
	]);
	Route::get('user/forgotPassword', [
		'as' => 'customer.forgotPassword',
		'uses' => '\App\Http\Controllers\Front\ForgotPasswordController@getForgotPasswordForm'
	]);
	Route::get('user/resetPassword', [
		'as' => 'customer.resetPassword',
		'uses' => '\App\Http\Controllers\Front\CustomerAuthController@resetPasswordForm'
	]);
	Route::get('/autocomplete-search', 'App\Http\Controllers\Front\SearchController@postAutocompleteSearch')->name('autocomplete');
	Route::get('/search-all/{keyword}', 'App\Http\Controllers\Front\SearchController@showSearchResults')->name('showSearchResults');
	Route::get('/', 'App\Http\Controllers\Front\UserhomeController@index')->name('userHome');

	Route::get('/setSessionIndex', 'App\Http\Controllers\Front\UserhomeController@setSessionIndex')->name('setSessionIndex');

	Route::get('/updateLocation', 'App\Http\Controllers\Front\UserhomeController@setHyperlocalAddress')->name('updateLocation');
	Route::get('/ondemandPricing', 'App\Http\Controllers\Front\UserhomeController@setondemandPricingSession')->name('updateLocation');
	Route::get('/homeTemplateOne', 'App\Http\Controllers\Front\UserhomeController@indexTemplateOne')->name('indexTemplateOne');
	//Route::get('page/driver-registration', 'App\Http\Controllers\Front\UserhomeController@driverSignup')->name('page/driver-registration');
	Route::post('page/driverSignup', 'App\Http\Controllers\Front\OrderController@driverSignup')->name('page.driverSignup');
	Route::get('driver-documents', 'App\Http\Controllers\Front\UserhomeController@driverDocuments')->name('driver-documents');
	Route::get('page/{slug}', 'App\Http\Controllers\Front\UserhomeController@getExtraPage')->name('extrapage');

	Route::post('/homePageData', 'App\Http\Controllers\Front\UserhomeController@postHomePageData')->name('homePageData');
	Route::post('/postHomePageDataSingle', 'App\Http\Controllers\Front\UserhomeController@postHomePageDataSingle')->name('postHomePageDataSingle');
	Route::post('/postHomePageDataBanners', 'App\Http\Controllers\Front\UserhomeController@postHomePageDataBanners')->name('postHomePageDataBanners');
	Route::post('/homePageDataNew', 'App\Http\Controllers\Front\UserhomeController@postHomePageDataNew')->name('homePageDataNew');
	Route::post('/homePageDataCategoryMenu', 'App\Http\Controllers\Front\UserhomeController@homePageDataCategoryMenu')->name('homePageDataCategoryMenu');
	Route::post('/theme', 'App\Http\Controllers\Front\UserhomeController@setTheme')->name('config.update');
	Route::get('/getConfig', 'App\Http\Controllers\Front\UserhomeController@getConfig')->name('config.get');
	Route::post('getClientPreferences', 'App\Http\Controllers\Front\UserhomeController@getClientPreferences')->name('getClientPreferences');
	Route::post('validateEmail', 'App\Http\Controllers\Front\CustomerAuthController@validateEmail')->name('validateEmail');
	Route::post('user/loginData', 'App\Http\Controllers\Front\CustomerAuthController@login')->name('customer.loginData');
	Route::post('user/register', 'App\Http\Controllers\Front\CustomerAuthController@register')->name('customer.register');
	Route::post('user/loginViaUsername', 'App\Http\Controllers\Front\CustomerAuthController@loginViaUsername')->name('customer.loginViaUsername');
	Route::post('user/verifyPhoneLoginOtp', 'App\Http\Controllers\Front\CustomerAuthController@verifyPhoneLoginOtp')->name('customer.verifyPhoneLoginOtp');
	Route::post('vendor/register', 'App\Http\Controllers\Front\CustomerAuthController@postVendorregister')->name('vendor.register');
	Route::post('user/forgotPassword', 'App\Http\Controllers\Front\ForgotPasswordController@postForgotPassword')->name('customer.forgotPass');
	Route::post('user/resetPassword', 'App\Http\Controllers\Front\CustomerAuthController@resetPassword')->name('customer.resetPass');
	Route::get('reset-password/{token}', 'App\Http\Controllers\Front\ForgotPasswordController@getResetPasswordForm');
	Route::post('reset-password', 'App\Http\Controllers\Front\ForgotPasswordController@postUpdateResetPassword')->name('reset-password');

	Route::post('primaryData', 'App\Http\Controllers\Front\UserhomeController@changePrimaryData')->name('changePrimaryData');
	Route::post('paginateValue', 'App\Http\Controllers\Front\UserhomeController@changePaginate')->name('changePaginate');
	Route::get('{vendor?}/product/{id?}', 'App\Http\Controllers\Front\ProductController@index')->name('productDetail');
	Route::post('/product/variant/{id}', 'App\Http\Controllers\Front\ProductController@getVariantData')->name('productVariant');
	Route::post('product/compare', 'App\Http\Controllers\Front\ProductController@getProductCompare')->name('compare.product');
	Route::get('product/faq/{id}', 'App\Http\Controllers\Front\ProductController@getProductFaq')->name('getProductFaq');
	Route::post('cart/product/lastAdded', 'App\Http\Controllers\Front\CartController@getLastAddedProductVariant')->name('getLastAddedProductVariant');
	Route::post('cart/product/variant/different-addons', 'App\Http\Controllers\Front\CartController@getProductVariantWithDifferentAddons')->name('getProductVariantWithDifferentAddons');
	Route::post('add/product/cart', 'App\Http\Controllers\Front\CartController@postAddToCart')->name('addToCart');
	Route::post('post/estimate/cart/request', 'App\Http\Controllers\Front\CartController@postCartRequestFromEstimation')->name('postCartRequestFromEstimation');
	Route::post('add/estimate/product/cart', 'App\Http\Controllers\Front\EstimationController@addToEstimateCart')->name('addToEstimateCart');
	Route::post('remove/estimate/product/cart', 'App\Http\Controllers\Front\EstimationController@destroy')->name('removeEstimateCartProduct');
	Route::post('add/product/cart-addons', 'App\Http\Controllers\Front\CartController@postAddToCartAddons')->name('addToCartAddons');
	Route::post('add/wishlist/cart', 'App\Http\Controllers\Front\CartController@addWishlistToCart')->name('addWishlistToCart');
	Route::post('add/vendorTable/cart', 'App\Http\Controllers\Front\CartController@addVendorTableToCart')->name('addVendorTableToCart');
	Route::post('add/product/prescription', 'App\Http\Controllers\Front\CartController@uploadPrescription')->name('cart.uploadPrescription');
	Route::post('cart/schedule/update', 'App\Http\Controllers\Front\CartController@updateSchedule')->name('cart.updateSchedule');
	Route::post('cart/productfaq/update', 'App\Http\Controllers\Front\CartController@updateCartProductFaq')->name('cart.productfaq');
	Route::post('cart/schedule/slots', 'App\Http\Controllers\Front\CartController@checkScheduleSlots')->name('cart.check_schedule_slots');

	Route::post('cart/pickup/schedule/slots', 'App\Http\Controllers\Front\CartController@checkPickupScheduleSlots')->name('cart.check_pickup_schedule_slots'); // Added by Ovi
	Route::post('cart/dropoff/schedule/slots', 'App\Http\Controllers\Front\CartController@checkDropoffScheduleSlots')->name('cart.check_dropoff_schedule_slots'); // Added by Ovi

	Route::post('cart/product-schedule/update', 'App\Http\Controllers\Front\CartController@updateProductSchedule')->name('cart.updateProductSchedule');
	Route::post('cart/product-schedule/dispatch_agent_update', 'App\Http\Controllers\Front\CartController@updateDispatcherAgent')->name('cart.updateDispatcherAgent');
	Route::get('cartProducts', 'App\Http\Controllers\Front\CartController@getCartData')->name('getCartProducts');
	Route::get('cartDetails', 'App\Http\Controllers\Front\CartController@getCartProducts')->name('cartDetails');
	Route::post('get/product/prescription', 'App\Http\Controllers\Front\CartController@getProductPrescription')->name('getProductPrescription');
	Route::post('cartDelete', 'App\Http\Controllers\Front\CartController@emptyCartData')->name('emptyCartData');
	Route::post('repeatOrder', 'App\Http\Controllers\Front\CartController@repeatOrder')->name('web.repeatOrder');
	Route::post('/product/updateCartQuantity', 'App\Http\Controllers\Front\CartController@updateQuantity')->name('updateQuantity');
	Route::post('/product/updateCartProductStatus', 'App\Http\Controllers\Front\CartController@updateCartProductStatus')->name('updateCartProductStatus');
	Route::post('/product/deletecartproduct', 'App\Http\Controllers\Front\CartController@deleteCartProduct')->name('deleteCartProduct');
	Route::get('userAddress', 'App\Http\Controllers\Front\UserController@getUserAddress')->name('getUserAddress');
	Route::get('category/{slug?}', 'App\Http\Controllers\Front\CategoryController@categoryProduct')->name('categoryDetail');
	Route::get('category/{slug1}/{slug2}', 'App\Http\Controllers\Front\CategoryController@categoryVendorProducts')->name('categoryVendorProducts');
	Route::post('category/filters/{id}', 'App\Http\Controllers\Front\CategoryController@categoryFilters')->name('productFilters');
	Route::get('category_kycDocument', 'App\Http\Controllers\Front\CategoryController@getcategoryKycDocument')->name('getCategoryKycDocument');
	Route::get('vendor/all', 'App\Http\Controllers\Front\VendorController@viewAll')->name('vendor.all');
	Route::match(['get', 'post'], 'vendor/{id?}', 'App\Http\Controllers\Front\VendorController@vendorProducts')->name('vendorDetail');
	Route::get('vendor/{slug1}/{slug2}', 'App\Http\Controllers\Front\VendorController@vendorCategoryProducts')->name('vendorCategoryProducts');
	Route::post('vendor/filters/{id}', 'App\Http\Controllers\Front\VendorController@vendorFilters')->name('vendorProductFilters');
	Route::post('vendor/products/searchResults', 'App\Http\Controllers\Front\VendorController@vendorProductsSearchResults')->name('vendorProductsSearchResults');
	Route::post('search/estimated/products', 'App\Http\Controllers\Front\EstimationController@searchEstimatedProducts')->name('searchEstimatedProducts'); // Added By Ovi
	Route::post('vendor/product/addons', 'App\Http\Controllers\Front\VendorController@vendorProductAddons')->name('vendorProductAddons');
	Route::post('estimate/product/addons', 'App\Http\Controllers\Front\EstimationController@estimateProductAddons')->name('estimateProductAddons');
	Route::get('get-estimation', 'App\Http\Controllers\Front\EstimationController@index'); // Added by Ovi
	Route::get('estimation-list', 'App\Http\Controllers\Front\EstimationController@estimationList')->name('estimationList'); // Added by Ovi
	Route::get('brand/{id?}', 'App\Http\Controllers\Front\BrandController@brandProducts')->name('brandDetail');
	Route::post('brand/filters/{id}', 'App\Http\Controllers\Front\BrandController@brandFilters')->name('brandProductFilters');
	Route::get('celebrity/{slug?}', 'App\Http\Controllers\Front\CelebrityController@celebrityProducts')->name('celebrityProducts');
	Route::get('auth/{driver}', 'App\Http\Controllers\Front\FacebookController@redirectToSocial');
	Route::get('auth/callback/{driver}', 'App\Http\Controllers\Front\FacebookController@handleSocialCallback');
	Route::get('UserCheck', 'App\Http\Controllers\Front\UserController@checkUserLogin')->name('checkUserLogin');
	Route::get('stripe/showForm/{token}', 'App\Http\Controllers\Front\PaymentController@showFormApp')->name('stripe.formApp');
	Route::post('stripe/make', 'App\Http\Controllers\Front\PaymentController@makePayment')->name('stripe.makePayment');
	Route::post('inquiryMode/store', [ProductInquiryController::class, 'store'])->name('inquiryMode.store');
	//Route::post('inquiryMode/store', 'App\Http\Controllers\Front\ProductInquiryController@store')->name('inquiryMode.store');
	Route::get('viewcart', 'App\Http\Controllers\Front\CartController@showCart')->name('showCart');
	Route::get('checkSlotOrders', 'App\Http\Controllers\Front\CartController@checkSlotOrders')->name('checkSlotOrders'); //Added by Ovi
	Route::post('/getTimeSlotsForOndemand', 'App\Http\Controllers\Front\CategoryController@getTimeSlotsForOndemand')->name('getTimeSlotsForOndemand');
	Route::post('checkIsolateSingleVendor', 'App\Http\Controllers\Front\CartController@checkIsolateSingleVendor')->name('checkIsolateSingleVendor');

	Route::post('/updateCartSlot', 'App\Http\Controllers\Front\CartController@updateCartSlot')->name('updateCartSlot');

	Route::post('/updateCartBookingSlot', 'App\Http\Controllers\Front\CartController@updateCartBookingSlot')->name('updateCartBookingSlot');

	Route::get('getShippingProductDeliverySlots', 'App\Http\Controllers\Front\ProductController@getShippingProductDeliverySlots')->name('product.getShippingProductDeliverySlots');

	Route::get('getShippingSlotsInterval', 'App\Http\Controllers\Front\ProductController@getShippingSlotsInterval')->name('product.getShippingSlotsInterval');

	Route::post('/getTimeSlotsForOndemand', 'App\Http\Controllers\Front\CategoryController@getTimeSlotsForOndemand')->name('getTimeSlotsForOndemand');
	Route::post('checkIsolateSingleVendor', 'App\Http\Controllers\Front\CartController@checkIsolateSingleVendor')->name('checkIsolateSingleVendor');
	Route::get('firebase-messaging-sw.js', 'App\Http\Controllers\Front\FirebaseController@service_worker');
	Route::post('category_kyc_submit', 'App\Http\Controllers\Front\CartController@updateCartCategoryKyc')->name('updateCartCategoryKyc');
	//User Rider Routes
	Route::post('rider/add', 'App\Http\Controllers\Front\RiderController@addRider')->name('rider.create');
	Route::get('rider/delete', 'App\Http\Controllers\Front\RiderController@removeRider')->name('rider.remove');

	//cities
	Route::get('cities/{slug}', 'App\Http\Controllers\Front\VendorCitiesController@getCities')->name('city.getCities');

	Route::post('getSlotFromDispatchDemand', 'App\Http\Controllers\Front\FrontController@getSlotFromDispatchDemand')->name('getSlotFromDispatchDemand');
	//chatNotification to all users from dispacther
	Route::any('sendNotificationToUserByDispatcher', 'App\Http\Controllers\Front\ChatDispatcherNotificationController@sendNotificationToUserByDispatcher')->name('sendNotificationToUserByDispatcher'); // Order Status update Dispatch

    // get recurring booking vendor time slots
    Route::post('vendor-time-slot', 'App\Http\Controllers\Front\CartController@VendorTimeSlot')->name('recurring.booking.vendor.slot');
	Route::post('get_price_from_dispatcher', 'App\Http\Controllers\Front\ProductController@getFreeLincerFromDispatcher')->name('product.get_price_from_dispatcher');
	Route::post('get_gerenal_slot', 'App\Http\Controllers\Front\ProductController@getGerenalSlot')->name('getGerenalSlot');
});
Route::group(['middleware' => ['domain', 'webAuth']], function () {

	Route::get('user/orders', 'App\Http\Controllers\Front\OrderController@orders')->name('user.orders');
	Route::post('user/orders/tip-after-order', 'App\Http\Controllers\Front\OrderController@tipAfterOrder')->name('user.tip_after_order');
	Route::post('user/store', 'App\Http\Controllers\Front\AddressController@store')->name('address.store');
	Route::get('user/addAddress', 'App\Http\Controllers\Front\AddressController@add')->name('addNewAddress');
	Route::get('user/address/{id}', 'App\Http\Controllers\Front\AddressController@address')->name('user.address');
	Route::get('user/checkout', 'App\Http\Controllers\Front\UserController@checkout')->name('user.checkout');
	Route::get('user/profile', 'App\Http\Controllers\Front\ProfileController@profile')->name('user.profile');
	Route::get('user/my-ads', 'App\Http\Controllers\Front\ProfileController@getMyAds')->name('user.productList');
	Route::post('user/update-post-status', 'App\Http\Controllers\Front\ProfileController@updatePostStatus')->name('user.updatePostStatus');
	Route::get('user/notification', 'App\Http\Controllers\Front\ProfileController@getNotification')->name('user.notification');
	Route::get('user/logout', 'App\Http\Controllers\Front\CustomerAuthController@logout')->name('user.logout');
	Route::get('verifyAccountProcess', 'App\Http\Controllers\Front\UserController@sendToken')->name('email.send');
	Route::get('user/editAddress/{id}', 'App\Http\Controllers\Front\AddressController@edit')->name('editAddress');
	Route::post('user/update/{id?}', 'App\Http\Controllers\Front\AddressController@update')->name('address.update');
	Route::get('user/wishlists', 'App\Http\Controllers\Front\WishlistController@wishlists')->name('user.wishlists');
	Route::post('verifyAccountProcess', 'App\Http\Controllers\Front\UserController@sendToken')->name('email.send');
	Route::post('sendToken/{id}', 'App\Http\Controllers\Front\UserController@sendToken')->name('verifyInformation');
	Route::post('user/placeorder', 'App\Http\Controllers\Front\OrderController@placeOrder')->name('user.placeorder');
	Route::post('user/rescheduleOrder', 'App\Http\Controllers\Front\OrderController@rescheduleOrder')->name('user.rescheduleOrder'); // Added by Ovi
	Route::get('user/newsLetter', 'App\Http\Controllers\Front\ProfileController@newsLetter')->name('user.newsLetter');
	Route::get('user/verify_account', 'App\Http\Controllers\Front\UserController@verifyAccount')->name('user.verify');
	Route::post('wishlist/update', 'App\Http\Controllers\Front\WishlistController@updateWishlist')->name('addWishlist');
	Route::post('verifTokenProcess', 'App\Http\Controllers\Front\UserController@verifyToken')->name('user.verifyToken');
	Route::get('user/addressBook', 'App\Http\Controllers\Front\AddressController@index')->name('user.addressBook');
	Route::get('user/wallet', 'App\Http\Controllers\Front\WalletController@index')->name('user.wallet');
	Route::get('user/wallet/refreshBalance/{id?}', 'App\Http\Controllers\Front\WalletController@refreshWalletbalance')->name('user.wallet.refreshBalance');
	Route::post('user/wallet/credit', 'App\Http\Controllers\Front\WalletController@creditWallet')->name('user.creditWallet');
	Route::post('wallet/transfer/user/verify', 'App\Http\Controllers\Front\WalletController@walletTransferUserVerify')->name('wallet.transfer.user.verify');
	Route::post('wallet/transfer/confirm', 'App\Http\Controllers\Front\WalletController@walletTransferConfirm')->name('wallet.transfer.confirm');
	Route::get('user/loyalty', 'App\Http\Controllers\Front\LoyaltyController@index')->name('user.loyalty');
	Route::post('wallet/payment/option/list', 'App\Http\Controllers\Front\WalletController@paymentOptions')->name('wallet.payment.option.list');
	Route::get('wallet/addMoney', 'App\Http\Controllers\Front\WalletController@addWalletAmount');
	Route::get('user/deleteAddress/{id}', 'App\Http\Controllers\Front\AddressController@delete')->name('deleteAddress');
	Route::post('user/updateAccount', 'App\Http\Controllers\Front\ProfileController@updateAccount')->name('user.updateAccount');
	Route::post('user/updateTimezone', 'App\Http\Controllers\Front\ProfileController@updateTimezone')->name('user.updateTimezone');
	Route::get('user/editAccount', 'App\Http\Controllers\Front\ProfileController@editAccount')->name('user.editAccount');
	Route::get('user/sendRefferal', 'App\Http\Controllers\Front\ProfileController@showRefferal')->name('user.sendRefferal');
	Route::get('wishlist/remove/{sku}', 'App\Http\Controllers\Front\WishlistController@removeWishlist')->name('removeWishlist');
	Route::get('user/changePassword', 'App\Http\Controllers\Front\ProfileController@changePassword')->name('user.changePassword');
	Route::post('user/placeorder/make', 'App\Http\Controllers\Front\OrderController@makePayment')->name('placeorder.makePayment');
	Route::post('user/sendRefferalCode', 'App\Http\Controllers\Front\ProfileController@sendRefferalCode')->name('user.sendEmail');
	Route::get('user/resetSuccess', 'App\Http\Controllers\Front\CustomerAuthController@resetSuccess')->name('customer.resetSuccess');
	Route::post('verify/promocode', 'App\Http\Controllers\Front\PromoCodeController@postVerifyPromoCode')->name('verify.promocode');
	Route::post('remove/promocode', 'App\Http\Controllers\Front\PromoCodeController@postRemovePromoCode')->name('remove.promocode');
	Route::get('order/success/{order_id}', 'App\Http\Controllers\Front\OrderController@getOrderSuccessPage')->name('order.success');
	Route::get('order/return/success', 'App\Http\Controllers\Front\OrderController@getOrderSuccessReturnPage')->name('order.return.success');

	Route::post('user/editorder', 'App\Http\Controllers\Front\OrderController@editOrderByUser')->name('user.editorder');
	Route::post('user/discardeditorder', 'App\Http\Controllers\Front\OrderController@discardEditOrderByUser')->name('user.discardeditorder');

	Route::post('promocode/list', 'App\Http\Controllers\Front\PromoCodeController@postPromoCodeList')->name('verify.promocode.list');
	Route::post('promocode/validate_code', 'App\Http\Controllers\Front\PromoCodeController@validate_code')->name('verify.promocode.validate_code');
	Route::post('payment/option/list', 'App\Http\Controllers\Front\PaymentController@index')->name('payment.option.list');
	Route::get('user/setPrimaryAddress/{id}', 'App\Http\Controllers\Front\AddressController@setPrimaryAddress')->name('setPrimaryAddress');
	Route::post('user/submitPassword', 'App\Http\Controllers\Front\ProfileController@submitChangePassword')->name('user.submitChangePassword');
	Route::get('user/wallet/history', 'App\Http\Controllers\Front\WalletController@index')->name('user.walletHistory');
	Route::get('user/subscription/plans', 'App\Http\Controllers\Front\UserSubscriptionController@getSubscriptionPlans')->name('user.subscription.plans');
	Route::get('user/subscription/select/{slug}', 'App\Http\Controllers\Front\UserSubscriptionController@selectSubscriptionPlan')->name('user.subscription.plan.select');
	Route::post('user/subscription/purchase/{slug}', 'App\Http\Controllers\Front\UserSubscriptionController@purchaseSubscriptionPlan')->name('user.subscription.plan.purchase');
	Route::post('user/subscription/cancel/{slug}', 'App\Http\Controllers\Front\UserSubscriptionController@cancelSubscriptionPlan')->name('user.subscription.plan.cancel');
	Route::get('user/subscription/checkActive/{slug}', 'App\Http\Controllers\Front\UserSubscriptionController@checkActiveSubscription')->name('user.subscription.plan.checkActive');

	// Refer and Earn Module
	Route::name('refer-earn.')->group(function () {
		Route::get('user/refer-earn', 'App\Http\Controllers\Front\InfluencerReferAndEarnController@index')->name('index');
		Route::get('user/get-refer-earn-form/{id}', 'App\Http\Controllers\Front\InfluencerReferAndEarnController@getReferEarnForm')->name('form');
		Route::post('user/save-refer-earn-form', 'App\Http\Controllers\Front\InfluencerReferAndEarnController@save')->name('save');
		Route::post('user/update-refer-code', 'App\Http\Controllers\Front\InfluencerReferAndEarnController@updateRefferalCode')->name('updateRefferalCode');
	});
	Route::post('user/save_fcm_token', 'App\Http\Controllers\Front\ProfileController@save_fcm')->name('user.save_fcm');
	// Rating & review
	Route::group(['prefix' => 'rating'], function () {
		Route::post('update-product-rating', 'App\Http\Controllers\Front\RatingController@updateProductRating')->name('update.order.rating');
		Route::get('get-product-rating', 'App\Http\Controllers\Front\RatingController@getProductRating')->name('get-product-rating-details');

		Route::post('update-driver-rating', 'App\Http\Controllers\Front\RatingController@updateDriverRating')->name('update.driver.rating');
		Route::get('get-driver-rating', 'App\Http\Controllers\Front\RatingController@getDriverRating')->name('get-driver-rating-details');
		Route::post('driver-agent-rating', 'App\Http\Controllers\Api\v1\RatingController@driverAgentRating')->name('driver-agent-rating');
	});
	// Return product
	Route::group(['prefix' => 'return-order'], function () {
		Route::get('get-order-data-in-model', 'App\Http\Controllers\Front\ReturnOrderController@getOrderDatainModel')->name('getOrderDatainModel');
		Route::get('get-replace-order-data-in-model', 'App\Http\Controllers\Front\ReturnOrderController@getReplaceOrderDatailModel')->name('getReplaceOrderDatailModel');
		Route::get('get-return-products', 'App\Http\Controllers\Front\ReturnOrderController@getReturnProducts')->name('get-return-products');
		Route::get('get-replace-products', 'App\Http\Controllers\Front\ReturnOrderController@getReplaceProducts')->name('get-replace-products');
		Route::post('update-product-return', 'App\Http\Controllers\Front\ReturnOrderController@updateProductReturn')->name('update.order.return');
		Route::post('update-product-replace', 'App\Http\Controllers\Front\ReturnOrderController@updateProductReplace')->name('update.order.replace');

		Route::get('get-vendor-order-for-cancel', 'App\Http\Controllers\Front\ReturnOrderController@getVendorOrderForCancel')->name('get-vendor-order-for-cancel');
		Route::post('vendor-order-for-cancel', 'App\Http\Controllers\Front\ReturnOrderController@vendorOrderForCancelSingleProduct')->name('order.cancel.customer');

		Route::post('vendor-order-for-cancel-req', 'App\Http\Controllers\Front\ReturnOrderController@vendorOrderForCancelReq')->name('order.cancel.req.customer');

		Route::get('get-order-rental-data-in-model', 'App\Http\Controllers\Front\ReturnOrderController@getOrderRentalDatainModel')->name('getOrderRentalDataInModel');
		Route::post('update-rental-product-return', 'App\Http\Controllers\Front\ReturnOrderController@updateRentalProductReturn')->name('update.rental.product.return');

		Route::get('get-replace-order-data-in-model', 'App\Http\Controllers\Front\ReturnOrderController@getReplaceOrderDatailModel')->name('getReplaceOrderDatailModel');
		Route::get('get-replace-products', 'App\Http\Controllers\Front\ReturnOrderController@getReplaceProducts')->name('get-replace-products');
		Route::post('update-product-replace', 'App\Http\Controllers\Front\ReturnOrderController@updateProductReplace')->name('update.order.replace');

	});
	// Rental Extend Routes
	Route::group(['prefix' => 'extend-durartion'], function () {
		Route::get('get-order-vendor-product-duration-data-in-model', 'App\Http\Controllers\Front\ExtendOrderController@getOrderProductDurationDatainModel')->name('getOrderProductDurationDatainModel');
	});
	// Return product
	Route::group(['prefix' => 'looking'], function () {
		Route::get('/', 'App\Http\Controllers\Front\BookingController@index')->name('bookingIndex');
		Route::get('details/{id?}', 'App\Http\Controllers\Front\BookingController@bookingDetails')->name('front.booking.details');
		Route::post('orderPlaceDetails/{id}', 'App\Http\Controllers\Front\BookingController@orderPlaceDetails')->name('front.booking.orderplacedetails');

		Route::get('payment/options', 'App\Http\Controllers\Front\PickupDeliveryController@getPaymentOptions');
		Route::post('create-order', 'App\Http\Controllers\Front\PickupDeliveryController@createOrder');
		Route::post('cart/updateQuantity', 'App\Http\Controllers\Front\CartController@updateQuantity');
		Route::post('promo-code/list', 'App\Http\Controllers\Front\PickupDeliveryController@postPromoCodeList');
		Route::post('promo-code/remove', 'App\Http\Controllers\Front\PickupDeliveryController@postRemovePromoCode');
		Route::post('product-detail/{id}', 'App\Http\Controllers\Front\PickupDeliveryController@postCabProductById');
		Route::post('get-list-of-vehicles-old/{id}', 'App\Http\Controllers\Front\PickupDeliveryController@getListOfVehicles');
		Route::post('vendor/list/{category_id}', 'App\Http\Controllers\Front\PickupDeliveryController@postVendorListByCategoryId')->name('pickup-delivery-route');
		Route::post('get-list-of-vehicles/{vid}/{cid?}', 'App\Http\Controllers\Front\PickupDeliveryController@productsByVendorInPickupDelivery');
		Route::post('order-tracking-details', 'App\Http\Controllers\Front\PickupDeliveryController@getOrderTrackingDetails')->name('bookingIndex');
		Route::post('promo-code/verify', 'App\Http\Controllers\Front\PickupDeliveryController@postVerifyPromoCode')->name('verify.cab.booking.promo-code');
		Route::get('get-product-order-form', 'App\Http\Controllers\Front\PickupDeliveryController@getProductOrderForm')->name('get-product-order-form');

        Route::post('create/user/bid_ride_request', 'App\Http\Controllers\Front\PickupDeliveryController@createBidRideRequest')->name('createBid');
        Route::post('order-ride-bid-details', 'App\Http\Controllers\Front\PickupDeliveryController@getBidsRelatedToOrderRide')->name('getBidsRelatedToOrderRide');
        Route::post('accept-ride-bid', 'App\Http\Controllers\Front\PickupDeliveryController@acceptBidsRelatedToBidRideOrderRide')->name('acceptBidByCustomer');



	});
	Route::post('upload-file', 'App\Http\Controllers\Front\RatingController@uploadFile')->name('uploadfile');
	//Passbase
	Route::get('passbase/page', 'App\Http\Controllers\Front\PassbaseController@index')->name('passbase.page');
	Route::match(['get', 'post'], 'passbase/store', 'App\Http\Controllers\Front\PassbaseController@storeAuthkey')->name('passbase.store');
	Route::get('user/chat/userVendor/{room_id?}', 'App\Http\Controllers\Front\ChatController@UservendorChat')->name("userChat.UservendorChat");
	Route::get('user/chat/userAgent/{room_id?}', 'App\Http\Controllers\Front\ChatController@UserAgentChat')->name("userChat.UserAgentChat");
	Route::get('user/chat/userToUser/{room_id?}', 'App\Http\Controllers\Front\ChatController@UserToUserChat')->name("userChat.UserToUserChat");

	Route::post('user/chat/fetchOrderDetail', 'App\Http\Controllers\Front\ChatController@fetchOrderDetail')->name('userChat.fetchOrderDetail');
	Route::post('user/chat/startChat', 'App\Http\Controllers\Front\ChatController@startChat')->name('userChat.startChat');

	//Route::get('azulpay', 'App\Http\Controllers\Front\AzulPaymentController@beforePayment')->name('beforePayment');
    //bidding system
	Route::get('user/bidRequest', [BidController::class, 'index'])->name('user.bidRequest');
	Route::POST('user/bidUpdatePdf', [BidController::class, 'uploadPrescription'])->name('bid.update_pdf');
	Route::get('bidding/make', [BidController::class, 'index'])->name('bid.index');
	Route::get('bid/accept/{id?}/{vid?}', [BidController::class, 'bidAccept'])->name('bid.accept');
	Route::get('bid/reject/{id?}/{vid?}', [BidController::class, 'bidReject'])->name('bid.reject');
	Route::post('store', [BidController::class, 'store'])->name('bid.store');
	Route::get('bid/Details/{id?}', [BidController::class, 'bidDetails'])->name('bid.details');
	Route::post('add/bid/prescription', [BidController::class, 'uploadPrescription'])->name('bid.uploadPrescription');  //add bidding prescription
	Route::post('get/bid/prescription', [BidController::class, 'getPrescription'])->name('getPrescription'); //get bedding prescription
	Route::get('product-search', [BidController::class, 'search'])->name('searchProduct'); //vendor product search
	Route::get('bid/add/to/cart/{id}', [CartController::class, 'initCart'])->name('bidding-cart');

	/**
	 * booking routes
	 */
	Route::post('booking/checkProductAvailibility', 'App\Http\Controllers\Front\Booking\ProductBookingController@checkProductAvailibility')->name('product-booking.checkProductAvailibility');   # update all product actions

	// gift card
	Route::get('user/giftCard', 'App\Http\Controllers\Front\giftCard\GiftcardController@getGiftCard')->name("giftCard.index");
	Route::get('user/giftCard/payment/{id}', 'App\Http\Controllers\Front\giftCard\GiftcardController@selectGiftCardPayment')->name('giftCard.paymentList');
	Route::get('user/giftCard/list', 'App\Http\Controllers\Front\giftCard\GiftcardController@postGiftCardLisTCart')->name('giftCard.cart.list');
	Route::post('verify/giftCard', 'App\Http\Controllers\Front\giftCard\GiftcardController@postVerifyGiftCardCode')->name('verify.giftCard');
	Route::post('remove/giftCard', 'App\Http\Controllers\Front\giftCard\GiftcardController@RemoveGiftCardCode')->name('remove.giftCard');
	Route::get('user/giftCard/mailTest', 'App\Http\Controllers\Front\giftCard\GiftcardController@textGiftMail')->name('giftCard.mail');


	Route::resource('posts', 'App\Http\Controllers\Front\PostController');
	Route::get('get-attributes', 'App\Http\Controllers\Front\PostController@getCategoryAttributes')->name("category.attributes");
	/**
	 * booking routes
	 */
	Route::post('booking/checkProductAvailibility', 'App\Http\Controllers\Front\Booking\ProductBookingController@checkProductAvailibility')->name('product-booking.checkProductAvailibility');   # update all product actions

});
