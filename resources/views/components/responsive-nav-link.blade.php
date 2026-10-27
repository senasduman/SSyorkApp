@props(['active' => false])

@php
    $classes = ($active ?? false)
        ? 'block w-full border-l-2 border-rust bg-ink/[0.04] py-2 pl-3 pr-4 text-left font-mono text-[10px] uppercase tracking-[0.16em] text-ink'
        : 'block w-full border-l-2 border-transparent py-2 pl-3 pr-4 text-left font-mono text-[10px] uppercase tracking-[0.16em] text-ink/55 transition-colors hover:border-ink/25 hover:bg-ink/[0.03] hover:text-ink';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
