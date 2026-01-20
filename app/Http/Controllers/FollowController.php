<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class FollowController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    public function store(User $user)
    {
        \Auth::user()->followUser($user);

        return redirect()->route('users.show', $user)
            ->with('success', 'フォローしました。');
    }

    public function destroy(User $user)
    {
        \Auth::user()->unfollowUser($user);
        
        return redirect()->route('users.show', $user)
            ->with('success', 'フォロー解除しました。');
    }
}