<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Favorite;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class WishlistController extends Controller
{
    /**
     * Ajouter un produit aux favoris
     */
    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id'
        ]);

        try {
            $userId = Auth::id();
            $productId = $request->product_id;

            // Vérifier si le produit est déjà dans les favoris
            $exists = Favorite::where('user_id', $userId)
                            ->where('product_id', $productId)
                            ->exists();

            if (!$exists) {
                Favorite::create([
                    'user_id' => $userId,
                    'product_id' => $productId
                ]);
            }

            // Compter le nombre total d'articles dans les favoris
            $wishlistCount = Favorite::where('user_id', $userId)->count();

            return response()->json([
                'success' => true,
                'message' => 'Produit ajouté aux favoris',
                'wishlist_count' => $wishlistCount
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Retirer un produit des favoris
     */
    public function remove(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id'
        ]);

        try {
            $userId = Auth::id();
            $productId = $request->product_id;

            // Supprimer des favoris
            Favorite::where('user_id', $userId)
                  ->where('product_id', $productId)
                  ->delete();

            // Compter le nombre total d'articles dans les favoris
            $wishlistCount = Favorite::where('user_id', $userId)->count();

            return response()->json([
                'success' => true,
                'message' => 'Produit retiré des favoris',
                'wishlist_count' => $wishlistCount
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Vérifier si un produit est dans les favoris
     */
    public function check(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id'
        ]);

        try {
            $userId = Auth::id();
            $productId = $request->product_id;

            $inWishlist = Favorite::where('user_id', $userId)
                                ->where('product_id', $productId)
                                ->exists();

            return response()->json([
                'success' => true,
                'in_wishlist' => $inWishlist
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue'
            ], 500);
        }
    }

    public function index()
    {
        return Inertia::render('Favorite/Index', $this->wishlistPayload());
    }

    /**
     * Même contenu que index(), mais en JSON — utilisé par le panneau
     * latéral (offcanvas) qui ne fait pas de navigation Inertia.
     */
    public function contents()
    {
        return response()->json($this->wishlistPayload());
    }

    private function wishlistPayload(): array
    {
        $userId = Auth::id();

        // Récupérer les favoris avec les informations des produits
        $favorites = Favorite::where('user_id', $userId)
                    ->with('product')
                    ->get()
                    ->map(function ($favorite) {
                        return [
                            'id' => $favorite->id,
                            'product_id' => $favorite->product_id,
                            'product_slug' => $favorite->product->slug,
                            'product_name' => $favorite->product->name,
                            'product_price' => $favorite->product->price,
                            'description' => $favorite->product->description,
                            'image' => $favorite->product->image_url,
                            'created_at' => $favorite->created_at
                        ];
                    });
        
        return compact('favorites');
    }
}