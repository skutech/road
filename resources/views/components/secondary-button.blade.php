<button {{ $attributes->merge(['type' => 'button', 'class' => 'btn btn-secondary fw-bold text-uppercase px-4 py-2 shadow-sm']) }}>
    {{ $slot }}
</button>