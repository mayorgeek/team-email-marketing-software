<x-app-layout>
    <x-slot name="header">{{ $mail->subject }}</x-slot>

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-6">
        <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm overflow-hidden">
            <div class="p-6">
                <div class="flex items-center justify-between mb-6">
                    <div class="flex items-center gap-3">
                        <a href="{{ route('mails.index') }}"
                           class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 text-sm font-semibold hover:bg-gray-50 dark:hover:bg-gray-800 transition-all">
                            {{ __('Back') }}
                        </a>
                        <div class="flex items-center gap-2">
                            <span class="text-sm text-gray-500 dark:text-gray-400">{{ __('Subject:') }}</span>
                            <span class="text-lg font-medium text-gray-900 dark:text-gray-100">{{ $mail->subject }}</span>
                        </div>
                        @if ($mail->is_shared)
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300">
                                {{ __('Shared') }}
                            </span>
                        @endif
                    </div>
                    <div class="flex items-center gap-3">
                        <a href="{{ route('mails.preview', $mail) }}" target="_blank"
                           class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 text-sm font-semibold hover:bg-gray-50 dark:hover:bg-gray-800 transition-all">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            {{ __('Preview') }}
                        </a>
                        <a href="{{ route('mails.edit', $mail) }}"
                           class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl brand-gradient text-white text-sm font-semibold hover:opacity-90 transition-all">
                            {{ __('Edit') }}
                        </a>
                    </div>
                </div>

                <div class="pb-4 mb-4 border-b border-gray-200 dark:border-gray-700">
                    <span class="text-sm text-gray-500 dark:text-gray-400">
                        {{ __('Created by') }} <span class="font-medium text-gray-700 dark:text-gray-300">{{ $mail->user->name ?? '—' }}</span>
                        {{ __('on') }} {{ $mail->created_at->format('M d, Y H:i') }}
                    </span>
                </div>

                <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
                <style>
                    .mail-body { line-height: 1.7; }
                    .mail-body img { max-width: 100%; height: auto; }
                    .mail-body a { color: #4f46e5; text-decoration: underline; }
                    .mail-body h1, .mail-body h2, .mail-body h3, .mail-body h4 { margin-top: 1.5em; margin-bottom: 0.5em; font-weight: 600; }
                    .mail-body h1 { font-size: 24px; }
                    .mail-body h2 { font-size: 20px; }
                    .mail-body h3 { font-size: 18px; }
                    .mail-body p { margin-bottom: 1em; }
                    .mail-body ul, .mail-body ol { margin-bottom: 1em; padding-left: 24px; }
                    .mail-body blockquote { border-left: 4px solid #4f46e5; padding-left: 16px; margin: 1em 0; color: #6b7280; }
                    .mail-body .ql-font-arial { font-family: Arial, Helvetica, sans-serif; }
                    .mail-body .ql-font-serif { font-family: Georgia, 'Times New Roman', serif; }
                    .mail-body .ql-font-monospace { font-family: 'Courier New', Courier, monospace; }
                    .mail-body .ql-font-poppins { font-family: 'Poppins', sans-serif; }
                    .mail-body .ql-font-georgia { font-family: Georgia, serif; }
                    .mail-body .ql-font-tahoma { font-family: Tahoma, Geneva, sans-serif; }
                    .mail-body .ql-font-trebuchet { font-family: 'Trebuchet MS', 'Lucida Grande', sans-serif; }
                    .mail-body .ql-font-verdana { font-family: Verdana, Geneva, sans-serif; }
                    .mail-body .ql-font-courier-new { font-family: 'Courier New', Courier, monospace; }
                    .mail-body .ql-font-impact { font-family: Impact, Haettenschweiler, sans-serif; }
                    .mail-body .ql-font-times-new-roman { font-family: 'Times New Roman', Times, serif; }
                    .mail-body table { width: 100%; border-collapse: collapse; margin: 1em 0; }
                    .mail-body table th, .mail-body table td { border: 1px solid #e5e7eb; padding: 8px 12px; text-align: left; }
                    .mail-body table th { background-color: #f9fafb; font-weight: 600; }
                </style>
                <div class="mail-body text-gray-900 dark:text-gray-100 leading-relaxed">
                    {!! $mail->body !!}
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm overflow-hidden">
            <div class="p-6">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-6">{{ __('Campaign History') }}</h3>

                @if($mail->campaigns->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead>
                                <tr>
                                    <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">{{ __('Campaign') }}</th>
                                    <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">{{ __('Recipients') }}</th>
                                    <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">{{ __('Status') }}</th>
                                    <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">{{ __('Completed') }}</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                @foreach($campaigns as $campaign)
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-gray-100">
                                            {{ $campaign->name }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                            {{ $campaign->total_recipients ?? 0 }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @php
                                                $statusClasses = [
                                                    'draft' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-300',
                                                    'sending' => 'bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300',
                                                    'completed' => 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300',
                                                    'failed' => 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300',
                                                    'partially_failed' => 'bg-orange-100 text-orange-800 dark:bg-orange-900/30 dark:text-orange-300',
                                                ];
                                                $class = $statusClasses[$campaign->status] ?? 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300';
                                            @endphp
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $class }}">
                                                {{ ucfirst($campaign->status) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                            {{ $campaign->completed_at ? $campaign->completed_at->format('M d, Y H:i') : '—' }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-gray-500 dark:text-gray-400 text-sm">{{ __('This template has not been used in any campaigns yet.') }}</p>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
