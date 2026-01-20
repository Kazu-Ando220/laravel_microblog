@extends('layouts.logged_in')

@section('title', $title)
@section('content')

  <h1 class="py-3">{{ $title }}</h1>
  <h2 class="recommendation mb-1">おすすめユーザー</h2>
  
  <ul class="recommended_users">
    @forelse($recommended_users as $recommended_user)
        <li>
            <a href="{{ route('users.show', $recommended_user) }}" class="user_link">{{ $recommended_user->name }}</a>
        </li>
    @empty
        <li>他のユーザーが存在しません</li>
    @endforelse
  </ul>
  
  <h2 class="timeline mt-3 mb-4">タイムライン</h2>
  
  <ul class="blogs_content">
      @forelse($blogs as $blog)
          <li class="blogs_body">
              投稿者 : <a href="{{ route('users.show', $blog->user) }}">{{ $blog->user->name }}</a><br>
              投稿内容 : {!! nl2br(e($blog->content)) !!}<br>
              投稿日時 : {{ $blog->created_at }}<br>
              
              @if ($blog->user_id === Auth::id())
                  [<a href="{{ route('blogs.edit', $blog) }}">編集</a>]
                  <form method="POST" action="{{ route('blogs.destroy', $blog) }}" class="delete"
                        onsubmit="return confirm('本当に削除しますか?');">
                      @csrf
                      @method('DELETE')
                      <input type="submit" value="削除">
                  </form>
              @endif
          </li>
      @empty
          <li>投稿がありません</li>
      @endforelse
  </ul>
  
  {{ $blogs->withQueryString()->links('pagination::bootstrap-5') }}
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  
@endsection