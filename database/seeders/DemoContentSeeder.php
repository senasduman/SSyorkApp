<?php

namespace Database\Seeders;

use App\Models\Album;
use App\Models\Order;
use App\Models\Playlist;
use App\Models\Song;
use App\Models\StoreItem;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DemoContentSeeder extends Seeder
{
    /**
     * Seed a small, realistic library so the redesigned UI has something to show.
     *
     * Login with:
     *   demo@ssyork.test / password
     */
    public function run(): void
    {
        $audioPath = $this->makeDemoAudio();
        $font = $this->findFont();

        $listener = $this->makeUser('Sam Yorker', 'demo@ssyork.test', false, 'Collector of loud guitars and quiet synths.');

        $artists = [
            'The Stranders' => 'Four friends, one old church and a lot of reverb.',
            'White Lines' => 'London post-punk with a soft centre.',
            'Killing Joke' => 'Industrial weight, melodic release.',
            'Friends' => 'Sun-bleached indie pop for long drives.',
            'Lila Nord' => 'Bedroom producer turned widescreen dreamer.',
        ];

        $artistModels = [];
        foreach ($artists as $name => $bio) {
            $artistModels[$name] = $this->makeUser($name, Str::slug($name).'@ssyork.test', true, $bio);
        }

        $albums = [
            [
                'title' => 'Big TV',
                'artist' => 'White Lines',
                'description' => 'Enjoy vivid emotions with this stunning music album. Each track is a story, wrapped in cold synths and warm guitars.',
                'tracks' => [
                    ['Getting Even', 122],
                    ['Be Your Man', 225],
                    ['Space II', 272],
                    ['Tricky To Love', 238],
                    ['Heaven Wait', 264],
                    ['Goldmine', 236],
                ],
            ],
            [
                'title' => 'Acoustic In Brugge',
                'artist' => 'The Stranders',
                'description' => 'A stripped-back live session recorded in a tiny Belgian chapel. Just voices, strings and room noise.',
                'tracks' => [
                    ['Brugge, 4am', 214],
                    ['Hold The Line', 196],
                    ['Paper Boats', 247],
                    ['Winter Light', 231],
                ],
            ],
            [
                'title' => 'Five',
                'artist' => 'Lila Nord',
                'description' => 'Five movements for five moods. Soft edges, wide horizons and a pulse that never quite settles.',
                'tracks' => [
                    ['Opening', 168],
                    ['Glass Garden', 203],
                    ['Half Awake', 221],
                    ['Low Tide', 189],
                    ['Five', 255],
                ],
            ],
            [
                'title' => 'In Excelsis',
                'artist' => 'Killing Joke',
                'description' => 'Heavy, hypnotic and strangely hopeful. Built for rooms with too much concrete.',
                'tracks' => [
                    ['Prelude', 142],
                    ['In Excelsis', 261],
                    ['Black Sun', 244],
                    ['Ritual', 218],
                ],
            ],
            [
                'title' => 'To Lose My Life',
                'artist' => 'Friends',
                'description' => 'Bright guitars, dark lyrics, windows down. A record about growing up too late.',
                'tracks' => [
                    ['To Lose My Life', 232],
                    ['Coastline', 207],
                    ['Headlights', 194],
                    ['Younger', 246],
                    ['Stay Out', 228],
                ],
            ],
            [
                'title' => 'Sunday Slow',
                'artist' => 'The Stranders',
                'description' => 'Six songs for the last day of the week. Coffee, rain on the glass, nowhere to be.',
                'tracks' => [
                    ['Sunday Slow', 248],
                    ['Kitchen Radio', 201],
                    ['Almost Home', 239],
                    ['Blue Hour', 267],
                    ['Goodnight', 183],
                ],
            ],
        ];

        $albumModels = [];
        foreach ($albums as $albumData) {
            $artist = $artistModels[$albumData['artist']];
            $slug = Str::slug($albumData['title']);
            $coverPath = 'albums/covers/'.$slug.'.jpg';

            if (! Storage::disk('public')->exists($coverPath)) {
                $sleeve = database_path('seeders/assets/covers/'.$slug.'.jpg');

                Storage::disk('public')->put(
                    $coverPath,
                    is_file($sleeve)
                        ? file_get_contents($sleeve)
                        : $this->makeCover($albumData['title'], $artist->name, $font)
                );
            }

            $album = Album::updateOrCreate(
                ['title' => $albumData['title'], 'user_id' => $artist->id],
                [
                    'description' => $albumData['description'],
                    'cover_image' => $coverPath,
                    'is_public' => true,
                ]
            );

            foreach ($albumData['tracks'] as $index => [$title, $duration]) {
                Song::updateOrCreate(
                    ['album_id' => $album->id, 'title' => $title],
                    [
                        'path' => $audioPath,
                        'duration' => $duration,
                    ]
                );
            }

            $albumModels[] = $album;
        }

        // A few public playlists for the demo listener.
        $playlists = [
            [
                'name' => 'Late Night Drive',
                'description' => 'Motorway lights, empty roads and the right amount of reverb.',
                'is_public' => true,
                'cover' => $albumModels[1]->cover_image,
                'tracks' => [0, 1, 3, 5],
            ],
            [
                'name' => 'Focus Flow',
                'description' => 'Low-key instrumentals for deep work.',
                'is_public' => false,
                'cover' => $albumModels[2]->cover_image,
                'tracks' => [2, 4, 9],
            ],
            [
                'name' => 'Sunday Slow',
                'description' => 'Coffee, rain on the glass, nowhere to be.',
                'is_public' => true,
                'cover' => $albumModels[5]->cover_image,
                'tracks' => [10, 11, 12, 13],
            ],
        ];

        $allSongs = Song::orderBy('id')->get();

        foreach ($playlists as $data) {
            $playlist = Playlist::updateOrCreate(
                ['name' => $data['name'], 'user_id' => $listener->id],
                [
                    'description' => $data['description'],
                    'is_public' => $data['is_public'],
                    'cover_image' => $data['cover'],
                ]
            );

            $playlist->songs()->syncWithoutDetaching(
                $allSongs->values()->only($data['tracks'])->pluck('id')->all()
            );
        }

        // Liked music playlist is created automatically by the User model.
        $liked = $listener->playlists()->where('is_liked', true)->first();
        if ($liked && $allSongs->isNotEmpty()) {
            $liked->songs()->syncWithoutDetaching($allSongs->take(8)->pluck('id')->all());
            $listener->likedSongs()->syncWithoutDetaching($allSongs->take(8)->pluck('id')->all());
        }

        foreach ($artistModels as $artist) {
            $listener->followings()->syncWithoutDetaching([$artist->id]);
        }

        // Make the demo listener follow a couple of playlists too.
        $publicPlaylists = Playlist::where('is_public', true)->take(2)->get();
        foreach ($publicPlaylists as $playlist) {
            if ($playlist->user_id !== $listener->id) {
                $playlist->likedBy()->syncWithoutDetaching([$listener->id]);
            }
        }

        $this->seedStore($albumModels, $artistModels, $listener);
    }

    /**
     * Seed a direct-to-fan store for each album plus a handful of realistic orders.
     *
     * @param  array<int, Album>  $albumModels
     * @param  array<string, User>  $artistModels
     */
    private function seedStore(array $albumModels, array $artistModels, User $listener): void
    {
        $definition = [
            0 => [
                'digital' => ['type' => 'digital', 'name' => 'Digital album', 'price' => 800, 'description' => 'High-quality download plus streaming access.'],
                'vinyl' => ['type' => 'physical', 'name' => '12" vinyl — cold blue', 'format' => 'vinyl', 'price' => 2400, 'stock' => 40, 'description' => '180g vinyl, gatefold sleeve, printed inner.'],
                'cd' => ['type' => 'physical', 'name' => 'CD edition', 'format' => 'cd', 'price' => 1500, 'stock' => 60, 'description' => 'Jewel case with a 12-page booklet.'],
                'sync' => ['type' => 'license', 'name' => 'Sync licence — worldwide', 'license_type' => 'sync', 'territory' => 'worldwide', 'price' => 25000, 'description' => 'One-time sync in a single production, worldwide, five years.'],
                'commercial' => ['type' => 'license', 'name' => 'Commercial licence — Europe', 'license_type' => 'commercial', 'territory' => 'europe', 'price' => 18000, 'description' => 'Advertising and brand use across Europe, one year.'],
            ],
            1 => [
                'digital' => ['type' => 'digital', 'name' => 'Digital album', 'price' => 800, 'min_price' => 600, 'nyp' => true, 'description' => 'The full chapel session, recorded live with no overdubs.'],
                'vinyl' => ['type' => 'physical', 'name' => '12" vinyl — chapel edition', 'format' => 'vinyl', 'price' => 2400, 'stock' => 30, 'description' => '180g vinyl with a hand-numbered sleeve.'],
                'cassette' => ['type' => 'physical', 'name' => 'Cassette — smoke grey', 'format' => 'cassette', 'price' => 1200, 'stock' => 20, 'description' => 'Limited cassette with a folded lyric sheet.'],
                'sync' => ['type' => 'license', 'name' => 'Sync licence — worldwide', 'license_type' => 'sync', 'territory' => 'worldwide', 'price' => 30000, 'description' => 'Film, TV or game sync. Worldwide, five years, one production.'],
                'personal' => ['type' => 'license', 'name' => 'Personal use licence', 'license_type' => 'personal', 'territory' => 'worldwide', 'price' => 4500, 'description' => 'Personal, non-commercial use in your own projects.'],
            ],
            2 => [
                'digital' => ['type' => 'digital', 'name' => 'Digital album', 'price' => 700, 'min_price' => 500, 'nyp' => true, 'description' => 'Five movements, mastered for headphones.'],
                'cassette' => ['type' => 'physical', 'name' => 'Cassette — sea glass', 'format' => 'cassette', 'price' => 1100, 'stock' => 25, 'description' => 'Sea-glass cassette in a clear case.'],
                'sync' => ['type' => 'license', 'name' => 'Sync licence — worldwide', 'license_type' => 'sync', 'territory' => 'worldwide', 'price' => 22000, 'description' => 'Single production sync, worldwide, three years.'],
            ],
            3 => [
                'digital' => ['type' => 'digital', 'name' => 'Digital album', 'price' => 900, 'description' => 'Heavy, hypnotic, mastered loud.'],
                'vinyl' => ['type' => 'physical', 'name' => '12" vinyl — black', 'format' => 'vinyl', 'price' => 2600, 'stock' => 35, 'description' => '180g black vinyl in a matte sleeve.'],
                'sync' => ['type' => 'license', 'name' => 'Sync licence — worldwide', 'license_type' => 'sync', 'territory' => 'worldwide', 'price' => 35000, 'description' => 'Premium sync licence for film, TV or games.'],
            ],
            4 => [
                'digital' => ['type' => 'digital', 'name' => 'Digital album', 'price' => 800, 'description' => 'Bright guitars, dark lyrics, high-quality download.'],
                'cd' => ['type' => 'physical', 'name' => 'CD edition', 'format' => 'cd', 'price' => 1400, 'stock' => 50, 'description' => 'CD in a digipak with a poster insert.'],
                'commercial' => ['type' => 'license', 'name' => 'Commercial licence — Europe', 'license_type' => 'commercial', 'territory' => 'europe', 'price' => 20000, 'description' => 'Brand and advertising use across Europe, one year.'],
            ],
            5 => [
                'digital' => ['type' => 'digital', 'name' => 'Digital album', 'price' => 700, 'min_price' => 600, 'nyp' => true, 'description' => 'Six songs for the last day of the week.'],
                'vinyl' => ['type' => 'physical', 'name' => '12" vinyl — sunday blue', 'format' => 'vinyl', 'price' => 2200, 'stock' => 25, 'description' => 'Translucent blue vinyl, 180g.'],
                'cassette' => ['type' => 'physical', 'name' => 'Cassette — cream', 'format' => 'cassette', 'price' => 1100, 'stock' => 15, 'description' => 'Cream cassette with a risograph insert.'],
                'merch' => ['type' => 'physical', 'name' => 'Tour tee — ecru', 'format' => 'merch', 'price' => 2500, 'stock' => 30, 'description' => 'Heavyweight ecru tee, screen-printed wave on the back.'],
                'sync' => ['type' => 'license', 'name' => 'Sync licence — worldwide', 'license_type' => 'sync', 'territory' => 'worldwide', 'price' => 25000, 'description' => 'One production, worldwide, five years.'],
            ],
        ];

        /** @var array<int, array<string, StoreItem>> $items */
        $items = [];

        foreach ($definition as $albumIndex => $entries) {
            $album = $albumModels[$albumIndex] ?? null;
            if (! $album) {
                continue;
            }

            foreach ($entries as $key => $entry) {
                $items[$albumIndex][$key] = StoreItem::updateOrCreate(
                    ['album_id' => $album->id, 'type' => $entry['type'], 'name' => $entry['name']],
                    [
                        'user_id' => $album->user_id,
                        'format' => $entry['format'] ?? null,
                        'license_type' => $entry['license_type'] ?? null,
                        'territory' => $entry['territory'] ?? 'worldwide',
                        'description' => $entry['description'] ?? null,
                        'price_cents' => $entry['price'],
                        'min_price_cents' => $entry['min_price'] ?? null,
                        'is_name_your_price' => (bool) ($entry['nyp'] ?? false),
                        'stock' => $entry['stock'] ?? null,
                        'is_active' => true,
                        'sort_order' => match ($entry['type']) {
                            'digital' => 0,
                            'physical' => 10,
                            default => 20,
                        },
                    ]
                );
            }
        }

        if (Order::where('number', 'like', 'SS-DEMO-%')->exists()) {
            return;
        }

        $demoOrders = [
            ['album' => 0, 'item' => 'digital', 'name' => 'Sam Yorker', 'email' => $listener->email, 'consent' => true, 'days' => 5, 'hour' => 21, 'user' => $listener->id],
            ['album' => 0, 'item' => 'vinyl', 'name' => 'Nina Hart', 'email' => 'nina.hart@example.com', 'consent' => true, 'days' => 4, 'hour' => 11],
            ['album' => 5, 'item' => 'digital', 'name' => 'Jonas Feld', 'email' => 'jonas.feld@example.com', 'consent' => true, 'days' => 3, 'hour' => 19, 'amount' => 1200],
            ['album' => 0, 'item' => 'sync', 'name' => 'Mira Okafor', 'email' => 'mira@northlight.studio', 'consent' => true, 'days' => 2, 'hour' => 15, 'notes' => 'Sync in a 45-second brand film for a European launch.'],
            ['album' => 2, 'item' => 'cassette', 'name' => 'Theo March', 'email' => 'theo.march@example.com', 'consent' => false, 'days' => 2, 'hour' => 9],
            ['album' => 5, 'item' => 'vinyl', 'name' => 'Sam Yorker', 'email' => $listener->email, 'consent' => true, 'days' => 1, 'hour' => 20, 'user' => $listener->id],
            ['album' => 3, 'item' => 'vinyl', 'name' => 'Lena Voss', 'email' => 'lena.voss@example.com', 'consent' => true, 'days' => 1, 'hour' => 13],
            ['album' => 4, 'item' => 'commercial', 'name' => 'Priya Raman', 'email' => 'priya@atelier-audio.com', 'consent' => true, 'days' => 0, 'hour' => 10, 'notes' => 'Background music for a six-month retail campaign in Germany and France.'],
            ['album' => 1, 'item' => 'personal', 'name' => 'Sam Yorker', 'email' => $listener->email, 'consent' => true, 'days' => 0, 'hour' => 8, 'user' => $listener->id],
            ['album' => 0, 'item' => 'cd', 'name' => 'Rowan Ellis', 'email' => 'rowan.ellis@example.com', 'consent' => false, 'days' => 0, 'hour' => 7],
        ];

        foreach ($demoOrders as $index => $demo) {
            $album = $albumModels[$demo['album']] ?? null;
            $item = $items[$demo['album']][$demo['item']] ?? null;

            if (! $album || ! $item) {
                continue;
            }

            $subtotal = (int) ($demo['amount'] ?? $item->price_cents);
            $rate = match ($item->type) {
                'physical' => StoreItem::FEE_PHYSICAL,
                default => StoreItem::FEE_LICENSE,
            };
            $fee = (int) round($subtotal * $rate);
            $paidAt = now()->subDays($demo['days'])->setTime($demo['hour'], random_int(0, 59));

            $order = Order::create([
                'number' => 'SS-DEMO-'.str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT),
                'user_id' => $demo['user'] ?? null,
                'artist_id' => $album->user_id,
                'album_id' => $album->id,
                'name' => $demo['name'],
                'email' => $demo['email'],
                'consent_fan_contact' => $demo['consent'],
                'subtotal_cents' => $subtotal,
                'platform_fee_cents' => $fee,
                'artist_earnings_cents' => $subtotal - $fee,
                'currency' => 'EUR',
                'status' => 'paid',
                'license_key' => $item->isLicense() ? Order::freshLicenseKey() : null,
                'license_notes' => $demo['notes'] ?? null,
                'paid_at' => $paidAt,
                'created_at' => $paidAt,
                'updated_at' => $paidAt,
            ]);

            $order->items()->create([
                'store_item_id' => $item->id,
                'type' => $item->type,
                'name' => $item->name,
                'format' => $item->format,
                'license_type' => $item->license_type,
                'territory' => $item->territory,
                'unit_price_cents' => $subtotal,
                'quantity' => 1,
                'line_total_cents' => $subtotal,
                'metadata' => [
                    'name_your_price' => $item->is_name_your_price,
                    'artist' => $album->user->name,
                    'album' => $album->title,
                ],
                'created_at' => $paidAt,
                'updated_at' => $paidAt,
            ]);
        }
    }

    private function makeUser(string $name, string $email, bool $isArtist, string $bio): User
    {
        $user = User::firstOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => Hash::make('password'),
                'bio' => $bio,
                'is_artist' => $isArtist,
            ]
        );

        if (! $user->email_verified_at) {
            $user->forceFill(['email_verified_at' => now()])->save();
        }

        return $user;
    }

    /**
     * Build an abstract, brand-tinted cover with the Ssyork mark and album type.
     */
    private function makeCover(string $title, string $artist, ?string $font): string
    {
        $size = 800;
        $image = imagecreatetruecolor($size, $size);

        $palettes = [
            ['#07131d', '#0f3a52', '#4aa3cf', '#ea8d6c'],
            ['#0a0f18', '#25345c', '#7ec3e3', '#ea8d6c'],
            ['#130c1c', '#3c1638', '#ea8d6c', '#4aa3cf'],
            ['#0a1b1a', '#0d3f3b', '#4aa3cf', '#f1b29c'],
            ['#1b0e09', '#4a2112', '#ea8d6c', '#4aa3cf'],
            ['#080d16', '#1d3b5c', '#7ec3e3', '#f1b29c'],
        ];

        $palette = $palettes[abs(crc32($title)) % count($palettes)];
        [$r1, $g1, $b1] = $this->hexToRgb($palette[0]);
        [$r2, $g2, $b2] = $this->hexToRgb($palette[1]);
        [$ar, $ag, $ab] = $this->hexToRgb($palette[2]);
        [$br, $bg, $bb] = $this->hexToRgb($palette[3]);

        // Smooth vertical gradient base.
        for ($y = 0; $y < $size; $y++) {
            $ratio = $y / ($size - 1);
            $ease = $ratio * $ratio * (3 - 2 * $ratio);
            $color = imagecolorallocate(
                $image,
                (int) ($r1 + ($r2 - $r1) * $ease),
                (int) ($g1 + ($g2 - $g1) * $ease),
                (int) ($b1 + ($b2 - $b1) * $ease)
            );
            imageline($image, 0, $y, $size, $y, $color);
        }

        // Soft colour fields for depth (layered translucent ellipses).
        $this->softGlow($image, 640, 90, 430, 430, $ar, $ag, $ab, 96);
        $this->softGlow($image, 90, 760, 380, 380, $br, $bg, $bb, 96);

        // Thin orbit ring, clipped by the canvas on purpose.
        $ring = imagecolorallocatealpha($image, 255, 255, 255, 100);
        imageellipse($image, 610, 175, 520, 520, $ring);
        imageellipse($image, 610, 175, 524, 524, $ring);

        // Hand-drawn waveform lines across the lower half.
        imagealphablending($image, true);
        $line = imagecolorallocatealpha($image, 255, 255, 255, 112);
        for ($i = 0; $i < 10; $i++) {
            $base = 512 + $i * 21;
            $amplitude = 10 + ($i % 4) * 7;
            $phase = $i * 0.9;
            $previous = null;
            foreach (range(0, $size, 16) as $x) {
                $y = (int) ($base + sin($x / 88 + $phase) * $amplitude);
                if ($previous !== null) {
                    imageline($image, $previous[0], $previous[1], $x, $y, $line);
                }
                $previous = [$x, $y];
            }
        }

        // Darken the lower edge so the type always stays legible.
        for ($y = 540; $y < $size; $y++) {
            $alpha = (int) (105 * (($y - 540) / ($size - 540)));
            imageline($image, 0, $y, $size, $y, imagecolorallocatealpha($image, 0, 0, 0, 127 - $alpha));
        }

        // Brand mark watermark, top left.
        $markPath = public_path('images/ssyork-mark.png');
        if (is_file($markPath)) {
            $mark = @imagecreatefrompng($markPath);
            if ($mark) {
                $markSize = 74;
                imagecopyresampled(
                    $image, $mark,
                    46, 44, 0, 0,
                    $markSize, $markSize,
                    imagesx($mark), imagesy($mark)
                );
                imagedestroy($mark);
            }
        }

        if ($font) {
            $white = imagecolorallocate($image, 255, 255, 255);
            $soft = imagecolorallocatealpha($image, 255, 255, 255, 58);
            $faint = imagecolorallocatealpha($image, 255, 255, 255, 80);
            $accent = imagecolorallocate($image, $ar, $ag, $ab);

            imagefilledrectangle($image, 52, 622, 92, 626, $accent);
            imagettftext($image, 50, 0, 50, 688, $white, $font, $title);
            imagettftext($image, 19, 0, 52, 726, $soft, $font, mb_strtoupper($artist));
            imagettftext($image, 12, 0, 52, 768, $faint, $font, 'SSYORK RECORDS');
        }

        // Light grain so the flat gradients feel printed.
        for ($i = 0; $i < 3800; $i++) {
            $dot = imagecolorallocatealpha($image, 255, 255, 255, mt_rand(112, 126));
            imagesetpixel($image, mt_rand(0, $size - 1), mt_rand(0, $size - 1), $dot);
        }

        ob_start();
        imagejpeg($image, null, 92);
        $bytes = ob_get_clean();
        imagedestroy($image);

        return $bytes;
    }

    /**
     * Build a short ambient WAV file so the demo player is actually playable.
     */
    private function makeDemoAudio(): string
    {
        $path = 'songs/ssyork-demo.wav';
        if (Storage::disk('public')->exists($path)) {
            return $path;
        }

        $sampleRate = 22050;
        $duration = 10;
        $samples = $sampleRate * $duration;
        $frequencies = [220.00, 277.18, 329.63, 440.00];
        $data = '';

        for ($i = 0; $i < $samples; $i++) {
            $t = $i / $sampleRate;
            $envelope = min(1, $t / 0.8) * min(1, ($duration - $t) / 1.2);
            $value = 0.0;
            foreach ($frequencies as $index => $frequency) {
                $value += sin(2 * M_PI * $frequency * $t + $index) * (0.22 / ($index + 1));
            }
            $value += sin(2 * M_PI * 0.25 * $t) * 0.05;
            $value *= $envelope * 0.65;
            $data .= pack('v', (int) (max(-1, min(1, $value)) * 32767));
        }

        $dataSize = strlen($data);
        $wav = 'RIFF'.pack('V', 36 + $dataSize).'WAVE'
            .'fmt '.pack('V', 16).pack('v', 1).pack('v', 1)
            .pack('V', $sampleRate).pack('V', $sampleRate * 2)
            .pack('v', 2).pack('v', 16)
            .'data'.pack('V', $dataSize).$data;

        Storage::disk('public')->put($path, $wav);

        return $path;
    }

    /**
     * Paint a radial fade by stacking translucent ellipses on the same centre.
     */
    private function softGlow($image, int $cx, int $cy, int $rx, int $ry, int $r, int $g, int $b, int $layers = 90): void
    {
        for ($i = $layers; $i >= 1; $i--) {
            $scale = $i / $layers;
            $color = imagecolorallocatealpha($image, $r, $g, $b, 126);
            imagefilledellipse(
                $image,
                $cx,
                $cy,
                max(1, (int) (2 * $rx * $scale)),
                max(1, (int) (2 * $ry * $scale)),
                $color
            );
        }
    }

    private function hexToRgb(string $hex): array
    {
        $hex = ltrim($hex, '#');

        return [
            hexdec(substr($hex, 0, 2)),
            hexdec(substr($hex, 2, 2)),
            hexdec(substr($hex, 4, 2)),
        ];
    }

    /**
     * Locate a bold sans font across common Windows, macOS and Linux installs.
     */
    private function findFont(): ?string
    {
        $candidates = [
            'C:\\Windows\\Fonts\\segoeuib.ttf',
            'C:\\Windows\\Fonts\\arialbd.ttf',
            '/System/Library/Fonts/Supplemental/Arial Bold.ttf',
            '/Library/Fonts/Arial Bold.ttf',
            '/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf',
            '/usr/share/fonts/truetype/liberation/LiberationSans-Bold.ttf',
            '/usr/share/fonts/TTF/DejaVuSans-Bold.ttf',
        ];

        foreach ($candidates as $candidate) {
            if (is_file($candidate)) {
                return $candidate;
            }
        }

        return null;
    }
}
