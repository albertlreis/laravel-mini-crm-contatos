<?php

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

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::prefix('contacts')->group(function () {
    Route::get('/',        [ContactController::class, 'index']);
    Route::post('/',       [ContactController::class, 'store']);
    Route::get('{id}',     [ContactController::class, 'show']);
    Route::put('{id}',     [ContactController::class, 'update']);
    Route::delete('{id}',  [ContactController::class, 'destroy']);

    Route::post('{id}/process-score', [ContactController::class, 'processScore']);
});
