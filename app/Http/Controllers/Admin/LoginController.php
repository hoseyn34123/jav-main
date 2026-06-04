<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class LoginController extends Controller
{
    public function show(Request $request)
    {
        return view("login.admin");
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:6'],
        ], [
            'email.required' => 'ایمیل الزامی است.',
            'email.email' => 'فرمت ایمیل معتبر نیست.',
            'password.required' => 'رمز عبور الزامی است.',
            'password.min' => 'رمز عبور باید حداقل 6 کاراکتر باشد.',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended(route('admin.dashboard'))
                ->with('success', 'ورود با موفقیت انجام شد.');
        }

        return back()
            ->withErrors([
                'email' => 'ایمیل یا رمز عبور اشتباه است.',
            ])
            ->withInput($request->only('email'));
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('admin-login.show')->with('success', 'خروج موفقیت‌آمیز بود.');
    }
}
