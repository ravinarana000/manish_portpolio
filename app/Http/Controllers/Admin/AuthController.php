<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (session('admin_authenticated')) {
            return redirect()->route('admin.index');
        }
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $email = $request->input('email');
        $password = $request->input('password');

        $adminEmail = config('admin.email');
        $adminHash = config('admin.password_hash');

        if ($email === $adminEmail && Hash::check($password, $adminHash)) {
            session(['admin_authenticated' => true]);
            return redirect()->route('admin.index');
        }

        return redirect()->route('admin.login')->with('error', 'Invalid email or password.');
    }

    public function logout()
    {
        session()->forget('admin_authenticated');
        return redirect()->route('admin.login');
    }
}
