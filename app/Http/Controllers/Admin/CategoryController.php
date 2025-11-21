<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::orderBy('id')->paginate(10);

        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        $allCategories = Category::all();
        return view('admin.categories.create', compact('allCategories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'      => 'required|unique:categories,name',
            'index'     => 'required|numeric|unique:categories,index',
            'parent_id' => 'nullable|exists:categories,id',
        ]);

        Category::create($validated);

        return redirect()->route('admin.categories.index')
                         ->with('success', 'Kategorija uspešno dodata!');
    }

    public function edit(Category $category)
    {
        $allCategories = Category::all();

        return view('admin.categories.edit', compact('category', 'allCategories'));
    }

    public function update(Request $request, Category $category)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
        'parent_id' => 'nullable|exists:categories,id|not_in:' . $category->id,
    ]);

    $category->update($validated);

    return redirect()->route('admin.categories.index')
    ->with('success', 'Kategorija je izmenjena!');
}

    public function destroy(Category $category)
    {
        $category->delete();

        return redirect()->route('admin.categories.index')
                         ->with('success', 'Kategorija obrisana!');
    }
}