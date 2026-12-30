<?php

namespace App\Enums;

enum SiparisDurumu: string
{
    case TalepOlusturuldu = 'Talep Oluşturuldu';
    case SiparisVerildi = 'Sipariş Verildi';
    case TeslimAlindi = 'Teslim Alındı';

    public function sonraki(): ?self
    {
        return match ($this) {
            self::TalepOlusturuldu => self::SiparisVerildi,
            self::SiparisVerildi => self::TeslimAlindi,
            self::TeslimAlindi => null,
        };
    }

    public function renk(): string
    {
        return match ($this) {
            self::TalepOlusturuldu => 'secondary',
            self::SiparisVerildi => 'warning',
            self::TeslimAlindi => 'success',
        };
    }

    /**
     * @return array<int, string>
     */
    public function sabitNotlar(): array
    {
        return match ($this) {
            self::TalepOlusturuldu => [
                'Sipariş talebi oluşturuldu.',
                'Ürün ve miktar bilgileri kontrol edildi.',
                'Tedarikçi seçimi yapıldı.',
                'Fiyat teklifi bekleniyor.',
            ],
            self::SiparisVerildi => [
                'Tedarikçi ile sipariş görüşüldü.',
                'Fiyat ve ödeme şartları belirlendi.',
                'Sipariş tedarikçiye iletildi.',
                'Teslimat tarihi netleştirildi.',
            ],
            self::TeslimAlindi => [
                'Ürünler depoya ulaştı.',
                'Ürün kalite kontrolü yapıldı.',
                'İrsaliye kontrolü yapıldı.',
                'Stok girişi tamamlandı.',
            ],
        };
    }
}
