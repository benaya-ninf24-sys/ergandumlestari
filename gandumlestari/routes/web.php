<?php

use Illuminate\Support\Facades\Route;

// Kalau bos iseng buka link utama (tanpa /admin), langsung lempar ke halaman Admin
Route::get('/', function () {
    return redirect('/admin');
});

// Kalau Laravel nyari rute 'login', tampilkan form login
Route::get('/login', function () {
    return view('login');
})->name('login');

// Handle login attempt
Route::post('/login', function (\Illuminate\Http\Request $request) {
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    if (\Illuminate\Support\Facades\Auth::attempt($credentials)) {
        $request->session()->regenerate();
        return redirect('/admin');
    }

    return back()->withErrors(['email' => 'Invalid credentials.']);
})->name('login.attempt');

Route::get('/halo', function () {
    return 'Halo Bos Gandum, Laravelnya hidup nih!';
});
