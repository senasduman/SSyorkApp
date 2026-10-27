<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StoreItem extends Model
{
    use HasFactory;

    public const FEE_DIGITAL = 0.15;
    public const FEE_PHYSICAL = 0.10;
    public const FEE_LICENSE = 0.15;
    public const DIGITAL_REDUCED_AFTER_CENTS = 500000; // €5,000 lifetime digital sales

    protected $fillable = [
        'album_id',
        'user_id',
        'type',
        'name',
        'format',
        'license_type',
        'territory',
        'description',
        'price_cents',
        'min_price_cents',
        'is_name_your_price',
        'stock',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'price_cents' => 'integer',
        'min_price_cents' => 'integer',
        'is_name_your_price' => 'boolean',
        'stock' => 'integer',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function album()
    {
        return $this->belongsTo(Album::class);
    }

    public function artist()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function isDigital(): bool
    {
        return $this->type === 'digital';
    }

    public function isPhysical(): bool
    {
        return $this->type === 'physical';
    }

    public function isLicense(): bool
    {
        return $this->type === 'license';
    }

    public function getStartingPriceCentsAttribute(): int
    {
        if ($this->is_name_your_price) {
            return (int) ($this->min_price_cents ?? 0);
        }

        return (int) $this->price_cents;
    }

    public function getTypeLabelAttribute(): string
    {
        return match ($this->type) {
            'physical' => 'Physical',
            'license' => 'Licence',
            default => 'Digital',
        };
    }

    public function getFormatLabelAttribute(): ?string
    {
        return $this->format ? ucfirst(str_replace('-', ' ', $this->format)) : null;
    }

    public function getLicenseLabelAttribute(): ?string
    {
        return $this->license_type ? ucfirst(str_replace('-', ' ', $this->license_type)) : null;
    }

    public function getFeeRateAttribute(): float
    {
        return match ($this->type) {
            'physical' => self::FEE_PHYSICAL,
            'digital' => self::FEE_DIGITAL,
            default => self::FEE_LICENSE,
        };
    }

    public function isSoldOut(): bool
    {
        return $this->isPhysical() && $this->stock !== null && $this->stock <= 0;
    }
}
