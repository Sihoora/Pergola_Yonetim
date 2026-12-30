<?php

namespace Tests\Feature;

use App\Models\File;
use App\Models\Order;
use App\Models\Project;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DosyaTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake();
    }

    public function test_projeye_dosya_yuklenir_indirilir_ve_silinir(): void
    {
        $proje = Project::factory()->create();
        $this->actingAs($this->kullanici('Admin'));

        $this->post('/file-upload', [
            'proje_id' => $proje->id,
            'file_type' => 'technical_drawing',
            'file' => UploadedFile::fake()->create('çizim.dwg', 100),
        ])->assertSessionHasNoErrors();

        $dosya = $proje->files()->sole();
        Storage::assertExists($dosya->file_path);
        $this->get("/file-download/{$dosya->id}")->assertOk()->assertDownload();

        $this->delete("/file-delete/{$dosya->id}")->assertSessionHas('success');
        Storage::assertMissing($dosya->file_path);
        $this->assertModelMissing($dosya);
    }

    public function test_izin_verilmeyen_dosya_turu_reddedilir(): void
    {
        $proje = Project::factory()->create();

        $this->actingAs($this->kullanici('Admin'))->post('/file-upload', [
            'proje_id' => $proje->id,
            'file_type' => 'general',
            'file' => UploadedFile::fake()->create('zararli.php', 10),
        ])->assertSessionHasErrors('file');
    }

    public function test_html_icerikli_dosya_tarayicida_acilmaz(): void
    {
        $dosya = new File(['file_name' => 'not.txt', 'file_type' => 'general']);
        Storage::put('files/not.txt', '<!DOCTYPE html><html><script>alert(1)</script></html>');
        $dosya->fill(['file_path' => 'files/not.txt', 'proje_id' => Project::factory()->create()->id])->save();

        $this->actingAs($this->kullanici('Admin'))->get("/file/preview/{$dosya->id}")->assertDownload('not.txt');
    }

    public function test_diskte_olmayan_dosya_404_verir(): void
    {
        $dosya = Project::factory()->create()->files()->create(['file_name' => 'a.pdf', 'file_path' => 'files/yok.pdf', 'file_type' => 'general']);

        $this->actingAs($this->kullanici('Admin'))->get("/file/preview/{$dosya->id}")->assertNotFound();
    }

    public function test_proje_silinince_dosyalari_da_silinir(): void
    {
        $proje = Project::factory()->create();
        Storage::put('files/a.pdf', 'icerik');
        $proje->files()->create(['file_name' => 'a.pdf', 'file_path' => 'files/a.pdf', 'file_type' => 'general']);

        $this->actingAs($this->kullanici('Admin'))->delete("/proje-sil/{$proje->id}");

        Storage::assertMissing('files/a.pdf');
    }

    public function test_siparis_dosyasi_dogru_siparise_yuklenir(): void
    {
        [$siparis, $diger] = Order::factory()->count(2)->create();

        $this->actingAs($this->kullanici('Personel'))->post("/order-files/upload/{$siparis->id}", [
            'file_type' => 'invoice',
            'file' => UploadedFile::fake()->create('fatura.pdf', 50),
        ])->assertSessionHasNoErrors();

        $this->assertSame(1, $siparis->order_files()->count());
        $this->assertSame(0, $diger->order_files()->count());
    }
}
