<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FormController; 

Route::get('/', function () {
    return view('welcome');
});

// Роут для отображения формы (GET-запрос)
Route::get('/form', [FormController::class, 'showForm'])->name('form.show');

// Роут для обработки отправленной формы (POST-запрос)
Route::post('/form', [FormController::class, 'submitForm'])->name('form.submit');

// Роут для отображения всех собранных данных (GET-запрос)
Route::get('/data', [FormController::class, 'showData'])->name('data.show');