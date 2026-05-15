<?= $this->extend('layouts/customer') ?>

<?= $this->section('content') ?>

<div class="figma-theme">
    <!-- iOS Status Bar Simulation -->
    <div class="ios-header-wrapper">
        <div class="ios-notch"></div>
        <div class="ios-status-bar">
            <div class="ios-time">9:41</div>
            <div class="ios-icons">
                <!-- Signal -->
                <svg viewBox="0 0 18 12" width="16" height="12"><path d="M1,12 h2 v-4 h-2 v4 z M5,12 h2 v-6 h-2 v6 z M9,12 h2 v-8 h-2 v8 z M13,12 h2 v-11 h-2 v11 z" fill="white"/></svg>
                <!-- WiFi -->
                <svg viewBox="0 0 24 16" width="16" height="12" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5,10 a10,10 0 0,1 14,0 M1,6 a16,16 0 0,1 22,0 M9,14 a2,2 0 0,1 6,0"/></svg>
                <!-- Battery -->
                <svg viewBox="0 0 24 12" width="22" height="11"><rect x="1" y="1" width="20" height="10" rx="3" fill="none" stroke="white" stroke-width="1.5"/><rect x="3" y="3" width="14" height="6" rx="1.5" fill="white"/><path d="M22,4 v4" stroke="white" stroke-width="1.5" stroke-linecap="round"/></svg>
            </div>
        </div>
    </div>

    <!-- Top Area with Brown Background -->
    <div class="figma-top-area" id="customerHeader">
        <div class="figma-table-info">Table <?= esc($table['table_number']) ?></div>
        <div class="figma-brand-title">KOLEKTIV</div>
        
        <?php if (!empty($productsByCategory)): ?>
        <div class="figma-tabs category-nav" id="categoryNav">
            <?php 
            $isFirst = true;
            foreach ($productsByCategory as $category => $products): 
            ?>
                <div class="figma-tab-item category-nav-item <?= $isFirst ? 'active' : '' ?>" data-target="cat-<?= md5($category) ?>">
                    <?= esc(strtoupper($category)) ?>
                </div>
            <?php 
            $isFirst = false;
            endforeach; 
            ?>
        </div>
        <?php endif; ?>
    </div>

    <!-- White Content Area -->
    <div class="figma-main-content">
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger" style="margin: 20px;">⚠ <?= session()->getFlashdata('error') ?></div>
        <?php endif; ?>

        <?php if (empty($productsByCategory)): ?>
            <div class="empty-state" style="margin-top: 50px;">
                <div class="empty-state-icon">🍽️</div>
                <p>Menu sedang tidak tersedia saat ini.</p>
            </div>
        <?php else: ?>
            <div class="menu-container" id="menuContainer" style="padding:0">
                <?php foreach ($productsByCategory as $category => $products): ?>
                    <div class="category-section" id="cat-<?= md5($category) ?>">
                        <h2 class="figma-category-title"><?= esc(strtoupper($category)) ?></h2>
                        <div class="figma-menu-grid menu-grid">
                            <?php foreach ($products as $p): ?>
                                <div class="figma-menu-card menu-card"
                                     data-id="<?= $p['id'] ?>"
                                     data-name="<?= esc($p['name']) ?>"
                                     data-price="<?= $p['price'] ?>"
                                     data-image="<?= $p['image'] ? '/uploads/products/' . esc($p['image']) : '' ?>">
                                    <div class="figma-card-img">
                                        <?php if ($p['image']): ?>
                                            <img src="/uploads/products/<?= esc($p['image']) ?>" alt="<?= esc($p['name']) ?>" loading="lazy">
                                        <?php else: ?>
                                            <div class="no-img">☕</div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="figma-card-body">
                                        <div class="figma-card-name"><?= esc($p['name']) ?></div>
                                        <?php if ($p['description']): ?>
                                            <div class="figma-card-desc"><?= esc($p['description']) ?></div>
                                        <?php endif; ?>
                                        <div class="figma-card-bottom">
                                            <div class="figma-card-price"><?= number_format($p['price']/1000, 0) ?>K</div>
                                            <div class="figma-card-action menu-card-action" data-product-id="<?= $p['id'] ?>">
                                                <button class="figma-add-btn add-btn" type="button" aria-label="Tambah">
                                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Floating Nav Bar -->
    <div class="figma-floating-nav cart-bar" id="cartBar">
        <div class="nav-inner">
            <button class="nav-btn active" onclick="window.scrollTo(0,0)">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
                Home
            </button>
            <button class="nav-btn cart-order-btn" id="cartOrderBtn">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
                Cart
                <span id="cartCountBadge" class="figma-badge cart-count-badge" style="display:none;">0</span>
            </button>
            <!-- hidden elements for cart.js -->
            <div id="cartTotal" style="display:none;"></div>
        </div>
    </div>

    <!-- Checkout Modal -->
    <div class="figma-checkout-modal" id="checkoutModal">
        <form action="/menu/<?= esc($qr_token) ?>/order" method="POST" id="checkoutForm" class="checkout-container">
            <?= csrf_field() ?>
            <div id="hiddenItems"></div>

            <div class="ios-header-wrapper" style="position: relative;">
                <div class="ios-notch"></div>
                <div class="ios-status-bar" style="color: black; position: relative;">
                    <div class="ios-time">9:41</div>
                    <div class="ios-icons">
                        <svg viewBox="0 0 18 12" width="16" height="12"><path d="M1,12 h2 v-4 h-2 v4 z M5,12 h2 v-6 h-2 v6 z M9,12 h2 v-8 h-2 v8 z M13,12 h2 v-11 h-2 v11 z" fill="black"/></svg>
                        <svg viewBox="0 0 24 16" width="16" height="12" fill="none" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5,10 a10,10 0 0,1 14,0 M1,6 a16,16 0 0,1 22,0 M9,14 a2,2 0 0,1 6,0"/></svg>
                        <svg viewBox="0 0 24 12" width="22" height="11"><rect x="1" y="1" width="20" height="10" rx="3" fill="none" stroke="black" stroke-width="1.5"/><rect x="3" y="3" width="14" height="6" rx="1.5" fill="black"/><path d="M22,4 v4" stroke="black" stroke-width="1.5" stroke-linecap="round"/></svg>
                    </div>
                </div>
            </div>

            <div class="checkout-header">
                <button type="button" class="back-btn" onclick="Cart.closeCheckout()">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
                </button>
                <h2 class="checkout-title">Order</h2>
                <div style="width: 24px;"></div>
            </div>

            <div class="checkout-form-flex">
                <div class="checkout-scroll-body">
                    <!-- Toggle -->
                    <div class="order-type-toggle">
                        <button type="button" class="toggle-btn active" onclick="this.classList.add('active'); this.nextElementSibling.classList.remove('active'); document.getElementById('tableLabel').innerText='Delivery'">Delivery</button>
                        <button type="button" class="toggle-btn" onclick="this.classList.add('active'); this.previousElementSibling.classList.remove('active'); document.getElementById('tableLabel').innerText='Pick Up'">Pick Up</button>
                    </div>
                    
                    <div class="table-info-section">
                        <div class="table-label" id="tableLabel">Delivery</div>
                        <div class="table-val">Table <?= esc($table['table_number']) ?></div>
                        <button type="button" class="add-note-btn" onclick="document.getElementById('orderNotes').style.display='block';this.style.display='none';">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg> Add Note
                        </button>
                        <textarea name="notes" id="orderNotes" style="display:none;" class="figma-textarea" placeholder="Enter notes here (e.g. less sugar)"></textarea>
                    </div>
                    
                    <div id="orderSummary" class="checkout-items">
                        <!-- Cart items rendered by JS -->
                    </div>
                    
                    <hr class="checkout-divider">
                    
                    <div class="payment-summary">
                        <h3>Payment Summary</h3>
                        <div class="summary-row">
                            <span class="lbl">Price</span>
                            <span class="val" id="summarySubtotal">Rp 0</span>
                        </div>
                        <div class="summary-row">
                            <span class="lbl">Delivery fee</span>
                            <span class="val">Rp 0</span>
                        </div>
                        <div class="summary-row total">
                            <span class="lbl">Total Payment</span>
                            <span class="val" id="summaryTotal">Rp 0</span>
                        </div>
                    </div>
                </div>

                <div class="checkout-bottom">
                    <div class="payment-method-bar">
                        <div class="payment-method">
                            <span class="method-icon">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="6" width="20" height="12" rx="2"></rect><circle cx="12" cy="12" r="2"></circle><path d="M6 12h.01M18 12h.01"></path></svg>
                            </span>
                            <span class="method-name">Cash</span>
                            <span class="method-amt" id="payAmt">Rp 0</span>
                        </div>
                        <button type="button" class="more-btn" onclick="document.getElementById('customerPaymentModal').style.display='flex'">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><circle cx="5" cy="12" r="1"></circle><circle cx="12" cy="12" r="1"></circle><circle cx="19" cy="12" r="1"></circle></svg>
                        </button>
                    </div>
                    <button type="button" class="figma-btn-submit" onclick="document.getElementById('customerPaymentModal').style.display='flex'">Order</button>
                </div>
                <input type="hidden" name="payment_method" id="paymentMethodInput" value="cash">
            </div>
        </form>
    </div>
    
    <!-- 1) Payment Method Modal -->
    <div id="customerPaymentModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.5); z-index:400; align-items:center; justify-content:center;">
        <div style="background:#fff; border-radius:24px; width:90%; max-width:400px; padding:32px; position:relative; text-align:center; font-family:'Plus Jakarta Sans', sans-serif;">
            <button type="button" onclick="document.getElementById('customerPaymentModal').style.display='none'" style="position:absolute; top:16px; right:16px; width:32px; height:32px; border-radius:50%; background:#FFEBEE; color:#C62828; border:none; font-weight:bold; cursor:pointer; font-size:16px;">×</button>
            <h3 style="font-size:18px; font-weight:800; margin-bottom:24px; color:#111;">Pilih Metode Pembayaran</h3>
            <button type="button" onclick="selectPaymentMethod('cash', 'Tunai')" style="width:100%; padding:16px; margin-bottom:12px; background:#A06D53; color:#fff; border:none; border-radius:12px; font-size:15px; font-weight:700; cursor:pointer;">Tunai</button>
            <button type="button" onclick="openBankModal()" style="width:100%; padding:16px; margin-bottom:12px; background:#A06D53; color:#fff; border:none; border-radius:12px; font-size:15px; font-weight:700; cursor:pointer;">Transfer Bank</button>
            <button type="button" onclick="openQrisModal()" style="width:100%; padding:16px; margin-bottom:12px; background:#A06D53; color:#fff; border:none; border-radius:12px; font-size:15px; font-weight:700; cursor:pointer;">QRIS</button>
        </div>
    </div>

    <!-- 2) Bank Selection Modal -->
    <div id="customerBankModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.5); z-index:410; align-items:center; justify-content:center;">
        <div style="background:#fff; border-radius:24px; width:90%; max-width:400px; padding:32px; position:relative; text-align:center; font-family:'Plus Jakarta Sans', sans-serif;">
            <button type="button" onclick="document.getElementById('customerBankModal').style.display='none'; document.getElementById('customerPaymentModal').style.display='flex'" style="position:absolute; top:16px; right:16px; width:32px; height:32px; border-radius:50%; background:#FFEBEE; color:#C62828; border:none; font-weight:bold; cursor:pointer; font-size:16px;">×</button>
            <h3 style="font-size:18px; font-weight:800; margin-bottom:24px; color:#111;">Pilih Bank / E-Wallet</h3>
            <button type="button" onclick="selectBank('BCA')" style="width:100%; padding:16px; margin-bottom:12px; background:#A06D53; color:#fff; border:none; border-radius:12px; font-size:15px; font-weight:700; cursor:pointer;">BCA</button>
            <button type="button" onclick="selectBank('BRI')" style="width:100%; padding:16px; margin-bottom:12px; background:#A06D53; color:#fff; border:none; border-radius:12px; font-size:15px; font-weight:700; cursor:pointer;">BRI</button>
            <button type="button" onclick="selectBank('MANDIRI')" style="width:100%; padding:16px; margin-bottom:12px; background:#A06D53; color:#fff; border:none; border-radius:12px; font-size:15px; font-weight:700; cursor:pointer;">MANDIRI</button>
            <button type="button" onclick="selectBank('DANA')" style="width:100%; padding:16px; margin-bottom:12px; background:#A06D53; color:#fff; border:none; border-radius:12px; font-size:15px; font-weight:700; cursor:pointer;">DANA</button>
            <button type="button" onclick="selectBank('GOPAY')" style="width:100%; padding:16px; margin-bottom:12px; background:#A06D53; color:#fff; border:none; border-radius:12px; font-size:15px; font-weight:700; cursor:pointer;">GOPAY</button>
        </div>
    </div>

    <!-- 3) VA Number Modal -->
    <div id="customerVAModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.5); z-index:420; align-items:center; justify-content:center;">
        <div style="background:#fff; border-radius:24px; width:90%; max-width:400px; padding:32px; position:relative; text-align:center; font-family:'Plus Jakarta Sans', sans-serif;">
            <button type="button" onclick="document.getElementById('customerVAModal').style.display='none'; document.getElementById('customerBankModal').style.display='flex'" style="position:absolute; top:16px; right:16px; width:32px; height:32px; border-radius:50%; background:#FFEBEE; color:#C62828; border:none; font-weight:bold; cursor:pointer; font-size:16px;">×</button>
            <h3 style="font-size:18px; font-weight:800; margin-bottom:8px; color:#111;">Pembayaran <span id="custVABankName"></span></h3>
            <p style="color:#8C7B6B; margin-bottom:16px; font-size:13px;">Silakan transfer ke nomor berikut:</p>
            <div style="background:#F5F0EB; padding:20px; border-radius:16px; margin-bottom:24px;">
                <div id="custVANumber" style="font-size:28px; font-weight:800; letter-spacing:3px; color:#A06D53;"></div>
            </div>
            <button type="button" onclick="selectPaymentMethod('transfer', 'Transfer Bank')" style="width:100%; padding:16px; background:#A06D53; color:#fff; border:none; border-radius:12px; font-size:15px; font-weight:700; cursor:pointer;">Konfirmasi Pembayaran</button>
        </div>
    </div>

    <!-- 4) QRIS Modal -->
    <div id="customerQrisModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.5); z-index:420; align-items:center; justify-content:center;">
        <div style="background:#fff; border-radius:24px; width:90%; max-width:400px; padding:32px; position:relative; text-align:center; font-family:'Plus Jakarta Sans', sans-serif;">
            <button type="button" onclick="document.getElementById('customerQrisModal').style.display='none'; document.getElementById('customerPaymentModal').style.display='flex'" style="position:absolute; top:16px; right:16px; width:32px; height:32px; border-radius:50%; background:#FFEBEE; color:#C62828; border:none; font-weight:bold; cursor:pointer; font-size:16px;">×</button>
            <h3 style="font-size:18px; font-weight:800; margin-bottom:16px; color:#111;">Scan QRIS</h3>
            <div style="background:#F5F0EB; padding:24px; border-radius:16px; margin-bottom:20px; display:inline-block;">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=QRIS_KOLEKTIV_CAFE" alt="QRIS Code" style="width:200px; height:200px;">
            </div>
            <p style="color:#8C7B6B; margin-bottom:24px; font-size:13px; font-weight:500; line-height:1.6;">Silakan scan QR code di atas menggunakan aplikasi e-wallet atau mobile banking Anda.</p>
            <button type="button" onclick="selectPaymentMethod('qris', 'QRIS')" style="width:100%; padding:16px; background:#A06D53; color:#fff; border:none; border-radius:12px; font-size:15px; font-weight:700; cursor:pointer;">Konfirmasi Pembayaran</button>
        </div>
    </div>

    <script>
        function selectPaymentMethod(method, label) {
            document.getElementById('paymentMethodInput').value = method;
            document.querySelector('.method-name').textContent = label;
            // Close all modals
            document.getElementById('customerPaymentModal').style.display = 'none';
            document.getElementById('customerBankModal').style.display = 'none';
            document.getElementById('customerVAModal').style.display = 'none';
            document.getElementById('customerQrisModal').style.display = 'none';
            document.getElementById('checkoutForm').submit();
        }

        function openBankModal() {
            document.getElementById('customerPaymentModal').style.display = 'none';
            document.getElementById('customerBankModal').style.display = 'flex';
        }

        function openQrisModal() {
            document.getElementById('customerPaymentModal').style.display = 'none';
            document.getElementById('customerQrisModal').style.display = 'flex';
        }

        function selectBank(bankName) {
            // Generate random 8-digit code
            var code = '';
            for (var i = 0; i < 8; i++) {
                code += Math.floor(Math.random() * 10);
            }
            document.getElementById('custVABankName').textContent = bankName;
            document.getElementById('custVANumber').textContent = code;
            document.getElementById('customerBankModal').style.display = 'none';
            document.getElementById('customerVAModal').style.display = 'flex';
        }
    </script>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="/js/cart.js"></script>
<script>
    // Make badge visible when cart count > 0 by overriding the style logic
    if (typeof Cart !== 'undefined') {
        const originalRender = Cart.render;
        Cart.render = function() {
            originalRender.apply(this);
            const count = this.getCount();
            const badge = document.getElementById('cartCountBadge');
            if (badge) {
                badge.style.display = count > 0 ? 'flex' : 'none';
            }
        };
    }
</script>
<?= $this->endSection() ?>
