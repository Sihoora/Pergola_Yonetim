@extends('admin.tema')

@php
    use App\Enums\DosyaTuru;

    $sekmeler = [
        'detay' => 'Proje Detayı',
        'uretim-emirleri' => 'Üretim Emirleri',
        'dosyalar' => 'Dosyalar',
        'uretim-malzeme' => 'Üretim Malzeme Listesi',
        'montaj-malzeme' => 'Montaj Malzeme Listesi',
        'depo-sevkiyat' => 'Depo & Sevkiyat',
        'siparisler' => 'Proje İçin Siparişler',
    ];
    $siparisNotlari = $proje->notlar->where('is_order_note', true);
    $surecNotlari = $proje->notlar->where('is_order_note', false)->where('surec', $proje->surec->value);
    $zorunluDosya = $proje->surec->zorunluDosya();
@endphp

@section('master')
    {{-- Süreç çubuğu --}}
    <ul class="taskbar mb-2">
        @foreach ($surecler as $surec)
            <li @class(['active' => $proje->surec === $surec])>
                <span>{{ $loop->iteration }}</span>
                <p>{{ $surec->value }}</p>
            </li>
        @endforeach
    </ul>
    <ul class="taskbar-date mb-3">
        @foreach ($proje->surecTarihleri as $tamamlanan)
            <li>{{ $tamamlanan->surec }}: {{ $tamamlanan->tarih->translatedFormat('d F Y H:i') }}</li>
        @endforeach
        <li>{{ $proje->surec->value }}: <em>Devam ediyor</em></li>
    </ul>

    <x-panel.kutu :baslik="$proje->proje_kodu.' / '.$proje->proje_adi">
        <x-slot:araclar>
            @can('production order')
                <button type="button" class="btn btn-sm btn-primary" data-toggle="modal" data-target="#modal-uretim-emri">
                    <i class="fas fa-cog mr-1"></i> Üretim Emri Oluştur
                </button>
            @endcan
            <button type="button" class="btn btn-sm btn-warning" data-toggle="modal" data-target="#modal-order-note">
                <i class="fas fa-edit mr-1"></i> Sipariş Notu Oluştur
            </button>
            <a href="{{ route('proje.pdf', $proje) }}" class="btn btn-sm btn-success">
                <i class="fas fa-file-pdf mr-1"></i> PDF Oluştur
            </a>
            <a href="{{ route('proje.edit', $proje) }}" class="btn btn-sm btn-secondary">Düzenle</a>
        </x-slot:araclar>

        <dl class="row mb-0">
            <div class="col-md-3"><dt>Müşteri</dt><dd>{{ $proje->musteri }}</dd></div>
            <div class="col-md-3"><dt>Oluşturulma Tarihi</dt><dd>{{ $proje->created_at->format('d/m/Y') }}</dd></div>
            <div class="col-md-3"><dt>Teslim Tarihi</dt><dd>{{ $proje->teslim_tarihi->format('d/m/Y') }}</dd></div>
            <div class="col-md-3">
                <dt>Durum</dt>
                <dd><span class="badge badge-{{ $proje->durum->renk() }}">{{ $proje->durum->etiket() }}</span></dd>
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
                    <h5 class="details-header-text">ÜRÜNLER</h5>
                    @forelse ($proje->urunler as $urun)
                        <x-panel.urun-karti :urun="$urun" />
                    @empty
                        <p class="text-muted">Henüz ürün eklenmedi.</p>
                    @endforelse
                </div>
                <div class="col-md-4">
                    <h5 class="details-header-text">SİPARİŞ NOTLARI</h5>
                    <ul class="todo-list">
                        @forelse ($siparisNotlari as $not)
                            <li><i class="fas fa-sticky-note mr-2"></i><span class="text">{{ $not->not }}</span></li>
                        @empty
                            <li class="text-muted">Sipariş notu bulunmamaktadır.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>

        <div class="tab-pane fade" id="uretim-emirleri" role="tabpanel">
            <x-panel.kutu :baslik="$proje->surec->value.': Üretim Emirleri ve Süreç Notları'">
                @if ($zorunluDosya && $proje->files->where('file_type', $zorunluDosya->value)->isEmpty())
                    <div class="alert alert-warning">
                        Bu aşamayı ilerletmek için "{{ $zorunluDosya->etiket() }}" bölümüne dosya yüklenmesi gerekiyor.
                    </div>
                @endif

                <x-panel.surec-notlari :notlar="$surecNotlari" metin-alani="not" rota="note.toggle"
                    :ilerlet-rota="$proje->surec->sonraki() ? route('proje.ilerletSurec', $proje) : null" />
            </x-panel.kutu>
        </div>

        <div class="tab-pane fade" id="dosyalar" role="tabpanel">
            <x-panel.proje-dosyalari :proje="$proje" :tur="DosyaTuru::Genel" />
            <x-panel.proje-dosyalari :proje="$proje" :tur="DosyaTuru::TeknikCizim" />
        </div>
        <div class="tab-pane fade" id="uretim-malzeme" role="tabpanel">
            <x-panel.proje-dosyalari :proje="$proje" :tur="DosyaTuru::MalzemeListesi" />
        </div>
        <div class="tab-pane fade" id="montaj-malzeme" role="tabpanel">
            <x-panel.proje-dosyalari :proje="$proje" :tur="DosyaTuru::MontajListesi" />
        </div>
        <div class="tab-pane fade" id="depo-sevkiyat" role="tabpanel">
            <x-panel.proje-dosyalari :proje="$proje" :tur="DosyaTuru::DepoSevkiyat" />
        </div>

        <div class="tab-pane fade" id="siparisler" role="tabpanel">
            <x-panel.kutu baslik="Projeye Bağlı Siparişler">
                @can('create orders')
                    <x-slot:araclar>
                        <a href="{{ route('order-create', ['proje_id' => $proje->id]) }}" class="btn btn-sm btn-success">Bu Projeye Sipariş Oluştur</a>
                    </x-slot:araclar>
                @endcan
                <table class="table table-sm mb-0">
                    <thead><tr><th>Kod</th><th>Ürün</th><th>Adet</th><th>Firma</th><th>Durum</th></tr></thead>
                    <tbody>
                        @forelse ($proje->siparisler as $siparis)
                            <tr>
                                <td><a href="{{ route('order.details', $siparis) }}">{{ $siparis->order_code }}</a></td>
                                <td>{{ $siparis->product_name }}</td>
                                <td>{{ $siparis->quantity }}</td>
                                <td>{{ $siparis->company->company_name ?? '-' }}</td>
                                <td><span class="badge badge-{{ $siparis->status->renk() }}">{{ $siparis->status->value }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-muted">Bu projeye bağlı sipariş yok.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </x-panel.kutu>
            <x-panel.proje-dosyalari :proje="$proje" :tur="DosyaTuru::IlaveSiparis" />
        </div>
    </div>

    @can('production order')
        <x-panel.not-modal id="modal-uretim-emri" baslik="Üretim Emri Oluştur" :rota="route('note.store')" alan="not">
            <input type="hidden" name="proje_id" value="{{ $proje->id }}">
            <div class="form-group">
                <label for="uretim-emri-surec">Süreç Seçin</label>
                <select class="form-control" id="uretim-emri-surec" name="surec">
                    @foreach ($surecler as $surec)
                        <option @selected($proje->surec === $surec)>{{ $surec->value }}</option>
                    @endforeach
                </select>
            </div>
        </x-panel.not-modal>
    @endcan
    <x-panel.not-modal id="modal-order-note" baslik="Sipariş Notu Oluştur" :rota="route('note.store')" alan="not">
        <input type="hidden" name="proje_id" value="{{ $proje->id }}">
        <input type="hidden" name="is_order_note" value="1">
    </x-panel.not-modal>
    <x-panel.onizleme-modal />
@endsection
