@props(['siparisler'])

<div class="row">
    @forelse ($siparisler as $siparis)
        <div class="col-md-6 col-lg-4">
            <a href="{{ route('order.details', $siparis) }}" class="card shadow-sm text-dark">
                <div class="card-body">
                    <h5 class="card-title font-weight-bold">{{ $siparis->product_name }}</h5>
                    <p class="card-text">
                        <strong>Adet:</strong> {{ $siparis->quantity }}<br>
                        <strong>Tür:</strong> {{ $siparis->order_type }}<br>
                        <strong>Sipariş Kodu:</strong> {{ $siparis->order_code }}
                    </p>
                </div>
                <div class="card-footer text-right">
                    <small class="text-muted">Sipariş Tarihi: {{ $siparis->created_at->format('d/m/Y') }}</small>
                </div>
            </a>
        </div>
    @empty
        <p class="col-12 text-muted mb-0">Geçmiş sipariş bulunamadı.</p>
    @endforelse
</div>
