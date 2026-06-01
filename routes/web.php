<?php

use Illuminate\Support\Facades\Route;

/* Route::get('/', function () {
    return view('welcome');
}); */

// Route::get('/', function () {
//     return view('dashboard.index');
// });

Route::get('/', fn() => view('admin/pages/dashboard'))->name('dashboard');
Route::get('/users', fn() => view('admin/pages/users'))->name('users');
Route::get('/settings', fn() => view('admin/pages/settings'))->name('settings');
Route::get('/sign-in', fn() => view('admin/authentication/sign-in'))->name('sign-in');
Route::get('/sign-up', fn() => view('admin/authentication/sign-up'))->name('sign-up');
Route::get('/reset-password', fn() => view('admin/authentication/reset-password'))->name('reset-password');
Route::get('/forgot-password', fn() => view('admin/authentication/forgot-password'))->name('forgot-password');