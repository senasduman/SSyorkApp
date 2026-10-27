<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\StoreItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ArtistSalesController extends Controller
{
    public function index()
    {
        abort_unless(Auth::user()?->is_artist, 403, 'Only artists can view sales.');

        $orders = Order::with(['items', 'album', 'user'])
            ->paid()
            ->where('artist_id', Auth::id())
            ->latest('paid_at')
            ->get();

        $gross = $orders->sum('subtotal_cents');
        $fees = $orders->sum('platform_fee_cents');
        $earnings = $orders->sum('artist_earnings_cents');
        $orderCount = $orders->count();

        $paidOut = $orders
            ->filter(fn (Order $order) => $order->paid_at && $order->paid_at->lte(now()->subDay()))
            ->sum('artist_earnings_cents');

        $today = $orders
            ->filter(fn (Order $order) => $order->paid_at && $order->paid_at->isToday())
            ->sum('artist_earnings_cents');

        $digitalLifetime = $orders
            ->filter(fn (Order $order) => $order->items->contains(fn ($item) => $item->type === 'digital'))
            ->sum('subtotal_cents');

        $typeBreakdown = collect(['digital', 'physical', 'license'])->mapWithKeys(function ($type) use ($orders) {
            $matching = $orders->flatMap(fn (Order $order) => $order->items)->where('type', $type);

            return [$type => [
                'count' => $matching->sum('quantity'),
                'gross' => $matching->sum('line_total_cents'),
            ]];
        });

        $topAlbums = $orders
            ->groupBy('album_id')
            ->map(function ($group) {
                return [
                    'album' => $group->first()->album,
                    'orders' => $group->count(),
                    'gross' => $group->sum('subtotal_cents'),
                    'earnings' => $group->sum('artist_earnings_cents'),
                ];
            })
            ->sortByDesc('gross')
            ->take(5);

        $fans = $orders
            ->where('consent_fan_contact', true)
            ->groupBy(fn (Order $order) => strtolower($order->email))
            ->map(function ($group) {
                $latest = $group->sortByDesc('paid_at')->first();

                return [
                    'name' => $latest->name,
                    'email' => $latest->email,
                    'orders' => $group->count(),
                    'total' => $group->sum('subtotal_cents'),
                    'last_order' => $latest->paid_at,
                ];
            })
            ->sortByDesc('total')
            ->values();

        $daily = collect(range(6, 0))->map(function ($daysAgo) use ($orders) {
            $date = now()->subDays($daysAgo)->startOfDay();
            $dayOrders = $orders->filter(fn (Order $order) => $order->paid_at && $order->paid_at->isSameDay($date));

            return [
                'date' => $date,
                'gross' => $dayOrders->sum('subtotal_cents'),
                'earnings' => $dayOrders->sum('artist_earnings_cents'),
                'orders' => $dayOrders->count(),
            ];
        });

        $recent = $orders->take(10);
        $thresholdRemaining = max(0, StoreItem::DIGITAL_REDUCED_AFTER_CENTS - $digitalLifetime);
        $nextPayout = now()->addDay()->startOfDay();

        return view('artist.sales', compact(
            'orders',
            'gross',
            'fees',
            'earnings',
            'orderCount',
            'paidOut',
            'today',
            'digitalLifetime',
            'typeBreakdown',
            'topAlbums',
            'fans',
            'daily',
            'recent',
            'thresholdRemaining',
            'nextPayout'
        ));
    }

    public function fans()
    {
        abort_unless(Auth::user()?->is_artist, 403);

        $orders = Order::paid()
            ->where('artist_id', Auth::id())
            ->where('consent_fan_contact', true)
            ->latest('paid_at')
            ->get();

        $fans = $orders
            ->groupBy(fn (Order $order) => strtolower($order->email))
            ->map(function ($group) {
                $latest = $group->sortByDesc('paid_at')->first();

                return [
                    'name' => $latest->name,
                    'email' => $latest->email,
                    'orders' => $group->count(),
                    'total' => $group->sum('subtotal_cents'),
                    'last_order' => $latest->paid_at,
                ];
            })
            ->sortByDesc('total')
            ->values();

        return view('artist.fans', compact('fans'));
    }
}
