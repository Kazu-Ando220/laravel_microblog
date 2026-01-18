<?php

namespace App\Http\Controllers;

use App\Http\Requests\BlogRequest;
use App\Models\Blog;
use App\Models\User;
use Illuminate\Http\Request;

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
        $user = \Auth::user();
        $recommended_users = $user->getRecommendedUsers();
        
        return view ('blogs.index', compact('title', 'blogs', 'recommended_users'));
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
            ->with('success', '投稿を追加しました。');
    }

    public function edit(Blog $blog)
    {
        // updateポリシーで本人確認チェック
        $this->authorize('update', $blog);
        $title = '投稿編集';
        
        return view ('blogs.edit', compact('title', 'blog'));
    }

    public function update(BlogRequest $request, Blog $blog)
    {
        // updateポリシーで本人確認チェック
        $this->authorize('update', $blog);
        $blog->update($request->only('content'));
        
        return redirect()->route('blogs.index')
            ->with('success', '投稿内容を更新しました。');
    }

    public function destroy(Blog $blog)
    {
        // deleteポリシーで認可チェック
        $this->authorize('delete', $blog);
        $blog->delete();
        
        return redirect()->route('blogs.index')
            ->with('success', '投稿を削除しました。');
    }
}