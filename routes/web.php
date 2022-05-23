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

Route::domain(
    'uclan.samspay.co.uk'
)->group(function(){

    Route::get('/', 'University\HomeController@uni_uclan');
    Route::get('/agent', 'Agent\AgentController@uclan_agent');

});

//Route::get('/', 'HomeController@index')->name('home');
Route::get('/', 'HomeController@index_v2')->name('home');

Route::post('contact-us', 'HomeController@post_contact_us');

Route::get('/uclan', function(){
    return Redirect::away('https://uclan.samspay.co.uk');
});

Route::get('/uclan/agent', function(){
    return Redirect::away('https://uclan.samspay.co.uk/agent');
});

/* 
Route::group([
    'namespace'=>'University'
], function(){
    Route::get('/uclan', 'HomeController@uni_uclan');
});


Route::get(
    '/uclan/agent', 'Agent\AgentController@uclan_agent'
)->name('uclan.agent');

 */

/*
Route::get('/agent', 'Agent\AgentController@index')->name('agent');

Route::get(
    '/', 'University\HomeController@uni_uclan'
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

Route::get('/test', 'HomeController@test');

Route::get(
    '/test-emails/{name}', 'HomeController@test_emails'
)->name('test-emails');
 */


Route::get('/download/{name}/{hash_args}', 'DownloadController@index');

Route::domain(
    'demo.samspay.co.uk'
)->group(function(){

    Route::get('/', 'University\HomeController@uni_uclan');
    Route::get('/agent', 'Agent\AgentController@uclan_agent');

});
