<?php

namespace App\Http\Controllers;

use App\Models\CaseAssignment;
use App\Models\LegalCase;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CaseAssignmentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $this->authorizePermission('case-assignments.view');

        $caseAssignments = CaseAssignment::with(['legalCase', 'user'])
            ->whereHas('legalCase', function ($query) {
                $query->visibleTo(Auth::user());
            })
            ->latest()
            ->paginate(10);

        return view('case-assignments.index', compact('caseAssignments'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->authorizePermission('case-assignments.create');

        $cases = LegalCase::visibleTo(Auth::user())->orderBy('case_number')->get();
        $users = User::orderBy('name')->get();

        return view('case-assignments.create', compact('cases', 'users'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->authorizePermission('case-assignments.create');

        $validated = $request->validate([
            'case_id' => ['required', 'exists:cases,id'],
            'user_id' => ['required', 'exists:users,id'],
            'assigned_role' => ['required', 'string', 'max:255'],
            'assigned_at' => ['nullable', 'date'],
        ]);

        $this->ensureCaseVisible((int) $validated['case_id']);

        CaseAssignment::create($validated);

        return redirect()->route('case-assignments.index')->with('success', 'Case assignment created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\CaseAssignment  $caseAssignment
     * @return \Illuminate\Http\Response
     */
    public function show(CaseAssignment $caseAssignment)
    {
        $this->authorizePermission('case-assignments.view');
        $this->ensureAssignmentVisible($caseAssignment);

        $caseAssignment->load(['legalCase', 'user']);

        return view('case-assignments.show', compact('caseAssignment'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\CaseAssignment  $caseAssignment
     * @return \Illuminate\Http\Response
     */
    public function edit(CaseAssignment $caseAssignment)
    {
        $this->authorizePermission('case-assignments.update');
        $this->ensureAssignmentVisible($caseAssignment);

        $cases = LegalCase::visibleTo(Auth::user())->orderBy('case_number')->get();
        $users = User::orderBy('name')->get();

        return view('case-assignments.edit', compact('caseAssignment', 'cases', 'users'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\CaseAssignment  $caseAssignment
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, CaseAssignment $caseAssignment)
    {
        $this->authorizePermission('case-assignments.update');
        $this->ensureAssignmentVisible($caseAssignment);

        $validated = $request->validate([
            'case_id' => ['required', 'exists:cases,id'],
            'user_id' => ['required', 'exists:users,id'],
            'assigned_role' => ['required', 'string', 'max:255'],
            'assigned_at' => ['nullable', 'date'],
        ]);

        $this->ensureCaseVisible((int) $validated['case_id']);

        $caseAssignment->update($validated);

        return redirect()->route('case-assignments.index')->with('success', 'Case assignment updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\CaseAssignment  $caseAssignment
     * @return \Illuminate\Http\Response
     */
    public function destroy(CaseAssignment $caseAssignment)
    {
        $this->authorizePermission('case-assignments.delete');
        $this->ensureAssignmentVisible($caseAssignment);

        $caseAssignment->delete();

        return redirect()->route('case-assignments.index')->with('success', 'Case assignment deleted successfully.');
    }

    private function authorizePermission(string $permission): void
    {
        abort_unless(Auth::user()->hasPermission($permission), 403);
    }

    private function ensureCaseVisible(int $caseId): void
    {
        $visible = LegalCase::query()->visibleTo(Auth::user())->whereKey($caseId)->exists();

        abort_unless($visible, 403);
    }

    private function ensureAssignmentVisible(CaseAssignment $caseAssignment): void
    {
        $visible = CaseAssignment::query()
            ->whereKey($caseAssignment->id)
            ->whereHas('legalCase', function ($query) {
                $query->visibleTo(Auth::user());
            })
            ->exists();

        abort_unless($visible, 403);
    }
}
