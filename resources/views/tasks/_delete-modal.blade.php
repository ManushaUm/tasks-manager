<dialog id="delete-dialog"
        role="alertdialog"
        aria-labelledby="modal-alert-title"
        aria-describedby="modal-alert-body"
        class="m-auto w-[calc(100%-2rem)] max-w-md rounded-lg bg-light-surface border border-light-outline-variant p-6 shadow-xl text-light-on-background">
    <header class="flex items-start gap-gutter-md mb-3">
        <div class="w-10 h-10 rounded-full bg-light-error-container text-light-error flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">warning</span>
        </div>
        <div>
            <h2 id="modal-alert-title" class="font-headline text-headline-sm text-light-on-surface">Delete Task?</h2>
            <p id="modal-alert-body" class="font-body text-body-md text-light-outline mt-1">
                Are you sure you want to delete <span id="delete-task-name" class="font-medium text-light-on-surface">this task</span>? You can undo this right after deleting.
            </p>
        </div>
    </header>

    <form id="delete-modal-form" method="POST" action="" class="flex items-center justify-end gap-gutter-sm mt-6">
        @csrf
        @method('DELETE')

        <button id="btn-delete-cancel"
                type="button"
                class="px-gutter-md py-2 rounded bg-light-surface text-light-on-surface border border-light-outline-variant hover:bg-light-surface-container transition-colors duration-state-change">
            <span class="font-label text-label-lg">Cancel</span>
        </button>

        <button type="submit"
                data-loading-text="Deleting..."
                class="px-gutter-md py-2 rounded bg-light-error text-light-on-error hover:opacity-95 disabled:opacity-60 disabled:cursor-not-allowed transition-colors duration-state-change shadow-sm">
            <span class="font-label text-label-lg">Delete Task</span>
        </button>
    </form>
</dialog>
