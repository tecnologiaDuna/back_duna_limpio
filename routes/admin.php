<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\Admin\TercerosController;
use App\Http\Controllers\DescuentosController;
use App\Http\Controllers\InventarioController;

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
|
| Here is where you can register admin routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "admin" middleware group. Now create something great!
|
*/



Route::get('/', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('admin.index');

Route::get('admin.user.create', [App\Http\Controllers\Admin\DashboardController::class, 'create'])->name('admin.user.create');

Route::resource('users', UserController::class )->only(['index','edit','update'])->names('admin.users');

Route::resource('roles', RoleController::class )->names('admin.roles'); 

//INVENTARIOS

