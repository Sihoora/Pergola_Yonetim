@php
    $menuler = [
        ['baslik' => 'İmalat Menüsü', 'ikon' => 'fas fa-industry', 'linkler' => [
            ['rota' => 'proje_ekle', 'ad' => 'Yeni Proje Oluştur', 'ikon' => 'fas fa-plus-circle'],
            ['rota' => 'proje-liste', 'ad' => 'Proje Yönetim', 'ikon' => 'fas fa-list-ul'],
        ]],
        ['baslik' => 'Sipariş Menüsü', 'ikon' => 'fas fa-box-open', 'linkler' => [
            ['rota' => 'order-create', 'ad' => 'Satın Alma', 'ikon' => 'fas fa-plus-circle', 'izin' => 'create orders'],
            ['rota' => 'order.list', 'ad' => 'Sipariş Yönetim', 'ikon' => 'fas fa-list-ul'],
        ]],
        ['baslik' => 'Firma Menüsü', 'ikon' => 'fas fa-building', 'linkler' => [
            ['rota' => 'company-create', 'ad' => 'Firma Oluştur', 'ikon' => 'fas fa-plus-circle'],
            ['rota' => 'company.list', 'ad' => 'Firma Yönetim', 'ikon' => 'fas fa-list-ul'],
        ]],
        ['baslik' => 'İletişim', 'ikon' => 'fas fa-comments', 'linkler' => [
            ['rota' => 'chat.index', 'ad' => 'Sohbet Odası', 'ikon' => 'fas fa-comment-dots'],
        ]],
        ['baslik' => 'Ayarlar', 'ikon' => 'fas fa-user-cog', 'linkler' => [
            ['rota' => 'users.index', 'ad' => 'Kullanıcılar ve Roller', 'ikon' => 'fas fa-users-cog', 'izin' => 'access admin area'],
            ['rota' => 'profile.show', 'ad' => 'Profilim', 'ikon' => 'fas fa-user'],
        ]],
    ];
@endphp

<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="{{ route('dashboard') }}" class="brand-link">
        <img src="{{ asset('admin/dist/img/LOGO.jpg') }}" alt="Pergola" class="brand-logo mx-auto">
    </a>

    <div class="sidebar">
        <div class="user-panel mt-3 pb-3 mb-3 d-flex align-items-center">
            <div class="image">
                <i class="fas fa-user-circle fa-2x text-light"></i>
            </div>
            <div class="info">
                <span class="d-block text-light">{{ auth()->user()->name }}</span>
                <small class="text-muted">{{ auth()->user()->roles->pluck('name')->join(', ') }}</small>
            </div>
        </div>

        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                @foreach ($menuler as $menu)
                    @php $acik = request()->routeIs(array_column($menu['linkler'], 'rota')); @endphp
                    <li class="nav-item has-treeview {{ $acik ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link {{ $acik ? 'active' : '' }}">
                            <i class="nav-icon {{ $menu['ikon'] }}"></i>
                            <p>{{ $menu['baslik'] }} <i class="right fas fa-angle-left"></i></p>
                        </a>
                        <ul class="nav nav-treeview">
                            @foreach ($menu['linkler'] as $link)
                                @continue(isset($link['izin']) && ! auth()->user()->can($link['izin']))
                                <li class="nav-item">
                                    <a href="{{ route($link['rota']) }}" class="nav-link {{ request()->routeIs($link['rota']) ? 'active' : '' }}">
                                        <i class="nav-icon {{ $link['ikon'] }}"></i>
                                        <p>{{ $link['ad'] }}</p>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </li>
                @endforeach

                <li class="nav-item">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="nav-link btn btn-link text-left w-100">
                            <i class="nav-icon fas fa-sign-out-alt"></i>
                            <p>Çıkış Yap</p>
                        </button>
                    </form>
                </li>
            </ul>
        </nav>
    </div>
</aside>
