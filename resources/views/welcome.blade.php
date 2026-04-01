<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('Welcome') }} - {{ config('app.name', 'Laravel') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @fluxAppearance
</head>

<body class="min-h-screen bg-zinc-950 text-zinc-100">
    <header class="absolute inset-x-0 top-0 p-6 lg:p-8">
        @if (Route::has('login'))
            <nav class="mx-auto flex w-full max-w-6xl items-center justify-end gap-3 text-sm">
                @auth
                    <a
                       href="{{ route('dashboard') }}"
                       class="rounded-md border border-zinc-700 px-4 py-2 text-zinc-100 transition hover:border-zinc-500 hover:bg-zinc-900">
                        Dashboard
                    </a>
                @else
                    <a
                       href="{{ route('login') }}"
                       class="rounded-md border border-transparent px-4 py-2 text-zinc-300 transition hover:border-zinc-700 hover:text-white">
                        Log in
                    </a>

                    @if (Route::has('register'))
                        <a
                           href="{{ route('register') }}"
                           class="rounded-md border border-zinc-700 px-4 py-2 text-zinc-100 transition hover:border-zinc-500 hover:bg-zinc-900">
                            Register
                        </a>
                    @endif
                @endauth
            </nav>
        @endif
    </header>

    <main class="flex min-h-screen items-center justify-center px-6">
        <div class="flex flex-col items-center gap-6 text-center">
            <div class="text-2xl text-zinc-100">
                <livewire:counter />
            </div>
        </div>
    </main>
    @fluxScripts()
</body>

</html>
