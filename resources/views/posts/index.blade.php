@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Список постов</h1>
        <a href="{{ route('posts.create') }}" class="btn btn-primary">Создать новый пост</a>
    </div>

    <!-- Сообщение об успехе (если есть) -->
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            @if($posts->count() > 0)
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Заголовок</th>
                            <th>Категория</th>
                            <th>Теги</th>
                            <th>Статус</th>
                            <th style="width: 200px;">Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($posts as $post)
                            <tr>
                                <td>{{ $post->id }}</td>
                                <td>{{ $post->title }}</td>
                                <td>
                                    <!-- Выводим имя категории (связь BelongsTo) -->
                                    <span class="badge bg-info text-dark">
                                        {{ $post->category->name }}
                                    </span>
                                </td>
                                <td>
                                    <!-- Перебираем теги поста (связь BelongsToMany) -->
                                    @foreach($post->tags as $tag)
                                        <span class="badge bg-secondary">{{ $tag->name }}</span>
                                    @endforeach
                                </td>
                                <td>
                                    @if($post->is_published)
                                        <span class="badge bg-success">Опубликован</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Черновик</span>
                                    @endif
                                </td>
                                <td>
                                    <!-- Группа кнопок -->
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('posts.show', $post) }}" class="btn btn-sm btn-outline-primary">View</a>
                                        <a href="{{ route('posts.edit', $post) }}" class="btn btn-sm btn-outline-warning">Edit</a>
                                        
                                        <!-- Форма для удаления требует метод DELETE -->
                                        <form action="{{ route('posts.destroy', $post) }}" method="POST" onsubmit="return confirm('Вы уверены?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Del</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="text-center">Постов пока нет.</p>
            @endif
        </div>
    </div>
</div>
@endsection