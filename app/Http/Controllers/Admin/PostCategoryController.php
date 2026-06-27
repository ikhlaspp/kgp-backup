<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\InteractsWithResource;
use App\Http\Controllers\Controller;
use App\Models\PostCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller responsible for managing post categories in the admin panel.
 */
class PostCategoryController extends Controller
{
    use InteractsWithResource;

    /**
     * Display a listing of the post categories.
     *
     * @return \Illuminate\View\View
     */
    public function index(): View
    {
        $items = PostCategory::withCount('posts')->orderBy('name')->get();

        return view('admin.post-categories.index', compact('items'));
    }

    /**
     * Store a newly created post category in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'slug' => ['nullable', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);
        $data['slug'] = $this->uniqueSlug(PostCategory::class, $data['name'], $request->input('slug'));

        PostCategory::create($data);

        return redirect()->route('panel.post-categories.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    /**
     * Update the specified post category in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\PostCategory $postCategory
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, PostCategory $postCategory): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'slug' => ['nullable', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);
        $data['slug'] = $this->uniqueSlug(PostCategory::class, $data['name'], $request->input('slug'), $postCategory->id);

        $postCategory->update($data);

        return redirect()->route('panel.post-categories.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    /**
     * Remove the specified post category from storage.
     *
     * @param \App\Models\PostCategory $postCategory
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(PostCategory $postCategory): RedirectResponse
    {
        $postCategory->delete();

        return redirect()->route('panel.post-categories.index')->with('success', 'Kategori berhasil dihapus.');
    }
}
