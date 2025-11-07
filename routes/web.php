<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/projets', function () {
    return view('projets');
});

Route::get('/contact', function () {
    return 'Page contact en construction';
});
