<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>QuickServe - Login & Register</title>
    <link href="{{ asset('css/tailwindcss-output/output.css') }}" rel="stylesheet">
    <link href="{{ asset('css/layouts/register-login.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('module/tippy/tippy.css') }}">
    @vite('resources/css/app.css', 'resources/js/app.js')
    
    <!-- Custom CSS untuk Tippy.js -->
    <style>
        /* Tema amber untuk Tippy.js */
        .tippy-box[data-theme~='amber'] {
            background-color: #fbbf24;
            color: #7c2d12;
            border-radius: 0.5rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            font-size: 0.9rem;
            padding: 0.25rem 0.5rem;
        }
        
        .tippy-box[data-theme~='amber'][data-placement^='top'] > .tippy-arrow::before {
            border-top-color: #fbbf24;
        }
        
        .tippy-box[data-theme~='amber'][data-placement^='bottom'] > .tippy-arrow::before {
            border-bottom-color: #fbbf24;
        }
        
        .tippy-box[data-theme~='amber'][data-placement^='left'] > .tippy-arrow::before {
            border-left-color: #fbbf24;
        }
        
        .tippy-box[data-theme~='amber'][data-placement^='right'] > .tippy-arrow::before {
            border-right-color: #fbbf24;
        }
    </style>
</head>
<body> 
    <div class="min-h-screen flex flex-col items-center justify-center p-4 bg-cover bg-center relative auth-background" style="background-image: url('https://images.unsplash.com/photo-1559925393-8be0ec4767c8?ixlib=rb-1.2.1&auto=format&fit=crop&w=1951&q=80');">
        <div class="absolute inset-0 bg-black opacity-60"></div>
        <!-- Brand Logo -->
        <div class="z-10 mb-8">
            <a href="/" class="flex items-center justify-center">
                <i class="fas fa-mug-hot text-4xl text-amber-400 mr-2"></i>
                <span class="text-4xl font-bold text-amber-400 font-serif">QuickServe</span>
            </a>
            <p class="text-center text-amber-200 mt-2">Nikmati pengalaman kopi dan hidangan berkualitas dalam suasana yang nyaman</p>
            <p class="text-lg text-center text-white mt-2">Silahkan masuk atau daftar untuk menggunakan layanan QuickServe.</p>
        </div>
        <!-- Form Section -->
        <div class="w-full max-w-md bg-white/30 backdrop-blur-md rounded-lg shadow-xl relative z-10 border border-amber-200 border-opacity-50 transition-all duration-300 overflow-hidden">
            <!-- Form Button -->
            <div class="flex w-full">
                <button id="login-tab" class="w-1/2 py-5 font-medium text-center transition-all duration-300 relative cursor-pointer rounded-t-lg {{ isset($activeTab) && $activeTab == 'register' ? 'text-amber-800 bg-white bg-opacity-50 hover:bg-amber-100 hover:bg-opacity-10' : 'bg-amber-200 text-brown-900 font-semibold border-b-2 border-amber-500' }}">
                    <i class="fas fa-user-circle mr-2"></i>Masuk
                </button>
                <button id="register-tab" class="w-1/2 py-5 font-medium text-center transition-all duration-300 relative cursor-pointer rounded-t-lg {{ isset($activeTab) && $activeTab == 'register' ? 'bg-amber-200 text-brown-900 font-semibold border-b-2 border-amber-500' : 'text-amber-800 bg-white bg-opacity-50 hover:bg-amber-100 hover:bg-opacity-10' }}">
                    <i class="fas fa-user-plus mr-2"></i>Daftar
                </button>
            </div>

            <!-- Login Form -->
            <div id="login-form" class="p-7 transition-opacity duration-300 {{ isset($activeTab) && $activeTab == 'register' ? 'hidden' : '' }}">
                <h2 class="text-2xl font-bold mb-6 text-center text-brown-900 font-serif">Masuk ke Akun Anda</h2>
                <form action="{{ route('login') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label for="login-phone" class="block text-amber-400 text-sm font-medium mb-2">Nomor Telepon</label>
                        <input type="tel" id="login-phone" name="phone" class="w-full px-4 py-3 border border-amber-200 border-opacity-60 rounded-lg transition-all duration-200 focus:outline-none focus:ring-3 focus:ring-amber-500 focus:ring-opacity-30 focus:border-amber-500 bg-white bg-opacity-50 backdrop-blur-sm" placeholder="Masukkan nomor telepon" pattern="[0-9]*" inputmode="numeric" required>
                    </div>
                    <div class="mb-6">
                        <label for="login-password" class="block text-amber-400 text-sm font-medium mb-2">Password</label>
                        <input type="password" id="login-password" name="password" class="w-full px-4 py-3 border border-amber-200 border-opacity-60 rounded-lg transition-all duration-200 focus:outline-none focus:ring-3 focus:ring-amber-500 focus:ring-opacity-30 focus:border-amber-500 bg-white bg-opacity-50 backdrop-blur-sm" placeholder="Masukkan password" required>
                    </div>
                    <button type="submit" class="w-full bg-amber-400 text-brown-900 py-3.5 rounded-lg font-medium transition-all duration-200 border-none cursor-pointer shadow-md hover:bg-amber-500 hover:-translate-y-0.5 hover:shadow-lg">Masuk</button>
                </form>
                <div class="mt-4 text-center">
                    <a href="#" id="forgot-password-link" class="text-amber-400 text-sm hover:underline transition-all duration-200">Lupa Password?</a>
                </div>
            </div>

            <!-- Register Form -->
            <div id="register-form" class="p-7 transition-opacity duration-300 {{ isset($activeTab) && $activeTab == 'register' ? '' : 'hidden' }}">
                <h2 class="text-2xl font-bold mb-6 text-center text-brown-900 font-serif">Buat Akun Baru</h2>
                <form id="register-form-element" action="{{ route('register') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label for="register-fullname" class="block text-amber-400 text-sm font-medium mb-2">Nama Lengkap</label>
                        <input type="text" id="register-fullname" name="fullname" class="w-full px-4 py-3 border border-amber-200 border-opacity-60 rounded-lg transition-all duration-200 focus:outline-none focus:ring-3 focus:ring-amber-500 focus:ring-opacity-30 focus:border-amber-500 bg-white bg-opacity-50 backdrop-blur-sm" placeholder="Masukkan nama lengkap" required>
                    </div>
                    <div class="mb-4">
                        <label for="register-phone" class="block text-amber-400 text-sm font-medium mb-2">Nomor Telepon</label>
                        <input type="tel" id="register-phone" name="phone" class="w-full px-4 py-3 border border-amber-200 border-opacity-60 rounded-lg transition-all duration-200 focus:outline-none focus:ring-3 focus:ring-amber-500 focus:ring-opacity-30 focus:border-amber-500 bg-white bg-opacity-50 backdrop-blur-sm" placeholder="Masukkan nomor telepon" pattern="[0-9]*" inputmode="numeric" required>
                    </div>
                    <div class="mb-4">
                        <label for="register-password" class="block text-amber-400 text-sm font-medium mb-2">Password</label>
                        <input type="password" id="register-password" name="password" class="w-full px-4 py-3 border border-amber-200 border-opacity-60 rounded-lg transition-all duration-200 focus:outline-none focus:ring-3 focus:ring-amber-500 focus:ring-opacity-30 focus:border-amber-500 bg-white bg-opacity-50 backdrop-blur-sm" placeholder="Masukkan password" required>
                        <div class="mt-2">
                            <div class="flex items-center justify-between mb-1">
                                <span class="text-xs text-amber-400">Kekuatan Password:</span>
                                <span id="password-strength-text" class="text-xs font-medium">Belum diisi</span>
                            </div>
                            <div class="w-full h-2 bg-gray-200 rounded-full">
                                <div id="password-strength-meter" class="h-2 rounded-full transition-all duration-300" style="width: 0%;"></div>
                            </div>
                            <div class="mt-1 text-xs text-amber-400">
                                <p>Password harus memiliki minimal 1 huruf besar dan 1 angka</p>
                            </div>
                        </div>
                    </div>
                    <div class="mb-6">
                        <label for="register-password-confirm" class="block text-amber-400 text-sm font-medium mb-2">Konfirmasi Password</label>
                        <input type="password" id="register-password-confirm" name="password_confirmation" class="w-full px-4 py-3 border border-amber-200 border-opacity-60 rounded-lg transition-all duration-200 focus:outline-none focus:ring-3 focus:ring-amber-500 focus:ring-opacity-30 focus:border-amber-500 bg-white bg-opacity-50 backdrop-blur-sm" placeholder="Masukkan ulang password" required>
                    </div>
                    <button id="register-button" type="button" class="w-full bg-amber-400 text-brown-900 py-3.5 rounded-lg font-medium transition-all duration-200 border-none cursor-pointer shadow-md hover:bg-amber-500 hover:-translate-y-0.5 hover:shadow-lg">Daftar</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal OTP -->
    <div id="otp-modal" class="fixed inset-0 bg-black bg-opacity-50 items-center justify-center z-50 hidden" style="display: none;">
        <div class="bg-white rounded-lg p-8 shadow-lg max-w-md w-full relative transform transition-all">
            <button id="close-otp-modal" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700">
                <i class="fas fa-times"></i>
            </button>
            <div class="text-center">
                <i class="fas fa-shield-alt text-amber-500 text-4xl mb-4"></i>
                <h2 class="text-2xl font-bold text-gray-800 mb-2">Verifikasi OTP</h2>
                <p class="text-gray-600 mb-6">Kode OTP telah dikirim ke WhatsApp Anda. Masukkan kode 6 digit untuk melanjutkan.</p>
                
                <div class="flex justify-center space-x-2 mb-6">
                    <input type="text" class="otp-input w-12 h-12 text-center text-xl font-bold border-2 border-amber-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-amber-500" maxlength="1" autofocus>
                    <input type="text" class="otp-input w-12 h-12 text-center text-xl font-bold border-2 border-amber-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-amber-500" maxlength="1">
                    <input type="text" class="otp-input w-12 h-12 text-center text-xl font-bold border-2 border-amber-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-amber-500" maxlength="1">
                    <input type="text" class="otp-input w-12 h-12 text-center text-xl font-bold border-2 border-amber-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-amber-500" maxlength="1">
                    <input type="text" class="otp-input w-12 h-12 text-center text-xl font-bold border-2 border-amber-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-amber-500" maxlength="1">
                    <input type="text" class="otp-input w-12 h-12 text-center text-xl font-bold border-2 border-amber-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-amber-500" maxlength="1">
                </div>
                
                <div class="text-center mb-6">
                    <span id="countdown-timer" class="text-amber-600 font-medium">05:00</span>
                    <p class="text-sm text-gray-500 mt-1">Tidak menerima kode? <button id="resend-otp" class="text-amber-500 hover:text-amber-600 font-medium disabled:opacity-50 disabled:cursor-not-allowed" disabled>Kirim ulang</button></p>
                </div>
                
                <button id="verify-otp" class="w-full bg-amber-400 text-brown-900 py-3.5 rounded-lg font-medium transition-all duration-200 border-none cursor-pointer shadow-md hover:bg-amber-500 hover:-translate-y-0.5 hover:shadow-lg">Verifikasi</button>
            </div>
        </div>
    </div>

    <!-- JavaScript -->
    <script src="https://unpkg.com/@popperjs/core@2"></script>
    <script src="{{ asset('module/tippy/tippy.umd.min.js') }}"></script>
    <script src="{{ asset('js/layouts/register-login.js') }}"></script>
</body>
</html>