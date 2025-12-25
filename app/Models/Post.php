<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes; // Подключаем мягкое удаление

class Post extends Model
{
    use HasFactory, SoftDeletes; // Используем трейт

    protected $fillable = ['category_id', 'title', 'content', 'is_published', 'published_at'];

    protected $casts = [
        'is_published' => 'boolean',
        'published_at' => 'datetime', // Важно для работы с датами
    ];

    // Связь BelongsTo: Пост принадлежит одной категории
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Связь BelongsToMany: Пост может иметь много тегов
    public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }

    // Полиморфная связь: У поста может быть одно изображение
    public function image()
    {
        return $this->morphOne(Image::class, 'imageable');
    }

    // Query Scope: для выборки только опубликованных постов
    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }
    
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }
}