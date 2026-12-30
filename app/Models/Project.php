<?php

namespace App\Models;

use App\Enums\DosyaTuru;
use App\Enums\ProjeDurumu;
use App\Enums\ProjeSureci;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    use HasFactory;

    protected $table = 'proje_ekle';

    protected $fillable = [
        'proje_kodu',
        'created_by',
        'proje_adi',
        'musteri',
        'teslim_tarihi',
        'durum',
        'surec',
    ];

    protected $attributes = [
        'surec' => ProjeSureci::YeniProje->value,
        'durum' => ProjeDurumu::Uretimde->value,
    ];

    protected function casts(): array
    {
        return [
            'teslim_tarihi' => 'date',
            'surec' => ProjeSureci::class,
            'durum' => ProjeDurumu::class,
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function urunler(): HasMany
    {
        return $this->hasMany(Urun::class, 'proje_id');
    }

    public function files(): HasMany
    {
        return $this->hasMany(File::class, 'proje_id');
    }

    public function notlar(): HasMany
    {
        return $this->hasMany(ProjectNote::class, 'proje_id');
    }

    public function siparisler(): HasMany
    {
        return $this->hasMany(Order::class, 'proje_id');
    }

    public function surecTarihleri(): HasMany
    {
        return $this->hasMany(ProjeSurecTarihleri::class, 'proje_id')->orderBy('tarih');
    }

    /**
     * Proje kodu formatı: sıra - yıl - 00
     */
    public static function yeniKod(): string
    {
        $sonKod = static::orderByDesc('id')->lockForUpdate()->value('proje_kodu');

        return ((int) $sonKod + 1).'-'.now()->year.'-00';
    }

    public function sabitNotlariEkle(): void
    {
        foreach (ProjeSureci::cases() as $surec) {
            foreach ($surec->sabitNotlar() as $not) {
                $this->notlar()->create(['surec' => $surec->value, 'not' => $not]);
            }
        }
    }

    /**
     * Aşamanın ilerlemesine engel olan durumu döndürür, engel yoksa null.
     */
    public function ilerlemeEngeli(): ?string
    {
        if ($this->surec->sonraki() === null) {
            return 'Proje süreci zaten son aşamada, daha ileriye gidemez!';
        }

        $eksikNotVar = $this->notlar()
            ->where('surec', $this->surec->value)
            ->where('is_order_note', false)
            ->where('checked', false)
            ->exists();

        if ($eksikNotVar) {
            return 'Bu aşamadaki tüm notlar tamamlanmadan süreci ilerletemezsiniz.';
        }

        $zorunluDosya = $this->surec->zorunluDosya();

        if ($zorunluDosya && ! $this->dosyaVarMi($zorunluDosya)) {
            return "Süreci ilerletmek için önce \"{$zorunluDosya->etiket()}\" bölümüne dosya yükleyin.";
        }

        return null;
    }

    public function dosyaVarMi(DosyaTuru $tur): bool
    {
        return $this->files()->where('file_type', $tur->value)->exists();
    }

    /**
     * Yeni aşamadan sorumlu roller ile projeyi oluşturan kullanıcı.
     */
    public function bildirimAlicilari(): Collection
    {
        return User::whereKey($this->created_by)
            ->orWhereHas('roles', fn ($sorgu) => $sorgu->whereIn('name', $this->surec->bildirimRolleri()))
            ->get();
    }
}
