@extends('layouts.not_logged_in')
@section('content')

    <h1 class="py-2">ログイン</h1>
    
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div>
            <label>
                ユーザー名:
                <input type="text" name="name">
            </label>
        </div>
        
        <div>
            <label>
                パスワード:
                <input type="password" name="password">
            </label>
        </div>
        
        <div>
            <input type="submit" value="ログイン">
        </div>
        
    </form>
@endsection