<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/pangalengan', function () {
    return view('pangalengan');
});

Route::get('/login', function () {
    return view('login');
});

Route::post('/login', function () {
    return view('login');
});
