<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});

Route::group([
    'namespace'=>'Api\V1\University',
    'prefix'=>'v1/university',
    'as'=>'api.v1.university'
], __DIR__.'/api/university.php');

Route::group([
    'namespace'=>'Api\V1\Agent',
    'prefix'=>'v1/agent',
    'as'=>'api.v1.agent'
], __DIR__.'/api/agent.php');

Route::group([
    'namespace'=>'Api\V1\Common',
    'prefix'=>'v1/common',
    'as'=>'api.v1.common'
], __DIR__.'/api/common.php');

Route::group([
    'namespace'=>'Api\V1\Uclan',
    'prefix'=>'v1/uclan',
    'as'=>'api.v1.uclan'
], __DIR__.'/api/uclan.php');
