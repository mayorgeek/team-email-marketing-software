<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <script>if(localStorage.getItem('darkMode')==='true')document.documentElement.classList.add('dark')</script>

    <title>{{ config('app.name', 'CyberDeals') }} — {{ $title ?? '' }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --brand-primary: {{ config('brand.primary_color', '#6366f1') }};
            --brand-secondary: {{ config('brand.secondary_color', '#8b5cf6') }};
            --brand-accent: {{ config('brand.accent_color', '#06b6d4') }};
        }
        .brand-gradient {
            background: linear-gradient(135deg, var(--brand-primary), var(--brand-secondary));
        }
        .brand-text {
            background: linear-gradient(135deg, var(--brand-primary), var(--brand-accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .brand-ring {
            box-shadow: 0 0 0 2px var(--brand-primary);
        }
        .focus\:brand-ring:focus {
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 2px color-mix(in srgb, var(--brand-primary) 60%, transparent);
        }
    </style>
</head>
<body class="font-figtree antialiased bg-white dark:bg-gray-950 text-gray-900 dark:text-gray-100 min-h-screen flex flex-col">

    {{-- Simple nav --}}
    <nav class="relative z-10 border-b border-gray-200 dark:border-gray-800 bg-white/80 dark:bg-gray-950/80 backdrop-blur-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <a href="/" class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg brand-gradient flex items-center justify-center text-white font-bold text-sm">E</div>
                    <span class="font-bold text-lg">{{ config('brand.company_name', config('app.name', 'CyberDeals')) }}</span>
                </a>
                <div class="flex items-center gap-3">
                    <a href="/" class="text-sm font-medium text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white transition-colors">Home</a>
                    <button
                        x-data
                        @click="
                            document.documentElement.classList.toggle('dark');
                            localStorage.setItem('darkMode', document.documentElement.classList.contains('dark'));
                        "
                        class="p-2 rounded-lg text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-[var(--brand-primary)] transition-colors"
                        aria-label="{{ __('Toggle dark mode') }}"
                    >
                        <svg x-show="!document.documentElement.classList.contains('dark')" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                        </svg>
                        <svg x-show="document.documentElement.classList.contains('dark')" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    {{-- Auth content --}}
    <div class="flex-1 flex relative overflow-hidden">
        {{-- Background gradients --}}
        <div class="absolute inset-0 -z-10">
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,color-mix(in_srgb,var(--brand-primary)_12%,transparent),transparent_50%)] dark:bg-[radial-gradient(circle_at_top_right,color-mix(in_srgb,var(--brand-primary)_6%,transparent),transparent_50%)]"></div>
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_bottom_left,color-mix(in_srgb,var(--brand-accent)_8%,transparent),transparent_50%)] dark:bg-[radial-gradient(circle_at_bottom_left,color-mix(in_srgb,var(--brand-accent)_4%,transparent),transparent_50%)]"></div>
        </div>

        <div class="flex-1 flex flex-col items-center justify-center px-4 py-12 sm:px-6 lg:px-8">
            <div class="w-full max-w-md">
                {{-- Card --}}
                <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-xl p-8">
                    {{ $slot }}
                </div>

                {{-- Footer --}}
                <p class="mt-6 text-center text-xs text-gray-500 dark:text-gray-500">
                    &copy; {{ date('Y') }} {{ config('brand.company_name', config('app.name', 'CyberDeals')) }}.
                    Powered by
                    <a href="https://aiotouchsoftwares.com" target="_blank" rel="noopener noreferrer" class="font-semibold brand-text hover:opacity-80 transition-opacity">
                        Aiotouch Softwares
                    </a>
                </p>
            </div>
        </div>
    </div>

</body>
</html>
