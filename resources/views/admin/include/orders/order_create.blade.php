@extends('admin.tema')

@php $duzenleme = isset($order); @endphp

@section('master')
    <x-panel.kutu :baslik="$duzenleme ? 'Sipariş Düzenle' : 'Sipariş Oluştur'">
        <form action="{{ $duzenleme ? route('order.update', $order) : route('orders.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @if ($duzenleme)
                @method('PUT')
            @endif

            <div class="row">
                <div class="col-md-4 form-group">
                    <label for="order_code">Sipariş Kodu</label>
                    <input type="text" id="order_code" class="form-control" value="{{ $order->order_code ?? $newOrderNumber }}" disabled>
                </div>
                <div class="col-md-4 form-group">
                    <label for="proje_id">Proje</label>
                    <select id="proje_id" name="proje_id" class="form-control">
                        <option value="">Projeye bağlı değil</option>
                        @foreach ($projeler as $proje)
                            <option value="{{ $proje->id }}" @selected(old('proje_id', $seciliProje) == $proje->id)>{{ $proje->proje_kodu }} / {{ $proje->proje_adi }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 form-group">
                    <label for="company_id">Firma</label>
                    <select id="company_id" name="company_id" class="form-control">
                        <option value="">Seçiniz</option>
                        @foreach ($companies as $company)
                            <option value="{{ $company->id }}" @selected(old('company_id', $order->company_id ?? null) == $company->id)>{{ $company->company_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 form-group">
                    <label for="order_type">Sipariş Türü</label>
                    <input type="text" id="order_type" name="order_type" class="form-control @error('order_type') is-invalid @enderror"
                           value="{{ old('order_type', $order->order_type ?? '') }}" maxlength="50" required>
                </div>
                <div class="col-md-4 form-group">
                    <label for="product_name">Ürün Adı</label>
                    <input type="text" id="product_name" name="product_name" class="form-control @error('product_name') is-invalid @enderror"
                           value="{{ old('product_name', $order->product_name ?? '') }}" maxlength="50" required>
                </div>
                <div class="col-md-4 form-group">
                    <label for="quantity">Ürün Adedi</label>
                    <input type="number" id="quantity" name="quantity" class="form-control @error('quantity') is-invalid @enderror"
                           value="{{ old('quantity', $order->quantity ?? '') }}" min="1" required>
                </div>
                @unless ($duzenleme)
                    <div class="col-md-4 form-group">
                        <label for="file">Sipariş İçeriği (opsiyonel)</label>
                        <input type="file" id="file" name="file" class="form-control-file">
                    </div>
                @endunless
            </div>

            <div class="text-right">
                <button type="submit" class="btn btn-success">{{ $duzenleme ? 'Siparişi Güncelle' : 'Yeni Sipariş Oluştur' }}</button>
            </div>
        </form>
    </x-panel.kutu>
@endsection
