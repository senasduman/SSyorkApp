<button {{ $attributes->merge(['type' => 'submit', 'class' => 'btn-ink disabled:opacity-40 disabled:hover:bg-ink disabled:hover:text-paper']) }}>
    {{ $slot }}
</button>
