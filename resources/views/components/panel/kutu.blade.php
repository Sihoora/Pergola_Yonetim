@props(['baslik'])

<div {{ $attributes->class('card card-primary card-outline') }}>
    <div class="card-header">
        <h3 class="card-title">{{ $baslik }}</h3>
        @isset($araclar)
            <div class="card-tools">{{ $araclar }}</div>
        @endisset
    </div>
    <div class="card-body">
        {{ $slot }}
    </div>
</div>
