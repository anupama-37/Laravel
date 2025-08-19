<?php

use App\Http\Controllers\AppController;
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

Route::get('/reg',[AppController::class,'regpage']);
Route::post('/add',[AppController::class,'regadd']);
Route::get('/userlog',[AppController::class,'logpage']);
Route::post('/addlog',[AppController::class,'logadd']);
Route::get('/users', [AppController::class, 'usersview']);
Route::get('/delete/{id}',[AppController::class,'userdele']);
Route::get('/edit/{id}',[AppController::class,'editpage']);
Route::post('/update/{id}',[AppController::class,'useredit']);
