document.addEventListener('DOMContentLoaded', function() {
    // Variabel untuk OTP
    let otpTimerInterval;
    let otpCode = null;
    let otpResendTimeout = 300; // 5 menit dalam detik
    let registerData = {};
    
    // Elemen-elemen tab dan form
    const loginTab = document.getElementById('login-tab');
    const registerTab = document.getElementById('register-tab');
    const loginForm = document.getElementById('login-form');
    const registerForm = document.getElementById('register-form');
    const forgotPasswordLink = document.getElementById('forgot-password-link');
    
    // Mendapatkan elemen input nomor telepon
    const loginPhone = document.getElementById('login-phone');
    const registerPhone = document.getElementById('register-phone');
    
    // Fungsi untuk memvalidasi input nomor telepon (hanya angka)
    function validatePhoneInput(e) {
        // Periksa apakah e.key ada dan valid sebelum melakukan operasi
        if (e.key && !/^\d+$/.test(e.key) && e.key.length === 1 && !e.ctrlKey && !e.metaKey) {
            e.preventDefault();
        }
    }
    
    // Menambahkan event listener untuk validasi real-time
    if (loginPhone) {
        loginPhone.addEventListener('keydown', validatePhoneInput);
    }
    
    if (registerPhone) {
        registerPhone.addEventListener('keydown', validatePhoneInput);
    }
    
    // Elemen untuk indikator kekuatan password
    const passwordInput = document.getElementById('register-password');
    const strengthMeter = document.getElementById('password-strength-meter');
    const strengthText = document.getElementById('password-strength-text');
    
    // Fungsi untuk mengecek kekuatan password
    function checkPasswordStrength(password) {
        // Kriteria password
        const hasUpperCase = /[A-Z]/.test(password);
        const hasNumber = /[0-9]/.test(password);
        const hasSymbol = /[^A-Za-z0-9]/.test(password);
        const hasMinLength = password.length >= 8;
        
        // Menghitung skor (skala 0-100)
        let score = 0;
        let feedbackText = '';
        let barClass = '';
        
        if (password.length === 0) {
            score = 0;
            feedbackText = 'Belum diisi';
            barClass = 'bg-gray-300';
        } else {
            // Dasar: 5 poin untuk setiap karakter (maks 35 poin)
            score += Math.min(password.length * 5, 35);
            
            // Tambahan untuk syarat wajib
            if (hasUpperCase) score += 20;
            if (hasNumber) score += 20;
            
            // Bonus untuk panjang dan simbol (opsional)
            if (hasMinLength) score += 15;
            if (hasSymbol) score += 10;
            
            // Cap pada 100
            score = Math.min(score, 100);
            
            // Menentukan feedback berdasarkan skor dan kriteria
            if (score < 40) {
                feedbackText = 'Lemah';
                barClass = 'bg-red-500';
            } else if (score < 70) {
                if (!hasUpperCase || !hasNumber) {
                    feedbackText = 'Sedang (Belum Memenuhi Syarat)';
                    barClass = 'bg-yellow-500';
                } else {
                    feedbackText = 'Sedang';
                    barClass = 'bg-yellow-500';
                }
            } else {
                if (!hasUpperCase || !hasNumber) {
                    feedbackText = 'Kuat (Belum Memenuhi Syarat)';
                    barClass = 'bg-green-500';
                } else {
                    feedbackText = 'Kuat';
                    barClass = 'bg-green-500';
                }
            }
        }
        
        return {
            score,
            feedbackText,
            barClass,
            isValid: hasUpperCase && hasNumber
        };
    }
    
    // Menerapkan event listener untuk password
    if (passwordInput && strengthMeter && strengthText) {
        passwordInput.addEventListener('input', function() {
            const password = this.value;
            const { score, feedbackText, barClass, isValid } = checkPasswordStrength(password);
            
            // Update meter
            strengthMeter.style.width = score + '%';
            strengthMeter.className = 'h-2 rounded-full ' + barClass;
            
            // Update teks
            strengthText.textContent = feedbackText;
            strengthText.className = 'text-xs font-medium ' + (isValid ? '' : 'text-red-500');
        });
    }
    
    // Tippy.js untuk form login
    tippy('#login-phone', {
        content: 'Masukkan nomor telepon yang sudah terdaftar',
        placement: 'bottom',
        theme: 'amber',
        arrow: true
    });
    
    tippy('#login-password', {
        content: 'Masukkan password akun Anda',
        placement: 'bottom',
        theme: 'amber',
        arrow: true
    });
    
    tippy('#login-form button[type="submit"]', {
        content: 'Klik untuk masuk ke akun Anda',
        placement: 'top',
        theme: 'amber',
        arrow: true
    });
    
    // Tippy.js untuk form register
    tippy('#register-fullname', {
        content: 'Masukkan nama lengkap Anda',
        placement: 'bottom',
        theme: 'amber',
        arrow: true
    });
    
    tippy('#register-phone', {
        content: 'Masukkan nomor telepon aktif Anda (hanya angka)',
        placement: 'bottom',
        theme: 'amber',
        arrow: true
    });
    
    tippy('#register-password', {
        content: 'Buat password yang kuat untuk keamanan akun Anda',
        placement: 'bottom',
        theme: 'amber',
        arrow: true
    });
    
    tippy('#register-password-confirm', {
        content: 'Masukkan ulang password yang sama untuk konfirmasi',
        placement: 'bottom',
        theme: 'amber',
        arrow: true
    });
    
    tippy('#register-form button[type="submit"]', {
        content: 'Klik untuk mendaftarkan akun baru',
        placement: 'top',
        theme: 'amber',
        arrow: true
    });
    
    // Tippy.js untuk tab dan link lainnya
    tippy('#login-tab', {
        content: 'Masuk ke akun yang sudah ada',
        placement: 'top',
        theme: 'amber',
        arrow: true
    });
    
    tippy('#register-tab', {
        content: 'Daftar akun baru',
        placement: 'top',
        theme: 'amber',
        arrow: true
    });
    
    tippy('#forgot-password-link', {
        content: 'Klik untuk mengatur ulang password Anda',
        placement: 'bottom',
        theme: 'amber',
        arrow: true
    });

    // Fungsi untuk mengganti tab aktif
    function switchTab(activeTab, inactiveTab, activeForm, inactiveForm) {
        // Mengubah warna tab
        activeTab.classList.add('bg-gray-100', 'text-gray-800');
        activeTab.classList.remove('text-gray-600');
        inactiveTab.classList.remove('bg-gray-100', 'text-gray-800');
        inactiveTab.classList.add('text-gray-600');

        // Mengubah tampilan form
        activeForm.classList.remove('hidden');
        inactiveForm.classList.add('hidden');
    }

        // Event listener untuk tab login
    loginTab.addEventListener('click', function() {
        switchTab(loginTab, registerTab, loginForm, registerForm);
    });
    
    // Modal OTP dan verifikasi
    const otpModal = document.getElementById('otp-modal');
    const closeOtpModal = document.getElementById('close-otp-modal');
    const otpInputs = document.querySelectorAll('.otp-input');
    const verifyOtpButton = document.getElementById('verify-otp');
    const resendOtpButton = document.getElementById('resend-otp');
    const countdownTimer = document.getElementById('countdown-timer');
    const registerButton = document.getElementById('register-button');
    const registerFormElement = document.getElementById('register-form-element');
    
    if (registerButton) {
        registerButton.addEventListener('click', function() {
            // Validasi form registrasi
            const fullname = document.getElementById('register-fullname').value;
            const phone = document.getElementById('register-phone').value;
            const password = document.getElementById('register-password').value;
            const passwordConfirm = document.getElementById('register-password-confirm').value;
            
            // Validasi sederhana
            if (!fullname || !phone || !password || !passwordConfirm) {
                alert('Semua kolom harus diisi!');
                return;
            }
            
            if (password !== passwordConfirm) {
                alert('Konfirmasi password tidak cocok!');
                return;
            }
            
            // Simpan data untuk dikirim nanti
            registerData = {
                fullname: fullname,
                phone: phone,
                password: password,
                password_confirmation: passwordConfirm
            };
            
            // Mengirim OTP ke WhatsApp pengguna
            sendOTP(phone);
        });
    }
    
    // Fungsi untuk mengirim OTP melalui WhatsApp menggunakan Fonnte
    function sendOTP(phoneNumber) {
        // Generate OTP 6 digit random
        otpCode = Math.floor(100000 + Math.random() * 900000).toString();
        
        // Tambahkan kode negara Indonesia jika belum ada
        if (phoneNumber.startsWith('0')) {
            phoneNumber = '62' + phoneNumber.substring(1);
        } else if (!phoneNumber.startsWith('62')) {
            phoneNumber = '62' + phoneNumber;
        }
        
        // Pesan OTP
        const message = `*QuickServe OTP Verification*\n\nKode verifikasi Anda: *${otpCode}*\n\nKode ini berlaku untuk 5 menit. Jangan bagikan kode ini kepada siapapun.`;
        
        // Kirim request ke backend untuk mengirim OTP
        fetch('/send-otp', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                phone: phoneNumber,
                message: message,
                otp: otpCode
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Tampilkan modal OTP
                showOTPModal();
                // Mulai timer
                startOTPTimer();
            } else {
                alert('Gagal mengirim OTP: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan saat mengirim OTP. Silahkan coba lagi.');
        });
    }
    
    // Fungsi untuk menampilkan modal OTP
    function showOTPModal() {
        otpModal.classList.remove('hidden');
        otpModal.classList.add('show');
        otpInputs[0].focus();
        
        // Reset nilai input OTP
        otpInputs.forEach(input => {
            input.value = '';
            input.classList.remove('shake-error');
        });
    }
    
    // Fungsi untuk menyembunyikan modal OTP
    function hideOTPModal() {
        otpModal.classList.add('hidden');
        otpModal.classList.remove('show');
        
        // Hentikan timer
        clearInterval(otpTimerInterval);
        
        // Reset nilai input OTP
        otpInputs.forEach(input => {
            input.value = '';
        });
    }
    
    // Fungsi untuk memulai timer OTP
    function startOTPTimer() {
        // Reset timer
        clearInterval(otpTimerInterval);
        
        // Atur waktu mundur (5 menit)
        let timeLeft = otpResendTimeout;
        resendOtpButton.disabled = true;
        
        // Update tampilan timer
        updateTimerDisplay(timeLeft);
        
        // Mulai interval untuk menghitung mundur
        otpTimerInterval = setInterval(() => {
            timeLeft--;
            updateTimerDisplay(timeLeft);
            
            if (timeLeft <= 0) {
                clearInterval(otpTimerInterval);
                resendOtpButton.disabled = false;
                countdownTimer.textContent = 'Waktu habis';
            }
        }, 1000);
    }
    
    // Fungsi untuk memperbarui tampilan timer
    function updateTimerDisplay(seconds) {
        const minutes = Math.floor(seconds / 60);
        const remainingSeconds = seconds % 60;
        countdownTimer.textContent = `${minutes.toString().padStart(2, '0')}:${remainingSeconds.toString().padStart(2, '0')}`;
    }
    
    // Event handling untuk input OTP
    otpInputs.forEach((input, index) => {
        // Pindah ke input berikutnya saat mengetik
        input.addEventListener('input', function() {
            if (this.value.length === 1) {
                if (index < otpInputs.length - 1) {
                    otpInputs[index + 1].focus();
                } else {
                    this.blur(); // Sembunyikan keyboard jika ini input terakhir
                }
            }
        });
        
        // Pindah ke input sebelumnya saat menghapus
        input.addEventListener('keydown', function(e) {
            if (e.key === 'Backspace' && !this.value && index > 0) {
                otpInputs[index - 1].focus();
            }
        });
        
        // Pastikan hanya angka yang bisa diinput
        input.addEventListener('keydown', function(e) {
            // Izinkan: angka, backspace, delete, tab, escape, enter
            if (!/^\d$/.test(e.key) && 
                ['Backspace', 'Delete', 'Tab', 'Escape', 'Enter', 'ArrowLeft', 'ArrowRight'].indexOf(e.key) === -1) {
                e.preventDefault();
            }
        });
        
        // Akomodasi paste OTP
        input.addEventListener('paste', function(e) {
            e.preventDefault();
            const pasteData = e.clipboardData.getData('text').trim().substring(0, otpInputs.length);
            
            if (/^\d+$/.test(pasteData)) {
                for (let i = 0; i < pasteData.length; i++) {
                    if (i + index < otpInputs.length) {
                        otpInputs[i + index].value = pasteData[i];
                    }
                }
                
                // Fokus ke input terakhir atau setelah paste
                const focusIndex = Math.min(index + pasteData.length, otpInputs.length - 1);
                otpInputs[focusIndex].focus();
            }
        });
    });
    
    // Event listener untuk tombol verifikasi OTP
    if (verifyOtpButton) {
        verifyOtpButton.addEventListener('click', function() {
            // Ambil nilai OTP dari input
            let enteredOTP = '';
            otpInputs.forEach(input => {
                enteredOTP += input.value;
            });
            
            // Validasi panjang OTP
            if (enteredOTP.length !== 6) {
                // Animasi error pada input yang kosong
                otpInputs.forEach(input => {
                    if (!input.value) {
                        input.classList.add('shake-error');
                        // Hapus class setelah animasi selesai
                        setTimeout(() => {
                            input.classList.remove('shake-error');
                        }, 500);
                    }
                });
                return;
            }
            
            // Verifikasi OTP
            if (enteredOTP === otpCode) {
                // Jika OTP valid, submit form registrasi
                hideOTPModal();
                
                // Buat hidden input untuk CSRF token jika belum ada
                const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                
                // Kirim data registrasi ke server
                fetch('/register', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify(registerData)
                })
                .then(response => {
                    if (response.redirected) {
                        window.location.href = response.url;
                    } else {
                        return response.json();
                    }
                })
                .then(data => {
                    if (data && !data.success) {
                        alert('Registrasi gagal: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan saat melakukan registrasi. Silahkan coba lagi.');
                });
            } else {
                // Jika OTP tidak valid, tampilkan animasi error
                otpInputs.forEach(input => {
                    input.classList.add('shake-error');
                    // Hapus class setelah animasi selesai
                    setTimeout(() => {
                        input.classList.remove('shake-error');
                    }, 500);
                });
            }
        });
    }
    
    // Event listener untuk tombol kirim ulang OTP
    if (resendOtpButton) {
        resendOtpButton.addEventListener('click', function() {
            if (!this.disabled) {
                // Kirim ulang OTP
                sendOTP(registerData.phone);
            }
        });
    }
    
    // Event listener untuk tombol tutup modal OTP
    if (closeOtpModal) {
        closeOtpModal.addEventListener('click', hideOTPModal);
    }
    
    // Event listener untuk tab login
    loginTab.addEventListener('click', function() {
        switchTab(loginTab, registerTab, loginForm, registerForm);
    });

    // Event listener untuk tab register
    registerTab.addEventListener('click', function() {
        switchTab(registerTab, loginTab, registerForm, loginForm);
    });

    // Event listener untuk link lupa password
    if (forgotPasswordLink) {
        forgotPasswordLink.addEventListener('click', function(e) {
            e.preventDefault();
            alert('Fitur lupa password akan segera tersedia.');
        });
    }

    // Validasi form register
    const registerFormEl = document.querySelector('#register-form form');
    if (registerFormEl) {
        registerFormEl.addEventListener('submit', function(e) {
            const password = document.getElementById('register-password').value;
            const confirmPassword = document.getElementById('register-password-confirm').value;
            
            // Validasi kecocokan password dan konfirmasi password
            if (password !== confirmPassword) {
                e.preventDefault();
                alert('Konfirmasi password tidak sesuai.');
                return;
            }
            
            // Validasi ketentuan password
            const hasUpperCase = /[A-Z]/.test(password);
            const hasNumber = /[0-9]/.test(password);
            
            if (!hasUpperCase || !hasNumber) {
                e.preventDefault();
                alert('Password harus memiliki minimal 1 huruf besar dan 1 angka.');
                return;
            }

            // Validasi nomor telepon (hanya angka)
            const phoneInput = document.getElementById('register-phone').value;
            if (phoneInput.trim() === '') {
                e.preventDefault();
                alert('Nomor telepon tidak boleh kosong.');
            } else if (!/^\d+$/.test(phoneInput)) {
                e.preventDefault();
                alert('Nomor telepon hanya boleh berisi angka.');
            }
        });
    }

    // Validasi form login
    const loginFormEl = document.querySelector('#login-form form');
    if (loginFormEl) {
        loginFormEl.addEventListener('submit', function(e) {
            // Validasi nomor telepon (hanya angka)
            const phoneInput = document.getElementById('login-phone').value;
            if (phoneInput.trim() === '') {
                e.preventDefault();
                alert('Nomor telepon tidak boleh kosong.');
            } else if (!/^\d+$/.test(phoneInput)) {
                e.preventDefault();
                alert('Nomor telepon hanya boleh berisi angka.');
            }
        });
    }
});