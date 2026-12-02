<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\AdminController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/cart', [CartController::class, 'index'])->name('cart');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');

// Login simple
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', function (Request $request) {
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();
        return redirect('/admin');
    }

    return back()->withErrors(['email' => 'Credenciales incorrectas']);
});

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/');
})->name('logout');

// Debug de autenticación (eliminar después)
Route::get('/debug-auth', function () {
    return [
        'authenticated' => Auth::check(),
        'user' => Auth::user(),
        'session_id' => session()->getId(),
        'session_driver' => config('session.driver'),
    ];
});

// Admin (temporalmente sin middleware para debug)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('index');
    Route::post('/products', [AdminController::class, 'saveProduct'])->name('products.save');
    Route::delete('/products/{id}', [AdminController::class, 'deleteProduct'])->name('products.delete');
    Route::post('/services', [AdminController::class, 'saveService'])->name('services.save');
    Route::delete('/services/{id}', [AdminController::class, 'deleteService'])->name('services.delete');
    Route::post('/banners', [AdminController::class, 'saveBanner'])->name('banners.save');
    Route::delete('/banners/{id}', [AdminController::class, 'deleteBanner'])->name('banners.delete');
    Route::post('/gallery', [AdminController::class, 'saveGallery'])->name('gallery.save');
    Route::post('/gallery/upload', [AdminController::class, 'uploadGallery'])->name('gallery.upload');
    Route::delete('/gallery/{id}', [AdminController::class, 'deleteGallery'])->name('gallery.delete');
    Route::post('/brands', [AdminController::class, 'saveBrand'])->name('brands.save');
    Route::delete('/brands/{id}', [AdminController::class, 'deleteBrand'])->name('brands.delete');
    Route::post('/videos', [AdminController::class, 'saveVideo'])->name('videos.save');
    Route::delete('/videos/{id}', [AdminController::class, 'deleteVideo'])->name('videos.delete');
    Route::post('/categories', [AdminController::class, 'saveCategory'])->name('categories.save');
    Route::delete('/categories/{id}', [AdminController::class, 'deleteCategory'])->name('categories.delete');
    Route::post('/users', [AdminController::class, 'saveUser'])->name('users.save');
    Route::delete('/users/{id}', [AdminController::class, 'deleteUser'])->name('users.delete');
    Route::post('/settings', [AdminController::class, 'saveSettings'])->name('settings.save');
});
