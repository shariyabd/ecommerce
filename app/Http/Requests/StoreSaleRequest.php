<?php

namespace App\Http\Requests;

use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;

class StoreSaleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'discount' => 'required|numeric|min:0',
            'vat_rate' => 'required|numeric|min:0|max:100',
            'payment_received' => 'required|numeric|min:0',
            'sale_date' => 'required|date',
        ];
    }

    public function messages(): array
    {
        return [
            'product_id.required' => 'Product is required.',
            'product_id.exists' => 'Selected product does not exist.',
            'quantity.required' => 'Quantity is required.',
            'quantity.min' => 'Quantity must be at least 1.',
            'discount.min' => 'Discount cannot be negative.',
            'vat_rate.max' => 'VAT rate cannot exceed 100%.',
            'payment_received.min' => 'Payment cannot be negative.',
            'sale_date.required' => 'Sale date is required.',
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $product = Product::find($this->input('product_id'));

            if ($product && $this->input('quantity') > $product->current_stock) {
                $validator->errors()->add(
                    'quantity',
                    "Insufficient stock. Available: {$product->current_stock} units."
                );
            }

            if ($product) {
                $unitPrice = $product->sell_price;
                $grossAmount = $this->input('quantity') * $unitPrice;
                $netAmount = $grossAmount - $this->input('discount');
                $vatAmount = round($netAmount * ($this->input('vat_rate') / 100), 2);
                $totalAmount = $netAmount + $vatAmount;

                if ($this->input('payment_received') > $totalAmount) {
                    $validator->errors()->add(
                        'payment_received',
                        "Payment cannot exceed total amount of {$totalAmount} TK."
                    );
                }
            }
        });
    }
}
