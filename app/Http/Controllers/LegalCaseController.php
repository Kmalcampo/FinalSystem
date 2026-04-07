<?php

namespace App\Http\Controllers;

use App\Models\CaseAssignment;
use App\Models\LegalCase;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LegalCaseController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $this->authorizePermission('cases.view');

        $cases = LegalCase::with(['client', 'lawyer'])
            ->visibleTo(Auth::user())
            ->latest()
            ->paginate(10);

        return view('legal-cases.index', compact('cases'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->authorizePermission('cases.create');

        $clients = User::whereHas('roles', function ($query) {
            $query->where('slug', 'client');
        })->orderBy('name')->get();

        $lawyers = User::whereHas('roles', function ($query) {
            $query->where('slug', 'lawyer');
        })->orderBy('name')->get();

        return view('legal-cases.create', compact('clients', 'lawyers'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->authorizePermission('cases.create');

        $validated = $request->validate([
            'client_id' => ['required', 'exists:users,id'],
            'lawyer_id' => ['nullable', 'exists:users,id'],
            'case_number' => ['required', 'string', 'max:255', 'unique:cases,case_number'],
            'title' => ['required', 'string', 'max:255'],
            'case_type' => ['required', 'string', 'max:255'],
            'status' => ['required', 'string', 'max:100'],
            'opened_at' => ['nullable', 'date'],
            'closed_at' => ['nullable', 'date', 'after_or_equal:opened_at'],
        ]);

        $legalCase = LegalCase::create($validated);

        if (!empty($validated['lawyer_id'])) {
            CaseAssignment::updateOrCreate(
                ['case_id' => $legalCase->id, 'user_id' => $validated['lawyer_id']],
                ['assigned_role' => 'Lawyer', 'assigned_at' => now()]
            );
        }

        return redirect()->route('legal-cases.index')->with('success', 'Case created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\LegalCase  $legalCase
     * @return \Illuminate\Http\Response
     */
    public function show(LegalCase $legalCase)
    {
        $this->authorizePermission('cases.view');
        $this->ensureVisible($legalCase);

        $legalCase->load(['client', 'lawyer', 'documents', 'hearings', 'invoices', 'notes.author', 'assignments.user']);

        return view('legal-cases.show', compact('legalCase'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\LegalCase  $legalCase
     * @return \Illuminate\Http\Response
     */
    public function edit(LegalCase $legalCase)
    {
        $this->authorizePermission('cases.update');
        $this->ensureVisible($legalCase);

        $clients = User::whereHas('roles', function ($query) {
            $query->where('slug', 'client');
        })->orderBy('name')->get();

        $lawyers = User::whereHas('roles', function ($query) {
            $query->where('slug', 'lawyer');
        })->orderBy('name')->get();

        return view('legal-cases.edit', compact('legalCase', 'clients', 'lawyers'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\LegalCase  $legalCase
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, LegalCase $legalCase)
    {
        $this->authorizePermission('cases.update');
        $this->ensureVisible($legalCase);

        $validated = $request->validate([
            'client_id' => ['required', 'exists:users,id'],
            'lawyer_id' => ['nullable', 'exists:users,id'],
            'case_number' => ['required', 'string', 'max:255', 'unique:cases,case_number,' . $legalCase->id],
            'title' => ['required', 'string', 'max:255'],
            'case_type' => ['required', 'string', 'max:255'],
            'status' => ['required', 'string', 'max:100'],
            'opened_at' => ['nullable', 'date'],
            'closed_at' => ['nullable', 'date', 'after_or_equal:opened_at'],
        ]);

        $legalCase->update($validated);

        if (!empty($validated['lawyer_id'])) {
            CaseAssignment::updateOrCreate(
                ['case_id' => $legalCase->id, 'user_id' => $validated['lawyer_id']],
                ['assigned_role' => 'Lawyer', 'assigned_at' => now()]
            );
        }

        return redirect()->route('legal-cases.index')->with('success', 'Case updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\LegalCase  $legalCase
     * @return \Illuminate\Http\Response
     */
    public function destroy(LegalCase $legalCase)
    {
        $this->authorizePermission('cases.delete');
        $this->ensureVisible($legalCase);

        $legalCase->delete();

        return redirect()->route('legal-cases.index')->with('success', 'Case deleted successfully.');
    }

    private function authorizePermission(string $permission): void
    {
        abort_unless(Auth::user()->hasPermission($permission), 403);
    }

    private function ensureVisible(LegalCase $legalCase): void
    {
        $visible = LegalCase::query()
            ->visibleTo(Auth::user())
            ->whereKey($legalCase->id)
            ->exists();

        abort_unless($visible, 403);
    }
}
