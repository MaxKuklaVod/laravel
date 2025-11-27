<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController; 
use App\Http\Controllers\FormController; 

Route::get('/', function () {
    return view('welcome');
});

// Старые роуты из Части 1 (оставляем, чтобы ничего не сломать)
Route::get('/form', [FormController::class, 'showForm'])->name('form.show');
Route::post('/form', [FormController::class, 'submitForm'])->name('form.submit');
Route::get('/data', [FormController::class, 'showData'])->name('data.show');

// Магия Laravel: Ресурсный роут
// Эта ОДНА строка создает сразу 7 маршрутов для всех стандартных действий CRUD
Route::resource('posts', PostController::class);