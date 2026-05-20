@php
    $brand = config('brand.company_name', 'SalesVault');
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-900 dark:text-gray-100 leading-tight">
                @if(isset($user))
                    {{ __('Logs for') }}: {{ $user->name }}
                @else
                    {{ __('Activity Logs') }}
                @endif
            </h2>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm overflow-hidden">
            <div class="p-6 text-gray-900 dark:text-gray-100">
                <form method="GET" action="{{ route('admin.activity-logs.index') }}" class="mb-4 flex gap-2">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search activity logs..." class="rounded-xl border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 shadow-sm text-sm px-3 py-2.5 w-full max-w-xs">
                    <button type="submit" class="inline-flex items-center px-4 py-2.5 rounded-xl brand-gradient text-white text-sm font-semibold hover:opacity-90 transition-all">Search</button>
                    @if(request('search'))
                        <a href="{{ route('admin.activity-logs.index') }}" class="inline-flex items-center px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 text-sm font-semibold hover:bg-gray-50 dark:hover:bg-gray-800 transition-all">Clear</a>
                    @endif
                </form>
                @if($logs->count())
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">{{ __('User') }}</th>
                                    <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                        <a href="{{ $request->fullUrlWithQuery(['sort_by' => 'action', 'sort_dir' => $request->input('sort_by') === 'action' && $request->input('sort_dir') === 'asc' ? 'desc' : 'asc']) }}" class="flex items-center gap-1">
                                            {{ __('Action') }}
                                            @if($request->input('sort_by') === 'action')
                                                <span>{{ $request->input('sort_dir') === 'asc' ? '↑' : '↓' }}</span>
                                            @else
                                                <span class="opacity-40">↕</span>
                                            @endif
                                        </a>
                                    </th>
                                    <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">{{ __('Description') }}</th>
                                    <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                        <a href="{{ $request->fullUrlWithQuery(['sort_by' => 'created_at', 'sort_dir' => $request->input('sort_by') === 'created_at' && $request->input('sort_dir') === 'asc' ? 'desc' : 'asc']) }}" class="flex items-center gap-1">
                                            {{ __('Date') }}
                                            @if($request->input('sort_by') === 'created_at')
                                                <span>{{ $request->input('sort_dir') === 'asc' ? '↑' : '↓' }}</span>
                                            @else
                                                <span class="opacity-40">↕</span>
                                            @endif
                                        </a>
                                    </th>
                                    <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">{{ __('IP') }}</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                @foreach($logs as $log)
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 cursor-pointer" onclick="window.location='{{ route('admin.activity-logs.show', $log) }}'">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                            {{ $log->user ? $log->user->name : __('System') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                                                @if(in_array($log->action, ['created', 'create'])) bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-300
                                                @elseif(in_array($log->action, ['updated', 'update', 'edited'])) bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-300
                                                @elseif(in_array($log->action, ['deleted', 'delete'])) bg-red-100 dark:bg-red-900/30 text-red-800 dark:text-red-300
                                                @else bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-300
                                                @endif">
                                                {{ ucfirst($log->action) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-500 dark:text-gray-400 max-w-xs truncate">
                                            {{ $log->description }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                            {{ $log->created_at->format('M d, Y H:i') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400 font-mono">
                                            {{ $log->ip_address ?? '—' }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $logs->links() }}
                    </div>
                @else
                    <p class="text-gray-500 dark:text-gray-400 text-center py-8">{{ __('No activity logs found.') }}</p>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
