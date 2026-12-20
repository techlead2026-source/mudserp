<?php

use Illuminate\Support\Facades\Route;
//use App\Http\Controllers\Auth\RegisterController;
//use App\Http\Controllers\Auth\LoginController;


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


Route::get('/', function () {
    return view('welcome');
});


//Route::get('home', [App\Http\Controllers\HomeController::class, 'home'])->name('home');

Route::get('register', [App\Http\Controllers\Auth\RegisterController::class, 'register'])->name('register');
Route::post('register', [App\Http\Controllers\Auth\RegisterController::class, 'store'])->name('register');

Route::get('login', [App\Http\Controllers\Auth\LoginController::class, 'login'])->name('login');
Route::post('login', [App\Http\Controllers\Auth\LoginController::class, 'authenticate'])->name('login');
Route::get('logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');

Route::get('forget-password', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'getEmail'])->name('forget-password');
Route::post('forget-password', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'postEmail'])->name('forget-password');

Route::group(['middleware' => 'auth'], function (){
    Route::get('dashboard', [App\Http\Controllers\DashboardController::class, 'dashboard'])->name('dashboard');

    Route::get('category', [App\Http\Controllers\ItemController::class, 'category'])->name('category');
    Route::get('sub-category', [App\Http\Controllers\ItemController::class, 'sub_category'])->name('sub-category');
    Route::get('items', [App\Http\Controllers\ItemController::class, 'items'])->name('items');
});