<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function create()
    {
        return view('posts.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'content' => 'required|string|max:5000',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:5120',
            'video' => 'nullable|mimes:mp4,mov,avi,webm|max:51200',
            'privacy' => 'required|in:public,friends,only_me',
        ]);

        $imagePath = null;
        $videoPath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')
                ->store('posts/images', 'public');
        }

        if ($request->hasFile('video')) {
            $videoPath = $request->file('video')
                ->store('posts/videos', 'public');
        }

        Post::create([
            'user_id' => auth()->id(),
            'content' => $request->content,
            'image' => $imagePath,
            'video' => $videoPath,
            'privacy' => $request->privacy,
        ]);

        return redirect()
            ->route('dashboard')
            ->with('success', 'Post published successfully!');
    }

    public function index()
    {
        $posts = Post::with([
            'user',
            'comments.user',
            'likes',
        ])
            ->latest()
            ->get();

        return view('dashboard', compact('posts'));
    }

    public function edit(Post $post)
    {
        if ($post->user_id !== auth()->id()) {
            abort(403);
        }

        return view('posts.edit', compact('post'));
    }

    public function update(Request $request, Post $post)
    {
        if ($post->user_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'content' => 'required|string|max:5000',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:5120',
            'video' => 'nullable|mimes:mp4,mov,avi,webm|max:51200',
            'privacy' => 'required|in:public,friends,only_me',
        ]);

        $data = [
            'content' => $request->content,
            'privacy' => $request->privacy,
        ];

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')
                ->store('posts/images', 'public');
        }

        if ($request->hasFile('video')) {
            $data['video'] = $request->file('video')
                ->store('posts/videos', 'public');
        }

        $post->update($data);

        return redirect()
            ->route('dashboard')
            ->with('success', 'Post updated successfully!');
    }

    public function destroy(Post $post)
    {
        if ($post->user_id !== auth()->id()) {
            abort(403);
        }

        $post->delete();

        return redirect()
            ->route('dashboard')
            ->with('success', 'Post deleted successfully!');
    }
}
