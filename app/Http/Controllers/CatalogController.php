<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;

class CatalogController extends Controller
{
    public function index()
    {
        $categories = Category::whereHas('products', fn ($q) => $q->where('is_active', true))
            ->with(['products' => fn ($q) => $q->where('is_active', true)->orderBy('name')])
            ->orderBy('name')
            ->get();

        $products = Product::where('is_active', true)->with('category')->orderBy('name')->get();

        return view('catalog.index', compact('categories', 'products'));
    }

    public function show(Product $product)
    {
        if (!$product->is_active) {
            abort(404);
        }
        $product->load('category');
        return view('catalog.show', compact('product'));
    }
}
