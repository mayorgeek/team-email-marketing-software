<div id="confirm-dialog-overlay" class="fixed inset-0 z-50 hidden">
    <div class="fixed inset-0 bg-gray-900/50 dark:bg-gray-900/80"></div>
    <div class="fixed inset-0 flex items-center justify-center p-4">
        <div id="confirm-dialog-box" class="bg-white dark:bg-gray-800 rounded-lg shadow-xl border border-gray-200 dark:border-gray-700 p-6 w-full max-w-md mx-4 transform transition-all scale-95 opacity-0">
            <div class="flex items-start gap-4">
                <div id="confirm-icon-wrapper" class="shrink-0 w-10 h-10 rounded-full bg-red-100 dark:bg-red-900/30 flex items-center justify-center">
                    <svg class="w-5 h-5 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                    </svg>
                </div>
                <div class="flex-1 min-w-0">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ __('Confirm') }}</h3>
                    <p id="confirm-dialog-message" class="mt-1 text-sm text-gray-600 dark:text-gray-400"></p>
                </div>
            </div>
            <div class="mt-6 flex justify-end gap-3">
                <button id="confirm-dialog-cancel"
                        class="inline-flex items-center px-4 py-2 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-md font-semibold text-xs text-gray-700 dark:text-gray-300 uppercase tracking-widest shadow-sm hover:bg-gray-50 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                    {{ __('Cancel') }}
                </button>
                <button id="confirm-dialog-confirm"
                        class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-500 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                    {{ __('Delete') }}
                </button>
            </div>
        </div>
    </div>
</div>

<script>
(function() {
    const overlay = document.getElementById('confirm-dialog-overlay');
    const box = document.getElementById('confirm-dialog-box');
    const messageEl = document.getElementById('confirm-dialog-message');
    const confirmBtn = document.getElementById('confirm-dialog-confirm');
    const cancelBtn = document.getElementById('confirm-dialog-cancel');
    let resolvePromise = null;

    function show(message, confirmText) {
        messageEl.textContent = message;
        if (confirmText) confirmBtn.textContent = confirmText;
        overlay.classList.remove('hidden');
        requestAnimationFrame(() => {
            box.classList.remove('scale-95', 'opacity-0');
            box.classList.add('scale-100', 'opacity-100');
        });
    }

    function hide() {
        box.classList.remove('scale-100', 'opacity-100');
        box.classList.add('scale-95', 'opacity-0');
        setTimeout(() => overlay.classList.add('hidden'), 200);
    }

    confirmBtn.addEventListener('click', function() {
        hide();
        if (resolvePromise) {
            resolvePromise(true);
            resolvePromise = null;
        }
    });

    cancelBtn.addEventListener('click', function() {
        hide();
        if (resolvePromise) {
            resolvePromise(false);
            resolvePromise = null;
        }
    });

    overlay.addEventListener('click', function(e) {
        if (e.target === overlay) {
            hide();
            if (resolvePromise) {
                resolvePromise(false);
                resolvePromise = null;
            }
        }
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && !overlay.classList.contains('hidden')) {
            hide();
            if (resolvePromise) {
                resolvePromise(false);
                resolvePromise = null;
            }
        }
    });

    window.confirmAction = function(message, confirmText) {
        return new Promise(function(resolve) {
            resolvePromise = resolve;
            show(message, confirmText);
        });
    };

    window.confirmForm = async function(form, message, confirmText) {
        const ok = await window.confirmAction(message, confirmText);
        if (ok) form.submit();
    };
})();
</script>
