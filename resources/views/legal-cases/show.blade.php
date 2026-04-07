<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Case Details</h2></x-slot>
    <div class="py-8"><div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
        @include('partials.alerts')
        <div class="bg-white p-6 rounded shadow-sm">
            <h3 class="text-2xl font-bold">{{ $legalCase->title }}</h3>
            <p class="mt-1 text-slate-600">Case # {{ $legalCase->case_number }} | {{ $legalCase->status }}</p>
            <div class="mt-4 grid md:grid-cols-2 gap-3 text-sm">
                <p><span class="font-semibold">Type:</span> {{ $legalCase->case_type }}</p>
                <p><span class="font-semibold">Client:</span> {{ $legalCase->client?->name }}</p>
                <p><span class="font-semibold">Lawyer:</span> {{ $legalCase->lawyer?->name ?? 'Not assigned' }}</p>
                <p><span class="font-semibold">Opened:</span> {{ optional($legalCase->opened_at)->format('M d, Y h:i A') }}</p>
            </div>
            <div class="mt-6"><a href="{{ route('legal-cases.index') }}" class="px-4 py-2 rounded border">Back to list</a></div>
        </div>
    </div></div>
</x-app-layout>
