<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\GelatoController;
use App\Http\Controllers\Admin\GelatoPdfController;
use App\Http\Controllers\PublicController;
use App\Models\Gelato;

Route::get('/', [PublicController::class, 'beranda'])
    ->name('home');
Route::get('/gelato', [PublicController::class, 'gelato'])
    ->name('gelato');
Route::get('/gelato/{id}', [PublicController::class, 'detail'])
    ->name('gelato.detail');
Route::get('/gelato-image/{filename}', function ($filename) {
    $path = 'gelatos/' . basename($filename);

    abort_unless(Storage::disk('public')->exists($path), 404);

    return response()->file(
    Storage::disk('public')->path($path)
);
})->name('gelato.image');
Route::get('/about', [PublicController::class, 'tentang'])
    ->name('about');
Route::get('/contact', [PublicController::class, 'kontak'])
    ->name('contact');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::get('/admin/dashboard', function () {
        $totalGelato = Gelato::count();

        $totalCategories = Gelato::distinct('kategori')
            ->count('kategori');

        return view('admin.dashboard', compact(
            'totalGelato',
            'totalCategories'
        ));
    })->name('admin.dashboard');

    // Export PDF
    Route::get('/admin/gelatos/export/pdf', [GelatoPdfController::class, 'export'])
        ->name('admin.gelatos.export.pdf');

    // CRUD Gelato
    Route::resource('/admin/gelatos', GelatoController::class)
        ->names('admin.gelatos');

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

});
