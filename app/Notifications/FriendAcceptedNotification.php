<?php

namespace App\Notifications;

use App\Models\FriendRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Notifications\Notification;

class FriendAcceptedNotification extends Notification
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
            'type' => 'friend_accepted',
            'message' => $this->friendRequest->receiver->name
                .' accepted your friend request.',
            'user_id' => $this->friendRequest->receiver_id,
            'friend_request_id' => $this->friendRequest->id,
        ];
    }

    public function toBroadcast(object $notifiable): BroadcastMessage
    {
        return new BroadcastMessage([
            'type' => 'friend_accepted',
            'message' => $this->friendRequest->receiver->name
                .' accepted your friend request.',
            'user_id' => $this->friendRequest->receiver_id,
            'friend_request_id' => $this->friendRequest->id,
        ]);
    }
}
