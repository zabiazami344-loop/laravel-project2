
<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::post('/save', [HomeController::class, 'save'])->name('note.save');

Route::get('/edit/{note}', [HomeController::class, 'edit'])->name('edit');
Route::put('/update/{note}', [HomeController::class, 'update'])->name('note.update');
Route::delete('/delete/{note}', [HomeController::class, 'destroy'])->name('note.delete');

Route::view('/about', 'About')->name('about');

Route::get('/contact', [HomeController::class, 'index'])->name('contact');
