<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Follow;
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
        
        return view('users.show', compact('title'));
    }
}