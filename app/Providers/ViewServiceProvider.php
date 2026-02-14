<?php

namespace App\Providers;

use App\Models\NewhrisMenu;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;

class ViewServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        View::composer('layouts.partials.sidebar', function ($view) {
            
            // Inisialisasi koleksi kosong (default)
            $menus = collect();

            // Pastikan user login dan punya active_role_id
            if (Auth::check() && session()->has('active_role_id')) {
                
                $activeRoleId  = session('active_role_id');
                $activeModulId = session('active_modul_id');
                
                // Cek apakah Superadmin (Role ID 2)
                $isSuperAdmin = ($activeRoleId == 2);

                // Start Query
                $query = NewhrisMenu::with(['children' => function ($q) {
                        $q->orderBy('order', 'asc');
                    }, 'children.children']) // Load sampai kedalaman level 3
                    ->whereNull('parent_id')
                    ->orderBy('order', 'asc');

                // Filter berdasarkan Role
                // if ($isSuperAdmin) {
                //     // Superadmin lihat semua kecuali modul_id 0 (jika ada)
                //     $query->where('modul_id', '!=', 0);
                // } else {
                //     // User biasa hanya lihat sesuai active module
                //     $query->where('modul_id', $activeModulId);
                // }
                $query->where('modul_id', $activeModulId);

                $menus = $query->get();
            }

            // Kirim ke view
            $view->with('menus', $menus);
        });
    }
}