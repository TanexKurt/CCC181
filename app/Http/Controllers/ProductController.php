<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query();
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        $products = $query->paginate(5)->withQueryString();
        return view('product.index', compact('products'));
    }

    public function create()
    {
        return view('product.create');
    }

    public function store(Request $request)
    {
        // Validates image type and 2MB size limit
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|mimes:jpeg,png,webp|max:2048',
        ]);

        // Stores the image to the public disk
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('images', 'public');
        }

        Product::create($validated);
        return redirect()->route('product.index')->with('success', 'Product added successfully.');
    }

    public function edit(Product $product)
    {
        return view('product.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|mimes:jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            // Removes old image before storing the new one
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $validated['image'] = $request->file('image')->store('images', 'public');
        }

        $product->update($validated);
        return redirect()->route('product.index')->with('success', 'Product updated.');
    }

    public function destroy(Product $product)
    {
        // Removes associated image upon product deletion
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        $product->delete();
        return redirect()->route('product.index')->with('success', 'Product deleted.');
    }

    public function buy(Product $product)
    {
        if ($product->stock <= 0) {
            return back()->with('error', $product->name . ' is out of stock.');
        }

        $product->decrement('stock', 1);
        return back()->with('success', 'You bought 1 ' . $product->name . '. Remaining stock: ' . $product->stock);
    }

    public function adjustStock(Request $request, Product $product)
    {
        $request->validate([
            'action' => 'required|in:add,subtract',
        ]);

        if ($request->action === 'add') {
            $product->increment('stock', 1);
        } elseif ($request->action === 'subtract' && $product->stock > 0) {
            $product->decrement('stock', 1);
        }

        return back()->with('success', 'Stock updated for ' . $product->name . '.');
    }
}