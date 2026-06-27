<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\InteractsWithResource;
use App\Http\Controllers\Controller;
use App\Models\DocumentCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Class DocumentCategoryController
 *
 * Manages document category resource within the admin panel.
 */
class DocumentCategoryController extends Controller
{
    use InteractsWithResource;

    /**
     * Display a listing of document categories.
     *
     * @return View
     */
    public function index(): View
    {
        $items = DocumentCategory::withCount('documents')->orderBy('name')->get();

        return view('admin.document-categories.index', compact('items'));
    }

    /**
     * Store a newly created document category in storage.
     *
     * @param Request $request
     * @return RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'slug' => ['nullable', 'string', 'max:120'],
        ]);
        $data['slug'] = $this->uniqueSlug(DocumentCategory::class, $data['name'], $request->input('slug'));

        DocumentCategory::create($data);

        return redirect()->route('panel.document-categories.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    /**
     * Update the specified document category in storage.
     *
     * @param Request $request
     * @param DocumentCategory $documentCategory
     * @return RedirectResponse
     */
    public function update(Request $request, DocumentCategory $documentCategory): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'slug' => ['nullable', 'string', 'max:120'],
        ]);
        $data['slug'] = $this->uniqueSlug(DocumentCategory::class, $data['name'], $request->input('slug'), $documentCategory->id);

        $documentCategory->update($data);

        return redirect()->route('panel.document-categories.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    /**
     * Remove the specified document category from storage.
     *
     * @param DocumentCategory $documentCategory
     * @return RedirectResponse
     */
    public function destroy(DocumentCategory $documentCategory): RedirectResponse
    {
        $documentCategory->delete();

        return redirect()->route('panel.document-categories.index')->with('success', 'Kategori berhasil dihapus.');
    }
}
