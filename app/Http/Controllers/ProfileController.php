<?php

namespace App\Http\Controllers;

use App\Models\FriendRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    /**
     * Show the user's profile.
     */
    public function show()
    {
        $user = Auth::user();

        return view('profile.show', compact('user'));
    }

    /**
     * Show the profile edit form.
     */
    public function edit()
    {
        $user = Auth::user();

        return view('profile.edit', compact('user'));
    }

    /**
     * Show another user's profile according to privacy settings.
     */
    public function showUser(User $user)
    {
        $viewer = Auth::user();

        // Own profile
        if ($user->id === $viewer->id) {
            return redirect()->route('profile.show');
        }

        // Public profile
        if ($user->privacy === 'public') {
            return view('profile.user', compact('user'));
        }

        // Only Me
        if ($user->privacy === 'only_me') {
            abort(403, 'This profile is private.');
        }

        // Friends only
        if ($user->privacy === 'friends') {

            $areFriends = FriendRequest::where('status', 'accepted')
                ->where(function ($query) use ($viewer, $user) {

                    $query->where('sender_id', $viewer->id)
                        ->where('receiver_id', $user->id);

                })
                ->orWhere(function ($query) use ($viewer, $user) {

                    $query->where('sender_id', $user->id)
                        ->where('receiver_id', $viewer->id);

                })
                ->exists();

            if (! $areFriends) {
                abort(403, 'This profile is only visible to friends.');
            }

            return view('profile.user', compact('user'));
        }

        abort(403);
    }

    /**
     * Update the user's profile.
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
        ]);

        $user->update($validated);

        return redirect()
            ->route('profile.show')
            ->with('success', 'Profile updated successfully.');
    }

    /**
     * Update privacy settings.
     */
    public function updatePrivacy(Request $request)
    {
        $request->validate([
            'privacy' => ['required', 'in:public,friends,only_me'],
        ]);

        auth()->user()->update([
            'privacy' => $request->privacy,
        ]);

        return back()->with(
            'success',
            'Privacy settings updated successfully.'
        );
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request)
    {
        $user = Auth::user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
