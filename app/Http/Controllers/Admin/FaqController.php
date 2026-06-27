<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Class FaqController
 *
 * Manages FAQ (Frequently Asked Questions) resource within the admin panel.
 */
class FaqController extends Controller
{
    /**
     * Display a listing of FAQs.
     *
     * @param Request $request
     * @return View
     */
    public function index(Request $request): View
    {
        $items = Faq::query()
            ->when($request->filled('q'), fn ($q) => $q->where('question', 'like', '%'.$request->string('q').'%'))
            ->orderBy('sort_order')
            ->paginate(15)
            ->withQueryString();

        return view('admin.faqs.index', compact('items'));
    }

    /**
     * Show the form for creating a new FAQ.
     *
     * @return View
     */
    public function create(): View
    {
        return view('admin.faqs.form');
    }

    /**
     * Store a newly created FAQ in storage.
     *
     * @param Request $request
     * @return RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        Faq::create($this->validateData($request));

        return redirect()->route('panel.faqs.index')->with('success', 'FAQ berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified FAQ.
     *
     * @param Faq $faq
     * @return View
     */
    public function edit(Faq $faq): View
    {
        return view('admin.faqs.form', ['item' => $faq]);
    }

    /**
     * Update the specified FAQ in storage.
     *
     * @param Request $request
     * @param Faq $faq
     * @return RedirectResponse
     */
    public function update(Request $request, Faq $faq): RedirectResponse
    {
        $faq->update($this->validateData($request));

        return redirect()->route('panel.faqs.index')->with('success', 'FAQ berhasil diperbarui.');
    }

    /**
     * Remove the specified FAQ from storage.
     *
     * @param Faq $faq
     * @return RedirectResponse
     */
    public function destroy(Faq $faq): RedirectResponse
    {
        $faq->delete();

        return redirect()->route('panel.faqs.index')->with('success', 'FAQ berhasil dihapus.');
    }

    /**
     * Validate the FAQ request data.
     *
     * @param Request $request
     * @return array<string, mixed>
     */
    private function validateData(Request $request): array
    {
        return $request->validate([
            'question' => ['required', 'string', 'max:255'],
            'answer' => ['required', 'string'],
            'keywords' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer'],
            'is_active' => ['required', 'boolean'],
        ]);
    }
}
