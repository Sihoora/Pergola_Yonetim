<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Urun extends Model
{
    use HasFactory;

    public const GRUPLAR = [
        'Pergola Avantgarde',
        'Pergola Elegant',
        'Pergola Classic',
        'Pergola SkyLounge',
        'Pergola SkyMax',
        'Pergola SkyPro',
        'Toscana',
        'iZipscreen',
    ];

    /**
     * Ürün kartında ve formda gösterilen alanlar.
     */
    public const ALANLAR = [
        'en' => 'En',
        'boy' => 'Boy',
        'ral_kodu' => 'Ral Kodu',
        'kumas_cinsi' => 'Kumaş Cinsi',
        'kumas_profil_ral' => 'Kumaş Profil Ral',
        'led_model' => 'Led Model',
        'led_dizilim' => 'Led Dizilim',
        'led_adet' => 'Led Adet',
        'led_alici' => 'Led Alıcı',
        'motor_model' => 'Motor Model',
        'kumanda' => 'Kumanda',
        'flans' => 'Flanş',
        'kompozit_ral' => 'Kompozit Ral',
        'arka_celik' => 'Arka Çelik',
        'arka_celik_not' => 'Arka Çelik Not',
        'tasiyici_celik_ayak' => 'Taşıyıcı Çelik Ayak',
        'celik_ayak_model' => 'Çelik Ayak Model',
        'tasiyici_celik_not' => 'Taşıyıcı Çelik Not',
    ];

    /**
     * Formda önerilen değerler. Listede olmayan değer de yazılabilir.
     */
    public const SECENEKLER = [
        'ral_kodu' => ['09418 07016', '09418 05005', '09418 09017', '09418 9006', '09418 08017', '09418 05001'],
        'kumas_cinsi' => ['Düz Beyaz', 'Düz Krem', 'Düz Gri', '3D Boya', '3D Krem', 'Açık Gri'],
        'kumas_profil_ral' => ['Krem', 'Gri', 'Beyaz'],
        'led_model' => ['Gizli Led 2700K', 'Profil Üstü Led 2700K'],
        'motor_model' => ['Somfy 85 / 17 RTS', 'Somfy 85 / 17 10'],
        'kumanda' => ['Telis 4 RTS', 'Telis 16 RTS', 'Studio 5 İo', 'Studio 16 İo'],
        'flans' => ['Boru Giderli Flanş', 'Kare Giderli Flanş', 'Paslanmaz Flanş'],
        'arka_celik' => ['50 x 150 Demir', '100 x 100 Demir', '120 x 120 Demir'],
    ];

    protected $guarded = ['id'];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class, 'proje_id');
    }
}
