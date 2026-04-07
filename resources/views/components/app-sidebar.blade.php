<aside
    class="fixed inset-y-0 left-0 z-50 w-64 transform border-r border-slate-200 bg-white transition-transform duration-200 ease-in-out md:translate-x-0"
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full md:translate-x-0'"
>
    <div class="flex h-full flex-col">
        <div class="flex items-center justify-between border-b border-slate-200 px-4 py-4">
            <a href="{{ route('dashboard') }}" class="text-lg font-bold text-slate-900">LCMS</a>
            <button type="button" class="rounded p-2 text-slate-500 md:hidden" @click="sidebarOpen = false">Close</button>
        </div>

        <div class="px-4 py-3 text-xs font-medium uppercase tracking-wide text-slate-500">
            Role: {{ auth()->user()->roles->pluck('name')->join(', ') ?: 'Unassigned' }}
        </div>

        <nav class="flex-1 space-y-1 overflow-y-auto px-3 pb-4 text-sm">
            <a href="{{ route('dashboard') }}" class="block rounded-md px-3 py-2 font-medium {{ request()->routeIs('dashboard') ? 'bg-slate-900 text-white' : 'text-slate-700 hover:bg-slate-100' }}">Dashboard</a>

            @if (auth()->user()->hasPermission('cases.view'))
                <a href="{{ route('legal-cases.index') }}" class="block rounded-md px-3 py-2 font-medium {{ request()->routeIs('legal-cases.*') ? 'bg-slate-900 text-white' : 'text-slate-700 hover:bg-slate-100' }}">Cases</a>
            @endif

            @if (auth()->user()->hasPermission('documents.view'))
                <a href="{{ route('documents.index') }}" class="block rounded-md px-3 py-2 font-medium {{ request()->routeIs('documents.*') ? 'bg-slate-900 text-white' : 'text-slate-700 hover:bg-slate-100' }}">Documents</a>
            @endif

            @if (auth()->user()->hasPermission('hearings.view'))
                <a href="{{ route('hearings.index') }}" class="block rounded-md px-3 py-2 font-medium {{ request()->routeIs('hearings.*') ? 'bg-slate-900 text-white' : 'text-slate-700 hover:bg-slate-100' }}">Hearings</a>
            @endif

            @if (auth()->user()->hasPermission('invoices.view'))
                <a href="{{ route('invoices.index') }}" class="block rounded-md px-3 py-2 font-medium {{ request()->routeIs('invoices.*') ? 'bg-slate-900 text-white' : 'text-slate-700 hover:bg-slate-100' }}">Invoices</a>
            @endif

            @if (auth()->user()->hasPermission('case-notes.view'))
                <a href="{{ route('case-notes.index') }}" class="block rounded-md px-3 py-2 font-medium {{ request()->routeIs('case-notes.*') ? 'bg-slate-900 text-white' : 'text-slate-700 hover:bg-slate-100' }}">Case Notes</a>
            @endif

            @if (auth()->user()->hasPermission('case-assignments.view'))
                <a href="{{ route('case-assignments.index') }}" class="block rounded-md px-3 py-2 font-medium {{ request()->routeIs('case-assignments.*') ? 'bg-slate-900 text-white' : 'text-slate-700 hover:bg-slate-100' }}">Assignments</a>
            @endif

            @if (auth()->user()->hasPermission('rbac.manage'))
                <div class="mt-3 border-t border-slate-200 pt-3">
                    <p class="px-3 pb-2 text-xs font-semibold uppercase tracking-wide text-slate-500">RBAC</p>
                    <a href="{{ route('roles.index') }}" class="block rounded-md px-3 py-2 font-medium {{ request()->routeIs('roles.*') ? 'bg-slate-900 text-white' : 'text-slate-700 hover:bg-slate-100' }}">Roles</a>
                    <a href="{{ route('permissions.index') }}" class="block rounded-md px-3 py-2 font-medium {{ request()->routeIs('permissions.*') ? 'bg-slate-900 text-white' : 'text-slate-700 hover:bg-slate-100' }}">Permissions</a>
                    <a href="{{ route('user-roles.index') }}" class="block rounded-md px-3 py-2 font-medium {{ request()->routeIs('user-roles.*') ? 'bg-slate-900 text-white' : 'text-slate-700 hover:bg-slate-100' }}">User Roles</a>
                </div>
            @endif
        </nav>

        <div class="border-t border-slate-200 p-3">
            <a href="{{ route('profile.edit') }}" class="mb-2 block rounded-md bg-slate-100 px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-200">
                {{ auth()->user()->name }}
                <span class="block text-xs font-normal text-slate-500">Open Profile</span>
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="w-full rounded-md bg-slate-900 px-3 py-2 text-sm font-medium text-white hover:bg-slate-700">Logout</button>
            </form>
        </div>
    </div>
</aside>
