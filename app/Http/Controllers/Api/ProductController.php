<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use App\Http\Requests\Api\ProductSearchRequest;


class ProductController extends Controller
{
    public function index(ProductSearchRequest $request)
    {
        $products = Product::query()
            ->with('category') // Загружаем категории одним запросом (Eager Loading)
            ->search($request->q)
            ->priceBetween($request->price_from, $request->price_to)
            ->byCategory($request->category_id)
            ->inStock($request->in_stock)
            ->ratingFrom($request->rating_from)
            ->sort($request->sort)
            ->paginate(10);

        return ProductResource::collection($products);
    }
}
