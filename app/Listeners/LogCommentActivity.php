<?php

namespace App\Listeners;

use App\Events\CommentPosted;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class LogCommentActivity
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    public function handle(object $event): void
    {
        $comment = $event->comment;
        // Логируем действие.
        Log::info("Новый комментарий (ID: {$comment->id}) добавлен к посту '{$comment->post->title}'. Требует модерации.");
    }
}
