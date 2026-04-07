<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Assign Roles to Users</h2></x-slot>
    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @include('partials.alerts')
            <div class="mb-4 flex flex-wrap gap-3">
                <a href="{{ route('roles.index') }}" class="px-4 py-2 rounded border">Roles</a>
                <a href="{{ route('permissions.index') }}" class="px-4 py-2 rounded border">Permissions</a>
            </div>
            <div class="bg-white shadow-sm sm:rounded-lg overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-slate-100">
                        <tr>
                            <th class="p-3 text-left">User</th>
                            <th class="p-3 text-left">Email</th>
                            <th class="p-3 text-left">Roles</th>
                            <th class="p-3 text-left">Save</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $user)
                            <tr class="border-t">
                                <td class="p-3">{{ $user->name }}</td>
                                <td class="p-3">{{ $user->email }}</td>
                                <td class="p-3">
                                    <form method="POST" action="{{ route('user-roles.update', $user) }}" class="flex flex-wrap gap-3 items-center">
                                        @csrf
                                        @method('PUT')
                                        @foreach ($roles as $role)
                                            <label class="inline-flex items-center gap-1">
                                                <input type="checkbox" name="roles[]" value="{{ $role->id }}" @checked($user->roles->contains($role->id))>
                                                <span>{{ $role->name }}</span>
                                            </label>
                                        @endforeach
                                </td>
                                <td class="p-3">
                                        <button class="px-3 py-2 rounded bg-blue-700 text-white">Update</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="p-4 text-center text-slate-500">No users found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $users->links() }}</div>
        </div>
    </div>
</x-app-layout>
