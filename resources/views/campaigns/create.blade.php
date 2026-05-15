<x-app-layout>
    <x-slot name="header">{{ __('Create Campaign') }}</x-slot>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm overflow-hidden">
            <form method="POST" action="{{ route('campaigns.store') }}" class="p-6">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <x-input-label for="name" :value="__('Campaign Name')" />
                        <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="mail_id" :value="__('Mail')" />
                        <select id="mail_id" name="mail_id"
                                class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm block mt-1 w-full">
                            <option value="">Select Mail</option>
                            @foreach ($mails as $mail)
                                <option value="{{ $mail->id }}" {{ old('mail_id') == $mail->id ? 'selected' : '' }}>
                                    {{ $mail->subject }}
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('mail_id')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="smtp_setting_id" :value="__('SMTP Setting')" />
                        <select id="smtp_setting_id" name="smtp_setting_id"
                                class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm block mt-1 w-full">
                            <option value="">Select SMTP Setting (optional, uses default)</option>
                            @foreach ($smtpSettings as $setting)
                                <option value="{{ $setting->id }}" {{ old('smtp_setting_id') == $setting->id ? 'selected' : '' }}>
                                    {{ $setting->name }} ({{ $setting->host }})
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('smtp_setting_id')" class="mt-2" />
                    </div>
                </div>

                <div class="mt-8">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Select Clients</h3>
                        <span class="text-sm text-gray-500 dark:text-gray-400"
                              x-data="{ count: 0 }"
                              x-init="() => {
                                  document.querySelectorAll('.client-checkbox').forEach(cb => {
                                      cb.addEventListener('change', () => {
                                          count = document.querySelectorAll('.client-checkbox:checked').length;
                                      });
                                  });
                              }">
                            Selected: <span x-text="count" class="font-semibold text-indigo-600 dark:text-indigo-400">0</span>
                        </span>
                    </div>

                    <div class="overflow-x-auto border border-gray-200 dark:border-gray-700 rounded-xl">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead>
                                <tr>
                                    <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                        <input type="checkbox" id="select-all"
                                               class="rounded-lg border-gray-300 dark:border-gray-700 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:focus:ring-indigo-600 dark:bg-gray-900"
                                               x-data
                                               x-on:change="
                                                   document.querySelectorAll('.client-checkbox').forEach(cb => cb.checked = $event.target.checked);
                                                   document.querySelectorAll('.client-checkbox').forEach(cb => cb.dispatchEvent(new Event('change')));
                                               ">
                                    </th>
                                    <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Name</th>
                                    <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Email</th>
                                    <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Company</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                @forelse ($clients as $client)
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
                                        <td class="px-6 py-3 whitespace-nowrap text-sm">
                                            <input type="checkbox" name="client_ids[]" value="{{ $client->id }}"
                                                   class="client-checkbox rounded-lg border-gray-300 dark:border-gray-700 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:focus:ring-indigo-600 dark:bg-gray-900"
                                                   {{ in_array($client->id, old('client_ids', [])) ? 'checked' : '' }}
                                                   x-data
                                                   x-on:change="() => {
                                                       const checkboxes = document.querySelectorAll('.client-checkbox');
                                                       const checked = document.querySelectorAll('.client-checkbox:checked');
                                                       document.getElementById('select-all').checked = checkboxes.length === checked.length;
                                                       document.querySelector('[x-data]').__x.$data.count = checked.length;
                                                   }">
                                        </td>
                                        <td class="px-6 py-3 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                            {{ $client->name }}
                                        </td>
                                        <td class="px-6 py-3 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                            {{ $client->email }}
                                        </td>
                                        <td class="px-6 py-3 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                            {{ $client->company ?? '—' }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-6 py-8 text-center text-gray-500 dark:text-gray-400">
                                            No clients found. <a href="{{ route('clients.create') }}" class="text-indigo-600 dark:text-indigo-400 hover:underline">Create a client</a> first.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <x-input-error :messages="$errors->get('client_ids')" class="mt-2" />
                </div>

                <div class="flex items-center justify-end mt-8 gap-3">
                    <a href="{{ route('campaigns.index') }}"
                       class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 text-sm font-semibold hover:bg-gray-50 dark:hover:bg-gray-800 transition-all">
                        {{ __('Cancel') }}
                    </a>
                    <x-primary-button>
                        {{ __('Create Campaign') }}
                    </x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
