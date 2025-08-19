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

Route::get('/reg',[RegController::class,'reg']);
Route::post('/add',[RegController::class,'adds']);
Route::get('/views',[RegController::class,'gets']);
Route::get('/del/{id}',[regcontroller::class,'dele']);
Route::get('/edit/{id}',[regcontroller::class,'edits']);
Route::post('/update/{id}',[regcontroller::class,'upd']);