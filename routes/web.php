<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/aboutme', function() {
    return view('aboutme');
});

Route::get('/gallery', function() {
    return view('gallery');
});