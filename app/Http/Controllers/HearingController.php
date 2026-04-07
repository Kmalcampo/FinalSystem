<?php

namespace App\Http\Controllers;

use App\Models\Hearing;
use App\Models\LegalCase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HearingController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $this->authorizePermission('hearings.view');

        $hearings = Hearing::with('legalCase')
            ->whereHas('legalCase', function ($query) {
                $query->visibleTo(Auth::user());
            })
            ->latest('scheduled_date')
            ->paginate(10);

        return view('hearings.index', compact('hearings'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->authorizePermission('hearings.create');

        $cases = LegalCase::visibleTo(Auth::user())->orderBy('case_number')->get();

        return view('hearings.create', compact('cases'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->authorizePermission('hearings.create');

        $validated = $request->validate([
            'case_id' => ['required', 'exists:cases,id'],
            'scheduled_date' => ['required', 'date'],
            'location' => ['required', 'string', 'max:255'],
            'hearing_type' => ['required', 'string', 'max:255'],
            'outcome' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'string', 'max:100'],
        ]);

        $this->ensureCaseVisible((int) $validated['case_id']);

        Hearing::create($validated);

        return redirect()->route('hearings.index')->with('success', 'Hearing created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Hearing  $hearing
     * @return \Illuminate\Http\Response
     */
    public function show(Hearing $hearing)
    {
        $this->authorizePermission('hearings.view');
        $this->ensureHearingVisible($hearing);

        $hearing->load('legalCase');

        return view('hearings.show', compact('hearing'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Hearing  $hearing
     * @return \Illuminate\Http\Response
     */
    public function edit(Hearing $hearing)
    {
        $this->authorizePermission('hearings.update');
        $this->ensureHearingVisible($hearing);

        $cases = LegalCase::visibleTo(Auth::user())->orderBy('case_number')->get();

        return view('hearings.edit', compact('hearing', 'cases'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Hearing  $hearing
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Hearing $hearing)
    {
        $this->authorizePermission('hearings.update');
        $this->ensureHearingVisible($hearing);

        $validated = $request->validate([
            'case_id' => ['required', 'exists:cases,id'],
            'scheduled_date' => ['required', 'date'],
            'location' => ['required', 'string', 'max:255'],
            'hearing_type' => ['required', 'string', 'max:255'],
            'outcome' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'string', 'max:100'],
        ]);

        $this->ensureCaseVisible((int) $validated['case_id']);

        $hearing->update($validated);

        return redirect()->route('hearings.index')->with('success', 'Hearing updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Hearing  $hearing
     * @return \Illuminate\Http\Response
     */
    public function destroy(Hearing $hearing)
    {
        $this->authorizePermission('hearings.delete');
        $this->ensureHearingVisible($hearing);

        $hearing->delete();

        return redirect()->route('hearings.index')->with('success', 'Hearing deleted successfully.');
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

    private function ensureHearingVisible(Hearing $hearing): void
    {
        $visible = Hearing::query()
            ->whereKey($hearing->id)
            ->whereHas('legalCase', function ($query) {
                $query->visibleTo(Auth::user());
            })
            ->exists();

        abort_unless($visible, 403);
    }
}
