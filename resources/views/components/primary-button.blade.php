<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-4 py-2 bg-app-accent border border-transparent rounded-md font-semibold text-sm text-app-bg-dark uppercase tracking-widest hover:bg-app-accent-hover focus:bg-app-accent-hover active:bg-app-accent-dark focus:outline-none focus:ring-2 focus:ring-app-accent focus:ring-offset-2 focus:ring-offset-app-bg-light transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
