@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full ps-3 pe-4 py-2 border-l-4 border-app-accent text-start text-base font-medium text-app-text bg-app-accent/10 focus:outline-none focus:text-app-text focus:bg-app-accent/20 focus:border-app-accent-dark transition duration-150 ease-in-out'
            : 'block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-app-text-muted hover:text-app-text hover:bg-app-gray-border hover:border-app-accent focus:outline-none focus:text-app-text focus:bg-app-gray-border focus:border-app-accent transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
