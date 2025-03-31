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
    
        $trendingProducts = Product::whereHas('statuses', function ($query) {
            $query->where('status', Product_status::TRENDING->value);
        })->take(5)->get();

        $newArrivals = Product::whereHas('statuses', function ($query) {
            $query->where('status', Product_status::NEW_ARRIVAL->value);
        })->take(5)->get();

        $featuredProducts = Product::whereHas('statuses', function ($query) {
            $query->where('status', Product_status::FEATURED->value);
        })->take(5)->get();

        return view('home',compact('categories','trendingProducts','newArrivals','featuredProducts'));
    }
}
