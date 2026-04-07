<nav x-data="{ open: false }" class="bg-white border-b border-gray-200 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">
            <div class="flex items-center gap-6">
                <a href="{{ route('home') }}" class="font-bold text-xl text-slate-800">LCMS</a>

                <div class="hidden md:flex items-center gap-4 text-sm font-medium">
                    <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'text-blue-700' : 'text-slate-600 hover:text-blue-700' }}">Home</a>
                    @auth
                        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'text-blue-700' : 'text-slate-600 hover:text-blue-700' }}">Dashboard</a>
                        <a href="{{ route('legal-cases.index') }}" class="{{ request()->routeIs('legal-cases.*') ? 'text-blue-700' : 'text-slate-600 hover:text-blue-700' }}">Cases</a>
                        <a href="{{ route('documents.index') }}" class="{{ request()->routeIs('documents.*') ? 'text-blue-700' : 'text-slate-600 hover:text-blue-700' }}">Documents</a>
                        <a href="{{ route('hearings.index') }}" class="{{ request()->routeIs('hearings.*') ? 'text-blue-700' : 'text-slate-600 hover:text-blue-700' }}">Hearings</a>
                        <a href="{{ route('invoices.index') }}" class="{{ request()->routeIs('invoices.*') ? 'text-blue-700' : 'text-slate-600 hover:text-blue-700' }}">Invoices</a>
                        <a href="{{ route('case-notes.index') }}" class="{{ request()->routeIs('case-notes.*') ? 'text-blue-700' : 'text-slate-600 hover:text-blue-700' }}">Case Notes</a>
                        <a href="{{ route('case-assignments.index') }}" class="{{ request()->routeIs('case-assignments.*') ? 'text-blue-700' : 'text-slate-600 hover:text-blue-700' }}">Assignments</a>
                        @if (auth()->user()->hasPermission('rbac.manage'))
                            <a href="{{ route('roles.index') }}" class="{{ request()->routeIs('roles.*') || request()->routeIs('permissions.*') || request()->routeIs('user-roles.*') ? 'text-blue-700' : 'text-slate-600 hover:text-blue-700' }}">RBAC</a>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="{{ request()->routeIs('login') ? 'text-blue-700' : 'text-slate-600 hover:text-blue-700' }}">Login</a>
                        <a href="{{ route('register') }}" class="{{ request()->routeIs('register') ? 'text-blue-700' : 'text-slate-600 hover:text-blue-700' }}">Register</a>
                    @endauth
                </div>
            </div>

            <div class="hidden md:flex items-center gap-3 text-sm text-slate-700">
                @auth
                    <a href="{{ route('profile.edit') }}" class="hover:text-blue-700">{{ auth()->user()->name }}</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="px-3 py-2 bg-slate-900 text-white rounded hover:bg-slate-700">Logout</button>
                    </form>
                @endauth
            </div>

            <button class="md:hidden p-2 text-slate-600" @click="open = !open">
                <span x-show="!open">Menu</span>
                <span x-show="open">Close</span>
            </button>
        </div>
    </div>

    <div class="md:hidden border-t border-gray-200" x-show="open" x-transition>
        <div class="px-4 py-3 space-y-2 text-sm">
            <a href="{{ route('home') }}" class="block {{ request()->routeIs('home') ? 'text-blue-700' : 'text-slate-600' }}">Home</a>
            @auth
                <a href="{{ route('dashboard') }}" class="block {{ request()->routeIs('dashboard') ? 'text-blue-700' : 'text-slate-600' }}">Dashboard</a>
                <a href="{{ route('legal-cases.index') }}" class="block {{ request()->routeIs('legal-cases.*') ? 'text-blue-700' : 'text-slate-600' }}">Cases</a>
                <a href="{{ route('documents.index') }}" class="block {{ request()->routeIs('documents.*') ? 'text-blue-700' : 'text-slate-600' }}">Documents</a>
                <a href="{{ route('hearings.index') }}" class="block {{ request()->routeIs('hearings.*') ? 'text-blue-700' : 'text-slate-600' }}">Hearings</a>
                <a href="{{ route('invoices.index') }}" class="block {{ request()->routeIs('invoices.*') ? 'text-blue-700' : 'text-slate-600' }}">Invoices</a>
                <a href="{{ route('case-notes.index') }}" class="block {{ request()->routeIs('case-notes.*') ? 'text-blue-700' : 'text-slate-600' }}">Case Notes</a>
                <a href="{{ route('case-assignments.index') }}" class="block {{ request()->routeIs('case-assignments.*') ? 'text-blue-700' : 'text-slate-600' }}">Assignments</a>
                @if (auth()->user()->hasPermission('rbac.manage'))
                    <a href="{{ route('roles.index') }}" class="block {{ request()->routeIs('roles.*') || request()->routeIs('permissions.*') || request()->routeIs('user-roles.*') ? 'text-blue-700' : 'text-slate-600' }}">RBAC</a>
                @endif
                <a href="{{ route('profile.edit') }}" class="block {{ request()->routeIs('profile.edit') ? 'text-blue-700' : 'text-slate-600' }}">Profile</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="w-full text-left text-slate-600">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="block {{ request()->routeIs('login') ? 'text-blue-700' : 'text-slate-600' }}">Login</a>
                <a href="{{ route('register') }}" class="block {{ request()->routeIs('register') ? 'text-blue-700' : 'text-slate-600' }}">Register</a>
            @endauth
        </div>
    </div>
</nav>
