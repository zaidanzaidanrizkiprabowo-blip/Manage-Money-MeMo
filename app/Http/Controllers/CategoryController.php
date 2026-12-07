<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = Category::query()
            ->where('is_system', false)
            ->withCount(['transactions', 'budgets'])
            ->orderBy('type')
            ->orderByRaw('archived_at IS NOT NULL')
            ->orderBy('name')
            ->get();

        return view('categories.index', compact('categories'));
    }

    public function create(): View
    {
        $icons = Category::ICONS;

        return view('categories.create', compact('icons'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('categories')->where(fn ($q) => $q
                    ->where('user_id', Auth::id())
                    ->where('type', $request->input('type'))),
            ],
            'type' => ['required', 'in:income,expense'],
            'icon' => ['required', 'string', 'in:' . implode(',', array_keys(Category::ICONS))],
        ]);

        Category::create($validated);

        return redirect()->route('categories.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(Category $category): View
    {
        Gate::authorize('update', $category);
        abort_if($category->is_system, 404);

        $icons = Category::ICONS;

        return view('categories.edit', compact('category', 'icons'));
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        Gate::authorize('update', $category);
        abort_if($category->is_system, 404);

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('categories')
                    ->ignore($category->id)
                    ->where(fn ($q) => $q
                        ->where('user_id', Auth::id())
                        ->where('type', $request->input('type'))),
            ],
            'type' => ['required', 'in:income,expense'],
            'icon' => ['required', 'string', 'in:' . implode(',', array_keys(Category::ICONS))],
        ]);

        $category->update($validated);

        return redirect()->route('categories.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        Gate::authorize('delete', $category);
        abort_if($category->is_system, 404);

        if ($category->isInUse()) {
            return back()->withErrors(['category' => 'Kategori yang sudah dipakai hanya bisa diarsipkan.']);
        }

        $category->delete();

        return redirect()->route('categories.index')->with('success', 'Kategori berhasil dihapus.');
    }

    public function archive(Category $category): RedirectResponse
    {
        Gate::authorize('update', $category);
        abort_if($category->is_system, 404);

        $category->update([
            'archived_at' => $category->archived_at ? null : now(),
        ]);

        $message = $category->archived_at ? 'Kategori diarsipkan.' : 'Kategori diaktifkan kembali.';

        return redirect()->route('categories.index')->with('success', $message);
    }
}
