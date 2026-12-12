<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);
        $credentials['status'] = 'Active';
        $remember = $request->boolean('remember');
        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();
            $user = Auth::user();
            if ($user->hasRole('Admin')) {
                return redirect()->route('dashboard')
                    ->with('success', 'Đăng nhập thành công!');
            }
            if ($user->hasRole('Thủ Thư')) {
                return redirect()->route('dashboard')
                    ->with('success', 'Đăng nhập thành công!');
            }
            Auth::logout();
            return redirect()->route('login')
                ->withErrors([
                    'email' => 'Tài khoản chưa được phân quyền.',
                ]);
        }
        return back()
            ->withErrors([
                'email' => 'Email hoặc mật khẩu không chính xác, hoặc tài khoản đã bị khóa.',
            ])
            ->onlyInput('email');
    }
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')
            ->with('success', 'Bạn đã đăng xuất.');
    }
}