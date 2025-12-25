<?php
namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::with('category', 'tags')->latest()->get();
        return view('posts.index', compact('posts'));
    }

    public function create()
    {
        // Показываем форму создания, передавая категории и теги
        $categories = Category::all();
        $tags = Tag::all();
        return view('posts.create', compact('categories', 'tags'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id',
            'is_published' => 'boolean', 
            'published_at' => 'nullable|date',
        ]);

        $post = Post::create($validated);
        
        // Если теги переданы, привязываем их (проверка нужна, если массив пустой)
        if ($request->has('tags')) {
            $post->tags()->sync($request->tags);
        }

        return redirect()->route('posts.index')->with('success', 'Пост успешно создан.');
    }

    
    public function show(Post $post)
    {
        // Просмотр элемента
        return view('posts.show', compact('post'));
    }

    public function edit(Post $post)
    {
        // Форма редактирования
        $categories = Category::all();
        $tags = Tag::all();
        return view('posts.edit', compact('post', 'categories', 'tags'));
    }

    public function update(Request $request, Post $post)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'tags' => 'nullable|array',
            'is_published' => 'boolean',
            'published_at' => 'nullable|date',
        ]);
        
        $post->update($validated);
        
        if ($request->has('tags')) {
            $post->tags()->sync($request->tags);
        } else {
            // Если теги не выбраны вообще, отвязываем все старые
            $post->tags()->detach();
        }

        return redirect()->route('posts.index')->with('success', 'Пост успешно обновлен.');
    }

    public function destroy(Post $post)
    {
        // Мягкое удаление
        $post->delete();
        return redirect()->route('posts.index')->with('success', 'Пост перемещен в корзину.');
    }
}