<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'purchase_price' => 'required|numeric|min:0',
            'sell_price' => 'required|numeric|min:0',
            'opening_stock' => 'required|integer|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Product name is required.',
            'purchase_price.required' => 'Purchase price is required.',
            'purchase_price.min' => 'Purchase price cannot be negative.',
            'sell_price.required' => 'Sell price is required.',
            'sell_price.min' => 'Sell price cannot be negative.',
            'opening_stock.required' => 'Opening stock is required.',
            'opening_stock.min' => 'Opening stock cannot be negative.',
        ];
    }
}
