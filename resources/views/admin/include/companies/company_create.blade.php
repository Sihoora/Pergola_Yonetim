@extends('admin.tema')

@php
    $duzenleme = isset($company);
    $alanlar = [
        'company_name' => ['Firma Adı', 'text', 50, true],
        'phone' => ['Telefon', 'text', 50, false],
        'email' => ['E-posta', 'email', 50, true],
        'tax_id' => ['Vergi Kimlik Numarası', 'text', 50, false],
        'address' => ['Adres', 'text', 255, true],
        'city' => ['Şehir', 'text', 50, true],
        'contact_person' => ['İlgili Kişi', 'text', 50, false],
        'contact_phone' => ['İlgili Kişi Telefon', 'text', 50, false],
    ];
@endphp

@section('master')
    <x-panel.kutu :baslik="$duzenleme ? 'Firmayı Güncelle' : 'Yeni Firma Oluştur'">
        <form action="{{ $duzenleme ? route('company-update', $company) : route('companies.store') }}" method="POST">
            @csrf
            @if ($duzenleme)
                @method('PUT')
            @endif

            <div class="row">
                @foreach ($alanlar as $alan => [$etiket, $tip, $uzunluk, $zorunlu])
                    <div class="col-md-6 form-group">
                        <label for="{{ $alan }}">{{ $etiket }}</label>
                        <input type="{{ $tip }}" id="{{ $alan }}" name="{{ $alan }}" class="form-control @error($alan) is-invalid @enderror"
                               value="{{ old($alan, $company->{$alan} ?? '') }}" maxlength="{{ $uzunluk }}" @required($zorunlu)>
                    </div>
                @endforeach
            </div>

            <div class="text-right">
                <button type="submit" class="btn btn-success">{{ $duzenleme ? 'Firmayı Güncelle' : 'Yeni Firma Oluştur' }}</button>
            </div>
        </form>
    </x-panel.kutu>
@endsection
