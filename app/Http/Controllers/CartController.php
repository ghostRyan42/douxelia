<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;

class CartController extends Controller
{
    /**
     * Ajouter un produit au panier
     */
    public function add(Request $request)
    {
        // Valider la requête
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'size'=>'nullable|string',
            'color'=>'nullable|string',
        ]);

        try {
            $userId = Auth::id();
            $productId = $request->product_id;
            $quantity = $request->quantity;
            $size = $request->size;
            $color = $request->color;

            $product = Product::findOrFail($productId);
            
            if ($product->stock < $quantity) {
                return response()->json([
                    'success' => false,
                    'message' => 'Stock insuffisant. Seulement ' . $product->stock . ' disponible(s).'
                ], 422);
            }

            if($size && $color){
                $cartItem = Cart::where('user_id', $userId)
                               ->where('product_id', $productId)
                               ->where('size', $size)
                               ->where('color', $color)
                               ->first();
            }else if($size){
                $cartItem = Cart::where('user_id', $userId)
                               ->where('product_id', $productId)
                               ->where('size', $size)
                               ->first();
            }else if($color){
                $cartItem = Cart::where('user_id', $userId)
                               ->where('product_id', $productId)
                               ->where('color', $color)
                               ->first();
            }else{
                $cartItem = Cart::where('user_id', $userId)
                               ->where('product_id', $productId)
                               ->first();
            }

            if ($cartItem) {
                $cartItem->quantity += $quantity;
                $cartItem->save();
            } else {
                Cart::create(array_merge([
                    'user_id' => $userId,
                    'product_id' => $productId,
                    'quantity' => $quantity,
                ], $size ? ['size' => $size] : [], $color ? ['color' => $color] : []));
            }

            $cartCount = Cart::where('user_id', $userId)->sum('quantity');

            return response()->json([
                'success' => true,
                'message' => 'Produit ajouté au panier avec succès',
                'cart_count' => $cartCount
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Supprimer un produit du panier
     */
    public function remove(Request $request)
    {
        $request->validate([
            'cart_id' => 'required|exists:carts,id'
        ]);

        try {
            $cartItem = Cart::where('id', $request->cart_id)
                          ->where('user_id', Auth::id())
                          ->firstOrFail();

            $cartItem->delete();

            $cartCount = Cart::where('user_id', Auth::id())->sum('quantity');

            return response()->json([
                'success' => true,
                'message' => 'Produit retiré du panier',
                'cart_count' => $cartCount
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mettre à jour la quantité d'un produit
     */
    public function updateQuantity(Request $request)
    {
        $request->validate([
            'cart_id' => 'required|exists:carts,id',
            'quantity' => 'required|integer|min:1'
        ]);

        try {
            $cartItem = Cart::where('id', $request->cart_id)
                          ->where('user_id', Auth::id())
                          ->firstOrFail();

            // Vérifier le stock disponible
            $product = Product::findOrFail($cartItem->product_id);
            if ($product->stock < $request->quantity) {
                return response()->json([
                    'success' => false,
                    'message' => 'Stock insuffisant. Seulement ' . $product->stock . ' disponible(s).'
                ], 422);
            }

            $cartItem->quantity = $request->quantity;
            $cartItem->save();

            // Calculer le sous-total
            $subtotal = $cartItem->quantity * ($product->reduce_price ?? $product->price);

            // Récupérer le nombre total d'articles dans le panier
            $cartCount = Cart::where('user_id', Auth::id())->sum('quantity');

            return response()->json([
                'success' => true,
                'message' => 'Quantité mise à jour',
                'cart_count' => $cartCount,
                'subtotal' => $subtotal
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue: ' . $e->getMessage()
            ], 500);
        }
    }

    public function count()
    {

        try {
            $cartCount = Cart::where('user_id', Auth::id())->sum('quantity');

            return response()->json([
                'success' => true,
                'cart_count' => $cartCount,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue: ' . $e->getMessage()
            ], 500);
        }
    }

    public function index()
    {
        return Inertia::render('Cart/Index', $this->cartPayload());
    }

    /**
     * Même contenu que index(), mais en JSON — utilisé par le panneau
     * latéral (offcanvas) qui ne fait pas de navigation Inertia.
     */
    public function contents()
    {
        return response()->json($this->cartPayload());
    }

    private function cartPayload(): array
    {

        $userId = Auth::id();

        $cartItems = Cart::where('user_id', $userId)->with('product')->get();

        $subtotal= 0;
        foreach ($cartItems as $item) {
            $subtotal += $item->quantity * ($item->product->reduce_price ?? $item->product->price);
        }

        $cartDetails = $cartItems->map(function ($item) {
            return [
                'id' => $item->id,
                'product_id' => $item->product_id,
                'product_name' => $item->product->name,
                'product_price' => $item->product->reduce_price ?? $item->product->price,
                'quantity' => $item->quantity,
                'total_price' => $item->quantity * ($item->product->reduce_price ?? $item->product->price),
                'is_favorite' => $item->product->is_favorite,
                'image' => $item->product->image_url ?? $item->product->image,
                'size' => $item->size ?? null,
                'color' => $item->color ?? null,
            ];
        });

        return compact('cartDetails', 'subtotal');
    }
}