<?php

namespace App\Events;

use App\Models\ChatMessage;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;

class MessageSent implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets;

    public function __construct(private ChatMessage $message)
    {
        //
    }

    public function broadcastOn(): PrivateChannel
    {
        return new PrivateChannel('chat');
    }

    /**
     * Mesajın içeriği gönderilmez, sohbet ekranı bunu alınca listeyi yeniler.
     */
    public function broadcastWith(): array
    {
        return ['id' => $this->message->id];
    }
}
