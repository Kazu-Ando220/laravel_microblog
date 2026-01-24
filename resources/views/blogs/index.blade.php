@extends('layouts.logged_in')

@section('title', $title)
@section('content')

  <div class="title_search">
      <h1>{{ $title }}</h1>
      
      <form method="GET" action="{{ route('blogs.index') }}" class="search_form">
          <input type="text" name="keyword" value="{{ $keyword ?? '' }}" placeholder="検索キーワード" class="search_input">
          <input type="submit" value="検索" class="btn">
      </form>
  </div>
  
  {{-- 検索時のメッセージ --}}
  @if (!empty($keyword))
      <div class="search_info">
          「{{ $keyword }}」の検索結果
          <a href="{{ route('blogs.index') }}">[検索をクリア]</a>
      </div>
  @endif
  
  {{-- おすすめユーザー(検索時は非表示) --}}
  @if (empty($keyword))
      <h2 class="section_title">おすすめユーザー</h2>
  
      <ul class="recommend_list">
        @forelse($recommended_users as $recommended_user)
            <li>
                <a href="{{ route('users.show', $recommended_user) }}">{{ $recommended_user->name }}</a>
            </li>
        @empty
            <li>他のユーザーが存在しません</li>
        @endforelse
      </ul>
  @endif
  
  <h2 class="section_title">
      @if (empty($keyword))
          タイムライン
      @else
          検索結果
      @endif
  </h2>
  
  <ul class="blog_list">
      @forelse($blogs as $blog)
          <li class="blog_item">
              投稿者 : <a href="{{ route('users.show', $blog->user) }}">{{ $blog->user->name }}</a><br>
              投稿内容 : {!! nl2br(e($blog->content)) !!}<br>
              投稿日時 : {{ $blog->created_at }}<br>
              
              {{-- 自分の投稿の場合は編集・削除ボタンを表示 --}}
              @if ($blog->user_id === Auth::id())
                  [<a href="{{ route('blogs.edit', $blog) }}">編集</a>]
                  <form method="POST" action="{{ route('blogs.destroy', $blog) }}" class="delete_form"
                        onsubmit="return confirm('本当に削除しますか?');">
                      @csrf
                      @method('DELETE')
                      <input type="submit" value="削除">
                  </form>
              @endif
          </li>
      @empty
          <li class="empty">
              @if (empty($keyword))
                  投稿がありません
              @else
                  検索条件に一致する投稿がありません
              @endif
          </li>
      @endforelse
  </ul>
  
  {{ $blogs->withQueryString()->links('pagination::bootstrap-5') }}
  
@endsection