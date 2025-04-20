<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
<<<<<<< HEAD
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
=======
use Illuminate\Support\Facades\Auth; 
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1

class ReviewController extends Controller
{
    // Afficher tous les avis
    public function index()
    {
        $reviews = Review::with('user', 'product')->paginate(10);
        return view('admin.reviews.index', compact('reviews'));
    }

    // Afficher le formulaire pour créer un avis
    public function create()
    {
        $products = Product::all(); 
        $users = User::all(); 
        return view('admin.reviews.create', compact('products', 'users'));
    }

    // Enregistrer un nouvel avis
    public function store(Request $request)
    {
        // Vérifier si l'utilisateur connecté est un administrateur
        $user = Auth::user(); 
        if ($user && $user->is_admin) {
            return redirect()->back()->with('error', "Les administrateurs ne peuvent pas donner d'avis.");
        }

        // Validation des données envoyées
        $request->validate([
<<<<<<< HEAD
=======
            'user_id' => 'required|exists:users,id',
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
            'product_id' => 'required|exists:products,id',
            'rating' => 'required|numeric|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

<<<<<<< HEAD
        $oldReview = Review::where('product_id',$request->product_id)
                    ->where('user_id',$user->id)->first();

        if($oldReview){
            $oldReview->rating= $request->rating;
            $oldReview->comment = $request->comment ?? $oldReview->comment;
            $oldReview->save();
        }else{
            Review::create([
                'user_id' => $user->id,
                'product_id' => $request->product_id,
                'rating' => $request->rating,
                'comment' => $request->comment,
            ]);
        }

        $product = Product::find($request->product_id);
        return response()->json([
            'success' => true,
            'message' => 'Avis ajouté avec succès.',
            'product' => [
            'id' => $product->id,
            'name' => $product->name,
            'slug' => $product->slug,
            ],
        ]);
=======
        // Créer un nouvel avis
        Review::create([
            'user_id' => $request->user_id,
            'product_id' => $request->product_id,
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return redirect()->route('reviews.index')->with('success', 'Avis ajouté avec succès.');
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
    }

    // Afficher un avis spécifique
    public function show(Review $review)
    {
        return view('admin.reviews.show', compact('review'));
    }

    // Afficher le formulaire pour modifier un avis
    public function edit(Review $review)
    {
        $products = Product::all(); 
        $users = User::all(); 
        return view('admin.reviews.edit', compact('review', 'products', 'users'));
    }


    // Mettre à jour un avis existant
    public function update(Request $request, Review $review)
    {
        // Vérifier si l'utilisateur connecté est un administrateur
        $user = Auth::user(); // Utilisez Auth pour récupérer l'utilisateur connecté
        if ($user && $user->is_admin) {
            return redirect()->back()->with('error', "Les administrateurs ne peuvent pas modifier un avis.");
        }

        $request->validate([
            'user_id' => 'required|exists:users,id',
            'product_id' => 'required|exists:products,id',
            'rating' => 'required|numeric|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        // Mettre à jour les informations de l'avis
        $review->update([
            'user_id' => $request->user_id,
            'product_id' => $request->product_id,
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return redirect()->route('reviews.index')->with('success', 'Avis mis à jour avec succès.');
    }

    // Supprimer un avis
    public function destroy(Review $review)
    {
        $review->delete();
        return redirect()->route('reviews.index')->with('success', 'Avis supprimé avec succès.');
    }
}
