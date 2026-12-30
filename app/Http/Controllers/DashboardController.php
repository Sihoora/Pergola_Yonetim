<?php

namespace App\Http\Controllers;

use App\Enums\ProjeDurumu;
use App\Models\Project;
use App\Notifications\MentionNotification;
use App\Notifications\SurecIlerlemeBildirimi;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function home(Request $request)
    {
        $okunmamis = $request->user()->unreadNotifications()->latest()->get();

        return view('admin.include.home', [
            'surecBildirimleri' => $okunmamis->where('type', SurecIlerlemeBildirimi::class),
            'bahsedilmeler' => $okunmamis->where('type', MentionNotification::class),
            'projeSayilari' => Project::query()
                ->toBase()
                ->selectRaw('durum, count(*) as toplam')
                ->groupBy('durum')
                ->pluck('toplam', 'durum'),
            'durumlar' => ProjeDurumu::cases(),
        ]);
    }
}
