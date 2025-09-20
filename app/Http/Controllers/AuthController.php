<?php

namespace App\Http\Controllers;

use App\Models\User;
// use App\Models\Userr;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    //
    // عرض صفحة تسجيل الدخول
    public function showLoginForm()
    {
        return view('pages.auth.login');
    }

    // التحقق من بيانات تسجيل الدخول
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/products'); // بعد تسجيل الدخول
        }

        return back()->withErrors([
            'email' => 'البريد الإلكتروني أو كلمة المرور غير صحيحة.',
        ])->onlyInput('email');
    }



    // عرض صفحة التسجيل
    public function showRegisterForm()
    {
        return view('pages.auth.register');
    }

    // حفظ مستخدم جديد
    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ]);

        // إنشاء مستخدم جديد
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => bcrypt($data['password']),
        ]);

        // تسجيل الدخول مباشرة بعد التسجيل
        Auth::login($user);

        return redirect('/products');
    }



    // تسجيل الخروج
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}


