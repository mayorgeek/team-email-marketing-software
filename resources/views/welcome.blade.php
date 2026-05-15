<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <script>if(localStorage.getItem('darkMode')==='true')document.documentElement.classList.add('dark')</script>

    <title>{{ config('app.name', 'CyberDeals') }} — Email Marketing Platform</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <style>
            /*! tailwindcss v4.0.7 | MIT License | https://tailwindcss.com */
            /* Tailwind fallback styles here if Vite is not running */
        </style>
    @endif

    <style>
        :root {
            --brand-primary: {{ config('brand.primary_color', '#6366f1') }};
            --brand-secondary: {{ config('brand.secondary_color', '#8b5cf6') }};
            --brand-accent: {{ config('brand.accent_color', '#06b6d4') }};
            --brand-name: '{{ config('brand.company_name', 'CyberDeals') }}';
        }
        html { scroll-behavior: smooth; }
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
        .hover\:brand-gradient:hover {
            background: linear-gradient(135deg, var(--brand-primary), var(--brand-secondary));
        }
        .brand-border {
            border-color: var(--brand-primary);
        }
        .brand-ring {
            box-shadow: 0 0 0 2px var(--brand-primary);
        }
        .brand-glow {
            box-shadow: 0 0 30px -5px color-mix(in srgb, var(--brand-primary) 40%, transparent);
        }
        .feature-card:hover {
            border-color: var(--brand-primary);
            box-shadow: 0 0 25px -8px color-mix(in srgb, var(--brand-primary) 30%, transparent);
        }
        .step-number {
            background: linear-gradient(135deg, var(--brand-primary), var(--brand-secondary));
        }
        @media (prefers-color-scheme: dark) {
            .dark\:brand-border {
                border-color: var(--brand-primary);
            }
        }
    </style>
</head>
<body class="font-figtree antialiased bg-white dark:bg-gray-950 text-gray-900 dark:text-gray-100">

    {{-- Navigation --}}
    <nav class="fixed top-0 left-0 right-0 z-50 bg-white/80 dark:bg-gray-950/80 backdrop-blur-lg border-b border-gray-200 dark:border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <a href="/" class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg brand-gradient flex items-center justify-center text-white font-bold text-sm">E</div>
                    <span class="font-bold text-lg">{{ config('brand.company_name', config('app.name', 'CyberDeals')) }}</span>
                </a>
                <div class="hidden md:flex items-center gap-6">
                    <a href="#features" class="text-sm font-medium text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white transition-colors">Features</a>
                    <a href="#how-it-works" class="text-sm font-medium text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white transition-colors">How It Works</a>
                    <a href="#contact" class="text-sm font-medium text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white transition-colors">Contact</a>
                </div>
                <div class="flex items-center gap-3">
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
                    @auth
                        <a href="{{ url('/dashboard') }}" class="text-sm font-semibold px-4 py-2 rounded-lg brand-gradient text-white hover:opacity-90 transition-opacity">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-medium text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white transition-colors">Log in</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="text-sm font-semibold px-4 py-2 rounded-lg brand-gradient text-white hover:opacity-90 transition-opacity">Get Started</a>
                        @endif
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    {{-- Hero --}}
    <section class="relative pt-24 pb-20 sm:pt-32 sm:pb-28 overflow-hidden">
        <div class="absolute inset-0 -z-10">
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,color-mix(in_srgb,var(--brand-primary)_15%,transparent),transparent_50%)] dark:bg-[radial-gradient(circle_at_top_right,color-mix(in_srgb,var(--brand-primary)_8%,transparent),transparent_50%)]"></div>
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_bottom_left,color-mix(in_srgb,var(--brand-accent)_10%,transparent),transparent_50%)] dark:bg-[radial-gradient(circle_at_bottom_left,color-mix(in_srgb,var(--brand-accent)_5%,transparent),transparent_50%)]"></div>
        </div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-gray-100 dark:bg-gray-800 text-xs font-semibold text-gray-600 dark:text-gray-400 mb-8">
                <span class="w-2 h-2 rounded-full bg-green-500"></span>
                {{ __('All-in-One Email Marketing Platform') }}
            </div>
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight leading-tight max-w-4xl mx-auto">
                Send Beautiful<br/>
                <span class="brand-text">Email Campaigns</span><br/>
                That Drive Results
            </h1>
            <p class="mt-6 text-lg sm:text-xl text-gray-600 dark:text-gray-400 max-w-2xl mx-auto leading-relaxed">
                Manage your email marketing effortlessly. Create stunning templates, configure SMTP, segment your audience, and track campaign performance — all from one powerful dashboard.
            </p>
            <div class="mt-10 flex flex-col sm:flex-row items-center justify-center gap-4">
                @auth
                    <a href="{{ url('/dashboard') }}" class="px-8 py-3.5 rounded-xl brand-gradient text-white font-semibold text-sm sm:text-base hover:opacity-90 transition-all brand-glow">Go to Dashboard</a>
                @else
                    <a href="{{ route('register') }}" class="px-8 py-3.5 rounded-xl brand-gradient text-white font-semibold text-sm sm:text-base hover:opacity-90 transition-all brand-glow">Start Free Trial</a>
                    <a href="{{ route('login') }}" class="px-8 py-3.5 rounded-xl border border-gray-300 dark:border-gray-700 text-gray-700 dark:text-gray-300 font-semibold text-sm sm:text-base hover:bg-gray-50 dark:hover:bg-gray-800 transition-all">Sign In</a>
                @endauth
            </div>
            <div class="mt-12 flex items-center justify-center gap-8 text-sm text-gray-500 dark:text-gray-500">
                <span class="flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                    No credit card required
                </span>
                <span class="flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                    Team collaboration
                </span>
                <span class="flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                    SMTP integration
                </span>
            </div>
        </div>
    </section>

    {{-- Features --}}
    <section id="features" class="py-20 sm:py-28 bg-gray-50 dark:bg-gray-900/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight">Everything You Need</h2>
                <p class="mt-4 text-lg text-gray-600 dark:text-gray-400">Powerful features designed for teams that take email marketing seriously.</p>
            </div>
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
                {{-- Feature 1 --}}
                <div class="feature-card group p-6 sm:p-8 rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 transition-all duration-300">
                    <div class="w-12 h-12 rounded-xl brand-gradient flex items-center justify-center mb-5">
                        <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    </div>
                    <h3 class="text-lg font-bold mb-2">Rich Email Editor</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed">WYSIWYG editor with source mode, multiple fonts, image embedding, and full HTML template support. Create beautiful emails without coding.</p>
                </div>
                {{-- Feature 2 --}}
                <div class="feature-card group p-6 sm:p-8 rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 transition-all duration-300">
                    <div class="w-12 h-12 rounded-xl brand-gradient flex items-center justify-center mb-5">
                        <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <h3 class="text-lg font-bold mb-2">SMTP Configuration</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed">Connect your own SMTP server or use ours. Manage multiple SMTP profiles, test connections, and switch between providers seamlessly.</p>
                </div>
                {{-- Feature 3 --}}
                <div class="feature-card group p-6 sm:p-8 rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 transition-all duration-300">
                    <div class="w-12 h-12 rounded-xl brand-gradient flex items-center justify-center mb-5">
                        <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    </div>
                    <h3 class="text-lg font-bold mb-2">Client Management</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed">Import and manage your contact lists with ease. Bulk operations, CSV import, and detailed client profiles keep your audience organized.</p>
                </div>
                {{-- Feature 4 --}}
                <div class="feature-card group p-6 sm:p-8 rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 transition-all duration-300">
                    <div class="w-12 h-12 rounded-xl brand-gradient flex items-center justify-center mb-5">
                        <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <h3 class="text-lg font-bold mb-2">Campaign Management</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed">Create, send, and track email campaigns. Batch sending, delivery status monitoring, and detailed campaign analytics at your fingertips.</p>
                </div>
                {{-- Feature 5 --}}
                <div class="feature-card group p-6 sm:p-8 rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 transition-all duration-300">
                    <div class="w-12 h-12 rounded-xl brand-gradient flex items-center justify-center mb-5">
                        <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    </div>
                    <h3 class="text-lg font-bold mb-2">Support Ticketing</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed">Built-in ticket system for customer support. Track, assign, and manage support requests alongside your marketing campaigns.</p>
                </div>
                {{-- Feature 6 --}}
                <div class="feature-card group p-6 sm:p-8 rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 transition-all duration-300">
                    <div class="w-12 h-12 rounded-xl brand-gradient flex items-center justify-center mb-5">
                        <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    </div>
                    <h3 class="text-lg font-bold mb-2">Analytics & Logs</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed">Full activity logging with user-level tracking. Monitor every action, sent email, and system change with detailed audit trails.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- How It Works --}}
    <section id="how-it-works" class="py-20 sm:py-28">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight">Get Started in Minutes</h2>
                <p class="mt-4 text-lg text-gray-600 dark:text-gray-400">Simple steps to launch your first email campaign.</p>
            </div>
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-8">
                {{-- Step 1 --}}
                <div class="text-center">
                    <div class="step-number w-14 h-14 rounded-2xl flex items-center justify-center mx-auto mb-5 text-white text-xl font-bold">1</div>
                    <h3 class="text-lg font-bold mb-2">Configure SMTP</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed">Connect your email provider by adding your SMTP settings. Test the connection to ensure everything works.</p>
                </div>
                {{-- Step 2 --}}
                <div class="text-center">
                    <div class="step-number w-14 h-14 rounded-2xl flex items-center justify-center mx-auto mb-5 text-white text-xl font-bold">2</div>
                    <h3 class="text-lg font-bold mb-2">Create Template</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed">Design your email using the rich editor or paste any HTML template. Preview before sending.</p>
                </div>
                {{-- Step 3 --}}
                <div class="text-center">
                    <div class="step-number w-14 h-14 rounded-2xl flex items-center justify-center mx-auto mb-5 text-white text-xl font-bold">3</div>
                    <h3 class="text-lg font-bold mb-2">Import Clients</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed">Upload your client list via CSV or add manually. Organize and manage your audience.</p>
                </div>
                {{-- Step 4 --}}
                <div class="text-center">
                    <div class="step-number w-14 h-14 rounded-2xl flex items-center justify-center mx-auto mb-5 text-white text-xl font-bold">4</div>
                    <h3 class="text-lg font-bold mb-2">Launch Campaign</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed">Select your template and audience, then send. Monitor delivery status and track results.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Stats / CTA --}}
    <section class="py-20 sm:py-28 bg-gray-50 dark:bg-gray-900/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="rounded-3xl brand-gradient-2 p-8 sm:p-12 lg:p-16 text-center text-white relative overflow-hidden">
                <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_left,rgba(255,255,255,0.1),transparent_60%)]"></div>
                <div class="relative z-10">
                    <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight mb-4">Ready to Transform Your Email Marketing?</h2>
                    <p class="text-lg sm:text-xl opacity-90 max-w-2xl mx-auto mb-8">Join teams that trust {{ config('brand.company_name', 'CyberDeals') }} to power their email campaigns.</p>
                    <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="px-8 py-3.5 rounded-xl bg-white text-gray-900 font-bold text-sm sm:text-base hover:bg-gray-100 transition-all">Go to Dashboard</a>
                        @else
                            <a href="{{ route('register') }}" class="px-8 py-3.5 rounded-xl bg-white text-gray-900 font-bold text-sm sm:text-base hover:bg-gray-100 transition-all">Get Started Now</a>
                            <a href="{{ route('login') }}" class="px-8 py-3.5 rounded-xl border border-white/30 text-white font-semibold text-sm sm:text-base hover:bg-white/10 transition-all">Sign In</a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Contact --}}
    <section id="contact" class="py-20 sm:py-28">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl mx-auto text-center">
                <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight mb-4">Get In Touch</h2>
                <p class="text-lg text-gray-600 dark:text-gray-400 mb-12">Have questions or need help? We're here for you.</p>
                <div class="grid sm:grid-cols-2 gap-6">
                    <div class="p-6 rounded-2xl border border-gray-200 dark:border-gray-800 text-left">
                        <div class="w-10 h-10 rounded-lg brand-gradient flex items-center justify-center mb-4">
                            <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        </div>
                        <h3 class="font-bold mb-1">Email Us</h3>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Reach out to our team for support and inquiries.</p>
                        <a href="mailto:support@aiotouchsoftwares.com" class="brand-text font-semibold text-sm mt-3 inline-block">support@aiotouchsoftwares.com</a>
                    </div>
                    <div class="p-6 rounded-2xl border border-gray-200 dark:border-gray-800 text-left">
                        <div class="w-10 h-10 rounded-lg brand-gradient flex items-center justify-center mb-4">
                            <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>
                        </div>
                        <h3 class="font-bold mb-1">Visit Our Website</h3>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Learn more about Aiotouch Softwares and our services.</p>
                        <a href="https://aiotouchsoftwares.com" target="_blank" rel="noopener noreferrer" class="brand-text font-semibold text-sm mt-3 inline-block">aiotouchsoftwares.com</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Footer --}}
    <footer class="border-t border-gray-200 dark:border-gray-800 py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row items-center justify-between gap-6">
                <div class="flex items-center gap-2.5">
                    <div class="w-7 h-7 rounded-lg brand-gradient flex items-center justify-center text-white font-bold text-xs">E</div>
                    <span class="font-bold">{{ config('brand.company_name', config('app.name', 'CyberDeals')) }}</span>
                </div>
                <div class="flex items-center gap-6 text-sm text-gray-500 dark:text-gray-500">
                    <a href="#features" class="hover:text-gray-900 dark:hover:text-gray-300 transition-colors">Features</a>
                    <a href="#how-it-works" class="hover:text-gray-900 dark:hover:text-gray-300 transition-colors">How It Works</a>
                    <a href="#contact" class="hover:text-gray-900 dark:hover:text-gray-300 transition-colors">Contact</a>
                </div>
            </div>
            <div class="mt-8 pt-6 border-t border-gray-200 dark:border-gray-800 flex flex-col sm:flex-row items-center justify-between gap-4">
                <p class="text-xs text-gray-500 dark:text-gray-500">
                    &copy; {{ date('Y') }} {{ config('brand.company_name', config('app.name', 'CyberDeals')) }}. All rights reserved.
                </p>
                <p class="text-xs text-gray-500 dark:text-gray-500 flex items-center gap-1">
                    Powered by
                    <a href="https://aiotouchsoftwares.com" target="_blank" rel="noopener noreferrer" class="font-semibold brand-text hover:opacity-80 transition-opacity">
                        Aiotouch Softwares
                    </a>
                </p>
            </div>
        </div>
    </footer>

</body>
</html>
