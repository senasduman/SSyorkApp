<button {{ $attributes->merge(['type' => 'button', 'class' => 'btn-line disabled:opacity-40']) }}>
    {{ $slot }}
</button>
