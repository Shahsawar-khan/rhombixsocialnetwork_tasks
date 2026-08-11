<?php

namespace App\Notifications;

use App\Models\Like;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Notifications\Notification;

class LikeNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Like $like
    ) {}

    public function via(object $notifiable): array
    {
        return ['database', 'broadcast'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'like',
            'message' => $this->like->user->name
                .' liked your post.',
            'user_id' => $this->like->user_id,
            'post_id' => $this->like->post_id,
            'like_id' => $this->like->id,
        ];
    }

    public function toBroadcast(object $notifiable): BroadcastMessage
    {
        return new BroadcastMessage([
            'type' => 'like',
            'message' => $this->like->user->name
                .' liked your post.',
            'user_id' => $this->like->user_id,
            'post_id' => $this->like->post_id,
            'like_id' => $this->like->id,
        ]);
    }
}
