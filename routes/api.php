<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\Admin\TerceroController;
use App\Http\Controllers\MotivosNoVentaController;
use App\Http\Controllers\DescuentosController;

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

// Route::middleware('auth:api')->get('/user', function (Request $request) {
//     return $request->user();
// });
Route::post('auth/login', [App\Http\Controllers\Api\AuthController::class, 'login']);

Route::group(['middleware' => ['apiJwt']], function(){
    Route::post('auth/logout', [App\Http\Controllers\Api\AuthController::class, 'logout']);
    Route::get('users', [App\Http\Controllers\Api\UserController::class, 'index']);
	Route::get('listarClientesApi/{idVendedor}', [App\Http\Controllers\Admin\TerceroController::class, 'listarClientesApi']);
});


