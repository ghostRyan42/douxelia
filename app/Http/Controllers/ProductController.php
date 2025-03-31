<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller; 
use App\Models\Product;
use App\Models\Category;
use App\Models\Review;
use App\Models\ProductImage;
use App\Models\OrderItem;
use App\Models\ProductStatus;
use App\Enums\Product_status; 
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
            'image_url' => 'nullable|url', 
            'status' => 'nullable|string|in:active,inactive', 
            'product_status' => 'required|string|in:' . implode(',', array_column(Product_status::cases(), 'value')),

        ]);
    
        // Vérification si une image ou une URL est fournie
        if (!$request->hasFile('image') && !$request->filled('image_url')) {
            return back()->withErrors(['image' => "Une image ou une URL d'image est requise."])->withInput();
        };
    
        // Création du produit
        $product = new Product();
        $product->name = $request->name;
        $product->slug = Str::slug($request->name);
        $product->description = $request->description;
        $product->price = $request->price;
        $product->stock = $request->stock;
        $product->category_id = $request->category_id;
        $product->status = $request->status ?? 'inactive';
        $product->product_status = $request->product_status;
        $product->code = 'PROD-' . strtoupper(Str::random(8));
    
        // Gestion de l'image
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
            $product->image = $imagePath;
        } else {
            $product->image = $request->image_url;
        }
    
        // Sauvegarde du produit
        $product->save();
    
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
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif',
            'status' => 'nullable|string',
            'product_status' => 'required|string|in:' . implode(',', array_column(Product_status::cases(), 'value')),

        ]);

        $product->name = $request->name;
        $product->slug = Str::slug($request->name);
        $product->description = $request->description;
        $product->price = $request->price;
        $product->stock = $request->stock;
        $product->category_id = $request->category_id;
        $product->status = $request->status;
        $product->product_status = $request->product_status;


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

    public function byCategory()
    {
        $categories = Category::with('products')->get();       
        return view('product.byCategory', compact('categories'));
    }

    public function byDetail($slug)
    {
        $product = Product::with(['reviews','images', 'category', 'orderItems'])->where('slug', $slug)->get();
        $similaire = Product::where('category_id', $product[0]->category_id)->where('id', '!=', $product[0]->id)->get();
        $product[0]->similaires = $similaire;
        return view('product.productDetail', compact('product'));
    }
}


