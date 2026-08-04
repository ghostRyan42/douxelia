<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AIserviceController extends Controller
{
    public function generateProduitDescription(Request $request)
    {
        $productName = $request->input('product_name');
        $category = $request->input('category');

        $prompt = "Rédige une description commerciale attractive pour un produit appelé \"$productName\" dans la catégorie \"$category\".";

        $response = $this->ask($prompt);

            if ($response->successful()) {
                $description = $response->json()['choices'][0]['message']['content'] ?? 'Pas de description générée';
                return response()->json(['description' => $description]);
            } else {
                return response()->json(['error' => 'Erreur dans l’appel API', 'details' => $response->body()], 500);
            }
    }

    public function generateCategDescription(Request $request)
    {
        $category = $request->input('category_name');

        $prompt = "Rédige une description commerciale intéressante et assez concise et pas trop longue pour une catégorie appélée \"$category\", sans emoji.";

        $response = $this->ask($prompt);

        if ($response->successful()) {
            $description = $response->json()['choices'][0]['message']['content'] ?? 'Pas de description générée';
            return response()->json(['description' => $description]);
        } else {
            return response()->json(['error' => 'Erreur dans l’appel AI'], 500);
        }
    }

    /**
     * Un seul point d'appel au fournisseur : la configuration est lue via
     * config() pour rester valide quand `config:cache` est actif.
     */
    private function ask(string $prompt)
    {
        return Http::withToken(config('services.openrouter.key'))
            ->withOptions(['verify' => false])
            ->post(config('services.openrouter.url'), [
                'model' => config('services.openrouter.model'),
                'messages' => [
                    ['role' => 'user', 'content' => $prompt],
                ],
            ]);
    }
}
