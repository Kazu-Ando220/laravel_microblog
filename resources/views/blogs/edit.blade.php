@extends('layouts.logged_in')

@section('title', $title)
@section('content')

  <h1 class="py-3">{{ $title }}</h1>
  
  <div class="blogs_edit">
      <form method="POST" action="{{ route('blogs.update', $blog->id) }}" class="blogs_edit_form">
          @csrf
          @method('PATCH')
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