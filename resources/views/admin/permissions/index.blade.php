@php
    $brand = config('brand.company_name', 'SalesVault');
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-900 dark:text-gray-100 leading-tight">
                {{ __('Permissions') }}
            </h2>
            <a href="{{ route('admin.permissions.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl brand-gradient text-white text-sm font-semibold hover:opacity-90 transition-all">
                + {{ __('Create Permission') }}
            </a>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm overflow-hidden">
            <div class="p-6 text-gray-900 dark:text-gray-100">
                @if($permissions->count())
                    <form method="GET" action="{{ route('admin.permissions.index') }}" class="mb-4 flex gap-2">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search permissions..." class="rounded-xl border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 shadow-sm text-sm px-3 py-2.5 w-full max-w-xs">
                        <button type="submit" class="inline-flex items-center px-4 py-2.5 rounded-xl brand-gradient text-white text-sm font-semibold hover:opacity-90 transition-all">Search</button>
                        @if(request('search'))
                            <a href="{{ route('admin.permissions.index') }}" class="inline-flex items-center px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 text-sm font-semibold hover:bg-gray-50 dark:hover:bg-gray-800 transition-all">Clear</a>
                        @endif
                    </form>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th class="px-6 py-3.5 text-left">
                                        <input type="checkbox" id="select-all"
                                               class="rounded-lg border-gray-300 dark:border-gray-600">
                                    </th>
                                    <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                        <a href="{{ $request->fullUrlWithQuery(['sort_by' => 'slug', 'sort_dir' => $request->input('sort_by') === 'slug' && $request->input('sort_dir') === 'asc' ? 'desc' : 'asc']) }}" class="hover:text-gray-700 dark:hover:text-gray-100">
                                            {{ __('Slug') }}
                                            @if($request->input('sort_by') === 'slug')
                                                {{ $request->input('sort_dir') === 'asc' ? '↑' : '↓' }}
                                            @else
                                                ↕
                                            @endif
                                        </a>
                                    </th>
                                    <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                        <a href="{{ $request->fullUrlWithQuery(['sort_by' => 'name', 'sort_dir' => $request->input('sort_by') === 'name' && $request->input('sort_dir') === 'asc' ? 'desc' : 'asc']) }}" class="hover:text-gray-700 dark:hover:text-gray-100">
                                            {{ __('Name') }}
                                            @if($request->input('sort_by') === 'name')
                                                {{ $request->input('sort_dir') === 'asc' ? '↑' : '↓' }}
                                            @else
                                                ↕
                                            @endif
                                        </a>
                                    </th>
                                    <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">{{ __('Description') }}</th>
                                    <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">{{ __('Users Count') }}</th>
                                    <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                        <a href="{{ $request->fullUrlWithQuery(['sort_by' => 'created_at', 'sort_dir' => $request->input('sort_by') === 'created_at' && $request->input('sort_dir') === 'asc' ? 'desc' : 'asc']) }}" class="hover:text-gray-700 dark:hover:text-gray-100">
                                            {{ __('Created') }}
                                            @if($request->input('sort_by') === 'created_at')
                                                {{ $request->input('sort_dir') === 'asc' ? '↑' : '↓' }}
                                            @else
                                                ↕
                                            @endif
                                        </a>
                                    </th>
                                    <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">{{ __('Actions') }}</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                @foreach($permissions as $permission)
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <input type="checkbox" value="{{ $permission->id }}"
                                                   class="row-checkbox rounded-lg border-gray-300 dark:border-gray-600">
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-mono text-gray-900 dark:text-gray-100">
                                            {{ $permission->slug }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                            {{ $permission->name }}
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-500 dark:text-gray-400 max-w-xs truncate">
                                            {{ $permission->description ?? '—' }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-indigo-100 dark:bg-indigo-900/30 text-indigo-800 dark:text-indigo-300">
                                                {{ $permission->users_count ?? $permission->users->count() }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                            {{ $permission->created_at->format('M j, Y H:i') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                            <a href="{{ route('admin.permissions.edit', $permission) }}" class="inline-flex items-center px-3 py-1.5 rounded-lg bg-indigo-50 dark:bg-indigo-900/30 border border-indigo-200 dark:border-indigo-800 text-xs font-medium text-indigo-700 dark:text-indigo-300 hover:bg-indigo-100">
                                                {{ __('Edit') }}
                                            </a>
                                            <form action="{{ route('admin.permissions.destroy', $permission) }}" method="POST" class="inline" onsubmit="window.confirmForm(this, '{{ __('Are you sure?') }}'); return false;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex items-center px-3 py-1.5 rounded-lg bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-800 text-xs font-medium text-red-700 dark:text-red-300 hover:bg-red-100">
                                                    {{ __('Delete') }}
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4 flex items-center justify-between">
                        <div>
                            <button type="button" id="delete-selected"
                                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-red-600 text-white text-sm font-semibold hover:bg-red-500 transition-all hidden">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                                {{ __('Delete Selected') }}
                            </button>
                        </div>
                        {{ $permissions->links() }}
                    </div>
                @else
                    <p class="text-gray-500 dark:text-gray-400 text-center py-8">{{ __('No permissions found.') }}</p>
                @endif
            </div>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.permissions.mass-destroy') }}" id="mass-delete-form">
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
                if (!await window.confirmAction('{{ __('Are you sure you want to delete') }} ' + checked.length + ' {{ __('permissions?') }}')) return;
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
