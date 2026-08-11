<?php

namespace App\Notifications;

use App\Models\FriendRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Notifications\Notification;

class FriendRequestNotification extends Notification
{
    use Queueable;

    public function __construct(
        public FriendRequest $friendRequest
    ) {}

    public function via(object $notifiable): array
    {
        return ['database', 'broadcast'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'friend_request',
            'message' => $this->friendRequest->sender->name
                .' sent you a friend request.',
            'sender_id' => $this->friendRequest->sender_id,
            'friend_request_id' => $this->friendRequest->id,
        ];
    }

    public function toBroadcast(object $notifiable): BroadcastMessage
    {
        return new BroadcastMessage([
            'type' => 'friend_request',
            'message' => $this->friendRequest->sender->name
                .' sent you a friend request.',
            'sender_id' => $this->friendRequest->sender_id,
            'friend_request_id' => $this->friendRequest->id,
        ]);
    }
}
