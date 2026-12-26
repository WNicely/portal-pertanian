<?php

use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CommodityController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'beranda'])->name('beranda');
Route::get('/visi-misi', [PublicController::class, 'visiMisi'])->name('visi-misi');
Route::get('/program-studi', [PublicController::class, 'programStudi'])->name('program-studi');
Route::get('/fasilitas', [PublicController::class, 'fasilitas'])->name('fasilitas');
Route::get('/katalog-komoditas', [CatalogController::class, 'index'])->name('katalog.index');
Route::get('/katalog-komoditas/{commodity}', [CatalogController::class, 'show'])->name('katalog.show');
Route::get('/sumber-foto', [PublicController::class, 'sumberFoto'])->name('sumber-foto');

Route::get('/login', [AuthController::class, 'create'])->name('login');
Route::post('/login', [AuthController::class, 'store'])->name('login.store');
Route::post('/logout', [AuthController::class, 'destroy'])->middleware('auth')->name('logout');

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::resource('komoditas', CommodityController::class)
        ->except('show')
        ->parameters(['komoditas' => 'commodity']);
    Route::resource('berita', NewsController::class)
        ->except('show')
        ->parameters(['berita' => 'news']);
    Route::resource('pengumuman', AnnouncementController::class)
        ->except('show')
        ->parameters(['pengumuman' => 'announcement']);
});
