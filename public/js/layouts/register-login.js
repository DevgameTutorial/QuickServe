document.addEventListener('DOMContentLoaded', function() {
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