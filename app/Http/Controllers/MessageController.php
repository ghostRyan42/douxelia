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
            'nom' => 'required|string|max:255',
            'message' => 'required|string',
        ]);
        $message = Message::create([
            'nom' => $request->nom,
            'message' => $request->message,
        ]);

        $admins = User::where('is_admin', true)->get();
        if ($admins) {
            Notification::send($admins, new MessageNotification($message));
        }
        return back()->with('success', 'Votre message a été envoyé.');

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
