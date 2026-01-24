@extends('layouts.logged_in')

@section('title', $title)
@section('content')

  <h1>{{ $title }}</h1>
  
  <div class="blogs_add">
      <form method="POST" action="{{ route('blogs.store') }}" class="add_form">
          @csrf
          <div>
              投稿内容 :<br>
              <textarea name="content" rows="10" cols="100">{{ old('content', $blog->content) }}</textarea>
          </div>
          
          <div>
              <input type="submit" value="投稿">
          </div>
      </form>
  </div>

@endsection