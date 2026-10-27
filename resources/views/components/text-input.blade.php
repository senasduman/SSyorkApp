@props(['disabled' => false])

<input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'block w-full border-0 border-b border-ink/35 bg-transparent px-0 py-2 font-serif text-[15px] text-ink placeholder:text-ink/30 focus:border-ink focus:ring-0 disabled:cursor-not-allowed disabled:opacity-50']) !!}>
