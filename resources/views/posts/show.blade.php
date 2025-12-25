@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card mt-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Пост #{{ $post->id }}</span>
            <small class="text-muted">Создан: {{ $post->created_at->format('d.m.Y H:i') }}</small>
        </div>
        
        <div class="card-body">
            <!-- Заголовок -->
            <h1 class="card-title mb-3">{{ $post->title }}</h1>
            
            <!-- Мета-информация -->
            <div class="mb-4">
                <span class="badge bg-primary">Категория: {{ $post->category->name }}</span>
                @foreach($post->tags as $tag)
                    <span class="badge bg-secondary">#{{ $tag->name }}</span>
                @endforeach
                
                @if($post->is_published)
                    <span class="badge bg-success">Опубликовано</span>
                @else
                    <span class="badge bg-warning text-dark">Черновик</span>
                @endif
            </div>

            <!-- Изображение (полиморфная связь), если есть -->
            @if($post->image)
                <div class="mb-4">
                    <img src="{{ $post->image->url }}" class="img-fluid rounded" alt="Изображение поста">
                </div>
            @endif

            <!-- Текст -->
            <div class="card-text fs-5">
                {{-- nl2br позволяет сохранять переносы строк из textarea --}}
                {!! nl2br(e($post->content)) !!}
            </div>
        </div>

        <hr class="mt-5">

        <!-- Секция комментариев -->
        <h3>Комментарии ({{ $post->comments->where('is_approved', true)->count() }})</h3>

        <!-- Список комментариев -->
        @foreach($post->comments as $comment)
            <div class="card mb-2 {{ !$comment->is_approved ? 'border-warning' : '' }}">
                <div class="card-body">
                    <p class="mb-1">{{ $comment->content }}</p>
                    <small class="text-muted">{{ $comment->created_at->diffForHumans() }}</small>

                    @if(!$comment->is_approved)
                        <span class="badge bg-warning text-dark">На модерации</span>
                        <!-- Кнопка одобрения -->
                        <form action="{{ route('comments.approve', $comment) }}" method="POST" class="d-inline ms-3">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-sm btn-success">Одобрить</button>
                        </form>
                    @endif
                </div>
            </div>
        @endforeach

        <!-- Форма добавления комментария -->
        <div class="mt-4">
            <h4>Оставить комментарий</h4>
            <form action="{{ route('comments.store', $post) }}" method="POST">
                @csrf
                <div class="mb-3">
                    <textarea name="content" class="form-control" rows="3" required placeholder="Ваше мнение..."></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Отправить</button>
            </form>
        </div>

        <div class="card-footer">
            <a href="{{ route('posts.index') }}" class="btn btn-secondary">Назад к списку</a>
            <a href="{{ route('posts.edit', $post->id) }}" class="btn btn-warning">Редактировать</a>
        </div>
    </div>
</div>
@endsection