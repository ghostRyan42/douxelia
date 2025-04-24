<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $notifications = Auth::user()->notifications;
        return view('notifications.template', compact('notifications'));
    }

    public function allnotifdata()
    {
        $notifications = Auth::user()->unreadNotifications;
        return response()->json([
            'success' => true,
            'notifications' => $notifications
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function markAsRead($id)
    {
        $notification = Auth::user()->notifications->where('id',$id);
        $notification->markAsRead();
        return response()->json([
            'success' => true,
            'message' => 'Notification marqué comme lue'
        ]);
    }

    public function markAllAsRead()
    {
        $notifications = Auth::user()->unreadNotifications;
        $notifications->markAsRead();
        return response()->json([
            'success' => true,
            'message' => 'Toutes les notifications ont été marquées comme lues'
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function deleteNotification($id)
    {
        $notification = Auth::user()->notifications->where('id',$id);
        $notification->delete();
        return response()->json([
            'success' => true,
            'message' => 'Notification supprimée avec succès'
        ]);
    }

    public function deleteAllNotifications($id)
    {
        $notifications = Auth::user()->notifications;
        $notifications->delete();
        return response()->json([
            'success' => true,
            'message' => 'Toutes les notifications ont été supprimées avec succès'
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
