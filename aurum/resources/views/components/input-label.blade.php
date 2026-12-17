@props(['value'])

<label {{ $attributes->merge(['class' => 'block text-[11px] uppercase tracking-[0.2em] text-muted']) }}>
    {{ $value ?? $slot }}
</label>
