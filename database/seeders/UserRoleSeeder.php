<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserRoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = ['superadmin', 'aksesaplikasi'];

        $user = User::where('email', 'muhammad.pawit@paramadina.ac.id')->first();

        if (!$user) {
            $this->command->error('User tidak ditemukan!');
            return;
        }

        foreach ($roles as $role) {
            if (!$user->hasRole($role)) {
                $user->assignRole($role);
            }
        }

        $this->command->info('Role berhasil diberikan ke user.');
    }
}