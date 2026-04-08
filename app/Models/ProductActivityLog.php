<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductActivityLog extends Model
{
    public const ACTION_STOCK_ADJUST_ADD = 'stock_adjust_add';

    public const ACTION_STOCK_ADJUST_REMOVE = 'stock_adjust_remove';

    public const ACTION_PRODUCT_CREATED = 'product_created';

    public const ACTION_PRODUCT_UPDATED = 'product_updated';

    public const ACTION_PRODUCT_DELETED = 'product_deleted';

    protected $fillable = [
        'user_id',
        'product_id',
        'action',
        'meta',
    ];

    protected function casts(): array
    {
        return [
            'meta' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
