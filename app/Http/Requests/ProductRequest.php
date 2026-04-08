<?php

namespace App\Http\Requests;

use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Si le SKU est vide à la soumission, on le génère avant la validation.
     */
    protected function prepareForValidation(): void
    {
        if (empty($this->sku)) {
            $prefix = strtoupper(substr($this->category ?? 'GEN', 0, 3));
            $this->merge([
                'sku' => 'CE-'.$prefix.'-'.str_pad(Product::count() + 1, 3, '0', STR_PAD_LEFT),
            ]);
        }

        if (! $this->has('is_active')) {
            $this->merge(['is_active' => false]);
        }
    }

    public function rules(): array
    {
        $productId = $this->route('product')?->id;

        return [
            'name' => 'required|string|max:255',
            'sku' => 'required|string|max:100|unique:products,sku,'.$productId,
            'description' => 'nullable|string',
            'purchase_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0|gte:purchase_price',
            'stock_quantity' => 'required|integer|min:0',
            'alert_threshold' => 'required|integer|min:0',
            'unit' => 'required|string|max:20',
            'category' => 'nullable|string|max:100',
            'is_active' => 'boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Le nom du produit est obligatoire.',
            'sku.required' => 'Le code SKU est obligatoire.',
            'sku.unique' => 'Ce code SKU existe déjà.',
            'purchase_price.required' => "Le prix d'achat est obligatoire.",
            'selling_price.gte' => "Le prix de vente doit être supérieur ou égal au prix d'achat.",
            'stock_quantity.required' => 'La quantité en stock est obligatoire.',
            'unit.required' => "L'unité est obligatoire.",
        ];
    }
}
