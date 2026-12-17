@props(['disabled' => false])

<button {{ $disabled ? 'disabled' : '' }} {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex w-full items-center justify-center border border-line px-6 py-3 text-[12px] uppercase tracking-[0.2em] text-white transition hover:border-accent hover:text-accent']) }}>
    {{ $slot }}
</button>
