<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'My Tasks — Task Manager')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Wix+Madefor+Display:wght@600;700&family=Instrument+Sans:wght@400;500;600;700&family=Source+Code+Pro:wght@500&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light-background text-light-on-background font-body antialiased">
    <div class="min-h-screen flex flex-col">
        <!-- Top Application Bar -->
        <header class="bg-light-surface border-b border-light-outline-variant sticky top-0 z-20">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
                <a href="{{ Route::has('tasks.index') ? route('tasks.index') : url('/') }}"
                   class="inline-flex items-center gap-gutter-sm focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary rounded">
                    <span class="w-8 h-8 rounded bg-light-primary text-light-on-primary flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">task_alt</span>
                    </span>
                    <span class="font-headline text-headline-sm text-light-on-surface">Task Manager</span>
                </a>

                @auth
                    @php
                        $user = auth()->user();
                        $initials = collect(preg_split('/\s+/', trim($user->name)))
                            ->filter()
                            ->take(2)
                            ->map(fn (string $part) => mb_strtoupper(mb_substr($part, 0, 1)))
                            ->implode('') ?: 'U';
                    @endphp
                    <div class="relative flex items-center gap-gutter-sm">
                        <div class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-lg border border-light-outline-variant bg-light-surface-container-low">
                            <span class="w-7 h-7 rounded-full bg-light-primary-container text-light-on-primary-container flex items-center justify-center shrink-0">
                                <span class="font-label text-label-md">{{ $initials }}</span>
                            </span>
                            <div class="hidden sm:flex flex-col text-left leading-tight">
                                <span class="font-label text-label-md text-light-on-surface">{{ $user->name }}</span>
                                <span class="font-body text-body-sm text-light-outline">{{ $user->email }}</span>
                            </div>

                            @if (Route::has('logout'))
                                <form method="POST" action="{{ route('logout') }}" class="inline-flex">
                                    @csrf
                                    <button type="submit"
                                            title="Sign out"
                                            aria-label="Sign out"
                                            class="inline-flex items-center justify-center w-7 h-7 rounded text-light-outline hover:text-light-on-surface hover:bg-light-surface-container transition-colors duration-state-change ml-1">
                                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">logout</span>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                @endauth
            </div>
        </header>

        <!-- Main Content -->
        <main class="flex-1 max-w-6xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8">
            <x-flash-banner />
            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>
