@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'border border-moss/30 bg-moss/[0.06] px-3.5 py-2.5 font-serif text-[13px] text-moss']) }}>
        {{ $status }}
    </div>
@endif
