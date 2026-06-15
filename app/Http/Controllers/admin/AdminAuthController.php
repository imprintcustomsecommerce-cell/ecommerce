<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AdminAuthController extends Controller
{
    public function showLoginForm()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Check if admin exists in admins table
        $admin = DB::table('admins')->where('email', $credentials['email'])->first();
        
        if ($admin && Hash::check($credentials['password'], $admin->password)) {
            $request->session()->regenerate();
            session(['admin_logged_in' => true, 'admin_id' => $admin->id, 'admin_name' => $admin->name, 'admin_role' => $admin->role]);
            return redirect()->intended('/dashboard');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        session()->forget(['admin_logged_in', 'admin_id', 'admin_name', 'admin_role']);
        return redirect('/admin/login');
    }

    public function showChangePassword()
    {
        return view('admin.password');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password'     => 'required|string|min:8|confirmed',
        ]);

        $admin = DB::table('admins')->where('id', session('admin_id'))->first();

        if (!$admin || !Hash::check($request->current_password, $admin->password)) {
            return back()->withErrors(['current_password' => 'Your current password is incorrect.']);
        }

        if (Hash::check($request->new_password, $admin->password)) {
            return back()->withErrors(['new_password' => 'Your new password must be different from your current one.']);
        }

        DB::table('admins')->where('id', $admin->id)->update([
            'password'   => Hash::make($request->new_password),
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Your password has been updated.');
    }
}