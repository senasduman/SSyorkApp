@props(['user' => null, 'size' => 'h-6 w-6', 'text' => 'text-[10px]'])

@php
    $name = $user->name ?? 'Guest';
    $initial = mb_strtoupper(mb_substr(trim($name), 0, 1));
    $photo = $user && $user->profile_photo ? asset('storage/' . $user->profile_photo) : null;
@endphp

@if ($photo)
    <img src="{{ $photo }}" alt="{{ $name }}" class="{{ $size }} shrink-0 border border-ink/25 object-cover grayscale-[15%]">
@else
    <span class="{{ $size }} {{ $text }} inline-flex shrink-0 items-center justify-center border border-ink/30 bg-paper-2 font-mono font-medium uppercase text-ink/70">
        {{ $initial }}
    </span>
@endif
