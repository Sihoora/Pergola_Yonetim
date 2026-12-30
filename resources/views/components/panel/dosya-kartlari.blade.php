@props(['dosyalar', 'rota'])

@if ($dosyalar->isEmpty())
    <p class="text-muted mb-0">Yüklenen dosya yok.</p>
@else
    <div class="d-flex flex-wrap">
        @foreach ($dosyalar as $dosya)
            <div class="file-card">
                <div class="product-header">
                    <h5 class="product-title" title="{{ $dosya->file_name }}">{{ $dosya->file_name }}</h5>
                </div>
                <div class="d-flex justify-content-between">
                    <button type="button" class="btn btn-sm btn-info" title="Görüntüle" data-onizle="{{ route($rota.'.preview', $dosya) }}">
                        <i class="fas fa-eye"></i>
                    </button>
                    <a href="{{ route($rota.'.download', $dosya) }}" class="btn btn-sm btn-primary" title="İndir">
                        <i class="fas fa-download"></i>
                    </a>
                    <form action="{{ route($rota.'.delete', $dosya) }}" method="POST" data-onay="Dosya silinsin mi?">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" title="Sil"><i class="fas fa-trash"></i></button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
@endif
