<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Create Case</h2></x-slot>
    <div class="py-8"><div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        @include('partials.alerts')
        <form method="POST" action="{{ route('legal-cases.store') }}" class="bg-white p-6 rounded shadow-sm grid md:grid-cols-2 gap-4">
            @csrf
            <div><label class="block text-sm">Case Number</label><input name="case_number" value="{{ old('case_number') }}" class="w-full rounded border-slate-300"></div>
            <div><label class="block text-sm">Status</label><input name="status" value="{{ old('status', 'open') }}" class="w-full rounded border-slate-300"></div>
            <div class="md:col-span-2"><label class="block text-sm">Title</label><input name="title" value="{{ old('title') }}" class="w-full rounded border-slate-300"></div>
            <div><label class="block text-sm">Case Type</label><input name="case_type" value="{{ old('case_type') }}" class="w-full rounded border-slate-300"></div>
            <div><label class="block text-sm">Client</label><select name="client_id" class="w-full rounded border-slate-300">@foreach($clients as $client)<option value="{{ $client->id }}" @selected(old('client_id') == $client->id)>{{ $client->name }}</option>@endforeach</select></div>
            <div><label class="block text-sm">Lawyer</label><select name="lawyer_id" class="w-full rounded border-slate-300"><option value="">None</option>@foreach($lawyers as $lawyer)<option value="{{ $lawyer->id }}" @selected(old('lawyer_id') == $lawyer->id)>{{ $lawyer->name }}</option>@endforeach</select></div>
            <div><label class="block text-sm">Opened At</label><input type="datetime-local" name="opened_at" value="{{ old('opened_at') }}" class="w-full rounded border-slate-300"></div>
            <div><label class="block text-sm">Closed At</label><input type="datetime-local" name="closed_at" value="{{ old('closed_at') }}" class="w-full rounded border-slate-300"></div>
            <div class="md:col-span-2 flex gap-3"><button class="px-4 py-2 rounded bg-blue-700 text-white">Save</button><a href="{{ route('legal-cases.index') }}" class="px-4 py-2 rounded border">Cancel</a></div>
        </form>
    </div></div>
</x-app-layout>
