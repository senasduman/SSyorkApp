<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center gap-2 border border-clay px-4 py-2 font-mono text-[11px] uppercase tracking-[0.12em] text-clay transition-colors hover:bg-clay hover:text-paper-4 focus:outline-none disabled:opacity-40']) }}>
    {{ $slot }}
</button>
