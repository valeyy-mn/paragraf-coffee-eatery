<?php

namespace App\Http\Controllers\Cashier;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('menus')
            ->latest()
            ->paginate(10);

        return view('cashier.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('cashier.categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'category_type' => ['required', Rule::in(['food', 'drink'])],
            'description' => ['nullable', 'string'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        Category::create($validated);

        return redirect()
            ->route('cashier.categories.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(Category $category)
    {
        return view('cashier.categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'category_type' => ['required', Rule::in(['food', 'drink'])],
            'description' => ['nullable', 'string'],
        ]);

        // Hindari kategori dipindahkan jenisnya jika menu di dalamnya belum disesuaikan.
        $hasConflictingMenus = $category->menus()
            ->where('menu_type', '!=', $validated['category_type'])
            ->exists();

        if ($hasConflictingMenus) {
            return back()
                ->withInput()
                ->withErrors([
                    'category_type' => 'Jenis kategori tidak dapat diubah karena masih ada menu dengan jenis berbeda. Sesuaikan jenis menu terlebih dahulu.',
                ]);
        }

        $validated['is_active'] = $request->boolean('is_active');
        $category->update($validated);

        return redirect()
            ->route('cashier.categories.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Category $category)
    {
        if ($category->menus()->exists()) {
            return back()->with(
                'error',
                'Kategori tidak dapat dihapus karena masih memiliki menu.'
            );
        }

        $category->delete();

        return redirect()
            ->route('cashier.categories.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}
