<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\LegalCase;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InvoiceController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $this->authorizePermission('invoices.view');

        $invoices = Invoice::with(['legalCase', 'client'])
            ->whereHas('legalCase', function ($query) {
                $query->visibleTo(Auth::user());
            })
            ->latest()
            ->paginate(10);

        return view('invoices.index', compact('invoices'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->authorizePermission('invoices.create');

        $cases = LegalCase::visibleTo(Auth::user())->orderBy('case_number')->get();
        $clients = User::whereHas('roles', function ($query) {
            $query->where('slug', 'client');
        })->orderBy('name')->get();

        return view('invoices.create', compact('cases', 'clients'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->authorizePermission('invoices.create');

        $validated = $request->validate([
            'case_id' => ['required', 'exists:cases,id'],
            'client_id' => ['required', 'exists:users,id'],
            'amount' => ['required', 'numeric', 'min:0'],
            'hours_billed' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'string', 'max:100'],
            'issued_at' => ['nullable', 'date'],
            'due_date' => ['nullable', 'date'],
        ]);

        $this->ensureCaseVisible((int) $validated['case_id']);

        Invoice::create($validated);

        return redirect()->route('invoices.index')->with('success', 'Invoice created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Invoice  $invoice
     * @return \Illuminate\Http\Response
     */
    public function show(Invoice $invoice)
    {
        $this->authorizePermission('invoices.view');
        $this->ensureInvoiceVisible($invoice);

        $invoice->load(['legalCase', 'client']);

        return view('invoices.show', compact('invoice'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Invoice  $invoice
     * @return \Illuminate\Http\Response
     */
    public function edit(Invoice $invoice)
    {
        $this->authorizePermission('invoices.update');
        $this->ensureInvoiceVisible($invoice);

        $cases = LegalCase::visibleTo(Auth::user())->orderBy('case_number')->get();
        $clients = User::whereHas('roles', function ($query) {
            $query->where('slug', 'client');
        })->orderBy('name')->get();

        return view('invoices.edit', compact('invoice', 'cases', 'clients'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Invoice  $invoice
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Invoice $invoice)
    {
        $this->authorizePermission('invoices.update');
        $this->ensureInvoiceVisible($invoice);

        $validated = $request->validate([
            'case_id' => ['required', 'exists:cases,id'],
            'client_id' => ['required', 'exists:users,id'],
            'amount' => ['required', 'numeric', 'min:0'],
            'hours_billed' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'string', 'max:100'],
            'issued_at' => ['nullable', 'date'],
            'due_date' => ['nullable', 'date'],
        ]);

        $this->ensureCaseVisible((int) $validated['case_id']);

        $invoice->update($validated);

        return redirect()->route('invoices.index')->with('success', 'Invoice updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Invoice  $invoice
     * @return \Illuminate\Http\Response
     */
    public function destroy(Invoice $invoice)
    {
        $this->authorizePermission('invoices.delete');
        $this->ensureInvoiceVisible($invoice);

        $invoice->delete();

        return redirect()->route('invoices.index')->with('success', 'Invoice deleted successfully.');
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

    private function ensureInvoiceVisible(Invoice $invoice): void
    {
        $visible = Invoice::query()
            ->whereKey($invoice->id)
            ->whereHas('legalCase', function ($query) {
                $query->visibleTo(Auth::user());
            })
            ->exists();

        abort_unless($visible, 403);
    }
}
