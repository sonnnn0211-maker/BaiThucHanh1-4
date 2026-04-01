<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Hiển thị form login
    public function showLogin() {
        return view('login');
    }

    // Xử lý login
    public function login(Request $request) {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            return redirect('/welcome');
        }

        return back()->with('error', 'Đăng nhập thất bại!');
    }

    // Hiển thị register
    public function showRegister() {
        return view('register');
    }

    // Xử lý register
    public function register(Request $request) {
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password)
        ]);

        return redirect('/login')->with('success', 'Đăng ký thành công!');
    }

    // Logout
    public function logout() {
        Auth::logout();
        return redirect('/login');
    }

    // Welcome
    public function welcome() {
        return view('welcome');
    }
}