<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div x-data="{ sidebarOpen: false }" class="min-h-screen bg-slate-100">
            <x-app-sidebar />

            <div class="md:pl-64">
                <header class="sticky top-0 z-30 border-b border-slate-200 bg-white px-4 py-3 md:hidden">
                    <button type="button" class="rounded-md border border-slate-300 px-3 py-2 text-sm text-slate-700" @click="sidebarOpen = true">
                        Open Menu
                    </button>
                </header>

                @if (isset($header))
                    <header class="border-b border-slate-200 bg-white">
                        <div class="px-4 py-5 sm:px-6 lg:px-8">
                            {{ $header }}
                        </div>
                    </header>
                @endif

                <main class="px-4 py-6 sm:px-6 lg:px-8">
                    {{ $slot }}
                </main>
            </div>

            <div x-show="sidebarOpen" x-transition.opacity class="fixed inset-0 z-40 bg-slate-900/40 md:hidden" @click="sidebarOpen = false"></div>
        </div>
    </body>
</html>
