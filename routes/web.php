<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('dashboard');
});

Route::get('/bookings', function () {
    return view('bookings');
});

Route::get('/messages', function () {
    return view('messages');
});

Route::get('/clients', function () {
    return view('clients');
});

Route::get('/calendar', function () {
    return view('calendar');
});

Route::get('/profile', function () {
    return view('profile');
});


// admin routes

Route::get('/admin-dashboard', function () {
    return view('admin-dashboard');
});

Route::get('/admin-sidebar', function () {
    return view('admin-sidebar');
});

Route::get('/admin-approval', function () {
    return view('admin-approval');
});

Route::get('/admin-user-management', function () {
    return view('admin-user-management');
});

Route::get('/admin-report-profile', function () {
    return view('admin-report-profile');
});
