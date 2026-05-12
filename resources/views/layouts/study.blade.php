<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0f172a">
    <title>
        @if (! empty($title))
            {{ $title }} — {{ config('app.name') }}
        @else
            {{ config('app.name') }}
        @endif
    </title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-dvh bg-slate-950 text-slate-100 font-sans antialiased">
    <div class="flex min-h-dvh flex-col">
        <header class="sticky top-0 z-40 border-b border-slate-800/80 bg-slate-950/90 backdrop-blur">
            <div class="mx-auto flex w-full max-w-6xl items-center gap-3 px-4 py-3 sm:px-6">
                <x-app-brand class="shrink-0" />
                <div class="ml-auto flex items-center gap-3 sm:gap-4">
                    @auth
                        <nav class="hidden flex-wrap items-center gap-1 text-xs font-medium text-slate-400 md:flex" aria-label="Escritorio">
                            <a href="{{ route('dashboard') }}" class="rounded-lg px-2 py-1 hover:bg-slate-900 hover:text-teal-300 {{ request()->routeIs('dashboard') ? 'text-teal-400' : '' }}">Panel</a>
                            <a href="{{ route('pomodoro') }}" class="rounded-lg px-2 py-1 hover:bg-slate-900 hover:text-teal-300 {{ request()->routeIs('pomodoro') ? 'text-teal-400' : '' }}">Pomodoro</a>
                            <a href="{{ route('flashcards') }}" class="rounded-lg px-2 py-1 hover:bg-slate-900 hover:text-teal-300 {{ request()->routeIs('flashcards') ? 'text-teal-400' : '' }}">Tarjetas</a>
                            <a href="{{ route('subjects') }}" class="rounded-lg px-2 py-1 hover:bg-slate-900 hover:text-teal-300 {{ request()->routeIs('subjects') ? 'text-teal-400' : '' }}">Asignaturas</a>
                        </nav>
                        <span class="hidden max-w-[10rem] truncate text-xs text-slate-400 lg:inline lg:max-w-xs">{{ auth()->user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="rounded-lg border border-slate-700 bg-slate-900 px-3 py-2 text-xs font-medium text-slate-200 transition hover:border-teal-600 hover:text-teal-300 sm:text-sm">
                                Salir
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="rounded-lg px-3 py-2 text-xs font-medium text-slate-300 hover:text-white sm:text-sm">Entrar</a>
                        <a href="{{ route('register') }}" class="rounded-lg bg-teal-600 px-3 py-2 text-xs font-semibold text-white shadow-sm hover:bg-teal-500 sm:text-sm">Registro</a>
                    @endauth
                </div>
            </div>
        </header>

        <main class="mx-auto w-full max-w-6xl flex-1 px-4 py-6 sm:px-6 {{ auth()->check() ? 'pb-24 sm:pb-8' : '' }}">
            {{ $slot }}
        </main>

        @auth
            <nav class="fixed bottom-0 left-0 right-0 z-50 border-t border-slate-800 bg-slate-950/95 pb-[env(safe-area-inset-bottom)] backdrop-blur sm:hidden" aria-label="Principal">
                <div class="grid grid-cols-4 gap-1 px-1 py-2 text-[11px] font-medium">
                    <a href="{{ route('dashboard') }}" class="flex flex-col items-center gap-1 rounded-lg px-1 py-2 text-slate-400 hover:bg-slate-900 hover:text-teal-300 {{ request()->routeIs('dashboard') ? 'bg-slate-900 text-teal-400' : '' }}">
                        <span class="text-lg" aria-hidden="true">◎</span>
                        Panel
                    </a>
                    <a href="{{ route('pomodoro') }}" class="flex flex-col items-center gap-1 rounded-lg px-1 py-2 text-slate-400 hover:bg-slate-900 hover:text-teal-300 {{ request()->routeIs('pomodoro') ? 'bg-slate-900 text-teal-400' : '' }}">
                        <span class="text-lg" aria-hidden="true">⏱</span>
                        Enfoque
                    </a>
                    <a href="{{ route('flashcards') }}" class="flex flex-col items-center gap-1 rounded-lg px-1 py-2 text-slate-400 hover:bg-slate-900 hover:text-teal-300 {{ request()->routeIs('flashcards') ? 'bg-slate-900 text-teal-400' : '' }}">
                        <span class="text-lg" aria-hidden="true">▤</span>
                        Tarjetas
                    </a>
                    <a href="{{ route('subjects') }}" class="flex flex-col items-center gap-1 rounded-lg px-1 py-2 text-slate-400 hover:bg-slate-900 hover:text-teal-300 {{ request()->routeIs('subjects') ? 'bg-slate-900 text-teal-400' : '' }}">
                        <span class="text-lg" aria-hidden="true">📚</span>
                        Temas
                    </a>
                </div>
            </nav>
        @endauth
    </div>
    @livewireScripts
</body>
</html>
