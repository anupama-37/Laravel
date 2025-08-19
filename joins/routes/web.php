<?php

use App\Http\Controllers\regcontroller;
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

Route::get('/reg',[regcontroller::class,'regform']);
Route::post('/adds', [regcontroller::class, 'regadd']);
Route::get('/views',[regcontroller::class,'gets']);
Route::get('/del/{id}',[regcontroller::class,'dele']);
Route::get('/edit/{id}',[regcontroller::class,'edits']);
Route::post('/update/{id}',[regcontroller::class,'upd']);