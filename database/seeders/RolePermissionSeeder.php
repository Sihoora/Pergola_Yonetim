<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    /**
     * Rolleri ve izinleri oluşturur. Tekrar çalıştırılabilir.
     */
    public function run(): void
    {
        $roller = [
            'Admin' => ['view projects', 'create orders', 'production order', 'access admin area'],
            'Çizimci' => ['view projects', 'create orders', 'production order'],
            'Personel' => ['create orders'],
        ];

        foreach ($roller as $rol => $izinler) {
            foreach ($izinler as $izin) {
                Permission::findOrCreate($izin);
            }

            Role::findOrCreate($rol)->syncPermissions($izinler);
        }
    }
}
