<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showRegister() { return view('auth.register'); }

    public function register(Request $request) {
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);
        return redirect()->route('login')->with('success', 'Đăng ký xong, mời đăng nhập!');
    }

    public function showLogin() { return view('auth.login'); }

    public function login(Request $request) {
        if (Auth::attempt($request->only('email', 'password'))) {
            return "<h1>Đăng nhập thành công! Chào " . Auth::user()->name . "</h1>";
        }
        return back()->with('error', 'Sai email hoặc mật khẩu!');
    }
}