<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Recipe;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $products = Product::where('is_active', true)->with('category')->get();
        $recipes = Recipe::where('is_published', true)->latest()->take(3)->get();

        return view('home', compact('products', 'recipes'));
    }
}
