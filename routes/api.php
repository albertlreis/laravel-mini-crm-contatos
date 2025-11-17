<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContactController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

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

Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login',    [AuthController::class, 'login']);

Route::middleware('auth:api')->group(function () {
    Route::get('/auth/me',     [AuthController::class, 'me']);
    Route::post('/auth/logout',[AuthController::class, 'logout']);
});

Route::middleware('auth:api')->prefix('contacts')->group(function () {
    Route::get('/',              [ContactController::class, 'index']);
    Route::post('/',             [ContactController::class, 'store']);
    Route::get('{contact}',      [ContactController::class, 'show']);
    Route::put('{contact}',      [ContactController::class, 'update']);
    Route::delete('{contact}',   [ContactController::class, 'destroy']);
    Route::post('{contact}/process-score', [ContactController::class, 'processScore']);
});

