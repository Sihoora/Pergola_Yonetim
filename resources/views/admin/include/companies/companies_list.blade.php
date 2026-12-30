@extends('admin.tema')

@section('master')
    <x-panel.kutu baslik="Firma Listesi">
        <table class="table table-bordered table-striped veri-tablosu">
            <thead>
                <tr>
                    <th>Firma Adı</th>
                    <th>E-posta</th>
                    <th>Şehir</th>
                    <th>Yetkili Kişi</th>
                    <th>İşlemler</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($companies as $company)
                    <tr>
                        <td>{{ $company->company_name }}</td>
                        <td>{{ $company->email }}</td>
                        <td>{{ $company->city }}</td>
                        <td>{{ $company->contact_person }}</td>
                        <td class="text-nowrap">
                            <a class="btn btn-sm btn-primary" href="{{ route('company.details', $company) }}">Detay</a>
                            <a class="btn btn-sm btn-secondary" href="{{ route('company-edit', $company) }}">Düzenle</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </x-panel.kutu>
@endsection
