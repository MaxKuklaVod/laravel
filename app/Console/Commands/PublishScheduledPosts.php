<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Post;
use Carbon\Carbon;

class PublishScheduledPosts extends Command
{
    // Имя команды для вызова в терминале
    protected $signature = 'app:publish-posts';
    protected $description = 'Публикация постов, чье время публикации наступило';

    public function handle()
    {
        $now = Carbon::now();

        // Находим посты: НЕ опубликованы И дата публикации <= сейчас
        $postsToPublish = Post::where('is_published', false)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', $now)
            ->get();

        $count = $postsToPublish->count();

        if ($count > 0) {
            foreach ($postsToPublish as $post) {
                $post->update(['is_published' => true]);
                $this->info("Пост '{$post->title}' опубликован.");
            }
            $this->info("Всего опубликовано: {$count}");
        } else {
            $this->info('Нет постов для публикации.');
        }
    }
}