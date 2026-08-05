<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Mail\NewArrivalsMail;
use App\Mail\PromotionsEmail;
use App\Models\Newsletter;
use App\Models\Product;
use App\Services\NewsletterCampaignService;
use Illuminate\Http\Request;
use App\Models\Promotion;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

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
        $promotion = Promotion::with('products')->findOrFail($id);
        $allProducts = Product::with(['category', 'activePromotion'])
            ->where('status', 'active')
            ->where(function ($query) use ($id) {
                $query->whereNot('promo_id', $id)
                      ->orWhereNull('promo_id');
            })
            ->whereDoesntHave('activePromotion')
            ->get();
        return view('admin.promotions.edit', compact('promotion','allProducts'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'libelle' => 'required|string|max:255',
            'reduction_percent' => 'required|numeric|min:1|max:100',
            'date_start' => 'required|date',
            'date_end' => 'required|date|after:date_start',
            'is_active' => 'boolean',
            'products_to_remove' => 'nullable|string',
            'products_to_add' => 'nullable|string',
        ]);

        $promotion = Promotion::findOrFail($id);
        $promotion->update([
            'libelle' => $request->libelle,
            'reduction_percent' => $request->reduction_percent,
            'date_start' => $request->date_start,
            'date_end' => $request->date_end,
            'is_active' => $request->has('is_active'),
        ]);

        // Handle products to remove
        if ($request->filled('products_to_remove')) {
            $productsToRemove = json_decode($request->products_to_remove, true);
            $products = Product::whereIn('id', $productsToRemove)->get();
            foreach ($products as $product) {
                $product->update(['promo_id' => null]);
            }
        }

        // Handle products to add
        if ($request->filled('products_to_add')) {
            $productsToAdd = json_decode($request->products_to_add, true);
            $products = Product::whereIn('id', $productsToAdd)->get();
            foreach ($products as $product) {
                $product->update(['promo_id' => $promotion->id]);
            }
        }

        $promotion = Promotion::with('products')->findOrFail($id);

        if ($promotion->is_active && $promotion->products->isNotEmpty()) {
            try {
                $this->sendPromotionsEmail($promotion->id);
            } catch (\Throwable $e) {
                // Une campagne impossible (aucun destinataire, par exemple) ne
                // doit pas faire échouer l'enregistrement de la promotion.
                Log::warning('Campagne de promotion non déclenchée : '.$e->getMessage());

                return redirect()->route('promotions.index')
                    ->with('success', 'Promotion mise à jour avec succès !')
                    ->with('warning', "La campagne e-mail n'a pas pu être lancée : ".$e->getMessage());
            }
        }

        return redirect()->route('promotions.index')->with('success', 'Promotion mise à jour avec succès !');
    }

    public function show($id)
    {
        // Récupérer la promotion avec ses produits associés
        $promotion = Promotion::with('products')->findOrFail($id);

        // Retourner la vue avec la promotion et ses produits
        return view('admin.promotions.show', compact('promotion'));
    }

    public function destroy($id)
    {
        $promotion = Promotion::findOrFail($id);
        $promotion->delete();

        return redirect()->route('promotions.index')->with('success', 'Promotion supprimée avec succès !');

    }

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
