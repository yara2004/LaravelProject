<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Occasion;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('occasion')->latest()->get();
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $occasions = Occasion::all();
        return view('admin.products.create', compact('occasions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'occasion_id' => 'required|exists:occasions,id',
            'name'        => 'required|string|max:255',
            'description' => 'required|string',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'image'       => 'nullable|string|max:255',
        ]);

        Product::create($request->only(['occasion_id', 'name', 'description', 'price', 'stock', 'image']));

        return redirect()->route('admin.products.index')->with('success', 'Product created successfully.');
    }

    public function edit(Product $product)
    {
        $occasions = Occasion::all();
        return view('admin.products.edit', compact('product', 'occasions'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'occasion_id' => 'required|exists:occasions,id',
            'name'        => 'required|string|max:255',
            'description' => 'required|string',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'image'       => 'nullable|string|max:255',
        ]);

        $product->update($request->only(['occasion_id', 'name', 'description', 'price', 'stock', 'image']));

        return redirect()->route('admin.products.index')->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('admin.products.index')->with('success', 'Product deleted.');
    }
}
