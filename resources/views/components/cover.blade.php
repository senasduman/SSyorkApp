@props(['src' => null, 'title' => '', 'class' => ''])

@php
    $title = $title ?: 'Ssyork';
    $marks = ['#C4552D', '#2E4034', '#2F5D7C', '#A63D3D', '#D9A62E'];
    $mark = $marks[abs(crc32($title)) % count($marks)];
    $url = null;
    if ($src) {
        $url = str_starts_with($src, 'http://') || str_starts_with($src, 'https://') || str_starts_with($src, 'data:')
            ? $src
            : asset('storage/' . ltrim($src, '/'));
    }
    $initial = mb_strtoupper(mb_substr(trim($title), 0, 1));
    $short = mb_strtoupper(mb_substr(trim($title), 0, 22));
@endphp

<div {{ $attributes->merge(['class' => 'relative overflow-hidden bg-paper-2 ' . $class]) }}>
    @if ($url)
        <img src="{{ $url }}" alt="{{ $title }}" class="h-full w-full object-cover">
    @else
        <div class="absolute inset-0" style="background: #E7DCC6;"></div>
        <svg class="absolute inset-0 h-full w-full" viewBox="0 0 100 100" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
            <rect width="100" height="100" fill="#E7DCC6" />
            <circle cx="50" cy="46" r="31" fill="none" stroke="#171512" stroke-opacity="0.35" stroke-width="0.4" />
            <circle cx="50" cy="46" r="19" fill="none" stroke="#171512" stroke-opacity="0.22" stroke-width="0.4" />
            <circle cx="50" cy="46" r="9" fill="{{ $mark }}" fill-opacity="0.9" />
            <circle cx="50" cy="46" r="1.4" fill="#E7DCC6" />
            <rect x="0" y="82" width="100" height="1" fill="#171512" fill-opacity="0.4" />
            <text x="6" y="92" font-family="'IBM Plex Mono', monospace" font-size="4.4" letter-spacing="0.5" fill="#171512" fill-opacity="0.6">{{ $short }}</text>
            <text x="94" y="92" text-anchor="end" font-family="'IBM Plex Mono', monospace" font-size="4.4" fill="#171512" fill-opacity="0.45">SSY</text>
        </svg>
    @endif
    {{ $slot }}
</div>
