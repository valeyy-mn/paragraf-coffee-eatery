<?php

namespace App\Http\Controllers\Cashier;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Category;
use App\Services\MenuOptionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MenuController extends Controller
{
    // Menampilkan daftar menu
    public function index(Request $request)
    {
        $query = Menu::with('category');

        // Pencarian nama menu
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Filter kategori
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Filter ketersediaan
        if ($request->filled('availability')) {
            $query->where(
                'is_available',
                $request->availability === 'available'
            );
        }

        $menus = $query->latest()
            ->paginate(10)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('cashier.menus.index', compact(
            'menus',
            'categories'
        ));
    }

    // Form tambah menu
    public function create()
    {
        $categories = Category::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('cashier.menus.create', compact('categories'));
    }

    // Simpan menu
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => [
                'required',
                'integer',
                'exists:categories,id',
            ],
            'menu_type' => ['required', 'in:food,drink'],
            'is_bestseller' => ['nullable', 'boolean'],
            'name' => [
                'required',
                'string',
                'max:150',
            ],
            'description' => [
                'nullable',
                'string',
            ],
            'price' => [
                'required',
                'numeric',
                'min:0.01',
                'max:9999999999.99',
            ],
            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        // Pastikan kategori masih aktif
        $category = Category::findOrFail($validated['category_id']);

        if (!$category->is_active) {
            return back()
                ->withInput()
                ->withErrors([
                    'category_id' => 'Kategori ini sedang tidak aktif.',
                ]);
        }

        // Upload gambar
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('menus', 'public');
        }

        // Status menu dan penanda bestseller
        $validated['is_available'] = $request->boolean('is_available');
        $validated['is_bestseller'] = $request->boolean('is_bestseller');

        Menu::create($validated);

        return redirect()
            ->route('cashier.menus.index')
            ->with('success', 'Menu berhasil ditambahkan.');
    }

    // Form edit menu
    public function edit(Menu $menu)
    {
        $categories = Category::where('is_active', true)
            ->orWhere('id', $menu->category_id)
            ->orderBy('name')
            ->get();

        $optionGroups = app(MenuOptionService::class)->groups($menu);

        return view('cashier.menus.edit', compact(
            'menu',
            'categories',
            'optionGroups'
        ));
    }

    // Update menu
    public function update(Request $request, Menu $menu)
    {
        $validated = $request->validate([
            'category_id' => [
                'required',
                'integer',
                'exists:categories,id',
            ],
            'menu_type' => ['required', 'in:food,drink'],
            'is_bestseller' => ['nullable', 'boolean'],
            'name' => [
                'required',
                'string',
                'max:150',
            ],
            'description' => [
                'nullable',
                'string',
            ],
            'price' => [
                'required',
                'numeric',
                'min:0.01',
                'max:9999999999.99',
            ],
            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        $category = Category::findOrFail($validated['category_id']);

        if (!$category->is_active) {
            return back()
                ->withInput()
                ->withErrors([
                    'category_id' => 'Kategori ini sedang tidak aktif.',
                ]);
        }

        // Ganti gambar jika ada gambar baru
        if ($request->hasFile('image')) {
            $newImage = $request->file('image')
                ->store('menus', 'public');

            if ($menu->image) {
                Storage::disk('public')->delete($menu->image);
            }

            $validated['image'] = $newImage;
        }

        $validated['is_available'] = $request->boolean('is_available');
        $validated['is_bestseller'] = $request->boolean('is_bestseller');

        // Simpan status aktif/nonaktif setiap opsi tambahan per produk.
        $availableOptionKeys = [];
        foreach (app(MenuOptionService::class)->groups($menu) as $group) {
            if ($group['required']) continue; // Pilihan wajib tidak boleh dimatikan seluruhnya.
            foreach ($group['options'] as $option) {
                $availableOptionKeys[] = $group['id'].'|'.$option['label'];
            }
        }
        $activeOptions = $request->input('active_options', []);
        $activeOptions = is_array($activeOptions) ? array_intersect($availableOptionKeys, $activeOptions) : [];
        $validated['option_config'] = [
            'disabled_options' => array_values(array_diff($availableOptionKeys, $activeOptions)),
        ];

        $menu->update($validated);

        return redirect()
            ->route('cashier.menus.index')
            ->with('success', 'Menu berhasil diperbarui.');
    }

    // Mengubah ketersediaan menu
    public function toggleAvailability(Menu $menu)
    {
        $menu->update([
            'is_available' => !$menu->is_available,
        ]);

        return back()->with(
            'success',
            'Status ketersediaan menu berhasil diperbarui.'
        );
    }

    // Menghapus menu
    public function destroy(Menu $menu)
    {
        // Menjaga riwayat transaksi
        if ($menu->orderDetails()->exists()) {
            return back()->with(
                'error',
                'Menu tidak dapat dihapus karena sudah digunakan dalam transaksi. Ubah status menjadi tidak tersedia.'
            );
        }

        if ($menu->image) {
            Storage::disk('public')->delete($menu->image);
        }

        $menu->delete();

        return redirect()
            ->route('cashier.menus.index')
            ->with('success', 'Menu berhasil dihapus.');
    }
}
