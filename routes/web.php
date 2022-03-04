<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Auth::routes();

//Route::get('/', 'HomeController@index')->name('home');
//Route::get('/agent', 'Agent\AgentController@index')->name('agent');

Route::get(
    '/', 'University\HomeController@uni_uclan@index'
)->name('home');

Route::get(
    '/agent', 'Agent\AgentController@uclan_agent'
)->name('agent');

Route::group([
    'namespace'=>'University'
], function(){
    Route::get('/uni', 'HomeController@index');
    Route::get('/uclan', 'HomeController@uni_uclan');
});

Route::get('/uni/agent', 'Agent\AgentController@index');

Route::get(
    '/uclan/agent', 'Agent\AgentController@uclan_agent'
)->name('uclan.agent');

Route::get('/test', 'HomeController@test');

Route::get(
    '/test-emails/{name}', 'HomeController@test_emails'
)->name('test-emails');


Route::get('/download/{name}/{hash_args}', 'DownloadController@index');
