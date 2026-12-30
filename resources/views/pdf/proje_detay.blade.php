<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>{{ $proje->proje_adi }}</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 11px; color: #333; line-height: 1.4; }
        .header { text-align: center; margin-bottom: 20px; }
        .header img { height: 60px; }
        h2 { font-size: 14px; color: #0066cc; border-bottom: 2px solid #0066cc; padding-bottom: 4px; margin: 18px 0 8px; }
        h3 { font-size: 12px; margin: 12px 0 4px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 5px 6px; border: 1px solid #ddd; text-align: left; width: 25%; }
        th { background-color: #f2f2f2; }
        .urun { page-break-inside: avoid; }
    </style>
</head>
<body>
    <div class="header">
        <img src="{{ public_path('admin/dist/img/PDF_LOGO.png') }}" alt="Pergola">
    </div>

    <h2>Proje Bilgileri</h2>
    <table>
        <tr>
            <th>Proje Kodu</th><td>{{ $proje->proje_kodu }}</td>
            <th>Proje Adı</th><td>{{ $proje->proje_adi }}</td>
        </tr>
        <tr>
            <th>Müşteri</th><td>{{ $proje->musteri }}</td>
            <th>Teslim Tarihi</th><td>{{ $proje->teslim_tarihi->format('d/m/Y') }}</td>
        </tr>
        <tr>
            <th>Süreç</th><td>{{ $proje->surec->value }}</td>
            <th>Durum</th><td>{{ $proje->durum->etiket() }}</td>
        </tr>
    </table>

    <h2>Ürün Bilgileri</h2>
    @forelse ($proje->urunler as $urun)
        <div class="urun">
            <h3>{{ $loop->iteration }}. {{ $urun->urun_name }}</h3>
            <table>
                @foreach (collect(App\Models\Urun::ALANLAR)->chunk(2) as $satir)
                    <tr>
                        @foreach ($satir as $alan => $etiket)
                            <th>{{ $etiket }}</th><td>{{ $urun->{$alan} ?: '-' }}</td>
                        @endforeach
                    </tr>
                @endforeach
            </table>
        </div>
    @empty
        <p>Projeye ürün eklenmemiş.</p>
    @endforelse

    <h2>Sipariş Notları</h2>
    @forelse ($siparisNotlari as $not)
        <p>&bull; {{ $not->not }}</p>
    @empty
        <p>Sipariş notu bulunmamaktadır.</p>
    @endforelse
</body>
</html>
