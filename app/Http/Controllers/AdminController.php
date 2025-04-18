<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Product;
use App\Models\User;
use App\Models\Order;
use App\Models\Category;
use App\Models\Review;


class AdminController extends Controller
{


    public function dashboard()
    {
        // Compter les éléments de chaque table
        $totalProducts = Product::whereMonth('created_at', now()->month)
        ->whereYear('created_at', now()->year)
        ->count();

$totalUsers = User::whereMonth('created_at', now()->month)
  ->whereYear('created_at', now()->year)
  ->count();

$totalCategories = Category::whereMonth('created_at', now()->month)
           ->whereYear('created_at', now()->year)
           ->count();

$totalReviews = Review::whereMonth('created_at', now()->month)
      ->whereYear('created_at', now()->year)
      ->count();

    
        // Récupérer les 10 derniers produits
        $products = Product::latest()->limit(10)->get(); 
    
        
         // Somme des prix des commandes pour ce mois
    $totalRevenue = Order::whereMonth('created_at', now()->month)
    ->whereYear('created_at', now()->year)
    ->sum('total_price'); 
    
    $monthlyEarnings = [];
    for ($month = 1; $month <= 12; $month++) {
        $earnings = Order::whereMonth('created_at', $month)
            ->whereYear('created_at', now()->year)
            ->sum('total_price');

        $monthlyEarnings[] = $earnings ?: 0; 
    }

// Nombre total de commandes pour ce mois
$totalDeals = Order::whereMonth('created_at', now()->month)
  ->whereYear('created_at', now()->year)
  ->count();   

// Récupérer les 5 dernières commandes triées par date de création
$recentOrders = Order::orderBy('created_at', 'desc')->take(5)->get();
    
     
        return view('admin.dashboard', compact(
            'totalProducts', 
            'totalUsers', 
            'totalCategories', 
            'products', 
            'totalRevenue', 
            'totalDeals', 
            'recentOrders', 
            'totalReviews',
            'monthlyEarnings',
        ));
    }
    
}


