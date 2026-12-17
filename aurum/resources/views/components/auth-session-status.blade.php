@if (session('status'))
    <p {{ $attributes->merge(['class' => 'text-sm text-accent']) }}>{{ session('status') }}</p>
@endif
