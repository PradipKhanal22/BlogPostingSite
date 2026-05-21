<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Notifications\NewFollower;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class FollowController extends Controller
{
    public function show(User $user): View
    {
        return $this->renderProfile($user, 'overview');
    }

    public function follow(int $id): RedirectResponse
    {
        $currentUser = auth()->user();
        $userToFollow = User::findOrFail($id);

        if ($currentUser->id === $userToFollow->id) {
            return back()->with('error', 'You cannot follow yourself.');
        }

        if ($currentUser->following()->whereKey($userToFollow->id)->exists()) {
            return back()->with('status', 'You are already following this user.');
        }

        $currentUser->following()->attach($userToFollow->id);

        // Notify the user that they have a new follower
        try {
            $userToFollow->notify(new NewFollower($currentUser));
        } catch (\Exception $e) {
            // swallow notification errors to avoid breaking follow flow
        }

        return back()->with('success', 'You are now following ' . $userToFollow->name . '.');
    }

    public function unfollow(int $id): RedirectResponse
    {
        $currentUser = auth()->user();
        $userToUnfollow = User::findOrFail($id);

        if ($currentUser->id === $userToUnfollow->id) {
            return back()->with('error', 'You cannot unfollow yourself.');
        }

        $currentUser->following()->detach($userToUnfollow->id);

        return back()->with('success', 'You unfollowed ' . $userToUnfollow->name . '.');
    }

    public function followers(int $id): View
    {
        $user = User::findOrFail($id);

        return $this->renderProfile($user, 'followers');
    }

    public function following(int $id): View
    {
        $user = User::findOrFail($id);

        return $this->renderProfile($user, 'following');
    }

    private function renderProfile(User $user, string $activeSection): View
    {
        $user->loadCount(['followers', 'following']);

        $followersLimit = $activeSection === 'followers' ? 24 : 12;
        $followingLimit = $activeSection === 'following' ? 24 : 12;

        $followers = $user->followers()
            ->withCount(['followers', 'following'])
            ->orderByDesc('users.id')
            ->take($followersLimit)
            ->get();

        $following = $user->following()
            ->withCount(['followers', 'following'])
            ->orderByDesc('users.id')
            ->take($followingLimit)
            ->get();

        $isFollowing = auth()->check()
            ? auth()->user()->following()->whereKey($user->id)->exists()
            : false;

        $mutualFollowerIds = $followers->pluck('id')
            ->intersect($following->pluck('id'))
            ->all();

        return view('users.show', compact(
            'user',
            'followers',
            'following',
            'isFollowing',
            'activeSection',
            'mutualFollowerIds'
        ));
    }
}
