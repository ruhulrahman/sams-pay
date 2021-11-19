<?php

Route::post(
	'auth/login', 'AuthController@login'
)->name('auth.login');

Route::post(
	'auth/signup', 'AuthController@signup'
)->name('auth.signup');

Route::post(
	'auth/logout', 'AuthController@logout'
)->name('auth.logout');

Route::get(
	'auth/get_agent_invitation_data_by_signup_token', 'AuthController@signup_token_verification'
)->name('auth.signup_token_verification');

Route::post(
	'auth/password_validation_check', 'AuthController@password_validation_check'
)->name('auth.password_validation_check');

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
