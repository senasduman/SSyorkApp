@props(['active' => false])

@php
    $classes = ($active ?? false)
        ? 'inline-flex items-center border-b-2 border-rust px-1 pb-1 font-mono text-[10px] uppercase tracking-[0.16em] text-ink'
        : 'inline-flex items-center border-b-2 border-transparent px-1 pb-1 font-mono text-[10px] uppercase tracking-[0.16em] text-ink/50 transition-colors hover:border-ink/30 hover:text-ink';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
