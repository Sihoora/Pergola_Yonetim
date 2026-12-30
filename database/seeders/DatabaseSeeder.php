<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(RolePermissionSeeder::class);

        // Örnek kullanıcı ve kayıtlar yalnızca geliştirme ortamında eklenir
        if (app()->environment('local')) {
            $this->call(OrnekVeriSeeder::class);
        }
    }
}
