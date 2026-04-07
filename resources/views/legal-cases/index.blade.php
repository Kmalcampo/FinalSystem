<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Cases</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @include('partials.alerts')

            <div class="mb-4 flex justify-end">
                @if (auth()->user()->hasPermission('cases.create'))
                    <a href="{{ route('legal-cases.create') }}" class="px-4 py-2 rounded bg-blue-700 text-white">Add Case</a>
                @endif
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-slate-100">
                        <tr>
                            <th class="p-3 text-left">Case #</th>
                            <th class="p-3 text-left">Title</th>
                            <th class="p-3 text-left">Type</th>
                            <th class="p-3 text-left">Status</th>
                            <th class="p-3 text-left">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($cases as $case)
                            <tr class="border-t">
                                <td class="p-3">{{ $case->case_number }}</td>
                                <td class="p-3">{{ $case->title }}</td>
                                <td class="p-3">{{ $case->case_type }}</td>
                                <td class="p-3">{{ $case->status }}</td>
                                <td class="p-3 flex gap-2">
                                    <a class="text-blue-700" href="{{ route('legal-cases.show', $case) }}">View</a>
                                    @if (auth()->user()->hasPermission('cases.update'))
                                        <a class="text-amber-700" href="{{ route('legal-cases.edit', $case) }}">Edit</a>
                                    @endif
                                    @if (auth()->user()->hasPermission('cases.delete'))
                                        <form method="POST" action="{{ route('legal-cases.destroy', $case) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button class="text-red-700" onclick="return confirm('Delete this case?')">Delete</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="p-4 text-center text-slate-500">No cases found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $cases->links() }}</div>
        </div>
    </div>
</x-app-layout>
