<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CategoryController extends Controller
{
    public function __construct()
    {
        if (!Auth::check()) {
            abort(403, 'Vous devez être connecté.');
        }
        
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Accès refusé.');
        }
    }
    public function index()
    {
        $categories = Category::withCount('events')->get();
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|min:2|unique:categories',
        ], [
            'name.required' => 'Le nom de la catégorie est requis.',
            'name.min' => 'Le nom doit contenir au moins 2 caractères.',
            'name.unique' => 'Cette catégorie existe déjà.',
        ]);

        Category::create($validated);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Catégorie créée avec succès !');
    }

    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|min:2|unique:categories,name,' . $category->id,
        ], [
            'name.required' => 'Le nom de la catégorie est requis.',
            'name.min' => 'Le nom doit contenir au moins 2 caractères.',
            'name.unique' => 'Cette catégorie existe déjà.',
        ]);

        $category->update($validated);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Catégorie mise à jour avec succès !');
    }

    public function destroy(Category $category)
    {
        if ($category->events()->count() > 0) {
            return back()->with('error', 'Impossible de supprimer une catégorie contenant des événements.');
        }

        $category->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', 'Catégorie supprimée avec succès !');
    }
}