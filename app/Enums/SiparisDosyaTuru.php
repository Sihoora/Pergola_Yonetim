<?php

namespace App\Enums;

enum SiparisDosyaTuru: string
{
    case Irsaliye = 'delivery_note';
    case Fatura = 'invoice';
    case SiparisDosyasi = 'order_detail';
    case SiparisIcerigi = 'order_content';
    case Diger = 'other';

    public function etiket(): string
    {
        return match ($this) {
            self::Irsaliye => 'İrsaliye',
            self::Fatura => 'Fatura',
            self::SiparisDosyasi => 'Sipariş Dosyası',
            self::SiparisIcerigi => 'Sipariş İçeriği Resmi',
            self::Diger => 'Diğer',
        };
    }
}
