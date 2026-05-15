/**
 * Cart — Customer ordering system
 * Redesigned for 2-column card grid layout
 */
const Cart = {
    items: {},

    add(id, name, price, image) {
        if (this.items[id]) {
            this.items[id].qty++;
        } else {
            this.items[id] = { id, name, price: parseFloat(price), qty: 1, image: image || '' };
        }
        this.render();
        this.animateBadge();
    },

    remove(id) {
        if (this.items[id]) {
            this.items[id].qty--;
            if (this.items[id].qty <= 0) delete this.items[id];
        }
        this.render();
    },

    getTotal() {
        return Object.values(this.items).reduce((sum, i) => sum + i.price * i.qty, 0);
    },

    getCount() {
        return Object.values(this.items).reduce((sum, i) => sum + i.qty, 0);
    },

    formatPrice(val) {
        return 'Rp ' + val.toLocaleString('id-ID');
    },

    animateBadge() {
        const badge = document.getElementById('cartCountBadge');
        if (badge) {
            badge.classList.remove('bump');
            void badge.offsetWidth; // reflow
            badge.classList.add('bump');
        }
    },

    render() {
        // Update each card's action area
        document.querySelectorAll('.menu-card').forEach(card => {
            const id = card.dataset.id;
            const actionEl = card.querySelector('.menu-card-action');
            if (!actionEl) return;

            const qty = this.items[id] ? this.items[id].qty : 0;

            if (qty > 0) {
                card.classList.add('selected');
                actionEl.innerHTML = `
                    <div class="qty-controls">
                        <button class="qty-btn btn-minus" type="button">−</button>
                        <span class="qty-display">${qty}</span>
                        <button class="qty-btn btn-plus" type="button">+</button>
                    </div>`;
            } else {
                card.classList.remove('selected');
                actionEl.innerHTML = `<button class="add-btn" type="button" aria-label="Tambah">+</button>`;
            }
        });

        // Rebind card action events
        this.bindCardEvents();

        // Update cart bar
        const bar = document.getElementById('cartBar');
        const count = this.getCount();
        if (count > 0) {
            bar.classList.add('show');
            document.getElementById('cartCountBadge').textContent = count;
            document.getElementById('cartTotal').textContent = this.formatPrice(this.getTotal());
        } else {
            bar.classList.remove('show');
        }
    },

    bindCardEvents() {
        // Add buttons
        document.querySelectorAll('.add-btn').forEach(btn => {
            btn.onclick = (e) => {
                e.stopPropagation();
                const card = btn.closest('.menu-card');
                this.add(card.dataset.id, card.dataset.name, card.dataset.price, card.dataset.image);
            };
        });

        // Plus buttons
        document.querySelectorAll('.btn-plus').forEach(btn => {
            btn.onclick = (e) => {
                e.stopPropagation();
                const card = btn.closest('.menu-card');
                this.add(card.dataset.id, card.dataset.name, card.dataset.price, card.dataset.image);
            };
        });

        // Minus buttons
        document.querySelectorAll('.btn-minus').forEach(btn => {
            btn.onclick = (e) => {
                e.stopPropagation();
                const card = btn.closest('.menu-card');
                this.remove(card.dataset.id);
            };
        });
    },

    openCheckout() {
        if (this.getCount() === 0) return;

        const modal = document.getElementById('checkoutModal');
        const summaryEl = document.getElementById('orderSummary');
        const hiddenEl = document.getElementById('hiddenItems');
        let html = '';
        let hidden = '';
        let idx = 0;

        Object.values(this.items).forEach(item => {
            const imgHtml = item.image
                ? `<img src="${item.image}" class="figma-order-img" alt="">`
                : `<div class="figma-order-img" style="display:flex;align-items:center;justify-content:center;background:#EEE;font-size:20px;">☕</div>`;

            html += `<div class="figma-order-item">
                ${imgHtml}
                <div class="figma-order-info">
                    <div class="figma-order-name">${item.name}</div>
                    <div class="figma-order-qty-price">${item.qty}x · ${this.formatPrice(item.price)}</div>
                </div>
            </div>`;

            hidden += `<input type="hidden" name="items[${idx}][product_id]" value="${item.id}">`;
            hidden += `<input type="hidden" name="items[${idx}][quantity]" value="${item.qty}">`;
            hidden += `<input type="hidden" name="items[${idx}][notes]" value="">`;
            idx++;
        });

        // Update totals
        const total = this.getTotal();
        const elSubtotal = document.getElementById('summarySubtotal');
        if (elSubtotal) elSubtotal.innerText = this.formatPrice(total);
        
        const elTotal = document.getElementById('summaryTotal');
        if (elTotal) elTotal.innerText = this.formatPrice(total);
        
        const elPay = document.getElementById('payAmt');
        if (elPay) elPay.innerText = this.formatPrice(total);

        summaryEl.innerHTML = html;
        hiddenEl.innerHTML = hidden;

        // Show modal with animation
        modal.style.display = 'flex';
        requestAnimationFrame(() => {
            modal.classList.add('show');
        });
    },

    closeCheckout() {
        const modal = document.getElementById('checkoutModal');
        modal.classList.remove('show');
        setTimeout(() => {
            modal.style.display = 'none';
        }, 350);
    }
};

// Init
document.addEventListener('DOMContentLoaded', () => {
    // Initial bind
    Cart.bindCardEvents();

    // Cart order button
    const orderBtn = document.getElementById('cartOrderBtn');
    if (orderBtn) {
        orderBtn.addEventListener('click', () => Cart.openCheckout());
    }

    // Close modal on overlay click
    const overlay = document.getElementById('checkoutModal');
    if (overlay) {
        overlay.addEventListener('click', (e) => {
            if (e.target === overlay) Cart.closeCheckout();
        });
    }

    // Sticky header shadow
    const header = document.getElementById('customerHeader');
    if (header) {
        window.addEventListener('scroll', () => {
            header.classList.toggle('scrolled', window.scrollY > 10);
        }, { passive: true });
    }

    // Category navigation
    document.querySelectorAll('.category-nav-item').forEach(item => {
        item.addEventListener('click', () => {
            // Update active state
            document.querySelectorAll('.category-nav-item').forEach(i => i.classList.remove('active'));
            item.classList.add('active');

            const target = item.dataset.target;

            if (target === 'all') {
                // Show all sections
                document.querySelectorAll('.category-section').forEach(section => {
                    section.style.display = '';
                });
            } else {
                // Show only target section
                document.querySelectorAll('.category-section').forEach(section => {
                    section.style.display = section.id === target ? '' : 'none';
                });

                // Scroll to section
                const targetEl = document.getElementById(target);
                if (targetEl) {
                    targetEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            }
        });
    });
});
