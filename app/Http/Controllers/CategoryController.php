<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::where('is_active', true)->get();
        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:categories',
            'description' => 'nullable|string',
        ]);

        $category = Category::create($request->all());

        // Log activity
        \App\Models\ActivityLog::logActivity(
            'create',
            'categories',
            "Created new category: {$category->name}",
            [],
            [
                'name' => $category->name,
                'code' => $category->code,
                'description' => $category->description
            ]
        );

        return redirect()->route('categories.index')->with('success', 'Category created successfully.');
    }

    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:categories,code,' . $category->id,
            'description' => 'nullable|string',
        ]);

        // Store old values for logging
        $oldValues = [
            'name' => $category->name,
            'code' => $category->code,
            'description' => $category->description
        ];

        $category->update($request->all());

        // Log activity
        \App\Models\ActivityLog::logActivity(
            'update',
            'categories',
            "Updated category: {$category->name}",
            $oldValues,
            [
                'name' => $category->name,
                'code' => $category->code,
                'description' => $category->description
            ]
        );

        return redirect()->route('categories.index')->with('success', 'Category updated successfully.');
    }

    public function destroy(Category $category)
    {
        $categoryName = $category->name;
        $category->update(['is_active' => false]);

        // Log activity
        \App\Models\ActivityLog::logActivity(
            'delete',
            'categories',
            "Deleted category: {$categoryName}",
            [
                'name' => $categoryName,
                'code' => $category->code,
                'is_active' => true
            ],
            [
                'name' => $categoryName,
                'code' => $category->code,
                'is_active' => false
            ]
        );

        return redirect()->route('categories.index')->with('success', 'Category deleted successfully.');
    }
}
