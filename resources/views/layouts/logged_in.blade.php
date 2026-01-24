@extends('layouts.default')
@section('header')

    <header class="header">
        <div class="header_left">
            <a href="{{ route('blogs.index') }}" class="logo">
                <img src="{{ asset('images/logo.png') }}" alt="MicroBlog">
            </a>
        </div>
        
        <div class="header_right">
            <span class="user_name">ログイン中: {{ Auth::user()->name }}さん</span>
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