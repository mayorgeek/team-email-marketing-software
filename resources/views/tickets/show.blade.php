<x-app-layout>
    <x-slot name="header">
        {{ $ticket->title }}
    </x-slot>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="flex items-center justify-between mb-6">
            <div class="flex flex-wrap items-center gap-4">
                <div>
                    @php
                        $priorityColors = [
                            'low' => 'bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200',
                            'medium' => 'bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-200',
                            'high' => 'bg-orange-100 dark:bg-orange-900 text-orange-800 dark:text-orange-200',
                            'urgent' => 'bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-200',
                        ];
                        $pColor = $priorityColors[$ticket->priority] ?? 'bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200';
                    @endphp
                    <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full {{ $pColor }}">
                        {{ ucfirst($ticket->priority) }}
                    </span>
                </div>
                <div>
                    @php
                        $statusColors = [
                            'open' => 'bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200',
                            'in_progress' => 'bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200',
                            'resolved' => 'bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200',
                            'closed' => 'bg-gray-300 dark:bg-gray-600 text-gray-800 dark:text-gray-200',
                        ];
                        $sColor = $statusColors[$ticket->status] ?? 'bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200';
                    @endphp
                    <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full {{ $sColor }}">
                        {{ str_replace('_', ' ', ucfirst($ticket->status)) }}
                    </span>
                </div>
                <span class="text-sm text-gray-500 dark:text-gray-400">
                    Created by <strong>{{ $ticket->user?->name ?? 'Unknown' }}</strong>
                </span>
                @if ($ticket->assignedTo)
                    <span class="text-sm text-gray-500 dark:text-gray-400">
                        Assigned to <strong>{{ $ticket->assignedTo->name }}</strong>
                    </span>
                @endif
            </div>
            <a href="{{ route('tickets.index') }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 text-sm font-semibold hover:bg-gray-50 dark:hover:bg-gray-800 transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Back
            </a>
        </div>

        <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm overflow-hidden mb-6">
            <div class="p-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-2">Description</h3>
                <p class="text-gray-700 dark:text-gray-300 whitespace-pre-wrap text-sm">{{ $ticket->description }}</p>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm overflow-hidden mb-6">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-800">
                <h3 class="text-base font-semibold text-gray-900 dark:text-gray-100">Messages</h3>
            </div>
            <div class="p-6 space-y-6">
                @forelse ($ticket->messages as $message)
                    <div class="flex space-x-3 {{ $message->user_id === auth()->id() ? 'flex-row-reverse space-x-reverse' : '' }}">
                        <div class="flex-shrink-0">
                            @if ($message->user?->profile_photo_path)
                                <img src="{{ asset('storage/' . $message->user->profile_photo_path) }}" alt="{{ $message->user->name }}"
                                     class="w-10 h-10 rounded-full">
                            @else
                                <div class="w-10 h-10 rounded-full bg-indigo-100 dark:bg-indigo-900 flex items-center justify-center">
                                    <span class="text-sm font-semibold text-indigo-600 dark:text-indigo-400">
                                        {{ strtoupper(substr($message->user?->name ?? '?', 0, 2)) }}
                                    </span>
                                </div>
                            @endif
                        </div>
                        <div class="flex-1 max-w-lg {{ $message->user_id === auth()->id() ? 'items-end' : '' }}">
                            <div class="flex items-center space-x-2 mb-1 {{ $message->user_id === auth()->id() ? 'justify-end' : '' }}">
                                <span class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $message->user?->name ?? 'Unknown' }}</span>
                                <span class="text-xs text-gray-500 dark:text-gray-400">{{ $message->created_at->diffForHumans() }}</span>
                            </div>
                            <div class="px-4 py-3 rounded-lg {{ $message->user_id === auth()->id()
                                ? 'bg-indigo-50 dark:bg-indigo-900/50 text-gray-900 dark:text-gray-100'
                                : 'bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-gray-100' }}">
                                <p class="text-sm whitespace-pre-wrap">{{ $message->message }}</p>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-center text-gray-500 dark:text-gray-400 py-4">No messages yet.</p>
                @endforelse
            </div>
        </div>

        <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm overflow-hidden mb-6">
            <div class="p-6">
                <h3 class="text-base font-semibold text-gray-900 dark:text-gray-100 mb-4">Reply</h3>
                <form method="POST" action="{{ route('tickets.reply', $ticket) }}">
                    @csrf
                    <div class="mb-4">
                        <textarea name="message" rows="4" required placeholder="Type your reply..."
                                  class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-xl shadow-sm block w-full text-sm">{{ old('message') }}</textarea>
                        <x-input-error :messages="$errors->get('message')" class="mt-2" />
                    </div>
                    <div class="flex justify-end">
                        <button type="submit" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl brand-gradient text-white text-sm font-semibold hover:opacity-90 transition-all">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                            {{ __('Send Reply') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>

        @if (auth()->user()->is_admin)
            <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-800">
                    <h3 class="text-base font-semibold text-gray-900 dark:text-gray-100">Admin Actions</h3>
                </div>
                <div class="p-6 space-y-4">
                    <form method="POST" action="{{ route('tickets.assign', $ticket) }}" class="flex items-center space-x-3"
                          onsubmit="window.confirmForm(this, '{{ __('Assign this ticket to the selected user?') }}', '{{ __('Assign') }}'); return false;">
                        @csrf
                        <x-input-label for="assigned_to" :value="__('Assign to')" />
                        <select id="assigned_to" name="assigned_to"
                                class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-xl shadow-sm text-sm">
                            <option value="">Select user...</option>
                            @foreach ($users ?? [] as $user)
                                <option value="{{ $user->id }}" {{ $ticket->assigned_to === $user->id ? 'selected' : '' }}>
                                    {{ $user->name }}
                                </option>
                            @endforeach
                        </select>
                        <button type="submit" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl brand-gradient text-white text-sm font-semibold hover:opacity-90 transition-all">{{ __('Assign') }}</button>
                    </form>

                    <div>
                        <p class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Update Status</p>
                        <div class="flex flex-wrap gap-2">
                            @foreach (['open', 'in_progress', 'resolved', 'closed'] as $status)
                                <form method="POST" action="{{ route('tickets.status', $ticket) }}" class="inline"
                                      onsubmit="window.confirmForm(this, '{{ __('Are you sure you want to change status to') }} {{ str_replace('_', ' ', ucfirst($status)) }}?', '{{ __('Update Status') }}'); return false;">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="{{ $status }}">
                                    <button type="submit"
                                            class="px-3 py-1.5 text-xs font-semibold rounded-xl border transition
                                                @if ($ticket->status === $status)
                                                    ring-2 ring-indigo-500
                                                @endif
                                                @php
                                                    $btnColors = [
                                                        'open' => 'bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 hover:bg-green-200 dark:hover:bg-green-800 border-green-200 dark:border-green-800',
                                                        'in_progress' => 'bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 hover:bg-blue-200 dark:hover:bg-blue-800 border-blue-200 dark:border-blue-800',
                                                        'resolved' => 'bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200 hover:bg-gray-200 dark:hover:bg-gray-600 border-gray-200 dark:border-gray-700',
                                                        'closed' => 'bg-gray-300 dark:bg-gray-600 text-gray-800 dark:text-gray-200 hover:bg-gray-400 dark:hover:bg-gray-500 border-gray-300 dark:border-gray-600',
                                                    ];
                                                @endphp
                                                {{ $btnColors[$status] ?? '' }}">
                                        {{ str_replace('_', ' ', ucfirst($status)) }}
                                    </button>
                                </form>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</x-app-layout>
