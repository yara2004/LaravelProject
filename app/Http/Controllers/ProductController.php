<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Occasion;

class ProductController extends Controller
{
    public function index()
    {
        $occasions = Occasion::all();
        $occasionSlug = request('occasion');

        $products = Product::with('occasion')
            ->when($occasionSlug, function ($q) use ($occasionSlug) {
                $q->whereHas('occasion', fn($q2) => $q2->where('slug', $occasionSlug));
            })
            ->get();

        $selectedOccasion = $occasionSlug
            ? Occasion::where('slug', $occasionSlug)->first()
            : null;

        return view('products.index', compact('products', 'occasions', 'selectedOccasion'));
    }

    public function show(Product $product)
    {
        $product->load('occasion');
        return view('products.show', compact('product'));
    }
}
