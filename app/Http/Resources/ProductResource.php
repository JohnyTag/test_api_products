<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'price' => (float) $this->price, // Приводим к числу
            'category' => $this->category->name, // СРАЗУ ВЫВОДИМ ИМЯ КАТЕГОРИИ
            'in_stock' => (bool) $this->in_stock, // Теперь это true/false
            'rating' => $this->rating,
            // Даты выведем в красивом формате или скроем
            'created_at' => $this->created_at->format('d.m.Y'),
        ];
    }
}
