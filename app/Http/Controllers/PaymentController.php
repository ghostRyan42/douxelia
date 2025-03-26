<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Order;
use App\Enums\PaymentStatus;
use App\Enums\PaymentMethod;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    // Affiche la liste des paiements
    public function index()
    {
        $payments = Payment::with('order')->paginate(10);  // Charger aussi les informations de la commande associée
        return view('admin.payments.index', compact('payments'));
    }

    // Affiche un paiement spécifique
    public function show($id)
    {
        $payment = Payment::with('order', 'transactions')->findOrFail($id);  // Charger aussi les transactions liées
        return view('admin.payments.show', compact('payment'));
    }

    // Affiche le formulaire de création d'un paiement
    public function create()
    {
        $orders = Order::select('id')->get();
        $paymentMethods = PaymentMethod::cases();
        $paymentStatuses = PaymentStatus::cases();
    
        return view('admin.payments.create', compact('orders', 'paymentMethods', 'paymentStatuses'));
    }
    

    // Enregistre un nouveau paiement
    public function store(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'amount' => 'required|numeric|min:0',
            'status' => 'required|in:' . implode(',', array_column(PaymentStatus::cases(), 'value')),
            'payment_method' => 'required|in:' . implode(',', array_column(PaymentMethod::cases(), 'value')),
        ]);
        
    
        $payment = Payment::create($request->all());
    
        return redirect()->route('payments.index')->with('success', 'Paiement créé avec succès.');
    }
    

    // Affiche le formulaire d'édition d'un paiement
    public function edit($id)
    {
        $payment = Payment::findOrFail($id);
        $orders = Order::all();
        return view('admin.payments.edit', compact('payment', 'orders'));
    }

    // Met à jour un paiement spécifique
    public function update(Request $request, $id)
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'amount' => 'required|numeric|min:0',
            'status' => 'required|in:' . implode(',', PaymentStatus::getValues()),
            'payment_method' => 'required|in:' . implode(',', PaymentMethod::getValues()),
        ]);

        $payment = Payment::findOrFail($id);
        $payment->update($request->all());

        return redirect()->route('payments.index')->with('success', 'Paiement mis à jour avec succès.');
    }

    // Supprime un paiement spécifique
    public function destroy($id)
    {
        $payment = Payment::findOrFail($id);
        $payment->delete();

        return redirect()->route('payments.index')->with('success', 'Paiement supprimé avec succès.');
    }
}
