<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Blog;

class BlogController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    public function index()
    {
        $title = '投稿一覧';
        $blogs = \Auth::user()->blogs()->latest()->paginate(5);
        
        return view ('blogs.index', compact('title', 'blogs'));
    }

    public function create()
    {
        return view ('blogs.create', [
            'title' => '新規投稿',
        ]);
    }

    public function store(Request $request)
    {
        //
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        return view ('blogs.edit', [
            'title' => '投稿編集',
        ]);
    }

    public function update(Request $request, $id)
    {
        //
    }

    public function destroy($id)
    {
        //
    }
}
