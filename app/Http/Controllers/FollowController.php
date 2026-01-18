<?php

namespace App\Http\Controllers;

use App\Models\Follow;
use Illuminate\Http\Request;

class FollowController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    public function store(FollowRequest $request)
    {
        //
    }

    public function destroy(Follow $follow)
    {
        //
    }
}
