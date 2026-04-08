<?php

namespace App\Http\Requests;

use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class SaleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'items' => 'required|array|min:1',
            'items.*.product_id' => [
                'required',
                'integer',
                Rule::exists('products', 'id')->where('user_id', auth()->id()),
            ],
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
            'payment_method' => 'required|in:cash,mobile_money,card,credit',
            'paid_amount' => 'required|numeric|min:0',
            'notes' => 'nullable|string|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'items.required' => 'Le panier est vide.',
            'items.min' => 'Ajoutez au moins un produit.',
            'items.*.product_id.required' => 'Produit invalide.',
            'items.*.product_id.exists' => 'Ce produit n’existe pas ou n’appartient pas à votre compte.',
            'items.*.quantity.min' => 'La quantité doit être au moins 1.',
            'payment_method.required' => 'Choisissez un mode de paiement.',
            'paid_amount.required' => 'Indiquez le montant reçu.',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $v) {
            $items = $this->input('items', []);

            foreach ($items as $i => $item) {
                $product = Product::query()
                    ->where('user_id', auth()->id())
                    ->whereKey($item['product_id'] ?? null)
                    ->first();

                if ($product && isset($item['quantity']) && $product->stock_quantity < (int) $item['quantity']) {
                    $v->errors()->add(
                        "items.{$i}.quantity",
                        "Stock insuffisant pour {$product->name} (disponible : {$product->stock_quantity})"
                    );
                }
            }
        });
    }
}
