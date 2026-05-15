<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Edit Email Template') }}
        </h2>
    </x-slot>

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm overflow-hidden">
            <div class="p-6">
                    <form method="POST" action="{{ route('mails.update', $mail) }}" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <x-input-label for="subject" :value="__('Subject')" />
                                <x-text-input id="subject" name="subject" type="text" class="mt-1 block w-full" value="{{ old('subject', $mail->subject) }}" placeholder="{{ __('Enter email subject') }}" />
                                <x-input-error :messages="$errors->get('subject')" class="mt-2" />
                            </div>

                            <div class="flex items-end pb-3">
                                <label class="inline-flex items-center gap-2 cursor-pointer">
                                    <input type="checkbox" name="is_shared" value="1" {{ old('is_shared', $mail->is_shared) ? 'checked' : '' }}
                                           class="rounded border-gray-300 dark:border-gray-600 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:bg-gray-900 dark:focus:ring-indigo-600">
                                    <span class="text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Share with team') }}</span>
                                </label>
                            </div>
                        </div>

                        <div>
                            <x-input-label for="body" :value="__('Email Body')" />
                            <div class="flex gap-2 mb-2">
                                <button type="button" id="toggle-source"
                                        class="inline-flex items-center px-3 py-1.5 text-xs font-semibold rounded border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                                    {{ __('Source') }}
                                </button>
                                <span id="source-indicator" class="hidden text-xs text-amber-600 dark:text-amber-400 self-center">{{ __('Editing raw HTML — styles and structure will be preserved as-is.') }}</span>
                            </div>
                            <div id="editor" class="mt-1 block w-full border border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus-within:border-indigo-500 dark:focus-within:border-indigo-600 focus-within:ring-indigo-500 rounded-md shadow-sm" style="min-height: 400px;">{!! old('body', $mail->body) !!}</div>
                            <textarea id="source-editor" name="body" class="hidden mt-1 block w-full border border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 bg-gray-950 rounded-md shadow-sm font-mono text-sm p-4" rows="25" style="min-height: 400px;">{{ old('body', $mail->body) }}</textarea>
                            <textarea id="body" class="hidden">{{ old('body', $mail->body) }}</textarea>
                            <x-input-error :messages="$errors->get('body')" class="mt-2" />
                        </div>

                        <div class="flex items-center gap-4">
                            <button type="submit"
                                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl brand-gradient text-white text-sm font-semibold hover:opacity-90 transition-all">
                                {{ __('Update Template') }}
                            </button>
                            <a href="{{ route('mails.index') }}"
                               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 text-sm font-semibold hover:bg-gray-50 dark:hover:bg-gray-800 transition-all">
                                {{ __('Cancel') }}
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>
    <style>
        .ql-font-arial { font-family: Arial, Helvetica, sans-serif; }
        .ql-font-serif { font-family: Georgia, 'Times New Roman', serif; }
        .ql-font-monospace { font-family: 'Courier New', Courier, monospace; }
        .ql-font-poppins { font-family: 'Poppins', sans-serif; }
        .ql-font-georgia { font-family: Georgia, serif; }
        .ql-font-tahoma { font-family: Tahoma, Geneva, sans-serif; }
        .ql-font-trebuchet { font-family: 'Trebuchet MS', 'Lucida Grande', sans-serif; }
        .ql-font-verdana { font-family: Verdana, Geneva, sans-serif; }
        .ql-font-courier-new { font-family: 'Courier New', Courier, monospace; }
        .ql-font-impact { font-family: Impact, Haettenschweiler, sans-serif; }
        .ql-font-times-new-roman { font-family: 'Times New Roman', Times, serif; }
    </style>
    <script>
        const Font = Quill.import('attributors/class/font');
        Font.whitelist = ['', 'serif', 'monospace', 'arial', 'poppins', 'georgia', 'tahoma', 'trebuchet', 'verdana', 'courier-new', 'impact', 'times-new-roman'];
        Quill.register(Font, true);

        const Size = Quill.import('attributors/class/size');
        Size.whitelist = ['small', false, 'large', 'huge'];
        Quill.register(Size, true);

        const quill = new Quill('#editor', {
            theme: 'snow',
            modules: {
                toolbar: [
                    [{ font: [] }, { size: ['small', false, 'large', 'huge'] }],
                    [{ header: [1, 2, 3, false] }],
                    ['bold', 'italic', 'underline', 'strike'],
                    [{ color: [] }, { background: [] }],
                    [{ script: 'sub' }, { script: 'super' }],
                    [{ list: 'ordered' }, { list: 'bullet' }, { indent: '-1' }, { indent: '+1' }],
                    [{ align: [] }],
                    ['blockquote', 'code-block'],
                    ['link', 'image'],
                    ['clean'],
                ],
            },
            placeholder: 'Compose your email content...',
        });

        let sourceMode = false;
        const toggleBtn = document.getElementById('toggle-source');
        const indicator = document.getElementById('source-indicator');
        const editorEl = document.getElementById('editor');
        const sourceEditor = document.getElementById('source-editor');
        const bodyInput = document.getElementById('body');

        function syncBodyField() {
            bodyInput.value = sourceMode ? sourceEditor.value : quill.root.innerHTML;
        }

        quill.on('text-change', function () {
            if (!sourceMode) {
                sourceEditor.value = quill.root.innerHTML;
                syncBodyField();
            }
        });

        sourceEditor.addEventListener('input', function () {
            if (sourceMode) syncBodyField();
        });

        toggleBtn.addEventListener('click', function () {
            sourceMode = !sourceMode;
            if (sourceMode) {
                sourceEditor.value = quill.root.innerHTML;
                editorEl.classList.add('hidden');
                document.querySelector('.ql-toolbar').classList.add('hidden');
                sourceEditor.classList.remove('hidden');
                indicator.classList.remove('hidden');
                toggleBtn.textContent = 'Visual';
            } else {
                quill.setText('');
                quill.clipboard.dangerouslyPasteHTML(0, sourceEditor.value, 'user');
                sourceEditor.classList.add('hidden');
                document.querySelector('.ql-toolbar').classList.remove('hidden');
                editorEl.classList.remove('hidden');
                indicator.classList.add('hidden');
                toggleBtn.textContent = 'Source';
                syncBodyField();
            }
        });

        document.querySelector('form').addEventListener('submit', function () {
            let html = sourceMode ? sourceEditor.value : quill.root.innerHTML;
            const fontMap = {
                'ql-font-arial': 'font-family: Arial, Helvetica, sans-serif;',
                'ql-font-serif': 'font-family: Georgia, \'Times New Roman\', serif;',
                'ql-font-monospace': 'font-family: \'Courier New\', Courier, monospace;',
                'ql-font-poppins': 'font-family: \'Poppins\', sans-serif;',
                'ql-font-georgia': 'font-family: Georgia, serif;',
                'ql-font-tahoma': 'font-family: Tahoma, Geneva, sans-serif;',
                'ql-font-trebuchet': 'font-family: \'Trebuchet MS\', \'Lucida Grande\', sans-serif;',
                'ql-font-verdana': 'font-family: Verdana, Geneva, sans-serif;',
                'ql-font-courier-new': 'font-family: \'Courier New\', Courier, monospace;',
                'ql-font-impact': 'font-family: Impact, Haettenschweiler, sans-serif;',
                'ql-font-times-new-roman': 'font-family: \'Times New Roman\', Times, serif;',
            };
            if (!sourceMode) {
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                doc.body.querySelectorAll('[class*="ql-font-"]').forEach(function(el) {
                    for (const cls in fontMap) {
                        if (el.classList.contains(cls)) {
                            el.style.cssText = (el.style.cssText || '') + fontMap[cls];
                            break;
                        }
                    }
                });
                html = doc.body.innerHTML;
            }
            bodyInput.value = html;
        });

        const tooltipLabels = {
            'ql-bold': 'Bold (Ctrl+B)',
            'ql-italic': 'Italic (Ctrl+I)',
            'ql-underline': 'Underline (Ctrl+U)',
            'ql-strike': 'Strikethrough',
            'ql-color': 'Text Color',
            'ql-background': 'Background Color',
            'ql-blockquote': 'Blockquote',
            'ql-code-block': 'Code Block',
            'ql-link': 'Insert Link',
            'ql-image': 'Insert Image',
            'ql-clean': 'Clear Formatting',
        };
        document.querySelectorAll('.ql-toolbar button').forEach(function(btn) {
            for (const cls in tooltipLabels) {
                if (btn.classList.contains(cls)) {
                    btn.title = tooltipLabels[cls];
                    break;
                }
            }
        });
        document.querySelectorAll('.ql-toolbar select').forEach(function(sel) {
            if (sel.classList.contains('ql-header')) sel.title = 'Heading Style';
            else if (sel.classList.contains('ql-font')) sel.title = 'Font Family';
            else if (sel.classList.contains('ql-size')) sel.title = 'Font Size';
            else if (sel.classList.contains('ql-align')) sel.title = 'Text Alignment';
        });
        document.querySelectorAll('.ql-toolbar .ql-script').forEach(function(btn) {
            btn.title = btn.value === 'sub' ? 'Subscript' : 'Superscript';
        });
        document.querySelectorAll('.ql-toolbar .ql-list').forEach(function(btn) {
            btn.title = btn.value === 'ordered' ? 'Ordered List' : 'Bullet List';
        });
        document.querySelectorAll('.ql-toolbar .ql-indent').forEach(function(btn) {
            btn.title = btn.value === '-1' ? 'Decrease Indent' : 'Increase Indent';
        });
    </script>
    @endpush
</x-app-layout>
