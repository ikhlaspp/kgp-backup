<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\InteractsWithResource;
use App\Http\Controllers\Controller;
use App\Models\Tag;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller responsible for managing tags in the admin panel.
 */
class TagController extends Controller
{
    use InteractsWithResource;

    /**
     * Display a listing of the tags.
     *
     * @return \Illuminate\View\View
     */
    public function index(): View
    {
        $items = Tag::withCount('posts')->orderBy('name')->get();

        return view('admin.tags.index', compact('items'));
    }

    /**
     * Store a newly created tag in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
        ]);
        $data['slug'] = $this->uniqueSlug(Tag::class, $data['name']);

        Tag::create($data);

        return redirect()->route('panel.tags.index')->with('success', 'Tag berhasil ditambahkan.');
    }

    /**
     * Remove the specified tag from storage.
     *
     * @param \App\Models\Tag $tag
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Tag $tag): RedirectResponse
    {
        $tag->delete();

        return redirect()->route('panel.tags.index')->with('success', 'Tag berhasil dihapus.');
    }
}
