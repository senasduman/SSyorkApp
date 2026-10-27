<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Order;
use App\Models\StoreItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class StoreItemController extends Controller
{
    public function edit(Album $album)
    {
        $this->authorizeAlbum($album);

        $album->load('storeItems');

        $digital = $album->storeItems->firstWhere('type', 'digital');
        $physical = $album->storeItems->where('type', 'physical');
        $licenses = $album->storeItems->where('type', 'license');

        $lifetimeDigital = Order::paid()
            ->where('artist_id', $album->user_id)
            ->whereHas('items', fn ($query) => $query->where('type', 'digital'))
            ->sum('subtotal_cents');

        $albumSales = Order::paid()
            ->where('album_id', $album->id)
            ->sum('subtotal_cents');

        return view('albums.store', compact('album', 'digital', 'physical', 'licenses', 'lifetimeDigital', 'albumSales'));
    }

    public function saveDigital(Request $request, Album $album)
    {
        $this->authorizeAlbum($album);

        $data = $request->validate([
            'price' => ['required', 'numeric', 'min:0', 'max:1000'],
            'is_name_your_price' => ['nullable', 'boolean'],
            'min_price' => ['nullable', 'numeric', 'min:0', 'max:1000'],
            'description' => ['nullable', 'string', 'max:500'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $nameYourPrice = (bool) ($data['is_name_your_price'] ?? false);

        if ($nameYourPrice && empty($data['min_price'])) {
            return back()
                ->withErrors(['min_price' => 'Serbest fiyat açıksa en düşük fiyatı da yazmalısın.'])
                ->withInput();
        }

        StoreItem::updateOrCreate(
            ['album_id' => $album->id, 'type' => 'digital'],
            [
                'user_id' => $album->user_id,
                'name' => 'Digital album',
                'price_cents' => (int) round($data['price'] * 100),
                'min_price_cents' => $nameYourPrice ? (int) round($data['min_price'] * 100) : null,
                'is_name_your_price' => $nameYourPrice,
                'description' => $data['description'] ?? null,
                'is_active' => (bool) ($data['is_active'] ?? false),
                'sort_order' => 0,
            ]
        );

        return redirect()
            ->route('albums.store.edit', $album)
            ->with('success', 'Dijital albüm ayarları kaydedildi.');
    }

    public function store(Request $request, Album $album)
    {
        $this->authorizeAlbum($album);

        $data = $request->validate([
            'type' => ['required', Rule::in(['physical', 'license'])],
            'name' => ['required', 'string', 'max:120'],
            'price' => ['required', 'numeric', 'min:0.5', 'max:10000'],
            'format' => ['required_if:type,physical', 'nullable', Rule::in(['vinyl', 'cassette', 'cd', 'merch'])],
            'stock' => ['nullable', 'integer', 'min:0', 'max:10000'],
            'license_type' => ['required_if:type,license', 'nullable', Rule::in(['sync', 'commercial', 'mechanical', 'performance', 'personal'])],
            'territory' => ['nullable', Rule::in(['worldwide', 'europe', 'north-america', 'uk', 'asia', 'latin-america', 'africa'])],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $isPhysical = $data['type'] === 'physical';

        StoreItem::create([
            'album_id' => $album->id,
            'user_id' => $album->user_id,
            'type' => $data['type'],
            'name' => $data['name'],
            'format' => $isPhysical ? $data['format'] : null,
            'license_type' => $isPhysical ? null : $data['license_type'],
            'territory' => $isPhysical ? 'worldwide' : ($data['territory'] ?? 'worldwide'),
            'description' => $data['description'] ?? null,
            'price_cents' => (int) round($data['price'] * 100),
            'stock' => $isPhysical ? ($data['stock'] ?? null) : null,
            'is_active' => true,
            'sort_order' => $isPhysical ? 10 : 20,
        ]);

        return redirect()
            ->route('albums.store.edit', $album)
            ->with('success', 'İlan vitrine eklendi.');
    }

    public function update(Request $request, StoreItem $item)
    {
        $this->authorizeItem($item);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'price' => ['required', 'numeric', 'min:0', 'max:10000'],
            'min_price' => ['nullable', 'numeric', 'min:0', 'max:10000'],
            'is_name_your_price' => ['nullable', 'boolean'],
            'stock' => ['nullable', 'integer', 'min:0', 'max:10000'],
            'description' => ['nullable', 'string', 'max:500'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $nameYourPrice = $item->isDigital() && (bool) ($data['is_name_your_price'] ?? false);

        if ($nameYourPrice && empty($data['min_price'])) {
            return back()
                ->withErrors(['min_price' => 'Serbest fiyat açıksa en düşük fiyatı da yazmalısın.'])
                ->withInput();
        }

        $item->update([
            'name' => $data['name'],
            'price_cents' => (int) round($data['price'] * 100),
            'min_price_cents' => $nameYourPrice ? (int) round($data['min_price'] * 100) : null,
            'is_name_your_price' => $nameYourPrice,
            'stock' => $item->isPhysical() ? ($data['stock'] ?? null) : null,
            'description' => $data['description'] ?? null,
            'is_active' => (bool) ($data['is_active'] ?? false),
        ]);

        return redirect()
            ->route('albums.store.edit', $item->album_id)
            ->with('success', 'İlan güncellendi.');
    }

    public function destroy(StoreItem $item)
    {
        $this->authorizeItem($item);
        $album = $item->album_id;
        $item->delete();

        return redirect()
            ->route('albums.store.edit', $album)
            ->with('success', 'İlan vitrinden kaldırıldı.');
    }

    private function authorizeAlbum(Album $album): void
    {
        abort_unless(Auth::user()?->is_artist, 403, 'Only artists can manage a store.');
        abort_unless($album->user_id === Auth::id(), 403, 'You do not own this album.');
    }

    private function authorizeItem(StoreItem $item): void
    {
        abort_unless(Auth::user()?->is_artist, 403, 'Only artists can manage a store.');
        abort_unless($item->user_id === Auth::id(), 403, 'You do not own this store item.');
    }
}
