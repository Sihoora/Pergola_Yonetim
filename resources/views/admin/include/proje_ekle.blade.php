@extends('admin.tema')

@php
    use App\Enums\DosyaTuru;
    use App\Enums\ProjeDurumu;
    use App\Models\Urun;

    $duzenleme = isset($proje);
@endphp

@section('master')
    <x-panel.kutu :baslik="$duzenleme ? 'Proje Düzenle' : 'Proje Ekle'">
        @if ($duzenleme)
            <x-slot:araclar>
                <a href="{{ route('proje.detay', $proje) }}" class="btn btn-sm btn-success">Proje Detayına Git</a>
            </x-slot:araclar>
        @endif

        <form action="{{ $duzenleme ? route('proje.update', $proje) : route('proje.store') }}" method="POST">
            @csrf
            @if ($duzenleme)
                @method('PUT')
            @endif

            <div class="row">
                <div class="col-md form-group">
                    <label for="proje_kodu">Proje Kodu</label>
                    <input type="text" id="proje_kodu" class="form-control" value="{{ $proje->proje_kodu ?? $newProjectCode }}" disabled>
                </div>
                <div class="col-md form-group">
                    <label for="proje_adi">Proje Adı</label>
                    <input type="text" id="proje_adi" name="proje_adi" class="form-control @error('proje_adi') is-invalid @enderror"
                           value="{{ old('proje_adi', $proje->proje_adi ?? '') }}" maxlength="50" required>
                </div>
                <div class="col-md form-group">
                    <label for="musteri">Müşteri</label>
                    <input type="text" id="musteri" name="musteri" class="form-control @error('musteri') is-invalid @enderror"
                           value="{{ old('musteri', $proje->musteri ?? '') }}" maxlength="50" required>
                </div>
                <div class="col-md form-group">
                    <label for="teslim_tarihi">Teslim Tarihi</label>
                    <input type="date" id="teslim_tarihi" name="teslim_tarihi" class="form-control @error('teslim_tarihi') is-invalid @enderror"
                           value="{{ old('teslim_tarihi', isset($proje) ? $proje->teslim_tarihi->format('Y-m-d') : '') }}" required>
                </div>
                @if ($duzenleme)
                    <div class="col-md form-group">
                        <label for="durum">Durum</label>
                        <select id="durum" name="durum" class="form-control">
                            @foreach (ProjeDurumu::cases() as $durum)
                                <option value="{{ $durum->value }}" @selected(old('durum', $proje->durum->value) === $durum->value)>{{ $durum->etiket() }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif
            </div>

            <div class="text-right">
                <button type="submit" class="btn btn-success">{{ $duzenleme ? 'Projeyi Güncelle' : 'Yeni Proje Oluştur' }}</button>
            </div>
        </form>
    </x-panel.kutu>

    @if ($duzenleme)
        <div class="row">
            <div class="col-md-8">
                <x-panel.kutu :baslik="$duzenlenenUrun->exists ? 'Ürünü Düzenle' : 'Ürün Ekle'" id="urun-formu">
                    <form method="POST" action="{{ $duzenlenenUrun->exists ? route('urun.update', $duzenlenenUrun) : route('urun.store') }}">
                        @csrf
                        @if ($duzenlenenUrun->exists)
                            @method('PUT')
                        @endif
                        <input type="hidden" name="proje_id" value="{{ $proje->id }}">

                        <div class="form-group">
                            <label for="urun_name">Ürün Grubu</label>
                            <select class="form-control" id="urun_name" name="urun_name" required>
                                <option value="">Ürün Grubu Seçiniz</option>
                                @foreach (Urun::GRUPLAR as $grup)
                                    <option @selected(old('urun_name', $duzenlenenUrun->urun_name) === $grup)>{{ $grup }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="row">
                            @foreach (Urun::ALANLAR as $alan => $etiket)
                                <div class="col-sm-6 col-lg-4 form-group">
                                    <label for="{{ $alan }}">{{ $etiket }}</label>
                                    <input type="text" id="{{ $alan }}" name="{{ $alan }}" class="form-control @error($alan) is-invalid @enderror"
                                           value="{{ old($alan, $duzenlenenUrun->{$alan}) }}" maxlength="50"
                                           @isset(Urun::SECENEKLER[$alan]) list="{{ $alan }}-secenekler" @endisset
                                           @required(in_array($alan, ['en', 'boy']))>
                                    @isset(Urun::SECENEKLER[$alan])
                                        <datalist id="{{ $alan }}-secenekler">
                                            @foreach (Urun::SECENEKLER[$alan] as $secenek)
                                                <option value="{{ $secenek }}"></option>
                                            @endforeach
                                        </datalist>
                                    @endisset
                                </div>
                            @endforeach
                        </div>

                        <div class="text-right">
                            @if ($duzenlenenUrun->exists)
                                <a href="{{ route('proje.edit', $proje) }}" class="btn btn-secondary">Vazgeç</a>
                            @endif
                            <button type="submit" class="btn btn-success">Ürünü Kaydet</button>
                        </div>
                    </form>
                </x-panel.kutu>

                <x-panel.kutu baslik="Eklenen Ürünler">
                    @forelse ($proje->urunler as $urun)
                        <x-panel.urun-karti :urun="$urun">
                            <a href="{{ route('proje.edit', ['proje' => $proje, 'urun_id' => $urun->id]) }}#urun-formu" class="btn btn-warning btn-sm mb-1">Düzenle</a>
                        </x-panel.urun-karti>
                    @empty
                        <p class="text-muted mb-0">Henüz ürün eklenmedi.</p>
                    @endforelse
                </x-panel.kutu>
            </div>

            <div class="col-md-4">
                <x-panel.proje-dosyalari :proje="$proje" :tur="DosyaTuru::Genel" />

                <x-panel.kutu baslik="Sipariş Notları">
                    <x-slot:araclar>
                        <button type="button" class="btn btn-sm btn-warning" data-toggle="modal" data-target="#modal-order-note">Not Ekle</button>
                    </x-slot:araclar>
                    <ul class="todo-list">
                        @forelse ($proje->notlar->where('is_order_note', true) as $not)
                            <li><i class="fas fa-sticky-note mr-2"></i><span class="text">{{ $not->not }}</span></li>
                        @empty
                            <li class="text-muted">Sipariş notu bulunmamaktadır.</li>
                        @endforelse
                    </ul>
                </x-panel.kutu>
            </div>
        </div>

        <x-panel.not-modal id="modal-order-note" baslik="Sipariş Notu Oluştur" :rota="route('note.store')" alan="not">
            <input type="hidden" name="proje_id" value="{{ $proje->id }}">
            <input type="hidden" name="is_order_note" value="1">
        </x-panel.not-modal>
        <x-panel.onizleme-modal />
    @endif
@endsection
