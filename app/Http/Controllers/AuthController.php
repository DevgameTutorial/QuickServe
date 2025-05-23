<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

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
     * Mengirim OTP melalui WhatsApp menggunakan Fonnte
     */
    public function sendOTP(Request $request)
    {
        // Validasi input
        $validator = Validator::make($request->all(), [
            'phone' => 'required|string',
            'message' => 'required|string',
            'otp' => 'required|string|size:6'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Token Fonnte
            $token = 'ayU5XSo6mf4txSZK6Rf4'; // Token yang diberikan oleh user

            // Inisialisasi curl
            $curl = curl_init();

            curl_setopt_array($curl, array(
                CURLOPT_URL => 'https://api.fonnte.com/send',
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'POST',
                CURLOPT_POSTFIELDS => array(
                    'target' => $request->phone,
                    'message' => $request->message,
                ),
                CURLOPT_HTTPHEADER => array(
                    'Authorization: ' . $token
                ),
            ));

            $response = curl_exec($curl);
            $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
            curl_close($curl);

            // Log respons untuk debugging
            Log::info('Fonnte Response', ['response' => $response, 'httpCode' => $httpCode]);

            // Simpan OTP dalam session untuk verifikasi nanti (opsional)
            Session::put('otp_code', $request->otp);
            Session::put('otp_phone', $request->phone);
            Session::put('otp_expires_at', now()->addMinutes(5));

            // Cek respons dari Fonnte
            $responseData = json_decode($response, true);
            if ($httpCode == 200 && isset($responseData['status']) && $responseData['status'] === true) {
                return response()->json([
                    'success' => true,
                    'message' => 'OTP berhasil dikirim',
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal mengirim OTP: ' . ($responseData['reason'] ?? 'Terjadi kesalahan'),
                    'details' => $responseData
                ], 500);
            }
        } catch (\Exception $e) {
            Log::error('Error saat mengirim OTP:', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Menangani proses registrasi pengguna baru
     */
    public function register(Request $request)
    {
        // Cek apakah request dari AJAX atau form biasa
        $isAjax = $request->ajax() || $request->wantsJson();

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
            if ($isAjax) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors()
                ], 422);
            }

            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('activeTab', 'register');
        }

        // Generate UID 8 digit
        $uid = mt_rand(10000000, 99999999);
        
        // Periksa apakah UID sudah ada, jika ada generate lagi
        while (User::where('uid', $uid)->exists()) {
            $uid = mt_rand(10000000, 99999999);
        }

        User::create([
            'fullname' => $request->fullname,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'uid' => $uid,
            'grant_access' => 'pelanggan', // Set default status akses
        ]);

        // Login setelah berhasil mendaftar
        Auth::attempt([
            'phone' => $request->phone,
            'password' => $request->password
        ]);

        if ($isAjax) {
            return response()->json([
                'success' => true,
                'message' => 'Registrasi berhasil',
                'redirect' => route('user.dashboard')
            ]);
        }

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
            
            // Periksa hak akses pengguna
            $user = Auth::user();
            
            // Jika pengguna adalah admin atau super admin, arahkan ke dashboard admin
            if ($user->grant_access === 'admin' || $user->grant_access === 'super admin') {
                return redirect()->route('admin.dashboard');
            }
            
            // Jika pengguna biasa, arahkan ke dashboard user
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
