<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RolAtanmisOlmali
{
    /**
     * Kayıt olan kullanıcı, yönetici rol atayana kadar panele giremez.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()->roles->isEmpty()) {
            return response()->view('admin.include.rol_bekleniyor', status: 403);
        }

        return $next($request);
    }
}
