<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    /**
     * Liste des notifications de l'utilisateur connecté.
     */
    public function index()
    {
        $notifications = Notification::where('user_id', Auth::id())
            ->orderBy('date_envoi', 'desc')
            ->paginate(20);

        return view('notifications.index', compact('notifications'));
    }

    /**
     * Marquer une notification comme lue.
     */
    public function markAsRead(Notification $notification)
    {
        $this->authorizeNotification($notification);
        $notification->update(['lu' => true]);

        return back()->with('success', 'Notification marquée comme lue.');
    }

    /**
     * Marquer TOUTES les notifications comme lues.
     */
    public function markAllAsRead()
    {
        Notification::where('user_id', Auth::id())
            ->where('lu', false)
            ->update(['lu' => true]);

        return back()->with('success', 'Toutes les notifications ont été marquées comme lues.');
    }

    /**
     * Supprimer une notification.
     */
    public function destroy(Notification $notification)
    {
        $this->authorizeNotification($notification);
        $notification->delete();

        return back()->with('success', 'Notification supprimée.');
    }

    /**
     * Supprimer toutes les notifications lues.
     */
    public function destroyAll()
    {
        Notification::where('user_id', Auth::id())
            ->where('lu', true)
            ->delete();

        return back()->with('success', 'Notifications lues supprimées.');
    }

    /**
     * Nombre de notifications non lues — pour le badge navbar (appel AJAX).
     */
    public function count()
    {
        $count = Notification::where('user_id', Auth::id())
            ->where('lu', false)
            ->count();

        return response()->json(['count' => $count]);
    }

    // =========================================================
    //  Stubs inutilisés (compatibilité resource)
    // =========================================================
    public function create()                                              { abort(404); }
    public function store(Request $request)                               { abort(404); }
    public function show(Notification $notification)                      { abort(404); }
    public function edit(Notification $notification)                      { abort(404); }
    public function update(Request $request, Notification $notification)  { abort(404); }

    // =========================================================
    //  Helper privé
    // =========================================================
    private function authorizeNotification(Notification $notification): void
    {
        if ($notification->user_id !== Auth::id()) {
            abort(403, 'Accès non autorisé.');
        }
    }
}