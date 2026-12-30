@extends('admin.tema')

@section('master')
    <x-panel.kutu baslik="Sipariş Listesi">
        <table class="table table-bordered table-striped veri-tablosu">
            <thead>
                <tr>
                    <th>Sipariş Kodu</th>
                    <th>Ürün Adı</th>
                    <th>Sipariş Türü</th>
                    <th>Ürün Adedi</th>
                    <th>Proje</th>
                    <th>Firma</th>
                    <th>Durum</th>
                    <th>İşlemler</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($orders as $order)
                    <tr>
                        <td>{{ $order->order_code }}</td>
                        <td>{{ $order->product_name }}</td>
                        <td>{{ $order->order_type }}</td>
                        <td>{{ $order->quantity }}</td>
                        <td>{{ $order->proje->proje_kodu ?? '-' }}</td>
                        <td>{{ $order->company->company_name ?? '-' }}</td>
                        <td><span class="badge badge-{{ $order->status->renk() }}">{{ $order->status->value }}</span></td>
                        <td class="text-nowrap">
                            <a class="btn btn-sm btn-primary" href="{{ route('order.details', $order) }}">Detay</a>
                            @can('create orders')
                                <a class="btn btn-sm btn-secondary" href="{{ route('order.edit', $order) }}">Düzenle</a>
                            @endcan
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </x-panel.kutu>
@endsection
