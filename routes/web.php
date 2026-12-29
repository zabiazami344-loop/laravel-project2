<?php

use Illuminate\Support\Facades\Route;
use Illuminate\View\View;

Route::get('/', function () {
    return View('Home');
});
Route::get('about', function () {
    return view('About');
});

Route::get('contact', function () {
    return view('Contact');
});

