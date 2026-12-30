<?php

namespace App\Enums;

enum ProjeSureci: string
{
    case YeniProje = 'Yeni Proje';
    case TeknikCizim = 'Teknik Çizim';
    case ProjeOnay = 'Proje Onay';
    case OnHazirlik = 'Proje Ön Hazırlık';
    case Uretim = 'Üretim Aşaması';
    case SevkIcinHazir = 'Sevk İçin Hazır';

    public function sonraki(): ?self
    {
        $sira = self::cases();

        return $sira[array_search($this, $sira, true) + 1] ?? null;
    }

    /**
     * Bu aşama tamamlanmadan önce projeye yüklenmiş olması gereken dosya.
     */
    public function zorunluDosya(): ?DosyaTuru
    {
        return match ($this) {
            self::YeniProje => DosyaTuru::Genel,
            self::TeknikCizim => DosyaTuru::TeknikCizim,
            self::OnHazirlik => DosyaTuru::MalzemeListesi,
            self::Uretim => DosyaTuru::MontajListesi,
            self::ProjeOnay, self::SevkIcinHazir => null,
        };
    }

    /**
     * Proje bu aşamaya geldiğinde bildirim alacak roller.
     *
     * @return array<int, string>
     */
    public function bildirimRolleri(): array
    {
        return match ($this) {
            self::YeniProje => [],
            self::TeknikCizim => ['Çizimci'],
            self::ProjeOnay => ['Admin'],
            self::OnHazirlik, self::Uretim, self::SevkIcinHazir => ['Personel'],
        };
    }

    /**
     * @return array<int, string>
     */
    public function sabitNotlar(): array
    {
        return match ($this) {
            self::YeniProje => ['Proje bilgileri girildi.', 'Ürün bilgileri girildi.', 'Genel dosyalar yüklendi.'],
            self::TeknikCizim => ['Teknik çizimler tamamlandı.'],
            self::ProjeOnay => ['Proje onayı alındı.'],
            self::OnHazirlik => ['Proje ön hazırlık tamamlandı.'],
            self::Uretim => ['Üretim süreci başlatıldı.'],
            self::SevkIcinHazir => ['Ürünler sevk için hazır.'],
        };
    }
}
