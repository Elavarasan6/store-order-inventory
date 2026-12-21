<?php

namespace App\Http\Requests;

use App\Models\Product;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProductRequest extends FormRequest
{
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
        $productId = $this->route('product') instanceof Product
            ? $this->route('product')->id
            : $this->route('product');

        return [
            'name' => ['required', 'string', 'max:255'],
            'code' => [
                'required',
                'string',
                'max:255',
                Rule::unique('products', 'code')->ignore($productId),
            ],
            'price' => ['required', 'numeric', 'min:0', 'decimal:0,2'],
            'purchase_price' => ['required', 'numeric', 'min:0', 'decimal:0,2'],
            'tax_percentage' => ['required', 'numeric', 'min:0', 'max:100', 'decimal:0,2'],
            'stock_quantity' => ['required', 'integer', 'min:0'],
        ];
    }
}
