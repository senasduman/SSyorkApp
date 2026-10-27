@props(['value'])

<label {{ $attributes->merge(['class' => 'mb-1.5 block font-mono text-[9px] font-medium uppercase tracking-[0.2em] text-ink/55']) }}>
    {{ $value ?? $slot }}
</label>
