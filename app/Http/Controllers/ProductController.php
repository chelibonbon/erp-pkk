<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::with('category')
                          ->where('is_active', true)
                          ->when($request->search, function($query, $search) {
                              $query->where('name', 'like', "%{$search}%")
                                    ->orWhere('sku', 'like', "%{$search}%");
                          })
                          ->paginate(10);
        
        $categories = Category::where('is_active', true)->pluck('name', 'id');
        
        return view('products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::where('is_active', true)->pluck('name', 'id');
        return view('products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'required|string|max:100|unique:products',
            'category_id' => 'required|exists:categories,id',
            'purchase_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'description' => 'nullable|string'
        ]);

        $product = Product::create($request->all());

        // Log activity
        \App\Models\ActivityLog::logActivity(
            'create',
            'products',
            "Created new product: {$product->name}",
            [],
            [
                'name' => $product->name,
                'sku' => $product->sku,
                'category_id' => $product->category_id,
                'purchase_price' => $product->purchase_price,
                'selling_price' => $product->selling_price,
                'stock_quantity' => $product->stock_quantity
            ]
        );

        return redirect()->route('products.index')->with('success', 'Product created successfully.');
    }

    public function edit(Product $product)
    {
        $categories = Category::where('is_active', true)->pluck('name', 'id');
        return view('products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'required|string|max:50|unique:products,sku,' . $product->id,
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'specifications' => 'nullable|string',
            'purchase_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'weight' => 'nullable|numeric|min:0',
            'dimensions' => 'nullable|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'min_stock' => 'required|integer|min:0',
        ]);

        // Store old values for logging
        $oldValues = [
            'name' => $product->name,
            'sku' => $product->sku,
            'category_id' => $product->category_id,
            'selling_price' => $product->selling_price,
            'stock_quantity' => $product->stock_quantity
        ];

        $product->update($request->all());

        // Log activity
        \App\Models\ActivityLog::logActivity(
            'update',
            'products',
            "Updated product: {$product->name}",
            $oldValues,
            [
                'name' => $product->name,
                'sku' => $product->sku,
                'category_id' => $product->category_id,
                'selling_price' => $product->selling_price,
                'stock_quantity' => $product->stock_quantity
            ]
        );

        return redirect()->route('products.index')->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        $productName = $product->name;
        $product->update(['is_active' => false]);

        // Log activity
        \App\Models\ActivityLog::logActivity(
            'delete',
            'products',
            "Deleted product: {$productName}",
            [
                'name' => $productName,
                'sku' => $product->sku,
                'is_active' => true
            ],
            [
                'name' => $productName,
                'sku' => $product->sku,
                'is_active' => false
            ]
        );

        return redirect()->route('products.index')->with('success', 'Product deleted successfully.');
    }
}
