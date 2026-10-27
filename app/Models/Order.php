<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'number',
        'user_id',
        'artist_id',
        'album_id',
        'name',
        'email',
        'consent_fan_contact',
        'subtotal_cents',
        'platform_fee_cents',
        'artist_earnings_cents',
        'currency',
        'status',
        'license_key',
        'license_notes',
        'paid_at',
    ];

    protected $casts = [
        'consent_fan_contact' => 'boolean',
        'subtotal_cents' => 'integer',
        'platform_fee_cents' => 'integer',
        'artist_earnings_cents' => 'integer',
        'paid_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (Order $order) {
            if (! $order->number) {
                $order->number = static::freshNumber();
            }
        });
    }

    public static function freshNumber(): string
    {
        do {
            $number = 'SS-'.now()->format('ym').'-'.strtoupper(Str::random(5));
        } while (static::where('number', $number)->exists());

        return $number;
    }

    public static function freshLicenseKey(): string
    {
        do {
            $key = 'SSLIC-'.strtoupper(Str::random(4)).'-'.strtoupper(Str::random(4)).'-'.strtoupper(Str::random(4));
        } while (static::where('license_key', $key)->exists());

        return $key;
    }

    public static function money(int $cents, string $currency = 'EUR'): string
    {
        $symbol = match ($currency) {
            'USD' => '$',
            'GBP' => '£',
            default => '€',
        };

        return $symbol.number_format($cents / 100, 2);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function album()
    {
        return $this->belongsTo(Album::class);
    }

    public function artist()
    {
        return $this->belongsTo(User::class, 'artist_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopePaid($query)
    {
        return $query->where('status', 'paid');
    }

    public function isLicenseOrder(): bool
    {
        return $this->items->contains(fn (OrderItem $item) => $item->type === 'license');
    }

    public function hasDigitalDownload(): bool
    {
        return $this->items->contains(fn (OrderItem $item) => $item->type === 'digital');
    }

    public function getFeeRateAttribute(): float
    {
        if ($this->subtotal_cents === 0) {
            return 0.0;
        }

        return round($this->platform_fee_cents / $this->subtotal_cents, 4);
    }
}
