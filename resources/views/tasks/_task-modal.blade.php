@php
    $isEditMode = old('_modal_mode') === 'edit';
    $formAction = old('_modal_action', route('tasks.store'));
    $initialTitle = old('title', '');
    $initialDescription = old('description', '');
    $initialStatus = old('status', \App\Enums\TaskStatus::Pending->value);
    $initialPriority = old('priority', \App\Enums\TaskPriority::Medium->value);
    $initialTag = old('tag', '');
    $reopenOnLoad = $errors->hasAny(['title', 'description', 'status', 'priority', 'tag']);
    $tagSuggestions = collect(['Backend', 'Database', 'Frontend', 'Testing', 'Docs'])
        ->merge($availableTags)
        ->unique()
        ->sort()
        ->values();
@endphp

<dialog id="task-modal"
        aria-labelledby="dialog-task-title"
        aria-describedby="dialog-task-desc"
        data-open-on-load="{{ $reopenOnLoad ? 'true' : 'false' }}"
        data-store-url="{{ route('tasks.store') }}"
        class="m-auto w-[calc(100%-2rem)] max-w-lg rounded-lg bg-light-surface border border-light-outline-variant p-0 shadow-xl text-light-on-background">
    <!-- Dialog Header -->
    <header class="px-6 py-4 border-b border-light-outline-variant flex items-start justify-between gap-4">
        <div class="flex flex-col gap-1">
            <h2 id="dialog-task-title" class="font-headline text-headline-md text-light-on-surface">
                {{ $isEditMode ? 'Edit Task' : 'Create New Task' }}
            </h2>
            <p id="dialog-task-desc" class="font-body text-body-sm text-light-outline">
                {{ $isEditMode ? 'Update the task details or change its current status.' : 'Fill in the task details below. Title is required.' }}
            </p>
        </div>
        <button id="btn-task-modal-close"
                type="button"
                aria-label="Close dialog"
                class="inline-flex items-center justify-center w-8 h-8 rounded text-light-outline hover:text-light-on-surface hover:bg-light-surface-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary transition-colors duration-state-change shrink-0">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span>
        </button>
    </header>

    <!-- Dialog Form Body -->
    <form id="task-modal-form"
          method="POST"
          action="{{ $formAction }}"
          class="px-6 py-5 flex flex-col gap-4">
        @csrf
        <input id="task-modal-method"
               type="hidden"
               name="_method"
               value="PUT"
               @disabled(! $isEditMode)>
        <input id="task-modal-mode"
               type="hidden"
               name="_modal_mode"
               value="{{ $isEditMode ? 'edit' : 'create' }}">
        <input id="task-modal-action"
               type="hidden"
               name="_modal_action"
               value="{{ $formAction }}">

        <!-- Title Field -->
        <div class="flex flex-col gap-gutter-xs">
            <div class="flex items-center justify-between">
                <label for="dialog-title-input" class="font-label text-label-lg text-light-on-surface">
                    Title <span class="text-light-error" aria-hidden="true">*</span>
                </label>
                <span id="dialog-title-count" class="font-body text-body-sm text-light-outline tabular-nums">
                    {{ mb_strlen($initialTitle) }} / 255
                </span>
            </div>
            <input id="dialog-title-input"
                   name="title"
                   type="text"
                   maxlength="255"
                   required
                   value="{{ $initialTitle }}"
                   placeholder="e.g., Implement Eloquent Task model and migration"
                   aria-describedby="dialog-title-error"
                   @if ($errors->has('title')) aria-invalid="true" @endif
                   class="w-full rounded border bg-light-surface px-3 py-2 text-body-md text-light-on-surface placeholder:text-light-outline focus:outline-none focus:ring-2 transition-colors duration-state-change {{ $errors->has('title') ? 'border-light-error focus:border-light-error focus:ring-light-error-container' : 'border-light-outline-variant focus:border-light-primary focus:ring-light-primary-container' }}">
            <span id="dialog-title-error"
                  role="alert"
                  class="font-body text-body-sm text-light-error {{ $errors->has('title') ? '' : 'hidden' }}">
                {{ $errors->first('title') }}
            </span>
        </div>

        <!-- Description Field -->
        <div class="flex flex-col gap-gutter-xs">
            <label for="dialog-desc-input" class="font-label text-label-lg text-light-on-surface">
                Description <span class="text-light-outline font-normal">(Optional)</span>
            </label>
            <textarea id="dialog-desc-input"
                      name="description"
                      rows="3"
                      placeholder="Add helpful context, acceptance criteria, or implementation notes..."
                      class="w-full rounded border border-light-outline-variant bg-light-surface px-3 py-2 text-body-md text-light-on-surface placeholder:text-light-outline focus:border-light-primary focus:ring-2 focus:ring-light-primary-container focus:outline-none transition-colors duration-state-change resize-y">{{ $initialDescription }}</textarea>
            @error('description')
                <span role="alert" data-server-error="true" class="font-body text-body-sm text-light-error">{{ $message }}</span>
            @enderror
        </div>

        <!-- Status, Priority & Tag -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div class="flex flex-col gap-gutter-xs">
                <label for="dialog-status-select" class="font-label text-label-lg text-light-on-surface">
                    Status <span class="text-light-error" aria-hidden="true">*</span>
                </label>
                <select id="dialog-status-select"
                        name="status"
                        class="w-full rounded border border-light-outline-variant bg-light-surface px-3 py-2 text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary-container focus:outline-none transition-colors duration-state-change">
                    @foreach ($statuses as $statusOption)
                        <option value="{{ $statusOption->value }}" @selected($initialStatus === $statusOption->value)>
                            {{ $statusOption->label() }}
                        </option>
                    @endforeach
                </select>
                @error('status')
                    <span role="alert" data-server-error="true" class="font-body text-body-sm text-light-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="flex flex-col gap-gutter-xs">
                <label for="dialog-priority-select" class="font-label text-label-lg text-light-on-surface">
                    Priority <span class="text-light-error" aria-hidden="true">*</span>
                </label>
                <select id="dialog-priority-select"
                        name="priority"
                        class="w-full rounded border border-light-outline-variant bg-light-surface px-3 py-2 text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary-container focus:outline-none transition-colors duration-state-change">
                    @foreach ($priorities as $priorityOption)
                        <option value="{{ $priorityOption->value }}" @selected($initialPriority === $priorityOption->value)>
                            {{ $priorityOption->label() }}
                        </option>
                    @endforeach
                </select>
                @error('priority')
                    <span role="alert" data-server-error="true" class="font-body text-body-sm text-light-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="flex flex-col gap-gutter-xs">
                <label for="dialog-tag-input" class="font-label text-label-lg text-light-on-surface">
                    Tag <span class="text-light-outline font-normal">(Optional)</span>
                </label>
                <input id="dialog-tag-input"
                       name="tag"
                       type="text"
                       maxlength="50"
                       list="task-tag-suggestions"
                       value="{{ $initialTag }}"
                       placeholder="e.g., Backend"
                       class="w-full rounded border border-light-outline-variant bg-light-surface px-3 py-2 text-body-md text-light-on-surface placeholder:text-light-outline focus:border-light-primary focus:ring-2 focus:ring-light-primary-container focus:outline-none transition-colors duration-state-change">
                <datalist id="task-tag-suggestions">
                    @foreach ($tagSuggestions as $suggestion)
                        <option value="{{ $suggestion }}"></option>
                    @endforeach
                </datalist>
                @error('tag')
                    <span role="alert" data-server-error="true" class="font-body text-body-sm text-light-error">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <!-- Dialog Footer -->
        <footer class="pt-4 mt-1 border-t border-light-outline-variant flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-3">
            <button id="btn-task-modal-cancel"
                    type="button"
                    class="w-full sm:w-auto inline-flex items-center justify-center px-gutter-md py-2 rounded bg-light-surface text-light-on-surface border border-light-outline-variant hover:bg-light-surface-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary transition-colors duration-state-change">
                <span class="font-label text-label-lg">Cancel</span>
            </button>

            <button type="submit"
                    data-loading-text="Saving..."
                    class="w-full sm:w-auto inline-flex items-center justify-center px-gutter-md py-2 rounded bg-light-primary text-light-on-primary hover:opacity-95 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary active:opacity-90 disabled:opacity-60 disabled:cursor-not-allowed transition-colors duration-state-change shadow-sm">
                <span id="dialog-submit-label" class="font-label text-label-lg">
                    {{ $isEditMode ? 'Update Task' : 'Save Task' }}
                </span>
            </button>
        </footer>
    </form>
</dialog>
