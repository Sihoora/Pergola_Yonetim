<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Project;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Facades\Notification;
use Laravel\Jetstream\Http\Livewire\DeleteUserForm;
use Laravel\Jetstream\Http\Livewire\UpdateProfileInformationForm;
use Livewire\Livewire;
use Tests\TestCase;

class HesapTest extends TestCase
{
    public function test_profil_bilgileri_guncellenir(): void
    {
        $user = $this->kullanici('Personel');

        Livewire::actingAs($user)->test(UpdateProfileInformationForm::class)
            ->set('state', ['name' => 'Yeni İsim', 'email' => 'yeni@example.com'])
            ->call('updateProfileInformation')
            ->assertHasNoErrors();

        $this->assertSame('Yeni İsim', $user->fresh()->name);
    }

    public function test_sifre_sifirlama_baglantisi_gonderilir(): void
    {
        Notification::fake();
        $user = User::factory()->create();

        $this->post('/forgot-password', ['email' => $user->email])->assertSessionHasNoErrors();

        Notification::assertSentTo($user, ResetPassword::class, function ($bildirim) use ($user) {
            $this->post('/reset-password', [
                'token' => $bildirim->token,
                'email' => $user->email,
                'password' => 'yeni-sifre-12',
                'password_confirmation' => 'yeni-sifre-12',
            ])->assertSessionHasNoErrors();

            return true;
        });
    }

    public function test_kaydi_olan_kullanici_hesabini_silemez(): void
    {
        $user = $this->kullanici('Personel');
        $proje = Project::factory()->for($user, 'creator')->create();
        $order = Order::factory()->for($user, 'user')->create();

        Livewire::actingAs($user)->test(DeleteUserForm::class)
            ->set('password', 'password')
            ->call('deleteUser')
            ->assertHasErrors('password');

        $this->assertModelExists($user);
        $this->assertModelExists($proje);
        $this->assertModelExists($order);
    }

    public function test_son_yonetici_hesabini_silemez(): void
    {
        $yonetici = $this->kullanici('Admin');

        Livewire::actingAs($yonetici)->test(DeleteUserForm::class)->set('password', 'password')->call('deleteUser')->assertHasErrors('password');

        $this->assertModelExists($yonetici);
    }

    public function test_kaydi_olmayan_kullanici_hesabini_silebilir(): void
    {
        $user = $this->kullanici('Personel');

        Livewire::actingAs($user)->test(DeleteUserForm::class)->set('password', 'password')->call('deleteUser')->assertHasNoErrors();

        $this->assertModelMissing($user);
    }
}
