<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome', ["user"=>"Iqra"]);
});

Route::get('/about', function () {
    return view('about');
});

