<?php

use App\Http\Controllers\sessioncontroller;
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


Route::get('/reg',[sessioncontroller::class,'formreg']);
Route::post('/add',[sessioncontroller::class,'adds']);
Route::get('/view',[sessioncontroller::class,'views']);
Route::get('/del/{id}',[sessioncontroller::class,'dele']);
Route::get('/edit/{id}',[sessioncontroller::class,'edits']);
Route::post('/update/{id}',[sessioncontroller::class,'upd']);