@if (session('status') || session('error'))
    @php
        $isError = session()->has('error');
        $message = $isError ? session('error') : session('status');
    @endphp

    <div id="flash-banner"
         role="{{ $isError ? 'alert' : 'status' }}"
         aria-live="polite"
         class="mb-6 rounded-lg border px-4 py-3 flex items-center justify-between gap-gutter-md shadow-sm {{ $isError ? 'bg-light-error-container border-light-error/30 text-light-on-error-container' : 'bg-success-container border-status-completed-border text-on-success-container' }}">
        <div class="flex items-center gap-gutter-sm">
            <span class="material-symbols-outlined text-[20px] shrink-0" aria-hidden="true">
                {{ $isError ? 'error' : 'check_circle' }}
            </span>
            <span class="font-body text-body-md">{{ $message }}</span>
        </div>
        <button type="button"
                onclick="document.getElementById('flash-banner')?.remove()"
                aria-label="Dismiss notification"
                class="inline-flex items-center justify-center w-7 h-7 rounded hover:bg-light-surface/50 transition-colors duration-state-change">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">close</span>
        </button>
    </div>
@endif
