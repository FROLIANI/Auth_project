<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', [UserController::class,'login'])->name('login');
Route::get('/signup', [UserController::class,'register'])->name('register');
Route::post('/logincheck', [UserController::class, 'logincheck'])->name('logincheck');
Route::post('/signup',[UserController::class, 'registercheck'])->name('registercheck');

Route::middleware(['auth'])->group(function(){
Route::get('/dashboard', [UserController::class,'goDashboard'])->name('dashboard');
Route::get('/user', [UserController::class,'userdashboard'])->name('userdashboard');
Route::get('/admin', [UserController::class,'admindashboard'])->name('admindashboard');
Route::post('/logout', [UserController::class,'logout'])->name('logout');
});


