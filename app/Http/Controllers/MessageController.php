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

    public function index (){
        $messages = Message::query()->paginate(10);
        return view('admin.messages.index',compact('messages'));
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
}
