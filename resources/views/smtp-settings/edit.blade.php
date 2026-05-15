<x-app-layout>
    <x-slot name="header">
        {{ __('Edit SMTP Setting') }}
    </x-slot>

    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm p-6">
            <form method="POST" action="{{ route('smtp-settings.update', $smtpSetting) }}">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="md:col-span-2">
                        <h3 class="text-base font-semibold text-gray-900 dark:text-gray-100">General Information</h3>
                    </div>

                    <div>
                        <x-input-label for="name" :value="__('Name')" />
                        <x-text-input id="name" class="block mt-1 w-full text-sm" type="text" name="name" :value="old('name', $smtpSetting->name)" required autofocus />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="mailer" :value="__('Mailer')" />
                        <select id="mailer" name="mailer"
                                class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-xl shadow-sm block mt-1 w-full text-sm">
                            <option value="smtp" {{ old('mailer', $smtpSetting->mailer) === 'smtp' ? 'selected' : '' }}>SMTP</option>
                            <option value="sendmail" {{ old('mailer', $smtpSetting->mailer) === 'sendmail' ? 'selected' : '' }}>Sendmail</option>
                            <option value="mail" {{ old('mailer', $smtpSetting->mailer) === 'mail' ? 'selected' : '' }}>PHP Mail</option>
                        </select>
                        <x-input-error :messages="$errors->get('mailer')" class="mt-2" />
                    </div>

                    <div class="md:col-span-2">
                        <h3 class="text-base font-semibold text-gray-900 dark:text-gray-100">Connection Details</h3>
                    </div>

                    <div>
                        <x-input-label for="host" :value="__('Host')" />
                        <x-text-input id="host" class="block mt-1 w-full text-sm" type="text" name="host" :value="old('host', $smtpSetting->host)" required />
                        <x-input-error :messages="$errors->get('host')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="port" :value="__('Port')" />
                        <x-text-input id="port" class="block mt-1 w-full text-sm" type="number" name="port" :value="old('port', $smtpSetting->port)" required />
                        <x-input-error :messages="$errors->get('port')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="encryption" :value="__('Encryption')" />
                        <select id="encryption" name="encryption"
                                class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-xl shadow-sm block mt-1 w-full text-sm">
                            <option value="null" {{ old('encryption', $smtpSetting->encryption) === null ? 'selected' : '' }}>None</option>
                            <option value="tls" {{ old('encryption', $smtpSetting->encryption) === 'tls' ? 'selected' : '' }}>TLS</option>
                            <option value="ssl" {{ old('encryption', $smtpSetting->encryption) === 'ssl' ? 'selected' : '' }}>SSL</option>
                        </select>
                        <x-input-error :messages="$errors->get('encryption')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="username" :value="__('Username')" />
                        <x-text-input id="username" class="block mt-1 w-full text-sm" type="text" name="username" :value="old('username', $smtpSetting->username)" />
                        <x-input-error :messages="$errors->get('username')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="password" :value="__('Password')" />
                        <x-text-input id="password" class="block mt-1 w-full text-sm" type="password" name="password" />
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Leave empty to keep current password.</p>
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <div class="md:col-span-2">
                        <h3 class="text-base font-semibold text-gray-900 dark:text-gray-100">From Details</h3>
                    </div>

                    <div>
                        <x-input-label for="from_address" :value="__('From Address')" />
                        <x-text-input id="from_address" class="block mt-1 w-full text-sm" type="email" name="from_address" :value="old('from_address', $smtpSetting->from_address)" required />
                        <x-input-error :messages="$errors->get('from_address')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="from_name" :value="__('From Name')" />
                        <x-text-input id="from_name" class="block mt-1 w-full text-sm" type="text" name="from_name" :value="old('from_name', $smtpSetting->from_name)" />
                        <x-input-error :messages="$errors->get('from_name')" class="mt-2" />
                    </div>

                    <div class="md:col-span-2">
                        <h3 class="text-base font-semibold text-gray-900 dark:text-gray-100">Options</h3>
                    </div>

                    <div class="flex items-center space-x-6">
                        <label class="inline-flex items-center">
                            <input type="checkbox" name="is_default" value="1" {{ old('is_default', $smtpSetting->is_default) ? 'checked' : '' }}
                                   class="rounded-lg border-gray-300 dark:border-gray-700 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:focus:ring-indigo-600 dark:bg-gray-900">
                            <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">{{ __('Set as Default') }}</span>
                        </label>

                        <label class="inline-flex items-center">
                            <input type="checkbox" name="is_shared" value="1" {{ old('is_shared', $smtpSetting->is_shared) ? 'checked' : '' }}
                                   class="rounded-lg border-gray-300 dark:border-gray-700 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:focus:ring-indigo-600 dark:bg-gray-900">
                            <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">{{ __('Share with Team') }}</span>
                        </label>
                    </div>
                </div>

                <div class="flex items-center justify-end mt-6 space-x-3">
                    <a href="{{ route('smtp-settings.index') }}"
                       class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 text-sm font-semibold hover:bg-gray-50 dark:hover:bg-gray-800 transition-all">
                        Cancel
                    </a>
                    <button type="submit" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl brand-gradient text-white text-sm font-semibold hover:opacity-90 transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        {{ __('Update SMTP Setting') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
