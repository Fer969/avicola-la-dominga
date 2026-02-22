<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Recipe;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class RecipeController extends Controller
{
    public function index(Request $request)
    {
        $query = Recipe::query();
        if ($request->filled('published')) {
            $query->where('is_published', $request->boolean('published'));
        }
        if ($request->filled('q')) {
            $query->where('title', 'like', '%' . $request->q . '%');
        }
        $recipes = $query->latest()->paginate(15)->withQueryString();
        return view('admin.recipes.index', compact('recipes'));
    }

    public function create()
    {
        return view('admin.recipes.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'nutritional_info' => 'nullable|string|max:1000',
            'image' => 'nullable|image|max:2048',
            'is_published' => 'boolean',
        ]);
        $validated['slug'] = Str::slug($validated['title']);
        $validated['is_published'] = $request->boolean('is_published', true);

        if ($request->hasFile('image')) {
            $validated['image_url'] = $request->file('image')->store('recipes', 'public');
        }

        Recipe::create($validated);
        return redirect()->route('admin.recipes.index')->with('success', 'Receta creada.');
    }

    public function edit(Recipe $recipe)
    {
        return view('admin.recipes.edit', compact('recipe'));
    }

    public function update(Request $request, Recipe $recipe)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'nutritional_info' => 'nullable|string|max:1000',
            'image' => 'nullable|image|max:2048',
            'is_published' => 'boolean',
        ]);
        $validated['slug'] = Str::slug($validated['title']);
        $validated['is_published'] = $request->boolean('is_published', true);

        if ($request->hasFile('image')) {
            if ($recipe->image_url) {
                Storage::disk('public')->delete($recipe->image_url);
            }
            $validated['image_url'] = $request->file('image')->store('recipes', 'public');
        }

        $recipe->update($validated);
        return redirect()->route('admin.recipes.index')->with('success', 'Receta actualizada.');
    }

    public function destroy(Recipe $recipe)
    {
        if ($recipe->image_url) {
            Storage::disk('public')->delete($recipe->image_url);
        }
        $recipe->delete();
        return redirect()->route('admin.recipes.index')->with('success', 'Receta eliminada.');
    }
}
