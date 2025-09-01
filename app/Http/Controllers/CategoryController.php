<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_name' => 'required|string|max:50',
            'subcategory_name' => 'required|string|max:50',
        ]);

        $category = Category::create([
            'category_name' => $request->category_name,
            'subcategory_name' => $request->subcategory_name,
        ]);

        return redirect()->route('categories.index')->with('success', 'Category created successfully with ID: ' . $category->category_id);
    }

    public function show(Category $category)
    {
        return view('categories.show', compact('category'));
    }

    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $request->validate([
            'category_name' => ['required', 'string', 'max:50', Rule::unique('categories')->ignore($category->id)],
            'subcategory_name' => 'required|string|max:50',
        ]);

        $category->update([
            'category_name' => $request->category_name,
            'subcategory_name' => $request->subcategory_name,
        ]);

        return redirect()->route('categories.index')->with('success', 'Category updated successfully.');
    }

    public function destroy(Category $category)
    {
        $category->delete();
        return redirect()->route('categories.index')->with('success', 'Category deleted successfully.');
    }
}