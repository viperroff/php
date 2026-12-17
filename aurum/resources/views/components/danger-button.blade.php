@props(['disabled' => false])

<button {{ $disabled ? 'disabled' : '' }} {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex w-full items-center justify-center border border-red-900/50 px-6 py-3 text-[12px] uppercase tracking-[0.2em] text-red-400 transition hover:bg-red-950/40']) }}>
    {{ $slot }}
</button>
