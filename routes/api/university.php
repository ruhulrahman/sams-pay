<?php

Route::post(
	'auth/login', 'AuthController@login'
)->name('auth.login');

Route::post(
	'auth/check', 'AuthController@auth_check'
)->name('auth.check');

Route::group([
    'middleware'=>['auth:sanctum'],
], function(){

	Route::get(
		'ajax/{name}', 'AjaxController@get'
	)->name('get-ajax');
	
	Route::post(
		'ajax/{name}', 'AjaxController@post'
	)->name('post-ajax');

});
