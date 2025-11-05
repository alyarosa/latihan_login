<?php

use Illuminate\Support\Facades\Route;

// Halaman Beranda
Route::get('/', function () {
    return view('beranda');
})->name('beranda');

// Halaman Login
Route::get('/login', function () {
    return view('login');
})->name('login');

// Proses Login (tanpa controller)
Route::post('/login', function (\Illuminate\Http\Request $request) {
    $username = $request->input('username');
    $password = $request->input('password');

    if ($username === 'admin' && $password === '12345') {
        session(['user' => $username]);
        return redirect()->route('produk');
    }

    return back()->with('error', 'Username atau password salah!');
})->name('login.process');

// Logout
Route::get('/logout', function () {
    session()->flush();
    return redirect()->route('login');
})->name('logout');

// Halaman Produk (setelah login)
Route::get('/produk', function () {
    if (!session('user')) {
        return redirect()->route('login');
    }
    return view('produk');
})->name('produk');

// Halaman Detail Produk
Route::get('/detail', function () {
    if (!session('user')) {
        return redirect()->route('login');
    }
    return view('detail');
})->name('detail');
