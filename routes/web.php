<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProsesController;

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

// User Perawat GET
Route::get('/', [HomeController::class, 'index']);
Route::get('/krisan', [HomeController::class, 'krisan']);
Route::get('/matahari', [HomeController::class, 'matahari']);
Route::get('/tulip', [HomeController::class, 'tulip']);
Route::get('/lili', [HomeController::class, 'lili']);
Route::get('/isolasi', [HomeController::class, 'isolasi']);
Route::get('/perinatal', [HomeController::class, 'perinatal']);
Route::get('/anyelir', [HomeController::class, 'anyelir']);
Route::get('/teratai', [HomeController::class, 'teratai']);
Route::get('/hcu', [HomeController::class, 'hcu']);
Route::get('/intensif', [HomeController::class, 'intensif']);
Route::get('/ward/{layananID}', [HomeController::class, 'ward'])->name('ward.show');
Route::get('/getDiet', [HomeController::class, 'getLabel']);
// End User Perawat

// User Perawat POST & PUT
Route::post('/addDiet', [ProsesController::class, 'addDiet'])->name('plus');
Route::put('/viewedit/{id?}', [ProsesController::class, 'update'])->name('viewedit');
Route::post('/viewedit/{id?}', [ProsesController::class, 'update']);
// End User Perawat POST & PUT

//Admin Gizi
Route::get('/dashboard', [HomeController::class, 'dash'])->name('dashboard');
Route::get('/rekap-pulang', [HomeController::class, 'pulang'])->name('rekap.pulang');
Route::get('/cetakPagi/{id}', [HomeController::class, 'cetakPagi']);
Route::get('/cetakSiang/{id}', [HomeController::class, 'cetakSiang']);
Route::get('/cetakSore/{id}', [HomeController::class, 'cetakSore']);
Route::post('/isPulang/{regID}', [ProsesController::class, 'pulang']);
//End Amdin Gizi

Route::get('/cetak-semua-diet/{regID}', [ProsesController::class, 'cetakSemuaDiet'])->name('cetak.semua');
