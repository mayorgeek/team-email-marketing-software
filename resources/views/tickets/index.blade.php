<x-app-layout>
    <x-slot name="header">
        {{ __('Support Tickets') }}
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-800 flex items-center justify-between">
                <form method="GET" action="{{ route('tickets.index') }}" class="flex gap-2">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search tickets..." class="rounded-xl border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 shadow-sm text-sm px-3 py-2.5 w-full max-w-xs">
                    <button type="submit" class="inline-flex items-center px-4 py-2.5 rounded-xl brand-gradient text-white text-sm font-semibold hover:opacity-90 transition-all">Search</button>
                    @if(request('search'))
                        <a href="{{ route('tickets.index') }}" class="inline-flex items-center px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 text-sm font-semibold hover:bg-gray-50 dark:hover:bg-gray-800 transition-all">Clear</a>
                    @endif
                </form>
                <a href="{{ route('tickets.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl brand-gradient text-white text-sm font-semibold hover:opacity-90 transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    {{ __('Create Ticket') }}
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-800">
                    <thead>
                        <tr>
                            <th scope="col" class="px-6 py-3.5 text-left">
                                <input type="checkbox" id="select-all"
                                       class="rounded-lg border-gray-300 dark:border-gray-600">
                            </th>
                            <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                <a href="{{ $request->fullUrlWithQuery(['sort_by' => 'title', 'sort_dir' => $request->input('sort_by') === 'title' && $request->input('sort_dir') === 'asc' ? 'desc' : 'asc']) }}" class="flex items-center gap-1">
                                    Title
                                    @if($request->input('sort_by') === 'title')
                                        <span>{{ $request->input('sort_dir') === 'asc' ? '↑' : '↓' }}</span>
                                    @else
                                        <span class="opacity-40">↕</span>
                                    @endif
                                </a>
                            </th>
                            <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                <a href="{{ $request->fullUrlWithQuery(['sort_by' => 'priority', 'sort_dir' => $request->input('sort_by') === 'priority' && $request->input('sort_dir') === 'asc' ? 'desc' : 'asc']) }}" class="flex items-center gap-1">
                                    Priority
                                    @if($request->input('sort_by') === 'priority')
                                        <span>{{ $request->input('sort_dir') === 'asc' ? '↑' : '↓' }}</span>
                                    @else
                                        <span class="opacity-40">↕</span>
                                    @endif
                                </a>
                            </th>
                            <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                <a href="{{ $request->fullUrlWithQuery(['sort_by' => 'status', 'sort_dir' => $request->input('sort_by') === 'status' && $request->input('sort_dir') === 'asc' ? 'desc' : 'asc']) }}" class="flex items-center gap-1">
                                    Status
                                    @if($request->input('sort_by') === 'status')
                                        <span>{{ $request->input('sort_dir') === 'asc' ? '↑' : '↓' }}</span>
                                    @else
                                        <span class="opacity-40">↕</span>
                                    @endif
                                </a>
                            </th>
                            <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Created By</th>
                            <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Assigned To</th>
                            <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                <a href="{{ $request->fullUrlWithQuery(['sort_by' => 'created_at', 'sort_dir' => $request->input('sort_by') === 'created_at' && $request->input('sort_dir') === 'asc' ? 'desc' : 'asc']) }}" class="hover:text-gray-700 dark:hover:text-gray-100">
                                    {{ __('Created' )}}
                                    @if($request->input('sort_by') === 'created_at')
                                        {{ $request->input('sort_dir') === 'asc' ? '↑' : '↓' }}
                                    @else
                                        ↕
                                    @endif
                                </a>
                            </th>
                            <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Last Updated</th>
                            <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                        @forelse ($tickets as $ticket)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <input type="checkbox" value="{{ $ticket->id }}"
                                           class="row-checkbox rounded-lg border-gray-300 dark:border-gray-600">
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-gray-100">
                                    <a href="{{ route('tickets.show', $ticket) }}" class="text-indigo-600 dark:text-indigo-400 hover:underline">
                                        {{ $ticket->title }}
                                    </a>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @php
                                        $priorityColors = [
                                            'low' => 'bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200',
                                            'medium' => 'bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-200',
                                            'high' => 'bg-orange-100 dark:bg-orange-900 text-orange-800 dark:text-orange-200',
                                            'urgent' => 'bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-200',
                                        ];
                                        $pColor = $priorityColors[$ticket->priority] ?? 'bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200';
                                    @endphp
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $pColor }}">
                                        {{ ucfirst($ticket->priority) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @php
                                        $statusColors = [
                                            'open' => 'bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200',
                                            'in_progress' => 'bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200',
                                            'resolved' => 'bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200',
                                            'closed' => 'bg-gray-300 dark:bg-gray-600 text-gray-800 dark:text-gray-200',
                                        ];
                                        $sColor = $statusColors[$ticket->status] ?? 'bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200';
                                    @endphp
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $sColor }}">
                                        {{ str_replace('_', ' ', ucfirst($ticket->status)) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                    {{ $ticket->user?->name ?? '—' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                    {{ $ticket->assignedTo?->name ?? '—' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                    {{ $ticket->created_at->format('M j, Y H:i') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                    {{ $ticket->updated_at->format('M j, Y H:i') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <a href="{{ route('tickets.show', $ticket) }}"
                                       class="inline-flex items-center px-3 py-1.5 rounded-lg bg-indigo-50 dark:bg-indigo-900/30 border border-indigo-200 dark:border-indigo-800 text-xs font-medium text-indigo-700 dark:text-indigo-300 hover:bg-indigo-100">View</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                                    <div class="flex flex-col items-center">
                                        <svg class="w-12 h-12 mb-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 18v2a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2h3m3-4h4a2 2 0 012 2v4m0 0l4 4m-4-4h-4a2 2 0 00-2 2v4"/>
                                        </svg>
                                        <p>No tickets found.</p>
                                        <a href="{{ route('tickets.create') }}" class="mt-2 text-indigo-600 dark:text-indigo-400 hover:underline">Create your first ticket</a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($tickets->hasPages())
                <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-800">
                    {{ $tickets->links() }}
                </div>
            @endif

            @if ($tickets->count() > 0)
                <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-800">
                    <button type="button" id="delete-selected"
                            class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-red-600 text-white text-sm font-semibold hover:bg-red-500 transition-all hidden">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                        {{ __('Delete Selected') }}
                    </button>
                </div>
            @endif
        </div>
    </div>

    <form method="POST" action="{{ route('tickets.mass-destroy') }}" id="mass-delete-form">
        @csrf
    </form>

    @push('scripts')
        <script>
            const selectAll = document.getElementById('select-all');
            const checkboxes = document.querySelectorAll('.row-checkbox');
            const deleteBtn = document.getElementById('delete-selected');

            selectAll.addEventListener('change', function() {
                checkboxes.forEach(cb => cb.checked = this.checked);
                toggleDeleteBtn();
            });

            checkboxes.forEach(cb => {
                cb.addEventListener('change', toggleDeleteBtn);
            });

            function toggleDeleteBtn() {
                const checked = document.querySelectorAll('.row-checkbox:checked');
                deleteBtn.classList.toggle('hidden', checked.length === 0);
            }

            deleteBtn.addEventListener('click', async function() {
                const checked = document.querySelectorAll('.row-checkbox:checked');
                if (checked.length === 0) return;
                if (!await window.confirmAction('{{ __('Are you sure you want to delete') }} ' + checked.length + ' {{ __('tickets?') }}')) return;
                const form = document.getElementById('mass-delete-form');
                form.querySelectorAll('input[name="ids[]"]').forEach(el => el.remove());
                checked.forEach(cb => {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'ids[]';
                    input.value = cb.value;
                    form.appendChild(input);
                });
                form.submit();
            });
        </script>
    @endpush
</x-app-layout>
