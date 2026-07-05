<?php

use Illuminate\Support\Facades\Route;

// Web Routes for Influencer Panel
Route::get('/', function () {
    return view('influncer.index');
});

Route::get('/login', function () {
    return view('influncer.login');
})->name('login');

Route::get('/dashboard', function () {
    return view('influncer.dashboard');
});

Route::get('/v1/admin/dashboard', function () {
    return view('admin.dashboard');
});

// Mirror all API routes into the Web router (they will have 'web' middleware applied)
// This enables Hybrid Web/API functionality with HybridResponseMiddleware
require __DIR__.'/api.php';
