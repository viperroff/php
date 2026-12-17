@props(['name', 'show' => false, 'maxWidth' => '2xl'])

@php
$maxWidth = ['sm' => 'sm:max-w-sm','md' => 'sm:max-w-md','lg' => 'sm:max-w-lg','xl' => 'sm:max-w-xl','2xl' => 'sm:max-w-2xl'][$maxWidth];
@endphp

<div x-data="{ show: @js($show) }"
    x-init="$watch('show', value => { document.body.classList.toggle('overflow-y-hidden', value) })"
    x-on:open-modal.window="$event.detail == '{{ $name }}' ? show = true : null"
    x-on:close.stop="show = false"
    x-on:keydown.escape.window="show = false"
    x-show="show" class="fixed inset-0 z-50 overflow-y-auto px-4 py-6 sm:px-0" style="display: {{ $show ? 'block' : 'none' }};">
    <div x-show="show" class="fixed inset-0 bg-ink/80" x-on:click="show = false" x-transition.opacity></div>
    <div x-show="show" class="relative mb-6 border border-line bg-surface px-6 py-6 sm:mx-auto sm:w-full {{ $maxWidth }}" x-transition>{{ $slot }}</div>
</div>
