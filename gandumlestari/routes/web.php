<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// Test route untuk debug - simple HTML
Route::get('/test-html', function () {
    return '<h1>Test OK</h1><p>This should display as HTML, not download</p>';
});

// Kalau bos iseng buka link utama (tanpa /admin), langsung lempar ke halaman Admin
Route::get('/', function () {
    return redirect('/admin');
});

// Kalau Laravel nyari rute 'login', arahkan ke login-nya Filament
Route::get('/login', function () {
    return redirect('/admin/login');
})->name('login');

// Admin login page - handle manually
Route::get('/admin/login', function () {
    if (Auth::check()) {
        return redirect('/admin');
    }
    return view('login');
})->middleware('guest');

// Handle login attempt
Route::post('/admin/login', function () {
    $credentials = request()->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    if (Auth::attempt($credentials, request()->boolean('remember'))) {
        request()->session()->regenerate();
        return redirect('/admin');
    }

    return back()->withErrors([
        'email' => 'Email atau password salah.',
    ])->withInput(request()->only('email'));
})->middleware('guest')->name('login.attempt');

// Handle logout
Route::post('/admin/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/');
})->middleware('auth')->name('filament.admin.auth.logout');

// Route faktur/cetak invoice
use App\Models\Order;

Route::get('/faktur/{order}', function (Order $order) {
    return view('faktur', compact('order'));
})->name('cetak.faktur');
