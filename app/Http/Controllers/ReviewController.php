<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    // Afficher tous les avis
    public function index()
    {
        // Récupérer tous les avis avec les informations sur l'utilisateur et le produit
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
        // Validation des données envoyées
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'product_id' => 'required|exists:products,id',
            'rating' => 'required|numeric|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        // Créer un nouvel avis
        $review = new Review();
        $review->user_id = $request->user_id;
        $review->product_id = $request->product_id;
        $review->rating = $request->rating;
        $review->comment = $request->comment;
        $review->save();

        return redirect()->route('reviews.index')->with('success', 'Avis ajouté avec succès.');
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
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'product_id' => 'required|exists:products,id',
            'rating' => 'required|numeric|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        // Mettre à jour les informations de l'avis
        $review->user_id = $request->user_id;
        $review->product_id = $request->product_id;
        $review->rating = $request->rating;
        $review->comment = $request->comment;
        $review->save();

        return redirect()->route('reviews.index')->with('success', 'Avis mis à jour avec succès.');
    }

    // Supprimer un avis
    public function destroy(Review $review)
    {
        $review->delete();
        
        return redirect()->route('reviews.index')->with('success', 'Avis supprimé avec succès.');
    }
}
