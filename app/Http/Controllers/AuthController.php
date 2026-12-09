<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Taxpayer;

class AuthController extends Controller
{
    // Login Wajib Pajak
    public function showTaxpayerLogin() {
        return view('auth.taxpayer-login');
    }

    public function taxpayerLogin(Request $request) {
        $request->validate([
            'nopol' => 'required|string',
            'chassis_last_5' => 'required|string|size:5',
        ]);

        $nopol = strtoupper(str_replace(' ', '', $request->nopol));
        $taxpayer = Taxpayer::whereRaw("REPLACE(nopol, ' ', '') = ?", [$nopol])
                            ->where('chassis_last_5', $request->chassis_last_5)
                            ->first();

        if ($taxpayer) {
            Auth::guard('taxpayer')->login($taxpayer);
            return redirect()->route('taxpayer.dashboard');
        }

        return back()->withErrors(['login_error' => 'Data Nopol atau 5 Digit Rangka tidak cocok!']);
    }

    // Login Merchant & Admin
    public function showUserLogin() {
        return view('auth.user-login');
    }

    public function userLogin(Request $request) {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            if (!$user->is_active) {
                Auth::logout();
                return back()->withErrors(['login_error' => 'Akun Anda telah dinonaktifkan oleh Admin.']);
            }
            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }
            return redirect()->route('merchant.dashboard');
        }

        return back()->withErrors(['login_error' => 'Email atau password salah.']);
    }

    public function logout() {
        Auth::guard('taxpayer')->logout();
        Auth::logout();
        return redirect('/');
    }
}