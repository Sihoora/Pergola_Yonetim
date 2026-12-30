<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use PHPUnit\Framework\Attributes\DataProvider;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class YetkiTest extends TestCase
{
    public function test_misafir_giris_sayfasina_yonlendirilir(): void
    {
        $this->get('/dashboard')->assertRedirect('/');
        $this->get('/')->assertOk()->assertSee('Giriş Yap');
    }

    public function test_kayit_olan_kullanici_rol_atanana_kadar_panele_giremez(): void
    {
        $this->post('/register', [
            'name' => 'Yeni Kullanıcı',
            'email' => 'yeni@example.com',
            'password' => 'gizli-sifre-1',
            'password_confirmation' => 'gizli-sifre-1',
        ])->assertRedirect('/dashboard');

        $this->get('/dashboard')->assertForbidden()->assertSee('onay bekliyor');
        $this->get('/dashboard/proje-liste')->assertForbidden();
    }

    public function test_giris_yapilabilir(): void
    {
        $user = $this->kullanici('Personel');

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);
    }

    #[DataProvider('yoneticiOlmayanlar')]
    public function test_yonetici_olmayan_rol_atayamaz(string $rol): void
    {
        $user = $this->kullanici($rol);

        $this->actingAs($user)->get('/users')->assertForbidden();
        $this->post("/users/{$user->id}/assign-role", ['role_id' => Role::findByName('Admin', 'web')->id])->assertForbidden();

        $this->assertFalse($user->fresh()->hasRole('Admin'));
    }

    public static function yoneticiOlmayanlar(): array
    {
        return [['Çizimci'], ['Personel']];
    }

    public function test_yonetici_rol_atar(): void
    {
        $yonetici = $this->kullanici('Admin');
        $user = User::factory()->create();

        $this->actingAs($yonetici)->get('/users')->assertOk()->assertSee($user->name);
        $this->post("/users/{$user->id}/assign-role", ['role_id' => Role::findByName('Çizimci', 'web')->id])->assertSessionHas('success');

        $this->assertTrue($user->fresh()->hasRole('Çizimci'));
    }

    public function test_son_yoneticinin_rolu_degistirilemez(): void
    {
        $yonetici = $this->kullanici('Admin');

        $this->actingAs($yonetici)
            ->post("/users/{$yonetici->id}/assign-role", ['role_id' => Role::findByName('Personel', 'web')->id])
            ->assertSessionHas('error');

        $this->assertTrue($yonetici->fresh()->hasRole('Admin'));
    }

    public function test_projeyi_yalnizca_yonetici_siler(): void
    {
        $proje = Project::factory()->create();

        $this->actingAs($this->kullanici('Çizimci'))->delete("/proje-sil/{$proje->id}")->assertForbidden();
        $this->assertModelExists($proje);

        $this->actingAs($this->kullanici('Admin'))->delete("/proje-sil/{$proje->id}")->assertRedirect('/dashboard/proje-liste');
        $this->assertModelMissing($proje);
    }

    public function test_uretim_emrini_personel_olusturamaz(): void
    {
        $proje = Project::factory()->create();
        $emir = ['proje_id' => $proje->id, 'surec' => 'Üretim Aşaması', 'not' => 'Profiller kesilsin'];

        $this->actingAs($this->kullanici('Personel'))->post('/proje-not-ekle', $emir)->assertForbidden();
        $this->actingAs($this->kullanici('Çizimci'))->post('/proje-not-ekle', $emir)->assertSessionHas('success');

        $this->assertSame(1, $proje->notlar()->count());
    }

    public function test_komut_ile_yonetici_atanir(): void
    {
        $user = $this->kullanici('Personel');

        $this->artisan('kullanici:yonetici', ['email' => $user->email])->assertSuccessful();
        $this->artisan('kullanici:yonetici', ['email' => 'yok@example.com'])->assertFailed();

        $this->assertTrue($user->fresh()->hasRole('Admin'));
    }
}
