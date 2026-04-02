@props(['value'])

<label {!! $attributes->merge(['class' => 'form-label fw-bold small text-secondary text-uppercase tracking-wide']) !!}>
    {{ $value ?? $slot }}
</label>