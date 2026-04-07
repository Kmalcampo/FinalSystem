<?php

namespace App\Http\Controllers;

use App\Models\Document as DocumentModel;
use App\Models\LegalCase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DocumentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $this->authorizePermission('documents.view');

        $documents = DocumentModel::with(['legalCase', 'uploader'])
            ->whereHas('legalCase', function ($query) {
                $query->visibleTo(Auth::user());
            })
            ->latest()
            ->paginate(10);

        return view('documents.index', compact('documents'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->authorizePermission('documents.create');

        $cases = LegalCase::visibleTo(Auth::user())->orderBy('case_number')->get();

        return view('documents.create', compact('cases'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->authorizePermission('documents.create');

        $validated = $request->validate([
            'case_id' => ['required', 'exists:cases,id'],
            'title' => ['required', 'string', 'max:255'],
            'file_path' => ['required', 'string', 'max:255'],
            'doc_type' => ['required', 'string', 'max:255'],
            'version' => ['required', 'integer', 'min:1'],
            'uploaded_at' => ['nullable', 'date'],
        ]);

        $this->ensureCaseVisible((int) $validated['case_id']);

        $validated['uploaded_by'] = Auth::id();

        DocumentModel::create($validated);

        return redirect()->route('documents.index')->with('success', 'Document created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Document  $document
     * @return \Illuminate\Http\Response
     */
    public function show(DocumentModel $document)
    {
        $this->authorizePermission('documents.view');
        $this->ensureDocumentVisible($document);

        $document->load(['legalCase', 'uploader']);

        return view('documents.show', compact('document'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Document  $document
     * @return \Illuminate\Http\Response
     */
    public function edit(DocumentModel $document)
    {
        $this->authorizePermission('documents.update');
        $this->ensureDocumentVisible($document);

        $cases = LegalCase::visibleTo(Auth::user())->orderBy('case_number')->get();

        return view('documents.edit', compact('document', 'cases'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Document  $document
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, DocumentModel $document)
    {
        $this->authorizePermission('documents.update');
        $this->ensureDocumentVisible($document);

        $validated = $request->validate([
            'case_id' => ['required', 'exists:cases,id'],
            'title' => ['required', 'string', 'max:255'],
            'file_path' => ['required', 'string', 'max:255'],
            'doc_type' => ['required', 'string', 'max:255'],
            'version' => ['required', 'integer', 'min:1'],
            'uploaded_at' => ['nullable', 'date'],
        ]);

        $this->ensureCaseVisible((int) $validated['case_id']);

        $document->update($validated);

        return redirect()->route('documents.index')->with('success', 'Document updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Document  $document
     * @return \Illuminate\Http\Response
     */
    public function destroy(DocumentModel $document)
    {
        $this->authorizePermission('documents.delete');
        $this->ensureDocumentVisible($document);

        $document->delete();

        return redirect()->route('documents.index')->with('success', 'Document deleted successfully.');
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

    private function ensureDocumentVisible(DocumentModel $document): void
    {
        $visible = DocumentModel::query()
            ->whereKey($document->id)
            ->whereHas('legalCase', function ($query) {
                $query->visibleTo(Auth::user());
            })
            ->exists();

        abort_unless($visible, 403);
    }
}
