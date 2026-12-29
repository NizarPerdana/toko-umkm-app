<?php

// Tujuan file: kategori global (UC-41).

namespace App\Http\Controllers\Admin;

use App\Exceptions\BusinessException;
use App\Http\Controllers\Controller;
use App\Http\Requests\CategoryRequest;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminCategoryController extends Controller
{
    /** Daftar kategori bertingkat. */
    public function index(): View
    {
        return view('admin.categories.index', ['categories' => Category::root()->with(['children' => fn ($q) => $q->withCount('products')->orderBy('sort_order')])->withCount('products')->orderBy('sort_order')->get()]);
    }

    /** Form tambah. */
    public function create(): View
    {
        return view('admin.categories.form', ['category' => new Category(['is_active' => true, 'sort_order' => 0]), 'parents' => Category::root()->orderBy('name')->get()]);
    }

    /** Simpan kategori. */
    public function store(CategoryRequest $request): RedirectResponse
    {
        Category::create(['slug' => Str::slug($request->validated('name')).'-'.Str::lower(Str::random(4)), 'is_active' => $request->boolean('is_active')] + $request->validated());

        return redirect()->route('admin.categories.index')->with('success', 'Kategori ditambahkan.');
    }

    /** Form ubah. */
    public function edit(Category $category): View
    {
        return view('admin.categories.form', ['category' => $category, 'parents' => Category::root()->whereKeyNot($category->id)->orderBy('name')->get()]);
    }

    /** Simpan perubahan. */
    public function update(CategoryRequest $request, Category $category): RedirectResponse
    {
        if ($request->validated('parent_id') && $category->children()->exists()) {
            throw new BusinessException('Kategori induk yang masih punya subkategori tidak dapat dijadikan subkategori.');
        }
        $category->update(['is_active' => $request->boolean('is_active')] + $request->validated());

        return redirect()->route('admin.categories.index')->with('success', 'Kategori diperbarui.');
    }

    /** Hapus kategori yang tidak dipakai. */
    public function destroy(Category $category): RedirectResponse
    {
        if ($category->products()->exists() || $category->children()->exists()) {
            throw new BusinessException('Kategori masih dipakai produk atau subkategori. Nonaktifkan saja.');
        }
        $category->delete();

        return back()->with('success', 'Kategori dihapus.');
    }
}
