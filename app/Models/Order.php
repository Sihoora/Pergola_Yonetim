<?php

namespace App\Models;

use App\Enums\SiparisDurumu;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_code',
        'proje_id',
        'company_id',
        'order_type',
        'product_name',
        'quantity',
        'created_by',
        'status',
    ];

    protected $attributes = [
        'status' => SiparisDurumu::TalepOlusturuldu->value,
    ];

    protected function casts(): array
    {
        return [
            'status' => SiparisDurumu::class,
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function proje(): BelongsTo
    {
        return $this->belongsTo(Project::class, 'proje_id');
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function order_files(): HasMany
    {
        return $this->hasMany(OrderFile::class);
    }

    public function order_notes(): HasMany
    {
        return $this->hasMany(OrderNote::class);
    }

    public static function yeniKod(): int
    {
        return (int) static::orderByDesc('id')->lockForUpdate()->value('order_code') + 1;
    }

    public function sabitNotlariEkle(): void
    {
        foreach ($this->status->sabitNotlar() as $not) {
            $this->order_notes()->create(['note' => $not, 'status' => $this->status->value]);
        }
    }

    public function ilerlemeEngeli(): ?string
    {
        if ($this->status->sonraki() === null) {
            return 'Sipariş zaten tamamlanmış durumda.';
        }

        $eksikNotVar = $this->order_notes()
            ->where('status', $this->status->value)
            ->where('checked', false)
            ->exists();

        return $eksikNotVar
            ? 'Bu aşamadaki tüm notlar tamamlanmadan süreci ilerletemezsiniz.'
            : null;
    }
}
