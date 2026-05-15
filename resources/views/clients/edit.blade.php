<x-app-layout>
    <x-slot name="header">{{ __('Edit Client') }}</x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm overflow-hidden">
            <div class="p-6">
                <form method="POST" action="{{ route('clients.update', $client) }}" class="space-y-8">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <x-input-label for="name" :value="__('Name')" />
                            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" value="{{ old('name', $client->name) }}" />
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="email" :value="__('Email')" />
                            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" value="{{ old('email', $client->email) }}" />
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="phone" :value="__('Phone')" />
                            <x-text-input id="phone" name="phone" type="text" class="mt-1 block w-full" value="{{ old('phone', $client->phone) }}" />
                            <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="website" :value="__('Website')" />
                            <x-text-input id="website" name="website" type="url" class="mt-1 block w-full" value="{{ old('website', $client->website) }}" />
                            <x-input-error :messages="$errors->get('website')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="company" :value="__('Company')" />
                            <x-text-input id="company" name="company" type="text" class="mt-1 block w-full" value="{{ old('company', $client->company) }}" />
                            <x-input-error :messages="$errors->get('company')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="address" :value="__('Address')" />
                            <x-text-input id="address" name="address" type="text" class="mt-1 block w-full" value="{{ old('address', $client->address) }}" />
                            <x-input-error :messages="$errors->get('address')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="city" :value="__('City')" />
                            <x-text-input id="city" name="city" type="text" class="mt-1 block w-full" value="{{ old('city', $client->city) }}" />
                            <x-input-error :messages="$errors->get('city')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="state" :value="__('State')" />
                            <x-text-input id="state" name="state" type="text" class="mt-1 block w-full" value="{{ old('state', $client->state) }}" />
                            <x-input-error :messages="$errors->get('state')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="zip" :value="__('ZIP Code')" />
                            <x-text-input id="zip" name="zip" type="text" class="mt-1 block w-full" value="{{ old('zip', $client->zip) }}" />
                            <x-input-error :messages="$errors->get('zip')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="country" :value="__('Country')" />
                            <x-text-input id="country" name="country" type="text" class="mt-1 block w-full" value="{{ old('country', $client->country) }}" />
                            <x-input-error :messages="$errors->get('country')" class="mt-2" />
                        </div>
                    </div>

                    <div class="border-t border-gray-200 dark:border-gray-700 pt-6">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">{{ __('Custom Fields') }}</h3>

                        <div x-data="{
                            fields: {{ json_encode(
                                $client->custom_fields
                                    ? collect($client->custom_fields)->map(fn($v, $k) => ['key' => $k, 'value' => $v])->values()->toArray()
                                    : []
                            ) }}
                        }" class="space-y-3">
                            <template x-for="(field, index) in fields" :key="index">
                                <div class="flex items-start gap-3">
                                    <div class="flex-1">
                                        <x-input-label :value="__('Key')" />
                                        <x-text-input type="text" x-bind:name="'custom_fields[' + index + '][key]'" x-model="field.key" class="mt-1 block w-full" />
                                    </div>
                                    <div class="flex-1">
                                        <x-input-label :value="__('Value')" />
                                        <x-text-input type="text" x-bind:name="'custom_fields[' + index + '][value]'" x-model="field.value" class="mt-1 block w-full" />
                                    </div>
                                    <button type="button" @click="fields.splice(index, 1)"
                                            class="mt-6 inline-flex items-center px-3 py-1.5 rounded-lg bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-800 text-xs font-medium text-red-700 dark:text-red-300 hover:bg-red-100">
                                        {{ __('Remove') }}
                                    </button>
                                </div>
                            </template>

                            <button type="button" @click="fields.push({ key: '', value: '' })"
                                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 text-sm font-semibold hover:bg-gray-50 dark:hover:bg-gray-800 transition-all">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                </svg>
                                {{ __('Add Field') }}
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center gap-4 pt-4">
                        <button type="submit"
                                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl brand-gradient text-white text-sm font-semibold hover:opacity-90 transition-all">
                            {{ __('Update Client') }}
                        </button>
                        <a href="{{ route('clients.index') }}"
                           class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 text-sm font-semibold hover:bg-gray-50 dark:hover:bg-gray-800 transition-all">
                            {{ __('Cancel') }}
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
