<x-app-layout>
    <x-slot name="header">
        {{ __('Dashboard') }}
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            {{-- Stats Grid --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                <div class="relative group cursor-default">
                    <div class="absolute inset-0 brand-gradient rounded-2xl opacity-80 group-hover:opacity-100 transition-all duration-300"></div>
                    <div class="relative p-6 rounded-2xl brand-gradient shadow-lg group-hover:shadow-xl group-hover:-translate-y-0.5 transition-all duration-300">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-indigo-100 text-xs font-semibold uppercase tracking-wider">{{ __('My Clients') }}</p>
                                <p class="text-white text-3xl font-bold mt-1.5">{{ $myClients ?? 0 }}</p>
                            </div>
                            <div class="p-3 bg-white/20 rounded-xl">
                                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="relative group cursor-default">
                    <div class="absolute inset-0 bg-gradient-to-br from-purple-500 to-pink-600 rounded-2xl opacity-80 group-hover:opacity-100 transition-all duration-300"></div>
                    <div class="relative p-6 rounded-2xl bg-gradient-to-br from-purple-500 to-pink-600 shadow-lg group-hover:shadow-xl group-hover:-translate-y-0.5 transition-all duration-300">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-purple-100 text-xs font-semibold uppercase tracking-wider">{{ __('My Campaigns') }}</p>
                                <p class="text-white text-3xl font-bold mt-1.5">{{ $myCampaigns ?? 0 }}</p>
                            </div>
                            <div class="p-3 bg-white/20 rounded-xl">
                                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="relative group cursor-default">
                    <div class="absolute inset-0 bg-gradient-to-br from-cyan-500 to-blue-600 rounded-2xl opacity-80 group-hover:opacity-100 transition-all duration-300"></div>
                    <div class="relative p-6 rounded-2xl bg-gradient-to-br from-cyan-500 to-blue-600 shadow-lg group-hover:shadow-xl group-hover:-translate-y-0.5 transition-all duration-300">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-cyan-100 text-xs font-semibold uppercase tracking-wider">{{ __('Available Mails') }}</p>
                                <p class="text-white text-3xl font-bold mt-1.5">{{ $availableMails ?? 0 }}</p>
                            </div>
                            <div class="p-3 bg-white/20 rounded-xl">
                                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="relative group cursor-default">
                    <div class="absolute inset-0 bg-gradient-to-br from-emerald-500 to-teal-600 rounded-2xl opacity-80 group-hover:opacity-100 transition-all duration-300"></div>
                    <div class="relative p-6 rounded-2xl bg-gradient-to-br from-emerald-500 to-teal-600 shadow-lg group-hover:shadow-xl group-hover:-translate-y-0.5 transition-all duration-300">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-emerald-100 text-xs font-semibold uppercase tracking-wider">{{ __('Sent Emails') }}</p>
                                <p class="text-white text-3xl font-bold mt-1.5">{{ $sentEmails ?? 0 }}</p>
                            </div>
                            <div class="p-3 bg-white/20 rounded-xl">
                                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="relative group cursor-default">
                    <div class="absolute inset-0 bg-gradient-to-br from-red-500 to-rose-600 rounded-2xl opacity-80 group-hover:opacity-100 transition-all duration-300"></div>
                    <div class="relative p-6 rounded-2xl bg-gradient-to-br from-red-500 to-rose-600 shadow-lg group-hover:shadow-xl group-hover:-translate-y-0.5 transition-all duration-300">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-red-100 text-xs font-semibold uppercase tracking-wider">{{ __('Failed Emails') }}</p>
                                <p class="text-white text-3xl font-bold mt-1.5">{{ $failedEmails ?? 0 }}</p>
                            </div>
                            <div class="p-3 bg-white/20 rounded-xl">
                                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="relative group cursor-default">
                    <div class="absolute inset-0 bg-gradient-to-br from-amber-500 to-orange-600 rounded-2xl opacity-80 group-hover:opacity-100 transition-all duration-300"></div>
                    <div class="relative p-6 rounded-2xl bg-gradient-to-br from-amber-500 to-orange-600 shadow-lg group-hover:shadow-xl group-hover:-translate-y-0.5 transition-all duration-300">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-amber-100 text-xs font-semibold uppercase tracking-wider">{{ __('Clients Reached') }}</p>
                                <p class="text-white text-3xl font-bold mt-1.5">{{ $clientsReached ?? 0 }}</p>
                            </div>
                            <div class="p-3 bg-white/20 rounded-xl">
                                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Progress Bar --}}
            @php
                $sent = $sentEmails ?? 0;
                $failed = $failedEmails ?? 0;
                $pending = $pendingEmails ?? 0;
                $total = $sent + $failed + $pending;
                $progressPercent = $total > 0 ? round(($sent / $total) * 100) : 0;
            @endphp

            <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-base font-bold text-gray-900 dark:text-white">{{ __('Overall Progress') }}</h3>
                    <span class="text-sm font-semibold brand-text">{{ $progressPercent }}% {{ __('Complete') }}</span>
                </div>
                <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-3 overflow-hidden">
                    <div class="brand-gradient h-3 rounded-full transition-all duration-1000 ease-out" style="width: {{ $progressPercent }}%"></div>
                </div>
                <div class="flex justify-between mt-3 text-sm text-gray-500 dark:text-gray-400">
                    <span class="flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                        {{ __('Sent') }}: {{ $sent }}
                    </span>
                    <span class="flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-red-500"></span>
                        {{ __('Failed') }}: {{ $failed }}
                    </span>
                    <span class="flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-gray-400"></span>
                        {{ __('Pending') }}: {{ $pending }}
                    </span>
                </div>
            </div>

            {{-- Recent Campaigns --}}
            <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm overflow-hidden">
                <div class="px-6 py-5 border-b border-gray-200 dark:border-gray-800 flex items-center justify-between">
                    <h3 class="text-base font-bold text-gray-900 dark:text-white">{{ __('Recent Campaigns') }}</h3>
                    <a href="{{ route('campaigns.index') }}" class="text-sm font-medium brand-text hover:opacity-80 transition-opacity">{{ __('View all') }}</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-800">
                        <thead class="bg-gray-50 dark:bg-gray-900/50">
                            <tr>
                                <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">{{ __('Name') }}</th>
                                <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">{{ __('Status') }}</th>
                                <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">{{ __('Sent') }}</th>
                                <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">{{ __('Date') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                            @forelse($recentCampaigns ?? [] as $campaign)
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white">{{ $campaign->name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2.5 py-1 inline-flex text-xs leading-5 font-semibold rounded-full
                                            @if($campaign->status === 'completed') bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400
                                            @elseif($campaign->status === 'sending') bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400
                                            @elseif($campaign->status === 'failed' || $campaign->status === 'partially_failed') bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400
                                            @else bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-300 @endif">
                                            {{ str_replace('_', ' ', ucfirst($campaign->status)) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">{{ $campaign->sent_count ?? 0 }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">{{ $campaign->created_at->format('M d, Y') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-12 text-center">
                                        <svg class="w-12 h-12 mx-auto mb-3 text-gray-300 dark:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
                                        </svg>
                                        <p class="text-gray-500 dark:text-gray-400 font-medium">{{ __('No campaigns yet.') }}</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Quick Actions --}}
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                <a href="{{ route('clients.create') ?? '#' }}"
                   class="flex items-center justify-center gap-2.5 px-6 py-5 brand-gradient text-white font-semibold rounded-2xl shadow-lg hover:shadow-xl hover:-translate-y-0.5 transition-all duration-300">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                    </svg>
                    <span>{{ __('Add Client') }}</span>
                </a>

                <a href="{{ route('mails.create') ?? '#' }}"
                   class="flex items-center justify-center gap-2.5 px-6 py-5 bg-gradient-to-r from-purple-500 to-pink-600 text-white font-semibold rounded-2xl shadow-lg hover:shadow-xl hover:-translate-y-0.5 transition-all duration-300">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 19v-8.93a2 2 0 01.89-1.664l7-4.666a2 2 0 012.22 0l7 4.666A2 2 0 0121 10.07V19M3 19a2 2 0 002 2h14a2 2 0 002-2M3 19l6.75-4.5M21 19l-6.75-4.5M3 10l6.75 4.5M21 10l-6.75 4.5m0 0l-1.14.76a2 2 0 01-2.22 0l-1.14-.76"/>
                    </svg>
                    <span>{{ __('Create Mail') }}</span>
                </a>

                <a href="{{ route('campaigns.create') ?? '#' }}"
                   class="flex items-center justify-center gap-2.5 px-6 py-5 bg-gradient-to-r from-cyan-500 to-blue-600 text-white font-semibold rounded-2xl shadow-lg hover:shadow-xl hover:-translate-y-0.5 transition-all duration-300">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
                    </svg>
                    <span>{{ __('Create Campaign') }}</span>
                </a>

                <a href="{{ route('tickets.create') ?? '#' }}"
                   class="flex items-center justify-center gap-2.5 px-6 py-5 bg-gradient-to-r from-amber-500 to-orange-600 text-white font-semibold rounded-2xl shadow-lg hover:shadow-xl hover:-translate-y-0.5 transition-all duration-300">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                    <span>{{ __('View Tickets') }}</span>
                </a>
            </div>

        </div>
    </div>
</x-app-layout>