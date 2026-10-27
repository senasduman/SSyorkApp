<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Playlist;
use App\Models\Song;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SearchController extends Controller
{
    /**
     * Search albums, songs and public playlists.
     */
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q'));

        $albums = Album::with(['user', 'songs'])
            ->where(function ($query) {
                $query->where('is_public', true)
                    ->orWhere('user_id', auth()->id());
            })
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('title', 'ilike', "%{$q}%")
                        ->orWhere('description', 'ilike', "%{$q}%")
                        ->orWhereHas('user', fn ($user) => $user->where('name', 'ilike', "%{$q}%"));
                });
            })
            ->latest()
            ->take(12)
            ->get();

        $songs = Song::with(['album.user'])
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('title', 'ilike', "%{$q}%")
                        ->orWhereHas('album', function ($album) use ($q) {
                            $album->where('title', 'ilike', "%{$q}%")
                                ->orWhereHas('user', fn ($user) => $user->where('name', 'ilike', "%{$q}%"));
                        });
                });
            })
            ->latest()
            ->take(20)
            ->get();

        $playlists = Playlist::with('user')
            ->withCount('songs')
            ->where('is_public', true)
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('name', 'ilike', "%{$q}%")
                        ->orWhere('description', 'ilike', "%{$q}%")
                        ->orWhereHas('user', fn ($user) => $user->where('name', 'ilike', "%{$q}%"));
                });
            })
            ->latest()
            ->take(8)
            ->get();

        return view('search.index', compact('q', 'albums', 'songs', 'playlists'));
    }
}
