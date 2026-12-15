<?php
use App\Http\Controllers\PublicController;

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\RoomController;

// Halaman utama
Route::get('/', function () {
    return view('welcome');
});
Route::get('/kamar', [PublicController::class, 'rooms'])
    ->name('public.rooms');

Route::get('/kamar/{id}', [PublicController::class, 'detail'])
    ->name('public.rooms.detail');

Route::get('/fasilitas', [PublicController::class, 'facilities'])
    ->name('public.facilities');

Route::get('/tentang-kami', function () {
    return view('public.about');
    })->name('public.about');

Route::get('/kontak', function () {
    return view('public.contact');
})->name('public.contact');

// TEST FOTO STORAGE
Route::get('/test-foto', function () {
    $path = storage_path(
        'app/public/rooms/7vJXksXHE1vDO4cWFlchti7Y3nEFFYxOzaJ2D7KY.jpg'
    );

    if (!file_exists($path)) {
        abort(404, 'File foto tidak ditemukan');
    }

    return response()->file($path);
});

// Login admin
Route::get('/admin/login', [AuthController::class, 'showLogin'])
    ->name('admin.login');

Route::post('/admin/login', [AuthController::class, 'login'])
    ->name('admin.login.process');

// Area admin
Route::middleware('admin')
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('dashboard');

        // CRUD kamar
        Route::resource('rooms', RoomController::class)
            ->except(['show']);
        
        Route::get('/rooms/export/pdf', [RoomController::class, 'exportPdf'])
            ->name('rooms.export.pdf');

        // Logout
        Route::post('/logout', [AuthController::class, 'logout'])
            ->name('logout');
    });
