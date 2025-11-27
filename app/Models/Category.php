<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;
    protected $fillable = ['name'];

    // Связь HasMany: Одна категория имеет много постов
    public function posts()
    {
        return $this->hasMany(Post::class);
    }

    // Полиморфная связь: У категории может быть одно изображение
    public function image()
    {
        return $this->morphOne(Image::class, 'imageable');
    }
}