<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Post;
use App\Notifications\CommentNotification;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, Post $post)
    {
        $request->validate([
            'content' => 'required|string|max:1000',
        ]);

        $comment = Comment::create([
            'user_id' => auth()->id(),
            'post_id' => $post->id,
            'content' => $request->content,
        ]);

        if ($post->user_id !== auth()->id()) {

            $post->user->notify(
                new CommentNotification($comment)
            );
        }

        return back()->with(
            'success',
            'Comment added successfully.'
        );
    }

    public function destroy(Comment $comment)
    {
        if ($comment->user_id !== auth()->id()) {
            abort(403);
        }

        $comment->delete();

        return redirect()
            ->route('dashboard')
            ->with('success', 'Comment deleted successfully!');
    }
}
