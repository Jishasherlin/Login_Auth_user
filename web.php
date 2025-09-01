<?php

use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
})->name('home');
Route::get('/login',[LoginController::class, 'login'])->name('login');
Route::post('/login',[LoginController::class, 'loginPost'])->name('login.post');
Route::get('/register',[LoginController::class, 'register'])->name('register');
Route::post('/register',[LoginController::class, 'registerPost'])->name('register.post');
Route::get('/logout',[LoginController::class, 'logout'])->name('logout');