<?php

namespace App\Enums;

enum DosyaTuru: string
{
    case Genel = 'general';
    case TeknikCizim = 'technical_drawing';
    case MalzemeListesi = 'material_list';
    case MontajListesi = 'montaj_list';
    case DepoSevkiyat = 'depo_sevkiyat';
    case IlaveSiparis = 'ilave_siparisler';

    public function etiket(): string
    {
        return match ($this) {
            self::Genel => 'Sipariş Dosyaları',
            self::TeknikCizim => 'İmalat Dosyaları (Teknik Çizim)',
            self::MalzemeListesi => 'Üretim Malzeme Listesi',
            self::MontajListesi => 'Montaj Malzeme Listesi',
            self::DepoSevkiyat => 'Depo & Sevkiyat',
            self::IlaveSiparis => 'Proje İçin İlave Siparişler',
        };
    }
}
