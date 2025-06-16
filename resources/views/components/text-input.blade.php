@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'bg-app-bg-lighter border-app-bg-lighter text-app-text placeholder-app-text-muted focus:border-app-accent focus:ring-app-accent rounded-md shadow-sm w-full px-3 py-2']) }}>
