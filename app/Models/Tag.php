<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    use HasFactory;
    protected $fillable = ['name'];

    // Связь BelongsToMany: Тег может принадлежать многим постам
    public function posts()
    {
        return $this->belongsToMany(Post::class);
    }
}