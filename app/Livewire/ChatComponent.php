<?php

namespace App\Livewire;

use App\Events\MessageSent;
use App\Models\ChatMessage;
use App\Models\User;
use App\Notifications\MentionNotification;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Collection as SupportCollection;
use Illuminate\Support\Facades\Notification;
use Livewire\Attributes\Renderless;
use Livewire\Attributes\Validate;
use Livewire\Component;

class ChatComponent extends Component
{
    #[Validate('required|string|max:1000', as: 'mesaj')]
    public string $message = '';

    /**
     * Pusher açıksa yeni mesaj anında gelir, kapalıysa ekran 10 saniyede bir yenilenir.
     */
    public function getListeners(): array
    {
        return config('broadcasting.default') === 'pusher'
            ? ['echo-private:chat,MessageSent' => '$refresh']
            : [];
    }

    /**
     * @ yazıldığında açılan kullanıcı listesi.
     */
    #[Renderless]
    public function getUsersList(string $search = ''): array
    {
        return User::where('name', 'like', '%'.trim($search).'%')
            ->whereKeyNot(auth()->id())
            ->orderBy('name')
            ->limit(10)
            ->pluck('name')
            ->all();
    }

    public function sendMessage(): void
    {
        $this->message = trim($this->message);
        $this->validate();

        $etiketlenenler = $this->etiketlenenler($this->message);

        $mesaj = ChatMessage::create([
            'user_id' => auth()->id(),
            'message' => $this->message,
            'mentions' => $etiketlenenler->modelKeys() ?: null,
        ]);

        broadcast(new MessageSent($mesaj))->toOthers();
        Notification::send($etiketlenenler, new MentionNotification($mesaj, auth()->user()));

        $this->reset('message');
    }

    /**
     * Mesajda "@Ad Soyad" şeklinde geçen kullanıcıları bulur.
     */
    private function etiketlenenler(string $metin): Collection
    {
        if (! str_contains($metin, '@')) {
            return new Collection;
        }

        return User::whereKeyNot(auth()->id())->get()->filter(
            fn (User $user) => preg_match('/@'.preg_quote($user->name, '/').'(?![\p{L}\p{N}])/iu', $metin) === 1
        );
    }

    /**
     * Mesajı güvenli hale getirir ve etiketlenen isimleri renklendirir.
     */
    public function mesajHtml(ChatMessage $mesaj, SupportCollection $isimler): string
    {
        $html = e($mesaj->message);

        foreach ($mesaj->mentions ?? [] as $id) {
            if ($isim = $isimler->get($id)) {
                $html = preg_replace('/@'.preg_quote(e($isim), '/').'(?![\p{L}\p{N}])/iu', '<span class="mentioned-user">$0</span>', $html);
            }
        }

        return $html;
    }

    public function render()
    {
        $mesajlar = ChatMessage::with('user')->latest('id')->take(50)->get()->reverse();

        return view('livewire.chat-component', [
            'mesajlar' => $mesajlar,
            'isimler' => User::whereKey($mesajlar->pluck('mentions')->flatten()->filter()->unique())->pluck('name', 'id'),
        ]);
    }
}
