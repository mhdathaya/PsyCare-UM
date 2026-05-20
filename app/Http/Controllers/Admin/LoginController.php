<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function showLoginForm(Request $request)
    {
        if ($request->session()->get('admin_user_id')) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::query()->where('email', $request->email)->first();

        if (! $user || $user->role !== 'admin' || ! Hash::check($request->password, $user->password)) {
            return back()->withInput()->with('failed', 'Email atau password salah.');
        }

        $request->session()->put('admin_user_id', $user->id);
        $request->session()->put('admin_user_name', $user->name);

        return redirect()->intended(route('admin.dashboard'))->with('success', 'Selamat datang, '.$user->name.'.');
    }

    public function logout(Request $request)
    {
        $request->session()->forget(['admin_user_id', 'admin_user_name']);

        return redirect()->route('admin.login')->with('success', 'Anda telah logout.');
    }
}
