@php
    $brand = config('brand.company_name', 'SalesVault');
@endphp

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-900 dark:text-gray-100 leading-tight">
            {{ __('Brand Settings') }}
        </h2>
    </x-slot>

    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm p-6 text-gray-900 dark:text-gray-100">
            <form method="POST" action="{{ route('admin.brand-settings.update') }}" class="space-y-6">
                @csrf

                <div>
                    <x-input-label for="company_name" :value="__('Company Name')" />
                    <x-text-input id="company_name" name="company_name" type="text" class="mt-1 block w-full" :value="old('company_name', config('brand.company_name', 'SalesVault'))" required />
                    <x-input-error :messages="$errors->get('company_name')" class="mt-2" />
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <x-input-label for="primary_color" :value="__('Primary Color')" />
                        <div class="mt-1 flex items-center space-x-3">
                            <input type="color" id="primary_color" name="primary_color" value="{{ old('primary_color', config('brand.primary_color', '#4F46E5')) }}" class="h-10 w-16 rounded border border-gray-300 dark:border-gray-700 cursor-pointer">
                            <x-text-input id="primary_color_hex" type="text" class="block w-full" :value="old('primary_color', config('brand.primary_color', '#4F46E5'))" oninput="document.getElementById('primary_color').value = this.value" />
                        </div>
                        <div class="mt-2 h-8 rounded-md" id="primary_preview" style="background-color: {{ old('primary_color', config('brand.primary_color', '#4F46E5')) }}"></div>
                        <p class="mt-2 text-xs text-gray-500 dark:text-gray-400 leading-relaxed">
                            {{ __('Affects: primary buttons, navigation active states, table borders, focus rings, and most interactive elements throughout the platform.') }}
                        </p>
                        <x-input-error :messages="$errors->get('primary_color')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="secondary_color" :value="__('Secondary Color')" />
                        <div class="mt-1 flex items-center space-x-3">
                            <input type="color" id="secondary_color" name="secondary_color" value="{{ old('secondary_color', config('brand.secondary_color', '#7C3AED')) }}" class="h-10 w-16 rounded border border-gray-300 dark:border-gray-700 cursor-pointer">
                            <x-text-input id="secondary_color_hex" type="text" class="block w-full" :value="old('secondary_color', config('brand.secondary_color', '#7C3AED'))" oninput="document.getElementById('secondary_color').value = this.value" />
                        </div>
                        <div class="mt-2 h-8 rounded-md" id="secondary_preview" style="background-color: {{ old('secondary_color', config('brand.secondary_color', '#7C3AED')) }}"></div>
                        <p class="mt-2 text-xs text-gray-500 dark:text-gray-400 leading-relaxed">
                            {{ __('Affects: secondary text accents, labels, badges, stat cards, and certain sidebar or admin panel highlights.') }}
                        </p>
                        <x-input-error :messages="$errors->get('secondary_color')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="accent_color" :value="__('Accent Color')" />
                        <div class="mt-1 flex items-center space-x-3">
                            <input type="color" id="accent_color" name="accent_color" value="{{ old('accent_color', config('brand.accent_color', '#06B6D4')) }}" class="h-10 w-16 rounded border border-gray-300 dark:border-gray-700 cursor-pointer">
                            <x-text-input id="accent_color_hex" type="text" class="block w-full" :value="old('accent_color', config('brand.accent_color', '#06B6D4'))" oninput="document.getElementById('accent_color').value = this.value" />
                        </div>
                        <div class="mt-2 h-8 rounded-md" id="accent_preview" style="background-color: {{ old('accent_color', config('brand.accent_color', '#06B6D4')) }}"></div>
                        <p class="mt-2 text-xs text-gray-500 dark:text-gray-400 leading-relaxed">
                            {{ __('Affects: info banners, highlighted elements, accent borders, certain alert boxes, and special callout sections.') }}
                        </p>
                        <x-input-error :messages="$errors->get('accent_color')" class="mt-2" />
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <form method="POST" action="{{ route('admin.brand-settings.reset') }}" onsubmit="window.confirmForm(this, '{{ __('Reset all brand settings to their default values? This cannot be undone.') }}', '{{ __('Reset') }}'); return false;">
                        @csrf
                        <button type="submit" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-red-300 dark:border-red-700 text-red-700 dark:text-red-400 text-sm font-semibold hover:bg-red-50 dark:hover:bg-red-900/20 transition-all">
                            {{ __('Reset to Defaults') }}
                        </button>
                    </form>
                    <button type="submit" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl brand-gradient text-white text-sm font-semibold hover:opacity-90 transition-all">
                        {{ __('Save Brand Settings') }}
                    </button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
    <script>
        document.getElementById('primary_color')?.addEventListener('input', function() {
            document.getElementById('primary_color_hex').value = this.value;
            document.getElementById('primary_preview').style.backgroundColor = this.value;
        });
        document.getElementById('primary_color_hex')?.addEventListener('input', function() {
            if (/^#[0-9A-Fa-f]{6}$/.test(this.value)) {
                document.getElementById('primary_color').value = this.value;
                document.getElementById('primary_preview').style.backgroundColor = this.value;
            }
        });
        document.getElementById('secondary_color')?.addEventListener('input', function() {
            document.getElementById('secondary_color_hex').value = this.value;
            document.getElementById('secondary_preview').style.backgroundColor = this.value;
        });
        document.getElementById('secondary_color_hex')?.addEventListener('input', function() {
            if (/^#[0-9A-Fa-f]{6}$/.test(this.value)) {
                document.getElementById('secondary_color').value = this.value;
                document.getElementById('secondary_preview').style.backgroundColor = this.value;
            }
        });
        document.getElementById('accent_color')?.addEventListener('input', function() {
            document.getElementById('accent_color_hex').value = this.value;
            document.getElementById('accent_preview').style.backgroundColor = this.value;
        });
        document.getElementById('accent_color_hex')?.addEventListener('input', function() {
            if (/^#[0-9A-Fa-f]{6}$/.test(this.value)) {
                document.getElementById('accent_color').value = this.value;
                document.getElementById('accent_preview').style.backgroundColor = this.value;
            }
        });
    </script>
    @endpush
</x-app-layout>
