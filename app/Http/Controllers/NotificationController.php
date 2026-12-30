<?php

namespace App\Http\Controllers;

use App\Notifications\MentionNotification;
use App\Notifications\SurecIlerlemeBildirimi;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    /**
     * Bildirimi okundu yapar ve ilgili sayfayı açar.
     */
    public function ac(Request $request, string $id)
    {
        $bildirim = $request->user()->notifications()->findOrFail($id);
        $bildirim->markAsRead();

        return redirect($bildirim->data['url'] ?? route('dashboard'));
    }

    public function markAllAsRead(Request $request)
    {
        $tur = match ($request->input('tur')) {
            'surec' => SurecIlerlemeBildirimi::class,
            'bahsedilme' => MentionNotification::class,
            default => null,
        };

        $request->user()->unreadNotifications()
            ->when($tur, fn ($sorgu) => $sorgu->where('type', $tur))
            ->update(['read_at' => now()]);

        return back();
    }
}
