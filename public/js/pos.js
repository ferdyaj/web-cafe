/**
 * Admin POS Logic
 */
const Pos = {
    items: {},
    selectedTable: null,

    init() {
        // Load cart from localStorage
        const savedCart = localStorage.getItem('pos_cart');
        if (savedCart) {
            try {
                this.items = JSON.parse(savedCart);
            } catch(e) {
                this.items = {};
            }
        }
        
        this.bindEvents();
        this.render();
    },

    saveCart() {
        localStorage.setItem('pos_cart', JSON.stringify(this.items));
    },

    bindEvents() {
        // Product cards
        document.querySelectorAll('.pos-card').forEach(card => {
            card.addEventListener('click', () => {
                this.add(
                    card.dataset.id,
                    card.dataset.name,
                    card.dataset.price,
                    card.dataset.image
                );
            });
        });

        // Category filter
        document.querySelectorAll('.pos-cat-btn').forEach(btn => {
            btn.addEventListener('click', (e) => {
                // Update active state
                document.querySelectorAll('.pos-cat-btn').forEach(b => b.classList.remove('active'));
                btn.classList.add('active');

                const target = btn.dataset.cat;
                document.querySelectorAll('.pos-category-section').forEach(section => {
                    if (target === 'all' || section.dataset.cat === target) {
                        section.style.display = 'block';
                    } else {
                        section.style.display = 'none';
                    }
                });
            });
        });

        // Clear cart
        const cartClearBtn = document.getElementById('cartClear');
        if (cartClearBtn) {
            cartClearBtn.addEventListener('click', () => {
                if (confirm('Bersihkan semua pesanan?')) {
                    this.items = {};
                    this.saveCart();
                    this.render();
                }
            });
        }

        const btnProcess = document.getElementById('btnProcessOrder');
        if (btnProcess) {
            btnProcess.addEventListener('click', () => {
                if (Object.keys(this.items).length > 0) {
                    const tableModal = document.getElementById('tableModal');
                    if (tableModal) {
                        tableModal.classList.add('show');
                    } else {
                        // Fallback if tableModal doesn't exist (e.g., in views without tables)
                        document.getElementById('paymentModal').classList.add('show');
                    }
                }
            });
        }

        // Global Search
        const searchInput = document.getElementById('globalSearch');
        if (searchInput) {
            searchInput.addEventListener('input', (e) => {
                const term = e.target.value.toLowerCase();
                document.querySelectorAll('.pos-card').forEach(card => {
                    const name = card.dataset.name.toLowerCase();
                    if (name.includes(term)) {
                        card.style.display = '';
                    } else {
                        card.style.display = 'none';
                    }
                });
            });
        }
    },

    add(id, name, price, image) {
        if (this.items[id]) {
            this.items[id].qty++;
        } else {
            this.items[id] = { id, name, price: parseFloat(price), qty: 1, image: image || '' };
        }
        this.saveCart();
        this.render();
    },

    updateQty(id, delta) {
        if (this.items[id]) {
            this.items[id].qty += delta;
            if (this.items[id].qty <= 0) {
                delete this.items[id];
            }
            this.saveCart();
            this.render();
        }
    },

    formatPrice(val) {
        return 'Rp ' + val.toLocaleString('id-ID');
    },

    getTotal() {
        return Object.values(this.items).reduce((sum, item) => sum + (item.price * item.qty), 0);
    },

    render() {
        const container = document.getElementById('cartItems');
        const totalEl = document.getElementById('cartTotalVal');
        const countEl = document.getElementById('cartItemsCount');
        const btnProcess = document.getElementById('btnProcessOrder');
        
        let html = '';
        let totalItems = 0;
        
        if (Object.keys(this.items).length === 0) {
            html = '<div class="cart-empty">Belum ada pesanan</div>';
            totalEl.textContent = 'Rp 0';
            if (countEl) countEl.textContent = '0 items';
            btnProcess.disabled = true;
            
            // Remove highlight from cards
            document.querySelectorAll('.pos-card').forEach(card => card.classList.remove('selected'));
        } else {
            Object.values(this.items).forEach(item => {
                totalItems += item.qty;
                const imgHtml = item.image 
                    ? `<img src="${item.image}" class="cart-item-img" alt="">`
                    : `<div class="cart-item-img" style="display:flex;align-items:center;justify-content:center;font-size:24px;">☕</div>`;
                    
                html += `
                <div class="cart-item">
                    ${imgHtml}
                    <div class="cart-item-info">
                        <div class="cart-item-title">${item.name}</div>
                        <div class="cart-item-price">${this.formatPrice(item.price * item.qty)}</div>
                    </div>
                    <div class="cart-item-qty">
                        <button class="cart-qty-btn" onclick="Pos.updateQty('${item.id}', -1)">−</button>
                        <div class="cart-qty-val">${item.qty}</div>
                        <button class="cart-qty-btn" onclick="Pos.updateQty('${item.id}', 1)">+</button>
                        <button class="cart-item-del" onclick="Pos.updateQty('${item.id}', -${item.qty})"><svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6m3 0V4a2 2 0 012-2h4a2 2 0 012 2v2"/></svg></button>
                    </div>
                </div>`;
                
                // Highlight active cards
                const card = document.querySelector(`.pos-card[data-id="${item.id}"]`);
                if (card) card.classList.add('selected');
            });
            
            totalEl.textContent = this.formatPrice(this.getTotal());
            if (countEl) countEl.textContent = `${totalItems} items`;
            btnProcess.disabled = false;
        }
        
        container.innerHTML = html;
    },

    selectTable(tableId) {
        this.selectedTable = tableId;
        document.getElementById('tableModal').classList.remove('show');
        document.getElementById('paymentModal').classList.add('show');
    },

    showTransfer() {
        document.getElementById('paymentModal').classList.remove('show');
        document.getElementById('transferModal').classList.add('show');
    },

    showQris() {
        document.getElementById('paymentModal').classList.remove('show');
        document.getElementById('qrisModal').classList.add('show');
    },

    showVA(bankName) {
        document.getElementById('transferModal').classList.remove('show');
        
        // Generate random 8 digit number
        const vaNumber = Math.floor(10000000 + Math.random() * 90000000);
        
        document.getElementById('vaBankName').innerText = bankName;
        document.getElementById('vaNumber').innerText = vaNumber;
        
        const confirmBtn = document.getElementById('btnConfirmVA');
        confirmBtn.onclick = () => {
            this.submitOrder('transfer_' + bankName.toLowerCase());
        };
        
        document.getElementById('vaModal').classList.add('show');
    },

    async submitOrder(method) {
        // Hide all modals
        document.getElementById('paymentModal').classList.remove('show');
        document.getElementById('transferModal')?.classList.remove('show');
        document.getElementById('qrisModal')?.classList.remove('show');
        document.getElementById('vaModal')?.classList.remove('show');
        
        const btn = document.getElementById('btnProcessOrder');
        btn.disabled = true;
        btn.innerHTML = 'Memproses...';
        
        const payload = {
            payment_method: method,
            table_id: this.selectedTable,
            customer_name: 'Pelanggan (Kasir)',
            items: Object.values(this.items).map(i => ({
                product_id: i.id,
                quantity: i.qty,
                notes: ''
            }))
        };
        
        try {
            const response = await fetch('/admin/pos/process', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify(payload)
            });
            
            const data = await response.json();
            
            if (data.success) {
                // Formatting order number to just show the last part or #
                const orderNumDisplay = data.order_number.split('-').pop(); // e.g. from ORD-2023-A8F9 to A8F9
                
                // Build items list html
                let itemsHtml = '';
                Object.values(this.items).forEach(item => {
                    itemsHtml += `
                    <div class="success-row" style="font-size: 13px; color: var(--text-light); padding: 4px 0;">
                        <span>${item.qty}x ${item.name}</span>
                        <span>${this.formatPrice(item.price * item.qty)}</span>
                    </div>`;
                });
                
                let detailHtml = `
                    <div class="success-row success-row-order">
                        <span>Order</span>
                        <span>#${orderNumDisplay}</span>
                    </div>
                    ${itemsHtml}
                    <div class="success-row success-row-total">
                        <span>Total</span>
                        <span>${this.formatPrice(data.total)}</span>
                    </div>
                `;

                if (method === 'tunai') {
                    detailHtml += `
                    <div class="success-row">
                        <span>Jumlah Uang</span>
                        <span>${this.formatPrice(data.total)}</span>
                    </div>
                    <div class="success-row">
                        <span>Kembalian</span>
                        <span>Rp 0</span>
                    </div>`;
                } else {
                    detailHtml += `
                    <div class="success-row">
                        <span>Metode</span>
                        <span style="text-transform:uppercase;">${method.replace('_', ' ')}</span>
                    </div>`;
                }

                // Show success modal
                document.getElementById('successDetail').innerHTML = detailHtml;
                document.getElementById('successModal').classList.add('show');
            } else {
                alert(data.message || 'Gagal memproses pesanan');
                this.render();
            }
        } catch (e) {
            alert('Terjadi kesalahan sistem');
            console.error(e);
            this.render();
        }
    },

    resetNewOrder() {
        document.getElementById('successModal').classList.remove('show');
        this.items = {};
        this.selectedTable = null;
        this.saveCart();
        this.render();
    }
};

document.addEventListener('DOMContentLoaded', () => {
    Pos.init();
});
