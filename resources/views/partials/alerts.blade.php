@if (session('success'))
    <div class="mb-4 p-3 rounded bg-green-100 text-green-700">{{ session('success') }}</div>
@endif
@if (session('error'))
    <div class="mb-4 p-3 rounded bg-red-100 text-red-700">{{ session('error') }}</div>
@endif
@if ($errors->any())
    <div class="mb-4 p-3 rounded bg-red-100 text-red-700">
        <ul class="list-disc pl-5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
