<?php

namespace App\Http\Controllers;

use App\Enums\PaymentMethod;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Payment;
use App\Models\User;
use App\Http\Requests\OrderRequest;
use App\Models\Cart;
use App\Models\UserDetails;
<<<<<<< HEAD
use App\Notifications\CommandeNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
=======
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
use Illuminate\Support\Facades\Redirect;

class OrderController extends Controller
{
    // Afficher la liste des commandes
    public function index(Request $request)
    {
        $query = Order::with(['user', 'orderItems.product', 'payment']);
        
        // Filtrage par statut si demandé
        if ($request->has('status') && !empty($request->status)) {
            $query->where('status', $request->status);
        }
        
        // Recherche par ID, nom client ou email
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('id', 'like', "%{$search}%")
                  ->orWhereHas('user', function($qu) use ($search) {
                      $qu->where('name', 'like', "%{$search}%")
                         ->orWhere('last_name', 'like', "%{$search}%")
                         ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }
        
        // Tri des commandes
        $sort = $request->get('sort', 'created_at');
        $direction = $request->get('direction', 'desc');
        $query->orderBy($sort, $direction);
        
        // Paginer les résultats
        $orders = $query->paginate(10)->withQueryString();
        
        // Obtenir des statistiques pour le tableau de bord
        $totalOrders = Order::count();
        $pendingOrders = Order::where('status', 'pending')->count();
        $processingOrders = Order::where('status', 'processing')->count();
        
        return view('admin.orders.index', compact(
            'orders', 
            'totalOrders', 
            'pendingOrders', 
            'processingOrders'
        ));
    }
    public function clientOrder()
    {
        $userId = Auth::id();
        $user= User::with('details')->findOrFail($userId);

        $cartItems = Cart::where('user_id', $userId)->with('product')->get();
        $subtotal = $cartItems->sum(function ($item) {
            return $item->quantity * ($item->product->reduce_price ?? $item->product->price);
        });


        $cartDetails = $cartItems->map(function ($item) {
            return [
                'id' => $item->id,
                'product_id' => $item->product_id,
                'product_name' => $item->product->name,
                'product_price' =>$item->product->reduce_price ?? $item->product->price,
                'quantity' => $item->quantity,
                'total_price' => $item->quantity * ($item->product->reduce_price ? $item->product->reduce_price : $item->product->price),
                'is_favorite' => $item->product->is_favorite,
                'image' => $item->product->image_url ?? $item->product->image,
            ];
        });
        // dd($cartDetails, $subtotal, $user);
        
        return view('order.index', compact('cartDetails', 'subtotal', 'user'));
    }

    public function storeClientOrder(Request $request)
    {
        // dd($request->all());
        // dd( PaymentMethod::from($request->paymentMethod));

        $validated = $request->validate([
            'last_name' => 'required|string|max:255',
            'company_name'=>'nullable|string|max:255',
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address_line1' => 'required|string|max:255',
            'commune' => 'nullable|string|max:255',
            'order_notes' => 'nullable|string|max:1000',
            'paymentMethod' => 'required',
        ], [
            'last_name.required' => 'Le prénom est requis.',
            'name.required' => 'Le nom est requis.',
            'phone.required' => 'Le numéro de téléphone est requis.',
            'address_line1.required' => 'L\'adresse est requise.',
            'commune.max' => 'La commune ne doit pas dépasser 255 caractères.',
            'order_notes.max' => 'Les notes de commande ne doivent pas dépasser 1000 caractères.',
            'paymentMethod.required' => 'La méthode de payment est requise'
        ]);

        DB::beginTransaction();

        try {
            $userId = Auth::id();
            $user = User::with('cart.product.details')->find($userId);

            $userDetails = UserDetails::firstOrNew(['user_id' => $userId]);
            $userDetails->fill($validated);
            $userDetails->address_line2 = $request->commune ?? null;
            $userDetails->save();

            $user->name = $request->name;
            $user->last_name = $request->last_name;
            $user->save();

            $order = new Order();
            $order->user_id = $userId;
            $order->payment_method =  PaymentMethod::from($request->paymentMethod)->value;
            $order->total_price = 0; 

            $order->save();

            $totalPrice = 0;
            $cart = $user->cart;

            foreach ($cart as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product->id,
                    'quantity' => $item->quantity,
                    'price' => $item->quantity * ($item->product->reduce_price ?? $item->product->price),
                    'size' => $item->size ?? null,
                    'color' => $item->color ?? null,
                ]);

                $totalPrice += $item->quantity * ($item->product->reduce_price ?? $item->product->price);
            }

            $order->total_price = $request->total_amount ?? $totalPrice;
            $order->save();

<<<<<<< HEAD
            $admins = User::where('is_admin', true)->get();
            Notification::send($admins, new CommandeNotification($order, 'commande_effectuee'));

=======
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
            Cart::clearCartForUser($userId);
            DB::commit();

            return redirect()->route('home')->with('success', 'Commande enrégistrée avec succès.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Une erreur est survenue lors de la création de la commande ');
        }
    }


    // Afficher les détails d'une commande
<<<<<<< HEAD
    public function show(Request $request,$id)
    {
        $order = Order::with(['user.orders', 'orderItems.product', 'payment'])->findOrFail($id);

        if ($request->has('notifId')) {
            $notifId = $request->notifId;
            $notification = Auth::user()->unreadNotifications->where('id', $notifId)->first();
            if ($notification) {
                $notification->markAsRead();
            }
        }
=======
    public function show($id)
    {
        $order = Order::with(['user.orders', 'orderItems.product', 'payment'])->findOrFail($id);
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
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
        $order = Order::with(['user.orders','orderItems'])->findOrFail($id);
        // dd($order);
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
