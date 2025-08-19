<?php

use App\Http\Controllers\apicontroller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});


Route::post('/add',[apicontroller::class,'adds']);
Route::get('/dat',[apicontroller::class,'gets']);
Route::get('/get/{id}',[apicontroller::class, 'getdata']);
Route::post('/edit/{id}',[apicontroller::class,'edits']);
Route::delete('/delete/{id}',[apicontroller::class,'dele']);