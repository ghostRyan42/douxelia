<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\User;
use App\Models\Order;
use App\Models\Category;
use App\Models\Config;


class DashboardController extends Controller
{
    public function index()
    {
        // Compter les éléments de chaque table
        $totalProducts = Product::count(); 
        $totalUsers = User::count(); 
        $totalOrders = Order::count(); 
        $totalCategories = Category::count(); 
        
        // Récupérer les 10 derniers produits
        $products = Product::latest()->limit(10)->get(); 
        $userLoginChart = User::selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();
        $orderChart = Order::selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();


        // Retourner la vue avec les données
        return view('admin.dashboard', compact('totalProducts', 'totalUsers', 'totalOrders', 'totalCategories', 'products'));
    }


public function showConfigPage()
{
    return view('admin.config', [
        'headerConfig' => Config::where('label', 'header')->first(),
        'aboutConfig' => Config::where('label', 'about')->first(),
    ]);
}

}

