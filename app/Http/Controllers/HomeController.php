<?php

namespace App\Http\Controllers;

use App\Enums\Product_status;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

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
<<<<<<< HEAD

        foreach ($newArrivals as $product) {
            $product->active_promotion = !empty($product->activePromotion());
        }
=======
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
        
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

<<<<<<< HEAD

=======
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
        $topDeal = Product::where('status', 'active')->where('product_status', Product_status::SALES->value)
                    ->whereHas('activePromotion', function ($query) {
                        $query->where('date_start', '<=', now())
                            ->where('date_end', '>=',  now());
                    })
                    ->get()[0] ?? $promotedProducts->last();

        // dd($topDeal, $promotedProducts);

        return view('home',compact('categories','trendingProducts','newArrivals','featuredProducts','promotedProducts','topDeal'));
    }
}
