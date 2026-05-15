<x-app-layout>
    <x-slot name="header">{{ __('Clients') }}</x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm overflow-hidden">
            <div class="p-6">
                <div class="flex items-center justify-between mb-6">
                    <form method="GET" action="{{ route('clients.index') }}" class="flex gap-2">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search clients..." class="rounded-xl border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 shadow-sm text-sm px-3 py-2.5 w-full max-w-xs">
                        <button type="submit" class="inline-flex items-center px-4 py-2.5 rounded-xl brand-gradient text-white text-sm font-semibold hover:opacity-90 transition-all">Search</button>
                        @if(request('search'))
                            <a href="{{ route('clients.index') }}" class="inline-flex items-center px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 text-sm font-semibold hover:bg-gray-50 dark:hover:bg-gray-800 transition-all">Clear</a>
                        @endif
                    </form>
                    <div class="flex items-center gap-3">
                        <a href="{{ route('clients.import') }}"
                           class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 text-sm font-semibold hover:bg-gray-50 dark:hover:bg-gray-800 transition-all">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                            </svg>
                            {{ __('Import CSV') }}
                        </a>
                        <a href="{{ route('clients.create') }}"
                           class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl brand-gradient text-white text-sm font-semibold hover:opacity-90 transition-all">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            {{ __('Add Client') }}
                        </a>
                    </div>
                </div>

                <form method="GET" action="{{ route('campaigns.create') }}" id="bulk-form">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead>
                                <tr>
                                    <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                        <input type="checkbox" id="select-all"
                                               class="rounded-lg border-gray-300 dark:border-gray-600 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:bg-gray-900 dark:focus:ring-indigo-600">
                                    </th>
                                    <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                        <a href="{{ $request->fullUrlWithQuery(['sort_by' => 'name', 'sort_dir' => $request->input('sort_by') === 'name' && $request->input('sort_dir') === 'asc' ? 'desc' : 'asc']) }}" class="text-gray-500 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100">
                                            {{ __('Name') }}
                                            @if($request->input('sort_by') === 'name')
                                                {{ $request->input('sort_dir') === 'asc' ? '↑' : '↓' }}
                                            @else
                                                ↕
                                            @endif
                                        </a>
                                    </th>
                                    <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                        <a href="{{ $request->fullUrlWithQuery(['sort_by' => 'email', 'sort_dir' => $request->input('sort_by') === 'email' && $request->input('sort_dir') === 'asc' ? 'desc' : 'asc']) }}" class="text-gray-500 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100">
                                            {{ __('Email') }}
                                            @if($request->input('sort_by') === 'email')
                                                {{ $request->input('sort_dir') === 'asc' ? '↑' : '↓' }}
                                            @else
                                                ↕
                                            @endif
                                        </a>
                                    </th>
                                    <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">{{ __('Phone') }}</th>
                                    <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                        <a href="{{ $request->fullUrlWithQuery(['sort_by' => 'company', 'sort_dir' => $request->input('sort_by') === 'company' && $request->input('sort_dir') === 'asc' ? 'desc' : 'asc']) }}" class="text-gray-500 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100">
                                            {{ __('Company') }}
                                            @if($request->input('sort_by') === 'company')
                                                {{ $request->input('sort_dir') === 'asc' ? '↑' : '↓' }}
                                            @else
                                                ↕
                                            @endif
                                        </a>
                                    </th>
                                    <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                        <a href="{{ $request->fullUrlWithQuery(['sort_by' => 'created_at', 'sort_dir' => $request->input('sort_by') === 'created_at' && $request->input('sort_dir') === 'asc' ? 'desc' : 'asc']) }}" class="text-gray-500 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100">
                                            {{ __('Created') }}
                                            @if($request->input('sort_by') === 'created_at')
                                                {{ $request->input('sort_dir') === 'asc' ? '↑' : '↓' }}
                                            @else
                                                ↕
                                            @endif
                                        </a>
                                    </th>
                                    <th scope="col" class="px-6 py-3.5 text-right text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">{{ __('Actions') }}</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                @forelse ($clients as $client)
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                                            <input type="checkbox" name="selected_clients[]" value="{{ $client->id }}"
                                                   class="client-checkbox rounded-lg border-gray-300 dark:border-gray-600 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:bg-gray-900 dark:focus:ring-indigo-600">
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                                            <a href="{{ route('clients.show', $client) }}" class="font-medium text-gray-900 dark:text-gray-100 hover:text-indigo-600 dark:hover:text-indigo-400">
                                                {{ $client->name ?? '—' }}
                                            </a>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                            {{ $client->email ?? '—' }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                            {{ $client->phone ?? '—' }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                            {{ $client->company ?? '—' }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                            {{ $client->created_at->format('M j, Y H:i') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-right">
                                            <div class="flex items-center justify-end gap-2">
                                                <a href="{{ route('clients.edit', $client) }}"
                                                   class="inline-flex items-center px-3 py-1.5 rounded-lg bg-indigo-50 dark:bg-indigo-900/30 border border-indigo-200 dark:border-indigo-800 text-xs font-medium text-indigo-700 dark:text-indigo-300 hover:bg-indigo-100">
                                                    {{ __('Edit') }}
                                                </a>
                                                <button type="button"
                                                        class="inline-flex items-center px-3 py-1.5 rounded-lg bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-800 text-xs font-medium text-red-700 dark:text-red-300 hover:bg-red-100"
                                                        onclick="deleteClient({{ $client->id }})">
                                                    {{ __('Delete') }}
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="px-6 py-16 text-center">
                                            <svg class="w-16 h-16 mx-auto mb-4 text-gray-300 dark:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            </svg>
                                            <p class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ __('No clients found') }}</p>
                                            <p class="mt-1 text-gray-500 dark:text-gray-400">{{ __('Get started by adding your first client.') }}</p>
                                            <a href="{{ route('clients.create') }}"
                                               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl brand-gradient text-white text-sm font-semibold hover:opacity-90 transition-all mt-6">
                                                {{ __('Add Client') }}
                                            </a>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if ($clients->hasPages())
                        <div class="mt-6">
                            {{ $clients->links() }}
                        </div>
                    @endif

                    @if ($clients->count() > 0)
                        <div class="mt-6 flex items-center justify-between pt-6 border-t border-gray-200 dark:border-gray-700">
                            <div class="flex items-center gap-3">
                                <span class="text-sm text-gray-500 dark:text-gray-400">
                                    {{ __('Showing') }} {{ $clients->firstItem() }} {{ __('to') }} {{ $clients->lastItem() }} {{ __('of') }} {{ $clients->total() }} {{ __('clients') }}
                                </span>
                                <button type="button" id="delete-selected"
                                        class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-red-600 text-white text-sm font-semibold hover:bg-red-500 transition-all hidden">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                    {{ __('Delete Selected') }}
                                </button>
                            </div>
                            <button type="submit"
                                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl brand-gradient text-white text-sm font-semibold hover:opacity-90 transition-all">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                                </svg>
                                {{ __('Send Campaign') }}
                            </button>
                        </div>
                    @endif
                </form>
            </div>
        </div>
    </div>

    <form method="POST" action="{{ route('clients.mass-destroy') }}" id="mass-delete-form">
        @csrf
    </form>

    @push('scripts')
        <script>
            const selectAll = document.getElementById('select-all');
            const checkboxes = document.querySelectorAll('.client-checkbox');
            const deleteBtn = document.getElementById('delete-selected');

            selectAll.addEventListener('change', function() {
                checkboxes.forEach(cb => cb.checked = this.checked);
                toggleDeleteBtn();
            });

            checkboxes.forEach(cb => {
                cb.addEventListener('change', toggleDeleteBtn);
            });

            function toggleDeleteBtn() {
                const checked = document.querySelectorAll('.client-checkbox:checked');
                deleteBtn.classList.toggle('hidden', checked.length === 0);
            }

            deleteBtn.addEventListener('click', async function() {
                const checked = document.querySelectorAll('.client-checkbox:checked');
                if (checked.length === 0) return;
                if (!await window.confirmAction('{{ __('Are you sure you want to delete') }} ' + checked.length + ' {{ __('clients?') }}')) return;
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

            async function deleteClient(id) {
                if (!await window.confirmAction('{{ __('Are you sure you want to delete this client?') }}')) return;
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '{{ url('clients') }}/' + id;
                form.style.display = 'none';
                const csrf = document.createElement('input');
                csrf.type = 'hidden';
                csrf.name = '_token';
                csrf.value = '{{ csrf_token() }}';
                form.appendChild(csrf);
                const method = document.createElement('input');
                method.type = 'hidden';
                method.name = '_method';
                method.value = 'DELETE';
                form.appendChild(method);
                document.body.appendChild(form);
                form.submit();
            }
        </script>
    @endpush
</x-app-layout>
