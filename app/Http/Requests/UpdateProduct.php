<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProduct extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // Assume route-model binding: current product
        $productId = $this->route('product')?->id;

        return [
            'name' => [
                'sometimes',
                'string',
                'max:20',
                Rule::unique('products')->ignore($productId)
            ],
            'quantity' => 'sometimes|integer',
            'price'   => 'sometimes|integer',
            'description' => 'sometimes|string',
            'category_id' => [
                'sometimes',
                'integer',
                Rule::exists('categories', 'id')
            ]
        ];
    }

    public function messages(): array
    {
        return [
            'name.unique' => 'This product name is already taken by another product.',
            'category_id.exists' => 'The selected category does not exist.',
            'quantity.integer' => 'Quantity must be a number.',
            'price.integer' => 'Price must be a number.',
            'description.string' => 'Description must be a valid string.'
        ];
    }
}