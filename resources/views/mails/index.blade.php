<x-app-layout>
    <x-slot name="header">{{ __('Mails') }}</x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm overflow-hidden">
            <div class="p-6">
                <div class="flex items-center justify-between mb-6">
                    <form method="GET" action="{{ route('mails.index') }}" class="flex gap-2">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search templates..." class="rounded-xl border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 shadow-sm text-sm px-3 py-2.5 w-full max-w-xs">
                        <button type="submit" class="inline-flex items-center px-4 py-2.5 rounded-xl brand-gradient text-white text-sm font-semibold hover:opacity-90 transition-all">Search</button>
                        @if(request('search'))
                            <a href="{{ route('mails.index') }}" class="inline-flex items-center px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 text-sm font-semibold hover:bg-gray-50 dark:hover:bg-gray-800 transition-all">Clear</a>
                        @endif
                    </form>
                    <a href="{{ route('mails.create') }}"
                       class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl brand-gradient text-white text-sm font-semibold hover:opacity-90 transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        {{ __('Create Mail') }}
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead>
                            <tr>
                                <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                    <input type="checkbox" id="select-all"
                                           class="rounded-lg border-gray-300 dark:border-gray-600 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:bg-gray-900 dark:focus:ring-indigo-600">
                                </th>
                                <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                    <a href="{{ $request->fullUrlWithQuery(['sort_by' => 'subject', 'sort_dir' => $request->input('sort_by') === 'subject' && $request->input('sort_dir') === 'asc' ? 'desc' : 'asc']) }}" class="text-gray-500 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100">
                                        {{ __('Subject') }}
                                        @if($request->input('sort_by') === 'subject')
                                            {{ $request->input('sort_dir') === 'asc' ? '↑' : '↓' }}
                                        @else
                                            ↕
                                        @endif
                                    </a>
                                </th>
                                <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">{{ __('Created By') }}</th>
                                <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                    <a href="{{ $request->fullUrlWithQuery(['sort_by' => 'is_shared', 'sort_dir' => $request->input('sort_by') === 'is_shared' && $request->input('sort_dir') === 'asc' ? 'desc' : 'asc']) }}" class="text-gray-500 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100">
                                        {{ __('Shared') }}
                                        @if($request->input('sort_by') === 'is_shared')
                                            {{ $request->input('sort_dir') === 'asc' ? '↑' : '↓' }}
                                        @else
                                            ↕
                                        @endif
                                    </a>
                                </th>
                                <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                    <a href="{{ $request->fullUrlWithQuery(['sort_by' => 'campaigns_count', 'sort_dir' => $request->input('sort_by') === 'campaigns_count' && $request->input('sort_dir') === 'asc' ? 'desc' : 'asc']) }}" class="text-gray-500 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100">
                                        {{ __('Campaigns') }}
                                        @if($request->input('sort_by') === 'campaigns_count')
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
                            @forelse ($mails as $mail)
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        <input type="checkbox" value="{{ $mail->id }}"
                                               class="row-checkbox rounded-lg border-gray-300 dark:border-gray-600 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:bg-gray-900 dark:focus:ring-indigo-600">
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        <a href="{{ route('mails.show', $mail) }}" class="font-medium text-gray-900 dark:text-gray-100 hover:text-indigo-600 dark:hover:text-indigo-400">
                                            {{ $mail->subject }}
                                        </a>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                        {{ $mail->user->name ?? '—' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        @if ($mail->is_shared)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300">
                                                {{ __('Yes') }}
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300">
                                                {{ __('No') }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                        {{ $mail->campaigns_count ?? 0 }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                        {{ $mail->created_at->format('M j, Y H:i') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-right">
                                        <div class="flex items-center justify-end gap-2">
                                            <a href="{{ route('mails.preview', $mail) }}" target="_blank"
                                               class="inline-flex items-center px-3 py-1.5 rounded-lg bg-cyan-50 dark:bg-cyan-900/30 border border-cyan-200 dark:border-cyan-800 text-xs font-medium text-cyan-700 dark:text-cyan-300 hover:bg-cyan-100">
                                                {{ __('Preview') }}
                                            </a>
                                            <a href="{{ route('mails.edit', $mail) }}"
                                               class="inline-flex items-center px-3 py-1.5 rounded-lg bg-indigo-50 dark:bg-indigo-900/30 border border-indigo-200 dark:border-indigo-800 text-xs font-medium text-indigo-700 dark:text-indigo-300 hover:bg-indigo-100">
                                                {{ __('Edit') }}
                                            </a>
                                            <form action="{{ route('mails.destroy', $mail) }}" method="POST" class="inline-block"
                                                   onsubmit="window.confirmForm(this, '{{ __('Are you sure you want to delete this mail template?') }}'); return false;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="inline-flex items-center px-3 py-1.5 rounded-lg bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-800 text-xs font-medium text-red-700 dark:text-red-300 hover:bg-red-100">
                                                    {{ __('Delete') }}
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-16 text-center">
                                        <svg class="w-16 h-16 mx-auto mb-4 text-gray-300 dark:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                        </svg>
                                        <p class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ __('No email templates found') }}</p>
                                        <p class="mt-1 text-gray-500 dark:text-gray-400">{{ __('Create your first email template to get started.') }}</p>
                                        <a href="{{ route('mails.create') }}"
                                           class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl brand-gradient text-white text-sm font-semibold hover:opacity-90 transition-all mt-6">
                                            {{ __('Create Mail') }}
                                        </a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($mails->hasPages())
                    <div class="mt-6">
                        {{ $mails->links() }}
                    </div>
                @endif

                @if ($mails->count() > 0)
                    <div class="mt-6 flex items-center justify-between pt-6 border-t border-gray-200 dark:border-gray-700">
                        <div class="flex items-center gap-3">
                            <span class="text-sm text-gray-500 dark:text-gray-400">
                                {{ __('Showing') }} {{ $mails->firstItem() }} {{ __('to') }} {{ $mails->lastItem() }} {{ __('of') }} {{ $mails->total() }} {{ __('templates') }}
                            </span>
                            <button type="button" id="delete-selected"
                                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-red-600 text-white text-sm font-semibold hover:bg-red-500 transition-all hidden">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                                {{ __('Delete Selected') }}
                            </button>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <form method="POST" action="{{ route('mails.mass-destroy') }}" id="mass-delete-form">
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
                if (!await window.confirmAction('{{ __('Are you sure you want to delete') }} ' + checked.length + ' {{ __('templates?') }}')) return;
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
