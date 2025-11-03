<?php

// ADMIN LANGUAGE SWITCH
Route::group(['middleware' => ['domain', 'webAuth'], 'prefix' => '/common'], function () {
    Route::post('chat/sendNotificationToUser', 'App\Http\Controllers\Front\ChatDispatcherNotificationController@sendNotificationToUser')->name('chat.sendNotificationToUser');
    Route::get('/s3-sign', 'App\Http\Controllers\Front\ChatDispatcherNotificationController@signAws');
});
