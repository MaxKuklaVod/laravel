<?php
namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\Request;
use App\Events\CommentPosted; // Подключаем событие

class CommentController extends Controller
{
    public function store(Request $request, Post $post)
    {
        $validated = $request->validate([
            'content' => 'required|string|max:1000',
        ]);

        // Создаем комментарий (по умолчанию is_approved = false из миграции)
        $comment = $post->comments()->create($validated);

        // Вызываем событие
        event(new CommentPosted($comment));

        return back()->with('success', 'Комментарий добавлен и ожидает проверки.');
    }

    public function approve(Comment $comment)
    {
        $comment->update(['is_approved' => true]);
        return back()->with('success', 'Комментарий одобрен.');
    }
}