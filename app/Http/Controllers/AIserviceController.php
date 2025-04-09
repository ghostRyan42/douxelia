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

        $response = Http::withToken(env('OPENROUTER_API_KEY'))->withOptions(['verify' => false])
            ->post('https://openrouter.ai/api/v1/chat/completions', [
                'model' => 'deepseek/deepseek-chat-v3-0324:free',
                'messages' => [
                    ['role' => 'user', 'content' => $prompt]
                ],
            ]);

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

        $response = Http::withToken(env('OPENROUTER_API_KEY'))->withOptions(['verify' => false])
            ->post('https://openrouter.ai/api/v1/chat/completions', [
                'model' => 'deepseek/deepseek-chat-v3-0324:free',
                'messages' => [
                    ['role' => 'user', 'content' => $prompt]
                ],
            ]);

        if ($response->successful()) {
            $description = $response->json()['choices'][0]['message']['content'] ?? 'Pas de description générée';
            return response()->json(['description' => $description]);
        } else {
            return response()->json(['error' => 'Erreur dans l’appel AI'], 500);
        }
    }

}
