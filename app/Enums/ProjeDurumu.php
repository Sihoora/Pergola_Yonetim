<?php

namespace App\Enums;

enum ProjeDurumu: string
{
    case Uretimde = 'ÜRETİMİ DEVAM EDEN PROJELER';
    case Bekletilen = 'BEKLETİLEN PROJELER';
    case SevkeHazir = 'SEVK İÇİN HAZIR PROJELER';
    case SevkEdilmis = 'SEVK EDİLMİŞ PROJELER';

    public function etiket(): string
    {
        return match ($this) {
            self::Uretimde => 'Üretimi Devam Ediyor',
            self::Bekletilen => 'Bekletiliyor',
            self::SevkeHazir => 'Sevk İçin Hazır',
            self::SevkEdilmis => 'Sevk Edildi',
        };
    }

    public function renk(): string
    {
        return match ($this) {
            self::Uretimde => 'info',
            self::Bekletilen => 'warning',
            self::SevkeHazir => 'success',
            self::SevkEdilmis => 'secondary',
        };
    }
}
