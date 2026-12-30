<?php

namespace App\Notifications;

use App\Models\ChatMessage;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class MentionNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(private ChatMessage $message, private User $sender)
    {
        //
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'title' => "{$this->sender->name} sizi bir mesajda etiketledi",
            'message' => $this->message->message,
            'url' => route('chat.index', absolute: false),
            'sender_id' => $this->sender->id,
            'chat_message_id' => $this->message->id,
        ];
    }
}
