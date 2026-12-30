@props(['urun'])

<div class="product-card">
    <div class="product-header justify-content-between">
        <h5 class="product-title">{{ $urun->urun_name }}</h5>
        {{ $slot }}
    </div>
    <div class="product-info">
        @foreach (App\Models\Urun::ALANLAR as $alan => $etiket)
            <div class="product-info-item">
                <strong>{{ $etiket }}</strong>
                <p>{{ $urun->{$alan} ?: '-' }}</p>
            </div>
        @endforeach
    </div>
</div>
