@extends('layouts.logged_in')

@section('title', $title)
@section('content')

  <h1 class="py-2">{{ $title }}</h1>
  <p>ユーザー名:{{ $user->name }}</p>
  
  @if (Auth::id() !== $user->id)
      <ul class="follow_actions">
          <li>
              @if (Auth::user()->isFollowing($user->id))
                  <form method="POST" action="{{ route('users.unfollow', $user) }}" class="unfollow">
                      @csrf
                      @method('DELETE')
                      <input type="submit" value="フォロー解除">
                  </form>
              @else
                  <form method="POST" action="{{ route('users.follow', $user) }}" class="follow">
                      @csrf
                      <input type="submit" value="フォローする">
                  </form>
              @endif
          </li>
      </ul>
  @endif
  
  <ul class="blog_list mb-4">
      @foreach($blogs as $blog)
          <li class="blog_item mb-3">
              投稿内容 : {!! nl2br(e($blog->content)) !!}<br>
              投稿日時 : {{ $blog->created_at }}
          </li>
      @endforeach
  </ul>

@endsection