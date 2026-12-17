<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index()
    {
        return view('admin.categories.index', [
            'categories' => Category::withCount('projects')->orderBy('name')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());
        $validated['slug'] = Str::slug($validated['name']);

        Category::create($validated);

        Cache::forget('portfolio.categories');

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate($this->rules($category));
        $validated['slug'] = Str::slug($validated['name']);

        $category->update($validated);

        // dropdown kategori dan kartu project unggulan di Home sama-sama menyimpan nama kategori
        Cache::forget('portfolio.categories');
        Cache::forget('portfolio.featured');

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Category $category)
    {
        // categories dipakai foreign key oleh projects, jadi tolak kalau masih ada project
        if ($category->projects()->exists()) {
            return back()->with('error', 'Kategori masih dipakai project dan tidak bisa dihapus.');
        }

        $category->delete();

        Cache::forget('portfolio.categories');

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori dihapus.');
    }

    private function rules(?Category $category = null): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('categories', 'name')->ignore($category),
            ],
        ];
    }
}