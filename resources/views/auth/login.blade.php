@extends('layouts.guest')

@section('title', 'Sign In - Task Manager')

@section('content')
    <!-- Brand Header -->
    <div class="flex flex-col items-center text-center gap-3">
        <div class="w-11 h-11 rounded-lg bg-light-primary text-light-on-primary flex items-center justify-center shadow-sm">
            <span class="material-symbols-outlined text-[24px]" aria-hidden="true">task_alt</span>
        </div>
        <div>
            <h1 class="font-headline text-headline-lg-mobile sm:text-headline-lg text-light-on-surface">Sign in to Task Manager</h1>
            <p class="font-body text-body-md text-light-outline mt-1">Enter your credentials to access your tasks.</p>
        </div>
    </div>

    <!-- Auth Card -->
    <div class="bg-light-surface border border-light-outline-variant rounded-lg shadow-sm p-6 sm:p-8 flex flex-col gap-5">
        @if ($errors->has('email') && old('email'))
            <div role="alert" class="rounded bg-light-error-container border border-light-error/30 px-3.5 py-2.5 flex items-center gap-gutter-sm text-light-on-error-container">
                <span class="material-symbols-outlined text-[18px] shrink-0" aria-hidden="true">error</span>
                <span class="font-body text-body-sm">{{ $errors->first('email') }}</span>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="flex flex-col gap-4">
            @csrf

            <!-- Email -->
            <div class="flex flex-col gap-gutter-xs">
                <label for="login-email" class="font-label text-label-lg text-light-on-surface">Email address</label>
                <input id="login-email"
                       name="email"
                       type="email"
                       value="{{ old('email') }}"
                       autocomplete="email"
                       required
                       autofocus
                       placeholder="alex@taskmanager.app"
                       @if ($errors->has('email')) aria-invalid="true" aria-describedby="login-email-error" @endif
                       class="w-full rounded border bg-light-surface px-3 py-2 text-body-md text-light-on-surface placeholder:text-light-outline focus:outline-none focus:ring-2 transition-colors duration-state-change {{ $errors->has('email') ? 'border-light-error focus:border-light-error focus:ring-light-error-container' : 'border-light-outline-variant focus:border-light-primary focus:ring-light-primary-container' }}">
                @error('email')
                    <span id="login-email-error" role="alert" class="font-body text-body-sm text-light-error">{{ $message }}</span>
                @enderror
            </div>

            <!-- Password -->
            <div class="flex flex-col gap-gutter-xs">
                <label for="login-password" class="font-label text-label-lg text-light-on-surface">Password</label>
                <div class="relative flex items-center">
                    <input id="login-password"
                           name="password"
                           type="password"
                           autocomplete="current-password"
                           required
                           placeholder="Enter your password"
                           @if ($errors->has('password')) aria-invalid="true" aria-describedby="login-password-error" @endif
                           class="w-full rounded border bg-light-surface pl-3 pr-10 py-2 text-body-md text-light-on-surface placeholder:text-light-outline focus:outline-none focus:ring-2 transition-colors duration-state-change {{ $errors->has('password') ? 'border-light-error focus:border-light-error focus:ring-light-error-container' : 'border-light-outline-variant focus:border-light-primary focus:ring-light-primary-container' }}">
                    <button id="toggle-login-password"
                            type="button"
                            aria-label="Show password"
                            class="absolute right-2 inline-flex items-center justify-center w-7 h-7 rounded text-light-outline hover:text-light-on-surface transition-colors duration-state-change">
                        <span id="toggle-login-icon" class="material-symbols-outlined text-[18px]" aria-hidden="true">visibility</span>
                    </button>
                </div>
                @error('password')
                    <span id="login-password-error" role="alert" class="font-body text-body-sm text-light-error">{{ $message }}</span>
                @enderror
            </div>

            <label class="inline-flex items-center gap-2 cursor-pointer select-none">
                <input type="checkbox"
                       name="remember"
                       value="1"
                       @checked(old('remember'))
                       class="rounded border-light-outline-variant text-light-primary focus:ring-light-primary-container">
                <span class="font-body text-body-sm text-light-on-surface-variant">Remember me on this device</span>
            </label>

            <!-- Submit Button -->
            <button type="submit"
                    data-loading-text="Signing in..."
                    class="w-full mt-1 inline-flex items-center justify-center px-gutter-md py-2.5 rounded bg-light-primary text-light-on-primary hover:opacity-95 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary active:opacity-90 disabled:opacity-60 disabled:cursor-not-allowed transition-colors duration-state-change shadow-sm">
                <span class="font-label text-label-lg">Sign In</span>
            </button>
        </form>

        <div class="pt-4 border-t border-light-outline-variant text-center">
            <p class="font-body text-body-sm text-light-outline">
                Don't have an account?
                <a href="{{ route('register') }}" class="font-label text-label-md text-light-primary hover:underline ml-1">Create an account</a>
            </p>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            const passwordInput = document.getElementById('login-password');
            const toggleBtn = document.getElementById('toggle-login-password');
            const toggleIcon = document.getElementById('toggle-login-icon');
            const form = document.querySelector('form[action="{{ route('login') }}"]');
            const submitBtn = form?.querySelector('button[type="submit"]');
            const submitLabel = submitBtn?.querySelector('span');

            if (passwordInput && toggleBtn && toggleIcon) {
                toggleBtn.addEventListener('click', function () {
                    const isPassword = passwordInput.type === 'password';
                    passwordInput.type = isPassword ? 'text' : 'password';
                    toggleIcon.textContent = isPassword ? 'visibility_off' : 'visibility';
                    toggleBtn.setAttribute('aria-label', isPassword ? 'Hide password' : 'Show password');
                });
            }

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
