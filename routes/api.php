<?php

use App\Http\Controllers\MobiliarioController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EdificioController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('mobiliarios',[MobiliarioController::class,'index'])->name('mobiliario.index');
Route::post('guardar', [MobiliarioController::class,'store'])->name('mobiliario.store');
Route::get('mostrar/{mobiliario}', [ MobiliarioController::class ,'show'])->name('mobiliario.show');
Route::put('actualizar/{mobiliario}', [ MobiliarioController::class ,'update'])->name('mobiliario.update');
Route::delete('eliminar/{mobiliario}', [ MobiliarioController::class ,'destroy'])->name('mobiliario.destroy');
Route::apiResource('edificios', App\Http\Controllers\EdificioController::class);
Route::get('/edificios/{id}', [EdificioController::class, 'show']);
Route::put('/edificios/{id}', [EdificioController::class, 'update']);
Route::delete('/edificios/{id}', [EdificioController::class, 'destroy']);