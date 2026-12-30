<?php

use App\Models\User;
use Illuminate\Support\Facades\Artisan;

Artisan::command('kullanici:yonetici {email}', function (string $email) {
    $user = User::firstWhere('email', $email);

    if (! $user) {
        $this->error('Bu e-posta ile kayıtlı kullanıcı bulunamadı.');

        return 1;
    }

    $user->syncRoles('Admin');
    $this->info("{$user->name} artık yönetici.");

    return 0;
})->purpose('Kayıtlı bir kullanıcıyı yönetici yapar');
