<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\StoreItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['items', 'album', 'artist'])
            ->where('user_id', Auth::id())
            ->latest('paid_at')
            ->paginate(12);

        $summary = [
            'orders' => Order::where('user_id', Auth::id())->paid()->count(),
            'spent' => (int) Order::where('user_id', Auth::id())->paid()->sum('subtotal_cents'),
            'to_artists' => (int) Order::where('user_id', Auth::id())->paid()->sum('artist_earnings_cents'),
            'artists' => Order::where('user_id', Auth::id())->paid()->distinct()->count('artist_id'),
            'licenses' => Order::where('user_id', Auth::id())->paid()
                ->whereHas('items', fn ($query) => $query->where('type', 'license'))
                ->count(),
        ];

        return view('orders.index', compact('orders', 'summary'));
    }

    public function show(Order $order)
    {
        $this->authorizeOrder($order);

        $order->load(['items', 'album', 'artist', 'user']);

        return view('orders.show', compact('order'));
    }

    public function checkout(StoreItem $item)
    {
        $item->load('album.user');

        $this->authorizeStorefront($item);
        abort_if($item->isSoldOut(), 404);

        $feeRate = $this->feeRate($item);
        $lifetimeDigital = Order::paid()
            ->where('artist_id', $item->user_id)
            ->whereHas('items', fn ($query) => $query->where('type', 'digital'))
            ->sum('subtotal_cents');

        return view('store.checkout', compact('item', 'feeRate', 'lifetimeDigital'));
    }

    public function purchase(Request $request, StoreItem $item)
    {
        $item->load('album.user');

        $this->authorizeStorefront($item);
        abort_if($item->isSoldOut(), 404);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
            'consent_fan_contact' => ['nullable', 'boolean'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:10'],
            'amount' => ['nullable', 'numeric', 'min:0', 'max:10000'],
            'license_notes' => ['nullable', 'string', 'max:600'],
        ]);

        $quantity = $item->isPhysical() ? (int) ($data['quantity'] ?? 1) : 1;

        if ($item->isPhysical() && $item->stock !== null) {
            if ($quantity > $item->stock) {
                return back()
                    ->withErrors(['quantity' => 'Only '.$item->stock.' left in stock.'])
                    ->withInput();
            }
        }

        $unitPrice = $item->price_cents;

        if ($item->is_name_your_price) {
            $minimum = $item->starting_price_cents;
            $amount = (int) round(((float) ($data['amount'] ?? 0)) * 100);

            if ($amount < $minimum) {
                return back()
                    ->withErrors(['amount' => 'Please pay at least '.Order::money($minimum).'.'])
                    ->withInput();
            }

            $unitPrice = $amount;
        }

        $subtotal = $unitPrice * $quantity;
        $feeRate = $this->feeRate($item);
        $fee = (int) round($subtotal * $feeRate);
        $earnings = $subtotal - $fee;

        $order = DB::transaction(function () use ($item, $data, $quantity, $unitPrice, $subtotal, $fee, $earnings) {
            $order = Order::create([
                'user_id' => Auth::id(),
                'artist_id' => $item->user_id,
                'album_id' => $item->album_id,
                'name' => $data['name'],
                'email' => $data['email'],
                'consent_fan_contact' => (bool) ($data['consent_fan_contact'] ?? false),
                'subtotal_cents' => $subtotal,
                'platform_fee_cents' => $fee,
                'artist_earnings_cents' => $earnings,
                'currency' => 'EUR',
                'status' => 'paid',
                'license_key' => $item->isLicense() ? Order::freshLicenseKey() : null,
                'license_notes' => $item->isLicense() ? ($data['license_notes'] ?? null) : null,
                'paid_at' => now(),
            ]);

            $order->items()->create([
                'store_item_id' => $item->id,
                'type' => $item->type,
                'name' => $item->name,
                'format' => $item->format,
                'license_type' => $item->license_type,
                'territory' => $item->territory,
                'unit_price_cents' => $unitPrice,
                'quantity' => $quantity,
                'line_total_cents' => $subtotal,
                'metadata' => [
                    'name_your_price' => $item->is_name_your_price,
                    'artist' => $item->artist->name,
                    'album' => $item->album->title,
                ],
            ]);

            if ($item->isPhysical() && $item->stock !== null) {
                $item->decrement('stock', min($quantity, $item->stock));
            }

            return $order;
        });

        return redirect()
            ->route('orders.show', $order)
            ->with('success', $item->isLicense()
                ? 'Licence issued. Your certificate is ready.'
                : 'Thank you for supporting '.$item->artist->name.' directly.');
    }

    public function license(Order $order)
    {
        $this->authorizeOrder($order);
        $order->load(['items', 'album', 'artist', 'user']);

        abort_unless($order->isLicenseOrder(), 404);

        if (! $order->license_key) {
            $order->update(['license_key' => Order::freshLicenseKey()]);
        }

        return view('orders.license', compact('order'));
    }

    private function authorizeStorefront(StoreItem $item): void
    {
        abort_unless($item->is_active, 404);
        abort_unless($item->album && ($item->album->is_public || $item->album->user_id === Auth::id()), 404);
    }

    private function authorizeOrder(Order $order): void
    {
        abort_unless(
            $order->user_id === Auth::id() || $order->artist_id === Auth::id(),
            403,
            'You cannot view this order.'
        );
    }

    private function feeRate(StoreItem $item): float
    {
        if ($item->isPhysical()) {
            return StoreItem::FEE_PHYSICAL;
        }

        if ($item->isDigital()) {
            $lifetimeDigital = Order::paid()
                ->where('artist_id', $item->user_id)
                ->whereHas('items', fn ($query) => $query->where('type', 'digital'))
                ->sum('subtotal_cents');

            return $lifetimeDigital >= StoreItem::DIGITAL_REDUCED_AFTER_CENTS
                ? 0.10
                : StoreItem::FEE_DIGITAL;
        }

        return StoreItem::FEE_LICENSE;
    }
}
