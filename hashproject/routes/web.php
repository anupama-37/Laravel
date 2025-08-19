<?php

use App\Http\Controllers\HashController;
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

Route::get('/', function () {
    return view('welcome');
});


Route::get('/reg',[HashController::class,'reghash']);
Route::post('/add',[HashController::class,'addhash']);
Route::get('/log',[HashController::class,'logview']);
Route::post('/login',[HashController::class,'logs']);
Route::get('/home',[HashController::class,'home']);