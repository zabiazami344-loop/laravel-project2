
<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::post('/save', [HomeController::class, 'save'])->name('note.save');

Route::view('/about', 'About')->name('about');

Route::get('/contact', [HomeController::class, 'index'])->name('contact');
