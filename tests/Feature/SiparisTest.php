<?php

namespace Tests\Feature;

use App\Enums\SiparisDurumu;
use App\Models\Company;
use App\Models\Order;
use App\Models\Project;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SiparisTest extends TestCase
{
    public function test_projeye_bagli_siparis_olusturulur(): void
    {
        Storage::fake();
        $proje = Project::factory()->create();
        $user = $this->kullanici('Personel');

        $this->actingAs($user)->post('/orders/store', [
            'proje_id' => $proje->id,
            'company_id' => Company::factory()->create()->id,
            'order_type' => 'Profil',
            'product_name' => 'Alüminyum profil',
            'quantity' => 12,
            'file' => UploadedFile::fake()->image('profil.png'),
        ])->assertSessionHasNoErrors();

        $order = $proje->siparisler()->sole();
        $this->assertSame(SiparisDurumu::TalepOlusturuldu, $order->status);
        $this->assertSame($user->id, $order->created_by);
        $this->assertSame(4, $order->order_notes()->count());
        $this->assertSame('order_content', $order->order_files()->sole()->file_type);

        $this->get("/dashboard/proje-detay/{$proje->id}")->assertSee('Alüminyum profil');
    }

    public function test_hatali_siparis_alan_hatasi_verir(): void
    {
        $this->actingAs($this->kullanici('Personel'))
            ->post('/orders/store', ['order_type' => 'Profil', 'quantity' => 0])
            ->assertSessionHasErrors(['product_name', 'quantity']);

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_siparis_asamalari_notlar_tamamlaninca_ilerler(): void
    {
        $order = Order::factory()->create();
        $order->sabitNotlariEkle();
        $this->actingAs($this->kullanici('Personel'));

        $this->post("/siparis/{$order->id}/ilerlet-surec")->assertSessionHas('error');

        foreach ([SiparisDurumu::SiparisVerildi, SiparisDurumu::TeslimAlindi] as $beklenen) {
            $order->order_notes()->update(['checked' => true]);
            $this->post("/siparis/{$order->id}/ilerlet-surec")->assertSessionHas('success');
            $this->assertSame($beklenen, $order->refresh()->status);
            $this->assertSame(4, $order->order_notes()->where('status', $beklenen->value)->count());
        }

        $order->order_notes()->update(['checked' => true]);
        $this->post("/siparis/{$order->id}/ilerlet-surec")->assertSessionHas('error');
    }

    public function test_eklenen_not_siparisin_asamasina_yazilir(): void
    {
        $order = Order::factory()->create(['status' => SiparisDurumu::SiparisVerildi]);

        $this->actingAs($this->kullanici('Çizimci'))
            ->post('/siparis-not-ekle', ['order_id' => $order->id, 'note' => 'Renk teyidi alınsın'])
            ->assertSessionHas('success');

        $this->assertSame('Sipariş Verildi', $order->order_notes()->sole()->status);
    }

    public function test_detay_sayfasi_ayni_firmanin_diger_siparisiyle_karismaz(): void
    {
        $firma = Company::factory()->create();
        [$order, $diger] = Order::factory()->count(2)->for($firma)->create();
        $order->sabitNotlariEkle();

        $this->actingAs($this->kullanici('Personel'))->get("/orders-details/{$order->id}")
            ->assertOk()
            ->assertSee(route('order.ilerletSurec', $order))
            ->assertSee(route('order-files.upload', $order))
            ->assertDontSee(route('order.ilerletSurec', $diger))
            ->assertDontSee(route('order-files.upload', $diger));
    }

    public function test_firma_eklenir_ve_ayni_e_posta_reddedilir(): void
    {
        $this->actingAs($this->kullanici('Personel'));
        $firma = ['company_name' => 'Örnek Metal', 'email' => 'bilgi@example.com', 'address' => 'Sanayi Cad. 5', 'city' => 'İstanbul'];

        $this->post('/companies/store', $firma)->assertSessionHasNoErrors();
        $this->post('/companies/store', $firma)->assertSessionHasErrors('email');

        $kayit = Company::sole();
        $this->put("/companies-update/{$kayit->id}", [...$firma, 'city' => 'Bursa'])->assertSessionHasNoErrors();
        $this->assertSame('Bursa', $kayit->fresh()->city);
    }

    public function test_sayfalar_acilir(): void
    {
        $order = Order::factory()->for(Company::factory())->create();
        $this->actingAs($this->kullanici('Personel'));

        foreach (['/orders-list', '/dashboard/orders', "/dashboard/order-edit/{$order->id}", '/companies-list', '/dashboard/company', "/companies-details/{$order->company_id}", "/companies-edit/{$order->company_id}"] as $adres) {
            $this->get($adres)->assertOk();
        }
    }
}
