<?php

namespace App\Actions\Jetstream;

use App\Models\Order;
use App\Models\Project;
use App\Models\User;
use Illuminate\Validation\ValidationException;
use Laravel\Jetstream\Contracts\DeletesUsers;

class DeleteUser implements DeletesUsers
{
    /**
     * Kullanıcı silinince oluşturduğu proje ve siparişler de silindiği için
     * kaydı olan hesapların silinmesine izin verilmez.
     */
    public function delete(User $user): void
    {
        $kaydiVar = Project::where('created_by', $user->id)->exists()
            || Order::where('created_by', $user->id)->exists();

        if ($kaydiVar) {
            throw ValidationException::withMessages([
                'password' => 'Oluşturduğunuz proje veya siparişler olduğu için hesabınız silinemez.',
            ]);
        }

        if ($user->hasRole('Admin') && User::role('Admin')->count() === 1) {
            throw ValidationException::withMessages([
                'password' => 'Sistemdeki son yönetici hesabı silinemez.',
            ]);
        }

        $user->tokens->each->delete();
        $user->delete();
    }
}
