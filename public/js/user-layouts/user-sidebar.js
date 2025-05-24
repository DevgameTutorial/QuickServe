document.addEventListener('DOMContentLoaded', () => {
    // Elemen yang diperlukan
    const mobileSidebar = document.getElementById('mobile-sidebar');
    const toggleSidebarBtn = document.getElementById('toggle-sidebar');
    const closeSidebarBtn = document.getElementById('close-sidebar');
    const sidebarOverlay = document.getElementById('sidebar-overlay');
    const userMenuButton = document.getElementById('user-menu-button');
    const userMenu = document.getElementById('user-menu');
    
    // Fungsi untuk mengatur menu aktif berdasarkan URL saat ini
    const setActiveNavItem = () => {
        // Dapatkan pathname dari URL saat ini
        const currentPath = window.location.pathname;
        
        // Cari semua menu link di sidebar desktop dan mobile
        const navLinks = document.querySelectorAll('#user-sidebar a, #mobile-sidebar a');
        
        // Hapus kelas aktif dari semua link
        navLinks.forEach(link => {
            if (link.getAttribute('href') && link.getAttribute('href') !== '#') {
                // Hapus kelas yang menunjukkan item aktif
                link.classList.remove('text-amber-400', 'border-amber-400', 'bg-brown-700');
                // Tambahkan kelas default untuk item tidak aktif
                link.classList.add('text-gray-200', 'hover:bg-brown-700', 'hover:border-amber-300', 'hover:text-amber-300', 'border-transparent');
            }
        });
        
        // Cari dan aktifkan link yang sesuai dengan URL saat ini
        navLinks.forEach(link => {
            const href = link.getAttribute('href');
            if (href) {
                // Ekstrak path dari href (tanpa domain dan query params)
                const hrefPath = new URL(href, window.location.origin).pathname;
                
                // Jika path saat ini cocok dengan href path atau dimulai dengan href path (untuk submenu)
                if (currentPath === hrefPath || 
                    (hrefPath !== '/' && currentPath.startsWith(hrefPath))) {
                    // Hapus kelas default untuk item tidak aktif
                    link.classList.remove('text-gray-200', 'hover:border-amber-300', 'hover:text-amber-300', 'border-transparent');
                    // Tambahkan kelas untuk item aktif
                    link.classList.add('text-amber-400', 'border-l-4', 'border-amber-400', 'bg-brown-700');
                }
            }
        });
    };
    
    // Panggil fungsi setActiveNavItem saat halaman dimuat
    setActiveNavItem();
    
    // Fungsi untuk membuka sidebar pada tampilan mobile
    const openMobileSidebar = () => {
        mobileSidebar.classList.remove('-translate-x-full');
        sidebarOverlay.classList.add('opacity-50');
        sidebarOverlay.classList.remove('pointer-events-none');
        document.body.style.overflow = 'hidden';
    };
    
    // Fungsi untuk menutup sidebar pada tampilan mobile
    const closeMobileSidebar = () => {
        mobileSidebar.classList.add('-translate-x-full');
        sidebarOverlay.classList.remove('opacity-50');
        sidebarOverlay.classList.add('pointer-events-none');
        document.body.style.overflow = '';
    };
    
    // Toggle sidebar mobile saat tombol toggle diklik
    if (toggleSidebarBtn) {
        toggleSidebarBtn.addEventListener('click', openMobileSidebar);
    }
    
    // Menutup sidebar mobile saat tombol close diklik
    if (closeSidebarBtn) {
        closeSidebarBtn.addEventListener('click', closeMobileSidebar);
    }
    
    // Menutup sidebar mobile saat overlay diklik
    if (sidebarOverlay) {
        sidebarOverlay.addEventListener('click', closeMobileSidebar);
    }
    
    // Toggle user menu dropdown
    if (userMenuButton && userMenu) {
        userMenuButton.addEventListener('click', () => {
            userMenu.classList.toggle('hidden');
        });
        
        // Menutup user menu dropdown saat klik di luar menu
        document.addEventListener('click', (e) => {
            if (userMenu && !userMenu.classList.contains('hidden') && 
                !userMenuButton.contains(e.target) && 
                !userMenu.contains(e.target)) {
                userMenu.classList.add('hidden');
            }
        });
    }
    
    // Menutup semua menu dan sidebar saat ukuran window berubah
    window.addEventListener('resize', () => {
        // Menutup sidebar mobile saat beralih ke tampilan desktop
        if (window.innerWidth >= 1024) {
            if (mobileSidebar && !mobileSidebar.classList.contains('-translate-x-full')) {
                closeMobileSidebar();
            }
        }
        
        // Menutup user menu dropdown saat resize window
        if (userMenu && !userMenu.classList.contains('hidden')) {
            userMenu.classList.add('hidden');
        }
    });
    
    // Deteksi klik tombol escape untuk menutup sidebar dan dropdown
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            // Menutup sidebar mobile jika terbuka
            if (mobileSidebar && !mobileSidebar.classList.contains('-translate-x-full')) {
                closeMobileSidebar();
            }
            
            // Menutup user menu dropdown jika terbuka
            if (userMenu && !userMenu.classList.contains('hidden')) {
                userMenu.classList.add('hidden');
            }
        }
    });
});
