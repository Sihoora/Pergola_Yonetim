<?php

namespace Tests\Feature;

use App\Enums\DosyaTuru;
use App\Enums\ProjeDurumu;
use App\Enums\ProjeSureci;
use App\Models\Project;
use App\Models\Urun;
use App\Notifications\SurecIlerlemeBildirimi;
use Illuminate\Support\Facades\Notification;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ProjeTest extends TestCase
{
    private function asamayiTamamla(Project $proje, bool $dosya = true): void
    {
        $proje->notlar()->where('surec', $proje->surec->value)->update(['checked' => true]);

        if ($dosya && $tur = $proje->surec->zorunluDosya()) {
            $proje->files()->create(['file_name' => 'a.pdf', 'file_path' => 'files/a.pdf', 'file_type' => $tur->value]);
        }
    }

    public function test_proje_sira_numarasi_ve_sabit_notlarla_olusur(): void
    {
        $user = $this->kullanici('Admin');
        Project::factory()->create(['proje_kodu' => '41-2024-00']);

        $this->actingAs($user)->post('/proje-ekle', [
            'proje_adi' => 'Sahil Evi',
            'musteri' => 'Ayşe Yılmaz',
            'teslim_tarihi' => '2027-03-15',
            'created_by' => 999,
        ])->assertSessionHasNoErrors();

        $proje = Project::latest('id')->first();
        $this->assertSame('42-'.now()->year.'-00', $proje->proje_kodu);
        $this->assertSame($user->id, $proje->created_by);
        $this->assertSame(ProjeSureci::YeniProje, $proje->surec);
        $this->assertSame(8, $proje->notlar()->count());
    }

    public function test_hatali_bilgiyle_proje_olusmaz(): void
    {
        $this->actingAs($this->kullanici('Admin'))
            ->post('/proje-ekle', ['proje_adi' => '', 'teslim_tarihi' => '15/03/2027'])
            ->assertSessionHasErrors(['proje_adi', 'musteri', 'teslim_tarihi']);

        $this->assertDatabaseCount('proje_ekle', 0);
    }

    #[DataProvider('urunGruplari')]
    public function test_her_urun_grubu_kaydedilir(string $grup): void
    {
        $proje = Project::factory()->create();

        $this->actingAs($this->kullanici('Admin'))
            ->post('/urun/store', ['proje_id' => $proje->id, 'urun_name' => $grup, 'en' => '400', 'boy' => '300', 'led_alici' => 'RTS', 'tasiyici_celik_ayak' => '120 x 120'])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('uruns', ['proje_id' => $proje->id, 'urun_name' => $grup, 'led_alici' => 'RTS', 'tasiyici_celik_ayak' => '120 x 120']);
    }

    public static function urunGruplari(): array
    {
        return array_map(fn (string $grup) => [$grup], Urun::GRUPLAR);
    }

    public function test_urun_guncellenir_ve_formda_acilir(): void
    {
        $urun = Urun::factory()->create(['en' => '500']);
        $this->actingAs($this->kullanici('Admin'));

        $this->get("/dashboard/proje-duzenle/{$urun->proje_id}?urun_id={$urun->id}")->assertOk()->assertSee('Ürünü Düzenle')->assertSee('value="500"', false);
        $this->put("/urun-duzenle/{$urun->id}", [...$urun->only('proje_id', 'urun_name', 'boy'), 'en' => '650'])->assertSessionHasNoErrors();

        $this->assertSame('650', $urun->fresh()->en);
    }

    public function test_notlar_isaretlenmeden_surec_ilerlemez(): void
    {
        $proje = Project::factory()->create();
        $proje->sabitNotlariEkle();

        $this->actingAs($this->kullanici('Admin'))->post("/proje/{$proje->id}/ilerlet-surec")->assertSessionHas('error');

        $this->assertSame(ProjeSureci::YeniProje, $proje->fresh()->surec);
    }

    public function test_zorunlu_dosya_yuklenmeden_surec_ilerlemez(): void
    {
        $proje = Project::factory()->create(['surec' => ProjeSureci::TeknikCizim]);
        $proje->sabitNotlariEkle();
        $this->asamayiTamamla($proje, dosya: false);

        $this->actingAs($this->kullanici('Admin'))->post("/proje/{$proje->id}/ilerlet-surec")
            ->assertSessionHas('error', fn (string $mesaj) => str_contains($mesaj, DosyaTuru::TeknikCizim->etiket()));

        $this->assertSame(ProjeSureci::TeknikCizim, $proje->fresh()->surec);
    }

    public function test_siparis_notu_sureci_engellemez(): void
    {
        $proje = Project::factory()->create();
        $proje->notlar()->create(['surec' => 'Yeni Proje', 'not' => 'Kapıdan teslim', 'is_order_note' => true]);
        $this->asamayiTamamla($proje);
        $proje->notlar()->update(['checked' => false]);

        $this->assertNull($proje->ilerlemeEngeli());
    }

    public function test_proje_tum_asamalardan_gecerek_sevke_hazir_olur(): void
    {
        Notification::fake();
        $proje = Project::factory()->create();
        $proje->sabitNotlariEkle();
        $this->actingAs($this->kullanici('Admin'));

        foreach (range(1, 5) as $adim) {
            $this->asamayiTamamla($proje);
            $this->post("/proje/{$proje->id}/ilerlet-surec")->assertSessionHas('success');
            $proje->refresh();
        }

        $this->assertSame(ProjeSureci::SevkIcinHazir, $proje->surec);
        $this->assertSame(ProjeDurumu::SevkeHazir, $proje->durum);
        $this->assertSame(5, $proje->surecTarihleri()->count());

        $this->post("/proje/{$proje->id}/ilerlet-surec")->assertSessionHas('error');
    }

    public function test_yeni_asamadan_sorumlu_rol_ve_proje_sahibi_bildirim_alir(): void
    {
        Notification::fake();
        $cizimci = $this->kullanici('Çizimci');
        $personel = $this->kullanici('Personel');
        $proje = Project::factory()->create();
        $this->asamayiTamamla($proje);

        $this->actingAs($personel)->post("/proje/{$proje->id}/ilerlet-surec")->assertSessionHas('success');

        Notification::assertSentTo([$cizimci, $proje->creator], SurecIlerlemeBildirimi::class, function ($bildirim, $kanallar, $alici) {
            return $kanallar === ['database', 'mail']
                && str_contains($bildirim->toMail($alici)->subject, 'Teknik Çizim')
                && str_contains($bildirim->toDatabase($alici)['title'], 'Teknik Çizim');
        });
        Notification::assertNotSentTo($personel, SurecIlerlemeBildirimi::class);
    }

    public function test_bildirim_e_postasi_gonderilir(): void
    {
        $proje = Project::factory()->create();
        $this->asamayiTamamla($proje);

        $this->actingAs($this->kullanici('Admin'))->post("/proje/{$proje->id}/ilerlet-surec");

        $postalar = app('mailer')->getSymfonyTransport()->messages();
        $this->assertCount(1, $postalar);
        $this->assertStringContainsString('Teknik Çizim', $postalar[0]->getOriginalMessage()->getHtmlBody());
    }

    public function test_posta_sunucusu_hata_verse_de_surec_ilerler(): void
    {
        config(['mail.default' => 'smtp', 'mail.mailers.smtp.host' => '127.0.0.1', 'mail.mailers.smtp.port' => 1]);
        $proje = Project::factory()->create();
        $this->asamayiTamamla($proje);

        $this->actingAs($this->kullanici('Admin'))->post("/proje/{$proje->id}/ilerlet-surec")->assertSessionHas('success');

        $this->assertSame(ProjeSureci::TeknikCizim, $proje->fresh()->surec);
        $this->assertSame(1, $proje->creator->notifications()->count());
    }

    public function test_not_isaretlenir(): void
    {
        $proje = Project::factory()->create();
        $not = $proje->notlar()->create(['surec' => 'Yeni Proje', 'not' => 'Kontrol']);

        $this->actingAs($this->kullanici('Personel'))->postJson("/proje-not/{$not->id}/toggle-checkbox", ['checked' => 1])->assertOk();

        $this->assertTrue($not->fresh()->checked);
    }

    public function test_pdf_indirilir(): void
    {
        $urun = Urun::factory()->create();

        $yanit = $this->actingAs($this->kullanici('Admin'))->get("/proje/{$urun->proje_id}/pdf-olustur")->assertOk()->assertDownload();

        $this->assertStringStartsWith('%PDF', $yanit->getContent());
    }

    public function test_sayfalar_acilir(): void
    {
        $proje = Urun::factory()->create()->project;
        $proje->sabitNotlariEkle();
        $this->actingAs($this->kullanici('Admin'));

        foreach (['/dashboard', '/dashboard/proje_ekle', '/dashboard/proje-liste', "/dashboard/proje-duzenle/{$proje->id}", "/dashboard/proje-detay/{$proje->id}", '/user/profile'] as $adres) {
            $this->get($adres)->assertOk();
        }

        $this->get('/dashboard/proje-detay/9999')->assertNotFound();
    }
}
