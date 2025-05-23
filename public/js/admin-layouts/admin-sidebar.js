document.addEventListener('DOMContentLoaded', () => {
    // Elemen yang diperlukan
    const mobileSidebar = document.getElementById('mobile-sidebar');
    const toggleSidebarBtn = document.getElementById('toggle-sidebar');
    const closeSidebarBtn = document.getElementById('close-sidebar');
    const sidebarOverlay = document.getElementById('sidebar-overlay');
    const userMenuButton = document.getElementById('user-menu-button');
    const userMenu = document.getElementById('user-menu');
    
    // Pastikan sidebar tertutup di awal
    if (mobileSidebar) {
        mobileSidebar.classList.add('-translate-x-full');
    }
    
    // Fungsi untuk membuka sidebar pada tampilan mobile
    const openMobileSidebar = () => {
        if (mobileSidebar) {
            mobileSidebar.classList.remove('-translate-x-full');
            mobileSidebar.classList.add('open');
            if (sidebarOverlay) {
                sidebarOverlay.classList.add('opacity-50');
                sidebarOverlay.classList.remove('pointer-events-none');
            }
            document.body.classList.add('sidebar-open');
            document.body.style.overflow = 'hidden';
        }
    };
    
    // Fungsi untuk menutup sidebar pada tampilan mobile
    const closeMobileSidebar = () => {
        if (mobileSidebar) {
            mobileSidebar.classList.add('-translate-x-full');
            mobileSidebar.classList.remove('open');
            if (sidebarOverlay) {
                sidebarOverlay.classList.remove('opacity-50');
                sidebarOverlay.classList.add('pointer-events-none');
            }
            document.body.classList.remove('sidebar-open');
            document.body.style.overflow = '';
        }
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
        } else {
            // Pastikan sidebar tetap tertutup saat awal di layar kecil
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