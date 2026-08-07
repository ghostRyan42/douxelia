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
use App\Mail\NewArrivalsMail;
use App\Mail\PromotionsEmail;
use App\Models\Newsletter;
use App\Models\Promotion;
use App\Models\User;
use App\Services\NewsletterCampaignService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Inertia\Inertia;
use App\Services\CatalogFilterService;

class ProductController extends Controller
{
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
                    'sizes' => $request->input('sizes'),
                    'colors' => $request->input('colors'),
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
                    'sizes' => $request->has('sizes') ? $request->input('sizes') : $prod_details->sizes,
                    'colors' => $request->has('colors') ? $request->input('colors') : $prod_details->colors,
                ]);
            }else{
                ProductDetails::create([
                    'product_id' => $product->id,
                    'about' => $request->about,
                    'sizes' => $request->input('sizes'),
                    'colors' => $request->input('colors'),
                ]);
            }
        }

        if ($request->filled('image_url')) {
            $product->image = $request->image_url;
            $product->save();
        }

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

    public function byCategory(CatalogFilterService $catalogFilters)
    {
        // Seuls les articles en ligne : un article inactif n'a pas à se voir
        // dans le catalogue, ni à peupler les valeurs des filtres.
        // `details` est chargé en plus : il porte les tailles et couleurs dont
        // les filtres dynamiques du catalogue ont besoin.
        $categories = Category::with([
            'products' => fn ($query) => $query->where('status', 'active'),
            'products.details',
        ])->get();

        $filters = $catalogFilters->build(
            $categories->flatMap->products->unique('id')->values()
        );

        return Inertia::render('Product/ByCategory', compact('categories', 'filters'));
    }

    public function byDetail($slug)
    {
        // Un article hors ligne n'a pas de page : sans cela, le lien d'un
        // brouillon restait valable, et son bouton « ajouter au panier » aussi.
        $product = Product::with(['reviews.user','images', 'category', 'details' ,'orderItems'])
            ->where('slug', $slug)
            ->where('status', 'active')
            ->get();

        abort_if($product->isEmpty(), 404);
        $similaire = Product::where('category_id', $product[0]->category_id)
            ->where('id', '!=', $product[0]->id)
            ->where('status', 'active')
            ->get();
        $product[0]->similaires = $similaire;
        return Inertia::render('Product/Detail', ['product' => $product[0]]);
    }

    public function globalSearch(Request $request)
    {
        $query = $request->get('q');

        if (!$query || strlen($query) < 2) {
            return response()->json([
                'message' => '2 caractères minimums requis pour une recherche ',
            ], 400);
        }

        // Recherche dans les produits.
        // `leftJoin` : un article sans fiche de détails — sans taille ni
        // couleur — restait introuvable. Et le groupe de « ou » est isolé,
        // sinon le filtre sur le statut ne porterait que sur le premier.
        $products = Product::leftJoin('product_details', 'products.id', '=', 'product_details.product_id')
                ->where('products.status', 'active')
                ->where(function ($search) use ($query) {
                    $search->where('products.name', 'like', "%{$query}%")
                        ->orWhere('products.description', 'like', "%{$query}%")
                        ->orWhere('product_details.about', 'like', "%{$query}%");
                })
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

        // Recherche dans les produits.
        // `leftJoin` : un article sans fiche de détails — sans taille ni
        // couleur — restait introuvable. Et le groupe de « ou » est isolé,
        // sinon le filtre sur le statut ne porterait que sur le premier.
        $products = Product::leftJoin('product_details', 'products.id', '=', 'product_details.product_id')
                ->where('products.status', 'active')
                ->where(function ($search) use ($query) {
                    $search->where('products.name', 'like', "%{$query}%")
                        ->orWhere('products.description', 'like', "%{$query}%")
                        ->orWhere('product_details.about', 'like', "%{$query}%");
                })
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
        return Inertia::render('Product/Search', compact('products','categories' , 'comments','searchQuery','totalResults'));
    }

    // Dans votre contrôleur
    /**
     * Campagne « nouveautés ».
     *
     * L'envoi est délégué au service : audience unique, cadence maîtrisée,
     * campagne traçable. Cette méthode existait à l'identique ici et dans
     * PromotionController.
     */
    public function sendNewArrivalsEmail()
    {
        return app(NewsletterCampaignService::class)->queueNewArrivals();
    }



    /**
     * Campagne « promotion ».
     *
     * Même remarque : l'envoi passe par le service, qui étale les e-mails dans
     * la file d'attente plutôt que de les émettre en rafale.
     */
    public function sendPromotionsEmail($id)
    {
        return app(NewsletterCampaignService::class)->queuePromotion((int) $id);
    }

}


