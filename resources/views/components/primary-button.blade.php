<button {{ $attributes->merge(['type' => 'submit', 'class' => 'btn btn-primary fw-bold text-uppercase px-4 py-2 shadow-sm']) }}>
    {{ $slot }}
</button>