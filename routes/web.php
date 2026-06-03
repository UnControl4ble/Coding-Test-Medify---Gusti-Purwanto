<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\MasterItemsController;
use App\Http\Controllers\HomeController;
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


Auth::routes();

Route::middleware(['auth'])->group(
    function () {
        Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
        Route::get('/', [HomeController::class, 'index']);

        Route::get('/master-items', [MasterItemsController::class, 'index'])->name('master-item');
        Route::get('/master-items/search', [MasterItemsController::class, 'search']);
        Route::get('/master-items/form/{method}/{id?}', [MasterItemsController::class, 'formView']);
        Route::post('/master-items/form/{method}/{id?}', [MasterItemsController::class, 'formSubmit']);
        Route::get('/master-items/view/{kode}', [MasterItemsController::class, 'singleView']);
        Route::get('/master-items/delete/{id}', [MasterItemsController::class, 'delete']);
        Route::get('/master-items/update-random-data', [MasterItemsController::class, 'updateRandomData']);
        Route::get('master-items/excel', [MasterItemsController::class, 'downloadExcel']);

        Route::get('kategori/search', [KategoriController::class, 'search']);
        Route::get('kategori/view/{id}', [KategoriController::class, 'singleView']);
        Route::post('kategori/submit/{method}/{id?}', [KategoriController::class, 'formSubmit']);
        Route::get('kategori/delete/{id}', [KategoriController::class, 'delete']);
        Route::get('kategori/pdf/{id}', [KategoriController::class, 'downloadPdf']);
        Route::resource('kategori', KategoriController::class);
    }
);
