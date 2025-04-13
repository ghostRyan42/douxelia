<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class CategoryController extends Controller
{
    /**
     * Affiche la liste des catégories.
     */
    public function index()
    {
        $categories = Category::paginate(10); // Pagination pour éviter la surcharge
        return view('admin.categories.index', compact('categories'));
    }

    /**
     * Affiche le formulaire de création d'une nouvelle catégorie.
     */
    public function create()
    {
        return view('admin.categories.create');
    }

    /**
     * Enregistre une nouvelle catégorie dans la base de données.
     */
    public function store(Request $request)
    {
        // Validation des données
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
            'description' => 'nullable|string',
            'image_url'=>'nullable|string',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // Accepter plusieurs images
        ]);
    
        // Gestion du slug
        $slug = Str::slug($request->name);
    
        // Création de la catégorie
        $category = Category::create([
            'name' => $request->name,
            'slug' => $slug,
            'description' => $request->description,
        ]);
    
        // Gestion des images
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('categories', 'public');
            $category->image = $path;
            $category->save();
        }else if ($request->filled('image_url')) {
            $category->image = $request->image_url;
            $category->save();
        }
    
        return redirect()->route('categories.index')->with('success', 'Catégorie créée avec succès.');
    }

    /**
     * Affiche une catégorie spécifique.
     */
    public function show($id)
    {
        $category = Category::findOrFail($id);
        return view('admin.categories.show', compact('category'));
    }

    /**
     * Affiche le formulaire d'édition d'une catégorie.
     */
    public function edit($id)
    {
        $category = Category::findOrFail($id);
        return view('admin.categories.edit', compact('category'));
    }

    /**
     * Met à jour une catégorie dans la base de données.
     */
    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);
    
        // Validation des données
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
            'description' => 'nullable|string',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);
    
        // Mise à jour du slug
        $slug = Str::slug($request->name);
    
        $category->update([
            'name' => $request->name,
            'slug' => $slug,
            'description' => $request->description,
        ]);

        if($category->image){
            $image = $category->image;
            Storage::disk('public')->delete($image);
            $category->image = NULL;
        }
    
        // Gestion des images
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('categories', 'public');
            $category->image = $path;
            $category->save();
        }else if ($request->filled('image_url')) {
            $category->image = $request->image_url;
            $category->save();
        }
    
        return redirect()->route('categories.index')->with('success', 'Catégorie mise à jour avec succès.');
    }
    /**
     * Supprime une catégorie.
     */
    public function destroy($id)
    {
        $category = Category::findOrFail($id);
    
        $image = $category->image;
        Storage::disk('public')->delete($image);
        
    
        // Supprimer la catégorie
        $category->delete();
    
        return redirect()->route('categories.index')->with('success', 'Catégorie supprimée avec succès.');
    }
    
}
