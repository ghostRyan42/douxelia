<?php

namespace App\Http\Controllers;

use App\Enums\Product_status;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Inertia\Inertia;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        // $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $categories = Category::all();
    
        $trendingProducts = Product::where('status', 'active')
            ->where('product_status', Product_status::TRENDING->value)
            ->latest()
            ->take(5)
            ->get();
        
        $newArrivals = Product::where('status', 'active')
            ->where('product_status', Product_status::NEW_ARRIVAL->value)
            ->latest()
            ->take(4)
            ->get();

        foreach ($newArrivals as $product) {
            $product->active_promotion = !empty($product->activePromotion());
        }
        
        $featuredProducts = Product::where('status', 'active')
            ->where('product_status', Product_status::FEATURED->value)
            ->latest()
            ->take(5)
            ->get();

        $promotedProducts = Product::where('status', 'active')
            ->whereHas('activePromotion', function ($query) {
                $query->where('date_start', '<=', now())
                      ->where('date_end', '>=', now());
            })
            ->latest()
            ->take(5)
            ->get();

        $topDeal = Product::where('status', 'active')->where('product_status', Product_status::SALES->value)
                    ->whereHas('activePromotion', function ($query) {
                        $query->where('date_start', '<=', now())
                            ->where('date_end', '>=',  now());
                    })
                    ->get()[0] ?? $promotedProducts->last();

        // dd($topDeal, $promotedProducts);

        $statusMap = collect(Product_status::cases())
            ->mapWithKeys(fn ($statut) => [$statut->value => $statut->label()]);

        return Inertia::render('Home', compact('categories','trendingProducts','newArrivals','featuredProducts','promotedProducts','topDeal','statusMap'));
    }
}
