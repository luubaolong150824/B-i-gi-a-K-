@extends('layouts.app')
@section('content')
    <h3>Đăng ký</h3>
    <form action="{{ route('register') }}" method="POST">
        @csrf
        <input type="text" name="name" placeholder="Tên của bạn" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Mật khẩu" required>
        <button type="submit">Xác nhận Đăng ký</button>
    </form>
    <p><a href="{{ route('login') }}">Đã có tài khoản?</a></p>
@endsection