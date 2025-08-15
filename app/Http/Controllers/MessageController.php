<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use App\Notifications\MessageNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;

class MessageController extends Controller
{
    public function store (Request $request){

        $request->validate([
            'nom' => 'nullable|string|max:255',
            'user_id'=>'nullable',
            'message' => 'required|string',
            'email' => 'nullable|string',
        ]);

        if($request->user_id){
            $user = User::find($request->user_id);
            $nom = $user->name . ' ' . $user->last_name;
            $email = $user->email;
        }else{
            $nom = $request->nom;
            $email = $request->email;
        }

        $message = Message::create([
            'nom' => $nom,
            'email' => $email,
            'message' => $request->message,
            'user_id' => $request->user_id
        ]);

        $admins = User::where('is_admin', true)->get();
        if ($admins) {
            Notification::send($admins, new MessageNotification($message));
        }
        return redirect()->route('aboutUs')->with('success', 'Votre message a été envoyé.');
    }

    public function index(Request $request)
    {
        $query = Message::query();

        // Recherche générale (nom, email, message)
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function ($q) use ($searchTerm) {
                $q->where('nom', 'like', "%{$searchTerm}%")
                  ->orWhere('email', 'like', "%{$searchTerm}%")
                  ->orWhere('message', 'like', "%{$searchTerm}%");
            });
        }

        // Filtre par date de début
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        // Filtre par date de fin
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // Filtre par présence d'email
        if ($request->filled('has_email')) {
            if ($request->has_email == '1') {
                $query->whereNotNull('email')->where('email', '!=', '');
            } elseif ($request->has_email == '0') {
                $query->where(function ($q) {
                    $q->whereNull('email')->orWhere('email', '=', '');
                });
            }
        }

        // Tri des résultats
        $sort = $request->get('sort', 'created_at_desc');
        switch ($sort) {
            case 'created_at_asc':
                $query->orderBy('created_at', 'asc');
                break;
            case 'nom_asc':
                $query->orderBy('nom', 'asc');
                break;
            case 'nom_desc':
                $query->orderBy('nom', 'desc');
                break;
            case 'created_at_desc':
            default:
                $query->orderBy('created_at', 'desc');
                break;
        }


        $messages = $query->paginate(10);

        
        $totalMessages = Message::count();
        $todayMessages = Message::whereDate('created_at', today())->count();
        $weekMessages = Message::where('created_at', '>=', now()->startOfWeek())->count();

        return view('admin.messages.index', compact(
            'messages',
            'totalMessages',
            'todayMessages',
            'weekMessages'
        ));
    }


    public function show($id){
        $message = Message::find($id);
        if(!$message) {
            return redirect()->route('messages.index')->with('error', 'Message non trouvé.');
        }
        return view('admin.messages.show', compact('message'));
    }

    public function destroy($id){
        $message = Message::find($id);
        if(!$message) {
            return redirect()->route('messages.index')->with('error', 'Message non trouvé.');
        }
        $message->delete();
        return redirect()->route('messages.index')->with('success', 'Message supprimé avec succès.');

    }

     /**
     * Recherche AJAX pour auto-complétion
     */
    public function searchAjax(Request $request)
    {
        if (!$request->filled('term')) {
            return response()->json([]);
        }

        $term = $request->term;
        $messages = Message::where('nom', 'like', "%{$term}%")
                          ->orWhere('email', 'like', "%{$term}%")
                          ->limit(10)
                          ->get(['id', 'nom', 'email', 'created_at']);

        $results = $messages->map(function ($message) {
            return [
                'id' => $message->id,
                'label' => $message->nom . ($message->email ? " ({$message->email})" : ''),
                'value' => $message->nom,
                'email' => $message->email,
                'date' => $message->created_at->format('d/m/Y H:i')
            ];
        });

        return response()->json($results);
    }

}
