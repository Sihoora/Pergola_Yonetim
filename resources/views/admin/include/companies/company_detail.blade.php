@extends('admin.tema')

@section('master')
    <x-panel.kutu :baslik="$company->company_name">
        <x-slot:araclar>
            <a href="{{ route('company-edit', $company) }}" class="btn btn-sm btn-secondary">Düzenle</a>
        </x-slot:araclar>

        <dl class="row mb-0">
            <div class="col-md-4"><dt>E-posta</dt><dd>{{ $company->email }}</dd></div>
            <div class="col-md-4"><dt>Telefon</dt><dd>{{ $company->phone ?: '-' }}</dd></div>
            <div class="col-md-4"><dt>Vergi Kimlik Numarası</dt><dd>{{ $company->tax_id ?: '-' }}</dd></div>
            <div class="col-md-4"><dt>İlgili Kişi</dt><dd>{{ $company->contact_person ?: '-' }}</dd></div>
            <div class="col-md-4"><dt>İlgili Kişi Telefon</dt><dd>{{ $company->contact_phone ?: '-' }}</dd></div>
            <div class="col-md-4"><dt>Adres</dt><dd>{{ $company->address }}, {{ $company->city }}</dd></div>
        </dl>
    </x-panel.kutu>

    <x-panel.kutu baslik="Geçmiş Siparişler">
        <x-panel.siparis-kartlari :siparisler="$company->orders" />
    </x-panel.kutu>
@endsection
