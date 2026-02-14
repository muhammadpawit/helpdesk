<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class CheckActiveRole
{
    /**
     * Handle an incoming request.
     * @param  string  ...$roles  (Parameter nama role, misal: superadmin,hris)
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // 1. Cek Login
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // 2. Cek apakah ada Role yang sedang "dipilih/aktif"
        $activeRoleId = session('active_role_id');
        
        if (!$activeRoleId) {
            // Kalau tidak ada role aktif, lempar ke halaman pemilihan role atau 403
            abort(403, 'Anda belum memilih role aktif.');
        }

        // 3. Validasi: Apakah Active Role ID ini memiliki nama yang diizinkan?
        // Query ini sangat ringan (pakai exists)
        $hasAccess = $request->user()
            ->roles() // Asumsi relasi user ke roles
            ->where('id', $activeRoleId) // Filter hanya role yang sedang aktif
            ->whereIn('name', $roles)    // Cek apakah namanya sesuai izin route
            ->exists();

        if ($hasAccess) {
            return $next($request);
        }

        abort(403, 'Role aktif Anda tidak memiliki akses ke halaman ini.');
    }
}