<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Menu extends Model
{
    public const STATUS_ACTIVE = 'active';

    public const STATUS_OUT_OF_STOCK = 'out_of_stock';

    public const STATUS_INACTIVE = 'inactive';

    protected $fillable = [
        'name',
        'price',
        'stock',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'stock' => 'integer',
        ];
    }

    // --- Relations ---

    public function orderDetails(): HasMany
    {
        return $this->hasMany(OrderDetail::class);
    }

    // --- Scopes ---

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }

    public function scopeLowStock(Builder $query, int $threshold = 5): Builder
    {
        return $query->where('stock', '<=', $threshold)->where('status', '!=', self::STATUS_INACTIVE);
    }

    // --- Helpers ---

    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }

    public function decrementStock(int $qty): void
    {
        $this->decrement('stock', $qty);
        if ($this->stock <= 0) {
            $this->update(['status' => self::STATUS_OUT_OF_STOCK]);
        }
    }
}
