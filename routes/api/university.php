<?php

Route::post(
	'auth/login', 'AuthController@login'
)->name('auth.login');

Route::get(
	'auth/check', 'AuthController@auth_check'
)->name('auth.check');

Route::post(
	'auth/logout', 'AuthController@logout'
)->name('auth.logout');

Route::get(
	'auth/get_country_list', 'AuthController@get_country_list'
)->name('auth.get_country_list');

Route::post(
	'auth/send_reset_link', 'AuthController@send_reset_link'
)->name('auth.send_reset_link');

Route::post(
	'auth/set_new_password', 'AuthController@set_new_password'
)->name('auth.set_new_password');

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
