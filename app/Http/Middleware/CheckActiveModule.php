<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class CheckActiveModule
{
    /**
     * @param string $requestedModuleSlug (Contoh: 'helpdesk')
     */
    public function handle(Request $request, Closure $next, string $requestedModuleSlug): Response
    {
        // 1. Cek Login
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // 2. Ambil Modul yang sedang aktif di Session
        // Kita butuh SLUG/NAME-nya, bukan cuma ID-nya.
        $currentModuleSlug = session('active_modul_id'); 
        $modul_aplikasi = \App\Models\ModulAplikasiModel::where('url', strtolower($requestedModuleSlug))->first()->id;
        

        // 3. Bandingkan (String vs String)
        if ($currentModuleSlug === $modul_aplikasi) {
            return $next($request);
        }

        // Jika user adalah Superadmin (ID 2), mungkin mau di-bypass?
        // if (session('active_role_id') == 2) return $next($request);

        abort(403, 'Anda harus masuk ke modul ' . ucfirst($requestedModuleSlug) . ' terlebih dahulu.');
    }
}