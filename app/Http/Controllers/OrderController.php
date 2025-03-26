<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Payment;
use App\Models\User;
use App\Http\Requests\OrderRequest; 
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // Afficher la liste des commandes
    public function index()
    {
        $orders = Order::with(['user', 'orderItems', 'payment'])->paginate(10);
        return view('admin.orders.index', compact('orders'));
    }

    // Afficher les détails d'une commande
    public function show($id)
    {
        $order = Order::with(['user', 'orderItems.product', 'payment'])->findOrFail($id);
        return view('admin.orders.show', compact('order'));
    }

    // Créer une nouvelle commande
    public function create()
    {
        $users = User::all(); 
        return view('admin.orders.create', compact('users'));

    }

    // Enregistrer une nouvelle commande
    public function store(Request $request)
    {
        // Validation de la commande
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'status' => 'required|in:pending,completed,canceled', // Exemple de validation de statut
            'total_price' => 'required|numeric',
        ]);

        $order = Order::create($validated);


        return redirect()->route('orders.show', $order->id)->with('success', 'Commande créée avec succès.');
    }

    // Modifier une commande existante
    public function edit($id)
    {
        $order = Order::findOrFail($id);
          // Récupère tous les utilisateurs pour remplir le sélecteur d'utilisateur
        $users = User::all();
  
        return view('admin.orders.edit', compact('order', 'users'));
        
    }

    // Mettre à jour une commande existante
    public function update(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:pending,completed,canceled',
            'total_price' => 'required|numeric',
        ]);

        $order->update($validated);

        return redirect()->route('orders.show', $order->id)->with('success', 'Commande mise à jour avec succès.');
    }

    // Supprimer une commande
    public function destroy($id)
    {
        $order = Order::findOrFail($id);
        $order->delete();

        return redirect()->route('orders.index')->with('success', 'Commande supprimée avec succès.');
    }
}
