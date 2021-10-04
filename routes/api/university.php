<?php

Route::post(
	'auth/login', 'AuthController@login'
)->name('auth.login');

Route::get(
	'auth/check', 'AuthController@auth_check'
)->name('auth.check');


Route::get(
	'auth/get_country_list', 'AuthController@get_country_list'
)->name('auth.get_country_list');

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
