<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class ProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required' , 'string' , 'max:20' , Rule::notIn(App\Models\Category::pluck("id")->toArray())],
            'quantity' => 'required|integer',
            'price'   => 'required|integer',
            'description' => 'required|string',
            'category_id' => 'required|integer|exists:categories,id |in : active'
        ];
    }

    public function messages()
    {
      return [
    'name' => [
        'not_in' => 'This category already exists. Please choose a new one.',
        'required' => 'Product name is required.',
        'string' => 'Product name must be a valid string.',
        'max' => 'Product name cannot exceed 20 characters.'
    ],
    'quantity' => [
        'required' => 'Quantity is required.',
        'integer' => 'Quantity must be a number.'
    ],
    'price' => [
        'required' => 'Price is required.',
        'integer' => 'Price must be a valid number.'
    ],
    'description' => [
        'required' => 'Description is required.',
        'string' => 'Description must be a valid string.'
    ],
    'category_id' => [
        'required' => 'Category is required.',
        'integer' => 'Category ID must be a number.',
        'exists' => 'Selected category does not exist.'
    ]
];
    }
}
