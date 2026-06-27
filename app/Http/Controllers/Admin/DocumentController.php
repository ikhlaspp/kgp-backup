<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\InteractsWithResource;
use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Models\DocumentCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

/**
 * Class DocumentController
 *
 * Manages document resource within the admin panel.
 */
class DocumentController extends Controller
{
    use InteractsWithResource;

    /**
     * Display a listing of documents.
     *
     * @param Request $request
     * @return View
     */
    public function index(Request $request): View
    {
        $items = Document::query()
            ->with('category')
            ->when($request->filled('q'), fn ($q) => $q->where('title', 'like', '%'.$request->string('q').'%'))
            ->when($request->filled('category'), fn ($q) => $q->where('document_category_id', $request->string('category')))
            ->orderBy('sort_order')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.documents.index', compact('items'));
    }

    /**
     * Show the form for creating a new document.
     *
     * @return View
     */
    public function create(): View
    {
        return view('admin.documents.form', $this->formData());
    }

    /**
     * Store a newly created document in storage.
     *
     * @param Request $request
     * @return RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateData($request, true);

        $file = $request->file('file');
        Document::create([
            'document_category_id' => $data['category_id'] ?? null,
            'title' => $data['title'],
            'file_path' => $file->store('documents', 'public'),
            'file_size_kb' => (int) ceil($file->getSize() / 1024),
            'mime_type' => $file->getClientMimeType(),
            'year' => $data['year'] ?? null,
            'is_active' => $data['is_active'],
            'sort_order' => $data['sort_order'] ?? 0,
        ]);

        return redirect()->route('panel.documents.index')->with('success', 'Dokumen berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified document.
     *
     * @param Document $document
     * @return View
     */
    public function edit(Document $document): View
    {
        return view('admin.documents.form', ['item' => $document] + $this->formData());
    }

    /**
     * Update the specified document in storage.
     *
     * @param Request $request
     * @param Document $document
     * @return RedirectResponse
     */
    public function update(Request $request, Document $document): RedirectResponse
    {
        $data = $this->validateData($request, false);

        $payload = [
            'document_category_id' => $data['category_id'] ?? null,
            'title' => $data['title'],
            'year' => $data['year'] ?? null,
            'is_active' => $data['is_active'],
            'sort_order' => $data['sort_order'] ?? 0,
        ];

        if ($request->hasFile('file')) {
            if ($document->file_path) {
                Storage::disk('public')->delete($document->file_path);
            }
            $file = $request->file('file');
            $payload['file_path'] = $file->store('documents', 'public');
            $payload['file_size_kb'] = (int) ceil($file->getSize() / 1024);
            $payload['mime_type'] = $file->getClientMimeType();
        }

        $document->update($payload);

        return redirect()->route('panel.documents.index')->with('success', 'Dokumen berhasil diperbarui.');
    }

    /**
     * Remove the specified document from storage.
     *
     * @param Document $document
     * @return RedirectResponse
     */
    public function destroy(Document $document): RedirectResponse
    {
        if ($document->file_path) {
            Storage::disk('public')->delete($document->file_path);
        }
        $document->delete();

        return redirect()->route('panel.documents.index')->with('success', 'Dokumen berhasil dihapus.');
    }

    /**
     * Get the data needed for the document form.
     *
     * @return array<string, mixed>
     */
    private function formData(): array
    {
        return [
            'categories' => DocumentCategory::orderBy('name')->pluck('name', 'id')->all(),
        ];
    }

    /**
     * Validate the document request data.
     *
     * @param Request $request
     * @param bool $fileRequired
     * @return array<string, mixed>
     */
    private function validateData(Request $request, bool $fileRequired): array
    {
        return $request->validate([
            'category_id' => ['nullable', 'exists:document_categories,id'],
            'title' => ['required', 'string', 'max:200'],
            'year' => ['nullable', 'integer', 'min:1900', 'max:2100'],
            'sort_order' => ['nullable', 'integer'],
            'is_active' => ['required', 'boolean'],
            'file' => [$fileRequired ? 'required' : 'nullable', 'file', 'mimes:pdf', 'max:10240'],
        ]);
    }
}
