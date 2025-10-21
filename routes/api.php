<?php

use App\Http\Controllers\Apis\ApiScanController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Apis\ApiSearchController;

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

Route::get('test', [ApiScanController::class,'ApiGetScan'])->name('ApiGetScan');

Route::get("/mangas/{titre}", [ApiScanController::class,"ApiReader"])->name("ApiReader");

Route::post('/search', [ApiSearchController::class, "search"]);