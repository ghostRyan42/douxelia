<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Payment;
use App\Enums\PaymentStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TransactionController extends Controller
{
    // Afficher toutes les transactions
    public function index()
    {
        $transactions = Transaction::with('payment')->paginate(10); 
        return view('admin.transactions.index', compact('transactions')); 
    }

    // Afficher les détails d'une transaction
    public function show($id)
    {
        $transaction = Transaction::with('payment')->findOrFail($id); 
        return view('admin.transactions.show', compact('transaction')); 
    }

    // Créer une nouvelle transaction
    public function create()
    {
        $payments = Payment::all(); 
        return view('admin.transactions.create', compact('payments')); 
    }

    // Enregistrer une nouvelle transaction
    public function store(Request $request)
    {
        // Validation des données
        $validated = $request->validate([
            'payment_id' => 'required|exists:payments,id',
            'amount' => 'required|numeric',
            'status' => 'required|in:pending,completed,canceled',
            'metadata' => 'nullable|string', 
        ]);
    
        // Si metadata est non vide, la convertir en tableau PHP
        $metadata = $request->metadata ? json_decode($request->metadata, true) : null;
    
        // Créer la transaction
        Transaction::create([
            'payment_id' => $request->payment_id,
            'amount' => $request->amount,
            'status' => $request->status,
            'metadata' => $metadata, 
        ]);
    
        // Redirection avec message de succès
        return redirect()->route('transactions.index')->with('success', 'Transaction créée avec succès');
    }
    
    

    

    // Modifier une transaction
    public function edit($id)
    {
        $transaction = Transaction::findOrFail($id); 
        $payments = Payment::all(); 
        return view('admin.transactions.edit', compact('transaction', 'payments')); 
    }

    // Mettre à jour une transaction
    public function update(Request $request, $id)
    {
        // Validation des données
        $validatedData = $request->validate([
            'payment_id' => 'required|exists:payments,id',
            'amount' => 'required|numeric|min:0',
            'status' => 'required|in:' . implode(',', PaymentStatus::getValues()),
            'metadata' => 'nullable|array',
        ]);

        // Trouver et mettre à jour la transaction
        $transaction = Transaction::findOrFail($id);
        $transaction->update($validatedData);

        // Retourner à la liste des transactions avec un message de succès
        return redirect()->route('transactions.index')->with('success', 'Transaction mise à jour avec succès.');
    }

    // Supprimer une transaction
    public function destroy($id)
    {
        $transaction = Transaction::findOrFail($id); 
        $transaction->delete(); 

        // Retourner à la liste des transactions avec un message de succès
        return redirect()->route('transactions.index')->with('success', 'Transaction supprimée avec succès.');
    }
}
