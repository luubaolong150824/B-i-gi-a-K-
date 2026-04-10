@extends('layouts.app')
@section('content')
    <h3>Đăng nhập</h3>
    @if(session('success')) <p style="color:green">{{ session('success') }}</p> @endif
    @if(session('error')) <p style="color:red">{{ session('error') }}</p> @endif
    <form action="{{ route('login') }}" method="POST">
        @csrf
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Mật khẩu" required>
        <button type="submit" style="background:#007bff">Đăng nhập</button>
    </form>
    <p><a href="{{ route('register') }}">Chưa có tài khoản?</a></p>
@endsection