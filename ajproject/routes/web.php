<?php

use App\Http\Controllers\ajcontroller;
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

Route::get('/ajreg',[ajcontroller::class,'reg']);
Route::post('/ins', [ajcontroller::class, 'adds']);
Route::get('/ajview',[ajcontroller::class,'views']);
Route::get('/ajj',[ajcontroller::class,'ajj']);
Route::get('/del/{id}',[ajcontroller::class,'dele']);
Route::get('/edt/{id}',[ajcontroller::class,'edits']);
Route::post('/ins/{id}', [ajcontroller::class, 'update']);

