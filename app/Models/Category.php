<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['name'];

    /** @use HasFactory<\Database\Factories\ProductFactory> */
    use HasFactory;

    public function products()
    {
        // У одной категории много товаров
        return $this->hasMany(Product::class);
    }
}
