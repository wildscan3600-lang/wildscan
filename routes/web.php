<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SelectScanController;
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

Route::get('/home',[SelectScanController::class,'SelctScans'])->name('home');


Route::get('/',[SelectScanController::class,'SelctScans'])->name('SelctScans');

Route::get('/mangas/{titre}',[SelectScanController::class,'reader'])->name('reader');

Route::get('/z-test', function() {
        return view('/zone-X/PrePages');
});

Route::post('/test',[SelectScanController::class,'zInserPres'] )->name('zInserPres');