<?php

Route::post(
	'auth/login', 'AuthController@login'
)->name('auth.login');

Route::post(
	'auth/signup', 'AuthController@signup'
)->name('auth.signup');

Route::get(
	'auth/get_agent_invitation_data_by_signup_token', 'AuthController@signup_token_verification'
)->name('auth.signup_token_verification');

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
