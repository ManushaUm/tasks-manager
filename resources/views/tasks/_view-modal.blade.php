<dialog id="view-task-modal"
        aria-labelledby="view-task-title"
        class="m-auto w-[calc(100%-2rem)] max-w-lg rounded-lg bg-light-surface border border-light-outline-variant p-0 shadow-xl text-light-on-background">
    <!-- Dialog Header -->
    <header class="px-6 py-4 border-b border-light-outline-variant flex items-start justify-between gap-4">
        <div class="flex items-center gap-2 flex-wrap">
            <span id="view-status-badge"
                  role="status"
                  class="inline-flex items-center gap-gutter-xs px-2.5 py-1 rounded-full border whitespace-nowrap font-label text-label-md">
                <span id="view-status-dot" class="w-1.5 h-1.5 rounded-full" aria-hidden="true"></span>
                <span id="view-status-label">Pending</span>
            </span>

            <span id="view-priority-badge"
                  class="inline-flex items-center px-2 py-0.5 rounded font-label text-label-md">
                Medium
            </span>

            <span id="view-tag-chip"
                  class="hidden items-center px-2 py-0.5 rounded bg-light-secondary-container text-light-on-secondary-container font-label text-label-md">
            </span>
        </div>

        <button id="btn-view-modal-close"
                type="button"
                aria-label="Close task details"
                class="inline-flex items-center justify-center w-8 h-8 rounded text-light-outline hover:text-light-on-surface hover:bg-light-surface-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary transition-colors duration-state-change shrink-0">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span>
        </button>
    </header>

    <!-- Dialog Body -->
    <div class="px-6 py-5 flex flex-col gap-4">
        <div>
            <h2 id="view-task-title" class="font-headline text-headline-md text-light-on-surface break-words"></h2>
        </div>

        <div class="flex flex-col gap-1.5">
            <span class="font-label text-label-md text-light-outline uppercase tracking-wider">Description</span>
            <p id="view-task-description" class="font-body text-body-md text-light-on-surface-variant whitespace-pre-line break-words"></p>
        </div>

        <div class="grid grid-cols-2 gap-4 pt-3 border-t border-light-outline-variant">
            <div>
                <span class="font-label text-label-md text-light-outline block">Created</span>
                <span id="view-task-created" class="font-body text-body-sm text-light-on-surface tabular-nums"></span>
            </div>
            <div>
                <span class="font-label text-label-md text-light-outline block">Last Updated</span>
                <span id="view-task-updated" class="font-body text-body-sm text-light-on-surface tabular-nums"></span>
            </div>
        </div>
    </div>

    <!-- Dialog Footer -->
    <footer class="px-6 py-4 border-t border-light-outline-variant bg-light-surface-container-low flex items-center justify-between gap-3">
        <button id="btn-view-modal-delete"
                type="button"
                class="inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded border border-light-error/30 bg-light-surface text-light-error hover:bg-light-error-container transition-colors duration-state-change">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">delete</span>
            <span class="font-label text-label-lg">Delete</span>
        </button>

        <div class="flex items-center gap-2">
            <button id="btn-view-modal-done"
                    type="button"
                    class="inline-flex items-center justify-center px-gutter-md py-2 rounded bg-light-surface text-light-on-surface border border-light-outline-variant hover:bg-light-surface-container transition-colors duration-state-change">
                <span class="font-label text-label-lg">Close</span>
            </button>

            <button id="btn-view-modal-edit"
                    type="button"
                    class="inline-flex items-center justify-center gap-1.5 px-gutter-md py-2 rounded bg-light-primary text-light-on-primary hover:opacity-95 transition-colors duration-state-change shadow-sm">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">edit</span>
                <span class="font-label text-label-lg">Edit Task</span>
            </button>
        </div>
    </footer>
</dialog>
