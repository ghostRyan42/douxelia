<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Config;


class ConfigurationController extends Controller
{
    public function index()
    {
        $configs = Config::all(); 
        return view('admin.configurations.index', compact('configs'));
    }

    public function updateAll(Request $request)
    {
        foreach ($request->configurations as $label => $numero) {
           if (is_numeric($numero)) {
                Config::updateOrCreate(
                    ['label' => $label],
                    ['numero' => (int) $numero]  
                );
            } else {
               
                return redirect()->route('configurations.index')->with('error', 'La valeur de numero n\'est pas valide.');
            }
        }
    
        return redirect()->route('configurations.index')->with('success', 'Configurations mises à jour avec succès.');
    }
    
    public function dispositionPreview($disposition)
    {
        // Implémenter la logique pour retourner l'aperçu de la disposition
        // Chaque disposition pourrait correspondre à un modèle ou à un rendu spécifique
        $previewContent = '';
    
        switch ($disposition) {
            case 'preloader':
                $previewContent = '<div class="preloader">Prévisualisation du Preloader</div>';
                break;
            case 'first_banner':
                $previewContent = '<div class="first-banner">Prévisualisation du First Banner</div>';
                break;
            case 'latest_prods':
                $previewContent = '<div class="latest-products">Prévisualisation des Latest Products</div>';
                break;
            case 'product_details':
                $previewContent = '<div class="product-details">Prévisualisation des Product Details</div>';
                break;
            case 'categ_layout':
                $previewContent = '<div class="category-layout">Prévisualisation du Category Layout</div>';
                break;
            default:
                $previewContent = '<p class="text-danger">Aucun aperçu disponible.</p>';
        }
    
        return response()->json(['preview' => $previewContent]);
    }
     
}
