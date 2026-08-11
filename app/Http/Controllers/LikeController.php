<?php

namespace App\Http\Controllers;

use App\Models\Like;
use App\Models\Post;
use App\Notifications\LikeNotification;

class LikeController extends Controller
{
    public function toggle(Post $post)
    {
        $user = auth()->user();

        $existingLike = Like::where('user_id', $user->id)
            ->where('post_id', $post->id)
            ->first();

        // Unlike
        if ($existingLike) {

            $existingLike->delete();

            return back()->with(
                'success',
                'Post unliked.'
            );
        }

        // Like
        $like = Like::create([
            'user_id' => $user->id,
            'post_id' => $post->id,
        ]);

        // Don't notify yourself
        if ($post->user_id !== $user->id) {

            $post->user->notify(
                new LikeNotification($like)
            );
        }

        return back()->with(
            'success',
            'Post liked.'
        );
    }
}
