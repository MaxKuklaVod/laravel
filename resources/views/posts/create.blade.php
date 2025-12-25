@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Создание нового поста</h1>
    
    <!-- Вывод ошибок валидации -->
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('posts.store') }}" method="POST" class="mt-4">
        @csrf

        <!-- Заголовок -->
        <div class="mb-3">
            <label for="title" class="form-label">Заголовок</label>
            <input type="text" class="form-control" id="title" name="title" value="{{ old('title') }}" required>
        </div>

        <!-- Категория (Select - One-to-Many) -->
        <div class="mb-3">
            <label for="category_id" class="form-label">Категория</label>
            <select class="form-select" id="category_id" name="category_id" required>
                <option value="" disabled selected>Выберите категорию</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Теги (Multi-Select - Many-to-Many) -->
        <div class="mb-3">
            <label for="tags" class="form-label">Теги (зажмите Ctrl для выбора нескольких)</label>
            <select multiple class="form-select" id="tags" name="tags[]" style="height: 120px;">
                @foreach($tags as $tag)
                    <option value="{{ $tag->id }}" {{ (collect(old('tags'))->contains($tag->id)) ? 'selected' : '' }}>
                        {{ $tag->name }}
                    </option>
                @endforeach
            </select>
            <div class="form-text">Можно выбрать несколько тегов.</div>
        </div>

        <!-- Текст поста -->
        <div class="mb-3">
            <label for="content" class="form-label">Содержание</label>
            <textarea class="form-control" id="content" name="content" rows="5" required>{{ old('content') }}</textarea>
        </div>

        <div class="mb-3">
            <label for="published_at" class="form-label">Дата отложенной публикации</label>
            <input type="datetime-local" class="form-control" id="published_at" name="published_at" 
                value="{{ old('published_at', isset($post) && $post->published_at ? $post->published_at->format('Y-m-d\TH:i') : '') }}">
            <div class="form-text">Если указать дату в будущем и снять галочку "Опубликовать", пост опубликуется автоматически.</div>
        </div>

        <!-- Чекбокс публикации -->
        <div class="mb-3 form-check">
            <input type="hidden" name="is_published" value="0"> <!-- Чтобы отправлялся 0, если галочка не стоит -->
            <input type="checkbox" class="form-check-input" id="is_published" name="is_published" value="1" {{ old('is_published') ? 'checked' : '' }}>
            <label class="form-check-label" for="is_published">Опубликовать сразу</label>
        </div>

        <button type="submit" class="btn btn-success">Сохранить пост</button>
        <a href="{{ route('posts.index') }}" class="btn btn-secondary">Отмена</a>
    </form>
</div>
@endsection