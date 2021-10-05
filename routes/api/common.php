<?php

Route::group([], function(){

	Route::get(
		'ajax/{name}', 'AjaxController@get'
	)->name('get-ajax');
	
	Route::post(
		'ajax/{name}', 'AjaxController@post'
	)->name('post-ajax');

});
