@extends('admin.tema')

@php
    use App\Enums\SiparisDosyaTuru;

    $sekmeler = [
        'detay' => 'Sipariş Detayı',
        'gecmis' => 'Geçmiş Siparişler',
        'dosyalar' => 'Dosyalar',
    ];
@endphp

@section('master')
    <x-panel.kutu :baslik="'Sipariş '.$order->order_code">
        <x-slot:araclar>
            @can('view projects')
                <button type="button" class="btn btn-sm btn-info" data-toggle="modal" data-target="#modal-order-note">Sipariş Notu Oluştur</button>
            @endcan
            @can('create orders')
                <a href="{{ route('order.edit', $order) }}" class="btn btn-sm btn-secondary">Düzenle</a>
            @endcan
        </x-slot:araclar>

        <dl class="row mb-0">
            <div class="col-md-2"><dt>Sipariş Türü</dt><dd>{{ $order->order_type }}</dd></div>
            <div class="col-md-2"><dt>Ürün Adı</dt><dd>{{ $order->product_name }}</dd></div>
            <div class="col-md-2"><dt>Ürün Adedi</dt><dd>{{ $order->quantity }}</dd></div>
            <div class="col-md-2">
                <dt>Proje</dt>
                <dd>
                    @if ($order->proje)
                        <a href="{{ route('proje.detay', $order->proje) }}">{{ $order->proje->proje_adi }}</a>
                    @else
                        -
                    @endif
                </dd>
            </div>
            <div class="col-md-2"><dt>Firma</dt><dd>{{ $order->company->company_name ?? '-' }}</dd></div>
            <div class="col-md-2">
                <dt>Durum</dt>
                <dd><span class="badge badge-{{ $order->status->renk() }}">{{ $order->status->value }}</span></dd>
            </div>
        </dl>
    </x-panel.kutu>

    <ul class="nav nav-tabs" role="tablist">
        @foreach ($sekmeler as $id => $ad)
            <li class="nav-item">
                <a class="nav-link {{ $loop->first ? 'active' : '' }}" data-toggle="tab" href="#{{ $id }}" role="tab">{{ $ad }}</a>
            </li>
        @endforeach
    </ul>

    <div class="tab-content pt-3">
        <div class="tab-pane fade show active" id="detay" role="tabpanel">
            <div class="row">
                <div class="col-md-8">
                    <x-panel.kutu :baslik="$order->status->value.': Süreç Notları'">
                        <x-panel.surec-notlari :notlar="$order->order_notes->where('status', $order->status->value)" metin-alani="note" rota="order.note.toggle"
                            :ilerlet-rota="$order->status->sonraki() && auth()->user()->can('create orders') ? route('order.ilerletSurec', $order) : null" />
                    </x-panel.kutu>
                </div>
                <div class="col-md-4">
                    <x-panel.kutu baslik="Sipariş İçeriği">
                        <div class="uploaded-file">
                            @if ($icerikResmi)
                                <img src="{{ route('order-files.preview', $icerikResmi) }}" alt="{{ $icerikResmi->file_name }}">
                            @else
                                <span class="text-muted">Dosya bulunamadı.</span>
                            @endif
                        </div>
                    </x-panel.kutu>
                </div>
            </div>
        </div>

        <div class="tab-pane fade" id="gecmis" role="tabpanel">
            <x-panel.kutu baslik="Firmadan Yapılan Geçmiş Siparişler">
                <x-panel.siparis-kartlari :siparisler="$gecmisSiparisler" />
            </x-panel.kutu>
        </div>

        <div class="tab-pane fade" id="dosyalar" role="tabpanel">
            <x-panel.kutu baslik="Sipariş Dosyaları">
                <form action="{{ route('order-files.upload', $order) }}" method="POST" enctype="multipart/form-data" class="form-inline">
                    @csrf
                    <input type="file" name="file" class="form-control-file w-auto mr-2" required aria-label="Dosya">
                    <select name="file_type" class="form-control form-control-sm mr-2" aria-label="Dosya türü">
                        @foreach (SiparisDosyaTuru::cases() as $tur)
                            <option value="{{ $tur->value }}">{{ $tur->etiket() }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-sm btn-success">Yükle</button>
                </form>

                @foreach (SiparisDosyaTuru::cases() as $tur)
                    @php $dosyalar = $order->order_files->where('file_type', $tur->value); @endphp
                    @if ($dosyalar->isNotEmpty())
                        <h6 class="mt-4 font-weight-bold">{{ $tur->etiket() }}</h6>
                        <x-panel.dosya-kartlari :dosyalar="$dosyalar" rota="order-files" />
                    @endif
                @endforeach
            </x-panel.kutu>
        </div>
    </div>

    @can('view projects')
        <x-panel.not-modal id="modal-order-note" baslik="Sipariş Notu Oluştur" :rota="route('order.note.store')" alan="note">
            <input type="hidden" name="order_id" value="{{ $order->id }}">
        </x-panel.not-modal>
    @endcan
    <x-panel.onizleme-modal />
@endsection
