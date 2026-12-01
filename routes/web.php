<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/editor', function () {
    return view('editor.index');
});

Route::get('/final-photo', function () {
    return view('final-photo.index');
});