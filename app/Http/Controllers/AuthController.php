<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    /**
     * Menampilkan halaman login dan register
     */
    public function showLoginRegisterForm($tab = 'login')
    {
        return view('layouts.register-login', ['activeTab' => $tab]);
    }

    /**
     * Menangani proses registrasi pengguna baru
     */
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'fullname' => 'required|string|max:255',
            'phone' => 'required|string|unique:users,phone',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'fullname.required' => 'Nama lengkap harus diisi',
            'phone.required' => 'Nomor telepon harus diisi',
            'phone.unique' => 'Nomor telepon sudah terdaftar',
            'password.required' => 'Password harus diisi',
            'password.min' => 'Password minimal 8 karakter',
            'password.confirmed' => 'Konfirmasi password tidak cocok',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('activeTab', 'register');
        }

        User::create([
            'fullname' => $request->fullname,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
        ]);

        // Login setelah berhasil mendaftar
        Auth::attempt([
            'phone' => $request->phone,
            'password' => $request->password
        ]);

        return redirect()->route('user.dashboard');
    }

    /**
     * Menangani proses login
     */
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'phone' => 'required|string',
            'password' => 'required|string',
        ], [
            'phone.required' => 'Nomor telepon harus diisi',
            'password.required' => 'Password harus diisi',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Verifikasi kredensial login
        if (Auth::attempt(['phone' => $request->phone, 'password' => $request->password])) {
            $request->session()->regenerate();
            
            return redirect()->route('user.dashboard');
        }

        return back()->withErrors([
            'phone' => 'Nomor telepon atau password tidak valid',
        ])->withInput();
    }

    /**
     * Proses logout pengguna
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
