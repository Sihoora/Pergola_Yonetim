@extends('admin.tema')

@section('master')
    <div class="card">
        <div class="card-body text-center">
            <h1 class="h2 font-weight-bold">Hoş geldiniz!</h1>
            <p class="text-muted mb-0">Pergola Yönetim Sistemine hoş geldin, {{ auth()->user()->name }}.</p>
        </div>
    </div>

    <div class="row">
        @foreach ($durumlar as $durum)
            <div class="col-lg-3 col-6">
                <div class="small-box bg-{{ $durum->renk() }}">
                    <div class="inner">
                        <h3>{{ $projeSayilari[$durum->value] ?? 0 }}</h3>
                        <p>{{ $durum->etiket() }}</p>
                    </div>
                    <div class="icon"><i class="fas fa-cubes"></i></div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row">
        @foreach ([
            ['baslik' => 'Gelen Kutusu', 'tur' => 'surec', 'liste' => $surecBildirimleri, 'ikon' => 'fas fa-exclamation-circle text-danger'],
            ['baslik' => 'Bahsedilmeler', 'tur' => 'bahsedilme', 'liste' => $bahsedilmeler, 'ikon' => 'fas fa-at text-primary'],
        ] as $kutu)
            <div class="col-md-6">
                <x-panel.kutu :baslik="$kutu['baslik']">
                    @forelse ($kutu['liste'] as $bildirim)
                        <a href="{{ route('notifications.ac', $bildirim->id) }}" class="d-flex text-dark border-bottom py-2">
                            <i class="{{ $kutu['ikon'] }} fa-lg mt-1 mr-3"></i>
                            <span>
                                {{ $bildirim->data['title'] }}
                                @isset($bildirim->data['message'])
                                    <small class="d-block text-muted">"{{ Str::limit($bildirim->data['message'], 100) }}"</small>
                                @endisset
                                <small class="d-block text-muted">{{ $bildirim->created_at->diffForHumans() }}</small>
                            </span>
                        </a>
                    @empty
                        <p class="text-muted mb-0">Okunmamış bildiriminiz yok.</p>
                    @endforelse

                    @if ($kutu['liste']->isNotEmpty())
                        <form method="POST" action="{{ route('notifications.markAllAsRead') }}" class="mt-3 text-right">
                            @csrf
                            <input type="hidden" name="tur" value="{{ $kutu['tur'] }}">
                            <button type="submit" class="btn btn-sm btn-outline-secondary">Tümünü Okundu İşaretle</button>
                        </form>
                    @endif
                </x-panel.kutu>
            </div>
        @endforeach
    </div>
@endsection
