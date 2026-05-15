<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Admin') ?> — Kopi Senja</title>
    <link rel="stylesheet" href="/css/style.css">
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>☕</text></svg>">
</head>
<body>
<div class="admin-wrapper">
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <h2>KOLEKTIV</h2>
            <span>Portal Kasir</span>
        </div>
        <nav class="sidebar-nav">
            <a href="/admin" class="<?= uri_string() === 'admin' ? 'active' : '' ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                Beranda
            </a>
            <a href="/admin/pos" class="<?= str_starts_with(uri_string(), 'admin/pos') ? 'active' : '' ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><line x1="3" y1="9" x2="21" y2="9"/><line x1="9" y1="21" x2="9" y2="9"/></svg>
                Menu Kasir
            </a>
            <a href="/admin/orders" class="<?= (str_starts_with(uri_string(), 'admin/orders') && !str_starts_with(uri_string(), 'admin/orders/history')) ? 'active' : '' ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8l-6-6z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                Pesanan
            </a>
            <a href="/admin/orders/history" class="<?= str_starts_with(uri_string(), 'admin/orders/history') ? 'active' : '' ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Riwayat Pemesanan
            </a>

            <div style="font-size: 11px; font-weight: 800; color: #8C7B6B; margin: 16px 24px 8px; text-transform: uppercase; letter-spacing: 1px;">Pengelolaan</div>
            
            <a href="/admin/products" class="<?= str_starts_with(uri_string(), 'admin/products') ? 'active' : '' ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 00-1-1.73l-7-4a2 2 0 00-2 0l-7 4A2 2 0 003 8v8a2 2 0 001 1.73l7 4a2 2 0 002 0l7-4A2 2 0 0021 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
                Daftar Menu
            </a>
            <a href="/admin/categories" class="<?= str_starts_with(uri_string(), 'admin/categories') ? 'active' : '' ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg>
                Kategori
            </a>
            <a href="/admin/tables" class="<?= str_starts_with(uri_string(), 'admin/tables') ? 'active' : '' ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="8" width="18" height="4" rx="1" ry="1"/><line x1="12" y1="8" x2="12" y2="21"/><line x1="4" y1="21" x2="20" y2="21"/><line x1="4" y1="12" x2="4" y2="21"/><line x1="20" y1="12" x2="20" y2="21"/></svg>
                Data Meja
            </a>
        </nav>
        <div class="sidebar-footer">
            <div class="user-name">👤 <?= esc(session()->get('admin_name')) ?></div>
            <div class="user-role">Administrator</div>
            <a href="/logout">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                Logout
            </a>
        </div>
    </aside>

    <?php $isPosPage = str_starts_with(uri_string(), 'admin/pos'); ?>
    <div class="main-content <?= $isPosPage ? 'has-right-sidebar' : '' ?>" style="position: relative;">
        <header class="topbar">
            <div style="display:flex;align-items:center;gap:12px;">
                <button class="sidebar-toggle" id="sidebarToggle">☰</button>
                <h1><?= esc($title ?? 'Dashboard') ?></h1>
            </div>
            <div class="topbar-right">
                <div class="topbar-search">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    <input type="text" id="globalSearch" placeholder="Cari...">
                </div>
                <button class="notification-btn" id="btnNotifToggle">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 006 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 01-3.46 0"/></svg>
                    <span class="badge-dot badge-dot-green" id="notifBadge" style="display:none;"></span>
                </button>
                <div class="user-avatar"><?= strtoupper(substr(session()->get('admin_name') ?? 'A', 0, 1)) ?></div>
            </div>
        </header>

        <!-- Notification Overlay -->
        <div class="notif-overlay" id="notifOverlay" style="display: none; position: absolute; top: 76px; left: 0; right: 0; bottom: 0; background: var(--bg); z-index: 45; padding: 32px; overflow-y: auto;">
            <h2 style="font-size: 20px; font-weight: 800; color: #3D2B1F; margin-bottom: 24px;">Notifikasi</h2>
            <div id="notifContent">
                <div style="text-align:center; color:#8C7B6B; margin-top: 40px;">Memuat notifikasi...</div>
            </div>
        </div>

        <div class="content-area">
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success">✓ <?= session()->getFlashdata('success') ?></div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger">✕ <?= session()->getFlashdata('error') ?></div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('errors')): ?>
                <div class="alert alert-danger">
                    <?php foreach (session()->getFlashdata('errors') as $err): ?>
                        <div>• <?= esc($err) ?></div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?= $this->renderSection('content') ?>
        </div>
    </div>

    <!-- GLOBAL CART SIDEBAR (HANYA DI HALAMAN POS) -->
    <?php if ($isPosPage): ?>
    <aside class="global-cart-sidebar">
        <div class="cart-header">
            <div class="cart-header-title">
                <h2><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 01-8 0"/></svg> Order Menu</h2>
                <span id="cartOrderNumber">Draft</span>
            </div>
            <div class="cart-clear" id="cartClear">Bersihkan</div>
        </div>
        
        <div class="cart-items" id="cartItems">
            <div class="cart-empty">Belum ada pesanan</div>
        </div>

        <div class="cart-footer">
            <div class="cart-bottom-box">
                <div class="cart-total-info">
                    <span class="items-count" id="cartItemsCount">0 items</span>
                    <span class="total-price" id="cartTotalVal">Rp 0</span>
                </div>
                <button class="btn-order" id="btnProcessOrder" disabled>
                    <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><path d="M7 3v4h10V3"/><path d="M7 21v-8h10v8"/></svg>
                    Order
                </button>
            </div>
        </div>
    </aside>
    <?php endif; ?>

    <!-- Table Modal -->
    <?php if (isset($tables)): ?>
    <div class="pos-modal" id="tableModal">
        <div class="pos-modal-content" style="max-width: 500px;">
            <button class="pos-modal-close" onclick="document.getElementById('tableModal').classList.remove('show')">×</button>
            <h3>Pilih Meja</h3>
            <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px;">
                <button class="payment-btn" style="margin-bottom:0;" onclick="Pos.selectTable(null)">Bawa Pulang / Kasir</button>
                <?php foreach ($tables as $t): ?>
                    <button class="payment-btn" style="margin-bottom:0;" onclick="Pos.selectTable(<?= $t['id'] ?>)">Meja <?= esc($t['table_number']) ?></button>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Payment Modal -->
    <div class="pos-modal" id="paymentModal">
        <div class="pos-modal-content">
            <button class="pos-modal-close" onclick="document.getElementById('paymentModal').classList.remove('show')">×</button>
            <h3>Pilih Metode Pembayaran</h3>
            <button class="payment-btn" onclick="Pos.submitOrder('tunai')">Tunai</button>
            <button class="payment-btn" onclick="Pos.showTransfer()">Transfer Bank</button>
            <button class="payment-btn" onclick="Pos.showQris()">QRIS</button>
        </div>
    </div>

    <!-- Transfer Modal -->
    <div class="pos-modal" id="transferModal">
        <div class="pos-modal-content">
            <button class="pos-modal-close" onclick="document.getElementById('transferModal').classList.remove('show'); document.getElementById('paymentModal').classList.add('show');">×</button>
            <h3>Pilih Bank / E-Wallet</h3>
            <button class="payment-btn" onclick="Pos.showVA('BCA')">BCA</button>
            <button class="payment-btn" onclick="Pos.showVA('BRI')">BRI</button>
            <button class="payment-btn" onclick="Pos.showVA('MANDIRI')">MANDIRI</button>
            <button class="payment-btn" onclick="Pos.showVA('DANA')">DANA</button>
            <button class="payment-btn" onclick="Pos.showVA('GOPAY')">GOPAY</button>
        </div>
    </div>

    <!-- VA Modal -->
    <div class="pos-modal" id="vaModal">
        <div class="pos-modal-content" style="text-align: center;">
            <button class="pos-modal-close" onclick="document.getElementById('vaModal').classList.remove('show'); document.getElementById('transferModal').classList.add('show');">×</button>
            <h3>Pembayaran <span id="vaBankName"></span></h3>
            <p style="color: #8C7B6B; margin-bottom: 8px;">Silakan transfer ke nomor berikut:</p>
            <div style="background: #f4f4f4; padding: 16px; border-radius: 12px; margin-bottom: 24px;">
                <h2 id="vaNumber" style="letter-spacing: 2px; color: #824A3A; font-size: 28px; margin: 0;"></h2>
            </div>
            <button class="payment-btn" id="btnConfirmVA">Konfirmasi Pembayaran</button>
        </div>
    </div>

    <!-- QRIS Modal -->
    <div class="pos-modal" id="qrisModal">
        <div class="pos-modal-content" style="text-align: center;">
            <button class="pos-modal-close" onclick="document.getElementById('qrisModal').classList.remove('show'); document.getElementById('paymentModal').classList.add('show');">×</button>
            <h3>Scan QRIS</h3>
            <div style="background: #f4f4f4; padding: 24px; border-radius: 16px; margin-bottom: 24px; display: inline-block;">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=DUMMY_QRIS_KOPISENJA" alt="QRIS Code" style="width: 200px; height: 200px;">
            </div>
            <p style="margin-bottom: 24px; font-weight: 600; color: #8C7B6B;">Silakan minta pelanggan scan QR code di atas, kemudian klik konfirmasi jika pembayaran berhasil.</p>
            <button class="payment-btn" onclick="Pos.submitOrder('qris')">Konfirmasi Pembayaran</button>
        </div>
    </div>

    <!-- Success Modal -->
    <div class="pos-modal" id="successModal">
        <div class="success-modal-card">
            <div class="success-shield-icon">
                <svg viewBox="0 0 24 24" fill="#29CC39" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 2L4 5V11.09C4 16.14 7.41 20.85 12 22C16.59 20.85 20 16.14 20 11.09V5L12 2Z" />
                    <path d="M10 16.5L6 12.5L7.41 11.09L10 13.67L16.59 7.09L18 8.5L10 16.5Z" fill="white"/>
                </svg>
            </div>
            <h2 class="success-title">Pembayaran Berhasil !</h2>
            
            <div class="success-details-box" id="successDetail">
                <!-- Injected via pos.js -->
            </div>

            <div class="success-actions">
                <button class="btn-success-home" onclick="Pos.resetNewOrder()">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="1"><path d="M4 10v11h4v-7h8v7h4V10L12 3z"/></svg>
                    Home
                </button>
                <button class="btn-success-print" onclick="window.print()">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
                </button>
            </div>
        </div>
    </div>
</div>

<script src="/js/admin.js"></script>
<script src="/js/pos.js"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
