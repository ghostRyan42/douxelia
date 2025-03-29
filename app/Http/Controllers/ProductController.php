<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller; 
use App\Models\Product;
use App\Models\Category;
use App\Models\Review;
use App\Models\ProductImage;
use App\Models\OrderItem;
use App\Models\ProductStatus;
// use App\Enums\ProductStatus; 
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category', 'reviews', 'images', 'statuses')->paginate(10);
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        // Validation des entrées
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'image_url' => 'nullable|url', // Ajout d'une validation pour l'URL
            'status' => 'nullable|string',
            'additional_statuses' => 'nullable|array', 
            'additional_statuses.*' => 'nullable|string|in:' . implode(',', array_column(ProductStatus::cases(), 'value')), 
        ]);
    
        // Vérification si au moins l'image ou l'URL est fournie
        if (!$request->hasFile('image') && !$request->has('image_url')) {
            return back()->withErrors(['image' => 'Une image ou une URL d\'image est requise.']);
        }
    
        // Création du produit
        $product = new Product();
        $product->name = $request->name;
        $product->slug = Str::slug($request->name);
        $product->description = $request->description;
        $product->price = $request->price;
        $product->stock = $request->stock;
        $product->category_id = $request->category_id;
        $product->status = $request->status;
        $product->code = 'PROD-' . strtoupper(Str::random(8));
    
        // Gestion de l'image : soit une image téléchargée, soit une URL
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
            $product->image = $imagePath;
        } elseif ($request->has('image_url')) {
            $product->image = $request->image_url; 
        }
    
        // Sauvegarde du produit
        $product->save();
    
      // Si des statuts supplémentaires sont définis, on les ajoute dans la table product_status
    if ($request->has('additional_statuses')) {
        foreach ($request->additional_statuses as $status) {
            ProductStatus::create([
                'product_id' => $product->id,
                'status' => $status,
            ]);
        }
    }
        return redirect()->route('products.index')->with('success', 'Produit ajouté avec succès.');
    }
    

    public function show(Product $product)
    {
        return view('admin.products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'nullable|string',

        ]);

        $product->name = $request->name;
        $product->slug = Str::slug($request->name);
        $product->description = $request->description;
        $product->price = $request->price;
        $product->stock = $request->stock;
        $product->category_id = $request->category_id;
        $product->status = $request->status;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
            $product->image = $imagePath;
        }

        $product->save();

        return redirect()->route('products.index')->with('success', 'Produit mis à jour avec succès.');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Produit supprimé avec succès.');
    }
}



