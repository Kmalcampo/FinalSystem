<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('LCMS Dashboard') }}
        </h2>
    </x-slot>

    @include('partials.alerts')

    <section class="space-y-6">
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Signed in as {{ $primaryRoleName }}</p>
            <p class="mt-2 text-slate-700">{{ $roleSummary }}</p>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-xs uppercase tracking-wide text-slate-500">Visible Cases</p>
                <p class="mt-2 text-3xl font-bold text-slate-900">{{ $dashboardStats['visible_cases'] }}</p>
            </div>
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-xs uppercase tracking-wide text-slate-500">Documents</p>
                <p class="mt-2 text-3xl font-bold text-slate-900">{{ $dashboardStats['documents'] }}</p>
            </div>
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-xs uppercase tracking-wide text-slate-500">Upcoming Hearings</p>
                <p class="mt-2 text-3xl font-bold text-slate-900">{{ $dashboardStats['upcoming_hearings'] }}</p>
            </div>
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-xs uppercase tracking-wide text-slate-500">Pending Invoices</p>
                <p class="mt-2 text-3xl font-bold text-slate-900">{{ $dashboardStats['pending_invoices'] }}</p>
            </div>
        </div>

        <div class="grid gap-6 lg:grid-cols-2">
            <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <h3 class="text-lg font-semibold text-slate-900">Role Focus</h3>
                @if ($primaryRoleSlug === 'admin')
                    <ul class="mt-3 list-disc space-y-2 pl-5 text-sm text-slate-700">
                        <li>Review full platform activity and approve critical updates.</li>
                        <li>Manage role and permission mappings in RBAC.</li>
                        <li>Resolve access requests and monitor overall workload.</li>
                    </ul>
                @elseif ($primaryRoleSlug === 'lawyer')
                    <ul class="mt-3 list-disc space-y-2 pl-5 text-sm text-slate-700">
                        <li>Track assigned legal matters and update case status.</li>
                        <li>Coordinate hearings and validate billing progress.</li>
                        <li>Supervise legal documentation and paralegal assignments.</li>
                    </ul>
                @elseif ($primaryRoleSlug === 'paralegal')
                    <ul class="mt-3 list-disc space-y-2 pl-5 text-sm text-slate-700">
                        <li>Prepare and organize case files for assigned matters.</li>
                        <li>Keep hearing schedules and case notes up to date.</li>
                        <li>Support lawyer workflows with timely updates.</li>
                    </ul>
                @elseif ($primaryRoleSlug === 'client')
                    <ul class="mt-3 list-disc space-y-2 pl-5 text-sm text-slate-700">
                        <li>Monitor the status of your cases and schedules.</li>
                        <li>Upload and review legal documents for your matters.</li>
                        <li>Check pending invoices and case progress notes.</li>
                    </ul>
                @elseif ($primaryRoleSlug === 'judge')
                    <ul class="mt-3 list-disc space-y-2 pl-5 text-sm text-slate-700">
                        <li>Review filings and hearing calendar entries.</li>
                        <li>Track case summaries needed for legal decisions.</li>
                        <li>Coordinate hearings with court personnel.</li>
                    </ul>
                @elseif ($primaryRoleSlug === 'court-clerk')
                    <ul class="mt-3 list-disc space-y-2 pl-5 text-sm text-slate-700">
                        <li>Maintain hearing schedules and courtroom logistics.</li>
                        <li>Update official case statuses after court actions.</li>
                        <li>Coordinate assignment and records support activities.</li>
                    </ul>
                @else
                    <p class="mt-3 text-sm text-slate-600">No specific role workflow is assigned yet.</p>
                @endif
            </div>

            <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <h3 class="text-lg font-semibold text-slate-900">Quick Actions</h3>
                <div class="mt-4 grid gap-3 sm:grid-cols-2">
                    @if (auth()->user()->hasPermission('cases.view'))
                        <a href="{{ route('legal-cases.index') }}" class="rounded-md bg-slate-900 px-4 py-2 text-center text-sm font-medium text-white hover:bg-slate-700">Open Cases</a>
                    @endif
                    @if (auth()->user()->hasPermission('documents.view'))
                        <a href="{{ route('documents.index') }}" class="rounded-md border border-slate-300 px-4 py-2 text-center text-sm font-medium text-slate-700 hover:bg-slate-50">Open Documents</a>
                    @endif
                    @if (auth()->user()->hasPermission('hearings.view'))
                        <a href="{{ route('hearings.index') }}" class="rounded-md border border-slate-300 px-4 py-2 text-center text-sm font-medium text-slate-700 hover:bg-slate-50">Open Hearings</a>
                    @endif
                    @if (auth()->user()->hasPermission('invoices.view'))
                        <a href="{{ route('invoices.index') }}" class="rounded-md border border-slate-300 px-4 py-2 text-center text-sm font-medium text-slate-700 hover:bg-slate-50">Open Invoices</a>
                    @endif
                    @if (auth()->user()->hasPermission('case-notes.view'))
                        <a href="{{ route('case-notes.index') }}" class="rounded-md border border-slate-300 px-4 py-2 text-center text-sm font-medium text-slate-700 hover:bg-slate-50">Open Case Notes</a>
                    @endif
                    @if (auth()->user()->hasPermission('case-assignments.view'))
                        <a href="{{ route('case-assignments.index') }}" class="rounded-md border border-slate-300 px-4 py-2 text-center text-sm font-medium text-slate-700 hover:bg-slate-50">Open Assignments</a>
                    @endif
                    @if (auth()->user()->hasPermission('rbac.manage'))
                        <a href="{{ route('roles.index') }}" class="rounded-md bg-emerald-700 px-4 py-2 text-center text-sm font-medium text-white hover:bg-emerald-600">Manage RBAC</a>
                    @endif
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
