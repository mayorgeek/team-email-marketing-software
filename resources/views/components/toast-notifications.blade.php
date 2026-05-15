@php
    $flashes = [];
    if (session('success')) $flashes[] = ['message' => session('success'), 'type' => 'success'];
    if (session('error')) $flashes[] = ['message' => session('error'), 'type' => 'error'];
@endphp

<div x-data="toastManager({{ json_encode($flashes) }})"
     id="toast-container"
     class="fixed top-4 right-4 z-50 space-y-2 w-full max-w-sm pointer-events-none">
    <template x-for="toast in toasts" :key="toast.id">
        <div x-show="toast.visible"
             x-transition:enter="transform ease-out duration-300"
             x-transition:enter-start="translate-x-full opacity-0"
             x-transition:enter-end="translate-x-0 opacity-100"
             x-transition:leave="transform ease-in duration-200"
             x-transition:leave-start="translate-x-0 opacity-100"
             x-transition:leave-end="translate-x-full opacity-0"
             class="pointer-events-auto flex items-center gap-3 px-4 py-3 rounded-lg shadow-lg border"
             :class="toast.type === 'success' ? 'bg-green-50 dark:bg-green-900/90 border-green-200 dark:border-green-700 text-green-800 dark:text-green-200' : 'bg-red-50 dark:bg-red-900/90 border-red-200 dark:border-red-700 text-red-800 dark:text-red-200'">
            <template x-if="toast.type === 'success'">
                <svg class="w-5 h-5 shrink-0 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </template>
            <template x-if="toast.type === 'error'">
                <svg class="w-5 h-5 shrink-0 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </template>
            <span x-text="toast.message" class="text-sm font-medium flex-1"></span>
            <button @click="remove(toast.id)" class="shrink-0 opacity-60 hover:opacity-100">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </template>
</div>

@push('scripts')
<script>
    window.toastManager = function(initial = []) {
        return {
            toasts: [],
            nextId: 1,
            init() {
                initial.forEach(t => this.add(t.message, t.type));
            },
            add(message, type = 'success') {
                const id = this.nextId++;
                this.toasts.push({ id, message, type, visible: true });
                setTimeout(() => this.remove(id), 5000);
            },
            remove(id) {
                const t = this.toasts.find(t => t.id === id);
                if (t) t.visible = false;
                setTimeout(() => { this.toasts = this.toasts.filter(t => t.id !== id); }, 300);
            }
        };
    };
    window.showToast = function(message, type = 'success') {
        const el = document.getElementById('toast-container');
        if (el && el.__x) el.__x.$data.add(message, type);
    };
</script>
@endpush
