<?php

namespace App\Http\Requests\Api;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ProductSearchRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Разрешаем всем
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'q' => 'nullable|string|min:2',
            'price_from' => 'nullable|numeric|min:0',
            'price_to' => 'nullable|numeric|min:0',
            'category_id' => 'nullable|exists:categories,id', // Проверяем, есть ли такая категория
            'in_stock' => 'nullable|in:true,false,1,0',
            'rating_from' => 'nullable|numeric|between:0,5',
            'sort' => 'nullable|in:price_asc,price_desc,rating_desc,newest',
        ];
    }
}
