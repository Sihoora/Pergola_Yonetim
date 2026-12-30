<?php

namespace App\Notifications;

use App\Models\Project;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SurecIlerlemeBildirimi extends Notification implements ShouldQueue
{
    use Queueable;

    private string $surec;

    public function __construct(private Project $proje)
    {
        // Kuyruk gecikirse bildirimde o anki değil, ilerletilen aşama yazsın
        $this->surec = $proje->surec->value;
    }

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("{$this->proje->proje_adi}: {$this->surec}")
            ->greeting("Merhaba {$notifiable->name},")
            ->line("{$this->proje->proje_kodu} kodlu \"{$this->proje->proje_adi}\" projesi \"{$this->surec}\" aşamasına geçti.")
            ->action('Proje Detayları', route('proje.detay', $this->proje))
            ->line('Bu aşamadaki notları ve dosyaları proje sayfasından takip edebilirsiniz.')
            ->salutation('Pergola Yönetim Sistemi');
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'proje_id' => $this->proje->id,
            'title' => "{$this->proje->proje_adi} projesi \"{$this->surec}\" aşamasına geçti.",
            'url' => route('proje.detay', $this->proje, absolute: false),
        ];
    }
}
