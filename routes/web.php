<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TodoController;
use App\Http\Controllers\CreateController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [TodoController::class,'index']);
Route::get('/todo/{id}', [TodoController::class, 'show']);

Route::get('/todo/create/form', [TodoController::class, 'create']);
Route::post('/todo/store/form', [TodoController::class, 'store']);
Route::get('/todo/{id}/edit', [TodoController::class, 'edit']);
Route::post('/todo/{id}', [TodoController::class, 'update']);
Route::delete('/todo/{id}/delete', [TodoController::class, 'delete']);