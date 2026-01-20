<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    public function show(User $user)
    {
        $title = 'ユーザー詳細';
        $blogs = $user->blogs()->latestWithId()->paginate(5);
        
        return view('users.show', compact('title', 'user', 'blogs'));
    }
}