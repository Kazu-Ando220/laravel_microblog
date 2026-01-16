@extends('layouts.logged_in')

@section('title', $title)
@section('content')

  <h1>{{ $title }}</h1>
  
  <ul class="blogs_content">
      @forelse($blogs as $blog)
          <li class="blogs_body">
              投稿者 : {{ $blog->user->name }}<br>
              投稿内容 : {!! nl2br(e($blog->content)) !!}<br>
              投稿日時 : {{ $blog->created_at }}<br>

              [<a href="{{ route('blogs.edit', $blog) }}">編集</a>]
              <form method="POST" action="{{ route('blogs.destroy', $blog) }}" class="delete"
                    onsubmit="return confirm('本当に削除しますか?');">
                  @csrf
                  @method('DELETE')
                  <input type="submit" value="削除">
              </form>
          </li>
      @empty
          <li>投稿がありません</li>
      @endforelse
  </ul>
  
@endsection