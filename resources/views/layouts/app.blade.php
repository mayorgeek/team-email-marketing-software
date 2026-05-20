<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data="{ open: false, adminOpen: false }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <script>if(localStorage.getItem('darkMode')==='true')document.documentElement.classList.add('dark')</script>
    <script>
        document.documentElement.style.setProperty('--color-primary', '{{ config("brand.primary_color", "#6366f1") }}');
        document.documentElement.style.setProperty('--color-secondary', '{{ config("brand.secondary_color", "#8b5cf6") }}');
        document.documentElement.style.setProperty('--color-accent', '{{ config("brand.accent_color", "#06b6d4") }}');
    </script>

    <title>{{ config('app.name', 'SalesVault') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --brand-primary: {{ config("brand.primary_color", "#6366f1") }};
            --brand-secondary: {{ config("brand.secondary_color", "#8b5cf6") }};
            --brand-accent: {{ config("brand.accent_color", "#06b6d4") }};
        }
        .brand-gradient {
            background: linear-gradient(135deg, var(--brand-primary), var(--brand-secondary));
        }
        .brand-gradient-2 {
            background: linear-gradient(135deg, var(--brand-primary), var(--brand-accent));
        }
        .brand-text {
            background: linear-gradient(135deg, var(--brand-primary), var(--brand-accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: translateY(0); } }
        .animate-fade-in { animation: fadeIn 0.4s ease-out forwards; }

        .text-indigo-600, .text-indigo-700, .hover\:text-indigo-600:hover { color: var(--brand-primary); }
        .text-indigo-400, .hover\:text-indigo-400:hover { color: color-mix(in srgb, var(--brand-primary) 70%, white); }
        .text-indigo-300, .hover\:text-indigo-300:hover { color: color-mix(in srgb, var(--brand-primary) 50%, white); }
        .text-indigo-200 { color: color-mix(in srgb, var(--brand-primary) 35%, white); }
        .text-indigo-100 { color: color-mix(in srgb, var(--brand-primary) 20%, white); }
        .text-indigo-800 { color: color-mix(in srgb, var(--brand-primary) 85%, black); }
        .hover\:text-indigo-900:hover { color: color-mix(in srgb, var(--brand-primary) 90%, black); }
        .bg-indigo-600, .bg-indigo-500, .bg-indigo-700 { background-color: var(--brand-primary); }
        .hover\:bg-indigo-500:hover, .hover\:bg-indigo-700:hover { background-color: color-mix(in srgb, var(--brand-primary) 85%, black); }
        .bg-indigo-50 { background-color: color-mix(in srgb, var(--brand-primary) 8%, transparent); }
        .bg-indigo-100 { background-color: color-mix(in srgb, var(--brand-primary) 12%, transparent); }
        .hover\:bg-indigo-100:hover { background-color: color-mix(in srgb, var(--brand-primary) 15%, transparent); }
        .bg-indigo-900 { background-color: color-mix(in srgb, var(--brand-primary) 25%, #1f2937); }
        .hover\:bg-indigo-900:hover { background-color: color-mix(in srgb, var(--brand-primary) 30%, #1f2937); }
        .border-indigo-500, .border-indigo-600 { border-color: var(--brand-primary); }
        .border-indigo-200 { border-color: color-mix(in srgb, var(--brand-primary) 25%, transparent); }
        .border-indigo-300 { border-color: color-mix(in srgb, var(--brand-primary) 40%, transparent); }
        .border-indigo-400 { border-color: color-mix(in srgb, var(--brand-primary) 60%, transparent); }
        .border-indigo-700 { border-color: color-mix(in srgb, var(--brand-primary) 70%, black); }
        .border-indigo-800 { border-color: color-mix(in srgb, var(--brand-primary) 50%, #1f2937); }
        .ring-indigo-500, .ring-indigo-600 { --tw-ring-color: var(--brand-primary); }
        .focus\:ring-indigo-500:focus, .focus\:ring-indigo-600:focus { --tw-ring-color: var(--brand-primary); }

        .text-purple-600, .text-purple-800 { color: var(--brand-secondary); }
        .text-purple-200 { color: color-mix(in srgb, var(--brand-secondary) 40%, white); }
        .text-purple-100 { color: color-mix(in srgb, var(--brand-secondary) 20%, white); }
        .bg-purple-600 { background-color: var(--brand-secondary); }
        .hover\:bg-purple-700:hover { background-color: color-mix(in srgb, var(--brand-secondary) 85%, black); }
        .bg-purple-100 { background-color: color-mix(in srgb, var(--brand-secondary) 12%, transparent); }
        .bg-purple-900 { background-color: color-mix(in srgb, var(--brand-secondary) 25%, #1f2937); }
        .ring-purple-500 { --tw-ring-color: var(--brand-secondary); }

        .text-cyan-700 { color: var(--brand-accent); }
        .text-cyan-300 { color: color-mix(in srgb, var(--brand-accent) 60%, white); }
        .text-cyan-100 { color: color-mix(in srgb, var(--brand-accent) 20%, white); }
        .bg-cyan-600 { background-color: var(--brand-accent); }
        .bg-cyan-50 { background-color: color-mix(in srgb, var(--brand-accent) 8%, transparent); }
        .bg-cyan-900 { background-color: color-mix(in srgb, var(--brand-accent) 25%, #1f2937); }
        .hover\:bg-cyan-100:hover { background-color: color-mix(in srgb, var(--brand-accent) 15%, transparent); }
        .hover\:bg-cyan-700:hover { background-color: color-mix(in srgb, var(--brand-accent) 85%, black); }
        .hover\:bg-cyan-900:hover { background-color: color-mix(in srgb, var(--brand-accent) 30%, #1f2937); }
        .border-cyan-200 { border-color: color-mix(in srgb, var(--brand-accent) 25%, transparent); }
        .border-cyan-800 { border-color: color-mix(in srgb, var(--brand-accent) 50%, #1f2937); }
        .ring-cyan-500 { --tw-ring-color: var(--brand-accent); }
    </style>
</head>
<body class="font-figtree antialiased">
    <div class="min-h-screen bg-gray-50 dark:bg-gray-950 relative">
        {{-- Background gradients --}}
        <div class="fixed inset-0 pointer-events-none -z-10">
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,color-mix(in_srgb,var(--brand-primary)_8%,transparent),transparent_50%)] dark:bg-[radial-gradient(circle_at_top_right,color-mix(in_srgb,var(--brand-primary)_4%,transparent),transparent_50%)]"></div>
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_bottom_left,color-mix(in_srgb,var(--brand-accent)_6%,transparent),transparent_50%)] dark:bg-[radial-gradient(circle_at_bottom_left,color-mix(in_srgb,var(--brand-accent)_3%,transparent),transparent_50%)]"></div>
        </div>

        @include('layouts.navigation')

        @isset($header)
            <header class="bg-white/80 dark:bg-gray-900/80 backdrop-blur-lg border-b border-gray-200 dark:border-gray-800">
                <div class="max-w-7xl mx-auto py-5 px-4 sm:px-6 lg:px-8">
                    <div class="flex items-center gap-3">
                        <div class="w-1 h-6 rounded-full brand-gradient"></div>
                        <h2 class="text-xl font-bold text-gray-900 dark:text-white">{{ $header }}</h2>
                    </div>
                </div>
            </header>
        @endisset

        <main class="animate-fade-in">
            {{ $slot }}
        </main>
    </div>

    <x-toast-notifications />
    <x-confirm-dialog />

    @stack('scripts')
</body>
</html>