document.addEventListener('DOMContentLoaded', function() {
    // Elemen-elemen halaman
    const cartItemsContainer = document.getElementById('cart-items');
    const cartItemTemplate = document.getElementById('cart-item-template');
    const emptyCartMessage = document.getElementById('empty-cart-message');
    const cartSummary = document.getElementById('cart-summary');
    const subtotalElement = document.getElementById('subtotal');
    const taxElement = document.getElementById('tax');
    const totalElement = document.getElementById('total');
    const checkoutBtn = document.getElementById('checkout-btn');

    // Ambil data keranjang dari API
    loadCartItems();

    // Event listener untuk checkout
    if (checkoutBtn) {
        checkoutBtn.addEventListener('click', processCheckout);
    }

    /**
     * Memuat item keranjang dari server
     */
    function loadCartItems() {
        fetch('/api/cart')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Periksa apakah data.items kosong atau tidak
                    if (data.items && data.items.length > 0) {
                        renderCartItems(data.items);
                        updateCartSummary(data.items);
                    } else {
                        // Jika kosong, pastikan pesan kosong ditampilkan
                        emptyCartMessage.style.display = 'block';
                        cartSummary.style.display = 'none';
                        
                        // Hapus item yang mungkin sudah ada (selain pesan kosong)
                        const existingItems = cartItemsContainer.querySelectorAll('.cart-item');
                        existingItems.forEach(item => item.remove());
                    }
                } else {
                    showError(data.message || 'Terjadi kesalahan saat memuat keranjang');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showError('Tidak dapat terhubung ke server');
            });
    }

    /**
     * Menampilkan item keranjang di halaman
     */
    function renderCartItems(items) {
        // Hapus pesan keranjang kosong jika ada item
        if (items.length > 0) {
            emptyCartMessage.style.display = 'none';
            cartSummary.style.display = 'block';
        } else {
            emptyCartMessage.style.display = 'block';
            cartSummary.style.display = 'none';
            return;
        }

        // Hapus item yang mungkin sudah ada (selain pesan kosong)
        const existingItems = cartItemsContainer.querySelectorAll('.cart-item');
        existingItems.forEach(item => item.remove());

        // Tambahkan item baru
        items.forEach(item => {
            const cartItemElement = createCartItemElement(item);
            emptyCartMessage.insertAdjacentElement('beforebegin', cartItemElement);
        });
    }

    /**
     * Membuat elemen HTML untuk item keranjang
     */
    function createCartItemElement(item) {
        const template = cartItemTemplate.content.cloneNode(true);
        const cartItem = template.querySelector('.cart-item');
        
        cartItem.dataset.id = item.id;
        
        // Isi data
        cartItem.querySelector('.item-image').src = item.menu_item.image || '/images/default-menu.jpg';
        cartItem.querySelector('.item-name').textContent = item.menu_item.name;
        cartItem.querySelector('.item-notes').textContent = item.notes || '';
        cartItem.querySelector('.item-quantity').textContent = item.quantity;
        
        // Format harga
        const price = item.menu_item.discount_price > 0 ? item.menu_item.discount_price : item.menu_item.price;
        const totalPrice = price * item.quantity;
        cartItem.querySelector('.item-price').textContent = formatRupiah(totalPrice);
        
        // Tambah event listeners
        cartItem.querySelector('.increment-btn').addEventListener('click', () => updateQuantity(item.id, 1));
        cartItem.querySelector('.decrement-btn').addEventListener('click', () => updateQuantity(item.id, -1));
        cartItem.querySelector('.remove-btn').addEventListener('click', () => removeItem(item.id));
        
        return cartItem;
    }

    /**
     * Update jumlah item
     */
    function updateQuantity(itemId, change) {
        const currentItem = document.querySelector(`.cart-item[data-id="${itemId}"]`);
        const quantityElement = currentItem.querySelector('.item-quantity');
        let newQuantity = parseInt(quantityElement.textContent) + change;
        
        // Pastikan kuantitas minimal 1
        if (newQuantity < 1) newQuantity = 1;
        
        // Kirim ke server
        fetch(`/api/cart/${itemId}/update`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ quantity: newQuantity })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update tampilan
                quantityElement.textContent = newQuantity;
                
                // Update harga item
                const priceElement = currentItem.querySelector('.item-price');
                priceElement.textContent = formatRupiah(data.item_price * newQuantity);
                
                // Update total
                updateCartSummary(data.items);
            } else {
                showError(data.message || 'Gagal mengubah kuantitas');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showError('Tidak dapat terhubung ke server');
        });
    }

    /**
     * Hapus item dari keranjang
     */
    function removeItem(itemId) {
        if (!confirm('Apakah Anda yakin ingin menghapus item ini dari keranjang?')) return;
        
        const itemElement = document.querySelector(`.cart-item[data-id="${itemId}"]`);
        
        // Animasi hapus
        itemElement.classList.add('cart-item-exit');
        
        // Dapatkan CSRF token dengan penanganan error
        let csrfToken = '';
        const csrfMeta = document.querySelector('meta[name="csrf-token"]');
        if (csrfMeta) {
            csrfToken = csrfMeta.getAttribute('content');
        } else {
            console.warn('CSRF token tidak ditemukan! Permintaan mungkin gagal.');
        }
        
        fetch(`/api/cart/${itemId}/remove`, {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! Status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                // Hapus item setelah animasi selesai
                setTimeout(() => {
                    itemElement.remove();
                    
                    // Jika tidak ada item lagi, tampilkan pesan kosong
                    if (!data.items || data.items.length === 0) {
                        // Hapus semua item yang mungkin masih ada
                        const remainingItems = cartItemsContainer.querySelectorAll('.cart-item');
                        remainingItems.forEach(item => item.remove());
                        
                        // Tampilkan pesan keranjang kosong
                        emptyCartMessage.style.display = 'block';
                        cartSummary.style.display = 'none';
                    } else {
                        // Perbarui ringkasan keranjang
                        updateCartSummary(data.items);
                    }
                }, 300);
            } else {
                itemElement.classList.remove('cart-item-exit');
                showError(data.message || 'Gagal menghapus item');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            itemElement.classList.remove('cart-item-exit');
            showError('Tidak dapat terhubung ke server: ' + error.message);
        });
    }

    /**
     * Update ringkasan keranjang (subtotal, pajak, total)
     */
    function updateCartSummary(items) {
        let subtotal = 0;
        
        items.forEach(item => {
            const price = item.menu_item.discount_price > 0 ? item.menu_item.discount_price : item.menu_item.price;
            subtotal += price * item.quantity;
        });
        
        const tax = subtotal * 0.03; // 3% tax
        const total = subtotal + tax;
        
        subtotalElement.textContent = formatRupiah(subtotal);
        taxElement.textContent = formatRupiah(tax);
        totalElement.textContent = formatRupiah(total);
    }

    /**
     * Proses checkout
     */
    function processCheckout() {
        window.location.href = '/checkout';
    }

    /**
     * Format angka ke format rupiah
     */
    function formatRupiah(amount) {
        return 'Rp ' + amount.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    /**
     * Tampilkan pesan error
     */
    function showError(message) {
        alert(message);
    }
});
