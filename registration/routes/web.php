<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegController;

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

Route::get('/reg', [RegController::class, 'reg']);
Route::post('/add',[RegController::class,'adds']);
Route::get('/view',[RegController::class,'gets']);
Route::get('/del/{id}',[RegController::class,'del']);
Route::get('/edit/{id}',[RegController::class,'edits']);
Route::post('/update/{id}',[RegController::class,'upd']);

