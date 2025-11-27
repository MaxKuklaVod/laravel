<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PostApiController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


// Роут для получения одного поста
// URL будет выглядеть так: http://ваш-сайт/api/posts/1
Route::get('/posts/{post}', [PostApiController::class, 'show']);