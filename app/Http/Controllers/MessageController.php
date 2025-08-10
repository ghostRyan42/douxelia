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
}
