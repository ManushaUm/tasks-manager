@extends('layouts.guest')

@section('title', 'Create Account - Task Manager')

@section('content')
    <!-- Brand Header -->
    <div class="flex flex-col items-center text-center gap-3">
        <div class="w-11 h-11 rounded-lg bg-light-primary text-light-on-primary flex items-center justify-center shadow-sm">
            <span class="material-symbols-outlined text-[24px]" aria-hidden="true">task_alt</span>
        </div>
        <div>
            <h1 class="font-headline text-headline-lg-mobile sm:text-headline-lg text-light-on-surface">Create your account</h1>
            <p class="font-body text-body-md text-light-outline mt-1">Get started with Task Manager in seconds.</p>
        </div>
    </div>

    <!-- Registration Card -->
    <div class="bg-light-surface border border-light-outline-variant rounded-lg shadow-sm p-6 sm:p-8 flex flex-col gap-5">
        <form method="POST" action="{{ route('register') }}" class="flex flex-col gap-4">
            @csrf

            <!-- Full Name -->
            <div class="flex flex-col gap-gutter-xs">
                <label for="reg-name" class="font-label text-label-lg text-light-on-surface">Full name</label>
                <input id="reg-name"
                       name="name"
                       type="text"
                       value="{{ old('name') }}"
                       autocomplete="name"
                       required
                       autofocus
                       placeholder="Alex Kim"
                       @if ($errors->has('name')) aria-invalid="true" aria-describedby="reg-name-error" @endif
                       class="w-full rounded border bg-light-surface px-3 py-2 text-body-md text-light-on-surface placeholder:text-light-outline focus:outline-none focus:ring-2 transition-colors duration-state-change {{ $errors->has('name') ? 'border-light-error focus:border-light-error focus:ring-light-error-container' : 'border-light-outline-variant focus:border-light-primary focus:ring-light-primary-container' }}">
                @error('name')
                    <span id="reg-name-error" role="alert" class="font-body text-body-sm text-light-error">{{ $message }}</span>
                @enderror
            </div>

            <!-- Email -->
            <div class="flex flex-col gap-gutter-xs">
                <label for="reg-email" class="font-label text-label-lg text-light-on-surface">Email address</label>
                <input id="reg-email"
                       name="email"
                       type="email"
                       value="{{ old('email') }}"
                       autocomplete="email"
                       required
                       placeholder="alex@taskmanager.app"
                       @if ($errors->has('email')) aria-invalid="true" aria-describedby="reg-email-error" @endif
                       class="w-full rounded border bg-light-surface px-3 py-2 text-body-md text-light-on-surface placeholder:text-light-outline focus:outline-none focus:ring-2 transition-colors duration-state-change {{ $errors->has('email') ? 'border-light-error focus:border-light-error focus:ring-light-error-container' : 'border-light-outline-variant focus:border-light-primary focus:ring-light-primary-container' }}">
                @error('email')
                    <span id="reg-email-error" role="alert" class="font-body text-body-sm text-light-error">{{ $message }}</span>
                @enderror
            </div>

            <!-- Password -->
            <div class="flex flex-col gap-gutter-xs">
                <label for="reg-password" class="font-label text-label-lg text-light-on-surface">Password</label>
                <div class="relative flex items-center">
                    <input id="reg-password"
                           name="password"
                           type="password"
                           autocomplete="new-password"
                           required
                           minlength="8"
                           placeholder="Minimum 8 characters"
                           @if ($errors->has('password')) aria-invalid="true" aria-describedby="reg-password-error" @endif
                           class="w-full rounded border bg-light-surface pl-3 pr-10 py-2 text-body-md text-light-on-surface placeholder:text-light-outline focus:outline-none focus:ring-2 transition-colors duration-state-change {{ $errors->has('password') ? 'border-light-error focus:border-light-error focus:ring-light-error-container' : 'border-light-outline-variant focus:border-light-primary focus:ring-light-primary-container' }}">
                    <button type="button"
                            data-toggle-password="reg-password"
                            aria-label="Show password"
                            class="absolute right-2 inline-flex items-center justify-center w-7 h-7 rounded text-light-outline hover:text-light-on-surface transition-colors duration-state-change">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">visibility</span>
                    </button>
                </div>
                @error('password')
                    <span id="reg-password-error" role="alert" class="font-body text-body-sm text-light-error">{{ $message }}</span>
                @enderror
            </div>

            <!-- Confirm Password -->
            <div class="flex flex-col gap-gutter-xs">
                <label for="reg-confirm" class="font-label text-label-lg text-light-on-surface">Confirm password</label>
                <div class="relative flex items-center">
                    <input id="reg-confirm"
                           name="password_confirmation"
                           type="password"
                           autocomplete="new-password"
                           required
                           placeholder="Re-enter your password"
                           class="w-full rounded border border-light-outline-variant bg-light-surface pl-3 pr-10 py-2 text-body-md text-light-on-surface placeholder:text-light-outline focus:border-light-primary focus:ring-2 focus:ring-light-primary-container focus:outline-none transition-colors duration-state-change">
                    <button type="button"
                            data-toggle-password="reg-confirm"
                            aria-label="Show password"
                            class="absolute right-2 inline-flex items-center justify-center w-7 h-7 rounded text-light-outline hover:text-light-on-surface transition-colors duration-state-change">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">visibility</span>
                    </button>
                </div>
            </div>

            <!-- Submit Button -->
            <button type="submit"
                    data-loading-text="Creating account..."
                    class="w-full mt-2 inline-flex items-center justify-center px-gutter-md py-2.5 rounded bg-light-primary text-light-on-primary hover:opacity-95 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary active:opacity-90 disabled:opacity-60 disabled:cursor-not-allowed transition-colors duration-state-change shadow-sm">
                <span class="font-label text-label-lg">Create Account</span>
            </button>
        </form>

        <div class="pt-4 border-t border-light-outline-variant text-center">
            <p class="font-body text-body-sm text-light-outline">
                Already have an account?
                <a href="{{ route('login') }}" class="font-label text-label-md text-light-primary hover:underline ml-1">Sign in</a>
            </p>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            document.querySelectorAll('[data-toggle-password]').forEach(function (button) {
                button.addEventListener('click', function () {
                    const input = document.getElementById(button.dataset.togglePassword);
                    const icon = button.querySelector('.material-symbols-outlined');
                    if (!input || !icon) {
                        return;
                    }

                    const isPassword = input.type === 'password';
                    input.type = isPassword ? 'text' : 'password';
                    icon.textContent = isPassword ? 'visibility_off' : 'visibility';
                    button.setAttribute('aria-label', isPassword ? 'Hide password' : 'Show password');
                });
            });

            const form = document.querySelector('form[action="{{ route('register') }}"]');
            const submitBtn = form?.querySelector('button[type="submit"]');
            const submitLabel = submitBtn?.querySelector('span');

            if (form && submitBtn) {
                if (submitLabel) {
                    submitBtn.dataset.originalText = submitLabel.textContent;
                }

                form.addEventListener('submit', function () {
                    if (!submitBtn.disabled) {
                        submitBtn.disabled = true;
                        if (submitLabel && submitBtn.dataset.loadingText) {
                            submitLabel.textContent = submitBtn.dataset.loadingText;
                        }
                    }
                });

                window.addEventListener('pageshow', function (event) {
                    if (event.persisted) {
                        submitBtn.disabled = false;
                        if (submitLabel && submitBtn.dataset.originalText) {
                            submitLabel.textContent = submitBtn.dataset.originalText;
                        }
                    }
                });
            }
        })();
    </script>
@endpush
