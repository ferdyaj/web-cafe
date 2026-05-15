<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="content-area" style="padding-top: 8px;">
    <h3 style="font-size: 14px; font-weight: 700; color: #3D2B1F; margin-bottom: 12px;">Laporan</h3>
    
    <div class="dash-stats-grid">
        <div class="dash-stat-card dash-card-brown">
            <div class="dash-stat-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="20" height="20"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
            </div>
            <div class="dash-stat-val"><?= $stats['total_orders'] ?></div>
            <div class="dash-stat-lbl">Pesanan Hari Ini</div>
            <div class="dash-card-circle"></div>
        </div>
        
        <div class="dash-stat-card dash-card-green">
            <div class="dash-stat-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="20" height="20"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
            </div>
            <div class="dash-stat-val">RP.<?= number_format($stats['total_revenue'], 0, ',', '.') ?></div>
            <div class="dash-stat-lbl">Pendapatan</div>
            <div class="dash-card-circle"></div>
        </div>
        
        <div class="dash-stat-card dash-card-orange">
            <div class="dash-stat-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="20" height="20"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
            </div>
            <div class="dash-stat-val"><?= $total_products ?></div>
            <div class="dash-stat-lbl">Menu Tersedia</div>
            <div class="dash-card-circle"></div>
        </div>
        
        <div class="dash-stat-card dash-card-blue">
            <div class="dash-stat-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="20" height="20"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            </div>
            <div class="dash-stat-val"><?= $stats['pending_orders'] ?></div>
            <div class="dash-stat-lbl">Pesanan Menunggu</div>
            <div class="dash-card-circle"></div>
        </div>
    </div>

    <h3 style="font-size: 14px; font-weight: 700; color: #3D2B1F; margin-top: 32px; margin-bottom: 12px;">Pesanan Masuk</h3>
    
    <div class="transaction-list">
        <?php if (empty($recent_orders)): ?>
            <div class="empty-state" style="background:#fff; border-radius:16px;"><p>Belum ada pesanan masuk.</p></div>
        <?php else: ?>
            <?php foreach ($recent_orders as $order): ?>
                <?php 
                    // Determine item summary
                    $itemSummary = '';
                    if (!empty($order['items'])) {
                        $firstItem = $order['items'][0];
                        $itemSummary = $firstItem['product_name'] . ' x' . $firstItem['quantity'];
                        if (count($order['items']) > 1) {
                            $itemSummary .= ' ...';
                        }
                    } else {
                        $itemSummary = '-';
                    }
                ?>
                <div class="transaction-card order-active-card">
                    <div class="trx-left">
                        <div class="order-table-box">
                            <?= $order['table_number'] ? 'Meja ' . esc($order['table_number']) : 'Kasir' ?>
                        </div>
                        <div class="trx-info">
                            <div class="trx-name">
                                <?= esc($order['customer_name'] ?: 'Guest') ?>
                            </div>
                            <div class="trx-items">
                                <?= esc($itemSummary) ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="trx-right" style="position:relative; min-width: 140px;">
                        <div class="order-status-top">
                            <?php if ($order['status'] == 'pending'): ?>
                                <span class="order-badge order-badge-baru">Baru</span>
                            <?php elseif ($order['status'] == 'processing'): ?>
                                <span class="order-badge order-badge-diproses">Diproses</span>
                            <?php elseif ($order['status'] == 'completed'): ?>
                                <span class="order-badge order-badge-selesai">Selesai</span>
                            <?php else: ?>
                                <span class="order-badge order-badge-batal">Batal</span>
                            <?php endif; ?>
                        </div>
                        
                        <div class="trx-total" style="margin-top: 12px; margin-bottom: 8px;">RP.<?= number_format($order['total_amount'], 0, ',', '.') ?></div>
                        
                        <div class="order-actions">
                            <?php if ($order['status'] == 'pending'): ?>
                                <form action="/admin/orders/update-status/<?= $order['id'] ?>" method="post" style="display:inline;">
                                    <input type="hidden" name="status" value="processing">
                                    <button type="submit" class="btn-action btn-action-proses">Proses</button>
                                </form>
                                <form action="/admin/orders/update-status/<?= $order['id'] ?>" method="post" style="display:inline;">
                                    <input type="hidden" name="status" value="cancelled">
                                    <button type="submit" class="btn-action btn-action-tolak">Tolak</button>
                                </form>
                            <?php elseif ($order['status'] == 'processing'): ?>
                                <form action="/admin/orders/update-status/<?= $order['id'] ?>" method="post" style="display:inline;">
                                    <input type="hidden" name="status" value="completed">
                                    <button type="submit" class="btn-action btn-action-selesai">✓ Selesai</button>
                                </form>
                            <?php elseif ($order['status'] == 'completed'): ?>
                                <div class="order-action-text" style="color: #20B915; font-size:12px; font-weight:800;">✓ <?= ucfirst($order['payment_method'] ?? 'Tunai') ?></div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>
