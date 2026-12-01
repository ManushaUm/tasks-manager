@if (session('status') || session('error'))
    @php
        $isError = session()->has('error');
        $message = $isError ? session('error') : session('status');
        $undoUrl = ! $isError ? session('undo_url') : null;
        $autoDismiss = ! $isError && ! $undoUrl;
    @endphp

    <div id="flash-banner"
         role="{{ $isError ? 'alert' : 'status' }}"
         aria-live="polite"
         data-auto-dismiss="{{ $autoDismiss ? 'true' : 'false' }}"
         class="mb-6 rounded-lg border px-4 py-3 flex items-center justify-between gap-gutter-md shadow-sm transition-opacity duration-300 {{ $isError ? 'bg-light-error-container border-light-error/30 text-light-on-error-container' : 'bg-success-container border-status-completed-border text-on-success-container' }}">
        <div class="flex items-center gap-gutter-sm">
            <span class="material-symbols-outlined text-[20px] shrink-0" aria-hidden="true">
                {{ $isError ? 'error' : 'check_circle' }}
            </span>
            <span class="font-body text-body-md">{{ $message }}</span>
        </div>

        <div class="flex items-center gap-gutter-sm shrink-0">
            @if ($undoUrl)
                <form method="POST"
                      action="{{ $undoUrl }}"
                      onsubmit="const b = this.querySelector('button[type=submit]'); if (b) { b.disabled = true; }"
                      class="inline-flex">
                    @csrf
                    @method('PATCH')
                    <button type="submit"
                            class="inline-flex items-center gap-1 px-2.5 py-1 rounded border border-status-completed-border bg-light-surface text-on-success-container font-label text-label-md hover:bg-light-surface-container disabled:opacity-60 disabled:cursor-not-allowed transition-colors duration-state-change">
                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">undo</span>
                        <span>Undo</span>
                    </button>
                </form>
            @endif

            <button type="button"
                    onclick="document.getElementById('flash-banner')?.remove()"
                    aria-label="Dismiss notification"
                    class="inline-flex items-center justify-center w-7 h-7 rounded hover:bg-light-surface/50 transition-colors duration-state-change">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">close</span>
            </button>
        </div>
    </div>

    @if ($autoDismiss)
        @pushOnce('scripts')
            <script>
                (function () {
                    const banner = document.getElementById('flash-banner');
                    if (!banner || banner.dataset.autoDismiss !== 'true') {
                        return;
                    }

                    setTimeout(function () {
                        banner.style.opacity = '0';
                        setTimeout(function () {
                            banner.remove();
                        }, 300);
                    }, 5000);
                })();
            </script>
        @endPushOnce
    @endif
@endif
