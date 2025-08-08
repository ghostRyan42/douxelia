<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Mail\NewArrivalsMail;
use App\Mail\PromotionsEmail;
use App\Models\Newsletter;
use App\Models\Product;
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

        if($promotion->is_active && !empty($promotion->products)){
            $this->sendPromotionsEmail($promotion->id);
        }

        $this->sendNewArrivalsEmail();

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

    public function sendNewArrivalsEmail()
    {
        $products = Product::where('product_status', 'new_arrival')
                        ->limit(6)
                        ->get();
        $users = User::where('is_active', true)->whereNot('isNewsLetter', false)->get();
        $newsletterMails = Newsletter::where('isVerified', true)->get();


        $userEmails = $users->pluck('email')->toArray();
        $newsletterEmails = $newsletterMails->pluck('email')->toArray();

        $mails = collect($userEmails)->merge($newsletterEmails)->unique();


        foreach ($mails as $email) {
            $user = $users->firstWhere('email', $email);
            $customer_name = $user ? $user->name : 'Cher(e) Client(e)';
            $subscriber = $newsletterMails->firstWhere('email', $email);
            $token = $user->newsletter_token ?? ($subscriber->verification_token ?? null);
            $unsubscribe_url = url('/newsletter/unsubscribe', ['token' => $token]);

            $data = [
                'customer_name' => $customer_name,
                'shop_url' => route('product.byCategory'),
                'unsubscribe_url'=>$unsubscribe_url,
                'products' => $products->map(function($product) {
                    return [
                        'id' => $product->id,
                        'name' => $product->name,
                        'price' => $product->reduce_price,
                        'image_url' => $product->image_url,
                        'url' => route('product.detail', $product->slug),
                        'badge' => 'Nouveau'
                    ];
                })
            ];

            Mail::to($email)->send(new NewArrivalsMail($data));
        }
    }

    public function sendPromotionsEmail($id)
    {
        $promotion = Promotion::with('products')->find($id);

        $products = $promotion->products;

        $users = User::where('is_active', true)->whereNot('isNewsLetter', false)->get();
        $newsletterMails = Newsletter::where('isVerified', true)->get();

        $userEmails = $users->pluck('email')->toArray();
        $newsletterEmails = $newsletterMails->pluck('email')->toArray();

        $mails = collect($userEmails)->merge($newsletterEmails)->unique();
        Log::info(json_encode($mails));
        $endDate = \Carbon\Carbon::parse($promotion->date_end);
        foreach ($mails as $email) {
            $user = $users->firstWhere('email', $email);
            $customer_name = $user ? $user->name : 'Cher(e) Client(e)';
            $subscriber = $newsletterMails->firstWhere('email', $email);
            $token = $user->newsletter_token ?? ($subscriber->verification_token ?? null);
            $unsubscribe_url = url('/newsletter/unsubscribe', ['token' => $token]);

            $data = [
                'customer_name' => $customer_name,
                'shop_url' => route('home').'#promotions_section',
                'promo_code' => $promotion->libelle,
                'days' => (int)now()->diffInDays($endDate),
                'hours' => (int)now()->diffInHours($endDate) % 24,
                'minutes' => (int)now()->diffInMinutes($endDate) % 60,
                'reduction' => $promotion->reduction_percent,
                'unsubscribe_url'=>$unsubscribe_url,
                'products' => $products->map(function ($product) use($promotion) {
                    return [
                        'id' => $product->id,
                        'name' => $product->name,
                        'old_price' => $product->price,
                        'new_price' => $product->reduce_price,
                        'discount_percentage' => $promotion->reduction_percent,
                        'savings' => $product->price - $product->reduce_price,
                        'image_url' => $product->image_url,
                        'url' => route('product.detail', $product->slug)
                    ];
                })
            ];


            Mail::to($email)->send(new PromotionsEmail($data));
        }
    }
}
