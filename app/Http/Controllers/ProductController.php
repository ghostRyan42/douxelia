<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller; 
use App\Models\Product;
use App\Models\Category;
use App\Models\Review;
use App\Models\ProductImage;
use App\Models\OrderItem;
use App\Enums\Product_status;
use App\Models\ProductStatus;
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
            'status' => 'nullable|string|in:' . implode(',', array_column(Product_status::cases(), 'value')), // Validation du statut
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
    
        $status = $request->status ?? Product_status::NEW_ARRIVAL->value;

        // Enregistrer ou mettre à jour le statut dans la table `product_status`
        ProductStatus::create([
            'product_id' => $product->id,
            'status' => $status
        ]);
    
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
            'status' => 'nullable|string|in:' . implode(',', Product_status::cases()), // Validation du statut
        ]);
    
        $product->name = $request->name;
        $product->slug = Str::slug($request->name);
        $product->description = $request->description;
        $product->price = $request->price;
        $product->stock = $request->stock;
        $product->category_id = $request->category_id;
    
        // Gestion de l'image : soit une image téléchargée, soit une URL
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
            $product->image = $imagePath;
        }
    
        // Mise à jour du produit
        $product->save();
    
        if ($request->status) {
            ProductStatus::updateOrCreate(
                ['product_id' => $product->id], // Recherche du produit
                ['status' => $request->status]   // Mise à jour du statut
            );
        }
    
        return redirect()->route('products.index')->with('success', 'Produit mis à jour avec succès.');
    }
    
    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Produit supprimé avec succès.');
    }

    public function byCategory()
    {
        $categories = Category::with('products')->get();
        return view('product.byCategory', compact('categories'));
    }

    public function byDetail($slug)
    {
        $product = Product::with(['reviews','images', 'category', 'orderItems'])->where('slug', $slug)->get();
        return view('product.productDetail', compact('product'));
    }
}



