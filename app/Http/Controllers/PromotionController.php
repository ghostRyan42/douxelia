<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Promotion;


class PromotionController extends Controller
{
    // public function __construct()
    // {
    // $this->middleware(function ($request, $next) {
    //     if (!auth()->user() || !auth()->user()->is_admin) {
    //         return redirect()->route('admin.promotions.index')->with('error', 'Accès refusé !');
    //     }
    //     return $next($request);
    // });
    // }

    public function index()
    {
        $promotions = Promotion::orderBy('date_start', 'desc')->paginate(10);
        return view('admin.promotions.index', compact('promotions'));
    }

    public function create()
    {
        return view('admin.promotions.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'libelle' => 'required|string|max:255',
            'reduction_percent' => 'required|numeric|min:1|max:100',
            'date_start' => 'required|date',
            'date_end' => 'required|date|after:date_start',
        ]);

        Promotion::create([
            'libelle' => $request->libelle,
            'reduction_percent' => $request->reduction_percent,
            'date_start' => $request->date_start,
            'date_end' => $request->date_end,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('promotions.index')->with('success', 'Promotion ajoutée avec succès !');
    }

    public function toggle($id)
    {
        if (!auth()->user() || !auth()->user()->is_admin) {
            return redirect()->route('promotions.index')->with('error', 'Accès refusé !');
        }
    
        $promotion = Promotion::findOrFail($id);
        $promotion->is_active = !$promotion->is_active;
        $promotion->save();
    
        return redirect()->route('promotions.index')->with('success', 'Statut de la promotion mis à jour !');
    }

    public function edit($id)
    {
        $promotion = Promotion::findOrFail($id);
        return view('admin.promotions.edit', compact('promotion'));
    }

    public function update(Request $request, $id)
    {
        // dd($request->all());
        $request->validate([
            'libelle' => 'required|string|max:255',
            'reduction_percent' => 'required|numeric|min:1|max:100',
            'date_start' => 'required|date',
            'date_end' => 'required|date|after:date_start',
        ]);

        $promotion = Promotion::findOrFail($id);
        $promotion->update([
            'libelle' => $request->libelle,
            'reduction_percent' => $request->reduction_percent,
            'date_start' => $request->date_start,
            'date_end' => $request->date_end,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('promotions.index')->with('success', 'Promotion mise à jour avec succès !');
    }

    public function show($id)
    {
<<<<<<< HEAD
        $promotion = Promotion::findOrFail($id);
        return view('admin.promotions.show', compact('promotion'));
=======
        // Récupérer la promotion avec ses produits associés
    $promotion = Promotion::with('products')->findOrFail($id);

    // Retourner la vue avec la promotion et ses produits
    return view('admin.promotions.show', compact('promotion'));
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
    }

    public function destroy($id)
    {
        $promotion = Promotion::findOrFail($id);
        $promotion->delete();

        return redirect()->route('promotions.index')->with('success', 'Promotion supprimée avec succès !');

    }

}
