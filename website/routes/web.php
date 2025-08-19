<?php

use App\Http\Controllers\RegController;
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

Route::get('/reg',[RegController::class,'regform']);
Route::post('/add',[RegController::class,'Regadd']);
Route::get('/regview',[RegController::class,'reget']);
Route::get('/del/{id}',[RegController::class,'regdel']);
Route::get('/regedit/{id}',[RegController::class,'regedits']);
Route::post('/regupdate/{id}',[RegController::class,'regupd']);