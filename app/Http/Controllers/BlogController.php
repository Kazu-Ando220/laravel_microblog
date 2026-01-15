<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Blog;
use App\Http\Requests\BlogRequest;

class BlogController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    public function index()
    {
        $title = '投稿一覧';
        $blogs = \Auth::user()->blogs()->latestWithId()->paginate(5);
        
        return view ('blogs.index', compact('title', 'blogs'));
    }

    public function create()
    {
        $title = '新規投稿';
        $blog = new Blog();
        
        return view ('blogs.create', compact('title', 'blog'));
    }

    public function store(BlogRequest $request)
    {
        Blog::create([
            'user_id' => \Auth::user()->id,
            'content' => $request->content,
        ]);
        
        return redirect()->route('blogs.index')
            ->with('success', '投稿を追加しました');
    }

    public function show($id)
    {
        //
    }

    public function edit($id)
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
