<x-app-layout>
    <x-slot name="header">{{ $campaign->name }}</x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div x-data="campaignSender({{ $campaign->id }}, {{ $campaign->status === 'sending' ? 'true' : 'false' }})" x-init="if (autoStart) startSending()">
            <div class="flex items-center justify-between mb-6">
                <a href="{{ route('campaigns.index') }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 text-sm font-semibold hover:bg-gray-50 dark:hover:bg-gray-800 transition-all">
                    {{ __('Back') }}
                </a>
                @if ($campaign->status === 'draft')
                    <form method="POST" action="{{ route('campaigns.send', $campaign) }}"
                          x-on:submit.prevent="if (await window.confirmAction('Are you sure you want to send this campaign to {{ $campaign->total_recipients }} recipients?', '{{ __('Send') }}')) $el.submit()">
                        @csrf
                        <button type="submit"
                                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl brand-gradient text-white text-sm font-semibold hover:opacity-90 transition-all">
                            {{ __('Send Campaign') }}
                        </button>
                    </form>
                @endif
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-4 gap-6 mb-6">
                <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm overflow-hidden p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 p-3 rounded-full bg-indigo-100 dark:bg-indigo-900">
                            <svg class="w-6 h-6 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Recipients</p>
                            <p class="text-2xl font-semibold text-gray-900 dark:text-gray-100" x-text="$el.innerText">{{ $campaign->total_recipients }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm overflow-hidden p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 p-3 rounded-full bg-green-100 dark:bg-green-900">
                            <svg class="w-6 h-6 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Sent</p>
                            <p class="text-2xl font-semibold text-green-600 dark:text-green-400" x-text="sentCount">{{ $sentCount }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm overflow-hidden p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 p-3 rounded-full bg-red-100 dark:bg-red-900">
                            <svg class="w-6 h-6 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Failed</p>
                            <p class="text-2xl font-semibold text-red-600 dark:text-red-400" x-text="failedCount">{{ $failedCount }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm overflow-hidden p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 p-3 rounded-full bg-yellow-100 dark:bg-yellow-900">
                            <svg class="w-6 h-6 text-yellow-600 dark:text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Pending</p>
                            <p class="text-2xl font-semibold text-yellow-600 dark:text-yellow-400" x-text="pendingCount">{{ $pendingCount }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm overflow-hidden p-6 mb-6" x-show="sending" x-cloak>
                <div class="flex items-center justify-between mb-2">
                    <span class="text-sm font-medium text-gray-700 dark:text-gray-300">
                        <span x-show="sending">
                            <svg class="animate-spin inline w-4 h-4 mr-2 text-indigo-600 dark:text-indigo-400" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            Sending...
                        </span>
                        <span x-show="!sending && !done">Sending paused</span>
                        <span x-show="done" class="text-green-600 dark:text-green-400 font-semibold">Completed</span>
                    </span>
                    <span class="text-sm font-medium text-indigo-600 dark:text-indigo-400" x-text="progress + '%'">0%</span>
                </div>
                <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-3 overflow-hidden">
                    <div class="h-3 rounded-full transition-all duration-500 ease-out"
                         :class="done ? 'bg-green-500' : 'bg-indigo-500 dark:bg-indigo-400'"
                         :style="'width: ' + progress + '%'"
                         style="width: 0%">
                    </div>
                </div>
                <div class="flex justify-between mt-1 text-xs text-gray-500 dark:text-gray-400">
                    <span x-text="(sentCount + failedCount) + ' / ' + totalRecipients + ' processed'">0 / {{ $campaign->total_recipients }} processed</span>
                    <span x-show="sending">
                        <span class="text-green-600 dark:text-green-400" x-text="'+' + lastSent"></span>
                        <span class="text-red-600 dark:text-red-400 ml-1" x-text="'+' + lastFailed"></span>
                    </span>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm overflow-hidden mb-6"
                 id="stats-section" style="{{ $campaign->status !== 'draft' ? '' : 'display: none;' }}">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Progress</span>
                        <span class="text-sm font-medium text-indigo-600 dark:text-indigo-400">{{ $campaign->status !== 'draft' ? round(($sentCount + $failedCount) / max($campaign->total_recipients, 1) * 100) : 0 }}%</span>
                    </div>
                    <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-3">
                        <div class="bg-indigo-500 dark:bg-indigo-400 h-3 rounded-full transition-all duration-500" style="width: {{ $campaign->status !== 'draft' ? round(($sentCount + $failedCount) / max($campaign->total_recipients, 1) * 100) : 0 }}%"></div>
                    </div>
                    <div class="flex justify-between mt-1 text-xs text-gray-500 dark:text-gray-400">
                        <span>{{ $sentCount + $failedCount }} / {{ $campaign->total_recipients }} processed</span>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm overflow-hidden mb-6">
                <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Campaign Details</h3>
                </div>
                <div class="p-6 grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Mail Subject</p>
                        <p class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $campaign->mail?->subject ?? '—' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Status</p>
                        @php
                            $statusColors = [
                                'draft' => 'bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200',
                                'sending' => 'bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-200',
                                'completed' => 'bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200',
                                'failed' => 'bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-200',
                                'partially_failed' => 'bg-orange-100 dark:bg-orange-900 text-orange-800 dark:text-orange-200',
                            ];
                            $color = $statusColors[$campaign->status] ?? 'bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200';
                        @endphp
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $color }}" x-text="statusLabel">
                            {{ str_replace('_', ' ', ucfirst($campaign->status)) }}
                        </span>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">SMTP Setting</p>
                        <p class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $campaign->smtpSetting?->name ?? 'Default' }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm overflow-hidden">
                <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Recipients</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead>
                            <tr>
                                <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Name</th>
                                <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Email</th>
                                <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Status</th>
                                <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Sent At</th>
                                <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Error</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                            @forelse ($campaign->clients as $client)
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-gray-100">
                                        {{ $client->name }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                        {{ $client->email }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @php
                                            $pivotColors = [
                                                'pending' => 'bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-200',
                                                'sent' => 'bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200',
                                                'failed' => 'bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-200',
                                            ];
                                            $pivotColor = $pivotColors[$client->pivot->status] ?? 'bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200';
                                        @endphp
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $pivotColor }}">
                                            {{ ucfirst($client->pivot->status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                        {{ $client->pivot->sent_at ? \Carbon\Carbon::parse($client->pivot->sent_at)->format('M j, Y g:i A') : '—' }}
                                    </td>
                                    <td class="px-6 py-4 text-sm text-red-600 dark:text-red-400 max-w-xs truncate">
                                        {{ $client->pivot->error_message ?? '—' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-8 text-center text-gray-500 dark:text-gray-400">
                                        No recipients in this campaign.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function campaignSender(campaignId, autoStart) {
            return {
                campaignId: campaignId,
                autoStart: autoStart,
                sending: autoStart,
                done: false,
                sentCount: {{ $sentCount }},
                failedCount: {{ $failedCount }},
                totalRecipients: {{ $campaign->total_recipients }},
                progress: {{ $campaign->total_recipients > 0 ? round(($sentCount + $failedCount) / $campaign->total_recipients * 100) : 0 }},
                lastSent: 0,
                lastFailed: 0,
                statusLabel: '{{ str_replace('_', ' ', ucfirst($campaign->status)) }}',
                pendingCount: {{ $pendingCount }},

                startSending() {
                    this.sending = true;
                    this.done = false;
                    this.processBatch();
                },

                processBatch() {
                    if (!this.sending || this.done) return;

                    fetch('{{ route('campaigns.send-batch', $campaign) }}', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({ batch_size: 10 }),
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.error) {
                            alert(data.error);
                            this.sending = false;
                            return;
                        }

                        this.sentCount = data.sent_count;
                        this.failedCount = data.failed_count;
                        this.progress = data.progress;
                        this.statusLabel = data.status.replace(/_/g, ' ');
                        this.statusLabel = this.statusLabel.charAt(0).toUpperCase() + this.statusLabel.slice(1);
                        this.lastSent = data.sent_in_batch || 0;
                        this.lastFailed = data.failed_in_batch || 0;
                        this.pendingCount = data.total_recipients - data.sent_count - data.failed_count;

                        if (data.done) {
                            this.done = true;
                            this.sending = false;
                        } else {
                            setTimeout(() => this.processBatch(), 500);
                        }
                    })
                    .catch(err => {
                        console.error('Batch send error:', err);
                        this.sending = false;
                    });
                },

                stopSending() {
                    this.sending = false;
                },
            };
        }
    </script>
    @endpush
</x-app-layout>
