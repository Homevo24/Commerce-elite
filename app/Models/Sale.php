<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sale extends Model
{
    protected $fillable = [
        'user_id',
        'invoice_number',
        'total_amount',
        'profit_amount',
        'paid_amount',
        'payment_status',
        'payment_method',
        'sale_date',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'sale_date' => 'datetime',
            'total_amount' => 'decimal:2',
            'profit_amount' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function saleItems(): HasMany
    {
        return $this->hasMany(SaleItem::class);
    }

    public function scopeToday(Builder $query): Builder
    {
        return $query->whereDate('sale_date', today());
    }

    public function scopeThisMonth(Builder $query): Builder
    {
        return $query
            ->whereYear('sale_date', now()->year)
            ->whereMonth('sale_date', now()->month);
    }

    public function scopeLast30Days(Builder $query): Builder
    {
        return $query->where('sale_date', '>=', now()->subDays(30));
    }
}
