<?php

namespace App\Http\Controllers;

use App\Http\Requests\BlogRequest;
use App\Models\Blog;

use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    public function index(Request $request)
    {
        $user = \Auth::user();
        $title = '投稿一覧';
        $keyword = $request->keyword;
        // キーワードに応じて投稿を取得(検索 or タイムライン)
        $blogs = $user->getBlogsForIndex($keyword);
        // おすすめユーザーを取得(検索時は空)
        $recommended_users = $user->getRecommendedUsersForIndex();
        
        return view ('blogs.index', compact('title', 'blogs', 'recommended_users', 'keyword'));
    }

    public function create()
    {
        $title = '新規投稿';
        $blog = new Blog();
        
        return view ('blogs.create', compact('title', 'blog'));
    }

    public function store(BlogRequest $request)
    {
        \Auth::user()->createBlog($request->content);
        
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
        $blog->updateContent($request->content);
        
        return redirect()->route('blogs.index')
            ->with('success', '投稿内容を更新しました。');
    }

    public function destroy(Blog $blog)
    {
        // deleteポリシーで本人確認チェック
        $this->authorize('delete', $blog);
        $blog->delete();
        
        return redirect()->route('blogs.index')
            ->with('success', '投稿を削除しました。');
    }
}