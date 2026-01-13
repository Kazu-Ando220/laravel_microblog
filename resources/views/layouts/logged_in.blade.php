@extends('layouts.default')
@section('header')

    <header class="header">
        
        <div class="header_left">
            <a href="{{ route('blogs.index') }}" class="logo">
                MicroBlog
            </a>
            <a href="{{ route('blogs.index') }}" class="timeline_link">
                投稿一覧
            </a>
        </div>
        
        <div class="header_right">
            <a href="{{ route('blogs.create') }}" class="btn">
                新規投稿
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <input type=submit value="ログアウト">
            </form>
        </div>
        
    </header>

@endsection