<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller; 
use App\Models\Product;
use App\Models\Category;
use App\Models\ProductDetails;
use App\Models\Review;
use App\Models\ProductImage;
use App\Models\OrderItem;
use App\Models\ProductStatus;
use App\Enums\Product_status; 
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class ProductController extends Controller
{
<<<<<<< HEAD
    public function index()
    {
        $products = Product::with(['category', 'reviews', 'images', 'statuses', 'activePromotion'])->paginate(10);
        return view('admin.products.index', compact('products'));
=======
    public function index(Request $request)
    {
        $query = Product::with(['category', 'reviews', 'images', 'statuses', 'activePromotion']);

         // 🔎 Filtres
    if ($request->filled('category')) {
        $query->where('category_id', $request->category);
    }

    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    if ($request->filled('product_status')) {
        $query->where('product_status', $request->product_status);
    }

    if ($request->filled('min_price')) {
        $query->where('price', '>=', $request->min_price);
    }

    if ($request->filled('max_price')) {
        $query->where('price', '<=', $request->max_price);
    }

    if ($request->filled('search')) {
        $search = $request->input('search');
        $query->where(function($q) use ($search) {
            $q->where('name', 'like', "%$search%");
        });
    }

    $products = $query->paginate(10)->appends($request->all());
    $categories = Category::all();

    return view('admin.products.index', compact('products', 'categories'));
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
    }    

    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        // dd($request->all());

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'image_url' => 'nullable|url',
            'status' => 'nullable|string|in:active,inactive',
            'product_status' => 'required|string|in:' . implode(',', array_column(Product_status::cases(), 'value')),
            'about'=>'nullable|string|max:255',
            'sizes.*' => 'nullable|string',
            'sizes' => 'nullable|array',
            'colors' => 'nullable|array',
            'colors.*' => 'nullable|string',
            
        ], [
            'name.required' => 'Le nom du produit est requis.',
            'name.string' => 'Le nom du produit doit être une chaîne de caractères.',
            'name.max' => 'Le nom du produit ne peut pas dépasser 255 caractères.',
            'description.string' => 'La description doit être une chaîne de caractères.',
            'price.required' => 'Le prix est requis.',
            'price.numeric' => 'Le prix doit être un nombre.',
            'price.min' => 'Le prix doit être supérieur ou égal à 0.',
            'stock.required' => 'Le stock est requis.',
            'stock.integer' => 'Le stock doit être un entier.',
            'stock.min' => 'Le stock doit être supérieur ou égal à 0.',
            'category_id.required' => 'La catégorie est requise.',
            'category_id.exists' => 'La catégorie sélectionnée est invalide.',
            'images.*.image' => 'Chaque fichier doit être une image.',
            'images.*.mimes' => 'Les images doivent être au format jpeg, png, jpg ou gif.',
            'images.*.max' => 'Chaque image ne peut pas dépasser 2 Mo.',
            'image_url.url' => "L'URL de l'image doit être valide.",
            'status.in' => 'Le statut doit être soit "active" soit "inactive".',
            'product_status.required' => 'Le statut du produit est requis.',
            'product_status.in' => 'Le statut du produit est invalide.',
        ]);
    
        // Vérifie si au moins une image est présente (fichier ou URL)
        try {
            if (!$request->hasFile('images') && !$request->filled('image_url')) {
                return back()->withErrors(['images' => "Une ou plusieurs images ou une URL d'image sont requises."])->withInput();
            }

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
            $product->save();

            if ($request->has('sizes') || $request->has('colors') || $request->filled('about')) {
                ProductDetails::create([
                    'product_id' => $product->id,
                    'about' => $request->about,
                    'sizes' => $request->has('sizes') ? json_encode($request->sizes) : null,
                    'colors' => $request->has('colors') ? json_encode($request->colors) : null,
                ]);
            }

            // Gestion des fichiers images
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $index => $imageFile) {
                    $path = $imageFile->store('products', 'public');

                    $isMain = $index === count($request->file('images')) - 1;

                    if ($isMain) {
                        $product->image = $path;
                        $product->save();
                    }

                    ProductImage::create([
                        'product_id' => $product->id,
                        'image_path' => $path,
                        'is_main' => $isMain
                    ]);
                }
            }

            if ($request->filled('image_url')) {
                $product->image = $request->image_url;
                $product->save();
            }

            return redirect()->route('products.index')->with('success', 'Produit ajouté avec succès.');
        } catch (\Exception $e) {
            Log::error('Erreur lors de la création du produit : ' . $e->getMessage(), [
            'trace' => $e->getTraceAsString(),
            'request' => $request->all(),
            ]);
            return back()->withErrors(['error' => 'Une erreur est survenue lors de l\'ajout du produit. Veuillez réessayer.'])->withInput();
        }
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
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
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
        $product->save();
    
        // Si de nouvelles images ont été ajoutées
        if ($request->hasFile('images')) {

            // Supprime les anciennes images
            foreach ($product->images as $image) {
                if (file_exists(public_path('storage/' . $image->image_path))) {
                    unlink(public_path('storage/' . $image->image_path));
                }
                $image->delete();
            }

            foreach ($request->file('images') as $index => $imageFile) {
                $path = $imageFile->store('products', 'public');

                // La dernière image devient l'image principale
                $isMain = $index === count($request->file('images')) - 1;

                if ($isMain) {
                    $product->image = $path;
                    $product->save();
                }

                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $path,
                    'is_main' => $isMain
                ]);
            }
        }

        if ($request->has('sizes') || $request->has('colors') || $request->filled('about')) {
            $prod_details = ProductDetails::where('product_id',$product->id)->first();
            if($prod_details){
                $prod_details->update([
                    'about' => $request->filled('about') ? $request->about : $prod_details->about,
                    'sizes' => $request->has('sizes') ? json_encode($request->sizes) : $prod_details->sizes,
                    'colors' => $request->has('colors') ? json_encode($request->colors) : $prod_details->colors,
                ]);
            }else{
                ProductDetails::create([
                    'product_id' => $product->id,
                    'about' => $request->about,
                    'sizes' => $request->has('sizes') ? json_encode($request->sizes) : null,
                    'colors' => $request->has('colors') ? json_encode($request->colors) : null,
                ]);
            }
        }

<<<<<<< HEAD
        if ($request->filled('image_url')) {
            $product->image = $request->image_url;
            $product->save();
        }
=======

>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
    
        return redirect()->route('products.index')->with('success', 'Produit mis à jour avec succès.');
    }
    
    public function destroy(Product $product)
    {
        foreach ($product->images as $image) {
            if (file_exists(public_path('storage/' . $image->image_path))) {
                unlink(public_path('storage/' . $image->image_path));
            }
            $image->delete();
        }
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
<<<<<<< HEAD
        $product = Product::with(['reviews.user','images', 'category', 'details' ,'orderItems'])->where('slug', $slug)->get();
=======
        $product = Product::with(['reviews','images', 'category', 'details' ,'orderItems'])->where('slug', $slug)->get();
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
        $similaire = Product::where('category_id', $product[0]->category_id)->where('id', '!=', $product[0]->id)->get();
        $product[0]->similaires = $similaire;
        return view('product.productDetail', compact('product'));
    }
<<<<<<< HEAD

    public function globalSearch(Request $request)
    {
        $query = $request->get('q');

        if (!$query || strlen($query) < 2) {
            return response()->json([
                'message' => '2 caractères minimums requis pour une recherche ',
            ], 400);
        }

        // Recherche dans les produits
        $products = Product::join('product_details', 'products.id', '=', 'product_details.product_id')
                ->where('products.name', 'like', "%{$query}%")
                ->orWhere('products.description', 'like', "%{$query}%")
                ->orWhere('product_details.about', 'like', "%{$query}%")
                ->select('products.*') 
                ->get();

        // Recherche dans les catégories
        $categories = Category::where('name', 'like', "%{$query}%")
                    ->orWhere('description', 'like', "%{$query}%")
                    ->get();

        // Recherche dans les avis (reviews)
        $reviews = Review::where('comment', 'like', "%{$query}%")
                ->with('user', 'products') // si tu veux enrichir
                ->get();

        return response()->json([
            'products' => $products,
            'categories' => $categories,
            'reviews' => $reviews,
        ]);
    }

    public function integralSearch(Request $request)
    {
        $query = $request->get('q');

        if (!$query || strlen($query) < 2) {
            return response()->json([
                'message' => '2 caractères minimums requis pour une recherche ',
            ], 400);
        }

        // Recherche dans les produits
        $products = Product::join('product_details', 'products.id', '=', 'product_details.product_id')
                ->where('products.name', 'like', "%{$query}%")
                ->orWhere('products.description', 'like', "%{$query}%")
                ->orWhere('product_details.about', 'like', "%{$query}%")
                ->select('products.*') 
                ->get();

        // Recherche dans les catégories
        $categories = Category::where('name', 'like', "%{$query}%")
                    ->orWhere('description', 'like', "%{$query}%")
                    ->get();

        // Recherche dans les avis (reviews)
        $comments = Review::where('comment', 'like', "%{$query}%")
                ->with('user', 'products') // si tu veux enrichir
                ->get();

        $totalResults = count($products) + count($comments) + count($categories);
        $searchQuery = $query;
        return view('product.search', compact('products','categories' , 'comments','searchQuery','totalResults'));
    }
=======
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
}


