<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FirstController;
use App\Http\Controllers\newcontroller;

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

Route::get('/first', [FirstController::class, 'sample']);
Route::get('/second',[FirstController::class,'sample1']);
Route::post('/add',[FirstController::class,'adds']);
Route::get('/view',[FirstController::class,'gets']);
Route::get('/del/{id}',[FirstController::class,'del']);
Route::get('/edit/{id}', [FirstController::class, 'edits']);
Route::post('/update/{id}',[FirstController::class,'upd']);


Route::get('/new',[newcontroller::class,'new']);
Route::post('/addd',[newcontroller::class,'addss']);
Route::get('/views',[newcontroller::class,'gett']);
Route::get('/editt/{id}',[newcontroller::class,'edt']);
Route::post('/updates/{id}',[newcontroller::class,'updt']);
Route::get('/dele/{id}',[newcontroller::class,'dele']);