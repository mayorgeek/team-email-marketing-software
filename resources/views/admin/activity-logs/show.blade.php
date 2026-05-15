@php
    $brand = config('brand.company_name', 'CyberDeals');
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-900 dark:text-gray-100 leading-tight">
                {{ __('Activity Log Details') }}
            </h2>
            <a href="{{ route('admin.activity-logs.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 text-sm font-semibold hover:bg-gray-50 dark:hover:bg-gray-800 transition-all">
                ← {{ __('Back to Logs') }}
            </a>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm p-6 text-gray-900 dark:text-gray-100">
            <dl class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('User') }}</dt>
                    <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100">
                        {{ $log->user ? $log->user->name : __('System') }}
                        @if($log->user)
                            <span class="text-gray-500 dark:text-gray-400">({{ $log->user->email }})</span>
                        @endif
                    </dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('Action') }}</dt>
                    <dd class="mt-1 text-sm">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                            @if(in_array($log->action, ['created', 'create'])) bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-300
                            @elseif(in_array($log->action, ['updated', 'update', 'edited'])) bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-300
                            @elseif(in_array($log->action, ['deleted', 'delete'])) bg-red-100 dark:bg-red-900/30 text-red-800 dark:text-red-300
                            @else bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-300
                            @endif">
                            {{ ucfirst($log->action) }}
                        </span>
                    </dd>
                </div>

                <div class="md:col-span-2">
                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('Description') }}</dt>
                    <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $log->description }}</dd>
                </div>

                @if($log->model_type)
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('Model') }}</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100 font-mono">{{ class_basename($log->model_type) }}</dd>
                    </div>

                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('Model ID') }}</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100 font-mono">{{ $log->model_id }}</dd>
                    </div>
                @endif

                <div>
                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('IP Address') }}</dt>
                    <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100 font-mono">{{ $log->ip_address ?? '—' }}</dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('User Agent') }}</dt>
                    <dd class="mt-1 text-sm text-gray-500 dark:text-gray-400 break-words">{{ $log->user_agent ?? '—' }}</dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('Created At') }}</dt>
                    <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $log->created_at->format('M d, Y H:i:s') }}</dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('Updated At') }}</dt>
                    <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $log->updated_at->format('M d, Y H:i:s') }}</dd>
                </div>
            </dl>

            @if($log->properties)
                <div class="mt-8 border-t border-gray-200 dark:border-gray-700 pt-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">{{ __('Properties') }}</h3>
                    <div class="bg-gray-50 dark:bg-gray-900 rounded-lg p-4 overflow-x-auto">
                        <pre class="text-sm text-gray-700 dark:text-gray-300 font-mono whitespace-pre-wrap">{{ json_encode($log->properties, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
