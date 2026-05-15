<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center px-4 py-2.5 border border-transparent rounded-xl font-semibold text-sm text-white tracking-wide hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-offset-2 dark:focus:ring-offset-gray-900 transition-all duration-150 brand-gradient']) }}>
    {{ $slot }}
</button>
