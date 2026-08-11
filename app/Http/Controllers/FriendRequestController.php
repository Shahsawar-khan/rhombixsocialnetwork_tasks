<?php

namespace App\Http\Controllers;

use App\Models\FriendRequest;
use App\Models\User;
use App\Notifications\FriendAcceptedNotification;
use App\Notifications\FriendRequestNotification;
use Illuminate\Http\Request;

class FriendRequestController extends Controller
{
    public function index()
    {
        $users = User::where('id', '!=', auth()->id())
            ->latest()
            ->get();

        $receivedRequests = FriendRequest::with('sender')
            ->where('receiver_id', auth()->id())
            ->where('status', 'pending')
            ->latest()
            ->get();

        $sentRequests = FriendRequest::with('receiver')
            ->where('sender_id', auth()->id())
            ->where('status', 'pending')
            ->latest()
            ->get();

        $acceptedRequests = FriendRequest::with([
            'sender',
            'receiver',
        ])
            ->where('status', 'accepted')
            ->where(function ($query) {
                $query->where('sender_id', auth()->id())
                    ->orWhere('receiver_id', auth()->id());
            })
            ->latest()
            ->get();

        return view('friends.index', compact(
            'users',
            'receivedRequests',
            'sentRequests',
            'acceptedRequests'
        ));
    }

    public function store(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with(
                'error',
                'You cannot send a friend request to yourself.'
            );
        }

        $existingRequest = FriendRequest::where(function ($query) use ($user) {
            $query->where('sender_id', auth()->id())
                ->where('receiver_id', $user->id);
        })
            ->orWhere(function ($query) use ($user) {
                $query->where('sender_id', $user->id)
                    ->where('receiver_id', auth()->id());
            })
            ->first();

        if ($existingRequest) {
            return back()->with(
                'error',
                'Friend request already exists.'
            );
        }

        $friendRequest = FriendRequest::create([
            'sender_id' => auth()->id(),
            'receiver_id' => $user->id,
            'status' => 'pending',
        ]);

        // 🔔 Send notification to receiver
        $user->notify(
            new FriendRequestNotification($friendRequest)
        );

        return back()->with(
            'success',
            'Friend request sent successfully!'
        );
    }

    public function accept(FriendRequest $friendRequest)
    {
        if ($friendRequest->receiver_id !== auth()->id()) {
            abort(403);
        }

        $friendRequest->update([
            'status' => 'accepted',
        ]);

        // 🔔 Notify the person who originally sent the request
        $friendRequest->sender->notify(
            new FriendAcceptedNotification($friendRequest)
        );

        return back()->with(
            'success',
            'Friend request accepted!'
        );
    }

    public function reject(FriendRequest $friendRequest)
    {
        if ($friendRequest->receiver_id !== auth()->id()) {
            abort(403);
        }

        $friendRequest->update([
            'status' => 'rejected',
        ]);

        return back()->with(
            'success',
            'Friend request rejected.'
        );
    }
}
