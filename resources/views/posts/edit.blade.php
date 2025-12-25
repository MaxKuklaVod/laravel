@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Редактирование поста: {{ $post->title }}</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Маршрут ведет на update, передаем ID поста -->
    <form action="{{ route('posts.update', $post->id) }}" method="POST" class="mt-4">
        @csrf
        @method('PUT') <!-- Важно для Laravel, чтобы понять, что это обновление -->

        <div class="mb-3">
            <label for="title" class="form-label">Заголовок</label>
            <input type="text" class="form-control" id="title" name="title" value="{{ old('title', $post->title) }}" required>
        </div>

        <!-- Выбор категории с проверкой текущего значения -->
        <div class="mb-3">
            <label for="category_id" class="form-label">Категория</label>
            <select class="form-select" id="category_id" name="category_id" required>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" 
                        {{ (old('category_id', $post->category_id) == $category->id) ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Выбор тегов с проверкой, привязаны ли они уже к посту -->
        <div class="mb-3">
            <label for="tags" class="form-label">Теги</label>
            <select multiple class="form-select" id="tags" name="tags[]" style="height: 120px;">
                @foreach($tags as $tag)
                    <option value="{{ $tag->id }}" 
                        {{-- Проверяем: есть ли ID тега в коллекции тегов этого поста --}}
                        {{ $post->tags->contains($tag->id) ? 'selected' : '' }}>
                        {{ $tag->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="content" class="form-label">Содержание</label>
            <textarea class="form-control" id="content" name="content" rows="5" required>{{ old('content', $post->content) }}</textarea>
        </div>

        <div class="mb-3">
            <label for="published_at" class="form-label">Дата отложенной публикации</label>
            <input type="datetime-local" class="form-control" id="published_at" name="published_at" 
                value="{{ old('published_at', isset($post) && $post->published_at ? $post->published_at->format('Y-m-d\TH:i') : '') }}">
            <div class="form-text">Если указать дату в будущем и снять галочку "Опубликовать", пост опубликуется автоматически.</div>
        </div>

        <div class="mb-3 form-check">
            <input type="hidden" name="is_published" value="0">
            <input type="checkbox" class="form-check-input" id="is_published" name="is_published" value="1" 
                {{ old('is_published', $post->is_published) ? 'checked' : '' }}>
            <label class="form-check-label" for="is_published">Опубликовано</label>
        </div>

        <button type="submit" class="btn btn-warning">Обновить пост</button>
        <a href="{{ route('posts.index') }}" class="btn btn-secondary">Отмена</a>
    </form>
</div>
@endsection