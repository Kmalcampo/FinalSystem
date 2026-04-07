<?php

namespace App\Http\Controllers;

use App\Models\CaseNote;
use App\Models\LegalCase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CaseNoteController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $this->authorizePermission('case-notes.view');

        $caseNotes = CaseNote::with(['legalCase', 'author'])
            ->whereHas('legalCase', function ($query) {
                $query->visibleTo(Auth::user());
            })
            ->latest()
            ->paginate(10);

        return view('case-notes.index', compact('caseNotes'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->authorizePermission('case-notes.create');

        $cases = LegalCase::visibleTo(Auth::user())->orderBy('case_number')->get();

        return view('case-notes.create', compact('cases'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->authorizePermission('case-notes.create');

        $validated = $request->validate([
            'case_id' => ['required', 'exists:cases,id'],
            'content' => ['required', 'string'],
            'is_confidential' => ['nullable', 'boolean'],
        ]);

        $this->ensureCaseVisible((int) $validated['case_id']);

        $validated['author_id'] = Auth::id();
        $validated['is_confidential'] = $request->boolean('is_confidential');

        CaseNote::create($validated);

        return redirect()->route('case-notes.index')->with('success', 'Case note created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\CaseNote  $caseNote
     * @return \Illuminate\Http\Response
     */
    public function show(CaseNote $caseNote)
    {
        $this->authorizePermission('case-notes.view');
        $this->ensureNoteVisible($caseNote);

        $caseNote->load(['legalCase', 'author']);

        return view('case-notes.show', compact('caseNote'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\CaseNote  $caseNote
     * @return \Illuminate\Http\Response
     */
    public function edit(CaseNote $caseNote)
    {
        $this->authorizePermission('case-notes.update');
        $this->ensureNoteVisible($caseNote);

        $cases = LegalCase::visibleTo(Auth::user())->orderBy('case_number')->get();

        return view('case-notes.edit', compact('caseNote', 'cases'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\CaseNote  $caseNote
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, CaseNote $caseNote)
    {
        $this->authorizePermission('case-notes.update');
        $this->ensureNoteVisible($caseNote);

        $validated = $request->validate([
            'case_id' => ['required', 'exists:cases,id'],
            'content' => ['required', 'string'],
            'is_confidential' => ['nullable', 'boolean'],
        ]);

        $this->ensureCaseVisible((int) $validated['case_id']);

        $validated['is_confidential'] = $request->boolean('is_confidential');

        $caseNote->update($validated);

        return redirect()->route('case-notes.index')->with('success', 'Case note updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\CaseNote  $caseNote
     * @return \Illuminate\Http\Response
     */
    public function destroy(CaseNote $caseNote)
    {
        $this->authorizePermission('case-notes.delete');
        $this->ensureNoteVisible($caseNote);

        $caseNote->delete();

        return redirect()->route('case-notes.index')->with('success', 'Case note deleted successfully.');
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

    private function ensureNoteVisible(CaseNote $caseNote): void
    {
        $visible = CaseNote::query()
            ->whereKey($caseNote->id)
            ->whereHas('legalCase', function ($query) {
                $query->visibleTo(Auth::user());
            })
            ->exists();

        abort_unless($visible, 403);
    }
}
