<?php
namespace App\Http\Resources;
use Illuminate\Http\Resources\Json\JsonResource;

class PostResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'post_title' => $this->title, // можно менять ключи
            'content' => $this->content,
            'is_published' => $this->is_published,
            'category' => $this->category->name, // Демонстрация работы со связью
            'tags' => $this->tags->pluck('name'), // Получаем только имена тегов
            'created_at' => $this->created_at->toDateTimeString(),
        ];
    }
}