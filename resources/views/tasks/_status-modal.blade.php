<dialog id="status-dialog"
        role="alertdialog"
        aria-labelledby="status-modal-title"
        aria-describedby="status-modal-body"
        class="m-auto w-[calc(100%-2rem)] max-w-md rounded-lg bg-light-surface border border-light-outline-variant p-6 shadow-xl text-light-on-background">
    <header class="flex items-start gap-gutter-md mb-3">
        <div class="w-10 h-10 rounded-full bg-light-primary-container text-light-primary flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">published_with_changes</span>
        </div>
        <div>
            <h2 id="status-modal-title" class="font-headline text-headline-sm text-light-on-surface">Change Task Status?</h2>
            <p id="status-modal-body" class="font-body text-body-md text-light-outline mt-1">
                Update status for <span id="status-task-name" class="font-medium text-light-on-surface">this task</span>
                from <span id="status-from-label" class="font-medium text-light-on-surface">Pending</span>
                to <span id="status-to-label" class="font-medium text-light-primary">Completed</span>?
            </p>
        </div>
    </header>

    <form id="status-modal-form" method="POST" action="" class="flex items-center justify-end gap-gutter-sm mt-6">
        @csrf
        @method('PATCH')
        <input id="status-modal-value" type="hidden" name="status" value="">

        <button id="btn-status-cancel"
                type="button"
                class="px-gutter-md py-2 rounded bg-light-surface text-light-on-surface border border-light-outline-variant hover:bg-light-surface-container transition-colors duration-state-change">
            <span class="font-label text-label-lg">Cancel</span>
        </button>

        <button type="submit"
                data-loading-text="Updating..."
                class="px-gutter-md py-2 rounded bg-light-primary text-light-on-primary hover:opacity-95 disabled:opacity-60 disabled:cursor-not-allowed transition-colors duration-state-change shadow-sm">
            <span class="font-label text-label-lg">Confirm Change</span>
        </button>
    </form>
</dialog>
