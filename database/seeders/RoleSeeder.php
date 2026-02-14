<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        Role::firstOrCreate(
            ['name' => 'aksesaplikasi'],
            [
                'title' => 'Role default untuk akses aplikasi',
                'slug' => 'gate-module',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        Role::firstOrCreate(
            ['name' => 'superadmin'],
            [
                'title' => 'Role default untuk superadmin',
                'slug' => 'superadmin',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        dump('Role berhasil dibuat.');
    }
}
