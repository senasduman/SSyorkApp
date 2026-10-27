<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'store_item_id',
        'type',
        'name',
        'format',
        'license_type',
        'territory',
        'unit_price_cents',
        'quantity',
        'line_total_cents',
        'metadata',
    ];

    protected $casts = [
        'unit_price_cents' => 'integer',
        'quantity' => 'integer',
        'line_total_cents' => 'integer',
        'metadata' => 'array',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function storeItem()
    {
        return $this->belongsTo(StoreItem::class);
    }

    public function getTypeLabelAttribute(): string
    {
        return match ($this->type) {
            'physical' => 'Physical',
            'license' => 'Licence',
            default => 'Digital',
        };
    }

    public function getLicenseLabelAttribute(): ?string
    {
        return $this->license_type ? ucfirst(str_replace('-', ' ', $this->license_type)) : null;
    }

    public function getFormatLabelAttribute(): ?string
    {
        return $this->format ? ucfirst(str_replace('-', ' ', $this->format)) : null;
    }
}
