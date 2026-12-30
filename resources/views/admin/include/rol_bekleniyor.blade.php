<x-guest-layout>
    <x-authentication-card>
        <x-slot name="logo">
            <x-authentication-card-logo />
        </x-slot>

        <h1 class="text-lg font-semibold text-gray-800">Hesabınız onay bekliyor</h1>
        <p class="mt-2 text-sm text-gray-600">
            Kaydınız alındı. Yönetici size bir rol atadığında panele giriş yapabileceksiniz.
        </p>

        <form method="POST" action="{{ route('logout') }}" class="mt-4 text-right">
            @csrf
            <x-button>Çıkış Yap</x-button>
        </form>
    </x-authentication-card>
</x-guest-layout>
