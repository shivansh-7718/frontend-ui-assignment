<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('form-builder');
});

Route::get('/form-builder', function () {
    return view('form-builder');
});