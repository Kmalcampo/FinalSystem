<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Case</h2></x-slot>
    <div class="py-8"><div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        @include('partials.alerts')
        <form method="POST" action="{{ route('legal-cases.update', $legalCase) }}" class="bg-white p-6 rounded shadow-sm grid md:grid-cols-2 gap-4">
            @csrf
            @method('PUT')
            <div><label class="block text-sm">Case Number</label><input name="case_number" value="{{ old('case_number', $legalCase->case_number) }}" class="w-full rounded border-slate-300"></div>
            <div><label class="block text-sm">Status</label><input name="status" value="{{ old('status', $legalCase->status) }}" class="w-full rounded border-slate-300"></div>
            <div class="md:col-span-2"><label class="block text-sm">Title</label><input name="title" value="{{ old('title', $legalCase->title) }}" class="w-full rounded border-slate-300"></div>
            <div><label class="block text-sm">Case Type</label><input name="case_type" value="{{ old('case_type', $legalCase->case_type) }}" class="w-full rounded border-slate-300"></div>
            <div><label class="block text-sm">Client</label><select name="client_id" class="w-full rounded border-slate-300">@foreach($clients as $client)<option value="{{ $client->id }}" @selected(old('client_id', $legalCase->client_id) == $client->id)>{{ $client->name }}</option>@endforeach</select></div>
            <div><label class="block text-sm">Lawyer</label><select name="lawyer_id" class="w-full rounded border-slate-300"><option value="">None</option>@foreach($lawyers as $lawyer)<option value="{{ $lawyer->id }}" @selected(old('lawyer_id', $legalCase->lawyer_id) == $lawyer->id)>{{ $lawyer->name }}</option>@endforeach</select></div>
            <div><label class="block text-sm">Opened At</label><input type="datetime-local" name="opened_at" value="{{ old('opened_at', optional($legalCase->opened_at)->format('Y-m-d\TH:i')) }}" class="w-full rounded border-slate-300"></div>
            <div><label class="block text-sm">Closed At</label><input type="datetime-local" name="closed_at" value="{{ old('closed_at', optional($legalCase->closed_at)->format('Y-m-d\TH:i')) }}" class="w-full rounded border-slate-300"></div>
            <div class="md:col-span-2 flex gap-3"><button class="px-4 py-2 rounded bg-blue-700 text-white">Update</button><a href="{{ route('legal-cases.index') }}" class="px-4 py-2 rounded border">Cancel</a></div>
        </form>
    </div></div>
</x-app-layout>
