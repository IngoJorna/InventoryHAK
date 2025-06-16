<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center px-6 py-3 bg-app-accent border border-transparent rounded-lg font-semibold text-sm text-app-dark uppercase tracking-wide hover:bg-app-accent-dark focus:bg-app-accent-dark active:bg-app-accent-dark focus:outline-none focus:ring-2 focus:ring-app-accent focus:ring-offset-2 focus:ring-offset-app-gray transform hover:scale-105 transition-all duration-200 shadow-lg hover:shadow-xl']) }}>
    {{ $slot }}
</button>
