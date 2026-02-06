<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Pelanggan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $credentials = $request->only('email', 'password');

        // First, try to login as User (Staff)
        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            $request->session()->regenerate();

            return $this->redirectBasedOnRole($user->jabatan);
        }

        // If not found in users, try as Pelanggan
        if (Auth::guard('pelanggan')->attempt([
            'email' => $credentials['email'],
            'password' => $credentials['password']
        ])) {
            $request->session()->regenerate();
            return redirect()->route('landing')
                ->with('success', 'Selamat datang kembali!');
        }

        return redirect()->back()
            ->withErrors(['email' => 'Email atau password salah.'])
            ->withInput();
    }

    public function logout(Request $request)
    {
        Auth::guard('pelanggan')->logout();
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('landing');
    }

    private function redirectBasedOnRole($role)
    {
        $routes = [
            'admin' => 'admin.dashboard',
            'pemilik' => 'pemilik.dashboard',
            'apoteker' => 'apoteker.dashboard',
            'kasir' => 'kasir.dashboard',
            'karyawan' => 'karyawan.dashboard',
        ];

        return redirect()->route($routes[$role] ?? 'dashboard');
    }
}