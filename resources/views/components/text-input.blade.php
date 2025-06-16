@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'bg-app-gray-light border-app-gray-border text-app-text placeholder-app-text-muted focus:border-app-accent focus:ring-app-accent rounded-lg shadow-sm block w-full transition-colors duration-200']) }}>
