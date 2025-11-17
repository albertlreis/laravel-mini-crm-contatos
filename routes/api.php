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
    Route::get('/',              [ContactController::class, 'index']);
    Route::post('/',             [ContactController::class, 'store']);
    Route::get('{contact}',      [ContactController::class, 'show']);
    Route::put('{contact}',      [ContactController::class, 'update']);
    Route::delete('{contact}',   [ContactController::class, 'destroy']);

    Route::post('{contact}/process-score', [ContactController::class, 'processScore']);
});
