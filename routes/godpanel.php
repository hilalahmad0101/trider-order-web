<?php
Route::group(['prefix' => '/godpanel'], function () {
	Route::get('login', function(){return view('godpanel/login');});
	Route::post('login','App\Http\Controllers\Godpanel\LoginController@Login')->name('god.login');
	Route::middleware(['middleware' => 'auth:admin'])->group(function () {
        
		Route::resource('client','App\Http\Controllers\Godpanel\ClientController');
		Route::resource('map','App\Http\Controllers\Godpanel\MapProviderController');
		Route::resource('sms','App\Http\Controllers\Godpanel\SmsProviderController');
		Route::resource('language','App\Http\Controllers\Godpanel\LanguageController');
		Route::resource('currency','App\Http\Controllers\Godpanel\CurrencyController');
		Route::post('delete/client/{id}', 'App\Http\Controllers\Godpanel\ClientController@remove');
		Route::get('map/destroy/{id}', 'App\Http\Controllers\Godpanel\MapProviderController@destroy');
		Route::get('sms/destroy/{id}', 'App\Http\Controllers\Godpanel\SmsProviderController@destroy');
		Route::post('/logout', 'App\Http\Controllers\Godpanel\LoginController@logout')->name('god.logout');
		Route::get('dashboard','App\Http\Controllers\Godpanel\DashBoardController@index')->name('god.dashboard');
		
		Route::post('migrateDefaultData/{id}', 'App\Http\Controllers\Godpanel\ClientController@migrateDefaultData')->name('client.migrateDefaultData');
		Route::post('singleVendorSetting/{id}', 'App\Http\Controllers\Godpanel\ClientController@singleVendorSetting')->name('client.update_single_vendor');

		/**socket url update */
		Route::post('socketUpdate/{id}', 'App\Http\Controllers\Godpanel\ClientController@socketUrl')->name('client.socketUpdate');
		Route::post('socketUpdateAction/{id}', 'App\Http\Controllers\Godpanel\ClientController@socketUpdateAction')->name('client.socketUpdateAction');
		/**socket url update */

		Route::post('exportDb/{dbname}', 'App\Http\Controllers\Godpanel\ClientController@exportDb')->name('client.exportdb');
        

		Route::get('dashboard', 'App\Http\Controllers\Godpanel\DashBoardController@dashboard')->name('dashboard');

		Route::get('billingplans', 'App\Http\Controllers\Godpanel\billingController@getBillingPlans')->name('billingplans');
		Route::post('billingplans/save/{slug?}', 'App\Http\Controllers\Godpanel\billingController@saveBillingPlan')->name('billingplans.save');
		Route::get('billingplans/edit/{slug}', 'App\Http\Controllers\Godpanel\billingController@editBillingPlan')->name('billingplans.edit');
        Route::post('billingplans/updateStatus/{slug}', 'App\Http\Controllers\Godpanel\billingController@updateBillingPlanStatus')->name('billingplans.updateStatus');

		Route::get('billingtimeframes', 'App\Http\Controllers\Godpanel\billingController@getBillingTimeframe')->name('billingtimeframes');
		Route::post('billingtimeframes/save/{slug?}', 'App\Http\Controllers\Godpanel\billingController@saveBillingTimeframe')->name('billingtimeframes.save');
		Route::get('billingtimeframes/edit/{slug}', 'App\Http\Controllers\Godpanel\billingController@editBillingTimeframe')->name('billingtimeframes.edit');
        Route::post('billingtimeframes/updateStatus/{slug}', 'App\Http\Controllers\Godpanel\billingController@updateBillingTimeframeStatus')->name('billingtimeframes.updateStatus');

		Route::get('billingpricings', 'App\Http\Controllers\Godpanel\billingController@getBillingPricing')->name('billingpricing');
		Route::post('billingpricings/save/{slug?}', 'App\Http\Controllers\Godpanel\billingController@saveBillingPricing')->name('billingpricing.save');
		Route::get('billingpricings/edit/{slug}', 'App\Http\Controllers\Godpanel\billingController@editBillingPricing')->name('billingpricing.edit');
        Route::post('billingpricings/updateStatus/{slug}', 'App\Http\Controllers\Godpanel\billingController@updateBillingPricingStatus')->name('billingpricing.updateStatus');

		Route::get('democlients', 'App\Http\Controllers\Godpanel\billingController@getDemoClientList')->name('democlients');
		Route::get('clientsubscriptions', 'App\Http\Controllers\Godpanel\billingController@getClientSubscription')->name('clientsubscription');
		Route::get('clientsubscriptions/add', 'App\Http\Controllers\Godpanel\billingController@addClientSubscription')->name('clientsubscription.add');
		Route::post('clientsubscriptions/save', 'App\Http\Controllers\Godpanel\billingController@saveClientSubscription')->name('clientsubscription.save');
		Route::get('clientsubscriptions/filter', 'App\Http\Controllers\Godpanel\billingController@filter')->name('clientsubscription.filter');
		Route::get('clientsubscriptions/edit/{slug}', 'App\Http\Controllers\Godpanel\billingController@editClientSubscription')->name('clientsubscription.edit');
		Route::post('clientsubscriptions/update/{slug}', 'App\Http\Controllers\Godpanel\billingController@updateClientSubscription')->name('clientsubscription.update');
		Route::get('getclientbillingdetails/{clientid}/{plantype}', 'App\Http\Controllers\Godpanel\billingController@getclientbillingdetails')->name('getclientbillingdetails.details');
		Route::get('deleteclientsubscription/{slug}', 'App\Http\Controllers\Godpanel\billingController@deleteClientSubscription')->name('clientsubscription.delete');
		Route::get('clientsubscriptions/editpayment/{slug}', 'App\Http\Controllers\Godpanel\billingController@editSubscriptionPayment')->name('clientsubscription.editpayment');
		Route::post('clientsubscriptions/updatepayment', 'App\Http\Controllers\Godpanel\billingController@updateClientSubscriptionPayment')->name('clientsubscription.updatepayment');

		/** 24 june 2022  chatsocket crud */
		Route::get('chatsocket', 'App\Http\Controllers\Godpanel\chatSocketController@chatsocket')->name('chatsocket');
		Route::post('chatsocket/save/{id?}', 'App\Http\Controllers\Godpanel\chatSocketController@chatsocketSave')->name('chatsocket.save');
		Route::get('chatsocket/edit/{id}', 'App\Http\Controllers\Godpanel\chatSocketController@editchatsocket')->name('chatsocket.edit');
		Route::post('chatsocket/upDateSocket/{id}', 'App\Http\Controllers\Godpanel\chatSocketController@upDateSocket')->name('chatsocket.upDateSocket');
        Route::post('chatsocket/upDateSocketStatus/{id}', 'App\Http\Controllers\Godpanel\chatSocketController@upDateSocketStatus')->name('chatsocket.upDateSocketStatus');
		Route::get('chatsocket/deleteSocketUrl/{id}', 'App\Http\Controllers\Godpanel\chatSocketController@deleteSocketUrl')->name('chatsocket.delete');

		/** */
		
	});
});