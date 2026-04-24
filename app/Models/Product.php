<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['name', 'price', 'category_id', 'in_stock', 'rating'];

    /** @use HasFactory<\Database\Factories\ProductFactory> */
    use HasFactory;

    // Поиск по подстроке (или FULLTEXT)
    public function scopeSearch(Builder $query, ?string $search)
    {
        return $query->when($search, function ($q) use ($search) {
            // Если хочешь FULLTEXT (как просили в ТЗ):
            return $q->whereFullText('name', $search);
            // Или классический LIKE:
            // return $q->where('name', 'LIKE', "%{$search}%");
        });
    }

    // Фильтр по цене
    public function scopePriceBetween(Builder $query, $from, $to)
    {
        return $query->when($from, fn($q) => $q->where('price', '>=', $from))
            ->when($to, fn($q) => $q->where('price', '<=', $to));
    }

    // Фильтр по категории
    public function scopeByCategory(Builder $query, $categoryId)
    {
        return $query->when($categoryId, fn($q) => $q->where('category_id', $categoryId));
    }

    // Фильтр по наличию
    public function scopeInStock(Builder $query, $inStock)
    {
        return $query->when(isset($inStock), function ($q) use ($inStock) {
            $value = filter_var($inStock, FILTER_VALIDATE_BOOLEAN);
            return $q->where('in_stock', $value);
        });
    }

    // Фильтр по рейтингу
    public function scopeRatingFrom(Builder $query, $rating)
    {
        return $query->when($rating, fn($q) => $q->where('rating', '>=', $rating));
    }

    // Сортировка
    public function scopeSort(Builder $query, ?string $sort)
    {
        return match ($sort) {
            'price_asc'  => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            'rating_desc'=> $query->orderBy('rating', 'desc'),
            'newest'     => $query->latest(),
            default      => $query->latest(),
        };
    }

    public function category()
    {
        // Товар принадлежит категории
        return $this->belongsTo(Category::class);
    }
}
