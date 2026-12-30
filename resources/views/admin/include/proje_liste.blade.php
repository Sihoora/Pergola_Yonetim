@extends('admin.tema')

@section('master')
    <x-panel.kutu baslik="Proje Listesi">
        <table class="table table-bordered table-striped veri-tablosu">
            <thead>
                <tr>
                    <th>Proje Kodu</th>
                    <th>Proje Adı</th>
                    <th>Müşteri</th>
                    <th>Teslim Tarihi</th>
                    <th>Süreç</th>
                    <th>Durum</th>
                    <th>İşlemler</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($projeler as $proje)
                    <tr>
                        <td>{{ $proje->proje_kodu }}</td>
                        <td>{{ $proje->proje_adi }}</td>
                        <td>{{ $proje->musteri }}</td>
                        <td data-order="{{ $proje->teslim_tarihi->format('Y-m-d') }}">{{ $proje->teslim_tarihi->format('d/m/Y') }}</td>
                        <td>{{ $proje->surec->value }}</td>
                        <td><span class="badge badge-{{ $proje->durum->renk() }}">{{ $proje->durum->etiket() }}</span></td>
                        <td class="text-nowrap">
                            <a class="btn btn-sm btn-primary" href="{{ route('proje.detay', $proje) }}">Detay</a>
                            <a class="btn btn-sm btn-secondary" href="{{ route('proje.edit', $proje) }}">Düzenle</a>
                            @can('access admin area')
                                <form action="{{ route('proje.delete', $proje) }}" method="POST" class="d-inline" data-onay="{{ $proje->proje_adi }} projesi, ürünleri ve dosyalarıyla birlikte silinsin mi?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Sil</button>
                                </form>
                            @endcan
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </x-panel.kutu>
@endsection
