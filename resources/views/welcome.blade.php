<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'LCMS') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-slate-50 text-slate-900">
        @include('layouts.navigation')

        <section class="max-w-7xl mx-auto px-6 py-20">
            <div class="grid md:grid-cols-2 gap-10 items-center">
                <div>
                    <p class="uppercase tracking-[0.2em] text-xs text-blue-700 font-semibold">Legal Case Management System</p>
                    <h1 class="mt-4 text-4xl md:text-5xl font-bold leading-tight">Manage legal operations with secure role-based workflows.</h1>
                    <p class="mt-5 text-slate-600 text-lg">Track cases, documents, hearings, invoices, notes, and assignments from one organized portal.</p>
                    <div class="mt-8 flex flex-wrap gap-3">
                        @auth
                            <a href="{{ route('dashboard') }}" class="px-5 py-3 rounded bg-blue-700 text-white font-medium hover:bg-blue-600">Open Dashboard</a>
                        @else
                            <a href="{{ route('register') }}" class="px-5 py-3 rounded bg-blue-700 text-white font-medium hover:bg-blue-600">Create Account</a>
                            <a href="{{ route('login') }}" class="px-5 py-3 rounded border border-slate-300 font-medium hover:bg-white">Login</a>
                        @endauth
                    </div>
                </div>
                <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
                    <h2 class="font-semibold text-xl">Core Modules</h2>
                    <ul class="mt-4 grid grid-cols-2 gap-2 text-sm text-slate-700">
                        <li class="p-3 bg-slate-100 rounded">Cases</li>
                        <li class="p-3 bg-slate-100 rounded">Documents</li>
                        <li class="p-3 bg-slate-100 rounded">Hearings</li>
                        <li class="p-3 bg-slate-100 rounded">Invoices</li>
                        <li class="p-3 bg-slate-100 rounded">Case Notes</li>
                        <li class="p-3 bg-slate-100 rounded">Assignments</li>
                    </ul>
                </div>
            </div>
        </section>
    </body>
</html>
