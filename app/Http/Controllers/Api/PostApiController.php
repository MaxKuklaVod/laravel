<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Http\Resources\PostResource; // Подключаем наш ресурс

class PostApiController extends Controller
{
    public function show(Post $post)
    {
        // Загружаем связи для включения в JSON
        $post->load('category', 'tags');
        
        // Возвращаем ответ через API Resource
        return new PostResource($post);
    }
}