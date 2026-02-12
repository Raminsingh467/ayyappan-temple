<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| Public Homepage
|--------------------------------------------------------------------------
*/

use App\Models\Gallery;

Route::get('/', function () {

    $images = Gallery::latest()->get();

    return view('temple.index', compact('images'));
});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    Route::get('/admin', [AdminController::class, 'index'])
        ->name('admin.dashboard');

        Route::delete('/admin/gallery/{id}', [AdminController::class, 'deleteGallery'])
      ->name('gallery.delete');


    Route::post('/admin/banner', [AdminController::class, 'uploadBanner']);
    Route::post('/admin/gallery', [AdminController::class, 'uploadGallery']);
    
});

/*
|--------------------------------------------------------------------------
| Dashboard Redirect
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {
    return redirect('/admin');
})->middleware(['auth'])->name('dashboard');

require __DIR__.'/auth.php';
