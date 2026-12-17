@props(['disabled' => false])

<button {{ $disabled ? 'disabled' : '' }} {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex w-full items-center justify-center border border-accent bg-accent px-6 py-3 text-[12px] uppercase tracking-[0.2em] text-ink transition hover:bg-[#D5B36E] disabled:cursor-not-allowed disabled:opacity-50']) }}>
    {{ $slot }}
</button>
