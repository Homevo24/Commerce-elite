<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SavingsSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'savings_rate' => 'required|numeric|min:0|max:100',
            'savings_frequency' => 'required|in:daily,weekly,monthly',
            'savings_base' => 'required|in:profit,revenue',
            'savings_auto_enabled' => 'boolean',
            'reserve_rate' => 'required|numeric|min:0|max:100',
            'reserve_frequency' => 'required|in:daily,weekly,monthly',
            'monthly_objective' => 'nullable|numeric|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'savings_rate.max' => "Le taux d'épargne ne peut pas dépasser 100%.",
            'savings_rate.min' => "Le taux d'épargne ne peut pas être négatif.",
            'reserve_rate.max' => 'Le taux de réserve ne peut pas dépasser 100%.',
            'reserve_rate.min' => 'Le taux de réserve ne peut pas être négatif.',
            'savings_frequency.in' => 'Fréquence invalide.',
            'savings_base.in' => 'Base de calcul invalide.',
        ];
    }

    protected function prepareForValidation(): void
    {
        if (! $this->has('savings_auto_enabled')) {
            $this->merge(['savings_auto_enabled' => false]);
        }
    }
}
