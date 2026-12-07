<?php

namespace App\Http\Controllers;

use App\Enums\DocumentCategory;
use App\Http\Requests\StoreDocumentRequest;
use App\Models\Document;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentController extends Controller
{
    /**
     * List shared documents with title search and category filtering.
     */
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Document::class);

        $search = $request->string('search')->trim()->toString();
        $category = $request->string('category')->toString();

        $query = Document::query()->with('uploader.department');

        if ($search !== '') {
            $query->where('title', 'like', "%{$search}%");
        }

        if (DocumentCategory::tryFrom($category)) {
            $query->where('category', $category);
        }

        $documents = $query
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('documents.index', [
            'documents' => $documents,
            'categories' => DocumentCategory::cases(),
            'filters' => [
                'search' => $search,
                'category' => $category,
            ],
        ]);
    }

    /**
     * Show the document upload form.
     */
    public function create(): View
    {
        Gate::authorize('create', Document::class);

        return view('documents.create', [
            'categories' => DocumentCategory::cases(),
        ]);
    }

    /**
     * Validate and store an uploaded document in private local storage.
     */
    public function store(StoreDocumentRequest $request): RedirectResponse
    {
        $file = $request->file('file');
        $extension = strtolower($file->getClientOriginalExtension() ?: $file->extension());
        $storedPath = $file->storeAs('documents', Str::uuid()->toString().'.'.$extension, 'local');

        $document = $request->user()->documents()->create([
            'title' => $request->validated('title'),
            'description' => $request->validated('description'),
            'category' => $request->validated('category'),
            'original_filename' => basename($file->getClientOriginalName()),
            'file_path' => $storedPath,
            'mime_type' => $file->getMimeType(),
            'file_size' => $file->getSize(),
        ]);

        return redirect()
            ->route('documents.show', $document)
            ->with('status', 'Document uploaded successfully.');
    }

    /**
     * Display metadata for a single shared document.
     */
    public function show(Document $document): View
    {
        Gate::authorize('view', $document);

        return view('documents.show', [
            'document' => $document->load('uploader.department'),
        ]);
    }

    /**
     * Stream a privately stored document through an authorised route.
     */
    public function download(Document $document): StreamedResponse
    {
        Gate::authorize('download', $document);

        if (! Storage::disk('local')->exists($document->file_path)) {
            abort(404, 'The requested document file could not be found.');
        }

        return Storage::disk('local')->download(
            $document->file_path,
            $document->original_filename
        );
    }

    /**
     * Delete a document record and its stored file.
     */
    public function destroy(Request $request, Document $document): RedirectResponse
    {
        Gate::authorize('delete', $document);

        if (Storage::disk('local')->exists($document->file_path)) {
            Storage::disk('local')->delete($document->file_path);
        }

        $document->delete();

        $redirectTo = $request->input('redirect_to') === 'admin'
            ? route('admin.documents.index')
            : route('documents.index');

        return redirect($redirectTo)->with('status', 'Document deleted successfully.');
    }
}
