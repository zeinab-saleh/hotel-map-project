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
Route::get('/register', function () {
    return file_get_contents(public_path('frontend/register.html'));
});

Route::get('/login', function () {
    return file_get_contents(public_path('frontend/login.html'));
});

Route::get('/map', function () {
    return file_get_contents(public_path('frontend/map.html'));
});

Route::get('/', function () {
    return view('welcome');
});
