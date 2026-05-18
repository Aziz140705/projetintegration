<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    /**
     * Liste toutes les notifications de l'utilisateur connecte
     */
    public function index()
    {
        $notifications = Notification::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('notifications.index', compact('notifications'));
    }

    /**
     * Marquer une notification comme lue
     */
    public function marquerCommeLu(Notification $notification)
    {
        if ($notification->user_id !== auth()->id()) {
            abort(403);
        }

        $notification->update(['lu' => true]);

        return back()->with('success', 'Notification marquee comme lue.');
    }

    /**
     * Marquer toutes les notifications comme lues
     */
    public function lireTout()
    {
        Notification::where('user_id', auth()->id())
            ->where('lu', false)
            ->update(['lu' => true]);

        return back()->with('success', 'Toutes les notifications ont ete marquees comme lues.');
    }

    /**
     * Supprimer une notification
     */
    public function destroy(Notification $notification)
    {
        if ($notification->user_id !== auth()->id()) {
            abort(403);
        }

        $notification->delete();

        return back()->with('success', 'Notification supprimee.');
    }

    /**
     * Supprimer toutes les notifications
     */
    public function supprimerTout()
    {
        Notification::where('user_id', auth()->id())->delete();

        return back()->with('success', 'Toutes les notifications ont ete supprimees.');
    }
}