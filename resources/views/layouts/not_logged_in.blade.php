@extends('layouts.default')
@section('header')

    <header>
        <ul class="header_nav">
            
            <li class="register_link">
              <a href="{{ route('register') }}">
                サインアップ
              </a>
            </li>
            
            <li class="login_link">
              <a href="{{ route('login') }}">
                ログイン
              </a>
            </li>
            
        </ul>
    </header>

@endsection