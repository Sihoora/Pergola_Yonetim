<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Order;
use App\Models\Project;
use App\Models\Urun;
use App\Models\User;
use Illuminate\Database\Seeder;

class OrnekVeriSeeder extends Seeder
{
    public function run(): void
    {
        $kullanicilar = collect([
            'Admin' => ['Örnek Yönetici', 'yonetici@example.com'],
            'Çizimci' => ['Örnek Çizimci', 'cizimci@example.com'],
            'Personel' => ['Örnek Personel', 'personel@example.com'],
        ])->map(function (array $bilgi, string $rol) {
            $user = User::factory()->create(['name' => $bilgi[0], 'email' => $bilgi[1]]);

            return $user->assignRole($rol);
        });

        $firma = Company::factory()->create(['company_name' => 'Örnek Alüminyum']);

        foreach (range(1, 3) as $sira) {
            $proje = Project::factory()
                ->for($kullanicilar['Admin'], 'creator')
                ->has(Urun::factory()->count(2), 'urunler')
                ->create(['proje_kodu' => Project::yeniKod()]);

            $proje->sabitNotlariEkle();

            Order::factory()
                ->for($proje, 'proje')
                ->for($firma, 'company')
                ->for($kullanicilar['Personel'], 'user')
                ->create(['order_code' => Order::yeniKod()])
                ->sabitNotlariEkle();
        }
    }
}
