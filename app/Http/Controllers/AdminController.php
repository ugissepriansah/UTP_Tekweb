<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Hash;
use App\Models\Parfum;
use App\Models\User;

class AdminController extends AdminBaseController
{
    public function showLoginForm()
    {
        if ($this->getAdminUser()) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $credentials['email'])->first();

        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            return back()->withErrors(['email' => 'Email atau password salah.'])->onlyInput('email');
        }

        $request->session()->regenerate();
        session([
            'admin_user_id' => $user->id,
            'admin_user_name' => $user->name,
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Login berhasil.');
    }

    public function logout(Request $request)
    {
        $request->session()->forget(['admin_user_id', 'admin_user_name']);
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('success', 'Logout berhasil.');
    }

    public function dashboard(Request $request)
    {
        if ($redirect = $this->requireAdmin($request)) {
            return $redirect;
        }

        $totalPerfume = Parfum::count();
        $totalPrice = Parfum::sum('harga');
        $averagePrice = $totalPerfume > 0 ? $totalPrice / $totalPerfume : 0;
        $recentPerfumes = Parfum::latest()->limit(5)->get();

        return view('admin.dashboard', compact('totalPerfume', 'totalPrice', 'averagePrice', 'recentPerfumes'));
    }
}
