<?php

namespace App\Http\Controllers;

use App\Models\Recipe;

class RecipeController extends Controller
{
    public function index()
    {
        $recipes = Recipe::where('is_published', true)->latest()->paginate(12);
        return view('recipes.index', compact('recipes'));
    }

    public function show(Recipe $recipe)
    {
        if (!$recipe->is_published) {
            abort(404);
        }
        return view('recipes.show', compact('recipe'));
    }
}
