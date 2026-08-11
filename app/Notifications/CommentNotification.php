<?php

namespace App\Notifications;

use App\Models\Comment;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Notifications\Notification;

class CommentNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Comment $comment
    ) {}

    public function via(object $notifiable): array
    {
        return ['database', 'broadcast'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'comment',
            'message' => $this->comment->user->name
                .' commented on your post.',
            'user_id' => $this->comment->user_id,
            'post_id' => $this->comment->post_id,
            'comment_id' => $this->comment->id,
        ];
    }

    public function toBroadcast(object $notifiable): BroadcastMessage
    {
        return new BroadcastMessage([
            'type' => 'comment',
            'message' => $this->comment->user->name
                .' commented on your post.',
            'user_id' => $this->comment->user_id,
            'post_id' => $this->comment->post_id,
            'comment_id' => $this->comment->id,
        ]);
    }
}
